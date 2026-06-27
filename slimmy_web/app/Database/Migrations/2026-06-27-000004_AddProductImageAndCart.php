<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddProductImageAndCart extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('image_url', 'products')) {
            $this->forge->addColumn('products', [
                'image_url' => [
                    'type'       => 'VARCHAR',
                    'constraint' => '500',
                    'null'       => true,
                    'after'      => 'description',
                ],
            ]);
        }

        if (! $this->db->tableExists('cart_items')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'user_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'product_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'quantity' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'default'    => 1,
                ],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey(['user_id', 'product_id']);
            $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
            $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'CASCADE');
            $this->forge->createTable('cart_items');
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('image_url', 'products')) {
            $this->forge->dropColumn('products', 'image_url');
        }

        $this->forge->dropTable('cart_items', true);
    }
}
