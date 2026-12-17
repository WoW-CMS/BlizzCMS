<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCmsUserTokens extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('users_tokens')) return;

        $this->forge->addField([
            'id' => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'user_id' => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true],
            'chooser' => ['type' => 'VARCHAR', 'constraint' => 32],
            'hash' => ['type' => 'VARCHAR', 'constraint' => 128],
            'type' => ['type' => 'VARCHAR', 'constraint' => 32],
            'data' => ['type' => 'MEDIUMTEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'expires_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['user_id', 'type']);
        $this->forge->addUniqueKey('chooser');
        $this->forge->createTable('users_tokens', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('users_tokens', true);
    }
}
