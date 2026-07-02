<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateServiceAreasTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'             => ['type' => 'VARCHAR', 'constraint' => 255],
            'slug'             => ['type' => 'VARCHAR', 'constraint' => 255, 'unique' => true],
            'description'      => ['type' => 'LONGTEXT', 'null' => true],
            'image'            => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'seo_title'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'seo_description'  => ['type' => 'TEXT', 'null' => true],
            'is_active'        => ['type' => 'BOOLEAN', 'default' => 1],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', false, true);
        $this->forge->addKey('slug');
        $this->forge->createTable('service_areas');
    }

    public function down()
    {
        $this->forge->dropTable('service_areas');
    }
}
