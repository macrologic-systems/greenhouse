<?php

namespace App\Models;

use CodeIgniter\Model;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';
    protected $primaryKey = 'log_id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['user_id', 'activity', 'timestamp'];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'timestamp';
    protected $updatedField = null;
    protected $deletedField = null;

    // Validation
    protected $validationRules = [
        'user_id' => 'required|numeric',
        'activity' => 'required|string',
    ];

    protected $validationMessages = [];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = [];
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];

    /**
     * Get activity logs with user details
     */
    public function getActivityDetails(int $logId)
    {
        return $this->select('activity_logs.*, users.name as user_name, users.email as user_email')
                    ->join('users', 'users.user_id = activity_logs.user_id')
                    ->where('activity_logs.log_id', $logId)
                    ->asArray()
                    ->first();
    }

    /**
     * Get user's activity logs
     */
    public function getUserActivityLogs(int $userId, int $limit = 50)
    {
        return $this->where('user_id', $userId)
                    ->orderBy('timestamp', 'DESC')
                    ->limit($limit)
                    ->asArray()
                    ->findAll();
    }

    /**
     * Get recent activity logs
     */
    public function getRecentActivity(int $limit = 50)
    {
        return $this->select('activity_logs.*, users.name as user_name')
                    ->join('users', 'users.user_id = activity_logs.user_id')
                    ->orderBy('activity_logs.timestamp', 'DESC')
                    ->limit($limit)
                    ->asArray()
                    ->findAll();
    }

    /**
     * Log an activity
     */
    public function logActivity(int $userId, string $activity): bool
    {
        return $this->insert([
            'user_id' => $userId,
            'activity' => $activity,
        ]);
    }
}
