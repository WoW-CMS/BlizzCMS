<?php

namespace App\Models;

class PermissionService
{
    public function allows(string $key, string $module, ?int $userId = null): bool
    {
        $userId ??= (int) session('id');
        $roleId = 1;

        if ($userId > 0) {
            $user = db_connect()->table('users')->select('role')->where('id', $userId)->get()->getRow();
            $roleId = $user ? (int) $user->role : 1;
        }

        return db_connect()->table('permissions')
            ->select('permissions.id')
            ->join('roles_permissions', 'roles_permissions.permission_id = permissions.id')
            ->where('roles_permissions.role_id', $roleId)
            ->where('permissions.key', $key)
            ->where('permissions.module', $module)
            ->countAllResults() > 0;
    }
}
