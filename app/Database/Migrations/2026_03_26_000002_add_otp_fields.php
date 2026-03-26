<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddOtpFields extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'otp_code' => [
                'type'       => 'VARCHAR',
                'constraint' => '4',
                'null'       => true,
                'comment'    => '4-digit OTP code for password reset'
            ],
            'otp_expiry' => [
                'type'    => 'DATETIME',
                'null'    => true,
                'comment' => 'When the OTP expires'
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('users', ['otp_code', 'otp_expiry']);
    }
}
