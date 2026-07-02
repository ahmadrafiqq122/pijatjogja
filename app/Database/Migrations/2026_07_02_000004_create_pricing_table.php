<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePricingTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'service_id'      => ['type' => 'INT', 'unsigned' => true],
            'package_name'    => ['type' => 'VARCHAR', 'constraint' => 255],
            'duration'        => ['type' => 'INT', 'comment' => 'in minutes'],
            'price'           => ['type' => 'DECIMAL', 'constraint' => [10, 2]],
            'description'     => ['type' => 'TEXT', 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', false, true);
        $this->forge->addForeignKey('service_id', 'services', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('pricing');
    }

    public function down()
    {
        $this->forge->dropTable('pricing');
    }
}
