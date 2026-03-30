<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-10 mx-auto">
        <div class="card">
            <div class="card-header pb-0 p-3">
                <h6><?= $heading ?? 'Edit Order' ?></h6>
            </div>
            <div class="card-body p-4">
                <form action="<?= route_to('orders.update', $order['order_id']) ?>" method="POST" id="orderForm">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="PUT">

                    <!-- Customer -->
                    <div class="mb-3">
                        <label for="customer_id" class="form-label">Customer <span class="text-danger">*</span></label>
                        <select class="form-select <?= session('errors.customer_id') ? 'is-invalid' : '' ?>"
                                id="customer_id" name="customer_id" required>
                            <option value="">Select a customer</option>
                            <?php foreach ($customers as $customer): ?>
                                <option value="<?= $customer['customer_id'] ?>"
                                    <?= old('customer_id', $order['customer_id']) == $customer['customer_id'] ? 'selected' : '' ?>>
                                    <?= esc($customer['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (session('errors.customer_id')): ?>
                            <div class="invalid-feedback"><?= session('errors.customer_id') ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Status -->
                    <div class="mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select <?= session('errors.status') ? 'is-invalid' : '' ?>"
                                id="status" name="status" required>
                            <option value="">Select status</option>
                            <?php foreach ($statuses as $key => $label): ?>
                                <option value="<?= $key ?>"
                                    <?= old('status', $order['status']) == $key ? 'selected' : '' ?>>
                                    <?= $label ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (session('errors.status')): ?>
                            <div class="invalid-feedback"><?= session('errors.status') ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- ── Crop Selector ── -->
                    <hr class="my-4">
                    <h6 class="mb-3">Order Items</h6>

                    <div class="row g-3 align-items-end mb-3">
                        <div class="col-md-5">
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
                        <div class="col-md-4">
                            <label for="seedlings_input" class="form-label">Number of Seedlings</label>
                            <input type="number" class="form-control" id="seedlings_input" min="1" placeholder="e.g. 100">
                        </div>
                        <div class="col-md-3">
                            <button type="button" class="btn btn-outline-primary w-100" id="addItemBtn">
                                <i class="fas fa-plus me-1"></i> Add Crop
                            </button>
                        </div>
                    </div>

                    <!-- Order Items Table -->
                    <div class="table-responsive mb-3" id="itemsTableWrapper" style="display:none;">
                        <table class="table table-bordered align-middle" id="itemsTable">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Crop</th>
                                    <th>Seedlings</th>
                                    <th>Price/Seedling (KSh)</th>
                                    <th>Subtotal (KSh)</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="itemsBody"></tbody>
                            <tfoot>
                                <tr class="table-light fw-bold">
                                    <td colspan="4" class="text-end">Total:</td>
                                    <td id="grandTotal">0.00</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Hidden inputs submitted with form -->
                    <div id="hiddenItems"></div>

                    <!-- Total Amount (auto-calculated) -->
                    <div class="mb-3">
                        <label for="total_amount" class="form-label">Total Amount (KSh) <span class="text-danger">*</span></label>
                        <input type="number"
                               class="form-control <?= session('errors.total_amount') ? 'is-invalid' : '' ?>"
                               id="total_amount" name="total_amount"
                               value="<?= old('total_amount', $order['total_amount']) ?>"
                               step="0.01" min="0" required readonly>
                        <?php if (session('errors.total_amount')): ?>
                            <div class="invalid-feedback"><?= session('errors.total_amount') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?= route_to('orders') ?>" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Order</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    // ── Seed existing items from PHP ──────────────────────────────────────
    const items = <?= json_encode(array_map(fn($i) => [
        'crop_id'  => (string) $i['crop_id'],
        'name'     => $i['crop_name'],
        'seedlings'=> (int)    $i['quantity'],
        'price'    => (float)  $i['price_per_unit'],
    ], $orderItems ?? [])) ?>;

    // ── Element refs ──────────────────────────────────────────────────────
    const cropSelect     = document.getElementById('crop_select');
    const seedlingsInput = document.getElementById('seedlings_input');
    const addItemBtn     = document.getElementById('addItemBtn');
    const itemsBody      = document.getElementById('itemsBody');
    const tableWrapper   = document.getElementById('itemsTableWrapper');
    const grandTotalEl   = document.getElementById('grandTotal');
    const totalAmountEl  = document.getElementById('total_amount');
    const hiddenItems    = document.getElementById('hiddenItems');

    // ── Render on load (pre-populate saved items) ─────────────────────────
    renderTable();

    // ── Add crop button ───────────────────────────────────────────────────
    addItemBtn.addEventListener('click', function () {
        const opt       = cropSelect.options[cropSelect.selectedIndex];
        const seedlings = parseInt(seedlingsInput.value, 10);

        if (!opt.value) {
            cropSelect.classList.add('is-invalid');
            return;
        }
        if (!seedlings || seedlings < 1) {
            seedlingsInput.classList.add('is-invalid');
            return;
        }

        cropSelect.classList.remove('is-invalid');
        seedlingsInput.classList.remove('is-invalid');

        const cropId = opt.value;
        const name   = opt.dataset.name;
        const price  = parseFloat(opt.dataset.price);

        // Merge if crop already in list
        const existing = items.find(i => i.crop_id === cropId);
        if (existing) {
            existing.seedlings += seedlings;
        } else {
            items.push({ crop_id: cropId, name, seedlings, price });
        }

        renderTable();
        cropSelect.value     = '';
        seedlingsInput.value = '';
    });

    // ── Render table + hidden inputs + totals ─────────────────────────────
    function renderTable() {
        itemsBody.innerHTML  = '';
        hiddenItems.innerHTML = '';
        let total = 0;

        items.forEach((item, idx) => {
            const subtotal = item.seedlings * item.price;
            total += subtotal;

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${idx + 1}</td>
                <td>${item.name}</td>
                <td>
                    <input type="number" class="form-control form-control-sm" style="width:90px"
                           value="${item.seedlings}" min="1"
                           onchange="updateSeedlings(${idx}, this.value)">
                </td>
                <td>${item.price.toFixed(2)}</td>
                <td>${subtotal.toFixed(2)}</td>
                <td>
                    <button type="button" class="btn btn-sm btn-outline-danger"
                            onclick="removeItem(${idx})">
                        <i class="bi bi-trash-fill"></i>
                    </button>
                </td>`;
            itemsBody.appendChild(tr);

            hiddenItems.innerHTML += `
                <input type="hidden" name="items[${idx}][crop_id]"   value="${item.crop_id}">
                <input type="hidden" name="items[${idx}][seedlings]"  value="${item.seedlings}">
                <input type="hidden" name="items[${idx}][price]"      value="${item.price}">
            `;
        });

        grandTotalEl.textContent   = total.toFixed(2);
        totalAmountEl.value        = total.toFixed(2);
        tableWrapper.style.display = items.length ? '' : 'none';
    }

    // ── Exposed for inline handlers ───────────────────────────────────────
    window.removeItem = function (idx) {
        items.splice(idx, 1);
        renderTable();
    };

    window.updateSeedlings = function (idx, val) {
        const v = parseInt(val, 10);
        if (v > 0) {
            items[idx].seedlings = v;
            renderTable();
        }
    };

    // ── Guard: must have at least one item ────────────────────────────────
    document.getElementById('orderForm').addEventListener('submit', function (e) {
        if (items.length === 0) {
            e.preventDefault();
            alert('Please add at least one crop to the order.');
        }
    });
})();
</script>

<?= $this->endSection() ?>