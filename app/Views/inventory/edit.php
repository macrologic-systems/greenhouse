<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header pb-0 p-3">
                <h6><?= $heading ?? 'Edit Inventory Item' ?></h6>
            </div>
            <div class="card-body p-4">
                <form action="<?= route_to('inventory.update', $item['id']) ?>" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="PUT">

                    <div class="mb-3">
                        <label for="item_name" class="form-label">Item Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control <?= (session('errors.item_name')) ? 'is-invalid' : '' ?>" 
                               id="item_name" name="item_name" value="<?= old('item_name', $item['item_name']) ?>" required>
                        <?php if (session('errors.item_name')): ?>
                            <div class="invalid-feedback"><?= session('errors.item_name') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="category" class="form-label">Category</label>
                        <input type="text" class="form-control" id="category" name="category" value="<?= old('category', $item['category']) ?>">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="current_stock" class="form-label">Current Stock <span class="text-danger">*</span></label>
                            <input type="number" class="form-control <?= (session('errors.current_stock')) ? 'is-invalid' : '' ?>" 
                                   id="current_stock" name="current_stock" value="<?= old('current_stock', $item['current_stock']) ?>" min="0" required>
                            <?php if (session('errors.current_stock')): ?>
                                <div class="invalid-feedback"><?= session('errors.current_stock') ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="reorder_level" class="form-label">Reorder Level <span class="text-danger">*</span></label>
                            <input type="number" class="form-control <?= (session('errors.reorder_level')) ? 'is-invalid' : '' ?>" 
                                   id="reorder_level" name="reorder_level" value="<?= old('reorder_level', $item['reorder_level']) ?>" min="0" required>
                            <?php if (session('errors.reorder_level')): ?>
                                <div class="invalid-feedback"><?= session('errors.reorder_level') ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="unit" class="form-label">Unit</label>
                        <input type="text" class="form-control" id="unit" name="unit" value="<?= old('unit', $item['unit']) ?>" placeholder="e.g., kg, liters, pieces">
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?= route_to('inventory') ?>" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Item</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
