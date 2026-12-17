<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateShopProducts extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('shop_products')) return;
        $this->forge->addField([
            'id' => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 120],
            'description' => ['type' => 'TEXT', 'null' => true],
            'item_entry' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'default' => 0],
            'dp_price' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'default' => 0],
            'vp_price' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'default' => 0],
            'image' => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => ''],
            'enabled' => ['type' => 'TINYINT', 'constraint' => 1, 'unsigned' => true, 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('enabled');
        $this->forge->createTable('shop_products', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('shop_products', true);
    }
}
