<?php

namespace App\Models;

use CodeIgniter\Model;

class GerminationBatch extends Model
{
    protected $table         = 'germination_batches';
    protected $primaryKey    = 'batch_id';
    protected $returnType    = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'sowing_id',
        'chamber_label',
        'entered_at',
        'expected_out',
        'exited_at',
        'germination_rate',
        'notes',
        'created_by',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    protected $validationRules = [
        'sowing_id'     => 'required|integer',
        'chamber_label' => 'permit_empty|max_length[100]',
        'entered_at'    => 'required|valid_date',
        'expected_out'  => 'permit_empty|valid_date',
        'germination_rate' => 'permit_empty|decimal',
    ];

    protected $validationMessages = [
        'sowing_id'  => ['required' => 'Sowing record is required'],
        'entered_at' => ['required' => 'Entry date is required'],
    ];

    // Batches still inside the chamber (not yet exited)
    public function getActive()
    {
        return $this->select('germination_batches.*, sowings.seeds_sown, sowings.sown_date, crops.name as crop_name, trays.tray_code, users.name as created_by_name')
                    ->join('sowings', 'sowings.sowing_id = germination_batches.sowing_id')
                    ->join('crops',   'crops.crop_id = sowings.crop_id')
                    ->join('trays',   'trays.tray_id = sowings.tray_id')
                    ->join('users',   'users.user_id = germination_batches.created_by', 'left')
                    ->where('germination_batches.exited_at', null)
                    ->orderBy('germination_batches.entered_at', 'ASC')
                    ->findAll();
    }

    // Batches that have exited the chamber
    public function getCompleted()
    {
        return $this->select('germination_batches.*, sowings.seeds_sown, crops.name as crop_name, trays.tray_code')
                    ->join('sowings', 'sowings.sowing_id = germination_batches.sowing_id')
                    ->join('crops',   'crops.crop_id = sowings.crop_id')
                    ->join('trays',   'trays.tray_id = sowings.tray_id')
                    ->whereNotNull('germination_batches.exited_at')
                    ->orderBy('germination_batches.exited_at', 'DESC')
                    ->findAll();
    }

    // Full detail for a single batch
    public function getWithDetails($batchId)
    {
        return $this->select('germination_batches.*, sowings.seeds_sown, sowings.sown_date, crops.name as crop_name, trays.tray_code, users.name as created_by_name')
                    ->join('sowings', 'sowings.sowing_id = germination_batches.sowing_id')
                    ->join('crops',   'crops.crop_id = sowings.crop_id')
                    ->join('trays',   'trays.tray_id = sowings.tray_id')
                    ->join('users',   'users.user_id = germination_batches.created_by', 'left')
                    ->where('germination_batches.batch_id', $batchId)
                    ->first();
    }
}
