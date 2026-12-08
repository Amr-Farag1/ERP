
@extends('dashboard.layouts.app')

@section('title', 'Create Sales Return')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Create Sales Return</h4>
            <p class="text-muted mb-0">Return products or exchange them with other products.</p>
        </div>

        <a href="{{ route('sales-returns.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('sales-returns.store') }}" method="POST" id="sales-return-form">
        @csrf

        {{-- Return Information --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Return Information</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">Return Invoice Number</label>
                        <input type="text"
                               class="form-control"
                               value="{{ $invoiceNumber }}"
                               readonly>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Original Sale <span class="text-danger">*</span></label>

                        <select name="sale_id"
                                id="sale-id"
                                class="form-select"
                                required>
                            <option value="">Select Sale Invoice</option>

                            @foreach($sales as $sale)
                                <option value="{{ $sale->id }}"
                                        {{ old('sale_id') == $sale->id ? 'selected' : '' }}>
                                    {{ $sale->invoice_number }}
                                    - {{ $sale->customer->name ?? 'No Customer' }}
                                    - {{ number_format($sale->total, 2) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Return Date <span class="text-danger">*</span></label>

                        <input type="date"
                               name="return_date"
                               class="form-control"
                               value="{{ old('return_date', now()->toDateString()) }}"
                               max="{{ now()->toDateString() }}"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Customer</label>

                        <input type="text"
                               id="customer-name"
                               class="form-control"
                               readonly>

                        <input type="hidden"
                               name="customer_id"
                               id="customer-id">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Return Type <span class="text-danger">*</span></label>

                        <select name="type" id="return-type" class="form-select" required>
                            <option value="return" @selected(old('type', 'return') === 'return')>
                                Return
                            </option>
                            <option value="exchange" @selected(old('type') === 'exchange')>
                                Exchange
                            </option>
                        </select>
                    </div>

                </div>
            </div>
        </div>

        {{-- Returned Items --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Returned Items</h5>
            </div>

            <div class="card-body">

                <div id="sale-items-message" class="alert alert-info mb-0">
                    Select a sale invoice to display its products.
                </div>

                <div class="table-responsive d-none" id="sale-items-wrapper">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Select</th>
                                <th>Product</th>
                                <th>Unit</th>
                                <th>Sold Quantity</th>
                                <th>Return Quantity</th>
                                <th>Condition</th>
                            </tr>
                        </thead>

                        <tbody id="sale-items-container"></tbody>
                    </table>
                </div>

            </div>
        </div>

        {{-- Replacement Items --}}
        <div class="card shadow-sm border-0 mb-4 d-none" id="replacement-card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Replacement Items</h5>

                <button type="button" class="btn btn-sm btn-success" id="add-replacement">
                    <i class="bi bi-plus-lg me-1"></i> Add Product
                </button>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th>Unit</th>
                                <th>Available Stock</th>
                                <th>Quantity</th>
                                <th>Unit Price</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody id="replacement-items-container"></tbody>
                    </table>
                </div>

                <small class="text-muted">
                    Replacement products will be deducted from the original sale warehouse.
                </small>
            </div>
        </div>

        {{-- Notes --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Notes</h5>
            </div>

            <div class="card-body">
                <textarea name="notes"
                          rows="3"
                          class="form-control"
                          placeholder="Optional notes...">{{ old('notes') }}</textarea>
            </div>
        </div>

        <div class="d-flex gap-2 mb-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-1"></i> Create Sales Return
            </button>

            <a href="{{ route('sales-returns.index') }}" class="btn btn-secondary">
                Cancel
            </a>
        </div>

    </form>
</div>
@endsection

@push('scripts')
<script>
    window.returnSales = {{ Js::from($sales->values()) }};
    window.returnProducts = {{ Js::from($products->values()) }};
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const sales = window.returnSales || [];
    const products = window.returnProducts || [];

    const saleSelect = document.getElementById('sale-id');
    const customerId = document.getElementById('customer-id');
    const customerName = document.getElementById('customer-name');

    const returnType = document.getElementById('return-type');

    const saleItemsContainer = document.getElementById('sale-items-container');
    const saleItemsWrapper = document.getElementById('sale-items-wrapper');
    const saleItemsMessage = document.getElementById('sale-items-message');

    const replacementCard = document.getElementById('replacement-card');
    const replacementContainer = document.getElementById('replacement-items-container');

    let replacementIndex = 0;

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (character) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[character];
        });
    }

    function selectedSale() {
        return sales.find(sale => sale.id == saleSelect.value);
    }

    function getProduct(productId) {
        return products.find(product => product.id == productId);
    }

    function getProductUnit(product, unitId) {
        return product?.product_units?.find(unit => unit.id == unitId);
    }

    function getAvailableStock(product, warehouseId) {
        const stock = product?.warehouse_stocks?.find(
            item => item.warehouse_id == warehouseId
        );

        return Number(stock?.quantity ?? 0);
    }

    function updateCustomer() {
        const sale = selectedSale();

        customerId.value = sale?.customer_id ?? '';
        customerName.value = sale?.customer?.name ?? '';
    }

    function renderSaleItems() {
        const sale = selectedSale();

        saleItemsContainer.innerHTML = '';

        if (!sale) {
            saleItemsWrapper.classList.add('d-none');
            saleItemsMessage.classList.remove('d-none');
            saleItemsMessage.textContent = 'Select a sale invoice to display its products.';
            return;
        }

        const items = sale.sale_items || [];

        if (items.length === 0) {
            saleItemsWrapper.classList.add('d-none');
            saleItemsMessage.classList.remove('d-none');
            saleItemsMessage.textContent = 'This invoice has no items.';
            return;
        }

        saleItemsMessage.classList.add('d-none');
        saleItemsWrapper.classList.remove('d-none');

        items.forEach((item, index) => {

            const row = document.createElement('tr');

            row.innerHTML = `
                <td>
                    <input type="checkbox"
                           class="form-check-input sale-item-checkbox">
                </td>

                <td>${escapeHtml(item.product?.name ?? 'Unknown Product')}</td>

                <td>${escapeHtml(item.product_unit?.unit?.name ?? 'Unknown Unit')}</td>

                <td>${Number(item.quantity).toFixed(3)}</td>

                <td>
                    <input type="number"
                           name="items[${index}][quantity]"
                           class="form-control return-quantity"
                           min="0.001"
                           max="${Number(item.quantity)}"
                           step="0.001"
                           value="1"
                           disabled>
                </td>

                <td>
                    <select name="items[${index}][condition]"
                            class="form-select return-condition"
                            disabled>
                        <option value="good">Good</option>
                        <option value="damaged">Damaged</option>
                    </select>
                </td>
            `;

            const checkbox = row.querySelector('.sale-item-checkbox');
            const quantityInput = row.querySelector('.return-quantity');
            const conditionSelect = row.querySelector('.return-condition');

            const saleItemInput = document.createElement('input');
            saleItemInput.type = 'hidden';
            saleItemInput.name = `items[${index}][sale_item_id]`;
            saleItemInput.value = item.id;
            saleItemInput.disabled = true;

            checkbox.addEventListener('change', function () {
                quantityInput.disabled = !this.checked;
                conditionSelect.disabled = !this.checked;
                saleItemInput.disabled = !this.checked;
            });

            row.appendChild(saleItemInput);
            saleItemsContainer.appendChild(row);
        });
    }

    function renderProductOptions() {
        return products.map(product => `
            <option value="${product.id}">
                ${escapeHtml(product.name)}
            </option>
        `).join('');
    }

    function renderReplacementRow() {
        const sale = selectedSale();

        if (!sale) {
            return;
        }

        const index = replacementIndex++;
        const row = document.createElement('tr');

        row.innerHTML = `
            <td>
                <select name="replacement_items[${index}][product_id]"
                        class="form-select replacement-product"
                        required>
                    <option value="">Select Product</option>
                    ${renderProductOptions()}
                </select>
            </td>

            <td>
                <select name="replacement_items[${index}][product_unit_id]"
                        class="form-select replacement-unit"
                        required
                        disabled>
                    <option value="">Select Unit</option>
                </select>
            </td>

            <td>
                <input type="text"
                       class="form-control replacement-stock"
                       value="0"
                       readonly>
            </td>

            <td>
                <input type="number"
                       name="replacement_items[${index}][quantity]"
                       class="form-control"
                       min="0.001"
                       step="0.001"
                       value="1"
                       required>
            </td>

            <td>
                <input type="text"
                       class="form-control replacement-price"
                       value="0.00"
                       readonly>
            </td>

            <td>
                <button type="button" class="btn btn-sm btn-outline-danger remove-replacement">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;

        const productSelect = row.querySelector('.replacement-product');
        const unitSelect = row.querySelector('.replacement-unit');
        const stockInput = row.querySelector('.replacement-stock');
        const priceInput = row.querySelector('.replacement-price');

        productSelect.addEventListener('change', function () {

            const product = getProduct(this.value);

            unitSelect.innerHTML = '<option value="">Select Unit</option>';
            stockInput.value = '0';
            priceInput.value = '0.00';

            if (!product) {
                unitSelect.disabled = true;
                return;
            }

            (product.product_units || []).forEach(unit => {
                const option = document.createElement('option');

                option.value = unit.id;
                option.textContent =
                    `${unit.unit?.name ?? 'Unit'} - ${Number(unit.selling_price).toFixed(2)}`;

                unitSelect.appendChild(option);
            });

            unitSelect.disabled = false;

            stockInput.value = getAvailableStock(
                product,
                sale.warehouse_id
            ).toFixed(3);
        });

        unitSelect.addEventListener('change', function () {
            const product = getProduct(productSelect.value);
            const unit = getProductUnit(product, this.value);

            priceInput.value = Number(unit?.selling_price ?? 0).toFixed(2);
        });

        row.querySelector('.remove-replacement').addEventListener('click', function () {
            row.remove();
        });

        replacementContainer.appendChild(row);
    }

    function updateReturnType() {
        const isExchange = returnType.value === 'exchange';

        replacementCard.classList.toggle('d-none', !isExchange);

        replacementContainer.querySelectorAll('input, select').forEach(function (input) {
            input.disabled = !isExchange;
        });

        if (isExchange && replacementContainer.children.length === 0) {
            renderReplacementRow();
        }
    }

    saleSelect.addEventListener('change', function () {
        updateCustomer();
        renderSaleItems();

        replacementContainer.innerHTML = '';
        replacementIndex = 0;

        updateReturnType();
    });

    returnType.addEventListener('change', updateReturnType);

    document.getElementById('add-replacement').addEventListener('click', renderReplacementRow);

    document.getElementById('sales-return-form').addEventListener('submit', function (event) {

        const selectedItems = saleItemsContainer.querySelectorAll(
            '.sale-item-checkbox:checked'
        );

        if (selectedItems.length === 0) {
            event.preventDefault();
            alert('Please select at least one item to return.');
            return;
        }

        if (returnType.value === 'exchange' && replacementContainer.children.length === 0) {
            event.preventDefault();
            alert('Please add at least one replacement product.');
        }
    });

    updateCustomer();
    renderSaleItems();
    updateReturnType();

});
</script>
@endpush
