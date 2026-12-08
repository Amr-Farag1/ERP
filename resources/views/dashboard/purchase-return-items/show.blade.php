
@extends('dashboard.layouts.app')

@section('title', 'Purchase Return Item Details')

@section('content')
<div class="container-fluid p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Return Item Details</h1>
            <p class="text-muted mb-0">View returned product information</p>
        </div>

        <a href="{{ route('purchase-return-items.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i> Back to Items
        </a>
    </div>

    <div class="row g-4">

        {{-- Returned Item Information --}}
        <div class="col-lg-8">
            <div class="card">

                <div class="card-header">
                    <h2 class="h5 mb-0">Returned Item Information</h2>
                </div>

                <div class="card-body">

                    <div class="row g-4">

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">Product</small>
                            <strong>{{ $purchaseReturnItem->product?->name ?? '-' }}</strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">Unit</small>
                            <strong>
                                {{ $purchaseReturnItem->productUnit?->unit?->name ?? '-' }}

                                @if($purchaseReturnItem->productUnit?->unit?->symbol)
                                    ({{ $purchaseReturnItem->productUnit->unit->symbol }})
                                @endif
                            </strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">Returned Quantity</small>
                            <strong>{{ number_format($purchaseReturnItem->quantity, 3) }}</strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">Unit Price</small>
                            <strong>{{ number_format($purchaseReturnItem->unit_price, 2) }}</strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">Total</small>
                            <h5 class="text-primary mb-0">
                                {{ number_format($purchaseReturnItem->total, 2) }}
                            </h5>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">Item ID</small>
                            <strong>#{{ $purchaseReturnItem->id }}</strong>
                        </div>

                        <div class="col-12">
                            <small class="text-muted d-block mb-1">Notes</small>
                            <p class="mb-0">{{ $purchaseReturnItem->notes ?: '-' }}</p>
                        </div>

                    </div>

                </div>
            </div>
        </div>

        {{-- Related Documents --}}
        <div class="col-lg-4">

            <div class="card mb-4">
                <div class="card-header">
                    <h2 class="h5 mb-0">Purchase Return</h2>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Return Invoice</small>
                        <strong>
                            {{ $purchaseReturnItem->purchaseReturn?->invoice_number ?? '-' }}
                        </strong>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Return Date</small>
                        <strong>
                            {{ $purchaseReturnItem->purchaseReturn?->return_date?->format('Y-m-d') ?? '-' }}
                        </strong>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Return Status</small>

                        @if($purchaseReturnItem->purchaseReturn?->status === 'completed')
                            <span class="badge bg-success">Completed</span>
                        @elseif($purchaseReturnItem->purchaseReturn?->status === 'cancelled')
                            <span class="badge bg-danger">Cancelled</span>
                        @else
                            <span class="badge bg-secondary">
                                {{ ucfirst($purchaseReturnItem->purchaseReturn?->status ?? 'Unknown') }}
                            </span>
                        @endif
                    </div>

                    @if($purchaseReturnItem->purchaseReturn)
                        <a href="{{ route('purchase-returns.show', $purchaseReturnItem->purchaseReturn) }}"
                           class="btn btn-outline-primary w-100">
                            <i class="bi bi-eye me-1"></i> View Purchase Return
                        </a>
                    @endif

                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="h5 mb-0">Original Purchase Item</h2>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Original Purchased Quantity</small>
                        <strong>
                            {{ number_format($purchaseReturnItem->purchaseItem?->quantity ?? 0, 3) }}
                        </strong>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Original Unit Price</small>
                        <strong>
                            {{ number_format($purchaseReturnItem->purchaseItem?->unit_price ?? 0, 2) }}
                        </strong>
                    </div>

                    <div>
                        <small class="text-muted d-block mb-1">Original Item Total</small>
                        <strong>
                            {{ number_format($purchaseReturnItem->purchaseItem?->total ?? 0, 2) }}
                        </strong>
                    </div>

                </div>
            </div>

        </div>

    </div>

    <div class="card mt-4">
        <div class="card-body">
            <div class="row">

                <div class="col-md-6">
                    <small class="text-muted d-block mb-1">Created At</small>
                    {{ $purchaseReturnItem->created_at?->format('Y-m-d H:i') ?? '-' }}
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block mb-1">Last Updated</small>
                    {{ $purchaseReturnItem->updated_at?->format('Y-m-d H:i') ?? '-' }}
                </div>

            </div>
        </div>
    </div>

</div>
@endsection
