<?php

namespace App\Models;

use CodeIgniter\Model;

class OTP extends Model
{
    protected $table = 'otps';
    protected $primaryKey = 'otp_id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['user_id', 'otp_code', 'phone', 'is_verified', 'created_at', 'expires_at'];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';

    /**
     * Generate and save OTP for user (5-minute expiry)
     */
    public function generateOTP(int $userId, string $phone): string
    {
        // Generate 4-digit OTP
        $otp = str_pad((string)random_int(0, 9999), 4, '0', STR_PAD_LEFT);
        
        // Set expiry to 5 minutes from now
        $now = new \DateTime();
        $expiresAt = clone $now;
        $expiresAt->modify('+5 minutes');

        $data = [
            'user_id'    => $userId,
            'otp_code'   => $otp,
            'phone'      => $phone,
            'created_at' => $now->format('Y-m-d H:i:s'),
            'expires_at' => $expiresAt->format('Y-m-d H:i:s'),
            'is_verified' => 0,
        ];

        $this->insert($data);

        return $otp;
    }

    /**
     * Verify OTP code for user
     */
    public function verifyOTP(int $userId, string $otpCode): bool
    {
        $now = new \DateTime();
        $currentTime = $now->format('Y-m-d H:i:s');

        $otp = $this->where('user_id', $userId)
                    ->where('otp_code', $otpCode)
                    ->where('expires_at >', $currentTime)
                    ->where('is_verified', 0)
                    ->first();

        if (!$otp) {
            return false;
        }

        // Mark as verified
        $this->update($otp['otp_id'], ['is_verified' => 1]);

        return true;
    }

    /**
     * Get the latest unverified OTP for a user
     */
    public function getLatestOTP(int $userId): ?array
    {
        $now = new \DateTime();
        $currentTime = $now->format('Y-m-d H:i:s');

        return $this->where('user_id', $userId)
                    ->where('expires_at >', $currentTime)
                    ->where('is_verified', 0)
                    ->orderBy('created_at', 'DESC')
                    ->first();
    }

    /**
     * Delete OTP after successful password reset
     */
    public function deleteOTP(int $userId, string $otpCode): bool
    {
        return $this->where('user_id', $userId)
                    ->where('otp_code', $otpCode)
                    ->delete();
    }

    /**
     * Delete all OTPs for user
     */
    public function deleteUserOTPs(int $userId): bool
    {
        return $this->where('user_id', $userId)->delete();
    }

    /**
     * Clean expired OTPs
     */
    public function cleanExpiredOTPs(): int
    {
        $now = new \DateTime();
        $currentTime = $now->format('Y-m-d H:i:s');

        return $this->where('expires_at <=', $currentTime)->delete();
    }
}
