<?php

namespace App\Models;

use CodeIgniter\Database\BaseConnection;
use Config\Database;
use RuntimeException;
use Throwable;

/**
 * Authentication/account lifecycle service.
 *
 * Uses the website database for CMS identities and the optional "auth"
 * connection group for emulator accounts. Emulator writes are transactional
 * with the CMS user insert whenever both connections point to the same server;
 * cross-database failures are rolled back where possible.
 */
class AuthService
{
    private BaseConnection $web;
    private ?BaseConnection $auth = null;

    public function __construct()
    {
        $this->web = db_connect();
        try {
            $this->auth = Database::connect('auth');
        } catch (Throwable) {
            $this->auth = null;
        }
    }

    public function login(string $identity, string $password, bool $remember = false): bool|string
    {
        $ip = service('request')->getIPAddress();
        $throttle = $this->web->tableExists('throttle')
            ? $this->web->table('throttle')->where('ip', $ip)->get()->getRow()
            : null;
        $maxAttempts = max(1, (int) env('auth.maxAttempts', 3));

        if ($throttle && ! empty($throttle->unlock_at) && strtotime($throttle->unlock_at) > time()) {
            $minutes = max(1, (int) ceil((strtotime($throttle->unlock_at) - time()) / 60));
            return 'Demasiados intentos. Inténtalo de nuevo en ' . $minutes . ' minuto(s).';
        }

        if ($throttle && ! empty($throttle->reset_at) && strtotime($throttle->reset_at) <= time()) {
            $this->web->table('throttle')->where('ip', $ip)->delete();
            $throttle = null;
        }

        $user = $this->web->table('users')
            ->groupStart()->where('username', $identity)->orWhere('email', $identity)->groupEnd()
            ->get()->getRow();

        if (! $user || ! $this->verifyPassword($user, $password)) {
            $this->recordFailedLogin($ip, $throttle, $maxAttempts);
            return 'Usuario o contraseña incorrectos.';
        }

        if ($this->isUserBanned((int) $user->id)) {
            return 'Esta cuenta está suspendida.';
        }

        if ($this->web->tableExists('throttle')) {
            $this->web->table('throttle')->where('ip', $ip)->delete();
        }

        session()->regenerate(true);
        session()->set([
            'id'        => (int) $user->id,
            'nickname'  => (string) $user->nickname,
            'email'     => (string) $user->email,
            'language'  => (string) ($user->language ?? 'english'),
            'logged_in' => true,
        ]);

        if ($remember) {
            $token = $this->createToken((int) $user->id, 'remember', '+7 days');
            $secure = service('request')->isSecure() || (string) env('app.cookieSecure', 'false') === 'true';
            setcookie('remember', $token, [
                'expires'  => time() + 604800,
                'path'     => '/',
                'secure'   => $secure,
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }

        return true;
    }

    public function logout(): void
    {
        $token = (string) (service('request')->getCookie('remember') ?? '');
        if ($token !== '') {
            $this->deleteToken($token, 'remember');
        }
        setcookie('remember', '', ['expires' => time() - 3600, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
        session()->destroy();
    }

    public function register(array $data): bool|string
    {
        foreach (['nickname', 'username', 'email'] as $field) {
            if ($this->web->table('users')->where($field, $data[$field])->countAllResults() > 0) {
                return 'El ' . $field . ' ya está en uso.';
            }
        }

        if (! $this->auth) {
            return 'No está configurada la conexión a la base de datos auth del emulador.';
        }

        if (! extension_loaded('gmp')) {
            return 'El servidor PHP necesita la extensión GMP para crear cuentas del emulador.';
        }

        $this->web->transBegin();
        $this->auth->transBegin();

        try {
            $accountId = $this->createEmulatorAccount($data);
            if ($accountId < 1) {
                throw new RuntimeException('El emulador no devolvió un ID de cuenta válido.');
            }

            $this->web->table('users')->insert([
                'id'       => $accountId,
                'nickname' => $data['nickname'],
                'username' => $data['username'],
                'email'    => $data['email'],
                'password' => password_hash($data['password'], PASSWORD_ARGON2ID),
                'role'     => 3,
                'language' => 'english',
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            if ($this->web->transStatus() === false || $this->auth->transStatus() === false) {
                throw new RuntimeException('La base de datos rechazó el registro.');
            }

            $this->auth->transCommit();
            $this->web->transCommit();
            return true;
        } catch (Throwable $e) {
            $this->auth->transRollback();
            $this->web->transRollback();
            log_message('error', 'BlizzCMS registration failed: {message}', ['message' => $e->getMessage()]);
            return 'No se pudo completar el registro. Revisa la conexión y la configuración del emulador.';
        }
    }

    public function requestPasswordReset(string $email): void
    {
        $user = $this->web->table('users')->where('email', $email)->get()->getRow();
        if (! $user) {
            return;
        }

        $token = $this->createToken((int) $user->id, 'password', '+12 hours');
        $url = site_url('reset-password?token=' . rawurlencode($token));
        $settings = config('Email');
        $emailService = service('email');
        $emailService->setTo($email);
        $emailService->setSubject('Restablecer contraseña');
        $emailService->setMessage('Para restablecer tu contraseña, abre este enlace (válido durante 12 horas): ' . $url);
        if (! $emailService->send()) {
            log_message('error', 'Password reset email could not be sent for user ID {id}.', ['id' => $user->id]);
        }
    }

    public function resetPassword(string $token, string $password): bool|string
    {
        $row = $this->verifyToken($token, 'password');
        if (! $row) {
            return 'El enlace no es válido o ha caducado.';
        }

        if (! $this->auth) {
            return 'No está configurada la conexión auth del emulador.';
        }

        $account = $this->auth->table('account')->where('id', (int) $row->user_id)->get()->getRow();
        if (! $account) {
            return 'No se encontró la cuenta del juego.';
        }

        try {
            $this->updateEmulatorPassword($account, $password);
            $this->web->table('users')->where('id', (int) $row->user_id)->update([
                'password' => password_hash($password, PASSWORD_ARGON2ID),
            ]);
            $this->web->table('users_tokens')->where('user_id', (int) $row->user_id)->where('type', 'password')->delete();
            return true;
        } catch (Throwable $e) {
            log_message('error', 'Password reset failed: {message}', ['message' => $e->getMessage()]);
            return 'No se pudo actualizar la contraseña del juego.';
        }
    }

    private function recordFailedLogin(string $ip, ?object $row, int $maxAttempts): void
    {
        if (! $this->web->tableExists('throttle')) return;

        $attempts = $row ? ((int) $row->attempts + 1) : 1;
        $resetAt = $row->reset_at ?? date('Y-m-d H:i:s', time() + 3600);
        $unlockAt = $attempts >= $maxAttempts
            ? date('Y-m-d H:i:s', time() + ((int) env('auth.lockoutMinutes', 15) * 60))
            : null;

        $values = ['attempts' => $attempts, 'reset_at' => $resetAt, 'unlock_at' => $unlockAt];
        if ($row) {
            $this->web->table('throttle')->where('ip', $ip)->update($values);
        } else {
            $values['ip'] = $ip;
            $this->web->table('throttle')->insert($values);
        }
    }

    public function changeEmail(string $newEmail, string $currentPassword): bool|string
    {
        $userId = (int) session('id');
        $user = $this->web->table('users')->where('id', $userId)->get()->getRow();
        if (! $user || ! $this->verifyPassword($user, $currentPassword)) {
            return 'La contraseña actual no es correcta.';
        }
        if ($this->web->table('users')->where('email', $newEmail)->where('id !=', $userId)->countAllResults() > 0) {
            return 'Ese correo ya está asociado a otra cuenta.';
        }
        if (! $this->auth) return 'No está configurada la conexión auth del emulador.';

        $this->auth->table('account')->where('id', $userId)->update(['email' => $newEmail]);
        if (env('app.emulatorBnet', false) && $this->auth->tableExists('battlenet_accounts')) {
            $this->auth->table('battlenet_accounts')->where('id', $userId)->update([
                'email' => $newEmail,
                'sha_pass_hash' => strtoupper(bin2hex(strrev(hex2bin(strtoupper(hash('sha256', strtoupper(hash('sha256', strtoupper($newEmail)) . ':' . strtoupper($currentPassword)))))))),
            ]);
        }
        $this->web->table('users')->where('id', $userId)->update(['email' => $newEmail]);
        session()->set('email', $newEmail);
        return true;
    }

    public function changePassword(string $currentPassword, string $newPassword): bool|string
    {
        $userId = (int) session('id');
        $user = $this->web->table('users')->where('id', $userId)->get()->getRow();
        if (! $user || ! $this->verifyPassword($user, $currentPassword)) {
            return 'La contraseña actual no es correcta.';
        }
        if (! $this->auth) return 'No está configurada la conexión auth del emulador.';

        try {
            $account = $this->auth->table('account')->where('id', $userId)->get()->getRow();
            if (! $account) return 'No se encontró la cuenta del juego.';
            $this->updateEmulatorPassword($account, $newPassword);
            $this->web->table('users')->where('id', $userId)->update([
                'password' => password_hash($newPassword, PASSWORD_ARGON2ID),
            ]);
            return true;
        } catch (Throwable $e) {
            log_message('error', 'Account password change failed: {message}', ['message' => $e->getMessage()]);
            return 'No se pudo actualizar la contraseña de la cuenta del juego.';
        }
    }

    private function verifyPassword(object $user, string $password): bool
    {
        if (! empty($user->password)) {
            return password_verify($password, (string) $user->password);
        }

        if (! $this->auth) {
            return false;
        }

        $account = $this->auth->table('account')->where('id', (int) $user->id)->get()->getRow();
        if (! $account) {
            return false;
        }

        $emulator = strtolower((string) env('app.emulator', 'trinity'));
        try {
            if (in_array($emulator, ['trinity', 'azeroth'], true) && isset($account->salt, $account->verifier)) {
                return hash_equals((string) $account->verifier, $this->srp6Verifier((string) $account->username, $password, (string) $account->salt));
            }
            if ($emulator === 'cmangos' && isset($account->s, $account->v)) {
                return hash_equals(strtoupper((string) $account->v), $this->mangosVerifier((string) $account->username, $password, (string) $account->s));
            }
            if (in_array($emulator, ['mangos', 'trinity_sha'], true) && isset($account->sha_pass_hash)) {
                return hash_equals(strtoupper((string) $account->sha_pass_hash), strtoupper(sha1(strtoupper($account->username . ':' . $password))));
            }
        } catch (Throwable $e) {
            log_message('error', 'Legacy password verification failed: {message}', ['message' => $e->getMessage()]);
        }

        return false;
    }

    private function createEmulatorAccount(array $data): int
    {
        $emulator = strtolower((string) env('app.emulator', 'trinity'));
        $row = [
            'username' => $data['username'],
            'email' => $data['email'],
            'expansion' => (int) env('app.expansion', 2),
        ];

        if (in_array($emulator, ['trinity', 'azeroth'], true)) {
            $salt = random_bytes(32);
            $row['salt'] = $salt;
            $row['verifier'] = $this->srp6Verifier($data['username'], $data['password'], $salt);
        } elseif ($emulator === 'cmangos') {
            $salt = bin2hex(random_bytes(32));
            $row['s'] = $salt;
            $row['v'] = $this->mangosVerifier($data['username'], $data['password'], $salt);
        } elseif (in_array($emulator, ['mangos', 'trinity_sha'], true)) {
            $row['sha_pass_hash'] = strtoupper(sha1(strtoupper($data['username'] . ':' . $data['password'])));
        } else {
            throw new RuntimeException('Emulador no soportado: ' . $emulator);
        }

        $this->auth->table('account')->insert($row);
        return (int) $this->auth->insertID();
    }

    private function updateEmulatorPassword(object $account, string $password): void
    {
        $emulator = strtolower((string) env('app.emulator', 'trinity'));
        $set = [];

        if (in_array($emulator, ['trinity', 'azeroth'], true)) {
            $salt = random_bytes(32);
            $set = ['salt' => $salt, 'verifier' => $this->srp6Verifier((string) $account->username, $password, $salt)];
            if (property_exists($account, 'session_key_auth')) $set['session_key_auth'] = null;
            if (property_exists($account, 'session_key_bnet')) $set['session_key_bnet'] = null;
            if (property_exists($account, 'session_key')) $set['session_key'] = null;
        } elseif ($emulator === 'cmangos') {
            $salt = bin2hex(random_bytes(32));
            $set = ['s' => $salt, 'v' => $this->mangosVerifier((string) $account->username, $password, $salt), 'sessionkey' => ''];
        } else {
            $set = ['sha_pass_hash' => strtoupper(sha1(strtoupper($account->username . ':' . $password))), 'sessionkey' => '', 'v' => '', 's' => ''];
        }

        $this->auth->table('account')->where('id', (int) $account->id)->update($set);
        if (env('app.emulatorBnet', false) && $this->auth->tableExists('battlenet_accounts')) {
            $this->auth->table('battlenet_accounts')->where('id', (int) $account->id)
                ->update(['sha_pass_hash' => strtoupper(bin2hex(strrev(hex2bin(strtoupper(hash('sha256', strtoupper(hash('sha256', strtoupper($account->email)) . ':' . strtoupper($password))))))))]);
        }
    }

    private function srp6Verifier(string $username, string $password, string $salt): string
    {
        $g = gmp_init(7);
        $n = gmp_init('894B645E89E1535BBDAD5B8B290650530801B18EBFBF5E8FAB3C82872A3E9BB7', 16);
        $h1 = sha1(strtoupper($username . ':' . $password), true);
        $h2 = gmp_import(sha1($salt . $h1, true), 1, GMP_LSW_FIRST);
        $v = gmp_export(gmp_powm($g, $h2, $n), 1, GMP_LSW_FIRST);
        return str_pad($v, 32, chr(0), STR_PAD_RIGHT);
    }

    private function mangosVerifier(string $username, string $password, string $salt): string
    {
        if (! class_exists(\Laizerox\Wowemu\SRP\UserClient::class)) {
            throw new RuntimeException('Falta la librería SRP de MaNGOS (laizerox/wowemu).');
        }
        $client = new \Laizerox\Wowemu\SRP\UserClient($username, $salt);
        return strtoupper($client->generateVerifier($password));
    }

    private function createToken(int $userId, string $type, string $duration): string
    {
        $chooser = bin2hex(random_bytes(16));
        $secret = bin2hex(random_bytes(24));
        $token = $chooser . '_' . $secret;
        $this->web->table('users_tokens')->insert([
            'user_id' => $userId,
            'chooser' => $chooser,
            'hash' => hash('sha512', $secret),
            'type' => $type,
            'data' => '{}',
            'created_at' => date('Y-m-d H:i:s'),
            'expires_at' => (new \DateTimeImmutable())->modify($duration)->format('Y-m-d H:i:s'),
        ]);
        return $token;
    }

    private function verifyToken(string $token, string $type): object|false
    {
        if (! preg_match('/^([a-f0-9]{32})_([a-f0-9]{48})$/D', $token, $m)) return false;
        $row = $this->web->table('users_tokens')->where('chooser', $m[1])->where('type', $type)
            ->where('expires_at >=', date('Y-m-d H:i:s'))->get()->getRow();
        return $row && hash_equals((string) $row->hash, hash('sha512', $m[2])) ? $row : false;
    }

    private function deleteToken(string $token, string $type): void
    {
        if (preg_match('/^([a-f0-9]{32})_([a-f0-9]{48})$/D', $token, $m)) {
            $this->web->table('users_tokens')->where('chooser', $m[1])->where('type', $type)->delete();
        }
    }

    private function isUserBanned(int $userId): bool
    {
        if (! $this->web->tableExists('bans')) return false;
        $ban = $this->web->table('bans')->where('type', 'user')->where('value', (string) $userId)->get()->getRow();
        if (! $ban) return false;
        if (($ban->end_at ?? '') === '0000-00-00 00:00:00') return true;
        if (! empty($ban->end_at) && strtotime($ban->end_at) <= time()) {
            $this->web->table('bans')->where('id', $ban->id)->delete();
            return false;
        }
        return true;
    }
}
