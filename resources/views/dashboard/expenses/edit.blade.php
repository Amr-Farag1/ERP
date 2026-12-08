
@extends('dashboard.layouts.app')

@section('title', 'Edit Expense')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Edit Expense</h4>
            <p class="text-muted mb-0">Update expense information.</p>
        </div>

        <a href="{{ route('expenses.show', $expense) }}" class="btn btn-secondary">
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
            <form action="{{ route('expenses.update', $expense) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Cashbox</label>

                        <input type="text"
                               class="form-control"
                               value="{{ $expense->cashbox->name ?? '-' }}"
                               readonly>

                        <small class="text-muted">
                            The cashbox cannot be changed.
                        </small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Expense Title <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $expense->title) }}"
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
                               value="{{ old('category', $expense->category) }}"
                               maxlength="255"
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
                               value="{{ old('amount', $expense->amount) }}"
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
                               value="{{ old('expense_date', $expense->expense_date) }}"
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
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $expense->description) }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Notes</label>

                        <textarea name="notes"
                                  rows="3"
                                  maxlength="255"
                                  class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $expense->notes) }}</textarea>

                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="alert alert-warning mt-4 mb-0">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    If you change the amount, the system will create adjustment transactions in the cashbox.
                </div>

                <hr>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> Update Expense
                    </button>

                    <a href="{{ route('expenses.show', $expense) }}" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
