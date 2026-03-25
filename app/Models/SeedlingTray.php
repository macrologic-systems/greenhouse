<?php

namespace App\Models;

use CodeIgniter\Model;

class SeedlingTray extends Model
{
    protected $table = 'seedling_trays';
    protected $primaryKey = 'tray_id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['batch_id', 'greenhouse_id', 'tray_quantity', 'planting_date', 'expected_ready_date', 'status'];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = false;

    // Dashboard metrics
    public function getTotalCount()
    {
        return $this->countAll();
    }

    public function getReadyCount()
    {
        return $this->where('status', 'ready')->countAllResults();
    }

    public function getTotalSeedlings()
    {
        $result = $this->selectSum('tray_quantity')
            ->get()
            ->getRowArray();
        return $result['tray_quantity'] ?? 0;
    }

    public function getStatusCounts()
    {
        return $this->select("status, COUNT(*) as count, SUM(tray_quantity) as total_trays")
            ->groupBy('status')
            ->get()
            ->getResultArray();
    }

    public function getReadyTrays()
    {
        return $this->select('seedling_trays.*, crops.crop_name, greenhouses.name as greenhouse_name')
            ->join('seed_batches', 'seed_batches.batch_id = seedling_trays.batch_id')
            ->join('crops', 'crops.crop_id = seed_batches.crop_id')
            ->join('greenhouses', 'greenhouses.greenhouse_id = seedling_trays.greenhouse_id')
            ->where('seedling_trays.status', 'ready')
            ->get()
            ->getResultArray();
    }

    // Validation
    protected $validationRules = [
        'batch_id' => 'required|numeric',
        'greenhouse_id' => 'required|numeric',
        'tray_quantity' => 'required|numeric',
        'planting_date' => 'required|valid_date',
        'expected_ready_date' => 'permit_empty|valid_date',
        'status' => 'permit_empty|in_list[planted,growing,ready,sold,discarded]',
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
     * Get details of the batch and crop
     */
    public function getBatchDetails()
    {
        return $this->select('seedling_trays.*, seed_batches.crop_id, crops.crop_name, crops.variety, greenhouses.name as greenhouse_name')
                    ->join('seed_batches', 'seed_batches.batch_id = seedling_trays.batch_id')
                    ->join('crops', 'crops.crop_id = seed_batches.crop_id')
                    ->join('greenhouses', 'greenhouses.greenhouse_id = seedling_trays.greenhouse_id')
                    ->asArray()
                    ->first();
    }
}
