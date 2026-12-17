<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRealms extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('realms')) return;
        $this->forge->addField([
            'id' => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'realm_name' => ['type' => 'VARCHAR', 'constraint' => 255],
            'realm_capacity' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'default' => 100],
            'char_hostname' => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => '127.0.0.1'],
            'char_username' => ['type' => 'VARCHAR', 'constraint' => 255],
            'char_password' => ['type' => 'TEXT'],
            'char_database' => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => 'characters'],
            'char_port' => ['type' => 'SMALLINT', 'constraint' => 6, 'unsigned' => true, 'default' => 3306],
            'console_hostname' => ['type' => 'VARCHAR', 'constraint' => 255],
            'console_username' => ['type' => 'VARCHAR', 'constraint' => 255],
            'console_password' => ['type' => 'TEXT'],
            'console_port' => ['type' => 'SMALLINT', 'constraint' => 6, 'unsigned' => true, 'default' => 7878],
            'realm_hostname' => ['type' => 'VARCHAR', 'constraint' => 255],
            'realm_port' => ['type' => 'SMALLINT', 'constraint' => 6, 'unsigned' => true, 'default' => 8085],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('realms', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('realms', true);
    }
}
