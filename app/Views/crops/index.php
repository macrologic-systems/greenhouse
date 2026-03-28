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
        <h6>Crops Table</h6>
        <div class="col-md-4 text-end">
            <a href="<?= route_to('crops.create') ?>" class="btn btn-primary">
                <i class="ni ni-fat-add me-2"></i>Add Crop
            </a>
        </div>
    </div>
    <div class="class-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">
            <table class="table align-items-center mb-0">
                <thead>
                    <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Name</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Name</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Variety</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Description</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Price per Seedling</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($crops)): ?>
                        <?php foreach ($crops as $crop): ?>
                            <tr>
                                <td class="ps-2">
                                    <p class="text-xs font-weight-bold ps-3"><?= esc($crop['crop_id']) ?></p>
                                </td>
                                <td class="align-middle text-center">
                                    <p class="text-secondary text-sm font-weight-bold"><?= esc($crop['crop_name'] ?? '-') ?></p>
                                </td>
                                <td class="align-middle text-center">
                                    <p class="text-secondary text-xs"><?= esc($crop['variety'] ?? '-') ?></p>
                                </td>
                                <td class="align-middle text-center">
                                    <p class="text-secondary text-xs"><?= esc($crop['description'] ?? '-') ?></p>
                                </td>
                                <td class="align-middle text-center">
                                    <p class="text-secondary text-xs"><?= esc($crop['price_per_seedling'] ?? '-') ?></p>
                                </td>
                                <td class="d-flex justify-content-center gap-2 align-items-center">
                                    <a href="<?= route_to('crops.edit', $crop['crop_id']) ?>" class="btn btn-sm btn-info">Edit</a>
                                    <form action="<?= route_to('crops.delete', $crop['crop_id']) ?>" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <p class="text-muted">No crops found. <a href="<?= route_to('crops.create') ?>">Add one now</a></p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
