
document.addEventListener('DOMContentLoaded', function () {

    const productsData = window.purchaseProducts || [];

    const itemsContainer = document.getElementById('items-container');
    const purchaseForm = document.getElementById('purchase-form');

    if (!itemsContainer || !purchaseForm) {
        return;
    }

    // Update product units
    function updateUnits(row, selectedUnit = '') {

        const productId = row.querySelector('.product-select').value;
        const unitSelect = row.querySelector('.unit-select');

        unitSelect.innerHTML = '<option value="">Select Unit</option>';

        const product = productsData.find(item => item.id == productId);

        if (!product) return;

        product.product_units.forEach(productUnit => {

            const option = document.createElement('option');

            option.value = productUnit.id;
            option.textContent = productUnit.unit?.name ?? 'Unknown Unit';
            option.selected = productUnit.id == selectedUnit;

            unitSelect.appendChild(option);
        });
    }


    // Search and display products
    function searchProducts(row, search = '') {

        const results = row.querySelector('.product-results');

        results.innerHTML = '';

        const filteredProducts = [...productsData]
            .sort((a, b) => a.name.localeCompare(b.name))
            .filter(product =>
                product.name.toLowerCase().includes(search.toLowerCase())
            );

        if (filteredProducts.length === 0) {

            const emptyMessage = document.createElement('div');

            emptyMessage.className = 'list-group-item text-muted';
            emptyMessage.textContent = 'No products found';

            results.appendChild(emptyMessage);

        } else {

            filteredProducts.forEach(product => {

                const button = document.createElement('button');

                button.type = 'button';
                button.className = 'list-group-item list-group-item-action product-option';
                button.textContent = product.name;
                button.dataset.productId = product.id;

                results.appendChild(button);
            });
        }

        results.style.display = 'block';
    }


    // Open dropdown when focusing on product search
    itemsContainer.addEventListener('focusin', function (event) {

        if (!event.target.classList.contains('product-search')) return;

        const row = event.target.closest('.purchase-item');

        event.target.select();

        searchProducts(row, '');
    });


    // Filter products while typing
    itemsContainer.addEventListener('input', function (event) {

        if (!event.target.classList.contains('product-search')) return;

        const row = event.target.closest('.purchase-item');
        const search = event.target.value.trim();

        // Clear previous selection
        row.querySelector('.product-select').value = '';

        row.querySelector('.unit-select').innerHTML =
            '<option value="">Select Unit</option>';

        event.target.setCustomValidity('');

        searchProducts(row, search);
    });


    // Select product
    itemsContainer.addEventListener('click', function (event) {

        const productButton = event.target.closest('.product-option');

        if (!productButton) return;

        const row = productButton.closest('.purchase-item');

        const productId = productButton.dataset.productId;

        const product = productsData.find(item => item.id == productId);

        if (!product) return;

        row.querySelector('.product-select').value = product.id;

        row.querySelector('.product-search').value = product.name;

        row.querySelector('.product-results').style.display = 'none';

        row.querySelector('.product-search').setCustomValidity('');

        updateUnits(row);

        calculateTotals();
    });


    // Close dropdown when clicking outside
    document.addEventListener('click', function (event) {

        if (
            event.target.closest('.product-search') ||
            event.target.closest('.product-results')
        ) {
            return;
        }

        document.querySelectorAll('.product-results').forEach(results => {
            results.style.display = 'none';
        });
    });


    // Close dropdown using Escape
    itemsContainer.addEventListener('keydown', function (event) {

        if (event.key !== 'Escape') return;

        const row = event.target.closest('.purchase-item');

        if (row) {
            row.querySelector('.product-results').style.display = 'none';
        }
    });


    // Update row indexes
    function updateIndexes() {

        document.querySelectorAll('.purchase-item').forEach((row, index) => {

            row.querySelectorAll('input, select').forEach(field => {

                if (!field.name) return;

                field.name = field.name.replace(
                    /items\[\d+\]/,
                    `items[${index}]`
                );
            });
        });
    }


    // Calculate invoice totals
    function calculateTotals() {

        let subtotal = 0;

        document.querySelectorAll('.purchase-item').forEach(row => {

            const quantity = Number(row.querySelector('.quantity').value) || 0;

            const price = Number(row.querySelector('.unit-price').value) || 0;

            const discount = Number(row.querySelector('.item-discount').value) || 0;

            const total = quantity * price - discount;

            row.querySelector('.item-total').value = total.toFixed(2);

            subtotal += total;
        });

        const discount = Number(
            document.getElementById('invoice-discount').value
        ) || 0;

        const additional = Number(
            document.getElementById('additional-cost').value
        ) || 0;

        const paid = Number(
            document.getElementById('paid-amount').value
        ) || 0;

        const total = subtotal - discount + additional;

        document.getElementById('subtotal').value = subtotal.toFixed(2);

        document.getElementById('grand-total').value = total.toFixed(2);

        document.getElementById('remaining').value =
            (total - paid).toFixed(2);
    }


    // Add new purchase item
    document.getElementById('add-item').addEventListener('click', function () {

        const firstRow = itemsContainer.querySelector('.purchase-item');

        const newRow = firstRow.cloneNode(true);

        newRow.querySelector('.product-search').value = '';

        newRow.querySelector('.product-search').setCustomValidity('');

        newRow.querySelector('.product-select').value = '';

        newRow.querySelector('.product-results').innerHTML = '';

        newRow.querySelector('.product-results').style.display = 'none';

        newRow.querySelector('.unit-select').innerHTML =
            '<option value="">Select Unit</option>';

        newRow.querySelector('.unit-select').dataset.selected = '';

        newRow.querySelector('.quantity').value = 1;

        newRow.querySelector('.unit-price').value = 0;

        newRow.querySelector('.item-discount').value = 0;

        newRow.querySelector('.item-total').value = '';

        itemsContainer.appendChild(newRow);

        updateIndexes();

        calculateTotals();
    });


    // Remove purchase item
    itemsContainer.addEventListener('click', function (event) {

        const removeButton = event.target.closest('.remove-item');

        if (!removeButton) return;

        if (itemsContainer.querySelectorAll('.purchase-item').length === 1) {

            alert('At least one item is required.');

            return;
        }

        removeButton.closest('.purchase-item').remove();

        updateIndexes();

        calculateTotals();
    });


    // Recalculate when item values change
    itemsContainer.addEventListener('input', function (event) {

        if (
            event.target.classList.contains('quantity') ||
            event.target.classList.contains('unit-price') ||
            event.target.classList.contains('item-discount')
        ) {
            calculateTotals();
        }
    });


    // Invoice summary inputs
    document.querySelectorAll(
        '#invoice-discount, #additional-cost, #paid-amount'
    ).forEach(input => {

        input.addEventListener('input', calculateTotals);
    });


    // Validate product selection before submitting
    purchaseForm.addEventListener('submit', function (event) {

        const rows = document.querySelectorAll('.purchase-item');

        for (const row of rows) {

            const productInput = row.querySelector('.product-select');

            const searchInput = row.querySelector('.product-search');

            if (!productInput.value) {

                event.preventDefault();

                searchInput.setCustomValidity('Please select a product.');

                searchInput.reportValidity();

                searchInput.focus();

                return;
            }

            searchInput.setCustomValidity('');
        }
    });


    // Initialize existing rows (important for Edit page)
    document.querySelectorAll('.purchase-item').forEach(row => {

        const selectedUnit = row.querySelector('.unit-select').dataset.selected;

        updateUnits(row, selectedUnit);
    });


    // Initial calculation
    calculateTotals();

});
