<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>


<?php if (session()->has('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header pb-0 d-flex justify-content-between align-items-center">
        <h6>Inventory table</h6>
        <div class="col-md-4 text-end">
            <a href="<?= route_to('inventory.create') ?>" class="btn btn-primary">
                <i class="ni ni-fat-add me-2"></i>Add Item
            </a>
        </div>
    </div>
    <div class="class-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">
            <table class="table align-items-center mb-0">
                <thead>
                    <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Item Name</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Category</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Current Stock</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Reorder Level</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Unit</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($items)): ?>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td class="ps-2">
                                    <p class="text-secondary text-xs font-weight-bold ps-3"><?= esc($item['item_name']) ?></p>
                                </td>
                                <td class="align-middle text-center">
                                    <p class="text-secondary text-xs "><?= esc($item['category'] ?? '-') ?></p>
                                </td>
                                <td class="align-middle text-center">
                                    <p class="text-secondary text-xs font-weight-bold"><?= $item['current_stock'] ?></p>
                                </td>
                                <td class="align-middle text-center">
                                    <p class="text-secondary text-xs "><?= $item['reorder_level'] ?></p>
                                </td>
                                <td class="align-middle text-center">
                                    <p class="text-secondary text-xs "><?= esc($item['unit'] ?? '-') ?></p>
                                </td>
                                <td class="align-middle text-center text-sm">
                                    <?php if ($item['current_stock'] <= $item['reorder_level']): ?>
                                        <span class="badge badge-sm bg-gradient-danger">Low Stock</span>
                                    <?php else: ?>
                                        <span class="badge badge-sm bg-gradient-success">In Stock</span>
                                    <?php endif; ?>
                                </td>
                                <td class="d-flex justify-content-center gap-2 align-items-center">
                                    <a href="<?= route_to('inventory.edit', $item['item_id']) ?>" class="btn btn-sm btn-info ">Edit</a>
                                    <form action="<?= route_to('inventory.delete', $item['item_id']) ?>" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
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

</div>

<?= $this->endSection() ?>