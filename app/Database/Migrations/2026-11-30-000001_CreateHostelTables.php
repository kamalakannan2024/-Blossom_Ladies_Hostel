<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateHostelTables extends Migration
{
    public function up()
    {
        $id        = ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true];
        $sortOrder = ['type' => 'INT', 'default' => 0];

        $this->forge->addField([
            'id'            => $id,
            'username'      => ['type' => 'VARCHAR', 'constraint' => 50],
            'password_hash' => ['type' => 'VARCHAR', 'constraint' => 255],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('username');
        $this->forge->createTable('admins');

        $this->forge->addField([
            'name'  => ['type' => 'VARCHAR', 'constraint' => 60],
            'value' => ['type' => 'TEXT'],
        ]);
        $this->forge->addPrimaryKey('name');
        $this->forge->createTable('settings');

        $this->forge->addField([
            'id'           => $id,
            'sharing'      => ['type' => 'TINYINT', 'unsigned' => true],
            'is_available' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'sort_order'   => $sortOrder,
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('rooms');

        $this->forge->addField([
            'id'         => $id,
            'image'      => ['type' => 'VARCHAR', 'constraint' => 255],
            'title'      => ['type' => 'VARCHAR', 'constraint' => 100, 'default' => ''],
            'placement'  => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'gallery'],
            'sort_order' => $sortOrder,
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('photos');
    }

    public function down()
    {
        foreach (['photos', 'rooms', 'settings', 'admins'] as $table) {
            $this->forge->dropTable($table, true);
        }
    }
}
