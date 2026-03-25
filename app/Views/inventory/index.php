<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<div class="row mb-4">
    <div class="col-md-8">
        <h3 class="mb-0"><?= $heading ?? 'Inventory' ?></h3>
    </div>
    <div class="col-md-4 text-end">
        <a href="<?= route_to('inventory.create') ?>" class="btn btn-primary">
            <i class="ni ni-fat-add me-2"></i>Add Item
        </a>
    </div>
</div>

<?php if (session()->has('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="text-sm font-weight-bold">Item Name</th>
                    <th class="text-sm font-weight-bold">Category</th>
                    <th class="text-sm font-weight-bold">Current Stock</th>
                    <th class="text-sm font-weight-bold">Reorder Level</th>
                    <th class="text-sm font-weight-bold">Unit</th>
                    <th class="text-sm font-weight-bold">Status</th>
                    <th class="text-sm font-weight-bold">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($items)): ?>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td>
                                <p class="text-sm font-weight-bold mb-0"><?= esc($item['item_name']) ?></p>
                            </td>
                            <td>
                                <p class="text-sm text-secondary mb-0"><?= esc($item['category'] ?? '-') ?></p>
                            </td>
                            <td>
                                <p class="text-sm font-weight-bold mb-0"><?= $item['current_stock'] ?></p>
                            </td>
                            <td>
                                <p class="text-sm text-secondary mb-0"><?= $item['reorder_level'] ?></p>
                            </td>
                            <td>
                                <p class="text-sm text-secondary mb-0"><?= esc($item['unit'] ?? '-') ?></p>
                            </td>
                            <td>
                                <?php if ($item['current_stock'] <= $item['reorder_level']): ?>
                                    <span class="badge bg-danger">Low Stock</span>
                                <?php else: ?>
                                    <span class="badge bg-success">In Stock</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= route_to('inventory.edit', $item['id']) ?>" class="btn btn-sm btn-info">Edit</a>
                                <form action="<?= route_to('inventory.delete', $item['id']) ?>" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <p class="text-muted">No inventory items found. <a href="<?= route_to('inventory.create') ?>">Add one now</a></p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
