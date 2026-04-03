<?php

namespace App\Models;

use CodeIgniter\Model;

class LpoItem extends Model
{
    protected $table         = 'lpo_items';
    protected $primaryKey    = 'lpo_item_id';
    protected $returnType    = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'lpo_id',
        'crop_id',
        'quantity',
        'unit_cost',
    ];

    protected $useTimestamps = false;

    protected $validationRules = [
        'lpo_id'    => 'required|integer',
        'crop_id'   => 'required|integer',
        'quantity'  => 'required|integer|greater_than[0]',
        'unit_cost' => 'required|decimal',
    ];

    public function getByLpo($lpoId)
    {
        return $this->select('lpo_items.*, crops.crop_name as crop_name')
            ->join('crops', 'crops.crop_id = lpo_items.crop_id')
            ->where('lpo_id', $lpoId)
            ->findAll();
    }
}
