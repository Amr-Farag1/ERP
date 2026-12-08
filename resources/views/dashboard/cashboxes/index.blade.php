
@extends('dashboard.layouts.app')

@section('title', 'Create Cashbox')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Create Cashbox</h4>
            <p class="text-muted mb-0">Add a new cashbox to a branch.</p>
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
            <form action="{{ route('cashboxes.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">
                            Branch <span class="text-danger">*</span>
                        </label>

                        <select name="branch_id"
                                class="form-select @error('branch_id') is-invalid @enderror"
                                required>
                            <option value="">Select Branch</option>

                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}"
                                        {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                                    {{ $branch->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('branch_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Cashbox Name <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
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
                               value="{{ old('code') }}"
                               maxlength="255"
                               required>

                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Opening Balance</label>

                        <input type="number"
                               name="opening_balance"
                               class="form-control @error('opening_balance') is-invalid @enderror"
                               value="{{ old('opening_balance', 0) }}"
                               min="0"
                               step="0.01">

                        @error('opening_balance')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            This amount will also be the initial current balance.
                        </small>
                    </div>

                    <div class="col-12">
                        <div class="form-check">
                            <input type="hidden" name="is_active" value="0">

                            <input type="checkbox"
                                   name="is_active"
                                   value="1"
                                   class="form-check-input"
                                   id="is-active"
                                   {{ old('is_active', '1') == '1' ? 'checked' : '' }}>

                            <label class="form-check-label" for="is-active">
                                Active Cashbox
                            </label>
                        </div>
                    </div>

                </div>

                <hr>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> Create Cashbox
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
