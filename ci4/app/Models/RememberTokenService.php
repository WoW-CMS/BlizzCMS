<?php

namespace App\Models;

class RememberTokenService
{
    public function restore(): void
    {
        if (session('logged_in')) return;

        $token = (string) service('request')->getCookie('remember');
        if (! preg_match('/^([a-f0-9]{32})_([a-f0-9]{48})$/D', $token, $match)) return;

        $db = db_connect();
        if (! $db->tableExists('users_tokens') || ! $db->tableExists('users')) return;

        $row = $db->table('users_tokens')
            ->where('chooser', $match[1])
            ->where('type', 'remember')
            ->where('expires_at >=', date('Y-m-d H:i:s'))
            ->get()->getRow();

        if (! $row || ! hash_equals((string) $row->hash, hash('sha512', $match[2]))) {
            $this->expireCookie();
            return;
        }

        $user = $db->table('users')->where('id', (int) $row->user_id)->get()->getRow();
        if (! $user || (int) ($user->role ?? 0) === 2 || $this->isBanned($db, (int) $user->id)) {
            $db->table('users_tokens')->where('id', (int) $row->id)->delete();
            $this->expireCookie();
            return;
        }

        // Rotate the persistent token on every successful restoration.
        $db->table('users_tokens')->where('id', (int) $row->id)->delete();
        $newToken = bin2hex(random_bytes(16)) . '_' . bin2hex(random_bytes(24));
        [$chooser, $secret] = explode('_', $newToken, 2);
        $db->table('users_tokens')->insert([
            'user_id' => (int) $user->id,
            'chooser' => $chooser,
            'hash' => hash('sha512', $secret),
            'type' => 'remember',
            'data' => '{}',
            'created_at' => date('Y-m-d H:i:s'),
            'expires_at' => date('Y-m-d H:i:s', time() + 604800),
        ]);

        session()->regenerate(true);
        session()->set([
            'id' => (int) $user->id,
            'nickname' => (string) $user->nickname,
            'email' => (string) $user->email,
            'language' => (string) ($user->language ?? 'english'),
            'logged_in' => true,
        ]);

        setcookie('remember', $newToken, [
            'expires' => time() + 604800,
            'path' => '/',
            'secure' => service('request')->isSecure(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    private function isBanned($db, int $userId): bool
    {
        if (! $db->tableExists('bans')) return false;
        $ban = $db->table('bans')->where('type', 'user')->where('value', (string) $userId)->get()->getRow();
        if (! $ban) return false;
        if (($ban->end_at ?? '') === '0000-00-00 00:00:00') return true;
        return ! empty($ban->end_at) && strtotime($ban->end_at) > time();
    }

    private function expireCookie(): void
    {
        setcookie('remember', '', [
            'expires' => time() - 3600,
            'path' => '/',
            'secure' => service('request')->isSecure(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
}
