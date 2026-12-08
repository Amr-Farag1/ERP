
@extends('dashboard.layouts.app')

@section('title', 'Sales Return Item Details')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Sales Return Item Details</h4>
            <p class="text-muted mb-0">Item #{{ $salesReturnItem->id }}</p>
        </div>

        <a href="{{ route('sales-return-items.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Item Information</h5>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-4">
                    <label class="text-muted small">Return Invoice</label>

                    <div class="fw-semibold">
                        @if($salesReturnItem->salesReturn)
                            <a href="{{ route('sales-returns.show', $salesReturnItem->salesReturn) }}">
                                {{ $salesReturnItem->salesReturn->invoice_number }}
                            </a>
                        @else
                            -
                        @endif
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Original Sale Invoice</label>

                    <div class="fw-semibold">
                        {{ $salesReturnItem->salesReturn->sale->invoice_number ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Product</label>
                    <div class="fw-semibold">
                        {{ $salesReturnItem->product->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Item Type</label>

                    <div>
                        @if($salesReturnItem->type === 'replacement')
                            <span class="badge bg-info">Replacement</span>
                        @else
                            <span class="badge bg-primary">Returned</span>
                        @endif
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Unit</label>
                    <div class="fw-semibold">
                        {{ $salesReturnItem->productUnit->unit->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Quantity</label>
                    <div class="fw-semibold">
                        {{ number_format($salesReturnItem->quantity, 3) }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Condition</label>

                    <div>
                        @if($salesReturnItem->type === 'replacement')
                            -
                        @elseif($salesReturnItem->condition === 'good')
                            <span class="badge bg-success">Good</span>
                        @elseif($salesReturnItem->condition === 'damaged')
                            <span class="badge bg-warning text-dark">Damaged</span>
                        @else
                            -
                        @endif
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Unit Price</label>
                    <div class="fw-semibold">
                        {{ number_format($salesReturnItem->unit_price, 2) }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Total</label>
                    <div class="fw-semibold">
                        {{ number_format($salesReturnItem->total, 2) }}
                    </div>
                </div>

                @if($salesReturnItem->saleItem)
                    <div class="col-md-4">
                        <label class="text-muted small">Original Sale Item ID</label>
                        <div class="fw-semibold">{{ $salesReturnItem->sale_item_id }}</div>
                    </div>
                @endif

                @if($salesReturnItem->notes)
                    <div class="col-12">
                        <label class="text-muted small">Notes</label>
                        <div>{{ $salesReturnItem->notes }}</div>
                    </div>
                @endif

                <div class="col-md-4">
                    <label class="text-muted small">Created At</label>
                    <div class="fw-semibold">
                        {{ $salesReturnItem->created_at?->format('Y-m-d H:i') ?? '-' }}
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection
