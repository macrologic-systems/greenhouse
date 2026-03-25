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
    protected $allowedFields = ['name', 'email', 'phone', 'role', 'password', 'created_at'];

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
        'email' => 'required|valid_email|max_length[150]|is_unique[users.email,user_id,{user_id}]',
        'phone' => 'permit_empty|string|max_length[50]',
        'role' => 'required|in_list[admin,manager,staff]',
        'password' => 'required|string|min_length[6]',
    ];

    protected $validationRulesUpdate = [
        'name' => 'required|string|max_length[150]',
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
}
