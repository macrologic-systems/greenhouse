<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header pb-0 p-3">
                <h6><?= $heading ?? 'Edit Crop' ?></h6>
            </div>
            <div class="card-body p-4">
                <form action="<?= route_to('crops.update', $crop['crop_id']) ?>" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="PUT">

                    <div class="mb-3">
                        <label for="name" class="form-label">Crop Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control <?= session('errors.name') ? 'is-invalid' : '' ?>"
                            id="name" name="name" value="<?= old('name', $crop['crop_name']) ?>" required>
                        <?php if (session('errors.name')): ?>
                            <div class="invalid-feedback"><?= session('errors.name') ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label for="variety" class="form-label">Crop VAriety <span class="text-danger">*</span></label>
                        <input type="text" class="form-control <?= session('errors.name') ? 'is-invalid' : '' ?>"
                            id="variety" name="variety" value="<?= old('variety', $crop['variety']) ?>" required>
                        <?php if (session('errors.name')): ?>
                            <div class="invalid-feedback"><?= session('errors.name') ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Crop Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control <?= session('errors.name') ? 'is-invalid' : '' ?>"
                            id="description" name="description" value="<?= old('description', $crop['description']) ?>" required>
                        <?php if (session('errors.name')): ?>
                            <div class="invalid-feedback"><?= session('errors.name') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="price_per_seedling" class="form-label">Price per Seedling (KSh) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control <?= session('errors.price_per_seedling') ? 'is-invalid' : '' ?>"
                            id="price_per_seedling" name="price_per_seedling"
                            value="<?= old('price_per_seedling', $crop['price_per_seedling']) ?>"
                            step="0.01" min="0" required>
                        <?php if (session('errors.price_per_seedling')): ?>
                            <div class="invalid-feedback"><?= session('errors.price_per_seedling') ?></div>
                        <?php endif; ?>
                    </div>

                    

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?= route_to('crops') ?>" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Crop</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>