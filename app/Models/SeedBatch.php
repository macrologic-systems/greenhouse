<?php

namespace App\Models;

use CodeIgniter\Model;

class SeedBatch extends Model
{
    protected $table = 'seed_batches';
    protected $primaryKey = 'batch_id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['crop_id', 'supplier', 'seed_quantity', 'purchase_date', 'germination_rate'];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = false;

    // Validation
    protected $validationRules = [
        'crop_id' => 'required|numeric',
        'supplier' => 'permit_empty|string|max_length[150]',
        'seed_quantity' => 'permit_empty|numeric',
        'purchase_date' => 'permit_empty|valid_date',
        'germination_rate' => 'permit_empty|decimal',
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
     * Get the crop for this batch
     */
    public function getCrop()
    {
        return $this->select('seed_batches.*, crops.crop_name, crops.variety')
                    ->join('crops', 'crops.crop_id = seed_batches.crop_id')
                    ->asArray()
                    ->first();
    }
}
