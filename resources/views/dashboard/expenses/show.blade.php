
@extends('dashboard.layouts.app')

@section('title', 'Expense Details')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Expense Details</h4>
            <p class="text-muted mb-0">Expense #{{ $expense->id }}</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('expenses.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>

            @if(!$expense->is_cancelled && auth()->user()->hasPermission('expenses.update'))
                <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-warning">
                    <i class="bi bi-pencil me-1"></i> Edit
                </a>
            @endif

            @if(!$expense->is_cancelled && auth()->user()->hasPermission('expenses.delete'))
                <form action="{{ route('expenses.destroy', $expense) }}"
                      method="POST"
                      onsubmit="return confirm('Are you sure you want to cancel this expense?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x-circle me-1"></i> Cancel Expense
                    </button>
                </form>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Expense Information --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Expense Information</h5>
        </div>

        <div class="card-body">
            <div class="row g-4">

                <div class="col-md-4">
                    <label class="text-muted small">Expense Number</label>
                    <div class="fw-semibold">#{{ $expense->id }}</div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Expense Date</label>
                    <div class="fw-semibold">{{ $expense->expense_date }}</div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Status</label>
                    <div>
                        @if($expense->is_cancelled)
                            <span class="badge bg-secondary">Cancelled</span>
                        @else
                            <span class="badge bg-success">Active</span>
                        @endif
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Title</label>
                    <div class="fw-semibold">{{ $expense->title }}</div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Category</label>
                    <div class="fw-semibold">{{ $expense->category }}</div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Amount</label>
                    <h5 class="text-danger">
                        {{ number_format($expense->amount, 2) }}
                    </h5>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Cashbox</label>
                    <div class="fw-semibold">
                        {{ $expense->cashbox->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Cashbox Code</label>
                    <div class="fw-semibold">
                        {{ $expense->cashbox->code ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Created By</label>
                    <div class="fw-semibold">
                        {{ $expense->user->name ?? '-' }}
                    </div>
                </div>

                <div class="col-12">
                    <label class="text-muted small">Description</label>
                    <div>{{ $expense->description ?: '-' }}</div>
                </div>

                <div class="col-12">
                    <label class="text-muted small">Notes</label>
                    <div>{{ $expense->notes ?: '-' }}</div>
                </div>

                @if($expense->is_cancelled)
                    <div class="col-md-4">
                        <label class="text-muted small">Cancelled At</label>
                        <div class="fw-semibold">
                            {{ $expense->cancelled_at?->format('Y-m-d H:i') ?? '-' }}
                        </div>
                    </div>
                @endif

                <div class="col-md-4">
                    <label class="text-muted small">Created At</label>
                    <div class="fw-semibold">
                        {{ $expense->created_at?->format('Y-m-d H:i') ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Last Updated</label>
                    <div class="fw-semibold">
                        {{ $expense->updated_at?->format('Y-m-d H:i') ?? '-' }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Related Cash Transactions --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Related Cash Transactions</h5>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Kind</th>
                        <th>Amount</th>
                        <th>Description</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($expense->cashTransactions as $transaction)
                        <tr>
                            <td>{{ $transaction->id }}</td>

                            <td>{{ $transaction->transaction_date }}</td>

                            <td>
                                @if($transaction->type === 'in')
                                    <span class="badge bg-success">Cash In</span>
                                @else
                                    <span class="badge bg-danger">Cash Out</span>
                                @endif
                            </td>

                            <td>
                                {{ ucfirst(str_replace('_', ' ', $transaction->transaction_kind)) }}
                            </td>

                            <td class="fw-semibold">
                                {{ number_format($transaction->amount, 2) }}
                            </td>

                            <td>{{ $transaction->description ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                No related cash transactions found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
