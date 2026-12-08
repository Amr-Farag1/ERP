
@extends('dashboard.layouts.app')

@section('title', 'Stock Movement Details')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Stock Movement Details</h4>
            <p class="text-muted mb-0">Movement #{{ $stockMovement->id }}</p>
        </div>

        <a href="{{ route('stock-movements.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white">
            <h5 class="mb-0">Movement Information</h5>
        </div>

        <div class="card-body">
            <div class="row g-4">

                <div class="col-md-4">
                    <label class="text-muted small">Movement Number</label>
                    <div class="fw-semibold">#{{ $stockMovement->id }}</div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Product</label>
                    <div class="fw-semibold">
                        {{ $stockMovement->product->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Warehouse</label>
                    <div class="fw-semibold">
                        {{ $stockMovement->warehouse->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Movement Type</label>
                    <div>
                        <span class="badge bg-secondary">
                            {{ ucfirst(str_replace('_', ' ', $stockMovement->type)) }}
                        </span>
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Stock Status</label>
                    <div>
                        @if($stockMovement->stock_status === 'available')
                            <span class="badge bg-success">Available</span>
                        @elseif($stockMovement->stock_status === 'damaged')
                            <span class="badge bg-danger">Damaged</span>
                        @else
                            <span class="badge bg-secondary">
                                {{ ucfirst($stockMovement->stock_status) }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Quantity</label>
                    <h5>{{ number_format($stockMovement->quantity, 3) }}</h5>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Unit Cost</label>
                    <div class="fw-semibold">
                        {{ number_format($stockMovement->unit_cost, 2) }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Created By</label>
                    <div class="fw-semibold">
                        {{ $stockMovement->user->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Created At</label>
                    <div class="fw-semibold">
                        {{ $stockMovement->created_at?->format('Y-m-d H:i') ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Reference Type</label>
                    <div class="fw-semibold">
                        {{ $stockMovement->reference_type
                            ? class_basename($stockMovement->reference_type)
                            : '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Reference ID</label>
                    <div class="fw-semibold">
                        {{ $stockMovement->reference_id
                            ? '#' . $stockMovement->reference_id
                            : '-' }}
                    </div>
                </div>

                <div class="col-12">
                    <label class="text-muted small">Notes</label>
                    <div>
                        {{ $stockMovement->notes ?: '-' }}
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection
