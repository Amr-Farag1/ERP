
@extends('dashboard.layouts.app')

@section('title', 'Supplier Payment Details')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Supplier Payment Details</h4>
            <p class="text-muted mb-0">Payment #{{ $supplierPayment->id }}</p>
        </div>

        <a href="{{ route('supplier-payments.index') }}" class="btn btn-secondary">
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
                    <div class="fw-semibold">#{{ $supplierPayment->id }}</div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Purchase Invoice</label>
                    <div class="fw-semibold">
                        {{ $supplierPayment->purchase->invoice_number ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Supplier</label>
                    <div class="fw-semibold">
                        {{ $supplierPayment->purchase->supplier->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Payment Date</label>
                    <div class="fw-semibold">
                        {{ $supplierPayment->payment_date }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Payment Amount</label>
                    <div class="fw-bold text-danger fs-5">
                        {{ number_format($supplierPayment->amount, 2) }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Payment Method</label>
                    <div class="fw-semibold">
                        {{ ucfirst(str_replace('_', ' ', $supplierPayment->payment_method)) }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Cashbox</label>
                    <div class="fw-semibold">
                        {{ $supplierPayment->cashbox->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Paid By</label>
                    <div class="fw-semibold">
                        {{ $supplierPayment->user->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Reference Number</label>
                    <div class="fw-semibold">
                        {{ $supplierPayment->reference_number ?? '-' }}
                    </div>
                </div>

                @if($supplierPayment->notes)
                    <div class="col-12">
                        <label class="text-muted small">Notes</label>
                        <div>{{ $supplierPayment->notes }}</div>
                    </div>
                @endif

                <div class="col-md-4">
                    <label class="text-muted small">Created At</label>
                    <div class="fw-semibold">
                        {{ $supplierPayment->created_at?->format('Y-m-d H:i') ?? '-' }}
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
                        <th>Type</th>
                        <th>Transaction Kind</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Description</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($supplierPayment->cashTransactions as $transaction)
                        <tr>
                            <td>#{{ $transaction->id }}</td>

                            <td>
                                <span class="badge bg-danger">
                                    {{ ucfirst($transaction->type) }}
                                </span>
                            </td>

                            <td>
                                {{ ucfirst($transaction->transaction_kind) }}
                            </td>

                            <td class="fw-semibold text-danger">
                                {{ number_format($transaction->amount, 2) }}
                            </td>

                            <td>{{ $transaction->transaction_date }}</td>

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
    </div>

</div>
@endsection
