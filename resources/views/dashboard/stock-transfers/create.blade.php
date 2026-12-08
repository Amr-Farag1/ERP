
@extends('dashboard.layouts.app')

@section('title', 'Create Stock Transfer')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Create Stock Transfer</h4>
            <p class="text-muted mb-0">Transfer products between warehouses.</p>
        </div>

        <a href="{{ route('stock-transfers.index') }}" class="btn btn-secondary">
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

    <form action="{{ route('stock-transfers.store') }}" method="POST">
        @csrf

        {{-- Transfer Information --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Transfer Information</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">
                            Transfer Number <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="transfer_number"
                               class="form-control @error('transfer_number') is-invalid @enderror"
                               value="{{ old('transfer_number') }}"
                               maxlength="255"
                               required>

                        @error('transfer_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Transfer Date <span class="text-danger">*</span>
                        </label>

                        <input type="date"
                               name="transfer_date"
                               class="form-control @error('transfer_date') is-invalid @enderror"
                               value="{{ old('transfer_date', date('Y-m-d')) }}"
                               max="{{ date('Y-m-d') }}"
                               required>

                        @error('transfer_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            From Warehouse <span class="text-danger">*</span>
                        </label>

                        <select name="from_warehouse_id"
                                class="form-select @error('from_warehouse_id') is-invalid @enderror"
                                required>
                            <option value="">Select Source Warehouse</option>

                            @foreach($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}"
                                    {{ old('from_warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                    {{ $warehouse->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('from_warehouse_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            To Warehouse <span class="text-danger">*</span>
                        </label>

                        <select name="to_warehouse_id"
                                class="form-select @error('to_warehouse_id') is-invalid @enderror"
                                required>
                            <option value="">Select Destination Warehouse</option>

                            @foreach($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}"
                                    {{ old('to_warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                    {{ $warehouse->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('to_warehouse_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @error('warehouse')
                        <div class="col-12">
                            <div class="alert alert-danger mb-0">{{ $message }}</div>
                        </div>
                    @enderror

                    <div class="col-12">
                        <label class="form-label">Notes</label>

                        <textarea name="notes"
                                  rows="3"
                                  class="form-control"
                                  placeholder="Optional notes">{{ old('notes') }}</textarea>

                        @error('notes')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- Transfer Items --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Transfer Items</h5>

                <button type="button" class="btn btn-sm btn-primary" id="add-item">
                    <i class="bi bi-plus-lg me-1"></i> Add Product
                </button>
            </div>

            <div class="card-body">

                @error('items')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 65%">Product</th>
                                <th style="width: 25%">Quantity</th>
                                <th style="width: 10%">Action</th>
                            </tr>
                        </thead>

                        <tbody id="items-container">

                            @php
                                $oldItems = old('items', [
                                    ['product_id' => '', 'quantity' => '']
                                ]);
                            @endphp

                            @foreach($oldItems as $index => $item)
                                <tr>
                                    <td>
                                        <select name="items[{{ $index }}][product_id]"
                                                class="form-select"
                                                required>
                                            <option value="">Select Product</option>

                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}"
                                                    {{ ($item['product_id'] ?? '') == $product->id ? 'selected' : '' }}>
                                                    {{ $product->name }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @error("items.$index.product_id")
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </td>

                                    <td>
                                        <input type="number"
                                               name="items[{{ $index }}][quantity]"
                                               class="form-control"
                                               step="0.001"
                                               min="0.001"
                                               value="{{ $item['quantity'] ?? '' }}"
                                               placeholder="Quantity"
                                               required>

                                        @error("items.$index.quantity")
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </td>

                                    <td class="text-center">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-danger remove-item">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>

                {{-- Product options used by JavaScript --}}
                <select id="product-options" class="d-none">
                    <option value="">Select Product</option>

                    @foreach($products as $product)
                        <option value="{{ $product->id }}">
                            {{ $product->name }}
                        </option>
                    @endforeach
                </select>

            </div>
        </div>

        <div class="alert alert-info">
            <i class="bi bi-info-circle me-1"></i>

            <ul class="mb-0 mt-2">
                <li>Source and destination warehouses must be different.</li>
                <li>Both warehouses must be active.</li>
                <li>The source warehouse must have enough available stock.</li>
                <li>The transferred quantity is entered in the product's base unit.</li>
                <li>The system calculates the transfer cost using the source warehouse's average cost.</li>
            </ul>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('stock-transfers.index') }}" class="btn btn-secondary">
                Cancel
            </a>

            <button type="submit" class="btn btn-success">
                <i class="bi bi-check-lg me-1"></i> Create Transfer
            </button>
        </div>

    </form>

</div>
@endsection

@push('scripts')
<script>
    let itemIndex = {{ count($oldItems) }};

    const container = document.getElementById('items-container');
    const addItemButton = document.getElementById('add-item');
    const productOptions = document.getElementById('product-options');

    addItemButton.addEventListener('click', function () {

        const row = document.createElement('tr');

        row.innerHTML = `
            <td>
                <select name="items[${itemIndex}][product_id]"
                        class="form-select"
                        required>
                    ${productOptions.innerHTML}
                </select>
            </td>

            <td>
                <input type="number"
                       name="items[${itemIndex}][quantity]"
                       class="form-control"
                       step="0.001"
                       min="0.001"
                       placeholder="Quantity"
                       required>
            </td>

            <td class="text-center">
                <button type="button"
                        class="btn btn-sm btn-outline-danger remove-item">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;

        container.appendChild(row);

        itemIndex++;
    });

    container.addEventListener('click', function (event) {

        const button = event.target.closest('.remove-item');

        if (!button) {
            return;
        }

        if (container.querySelectorAll('tr').length > 1) {
            button.closest('tr').remove();
        }

    });
</script>
@endpush
