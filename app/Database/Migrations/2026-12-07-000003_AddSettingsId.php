<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Gives settings a numeric id primary key, like the other tables.
 * name stays unique, so each setting is still stored once.
 */
class AddSettingsId extends Migration
{
    public function up()
    {
        $table = $this->db->prefixTable('settings');

        $this->db->query("ALTER TABLE `{$table}`
            DROP PRIMARY KEY,
            ADD COLUMN `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST,
            ADD UNIQUE KEY `settings_name` (`name`)");
    }

    public function down()
    {
        $table = $this->db->prefixTable('settings');

        $this->db->query("ALTER TABLE `{$table}`
            DROP COLUMN `id`,
            DROP INDEX `settings_name`,
            ADD PRIMARY KEY (`name`)");
    }
}
