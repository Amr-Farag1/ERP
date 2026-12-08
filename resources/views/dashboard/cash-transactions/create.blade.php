
@extends('dashboard.layouts.app')

@section('title', 'Create Cash Transaction')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Create Cash Transaction</h4>
            <p class="text-muted mb-0">Record a manual cash transaction.</p>
        </div>

        <a href="{{ route('cash-transactions.index') }}" class="btn btn-secondary">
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
            <h5 class="mb-0">Transaction Information</h5>
        </div>

        <div class="card-body">

            <form action="{{ route('cash-transactions.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">
                            Cashbox <span class="text-danger">*</span>
                        </label>

                        <select name="cashbox_id"
                                class="form-select @error('cashbox_id') is-invalid @enderror"
                                required>
                            <option value="">Select Cashbox</option>

                            @foreach($cashboxes as $cashbox)
                                <option value="{{ $cashbox->id }}"
                                        {{ old('cashbox_id') == $cashbox->id ? 'selected' : '' }}>
                                    {{ $cashbox->name }} - {{ $cashbox->code }}
                                    (Balance: {{ number_format($cashbox->current_balance, 2) }})
                                </option>
                            @endforeach
                        </select>

                        @error('cashbox_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        @if($cashboxes->isEmpty())
                            <small class="text-danger">
                                No active cashboxes are available.
                            </small>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Transaction Type <span class="text-danger">*</span>
                        </label>

                        <select name="type"
                                class="form-select @error('type') is-invalid @enderror"
                                required>
                            <option value="">Select Type</option>
                            <option value="in" {{ old('type') === 'in' ? 'selected' : '' }}>
                                Cash In
                            </option>
                            <option value="out" {{ old('type') === 'out' ? 'selected' : '' }}>
                                Cash Out
                            </option>
                        </select>

                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Transaction Kind <span class="text-danger">*</span>
                        </label>

                        <select name="transaction_kind"
                                class="form-select @error('transaction_kind') is-invalid @enderror"
                                required>
                            <option value="">Select Transaction Kind</option>

                            <option value="original"
                                {{ old('transaction_kind', 'original') === 'original' ? 'selected' : '' }}>
                                Original
                            </option>

                            <option value="adjustment"
                                {{ old('transaction_kind') === 'adjustment' ? 'selected' : '' }}>
                                Adjustment
                            </option>

                            <option value="cancellation"
                                {{ old('transaction_kind') === 'cancellation' ? 'selected' : '' }}>
                                Cancellation
                            </option>
                        </select>

                        @error('transaction_kind')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Amount <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="amount"
                               class="form-control @error('amount') is-invalid @enderror"
                               value="{{ old('amount') }}"
                               min="0.01"
                               step="0.01"
                               required>

                        @error('amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Transaction Date <span class="text-danger">*</span>
                        </label>

                        <input type="date"
                               name="transaction_date"
                               class="form-control @error('transaction_date') is-invalid @enderror"
                               value="{{ old('transaction_date', date('Y-m-d')) }}"
                               max="{{ date('Y-m-d') }}"
                               required>

                        @error('transaction_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Description</label>

                        <textarea name="description"
                                  rows="3"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Enter transaction description">{{ old('description') }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="alert alert-info mt-4 mb-0">
                    <i class="bi bi-info-circle me-1"></i>
                    Cash out transactions cannot exceed the selected cashbox's current balance.
                </div>

                <hr>

                <div class="d-flex gap-2">
                    <button type="submit"
                            class="btn btn-primary"
                            {{ $cashboxes->isEmpty() ? 'disabled' : '' }}>
                        <i class="bi bi-check-lg me-1"></i> Save Transaction
                    </button>

                    <a href="{{ route('cash-transactions.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
