
@extends('dashboard.layouts.app')

@section('title', 'Cashbox Details')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Cashbox Details</h4>
            <p class="text-muted mb-0">{{ $cashbox->name }}</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('cashboxes.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>

            @if(auth()->user()->hasPermission('cashboxes.update'))
                <a href="{{ route('cashboxes.edit', $cashbox) }}" class="btn btn-warning">
                    <i class="bi bi-pencil me-1"></i> Edit
                </a>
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

    {{-- Cashbox Information --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Cashbox Information</h5>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-3">
                    <label class="text-muted small">Cashbox Name</label>
                    <div class="fw-semibold">{{ $cashbox->name }}</div>
                </div>

                <div class="col-md-3">
                    <label class="text-muted small">Code</label>
                    <div class="fw-semibold">{{ $cashbox->code }}</div>
                </div>

                <div class="col-md-3">
                    <label class="text-muted small">Branch</label>
                    <div class="fw-semibold">{{ $cashbox->branch->name ?? '-' }}</div>
                </div>

                <div class="col-md-3">
                    <label class="text-muted small">Status</label>
                    <div>
                        @if($cashbox->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Opening Balance</label>
                    <h5>{{ number_format($cashbox->opening_balance, 2) }}</h5>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Current Balance</label>
                    <h5 class="text-primary">
                        {{ number_format($cashbox->current_balance, 2) }}
                    </h5>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Created At</label>
                    <div class="fw-semibold">
                        {{ $cashbox->created_at?->format('Y-m-d H:i') ?? '-' }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Cashbox Actions --}}
    @if(
        ($cashbox->is_active && auth()->user()->hasPermission('cashboxes.close')) ||
        (!$cashbox->is_active && auth()->user()->hasPermission('cashboxes.activate'))
    )
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Cashbox Actions</h5>
            </div>

            <div class="card-body">

                @if($cashbox->is_active && auth()->user()->hasPermission('cashboxes.close'))
                    <p class="text-muted">
                        You can close this cashbox only when its current balance is zero.
                    </p>

                    <form action="{{ route('cashboxes.destroy', $cashbox) }}"
                          method="POST"
                          onsubmit="return confirm('Are you sure you want to close this cashbox?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-lock me-1"></i> Close Cashbox
                        </button>
                    </form>
                @endif

                @if(!$cashbox->is_active && auth()->user()->hasPermission('cashboxes.activate'))
                    <p class="text-muted">
                        You can activate this cashbox only when its current balance is zero.
                    </p>

                    <form action="{{ route('cashboxes.activate', $cashbox) }}"
                          method="POST"
                          onsubmit="return confirm('Are you sure you want to activate this cashbox?')">
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-unlock me-1"></i> Activate Cashbox
                        </button>
                    </form>
                @endif

            </div>
        </div>
    @endif

    {{-- Cash Transactions --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Cash Transactions</h5>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Transaction Kind</th>
                        <th>Amount</th>
                        <th>Description</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transactions as $transaction)
                        <tr>
                            <td>{{ $transaction->id }}</td>

                            <td>{{ $transaction->transaction_date }}</td>

                            <td>
                                @if($transaction->type === 'in')
                                    <span class="badge bg-success">In</span>
                                @elseif($transaction->type === 'out')
                                    <span class="badge bg-danger">Out</span>
                                @else
                                    <span class="badge bg-secondary">
                                        {{ ucfirst($transaction->type) }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ $transaction->transaction_kind
                                    ? ucfirst(str_replace('_', ' ', $transaction->transaction_kind))
                                    : '-' }}
                            </td>

                            <td class="fw-semibold">
                                {{ number_format($transaction->amount, 2) }}
                            </td>

                            <td>{{ $transaction->description ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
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
