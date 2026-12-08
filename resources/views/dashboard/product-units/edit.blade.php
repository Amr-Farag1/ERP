
@extends('dashboard.layouts.app')

@section('title', 'Edit Product Unit')

@section('content')
<div class="container-fluid p-4">

    <div class="mb-4">
        <h1 class="h3 mb-1">Edit Product Unit</h1>
        <p class="text-muted mb-0">Update product measurement unit information</p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h2 class="h5 mb-0">Product Unit Information</h2>
        </div>

        <div class="card-body">
            <form action="{{ route('product-units.update', $productUnit) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label for="product_id" class="form-label">Product <span class="text-danger">*</span></label>

                        <select name="product_id" id="product_id"
                                class="form-select @error('product_id') is-invalid @enderror" required>
                            <option value="">Select Product</option>

                            @foreach($products as $product)
                                <option value="{{ $product->id }}"
                                    {{ old('product_id', $productUnit->product_id) == $product->id ? 'selected' : '' }}>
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
                                    {{ old('unit_id', $productUnit->unit_id) == $unit->id ? 'selected' : '' }}>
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
                               value="{{ old('conversion_factor', $productUnit->conversion_factor) }}" required>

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
                               value="{{ old('selling_price', $productUnit->selling_price) }}" required>

                        @error('selling_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <div class="form-check">
                            <input type="hidden" name="is_base_unit" value="0">

                            <input class="form-check-input" type="checkbox"
                                   name="is_base_unit" id="is_base_unit" value="1"
                                   {{ old('is_base_unit', $productUnit->is_base_unit) ? 'checked' : '' }}>

                            <label class="form-check-label" for="is_base_unit">
                                Base Unit
                            </label>
                        </div>

                        @error('is_base_unit')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror

                        @if($productUnit->is_base_unit)
                            <small class="text-warning">
                                This is currently the base unit. The backend does not allow removing or moving it.
                            </small>
                        @endif
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> Update Product Unit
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
