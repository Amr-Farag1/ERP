
@extends('dashboard.layouts.app')

@section('title', 'Create Branch')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Create Branch</h4>
            <p class="text-muted mb-0">Add a new company branch</p>
        </div>

        <a href="{{ route('branches.index') }}"
           class="btn btn-outline-secondary">
            Back
        </a>
    </div>

    <div class="card border rounded-3">

        <div class="card-header bg-white py-3">
            <h5 class="mb-1">Branch Information</h5>
            <p class="text-muted mb-0">Enter branch details</p>
        </div>

        <div class="card-body">

            <form action="{{ route('branches.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">

                        <label class="form-label">
                            Branch Name *
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}"
                            required>

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Branch Code *
                        </label>

                        <input
                            type="text"
                            name="code"
                            class="form-control @error('code') is-invalid @enderror"
                            value="{{ old('code') }}"
                            required>

                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">Phone</label>

                        <input
                            type="text"
                            name="phone"
                            class="form-control @error('phone') is-invalid @enderror"
                            value="{{ old('phone') }}">

                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">Status</label>

                        <select
                            name="is_active"
                            class="form-select @error('is_active') is-invalid @enderror">

                            <option value="1"
                                {{ old('is_active', '1') == '1' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0"
                                {{ old('is_active') == '0' ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                        @error('is_active')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="col-12">

                        <label class="form-label">Address</label>

                        <textarea
                            name="address"
                            rows="4"
                            class="form-control @error('address') is-invalid @enderror">{{ old('address') }}</textarea>

                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                </div>

                <div class="mt-4 d-flex gap-2">

                    <button type="submit" class="btn btn-primary px-4">
                        Save Branch
                    </button>

                    <a href="{{ route('branches.index') }}"
                       class="btn btn-outline-secondary px-4">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>
@endsection
