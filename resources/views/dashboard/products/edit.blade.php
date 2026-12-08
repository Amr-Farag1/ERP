
@extends('dashboard.layouts.app')

@section('title', 'Edit Product')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Edit Product</h1>
            <p class="text-muted mb-0">Update product information.</p>
        </div>

        <a href="{{ route('products.index') }}" class="btn btn-light">
            <i class="bi bi-arrow-left me-2"></i> Back
        </a>
    </div>

    <form action="{{ route('products.update', $product) }}" method="POST">

        @csrf
        @method('PUT')

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Please fix the following errors:</strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Basic Information --}}
        <div class="card mb-4">

            <div class="card-header">
                <h2 class="h5 mb-0">
                    <i class="bi bi-box me-2 text-primary"></i>
                    Basic Information
                </h2>
            </div>

            <div class="card-body">

                <div class="row g-4">

                    <div class="col-md-6">

                        <label class="form-label">
                            Product Name <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            class="form-control @error('name') is-invalid @enderror"
                            name="name"
                            value="{{ old('name', $product->name) }}"
                            required>

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            SKU <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            class="form-control @error('sku') is-invalid @enderror"
                            name="sku"
                            value="{{ old('sku', $product->sku) }}"
                            required>

                        @error('sku')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">Category</label>

                        <select
                            class="form-select @error('category_id') is-invalid @enderror"
                            name="category_id">

                            <option value="">Select Category</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">Brand</label>

                        <select
                            class="form-select @error('brand_id') is-invalid @enderror"
                            name="brand_id">

                            <option value="">Select Brand</option>

                            @foreach ($brands as $brand)
                                <option value="{{ $brand->id }}"
                                    {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>
                                    {{ $brand->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('brand_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">Status</label>

                        <select
                            class="form-select @error('is_active') is-invalid @enderror"
                            name="is_active">

                            <option value="1"
                                {{ old('is_active', $product->is_active) == 1 ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0"
                                {{ old('is_active', $product->is_active) == 0 ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                        @error('is_active')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="col-12">

                        <label class="form-label">Description</label>

                        <textarea
                            class="form-control @error('description') is-invalid @enderror"
                            name="description"
                            rows="3">{{ old('description', $product->description) }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                </div>

            </div>

        </div>

        {{-- Pricing --}}
        <div class="card mb-4">

            <div class="card-header">
                <h2 class="h5 mb-0">
                    <i class="bi bi-currency-dollar me-2 text-primary"></i>
                    Pricing Information
                </h2>
            </div>

            <div class="card-body">

                <div class="row g-4">

                    <div class="col-md-6">

                        <label class="form-label">Purchase Price</label>

                        <input
                            type="number"
                            step="0.001"
                            min="0"
                            class="form-control @error('purchase_price') is-invalid @enderror"
                            name="purchase_price"
                            value="{{ old('purchase_price', $product->purchase_price) }}">

                        @error('purchase_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Selling Price <span class="text-danger">*</span>
                        </label>

                        <input
                            type="number"
                            step="0.01"
                            min="0"
                            class="form-control @error('selling_price') is-invalid @enderror"
                            name="selling_price"
                            value="{{ old('selling_price', $product->selling_price) }}"
                            required>

                        @error('selling_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                </div>

            </div>

        </div>

        {{-- Product Units --}}
        <div class="card mb-4">

            <div class="card-header d-flex justify-content-between align-items-center">

                <h2 class="h5 mb-0">
                    <i class="bi bi-rulers me-2 text-primary"></i>
                    Product Units
                </h2>

                <button type="button" id="add-unit" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-plus-lg me-1"></i>
                    Add Unit
                </button>

            </div>

            <div class="card-body">

                <p class="text-muted">
                    Define the measurement units used to buy and sell this product.
                </p>

                <div class="table-responsive">

                    <table class="table table-bordered align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>Unit</th>
                                <th>Conversion Factor</th>
                                <th>Selling Price</th>
                                <th>Base Unit</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody id="product-units">

                            @foreach ($formUnits as $index => $formUnit)

                                @php
                                    $existingProductUnit = !empty($formUnit['id'])
                                        ? $product->productUnits->firstWhere('id', $formUnit['id'])
                                        : null;

                                    $selectedUnitId = $formUnit['unit_id'] ?? '';
                                @endphp

                                <tr>

                                    <td>

                                        @if (!empty($formUnit['id']))
                                            <input
                                                type="hidden"
                                                name="units[{{ $index }}][id]"
                                                value="{{ $formUnit['id'] }}">
                                        @endif

                                        <select
                                            class="form-select @error("units.$index.unit_id") is-invalid @enderror"
                                            name="units[{{ $index }}][unit_id]"
                                            required>

                                            <option value="">Select Unit</option>

                                            @foreach ($units as $unit)

                                                <option value="{{ $unit->id }}"
                                                    {{ $selectedUnitId == $unit->id ? 'selected' : '' }}>
                                                    {{ $unit->name }} ({{ $unit->symbol }})
                                                </option>

                                            @endforeach

                                            @if (
                                                $existingProductUnit &&
                                                !$units->contains('id', $selectedUnitId)
                                            )
                                                <option value="{{ $selectedUnitId }}" selected>
                                                    Inactive Unit (ID: {{ $selectedUnitId }})
                                                </option>
                                            @endif

                                        </select>

                                        @error("units.$index.unit_id")
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror

                                    </td>

                                    <td>

                                        <input
                                            type="number"
                                            class="form-control @error("units.$index.conversion_factor") is-invalid @enderror"
                                            name="units[{{ $index }}][conversion_factor]"
                                            value="{{ $formUnit['conversion_factor'] ?? '' }}"
                                            step="0.001"
                                            min="0.001"
                                            required>

                                        @error("units.$index.conversion_factor")
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror

                                    </td>

                                    <td>

                                        <input
                                            type="number"
                                            class="form-control @error("units.$index.selling_price") is-invalid @enderror"
                                            name="units[{{ $index }}][selling_price]"
                                            value="{{ $formUnit['selling_price'] ?? '' }}"
                                            step="0.01"
                                            min="0"
                                            required>

                                        @error("units.$index.selling_price")
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror

                                    </td>

                                    <td class="text-center">

                                        <input
                                            type="radio"
                                            name="base_unit_index"
                                            value="{{ $index }}"
                                            class="form-check-input"
                                            required
                                            {{ (string) $baseUnitIndex === (string) $index ? 'checked' : '' }}>

                                    </td>

                                    <td>

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-danger remove-unit">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                @error('units')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror

                @error('base_unit_index')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror

                <small class="text-muted">
                    Select one base unit. Other units should have a conversion factor relative to the base unit.
                </small>

            </div>

        </div>

        {{-- Actions --}}
        <div class="d-flex justify-content-end gap-2 mb-4">

            <a href="{{ route('products.index') }}" class="btn btn-light">
                Cancel
            </a>

            <button type="reset" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-counterclockwise me-2"></i>
                Reset
            </button>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-2"></i>
                Update Product
            </button>

        </div>

    </form>

</div>
@endsection

@push('scripts')
<script>
    const addUnitButton = document.getElementById('add-unit');
    const unitsContainer = document.getElementById('product-units');

    const existingIndexes = @json(array_keys($formUnits));

    let unitIndex = existingIndexes.length
        ? Math.max(...existingIndexes.map(Number)) + 1
        : 0;

    addUnitButton.addEventListener('click', function () {

        const row = document.createElement('tr');

        row.innerHTML = `
            <td>

                <select
                    class="form-select"
                    name="units[${unitIndex}][unit_id]"
                    required>

                    <option value="">Select Unit</option>

                    @foreach ($units as $unit)
                        <option value="{{ $unit->id }}">
                            {{ $unit->name }} ({{ $unit->symbol }})
                        </option>
                    @endforeach

                </select>

            </td>

            <td>

                <input
                    type="number"
                    class="form-control"
                    name="units[${unitIndex}][conversion_factor]"
                    step="0.001"
                    min="0.001"
                    required>

            </td>

            <td>

                <input
                    type="number"
                    class="form-control"
                    name="units[${unitIndex}][selling_price]"
                    step="0.01"
                    min="0"
                    required>

            </td>

            <td class="text-center">

                <input
                    type="radio"
                    name="base_unit_index"
                    value="${unitIndex}"
                    class="form-check-input"
                    required>

            </td>

            <td>

                <button
                    type="button"
                    class="btn btn-sm btn-outline-danger remove-unit">

                    <i class="bi bi-trash"></i>

                </button>

            </td>
        `;

        unitsContainer.appendChild(row);

        unitIndex++;

    });

    unitsContainer.addEventListener('click', function (event) {

        const removeButton = event.target.closest('.remove-unit');

        if (!removeButton) {
            return;
        }

        const row = removeButton.closest('tr');
        const radio = row.querySelector('input[type="radio"]');

        if (radio.checked) {
            alert('Select another base unit before removing this unit.');
            return;
        }

        row.remove();

    });
</script>
@endpush
