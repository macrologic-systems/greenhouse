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
        <h6>Greenhouses Table</h6>
        <div class="col-md-4 text-end">
            <a href="<?= route_to('greenhouses.create') ?>" class="btn btn-primary">
                <i class="ni ni-fat-add me-2"></i>Add Greenhouse
            </a>
        </div>
    </div>
    <div class="class-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">
            <table class="table align-items-center mb-0">
                <thead>
                    <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Name</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Location</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Size</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Manager</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($greenhouses)): ?>
                        <?php foreach ($greenhouses as $greenhouse): ?>
                            <tr>
                                <td class="ps-2">
                                    <a href="<?= route_to('greenhouses.show', $greenhouse['greenhouse_id']) ?>">
                                        <p class="text-sm font-weight-bold ps-3 text-primary"><?= esc($greenhouse['name']) ?></p>
                                    </a>
                                    
                                </td>
                                <td class="align-middle text-center">
                                    <p class="text-secondary text-xs"><?= esc($greenhouse['location'] ?? '-') ?></p>
                                </td>
                                <td class="align-middle text-center">
                                    <p class="text-secondary text-xs"><?= esc($greenhouse['size'] ?? '-') ?></p>
                                </td>
                                <td class="align-middle text-center">
                                    <p class="text-secondary text-xs"><?= esc($greenhouse['manager_name'] ?? '-') ?></p>
                                </td>
                                <td class="d-flex justify-content-center gap-2 align-items-center">
                                    <a href="<?= route_to('greenhouses.crops', $greenhouse['greenhouse_id']) ?>" class="btn btn-sm btn-success">Add Crops</a>

                                    <a href="<?= route_to('greenhouses.edit', $greenhouse['greenhouse_id']) ?>" class="btn btn-sm btn-info">Edit</a>
                                    <form action="<?= route_to('greenhouses.delete', $greenhouse['greenhouse_id']) ?>" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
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
</div>

<?= $this->endSection() ?>
