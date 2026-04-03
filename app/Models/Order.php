<?php

namespace App\Models;

use CodeIgniter\Model;

class Order extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'order_id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['customer_id', 'order_date', 'status', 'total_amount', 'created_by'];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'order_date';
    protected $updatedField = '';
    protected $deletedField = null;

    // Validation
    protected $validationRules = [
        'customer_id' => 'required|numeric',
        'status' => 'required',
        'total_amount' => 'permit_empty|decimal',
        'created_by' => 'permit_empty|numeric',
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
     * Get order with customer and creator details
     */
    public function getOrderDetails(int $orderId)
    {
        return $this->select('orders.*, customers.name as customer_name, customers.email as customer_email, users.name as created_by_name')
                    ->join('customers', 'customers.customer_id = orders.customer_id')
                    ->join('users', 'users.user_id = orders.created_by', 'left')
                    ->where('orders.order_id', $orderId)
                    ->asArray()
                    ->first();
    }

    /**
     * Get customer's orders
     */
    public function getCustomerOrders(int $customerId)
    {
        return $this->where('customer_id', $customerId)
                    ->orderBy('order_date', 'DESC')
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

    public function getRecentOrders($limit = 10)
    {
        return $this->select('orders.*, customers.name as customer_name')
            ->join('customers', 'customers.customer_id = orders.customer_id')
            ->orderBy('orders.order_date', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    public function getTotalSales()
    {
        $result = $this->selectSum('total_amount')
            ->where('status !=', 'cancelled')
            ->get()
            ->getRowArray();
        return $result['total_amount'] ?? 0;
    }

    public function advanceStatus(int $orderId, string $newStatus)
    {
        // $validStatuses = ['pending', 'greenhouse', 'ready', 'completed', 'cancelled'];
        // if (!in_array($newStatus, $validStatuses)) {
        //     throw new \InvalidArgumentException("Invalid status: $newStatus");
        // }

        return $this->update($orderId, ['status' => $newStatus]);
    }
}
