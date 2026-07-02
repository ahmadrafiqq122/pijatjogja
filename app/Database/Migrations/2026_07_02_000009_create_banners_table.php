<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBannersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'title'           => ['type' => 'VARCHAR', 'constraint' => 255],
            'subtitle'        => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'image'           => ['type' => 'VARCHAR', 'constraint' => 255],
            'url'             => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'display_order'   => ['type' => 'INT', 'default' => 0],
            'is_active'       => ['type' => 'BOOLEAN', 'default' => 1],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', false, true);
        $this->forge->createTable('banners');
    }

    public function down()
    {
        $this->forge->dropTable('banners');
    }
}
