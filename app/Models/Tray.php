<?php

namespace App\Models;

use CodeIgniter\Model;

class Tray extends Model
{
    protected $table         = 'trays';
    protected $primaryKey    = 'tray_id';
    protected $returnType    = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'tray_code',
        'capacity',
    ];

    protected $useTimestamps = false;

    protected $validationRules = [
        'tray_code' => 'required|max_length[50]|is_unique[trays.tray_code,tray_id,{tray_id}]',
        'capacity'  => 'required|integer|greater_than[0]',
    ];

    protected $validationMessages = [
        'tray_code' => [
            'required'  => 'Tray code is required',
            'is_unique' => 'This tray code already exists',
        ],
        'capacity' => [
            'required'     => 'Capacity is required',
            'greater_than' => 'Capacity must be greater than zero',
        ],
    ];

    // Get trays not currently in use by an active sowing
    public function getAvailable()
    {
        $usedTrayIds = db_connect()
            ->table('sowings')
            ->select('tray_id')
            ->get()->getResultArray();

        $usedIds = array_column($usedTrayIds, 'tray_id');

        $builder = $this->orderBy('tray_code', 'ASC');

        if (!empty($usedIds)) {
            $builder = $builder->whereNotIn('tray_id', $usedIds);
        }

        return $builder->findAll();
    }
}
