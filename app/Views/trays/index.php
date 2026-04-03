<?= $this->extend('layout/base') ?>
<?= $this->section('content') ?>

<?php if (session()->has('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (session()->has('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= session('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header pb-0 d-flex justify-content-between align-items-center">
        <h6><?= $heading ?? 'Trays' ?></h6>
        <div class="col-md-4 text-end">
            <a href="<?= route_to('trays.create') ?>" class="btn btn-primary">
                <i class="ni ni-fat-add me-2"></i>Add Tray
            </a>
        </div>
    </div>

    <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">
            <table class="table align-items-center mb-0">
                <thead>
                    <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tray Code</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Capacity</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($trays)): ?>
                        <?php foreach ($trays as $tray): ?>
                            <tr>
                                <td>
                                    <p class="text-xs font-weight-bold ps-3"><?= esc($tray['tray_code']) ?></p>
                                </td>

                                <td class="align-middle text-center">
                                    <p class="text-xs"><?= esc($tray['capacity']) ?></p>
                                </td>

                                <td class="align-middle text-center">
                                    <a href="<?= route_to('trays.edit', $tray['tray_id']) ?>" class="btn btn-xs btn-info">Edit</a>

                                    <form action="<?= route_to('trays.delete', $tray['tray_id']) ?>" 
                                          method="POST" 
                                          style="display:inline;" 
                                          onsubmit="return confirm('Are you sure you want to delete this tray?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="btn btn-xs btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr class="align-middle text-center">
                            <td colspan="3" class="text-center py-4">
                                <p class="text-muted">No trays found. <a href="<?= route_to('trays.create') ?>">Create one now</a></p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>

            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>