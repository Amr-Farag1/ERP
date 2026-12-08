
@extends('dashboard.layouts.app')

@section('title', 'Edit Warehouse')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4>Edit Warehouse</h4>
        <p class="text-muted mb-0">Update warehouse information</p>
    </div>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('warehouses.update', $warehouse) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Branch *</label>

                        <select name="branch_id"
                                class="form-select @error('branch_id') is-invalid @enderror"
                                required>

                            <option value="">Select Branch</option>

                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}"
                                    {{ old('branch_id', $warehouse->branch_id) == $branch->id ? 'selected' : '' }}>
                                    {{ $branch->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('branch_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Name *</label>

                        <input type="text"
                               name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $warehouse->name) }}"
                               required>

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Code *</label>

                        <input type="text"
                               name="code"
                               class="form-control @error('code') is-invalid @enderror"
                               value="{{ old('code', $warehouse->code) }}"
                               required>

                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Type *</label>

                        <select name="type"
                                class="form-select @error('type') is-invalid @enderror"
                                required>

                            <option value="warehouse"
                                {{ old('type', $warehouse->type) == 'warehouse' ? 'selected' : '' }}>
                                Warehouse
                            </option>

                            <option value="shop"
                                {{ old('type', $warehouse->type) == 'shop' ? 'selected' : '' }}>
                                Shop
                            </option>

                        </select>

                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Address</label>

                        <input type="text"
                               name="address"
                               class="form-control @error('address') is-invalid @enderror"
                               value="{{ old('address', $warehouse->address) }}">

                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status *</label>

                        <select name="is_active"
                                class="form-select @error('is_active') is-invalid @enderror"
                                required>

                            <option value="1"
                                {{ old('is_active', $warehouse->is_active) == '1' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0"
                                {{ old('is_active', $warehouse->is_active) == '0' ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                        @error('is_active')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="mt-4 d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        Update Warehouse
                    </button>

                    <a href="{{ route('warehouses.index') }}"
                       class="btn btn-outline-secondary">
                        Cancel
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>
@endsection
