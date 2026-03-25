<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUsernameAndResetToken extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'username' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'unique'     => true,
                'comment'    => 'Username for login'
            ],
            'reset_token' => [
                'type'    => 'VARCHAR',
                'constraint' => '255',
                'null'    => true,
                'comment' => 'Password reset token'
            ],
            'reset_token_expiry' => [
                'type'    => 'DATETIME',
                'null'    => true,
                'comment' => 'When the reset token expires'
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('users', ['username', 'reset_token', 'reset_token_expiry']);
    }
}
