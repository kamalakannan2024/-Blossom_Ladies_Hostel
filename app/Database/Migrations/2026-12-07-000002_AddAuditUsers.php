<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Records which admin created and last changed each row.
 * NULL means the row came from the seeder, the CLI or a manual edit.
 */
class AddAuditUsers extends Migration
{
    private const TABLES = ['admins', 'settings', 'rooms', 'photos'];

    public function up()
    {
        foreach (self::TABLES as $table) {
            $this->forge->addColumn($table, [
                'created_by' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
                'updated_by' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            ]);
        }
    }

    public function down()
    {
        foreach (self::TABLES as $table) {
            $this->forge->dropColumn($table, ['created_by', 'updated_by']);
        }
    }
}
