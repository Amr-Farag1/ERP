
@extends('dashboard.layouts.app')

@section('title', 'Edit Branch')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Edit Branch</h4>
            <p class="text-muted mb-0">Update branch information</p>
        </div>

        <a href="{{ route('branches.index') }}"
           class="btn btn-outline-secondary">
            Back
        </a>
    </div>

    <div class="card border rounded-3">

        <div class="card-header bg-white py-3">
            <h5 class="mb-1">Branch Information</h5>
            <p class="text-muted mb-0">
                Update {{ $branch->name }}
            </p>
        </div>

        <div class="card-body">

            <form action="{{ route('branches.update', $branch) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">

                        <label class="form-label">
                            Branch Name *
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $branch->name) }}"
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
                            value="{{ old('code', $branch->code) }}"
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
                            value="{{ old('phone', $branch->phone) }}">

                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="col-12">

                        <label class="form-label">Address</label>

                        <textarea
                            name="address"
                            rows="4"
                            class="form-control @error('address') is-invalid @enderror">{{ old('address', $branch->address) }}</textarea>

                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                </div>

                <div class="mt-4 d-flex gap-2">

                    <button type="submit" class="btn btn-primary px-4">
                        Update Branch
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
