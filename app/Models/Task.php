<?php

namespace App\Models;

use CodeIgniter\Model;

class Task extends Model
{
    protected $table = 'tasks';
    protected $primaryKey = 'task_id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['title', 'description', 'assigned_to', 'greenhouse_id', 'status', 'due_date', 'created_at'];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = null;
    protected $deletedField = null;

    // Validation
    protected $validationRules = [
        'title' => 'required|string|max_length[255]',
        'description' => 'permit_empty|string',
        'assigned_to' => 'permit_empty|numeric',
        'greenhouse_id' => 'permit_empty|numeric',
        'status' => 'permit_empty|in_list[pending,in_progress,completed,cancelled]',
        'due_date' => 'permit_empty|valid_date',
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
     * Get task with assignee and greenhouse details
     */
    public function getTaskDetails(int $taskId)
    {
        return $this->select('tasks.*, users.name as assigned_to_name, users.email as assigned_to_email, greenhouses.name as greenhouse_name')
                    ->join('users', 'users.user_id = tasks.assigned_to', 'left')
                    ->join('greenhouses', 'greenhouses.greenhouse_id = tasks.greenhouse_id', 'left')
                    ->where('tasks.task_id', $taskId)
                    ->asArray()
                    ->first();
    }

    /**
     * Get tasks assigned to a user
     */
    public function getUserTasks(int $userId, string $status = null)
    {
        $query = $this->where('assigned_to', $userId);

        if ($status) {
            $query = $query->where('status', $status);
        }

        return $query->orderBy('due_date', 'ASC')
                    ->asArray()
                    ->findAll();
    }

    /**
     * Get overdue tasks
     */
    public function getOverdueTasks()
    {
        return $this->where('status !=', 'completed')
                    ->where('due_date <', date('Y-m-d'))
                    ->asArray()
                    ->findAll();
    }

    /**
     * Dashboard metrics
     */
    public function getTotalCount()
    {
        return $this->countAll();
    }

    public function getPendingCount()
    {
        return $this->where('status', 'pending')->countAllResults();
    }

    public function getInProgressCount()
    {
        return $this->where('status', 'in_progress')->countAllResults();
    }

    public function getRecentTasks($limit = 10)
    {
        return $this->select('tasks.*, users.name as assigned_name, greenhouses.name as greenhouse_name')
            ->join('users', 'users.user_id = tasks.assigned_to', 'left')
            ->join('greenhouses', 'greenhouses.greenhouse_id = tasks.greenhouse_id', 'left')
            ->orderBy('tasks.created_at', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }
}
