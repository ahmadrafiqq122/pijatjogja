<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateServicesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'           => ['type' => 'VARCHAR', 'constraint' => 255],
            'slug'           => ['type' => 'VARCHAR', 'constraint' => 255, 'unique' => true],
            'description'    => ['type' => 'LONGTEXT', 'null' => true],
            'benefits'       => ['type' => 'LONGTEXT', 'null' => true],
            'duration'       => ['type' => 'INT', 'comment' => 'in minutes'],
            'price'          => ['type' => 'DECIMAL', 'constraint' => [10, 2]],
            'image'          => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'icon'           => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'display_order'  => ['type' => 'INT', 'default' => 0],
            'is_active'      => ['type' => 'BOOLEAN', 'default' => 1],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', false, true);
        $this->forge->addKey('slug');
        $this->forge->createTable('services');
    }

    public function down()
    {
        $this->forge->dropTable('services');
    }
}
