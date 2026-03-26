<?php

namespace App\Models;

use CodeIgniter\Model;

class User extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'user_id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['name', 'username', 'email', 'phone', 'role', 'password', 'reset_token', 'reset_token_expiry', 'otp_code', 'otp_expiry', 'created_at'];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = null;
    protected $deletedField = null;

    // Validation
    protected $validationRules = [
        'name' => 'required|string|max_length[150]',
        'username' => 'required|string|max_length[100]|is_unique[users.username]',
        'email' => 'required|valid_email|max_length[150]|is_unique[users.email]',
        'phone' => 'permit_empty|string|max_length[50]',
        'role' => 'required|in_list[admin,manager,staff]',
        'password' => 'required|string|min_length[6]',
    ];

    protected $validationRulesUpdate = [
        'name' => 'required|string|max_length[150]',
        'username' => 'required|string|max_length[100]|is_unique[users.username,user_id,{user_id}]',
        'email' => 'required|valid_email|max_length[150]|is_unique[users.email,user_id,{user_id}]',
        'phone' => 'permit_empty|string|max_length[50]',
        'role' => 'required|in_list[admin,manager,staff]',
        'password' => 'permit_empty|string|min_length[6]',
    ];

    protected $validationMessages = [];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = ['hashPassword'];
    protected $afterInsert = [];
    protected $beforeUpdate = ['hashPassword'];
    protected $afterUpdate = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];

    /**
     * Hash password before insert/update
     */
    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password']) && !empty($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_BCRYPT);
        } else {
            // Remove password from data if it's empty (for updates)
            unset($data['data']['password']);
        }
        return $data;
    }

    /**
     * Verify password
     */
    public function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    /**
     * Find user by username
     */
    public function findByUsername(string $username)
    {
        return $this->where('username', $username)->first();
    }

    /**
     * Generate password reset token
     */
    public function generateResetToken(int $userId): string
    {
        $token = bin2hex(random_bytes(32));
        $expiry = date('Y-m-d H:i:s', strtotime('+2 hours'));
        
        $this->update($userId, [
            'reset_token' => $token,
            'reset_token_expiry' => $expiry,
        ]);
        
        return $token;
    }

    /**
     * Verify reset token
     */
    public function verifyResetToken(string $token): ?array
    {
        $user = $this->where('reset_token', $token)
                     ->where('reset_token_expiry >', date('Y-m-d H:i:s'))
                     ->first();
        return $user;
    }

    /**
     * Clear reset token after password change
     */
    public function clearResetToken(int $userId)
    {
        return $this->update($userId, [
            'reset_token' => null,
            'reset_token_expiry' => null,
        ]);
    }

    /**
     * Generate OTP (4-digit code)
     */
    public function generateOTP(int $userId): string
    {
        $otp = str_pad((string)random_int(0, 9999), 4, '0', STR_PAD_LEFT);
        $expiry = date('Y-m-d H:i:s', strtotime('+10 minutes'));
        
        $this->update($userId, [
            'otp_code' => $otp,
            'otp_expiry' => $expiry,
        ]);
        
        return $otp;
    }

    /**
     * Verify OTP code
     */
    public function verifyOTP(int $userId, string $otp): bool
    {
        $user = $this->find($userId);
        
        if (!$user) {
            return false;
        }

        // Check if OTP matches and hasn't expired
        if ($user['otp_code'] === $otp && strtotime($user['otp_expiry']) > time()) {
            return true;
        }

        return false;
    }

    /**
     * Clear OTP after verification
     */
    public function clearOTP(int $userId)
    {
        return $this->update($userId, [
            'otp_code' => null,
            'otp_expiry' => null,
        ]);
    }
}
