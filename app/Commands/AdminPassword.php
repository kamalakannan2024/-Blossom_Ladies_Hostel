<?php

namespace App\Commands;

use App\Models\AdminModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class AdminPassword extends BaseCommand
{
    protected $group       = 'Hostel';
    protected $name        = 'admin:password';
    protected $description = 'Sets a new random password for an admin account (use if it is forgotten).';
    protected $usage       = 'admin:password [username]';

    public function run(array $params)
    {
        $username = $params[0] ?? 'admin';
        $admins   = new AdminModel();
        $admin    = $admins->where('username', $username)->first();

        if ($admin === null) {
            CLI::error('No admin account named "' . $username . '".');

            return EXIT_ERROR;
        }

        $password = bin2hex(random_bytes(6));
        $admins->update($admin['id'], ['password_hash' => password_hash($password, PASSWORD_DEFAULT)]);

        CLI::write('New password for ' . $username . ': ' . $password, 'green');
    }
}
