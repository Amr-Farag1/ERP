
@extends('dashboard.layouts.app')

@section('title', 'Create Stock Movement')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Create Stock Movement</h4>
            <p class="text-muted mb-0">Record a manual stock adjustment.</p>
        </div>

        <a href="{{ route('stock-movements.index') }}" class="btn btn-secondary">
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

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white">
            <h5 class="mb-0">Movement Information</h5>
        </div>

        <div class="card-body">

            <form action="{{ route('stock-movements.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">
                            Product <span class="text-danger">*</span>
                        </label>

                        <select name="product_id"
                                class="form-select @error('product_id') is-invalid @enderror"
                                required>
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
                        <label class="form-label">
                            Warehouse <span class="text-danger">*</span>
                        </label>

                        <select name="warehouse_id"
                                class="form-select @error('warehouse_id') is-invalid @enderror"
                                required>
                            <option value="">Select Warehouse</option>

                            @foreach($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}"
                                    {{ old('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                    {{ $warehouse->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('warehouse_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Movement Type <span class="text-danger">*</span>
                        </label>

                        <select name="type"
                                class="form-select @error('type') is-invalid @enderror"
                                required>
                            <option value="">Select Movement Type</option>

                            <option value="adjustment_in"
                                {{ old('type') == 'adjustment_in' ? 'selected' : '' }}>
                                Adjustment In
                            </option>

                            <option value="adjustment_out"
                                {{ old('type') == 'adjustment_out' ? 'selected' : '' }}>
                                Adjustment Out
                            </option>
                        </select>

                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Quantity <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="quantity"
                               step="0.001"
                               min="0.001"
                               class="form-control @error('quantity') is-invalid @enderror"
                               value="{{ old('quantity') }}"
                               placeholder="Enter quantity"
                               required>

                        @error('quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Unit Cost</label>

                        <input type="number"
                               name="unit_cost"
                               step="0.01"
                               min="0"
                               class="form-control @error('unit_cost') is-invalid @enderror"
                               value="{{ old('unit_cost') }}"
                               placeholder="Optional">

                        @error('unit_cost')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Used when increasing available stock.
                        </small>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Notes</label>

                        <textarea name="notes"
                                  class="form-control @error('notes') is-invalid @enderror"
                                  rows="3"
                                  maxlength="1000"
                                  placeholder="Optional notes">{{ old('notes') }}</textarea>

                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="alert alert-info mt-4 mb-0">
                    <i class="bi bi-info-circle me-1"></i>
                    <ul class="mb-0 mt-2">
                        <li>Adjustment In increases the available stock quantity.</li>
                        <li>Adjustment Out decreases the available stock quantity.</li>
                        <li>Adjustment Out cannot exceed the available quantity.</li>
                        <li>Quantity is entered in the base unit.</li>
                    </ul>
                </div>

                <hr>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> Save Movement
                    </button>

                    <a href="{{ route('stock-movements.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
