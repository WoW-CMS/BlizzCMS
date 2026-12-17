<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCmsUsers extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('users')) return;

        $this->forge->addField([
            'id' => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'nickname' => ['type' => 'VARCHAR', 'constraint' => 255],
            'username' => ['type' => 'VARCHAR', 'constraint' => 255],
            'email' => ['type' => 'VARCHAR', 'constraint' => 255],
            'password' => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => ''],
            'role' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'default' => 0],
            'dp' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'default' => 0],
            'vp' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'default' => 0],
            'avatar' => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => ''],
            'language' => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => 'english'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nickname');
        $this->forge->addUniqueKey('username');
        $this->forge->addUniqueKey('email');
        $this->forge->createTable('users', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('users', true);
    }
}
