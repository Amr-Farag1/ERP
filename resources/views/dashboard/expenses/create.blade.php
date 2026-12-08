
@extends('dashboard.layouts.app')

@section('title', 'Create Expense')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Create Expense</h4>
            <p class="text-muted mb-0">Record a new expense.</p>
        </div>

        <a href="{{ route('expenses.index') }}" class="btn btn-secondary">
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
            <h5 class="mb-0">Expense Information</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('expenses.store') }}" method="POST">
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
                            Expense Title <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title') }}"
                               maxlength="255"
                               required>

                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Category <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="category"
                               class="form-control @error('category') is-invalid @enderror"
                               value="{{ old('category') }}"
                               maxlength="255"
                               placeholder="Example: Rent, Electricity, Maintenance"
                               required>

                        @error('category')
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
                            Expense Date <span class="text-danger">*</span>
                        </label>

                        <input type="date"
                               name="expense_date"
                               class="form-control @error('expense_date') is-invalid @enderror"
                               value="{{ old('expense_date', date('Y-m-d')) }}"
                               max="{{ date('Y-m-d') }}"
                               required>

                        @error('expense_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Description</label>

                        <textarea name="description"
                                  rows="3"
                                  maxlength="255"
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Notes</label>

                        <textarea name="notes"
                                  rows="3"
                                  maxlength="255"
                                  class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>

                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="alert alert-info mt-4 mb-0">
                    <i class="bi bi-info-circle me-1"></i>
                    Saving this expense will create a cash-out transaction and reduce the cashbox balance.
                </div>

                <hr>

                <div class="d-flex gap-2">
                    <button type="submit"
                            class="btn btn-primary"
                            {{ $cashboxes->isEmpty() ? 'disabled' : '' }}>
                        <i class="bi bi-check-lg me-1"></i> Save Expense
                    </button>

                    <a href="{{ route('expenses.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
