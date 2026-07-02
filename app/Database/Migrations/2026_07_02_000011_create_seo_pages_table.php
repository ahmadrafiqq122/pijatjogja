<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSeoPages extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'page_slug'           => ['type' => 'VARCHAR', 'constraint' => 255, 'unique' => true],
            'meta_title'          => ['type' => 'VARCHAR', 'constraint' => 255],
            'meta_description'    => ['type' => 'TEXT'],
            'keywords'            => ['type' => 'TEXT', 'null' => true],
            'canonical_url'       => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'schema_markup'       => ['type' => 'LONGTEXT', 'null' => true],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', false, true);
        $this->forge->addKey('page_slug');
        $this->forge->createTable('seo_pages');
    }

    public function down()
    {
        $this->forge->dropTable('seo_pages');
    }
}
