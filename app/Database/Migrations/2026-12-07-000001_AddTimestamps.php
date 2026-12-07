<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Records when each row was created and last changed. The database fills
 * both columns itself, so the app, the seeder and manual edits are all covered.
 */
class AddTimestamps extends Migration
{
    private const TABLES = ['admins', 'settings', 'rooms', 'photos'];

    public function up()
    {
        foreach (self::TABLES as $table) {
            $this->db->query("ALTER TABLE `{$this->db->DBPrefix}{$table}`
                ADD COLUMN `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                ADD COLUMN `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");
        }

        $this->db->query("ALTER TABLE `{$this->db->DBPrefix}password_resets`
            ADD COLUMN `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP");
    }

    public function down()
    {
        foreach (self::TABLES as $table) {
            $this->forge->dropColumn($table, ['created_at', 'updated_at']);
        }

        $this->forge->dropColumn('password_resets', 'created_at');
    }
}
