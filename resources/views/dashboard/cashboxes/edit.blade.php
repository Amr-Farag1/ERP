
@extends('dashboard.layouts.app')

@section('title', 'Edit Cashbox')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Edit Cashbox</h4>
            <p class="text-muted mb-0">Update cashbox name and code.</p>
        </div>

        <a href="{{ route('cashboxes.index') }}" class="btn btn-secondary">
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
            <h5 class="mb-0">Cashbox Information</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('cashboxes.update', $cashbox) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Branch</label>

                        <input type="text"
                               class="form-control"
                               value="{{ $cashbox->branch->name ?? '-' }}"
                               readonly>

                        <small class="text-muted">
                            The branch cannot be changed.
                        </small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Current Balance</label>

                        <input type="text"
                               class="form-control"
                               value="{{ number_format($cashbox->current_balance, 2) }}"
                               readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Cashbox Name <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $cashbox->name) }}"
                               maxlength="255"
                               required>

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Code <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="code"
                               class="form-control @error('code') is-invalid @enderror"
                               value="{{ old('code', $cashbox->code) }}"
                               maxlength="255"
                               required>

                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Opening Balance</label>

                        <input type="text"
                               class="form-control"
                               value="{{ number_format($cashbox->opening_balance, 2) }}"
                               readonly>

                        <small class="text-muted">
                            Opening balance cannot be changed.
                        </small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status</label>

                        <input type="text"
                               class="form-control"
                               value="{{ $cashbox->is_active ? 'Active' : 'Inactive' }}"
                               readonly>
                    </div>

                </div>

                <hr>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> Update Cashbox
                    </button>

                    <a href="{{ route('cashboxes.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
