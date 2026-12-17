<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Port of the legacy users_tokens token lookup and verification behavior.
 * Token secrets are never stored in plaintext; only a SHA-512 hash is persisted.
 */
class UserTokenModel extends Model
{
    public const TOKEN_CONFIRMATION = 'confirmation';
    public const TOKEN_PASSWORD     = 'password';
    public const TOKEN_REMEMBER     = 'remember';

    protected $table         = 'users_tokens';
    protected $primaryKey    = 'id';
    protected $returnType    = 'object';
    protected $allowedFields = [];
    protected $useTimestamps = false;

    public function verifyToken(string $token, string $type): object|false
    {
        if (! in_array($type, [
            self::TOKEN_CONFIRMATION,
            self::TOKEN_PASSWORD,
            self::TOKEN_REMEMBER,
        ], true)) {
            return false;
        }

        if (! preg_match('/^([a-f0-9]{32})_([a-f0-9]{48})$/D', $token, $matches)) {
            return false;
        }

        $row = $this->where('chooser', $matches[1])
            ->where('type', $type)
            ->where('expires_at >=', date('Y-m-d H:i:s'))
            ->first();

        if (! $row || ! hash_equals((string) $row->hash, hash('sha512', $matches[2]))) {
            return false;
        }

        return $row;
    }

    public function findActiveForUser(int $userId, string $type): array
    {
        if ($userId < 1 || ! in_array($type, [
            self::TOKEN_CONFIRMATION,
            self::TOKEN_PASSWORD,
            self::TOKEN_REMEMBER,
        ], true)) {
            return [];
        }

        return $this->where('user_id', $userId)
            ->where('type', $type)
            ->where('expires_at >=', date('Y-m-d H:i:s'))
            ->findAll();
    }
}
