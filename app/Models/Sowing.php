<?php

namespace App\Models;

use CodeIgniter\Model;

class Sowing extends Model
{
    protected $table         = 'sowings';
    protected $primaryKey    = 'sowing_id';
    protected $returnType    = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'order_item_id',
        'tray_id',
        'crop_id',
        'seeds_sown',
        'sown_date',
        'sown_by',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    protected $validationRules = [
        'order_item_id' => 'required|integer',
        'tray_id'       => 'required|integer',
        'crop_id'       => 'required|integer',
        'seeds_sown'    => 'required|integer|greater_than[0]',
        'sown_date'     => 'required|valid_date',
    ];

    protected $validationMessages = [
        'tray_id'    => ['required' => 'Please select a tray'],
        'seeds_sown' => [
            'required'     => 'Number of seeds sown is required',
            'greater_than' => 'Seeds sown must be greater than zero',
        ],
        'sown_date'  => ['required' => 'Sowing date is required'],
    ];

    // Full detail for a single sowing
    public function getWithDetails($sowingId)
    {
        return $this->select('sowings.*, crops.crop_name, trays.tray_code, users.name as sown_by_name')
            ->join('crops', 'crops.crop_id = sowings.crop_id')
            ->join('trays', 'trays.tray_id = sowings.tray_id')
            ->join('users', 'users.user_id = sowings.sown_by', 'left')
            ->where('sowings.sowing_id', $sowingId)
            ->first();
    }

    // All sowings for a given order item
    public function getByOrderItem($orderItemId)
    {
        return $this->select('sowings.*, crops.crop_name, trays.tray_code')
            ->join('crops', 'crops.crop_id = sowings.crop_id')
            ->join('trays', 'trays.tray_id = sowings.tray_id')
            ->where('sowings.order_item_id', $orderItemId)
            ->orderBy('sowings.sown_date', 'ASC')
            ->findAll();
    }

    // All sowings not yet in a germination batch
    

    public function getPendingGermination(): array
    {
        $inBatch = db_connect()
            ->table('germination_batches')
            ->select('sowing_id')
            ->get()->getResultArray();

        $sowingIds = array_column($inBatch, 'sowing_id');

        $builder = $this->select('sowings.*, crops.crop_name as crop_name, trays.tray_code, orders.order_id')
            ->join('crops',       'crops.crop_id = sowings.crop_id')
            ->join('trays',       'trays.tray_id = sowings.tray_id')
            ->join('order_items', 'order_items.order_item_id = sowings.order_item_id')
            ->join('orders',      'orders.order_id = order_items.order_id');

        if (!empty($sowingIds)) {
            $builder->whereNotIn('sowings.sowing_id', $sowingIds);
        }

        return $builder->orderBy('sowings.sown_date', 'ASC')->findAll();
    }
}
