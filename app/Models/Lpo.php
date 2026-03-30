<?php

namespace App\Models;

use CodeIgniter\Model;

class Lpo extends Model
{
    protected $table         = 'lpos';
    protected $primaryKey    = 'lpo_id';
    protected $returnType    = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'order_id',
        'lpo_number',
        'type',
        'supplier',
        'amount',
        'status',
        'issued_date',
        'created_by',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    protected $validationRules = [
        'order_id'   => 'required|integer',
        'lpo_number' => 'required|max_length[50]',
        'type'       => 'required|in_list[partial,full]',
        'amount'     => 'required|decimal',
        'status'     => 'required|in_list[draft,sent,fulfilled]',
    ];

    protected $validationMessages = [
        'order_id'   => ['required' => 'Order is required'],
        'lpo_number' => ['required' => 'LPO number is required'],
        'type'       => ['required' => 'LPO type is required'],
        'amount'     => ['required' => 'Amount is required'],
    ];

    // Get all LPOs for a given order, joined with creator name
    public function getByOrder($orderId)
    {
        return $this->select('lpos.*, users.name as created_by_name')
                    ->join('users', 'users.user_id = lpos.created_by', 'left')
                    ->where('lpos.order_id', $orderId)
                    ->orderBy('lpos.created_at', 'ASC')
                    ->findAll();
    }
}
