<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Adds a recovery email to admin accounts and a table for password reset links.
 */
class AddAdminRecovery extends Migration
{
    public function up()
    {
        $this->forge->addColumn('admins', [
            'email' => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true, 'after' => 'username'],
        ]);

        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'admin_id'   => ['type' => 'INT', 'unsigned' => true],
            'token_hash' => ['type' => 'CHAR', 'constraint' => 64],
            'expires_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('token_hash');
        $this->forge->createTable('password_resets');
    }

    public function down()
    {
        $this->forge->dropTable('password_resets', true);
        $this->forge->dropColumn('admins', 'email');
    }
}
