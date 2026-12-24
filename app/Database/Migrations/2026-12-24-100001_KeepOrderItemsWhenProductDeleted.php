<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class KeepOrderItemsWhenProductDeleted extends Migration
{
    public function up()
    {
        $this->forge->addColumn('order_items', [
            'product_name' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => false, 'default' => '', 'after' => 'product_id'],
        ]);

        $this->db->query('UPDATE order_items SET product_name = (SELECT name FROM products WHERE products.id = order_items.product_id)');

        $this->forge->dropForeignKey('order_items', 'order_items_product_id_foreign');

        $this->forge->modifyColumn('order_items', [
            'product_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
        ]);

        $this->forge->addForeignKey('product_id', 'products', 'id', '', 'SET NULL');
        $this->forge->processIndexes('order_items');
    }

    public function down()
    {
        $this->forge->dropForeignKey('order_items', 'order_items_product_id_foreign');

        $this->forge->dropColumn('order_items', 'product_name');

        $this->forge->modifyColumn('order_items', [
            'product_id' => ['type' => 'INT', 'unsigned' => true, 'null' => false],
        ]);

        $this->forge->addForeignKey('product_id', 'products', 'id');
        $this->forge->processIndexes('order_items');
    }
}
