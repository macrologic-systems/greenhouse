<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItem extends Model
{
    protected $table = 'order_items';
    protected $primaryKey = 'order_item_id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['order_id', 'crop_id', 'quantity', 'price_per_unit', 'greenhose_id'];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = false;

    // Validation
    protected $validationRules = [
        'order_id' => 'required|numeric',
        'crop_id' => 'required|numeric',
        'quantity' => 'required|numeric',
        'price_per_unit' => 'required|decimal',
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
     * Get order items with tray and crop details
     */
    public function getOrderItemsDetails(int $orderId)
    {
        return $this->select('order_items.*, seedling_trays.tray_quantity, crops.crop_name, crops.variety, seed_batches.supplier')
            ->join('seedling_trays', 'seedling_trays.tray_id = order_items.tray_id')
            ->join('seed_batches', 'seed_batches.batch_id = seedling_trays.batch_id')
            ->join('crops', 'crops.crop_id = seed_batches.crop_id')
            ->where('order_items.order_id', $orderId)
            ->asArray()
            ->findAll();
    }

    /**
     * Calculate total for an order item
     */
    public function calculateTotal(int $quantity, float $pricePerUnit): float
    {
        return $quantity * $pricePerUnit;
    }

    public function getByGreenhouse(int $greenhouseId): array
    {
        return $this->select('order_items.*, crops.crop_name, orders.order_date, customers.name as customer_name')
            ->join('crops',     'crops.crop_id = order_items.crop_id')
            ->join('orders',    'orders.order_id = order_items.order_id')
            ->join('customers', 'customers.customer_id = orders.customer_id')
            ->where('order_items.greenhouse_id', $greenhouseId)
            ->orderBy('orders.order_date', 'ASC')
            ->findAll();
    }

    public function getUnassigned(): array
    {
        return $this->select('order_items.*, crops.crop_name, orders.order_date, customers.name as customer_name')
            ->join('crops',     'crops.crop_id = order_items.crop_id')
            ->join('orders',    'orders.order_id = order_items.order_id')
            ->join('customers', 'customers.customer_id = orders.customer_id')
            ->where('order_items.greenhouse_id', null)
            ->whereIn('orders.status', ['greenhouse', 'ready', 'completed'])
            ->orderBy('orders.order_date', 'ASC')
            ->findAll();
    }
}
