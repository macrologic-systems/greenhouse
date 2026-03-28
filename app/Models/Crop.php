<?php

namespace App\Models;

use CodeIgniter\Model;

class Crop extends Model
{
    protected $table = 'crops';
    protected $primaryKey = 'crop_id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['crop_name', 'variety', 'description', 'price_per_seedling'];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = false;

    // Validation
    protected $validationRules = [
        'crop_name' => 'required|string|max_length[150]',
        'variety' => 'permit_empty|string|max_length[150]',
        'description' => 'permit_empty|string',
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
}
