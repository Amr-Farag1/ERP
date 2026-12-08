
@extends('dashboard.layouts.app')

@section('title', 'Cash Transactions')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Cash Transactions</h4>
            <p class="text-muted mb-0">View all cash inflows and outflows.</p>
        </div>

        @if(auth()->user()->hasPermission('cash_transactions.create'))
            <a href="{{ route('cash-transactions.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Add Transaction
            </a>
        @endif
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

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Transactions List</h5>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Cashbox</th>
                        <th>Type</th>
                        <th>Transaction Kind</th>
                        <th>Amount</th>
                        <th>User</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transactions as $transaction)
                        <tr>
                            <td>{{ $transaction->id }}</td>

                            <td>
                                {{ $transaction->transaction_date }}
                            </td>

                            <td>
                                {{ $transaction->cashbox->name ?? '-' }}
                            </td>

                            <td>
                                @if($transaction->type === 'in')
                                    <span class="badge bg-success">Cash In</span>
                                @elseif($transaction->type === 'out')
                                    <span class="badge bg-danger">Cash Out</span>
                                @else
                                    <span class="badge bg-secondary">
                                        {{ ucfirst($transaction->type) }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ ucfirst(str_replace('_', ' ', $transaction->transaction_kind ?? '-')) }}
                            </td>

                            <td class="fw-semibold">
                                {{ number_format($transaction->amount, 2) }}
                            </td>

                            <td>
                                {{ $transaction->user->name ?? '-' }}
                            </td>

                            <td>
                                @if(auth()->user()->hasPermission('cash_transactions.view'))
                                    <a href="{{ route('cash-transactions.show', $transaction) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="View Details">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                No cash transactions found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($transactions->hasPages())
            <div class="card-footer bg-white">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
