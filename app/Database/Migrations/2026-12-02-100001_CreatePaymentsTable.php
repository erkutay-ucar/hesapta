<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePaymentsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'table_name' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'user_id'    => ['type' => 'INT', 'unsigned' => true],
            'amount'     => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'method'     => ['type' => 'VARCHAR', 'constraint' => 10],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('created_at');
        $this->forge->addForeignKey('user_id', 'users', 'id');
        $this->forge->createTable('payments');

        $this->forge->addColumn('orders', [
            'payment_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'after' => 'is_closed'],
        ]);

        $this->forge->addForeignKey('payment_id', 'payments', 'id');
        $this->forge->processIndexes('orders');
    }

    public function down()
    {
        $this->forge->dropForeignKey('orders', 'orders_payment_id_foreign');
        $this->forge->dropColumn('orders', 'payment_id');
        $this->forge->dropTable('payments');
    }
}
