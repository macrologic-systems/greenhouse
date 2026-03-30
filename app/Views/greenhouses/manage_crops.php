<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-10 mx-auto">
        <div class="card">
            <div class="card-header pb-0 p-3">
                <div class="d-flex align-items-center gap-2">
                    <h6 class="mb-0"><?= $heading ?? 'Manage Crops' ?></h6>
                    <span class="text-muted">—</span>
                    <span class="text-muted small"><?= esc($greenhouse['name']) ?></span>
                </div>
            </div>
            <div class="card-body p-4">

                <form action="<?= route_to('greenhouses.crops.store', $greenhouse['greenhouse_id']) ?>" method="POST" id="cropForm">
                    <?= csrf_field() ?>

                    <!-- ── Crop Selector ── -->
                    <h6 class="mb-3">Add Crops to Greenhouse</h6>

                    <div class="row g-3 align-items-end mb-3">
                        <div class="col-md-4">
                            <label for="crop_select" class="form-label">Crop</label>
                            <select class="form-select" id="crop_select">
                                <option value="">Select a crop</option>
                                <?php foreach ($crops as $crop): ?>
                                    <option value="<?= $crop['crop_id'] ?>"
                                            data-name="<?= esc($crop['crop_name']) ?>"
                                            data-price="<?= $crop['price_per_seedling'] ?>">
                                        <?= esc($crop['crop_name']) ?> — KSh <?= number_format($crop['price_per_seedling'], 2) ?>/seedling
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="quantity_input" class="form-label">Quantity</label>
                            <input type="number" class="form-control" id="quantity_input" min="1" placeholder="e.g. 200">
                        </div>
                        <div class="col-md-3">
                            <label for="planted_date_input" class="form-label">Planted Date</label>
                            <input type="date" class="form-control" id="planted_date_input">
                        </div>
                        <div class="col-md-3">
                            <label for="ready_date_input" class="form-label">Ready Date</label>
                            <input type="date" class="form-control" id="ready_date_input">
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-outline-primary w-100" id="addCropBtn">
                                <i class="fas fa-plus me-1"></i> Add
                            </button>
                        </div>
                    </div>

                    <!-- Crops Table -->
                    <div class="table-responsive mb-4" id="cropsTableWrapper" style="display:none;">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Crop</th>
                                    <th>Quantity</th>
                                    <th>Planted Date</th>
                                    <th>Price/Seedling (KSh)</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="cropsBody"></tbody>
                        </table>
                    </div>

                    <!-- Hidden inputs submitted with form -->
                    <div id="hiddenCrops"></div>

                    <!-- Existing crops already in this greenhouse -->
                    <?php if (!empty($greenhouseCrops)): ?>
                        <hr class="my-4">
                        <h6 class="mb-3">Currently in this Greenhouse</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Crop</th>
                                        <th>Quantity</th>
                                        <th>Planted Date</th>
                                        <th>Price/Seedling (KSh)</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($greenhouseCrops as $i => $gc): ?>
                                        <tr>
                                            <td><?= $i + 1 ?></td>
                                            <td><?= esc($gc['crop_name']) ?></td>
                                            <td><?= $gc['quantity'] ?></td>
                                            <td><?= $gc['planted_date'] ?? '—' ?></td>
                                            <td><?= number_format($gc['price_per_seedling'], 2) ?></td>
                                            <td>
                                                <a href="<?= route_to('greenhouses.crops.destroy', $greenhouse['greenhouse_id'], $gc['greenhouse_crop_id']) ?>"
                                                   class="btn btn-sm btn-outline-danger"
                                                   onclick="return confirm('Remove this crop from the greenhouse?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-3">
                        <a href="<?= route_to('greenhouses') ?>" class="btn btn-secondary">Back to Greenhouses</a>
                        <button type="submit" class="btn btn-primary" id="submitBtn">Save Crops</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const items = [];

    const cropSelect      = document.getElementById('crop_select');
    const quantityInput   = document.getElementById('quantity_input');
    const plantedInput    = document.getElementById('planted_date_input');
    const addCropBtn      = document.getElementById('addCropBtn');
    const cropsBody       = document.getElementById('cropsBody');
    const tableWrapper    = document.getElementById('cropsTableWrapper');
    const hiddenCrops     = document.getElementById('hiddenCrops');

    addCropBtn.addEventListener('click', function () {
        const opt      = cropSelect.options[cropSelect.selectedIndex];
        const quantity = parseInt(quantityInput.value, 10);

        if (!opt.value) {
            cropSelect.classList.add('is-invalid');
            return;
        }
        if (!quantity || quantity < 1) {
            quantityInput.classList.add('is-invalid');
            return;
        }

        cropSelect.classList.remove('is-invalid');
        quantityInput.classList.remove('is-invalid');

        const cropId      = opt.value;
        const name        = opt.dataset.name;
        const price       = parseFloat(opt.dataset.price);
        const plantedDate = plantedInput.value || null;

        // Merge if already added
        const existing = items.find(i => i.crop_id === cropId);
        if (existing) {
            existing.quantity += quantity;
        } else {
            items.push({ crop_id: cropId, name, quantity, price, planted_date: plantedDate });
        }

        renderTable();
        cropSelect.value    = '';
        quantityInput.value = '';
        plantedInput.value  = '';
    });

    function renderTable() {
        cropsBody.innerHTML   = '';
        hiddenCrops.innerHTML = '';

        items.forEach((item, idx) => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${idx + 1}</td>
                <td>${item.name}</td>
                <td>
                    <input type="number" class="form-control form-control-sm" style="width:90px"
                           value="${item.quantity}" min="1"
                           onchange="updateQty(${idx}, this.value)">
                </td>
                <td>${item.planted_date ?? '—'}</td>
                <td>${item.price.toFixed(2)}</td>
                <td>
                    <button type="button" class="btn btn-sm btn-outline-danger"
                            onclick="removeCrop(${idx})">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>`;
            cropsBody.appendChild(tr);

            hiddenCrops.innerHTML += `
                <input type="hidden" name="crops[${idx}][crop_id]"      value="${item.crop_id}">
                <input type="hidden" name="crops[${idx}][quantity]"      value="${item.quantity}">
                <input type="hidden" name="crops[${idx}][planted_date]"  value="${item.planted_date ?? ''}">
            `;
        });

        tableWrapper.style.display = items.length ? '' : 'none';
    }

    window.removeCrop = function (idx) {
        items.splice(idx, 1);
        renderTable();
    };

    window.updateQty = function (idx, val) {
        const v = parseInt(val, 10);
        if (v > 0) { items[idx].quantity = v; renderTable(); }
    };

    document.getElementById('cropForm').addEventListener('submit', function (e) {
        if (items.length === 0) {
            e.preventDefault();
            alert('Please add at least one crop before saving.');
        }
    });
})();
</script>

<?= $this->endSection() ?>