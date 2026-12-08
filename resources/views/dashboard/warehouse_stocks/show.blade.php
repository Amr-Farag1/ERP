
@extends('dashboard.layouts.app')

@section('title', 'Warehouse Stock Details')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Warehouse Stock Details</h4>
            <p class="text-muted mb-0">
                Product stock information in the selected warehouse.
            </p>
        </div>

        <a href="{{ route('warehouse-stocks.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Stocks
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white">
            <h5 class="mb-0">Stock Information</h5>
        </div>

        <div class="card-body">
            <div class="row g-4">

                <div class="col-md-6">
                    <label class="text-muted small">Product</label>
                    <h6>{{ $stock->product->name ?? '-' }}</h6>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Warehouse</label>
                    <h6>{{ $stock->warehouse->name ?? '-' }}</h6>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Available Quantity</label>
                    <h4 class="text-primary">
                        {{ number_format($stock->quantity, 3) }}
                    </h4>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Damaged Quantity</label>
                    <h4 class="text-danger">
                        {{ number_format($stock->damaged_quantity, 3) }}
                    </h4>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Average Cost</label>
                    <h5>
                        {{ number_format($stock->average_cost, 2) }}
                    </h5>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Damaged Average Cost</label>
                    <h5>
                        {{ number_format($stock->damaged_average_cost, 2) }}
                    </h5>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Total Available Stock Value</label>
                    <h5>
                        {{ number_format($stock->quantity * $stock->average_cost, 2) }}
                    </h5>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Total Damaged Stock Value</label>
                    <h5>
                        {{ number_format($stock->damaged_quantity * $stock->damaged_average_cost, 2) }}
                    </h5>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Last Updated</label>
                    <h6>
                        {{ $stock->updated_at?->format('Y-m-d H:i') ?? '-' }}
                    </h6>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Created At</label>
                    <h6>
                        {{ $stock->created_at?->format('Y-m-d H:i') ?? '-' }}
                    </h6>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection
