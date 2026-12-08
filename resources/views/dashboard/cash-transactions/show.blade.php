
@extends('dashboard.layouts.app')

@section('title', 'Cash Transaction Details')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Cash Transaction Details</h4>
            <p class="text-muted mb-0">Transaction #{{ $cashTransaction->id }}</p>
        </div>

        <a href="{{ route('cash-transactions.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Transaction Information</h5>
        </div>

        <div class="card-body">
            <div class="row g-4">

                <div class="col-md-4">
                    <label class="text-muted small">Transaction Number</label>
                    <div class="fw-semibold">#{{ $cashTransaction->id }}</div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Transaction Date</label>
                    <div class="fw-semibold">
                        {{ $cashTransaction->transaction_date }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Created At</label>
                    <div class="fw-semibold">
                        {{ $cashTransaction->created_at?->format('Y-m-d H:i') ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Cashbox</label>
                    <div class="fw-semibold">
                        {{ $cashTransaction->cashbox->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Cashbox Code</label>
                    <div class="fw-semibold">
                        {{ $cashTransaction->cashbox->code ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Branch</label>
                    <div class="fw-semibold">
                        {{ $cashTransaction->cashbox->branch->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Transaction Type</label>
                    <div>
                        @if($cashTransaction->type === 'in')
                            <span class="badge bg-success">Cash In</span>
                        @elseif($cashTransaction->type === 'out')
                            <span class="badge bg-danger">Cash Out</span>
                        @else
                            <span class="badge bg-secondary">
                                {{ ucfirst($cashTransaction->type) }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Transaction Kind</label>
                    <div class="fw-semibold">
                        {{ ucfirst(str_replace('_', ' ', $cashTransaction->transaction_kind ?? '-')) }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Amount</label>
                    <h5 class="{{ $cashTransaction->type === 'in' ? 'text-success' : 'text-danger' }}">
                        {{ $cashTransaction->type === 'in' ? '+' : '-' }}
                        {{ number_format($cashTransaction->amount, 2) }}
                    </h5>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Created By</label>
                    <div class="fw-semibold">
                        {{ $cashTransaction->user->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-8">
                    <label class="text-muted small">Description</label>
                    <div class="fw-semibold">
                        {{ $cashTransaction->description ?: '-' }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    @if($cashTransaction->reference_type && $cashTransaction->reference_id)
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <h5 class="mb-0">Reference Information</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="text-muted small">Reference Type</label>
                        <div class="fw-semibold">
                            {{ class_basename($cashTransaction->reference_type) }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="text-muted small">Reference ID</label>
                        <div class="fw-semibold">
                            #{{ $cashTransaction->reference_id }}
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="text-muted small">Reference Record</label>
                        <div class="fw-semibold">
                            @if($cashTransaction->reference)
                                {{ class_basename($cashTransaction->reference_type) }}
                                #{{ $cashTransaction->reference->id }}
                            @else
                                Reference record is no longer available.
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>
    @endif

</div>
@endsection
