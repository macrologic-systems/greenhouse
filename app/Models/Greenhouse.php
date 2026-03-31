<?php

namespace App\Models;

use CodeIgniter\Model;

class Greenhouse extends Model
{
    protected $table = 'greenhouses';
    protected $primaryKey = 'greenhouse_id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['name', 'location', 'size', 'manager_id'];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = false;

    // Dashboard metrics
    public function getTotalCount()
    {
        return $this->countAll();
    }

    public function getWithManager()
    {
        return $this->select('greenhouses.*, users.name as manager_name')
            ->join('users', 'users.user_id = greenhouses.manager_id', 'left')
            ->get()
            ->getResultArray();
    }

    // Validation
    protected $validationRules = [
        'name' => 'required|string|max_length[150]',
        'location' => 'permit_empty|string|max_length[255]',
        'size' => 'permit_empty|decimal',
        'manager_id' => 'permit_empty|numeric',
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
     * Get the manager of this greenhouse
     */
    public function getManager()
    {
        return $this->select('greenhouses.*, users.name as manager_name, users.email as manager_email')
            ->join('users', 'users.user_id = greenhouses.manager_id', 'left')
            ->asArray()
            ->first();
    }

    public function getByGreenhouse(int $greenhouseId): array
    {
        return $this->select('order_items.*, crops.crop_name, orders.order_date, orders.status, customers.name as customer_name')
            ->join('crops',     'crops.crop_id = order_items.crop_id')
            ->join('orders',    'orders.order_id = order_items.order_id')
            ->join('customers', 'customers.customer_id = orders.customer_id')
            ->where('order_items.greenhouse_id', $greenhouseId)
            ->orderBy('orders.order_date', 'ASC')
            ->findAll();
    }
}
