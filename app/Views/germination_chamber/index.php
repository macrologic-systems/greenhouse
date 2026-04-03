<?= $this->extend('layout/base') ?>
<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header pb-0 p-3">
                <h6><?= $heading ?? 'Exit Germination Chamber' ?></h6>
            </div>
            <div class="card-body p-4">

                <!-- Batch summary -->
                <div class="alert alert-light border mb-4">
                    <div class="row">
                        <div class="col-md-4">
                            <small class="text-muted d-block">Crop</small>
                            <strong><?= esc($batch['crop_name']) ?></strong>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Tray</small>
                            <strong><?= esc($batch['tray_code']) ?></strong>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Seeds Sown</small>
                            <strong><?= number_format($batch['seeds_sown']) ?></strong>
                        </div>
                    </div>
                </div>

                <form action="<?= route_to('sowings.germination.exit', $batch['batch_id']) ?>" method="POST">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label">Germination Rate (%) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control <?= session('errors.germination_rate') ? 'is-invalid' : '' ?>"
                               name="germination_rate" value="<?= old('germination_rate') ?>"
                               step="0.01" min="0" max="100" required>
                        <?php if (session('errors.germination_rate')): ?>
                            <div class="invalid-feedback"><?= session('errors.germination_rate') ?></div>
                        <?php endif; ?>
                        <div class="form-text" id="seedlingsEstimate"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea class="form-control" name="notes" rows="2"><?= old('notes') ?></textarea>
                    </div>

                    <hr class="my-4">

                    <h6 class="mb-1">Assign to Greenhouse</h6>
                    <p class="text-muted small mb-3">
                        Optionally assign these seedlings to a greenhouse now.
                        You can also do this later from the order page.
                    </p>

                    <div class="mb-3">
                        <label class="form-label">Greenhouse</label>
                        <select class="form-select" name="greenhouse_id">
                            <option value="">Assign later</option>
                            <?php foreach ($greenhouses as $gh): ?>
                                <option value="<?= $gh['greenhouse_id'] ?>">
                                    <?= esc($gh['name']) ?>
                                    <?= $gh['location'] ? '— ' . esc($gh['location']) : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?= route_to('sowings') ?>" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-sign-out-alt me-1"></i> Exit Chamber
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Live estimate of viable seedlings based on germination rate input
const seedsSown = <?= (int) $batch['seeds_sown'] ?>;
document.querySelector('[name="germination_rate"]').addEventListener('input', function () {
    const rate = parseFloat(this.value);
    if (!isNaN(rate) && rate >= 0 && rate <= 100) {
        const est = Math.floor(seedsSown * (rate / 100));
        document.getElementById('seedlingsEstimate').textContent =
            `≈ ${est.toLocaleString()} viable seedlings from ${seedsSown.toLocaleString()} sown`;
    } else {
        document.getElementById('seedlingsEstimate').textContent = '';
    }
});
</script>

<?= $this->endSection() ?>