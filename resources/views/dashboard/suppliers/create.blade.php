
@extends('dashboard.layouts.app')

@section('title', 'Create Supplier')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Add New Supplier</h1>
            <p class="text-muted mb-0">Create a new supplier in your system.</p>
        </div>

        <a href="{{ route('suppliers.index') }}" class="btn btn-light">
            <i class="bi bi-arrow-left me-2"></i> Back
        </a>
    </div>

    <form action="{{ route('suppliers.store') }}" method="POST">
        @csrf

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

        <div class="row">

            <div class="col-xl-8 col-lg-8">

                {{-- Supplier Information --}}
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-truck me-2 text-primary"></i>
                            Supplier Information
                        </h5>
                    </div>

                    <div class="card-body">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">
                                    Supplier Name <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name') }}"
                                    placeholder="Enter supplier name"
                                    required>

                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Company Name</label>

                                <input
                                    type="text"
                                    name="company_name"
                                    class="form-control @error('company_name') is-invalid @enderror"
                                    value="{{ old('company_name') }}"
                                    placeholder="Enter company name">

                                @error('company_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Phone</label>

                                <input
                                    type="text"
                                    name="phone"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    value="{{ old('phone') }}"
                                    placeholder="Enter phone number">

                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Email</label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}"
                                    placeholder="Enter email address">

                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Tax Number</label>

                                <input
                                    type="text"
                                    name="tax_number"
                                    class="form-control @error('tax_number') is-invalid @enderror"
                                    value="{{ old('tax_number') }}"
                                    placeholder="Enter tax number">

                                @error('tax_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Status</label>

                                <select name="is_active" class="form-select">
                                    <option value="1" {{ old('is_active', 1) == 1 ? 'selected' : '' }}>
                                        Active
                                    </option>

                                    <option value="0" {{ old('is_active', 1) == 0 ? 'selected' : '' }}>
                                        Inactive
                                    </option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Address</label>

                                <textarea
                                    name="address"
                                    class="form-control @error('address') is-invalid @enderror"
                                    rows="3"
                                    placeholder="Enter supplier address">{{ old('address') }}</textarea>

                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Notes</label>

                                <textarea
                                    name="notes"
                                    class="form-control @error('notes') is-invalid @enderror"
                                    rows="3"
                                    placeholder="Additional notes about supplier">{{ old('notes') }}</textarea>

                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="d-flex justify-content-end gap-2 mb-4">
                    <a href="{{ route('suppliers.index') }}" class="btn btn-light">
                        Cancel
                    </a>

                    <button type="reset" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise me-2"></i>
                        Reset
                    </button>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-2"></i>
                        Save Supplier
                    </button>
                </div>

            </div>

            {{-- Supplier Guidelines --}}
            <div class="col-xl-4 col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-info-circle me-2 text-primary"></i>
                            Supplier Guidelines
                        </h5>
                    </div>

                    <div class="card-body">
                        <ul class="mb-0 ps-3">
                            <li class="mb-3">
                                Enter the supplier's official name.
                            </li>

                            <li class="mb-3">
                                Provide accurate contact information.
                            </li>

                            <li class="mb-3">
                                Keep the tax number for accounting records.
                            </li>

                            <li>
                                Inactive suppliers can be prevented from being used in new purchases according to your business rules.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>
@endsection
