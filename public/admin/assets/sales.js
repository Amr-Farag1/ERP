
document.addEventListener('DOMContentLoaded', function () {

    const itemsContainer = document.getElementById('items-container');
    const addItemButton = document.getElementById('add-item');

    let itemIndex = 0;

    // Add sale item row
    function addItem(item = {}) {
        const index = itemIndex++;

        const row = document.createElement('tr');
        row.classList.add('sale-item');

        row.innerHTML = `
            <td>
                <div class="position-relative">
                    <input type="text"
                           class="form-control product-search"
                           placeholder="Search product..."
                           autocomplete="off">

                    <div class="product-results list-group position-absolute w-100 shadow-sm"
                         style="display:none; max-height:220px; overflow-y:auto; z-index:1050;">
                    </div>

                    <input type="hidden"
                           name="items[${index}][product_id]"
                           class="product-select">
                </div>
            </td>

            <td>
                <select name="items[${index}][product_unit_id]"
                        class="form-select unit-select" required>
                    <option value="">Select Unit</option>
                </select>
            </td>

            <td>
                <input type="number"
                       name="items[${index}][quantity]"
                       class="form-control quantity"
                       min="0.001"
                       step="0.001"
                       value="${item.quantity ?? 1}"
                       required>
            </td>

            <td>
                <input type="number"
                       name="items[${index}][unit_price]"
                       class="form-control unit-price"
                       min="0"
                       step="0.01"
                       value="${item.unit_price ?? 0}"
                       required>
            </td>

            <td>
                <input type="number"
                       name="items[${index}][discount]"
                       class="form-control item-discount"
                       min="0"
                       step="0.01"
                       value="${item.discount ?? 0}">
            </td>

            <td>
                <input type="text"
                       class="form-control item-total"
                       readonly>
            </td>

            <td>
                <button type="button" class="btn btn-sm btn-danger remove-item">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;

        itemsContainer.appendChild(row);

        // Restore selected product when editing or returning after validation error
        if (item.product_id) {
            const product = window.saleProducts.find(
                product => product.id == item.product_id
            );

            if (product) {
                selectProduct(row, product, item.product_unit_id);
            }
        }

        calculateTotals();
    }

    // Search products
    function searchProducts(row, keyword) {
        const results = row.querySelector('.product-results');

        results.innerHTML = '';

        if (!keyword.trim()) {
            results.style.display = 'none';
            return;
        }

        const matchedProducts = window.saleProducts.filter(product =>
            product.name.toLowerCase().includes(keyword.toLowerCase())
        );

        if (matchedProducts.length === 0) {
            const emptyMessage = document.createElement('div');

            emptyMessage.className = 'list-group-item text-muted';
            emptyMessage.textContent = 'No products found';

            results.appendChild(emptyMessage);
            results.style.display = 'block';

            return;
        }

        matchedProducts.forEach(product => {
            const button = document.createElement('button');

            button.type = 'button';
            button.className = 'list-group-item list-group-item-action';
            button.textContent = product.name;

            button.addEventListener('click', function () {
                selectProduct(row, product);
            });

            results.appendChild(button);
        });

        results.style.display = 'block';
    }

    // Select product and load its units
    function selectProduct(row, product, selectedUnitId = null) {
        const searchInput = row.querySelector('.product-search');
        const productInput = row.querySelector('.product-select');
        const results = row.querySelector('.product-results');
        const unitSelect = row.querySelector('.unit-select');
        const priceInput = row.querySelector('.unit-price');

        searchInput.value = product.name;
        productInput.value = product.id;

        results.style.display = 'none';

        unitSelect.innerHTML = '<option value="">Select Unit</option>';

        product.product_units.forEach(productUnit => {
            const option = document.createElement('option');

            option.value = productUnit.id;
            option.textContent = productUnit.unit.name;
            option.dataset.price = productUnit.selling_price;

            unitSelect.appendChild(option);
        });

        if (selectedUnitId) {
            unitSelect.value = selectedUnitId;
        }

        const selectedOption = unitSelect.selectedOptions[0];

        if (selectedOption && selectedOption.value) {
            priceInput.value = selectedOption.dataset.price || 0;
        } else if (!selectedUnitId) {
            priceInput.value = 0;
        }

        calculateTotals();
    }

    // Calculate individual item total
    function calculateItemTotal(row) {
        const quantity = parseFloat(row.querySelector('.quantity').value) || 0;
        const unitPrice = parseFloat(row.querySelector('.unit-price').value) || 0;
        const discount = parseFloat(row.querySelector('.item-discount').value) || 0;

        const total = (quantity * unitPrice) - discount;

        row.querySelector('.item-total').value = total.toFixed(2);

        return total;
    }

    // Calculate invoice totals
    function calculateTotals() {
        let subtotal = 0;

        itemsContainer.querySelectorAll('.sale-item').forEach(row => {
            subtotal += calculateItemTotal(row);
        });

        const invoiceDiscount =
            parseFloat(document.getElementById('invoice-discount').value) || 0;

        const additionalCost =
            parseFloat(document.getElementById('additional-cost').value) || 0;

        const paidAmount =
            parseFloat(document.getElementById('paid-amount').value) || 0;

        const total = subtotal - invoiceDiscount + additionalCost;
        const remaining = total - paidAmount;

        document.getElementById('subtotal').value = subtotal.toFixed(2);
        document.getElementById('grand-total').value = total.toFixed(2);
        document.getElementById('remaining').value = remaining.toFixed(2);
    }

    // Add new item
    addItemButton.addEventListener('click', function () {
        addItem();
    });

    // Search product while typing
    itemsContainer.addEventListener('input', function (event) {
        const row = event.target.closest('.sale-item');

        if (!row) return;

        if (event.target.classList.contains('product-search')) {
            // Clear previous selection when user changes search text
            row.querySelector('.product-select').value = '';
            row.querySelector('.unit-select').innerHTML =
                '<option value="">Select Unit</option>';

            row.querySelector('.unit-price').value = 0;

            searchProducts(row, event.target.value);
        }

        calculateTotals();
    });

    // Handle unit selection
    itemsContainer.addEventListener('change', function (event) {
        const row = event.target.closest('.sale-item');

        if (!row) return;

        if (event.target.classList.contains('unit-select')) {
            const selectedOption = event.target.selectedOptions[0];

            row.querySelector('.unit-price').value =
                selectedOption.dataset.price || 0;
        }

        calculateTotals();
    });

    // Remove item
    itemsContainer.addEventListener('click', function (event) {
        const removeButton = event.target.closest('.remove-item');

        if (!removeButton) return;

        removeButton.closest('.sale-item').remove();

        calculateTotals();
    });

    // Hide product results when clicking outside
    document.addEventListener('click', function (event) {
        if (!event.target.closest('.product-search') &&
            !event.target.closest('.product-results')) {

            document.querySelectorAll('.product-results').forEach(results => {
                results.style.display = 'none';
            });
        }
    });

    // Recalculate invoice when summary values change
    document.getElementById('invoice-discount')
        .addEventListener('input', calculateTotals);

    document.getElementById('additional-cost')
        .addEventListener('input', calculateTotals);

    document.getElementById('paid-amount')
        .addEventListener('input', calculateTotals);

    // Load initial items (create or edit)
    if (Array.isArray(window.saleInitialItems) && window.saleInitialItems.length) {
        window.saleInitialItems.forEach(item => addItem(item));
    } else {
        addItem();
    }

});
