
@extends('dashboard.layouts.app')

@section('title', 'Warehouse Details')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h4 class="mb-1">Warehouse Details</h4>
            <p class="text-muted mb-0">
                View warehouse information and stock
            </p>
        </div>

        <div class="d-flex gap-2">

            <a href="{{ route('warehouses.edit', $warehouse) }}"
               class="btn btn-primary">
                <i class="bi bi-pencil me-1"></i>
                Edit
            </a>

            <a href="{{ route('warehouses.index') }}"
               class="btn btn-outline-secondary">
                Back
            </a>

        </div>

    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Warehouse Information --}}
    <div class="card mb-4">

        <div class="card-header">
            <h5 class="mb-0">Warehouse Information</h5>
        </div>

        <div class="card-body">

            <div class="row g-4">

                <div class="col-md-6">
                    <label class="text-muted small">Name</label>
                    <p class="fw-semibold mb-0">{{ $warehouse->name }}</p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Code</label>
                    <p class="mb-0">
                        <code>{{ $warehouse->code }}</code>
                    </p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Type</label>
                    <p class="mb-0">
                        {{ $warehouse->type == 'shop' ? 'Shop' : 'Warehouse' }}
                    </p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Branch</label>
                    <p class="mb-0">
                        {{ $warehouse->branch->name ?? '-' }}
                    </p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Address</label>
                    <p class="mb-0">
                        {{ $warehouse->address ?: '-' }}
                    </p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Status</label>
                    <p class="mb-0">
                        @if($warehouse->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Created At</label>
                    <p class="mb-0">
                        {{ $warehouse->created_at->format('Y-m-d H:i') }}
                    </p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Last Updated</label>
                    <p class="mb-0">
                        {{ $warehouse->updated_at->format('Y-m-d H:i') }}
                    </p>
                </div>

            </div>

        </div>
    </div>

    {{-- Warehouse Stock --}}
    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Warehouse Stock</h5>

            <span class="badge bg-primary">
                {{ $warehouse->warehouseStocks->count() }} Products
            </span>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Average Cost</th>
                            <th>Damaged Quantity</th>
                            <th>Damaged Average Cost</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($warehouse->warehouseStocks as $stock)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $stock->product->name ?? '-' }}
                                </td>

                                <td>
                                    {{ number_format($stock->quantity, 3) }}
                                </td>

                                <td>
                                    {{ number_format($stock->average_cost, 2) }}
                                </td>

                                <td>
                                    {{ number_format($stock->damaged_quantity, 3) }}
                                </td>

                                <td>
                                    {{ number_format($stock->damaged_average_cost, 2) }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No stock records found for this warehouse.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>
@endsection
