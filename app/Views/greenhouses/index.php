<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<div class="row mb-4">
    <div class="col-md-8">
        <h3 class="mb-0"><?= $heading ?? 'Greenhouses' ?></h3>
    </div>
    <div class="col-md-4 text-end">
        <a href="<?= route_to('greenhouses.create') ?>" class="btn btn-primary">
            <i class="ni ni-fat-add me-2"></i>Add Greenhouse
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
                    <th class="text-sm font-weight-bold">Name</th>
                    <th class="text-sm font-weight-bold">Location</th>
                    <th class="text-sm font-weight-bold">Size</th>
                    <th class="text-sm font-weight-bold">Manager</th>
                    <th class="text-sm font-weight-bold">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($greenhouses)): ?>
                    <?php foreach ($greenhouses as $greenhouse): ?>
                        <tr>
                            <td>
                                <p class="text-sm font-weight-bold mb-0"><?= esc($greenhouse['name']) ?></p>
                            </td>
                            <td>
                                <p class="text-sm text-secondary mb-0"><?= esc($greenhouse['location'] ?? '-') ?></p>
                            </td>
                            <td>
                                <p class="text-sm text-secondary mb-0"><?= esc($greenhouse['size'] ?? '-') ?></p>
                            </td>
                            <td>
                                <p class="text-sm text-secondary mb-0"><?= esc($greenhouse['manager_id'] ?? '-') ?></p>
                            </td>
                            <td>
                                <a href="<?= route_to('greenhouses.edit', $greenhouse['id']) ?>" class="btn btn-sm btn-info">Edit</a>
                                <form action="<?= route_to('greenhouses.delete', $greenhouse['id']) ?>" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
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
                            <p class="text-muted">No greenhouses found. <a href="<?= route_to('greenhouses.create') ?>">Add one now</a></p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
