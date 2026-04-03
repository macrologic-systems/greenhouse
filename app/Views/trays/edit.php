<?= $this->extend('layout/base') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <h6>Edit Tray</h6>
    </div>

    <div class="card-body">

        <?php if (session()->has('errors')): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach (session('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= route_to('trays.update', $tray['tray_id']) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="_method" value="PUT">

            <div class="mb-3">
                <label class="form-label">Tray Code</label>
                <input type="text" name="tray_code" value="<?= old('tray_code', $tray['tray_code']) ?>" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Capacity</label>
                <input type="number" name="capacity" value="<?= old('capacity', $tray['capacity']) ?>" class="form-control">
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="<?= route_to('trays') ?>" class="btn btn-secondary">Back</a>
        </form>

    </div>
</div>

<?= $this->endSection() ?>