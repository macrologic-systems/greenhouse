<?php

namespace App\Models;

use CodeIgniter\Model;

class InventoryItem extends Model
{
    protected $table = 'inventory_items';
    protected $primaryKey = 'item_id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['item_name', 'category', 'unit', 'current_stock', 'reorder_level'];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = false;

    // Validation
    protected $validationRules = [
        'item_name' => 'required|string|max_length[150]',
        'category' => 'permit_empty|string|max_length[150]',
        'unit' => 'permit_empty|string|max_length[50]',
        'current_stock' => 'required|numeric',
        'reorder_level' => 'required|numeric',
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
     * Check if item needs reordering
     */
    public function needsReorder(int $itemId): bool
    {
        $item = $this->find($itemId);
        return $item && $item['current_stock'] <= $item['reorder_level'];
    }

    /**
     * Update stock
     */
    public function updateStock(int $itemId, int $quantity): bool
    {
        $item = $this->find($itemId);
        if (!$item) {
            return false;
        }

        $newStock = $item['current_stock'] + $quantity;
        return $this->update($itemId, ['current_stock' => $newStock]);
    }
}
