
@extends('dashboard.layouts.app')

@section('title', 'Customer Payment Details')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Customer Payment Details</h4>
            <p class="text-muted mb-0">Payment #{{ $customerPayment->id }}</p>
        </div>

        <a href="{{ route('customer-payments.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Payment Information</h5>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-4">
                    <label class="text-muted small">Payment ID</label>
                    <div class="fw-semibold">#{{ $customerPayment->id }}</div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Sale Invoice</label>

                    <div class="fw-semibold">
                        {{ $customerPayment->sale->invoice_number ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Customer</label>

                    <div class="fw-semibold">
                        {{ $customerPayment->sale->customer->name ?? 'No Customer' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Payment Date</label>

                    <div class="fw-semibold">
                        {{ $customerPayment->payment_date }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Payment Amount</label>

                    <div class="fw-bold text-success fs-5">
                        {{ number_format($customerPayment->amount, 2) }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Payment Method</label>

                    <div class="fw-semibold">
                        {{ ucfirst($customerPayment->payment_method) }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Cashbox</label>

                    <div class="fw-semibold">
                        {{ $customerPayment->cashbox->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Received By</label>

                    <div class="fw-semibold">
                        {{ $customerPayment->user->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Reference Number</label>

                    <div class="fw-semibold">
                        {{ $customerPayment->reference_number ?? '-' }}
                    </div>
                </div>

                @if($customerPayment->notes)
                    <div class="col-12">
                        <label class="text-muted small">Notes</label>
                        <div>{{ $customerPayment->notes }}</div>
                    </div>
                @endif

                <div class="col-md-4">
                    <label class="text-muted small">Created At</label>

                    <div class="fw-semibold">
                        {{ $customerPayment->created_at?->format('Y-m-d H:i') ?? '-' }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Cash Transactions --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Related Cash Transactions</h5>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Transaction ID</th>
                        <th>Cashbox</th>
                        <th>Type</th>
                        <th>Transaction Kind</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Description</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($customerPayment->cashTransactions as $transaction)
                        <tr>
                            <td>
                                <a href="{{ route('cash-transactions.show', $transaction) }}">
                                    #{{ $transaction->id }}
                                </a>
                            </td>

                            <td>{{ $transaction->cashbox->name ?? $customerPayment->cashbox->name ?? '-' }}</td>

                            <td>
                                <span class="badge bg-success">
                                    {{ ucfirst($transaction->type) }}
                                </span>
                            </td>

                            <td>{{ ucfirst($transaction->transaction_kind ?? '-') }}</td>

                            <td class="text-success fw-semibold">
                                {{ number_format($transaction->amount, 2) }}
                            </td>

                            <td>{{ $transaction->transaction_date }}</td>

                            <td>{{ $transaction->description ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No cash transactions found for this payment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
