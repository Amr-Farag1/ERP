
@extends('dashboard.layouts.app')

@section('title', 'Create Product Unit')

@section('content')
<div class="container-fluid p-4">

    <div class="mb-4">
        <h1 class="h3 mb-1">Add Product Unit</h1>
        <p class="text-muted mb-0">Assign a measurement unit to a product</p>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="h5 mb-0">Product Unit Information</h2>
        </div>

        <div class="card-body">
            <form action="{{ route('product-units.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label for="product_id" class="form-label">Product <span class="text-danger">*</span></label>

                        <select name="product_id" id="product_id"
                                class="form-select @error('product_id') is-invalid @enderror" required>
                            <option value="">Select Product</option>

                            @foreach($products as $product)
                                <option value="{{ $product->id }}"
                                    {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('product_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="unit_id" class="form-label">Unit <span class="text-danger">*</span></label>

                        <select name="unit_id" id="unit_id"
                                class="form-select @error('unit_id') is-invalid @enderror" required>
                            <option value="">Select Unit</option>

                            @foreach($units as $unit)
                                <option value="{{ $unit->id }}"
                                    {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                                    {{ $unit->name }} ({{ $unit->symbol }})
                                </option>
                            @endforeach
                        </select>

                        @error('unit_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="conversion_factor" class="form-label">
                            Conversion Factor <span class="text-danger">*</span>
                        </label>

                        <input type="number" step="0.001" min="0.001"
                               name="conversion_factor" id="conversion_factor"
                               class="form-control @error('conversion_factor') is-invalid @enderror"
                               value="{{ old('conversion_factor', 1) }}" required>

                        <small class="text-muted">How many base units this unit represents.</small>

                        @error('conversion_factor')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="selling_price" class="form-label">
                            Selling Price <span class="text-danger">*</span>
                        </label>

                        <input type="number" step="0.01" min="0"
                               name="selling_price" id="selling_price"
                               class="form-control @error('selling_price') is-invalid @enderror"
                               value="{{ old('selling_price', 0) }}" required>

                        @error('selling_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <div class="form-check">
                            <input type="hidden" name="is_base_unit" value="0">

                            <input class="form-check-input" type="checkbox"
                                   name="is_base_unit" id="is_base_unit" value="1"
                                   {{ old('is_base_unit') == '1' ? 'checked' : '' }}>

                            <label class="form-check-label" for="is_base_unit">
                                Set as Base Unit
                            </label>
                        </div>

                        @error('is_base_unit')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Setting this as the base unit will unset the previous base unit for this product.
                        </small>
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> Save Product Unit
                    </button>

                    <a href="{{ route('product-units.index') }}" class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
