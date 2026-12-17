<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStoreManagementPermission extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists('permissions') || ! $this->db->tableExists('roles_permissions')) return;

        $exists = $this->db->table('permissions')->where('key', 'manage.store')->where('module', 'admin')->countAllResults();
        if ($exists === 0) {
            $this->db->table('permissions')->insert([
                'id' => -300,
                'key' => 'manage.store',
                'module' => 'admin',
                'description' => 'Can manage the store catalog and review orders',
            ]);
        }

        $assigned = $this->db->table('roles_permissions')->where('role_id', 5)->where('permission_id', -300)->countAllResults();
        if ($assigned === 0) {
            $this->db->table('roles_permissions')->insert(['role_id' => 5, 'permission_id' => -300]);
        }
    }

    public function down()
    {
        if ($this->db->tableExists('roles_permissions')) {
            $this->db->table('roles_permissions')->where('permission_id', -300)->delete();
        }
        if ($this->db->tableExists('permissions')) {
            $this->db->table('permissions')->where('id', -300)->delete();
        }
    }
}
