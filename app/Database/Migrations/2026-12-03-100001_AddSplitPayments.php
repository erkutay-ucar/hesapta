<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSplitPayments extends Migration
{
    public function up()
    {
        $this->forge->addColumn('order_items', [
            'paid_quantity' => ['type' => 'INT', 'unsigned' => true, 'null' => false, 'default' => 0, 'after' => 'quantity'],
        ]);

        $this->forge->addColumn('payments', [
            'table_id'    => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'after' => 'id'],
            'bill_closed' => ['type' => 'TINYINT', 'constraint' => 1, 'null' => false, 'default' => 0, 'after' => 'method'],
        ]);

        $this->db->table('payments')->set('bill_closed', 1)->update();

        $this->forge->addForeignKey('table_id', 'restaurant_tables', 'id', '', 'SET NULL');
        $this->forge->processIndexes('payments');
    }

    public function down()
    {
        $this->forge->dropForeignKey('payments', 'payments_table_id_foreign');
        $this->forge->dropColumn('payments', ['table_id', 'bill_closed']);
        $this->forge->dropColumn('order_items', 'paid_quantity');
    }
}
