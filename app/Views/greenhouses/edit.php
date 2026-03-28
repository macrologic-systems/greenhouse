<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header pb-0 p-3">
                <h6><?= $heading ?? 'Edit Greenhouse' ?></h6>
            </div>
            <div class="card-body p-4">
                <form action="<?= route_to('greenhouses.update', $greenhouse['greenhouse_id']) ?>" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="PUT">

                    <div class="mb-3">
                        <label for="name" class="form-label">Greenhouse Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control <?= (session('errors.name')) ? 'is-invalid' : '' ?>" 
                               id="name" name="name" value="<?= old('name', $greenhouse['name']) ?>" required>
                        <?php if (session('errors.name')): ?>
                            <div class="invalid-feedback"><?= session('errors.name') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="location" class="form-label">Location</label>
                        <input type="text" class="form-control" id="location" name="location" value="<?= old('location', $greenhouse['location']) ?>">
                    </div>

                    <div class="mb-3">
                        <label for="size" class="form-label">Size (sq meters)</label>
                        <input type="number" class="form-control" id="size" name="size" value="<?= old('size', $greenhouse['size']) ?>" step="0.01">
                    </div>

                    <div class="mb-3">
                        <label for="manager_id" class="form-label">Manager</label>
                        <select class="form-select" id="manager_id" name="manager_id">
                            <option value="">Select a manager</option>
                            <?php foreach ($managers as $manager): ?>
                                <option value="<?= $manager['user_id'] ?>" <?= old('manager_id', $greenhouse['manager_id']) == $manager['user_id'] ? 'selected' : '' ?>>
                                    <?= esc($manager['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?= route_to('greenhouses') ?>" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Greenhouse</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
