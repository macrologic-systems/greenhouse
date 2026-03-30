<?= $this->extend('layout/base') ?>
<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-10 mx-auto">
        <div class="card">
            <div class="card-header pb-0 p-3">
                <h6><?= $heading ?? 'Raise LPO' ?></h6>
            </div>
            <div class="card-body p-4">
                <form action="<?= route_to('orders.lpo.store', $order['order_id']) ?>" method="POST" id="lpoForm">
                    <?= csrf_field() ?>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label">LPO Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="lpo_number" value="<?= old('lpo_number') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Type <span class="text-danger">*</span></label>
                            <select class="form-select" name="type" required>
                                <option value="full" <?= old('type') == 'full'    ? 'selected' : '' ?>>Full</option>
                                <option value="partial" <?= old('type') == 'partial' ? 'selected' : '' ?>>Partial</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Issued Date</label>
                            <input type="date" class="form-control" name="issued_date" value="<?= old('issued_date') ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Supplier</label>
                        <input type="text" class="form-control" name="supplier" value="<?= old('supplier') ?>">
                    </div>

                    <hr class="my-4">
                    <h6 class="mb-3">LPO Items</h6>

                    <div class="row g-3 align-items-end mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Crop</label>
                            <select class="form-select" id="crop_select">
                                <option value="">Select a crop</option>
                                <?php foreach ($orderItems as $item): ?>
                                    <option value="<?= $item['crop_id'] ?>"
                                        data-name="<?= esc($item['crop_name']) ?>"
                                        data-cost="<?= $item['price_per_unit'] ?>">
                                        <?= esc($item['crop_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Quantity</label>
                            <input type="number" class="form-control" id="qty_input" min="1" placeholder="e.g. 500">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Unit Cost (KSh)</label>
                            <input type="number" class="form-control" id="cost_input" step="0.01" min="0" placeholder="e.g. 12.50">
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-outline-primary w-100" id="addItemBtn">
                                <i class="fas fa-plus me-1"></i> Add
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive mb-3" id="itemsTableWrapper" style="display:none;">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Crop</th>
                                    <th>Quantity</th>
                                    <th>Unit Cost (KSh)</th>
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

                    <div id="hiddenItems"></div>

                    <div class="mb-3">
                        <label class="form-label">Total Amount (KSh)</label>
                        <input type="number" class="form-control" id="total_amount" name="amount"
                            step="0.01" readonly>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?= route_to('orders') ?>" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Save LPO</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    (function() {
        const items = [];

        const cropSelect = document.getElementById('crop_select');
        const qtyInput = document.getElementById('qty_input');
        const costInput = document.getElementById('cost_input');
        const addBtn = document.getElementById('addItemBtn');
        const itemsBody = document.getElementById('itemsBody');
        const wrapper = document.getElementById('itemsTableWrapper');
        const grandTotal = document.getElementById('grandTotal');
        const totalAmount = document.getElementById('total_amount');
        const hiddenItems = document.getElementById('hiddenItems');

        addBtn.addEventListener('click', function() {
            const opt = cropSelect.options[cropSelect.selectedIndex];
            const quantity = parseInt(qtyInput.value, 10);
            const cost = parseFloat(costInput.value);

            if (!opt.value) {
                cropSelect.classList.add('is-invalid');
                return;
            }
            if (!quantity || quantity < 1) {
                qtyInput.classList.add('is-invalid');
                return;
            }
            if (!cost || cost < 0) {
                costInput.classList.add('is-invalid');
                return;
            }

            cropSelect.classList.remove('is-invalid');
            qtyInput.classList.remove('is-invalid');
            costInput.classList.remove('is-invalid');

            const existing = items.find(i => i.crop_id === opt.value);
            if (existing) {
                existing.quantity += quantity;
            } else {
                items.push({
                    crop_id: opt.value,
                    name: opt.dataset.name,
                    quantity,
                    unit_cost: cost
                });
            }

            renderTable();
            cropSelect.value = '';
            qtyInput.value = '';
            costInput.value = '';
        });

        function renderTable() {
            itemsBody.innerHTML = '';
            hiddenItems.innerHTML = '';
            let total = 0;

            items.forEach((item, idx) => {
                const subtotal = item.quantity * item.unit_cost;
                total += subtotal;

                const tr = document.createElement('tr');
                tr.innerHTML = `
                <td>${idx + 1}</td>
                <td>${item.name}</td>
                <td>
                    <input type="number" class="form-control form-control-sm" style="width:90px"
                           value="${item.quantity}" min="1"
                           onchange="updateQty(${idx}, this.value)">
                </td>
                <td>${item.unit_cost.toFixed(2)}</td>
                <td>${subtotal.toFixed(2)}</td>
                <td>
                    <button type="button" class="btn btn-sm btn-outline-danger"
                            onclick="removeItem(${idx})">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>`;
                itemsBody.appendChild(tr);

                hiddenItems.innerHTML += `
                <input type="hidden" name="items[${idx}][crop_id]"   value="${item.crop_id}">
                <input type="hidden" name="items[${idx}][quantity]"   value="${item.quantity}">
                <input type="hidden" name="items[${idx}][unit_cost]"  value="${item.unit_cost}">
            `;
            });

            grandTotal.textContent = total.toFixed(2);
            totalAmount.value = total.toFixed(2);
            wrapper.style.display = items.length ? '' : 'none';
        }

        window.removeItem = function(idx) {
            items.splice(idx, 1);
            renderTable();
        };
        window.updateQty = function(idx, val) {
            const v = parseInt(val, 10);
            if (v > 0) {
                items[idx].quantity = v;
                renderTable();
            }
        };

        document.getElementById('lpoForm').addEventListener('submit', function(e) {
            if (items.length === 0) {
                e.preventDefault();
                alert('Please add at least one item to the LPO.');
            }
        });
    })();
</script>

<?= $this->endSection() ?>