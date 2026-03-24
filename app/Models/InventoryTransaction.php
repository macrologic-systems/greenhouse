<?php

namespace App\Models;

use CodeIgniter\Model;

class InventoryTransaction extends Model
{
    protected $table = 'inventory_transactions';
    protected $primaryKey = 'transaction_id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['item_id', 'quantity', 'transaction_type', 'transaction_date', 'recorded_by'];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'transaction_date';
    protected $updatedField = null;
    protected $deletedField = null;

    // Validation
    protected $validationRules = [
        'item_id' => 'required|numeric',
        'quantity' => 'required|numeric',
        'transaction_type' => 'required|in_list[in,out]',
        'recorded_by' => 'required|numeric',
    ];

    protected $validationMessages = [];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = [];
    protected $afterInsert = ['updateStock'];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];

    /**
     * Update inventory item stock after transaction
     */
    protected function updateStock(array $data)
    {
        $inventoryItemModel = model('InventoryItem');
        $quantity = $data['data']['quantity'];
        $type = $data['data']['transaction_type'];

        if ($type === 'in') {
            $inventoryItemModel->updateStock($data['data']['item_id'], $quantity);
        } else {
            $inventoryItemModel->updateStock($data['data']['item_id'], -$quantity);
        }

        return $data;
    }

    /**
     * Get transaction details with item and user info
     */
    public function getTransactionDetails(int $transactionId)
    {
        return $this->select('inventory_transactions.*, inventory_items.item_name, users.name as recorded_by_name')
                    ->join('inventory_items', 'inventory_items.item_id = inventory_transactions.item_id')
                    ->join('users', 'users.user_id = inventory_transactions.recorded_by')
                    ->where('inventory_transactions.transaction_id', $transactionId)
                    ->asArray()
                    ->first();
    }
}
