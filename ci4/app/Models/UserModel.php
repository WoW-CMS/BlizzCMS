<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Read-side port of the legacy BlizzCMS users model.
 * Password writes and account lifecycle actions are intentionally handled
 * by the authentication service, not exposed through generic mass assignment.
 */
class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'object';
    protected $allowedFields = [];
    protected $useTimestamps = false;

    public function findForLogin(string $identity): ?object
    {
        $identity = trim($identity);
        if ($identity === '') {
            return null;
        }

        return $this->groupStart()
            ->where('username', $identity)
            ->orWhere('email', $identity)
            ->groupEnd()
            ->first();
    }

    public function findById(int $id): ?object
    {
        return $id > 0 ? $this->find($id) : null;
    }

    public function existsBy(string $field, string $value, ?int $exceptId = null): bool
    {
        if (! in_array($field, ['nickname', 'username', 'email'], true) || $value === '') {
            return false;
        }

        $builder = $this->builder()->where($field, $value);
        if ($exceptId !== null && $exceptId > 0) {
            $builder->where('id !=', $exceptId);
        }

        return $builder->countAllResults() > 0;
    }
}
