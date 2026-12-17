<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLoginThrottle extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('throttle')) return;

        $this->forge->addField([
            'ip' => ['type' => 'VARCHAR', 'constraint' => 45],
            'attempts' => ['type' => 'TINYINT', 'constraint' => 4, 'unsigned' => true, 'default' => 0],
            'reset_at' => ['type' => 'DATETIME', 'null' => true],
            'unlock_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('ip', true);
        $this->forge->createTable('throttle', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('throttle', true);
    }
}
