
@extends('dashboard.layouts.app')

@section('title', 'Warehouse Stocks')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4>Warehouse Stocks</h4>
        <p class="text-muted mb-0">
            View product quantities and costs in each warehouse.
        </p>
    </div>

    {{-- Search and Filters --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Search and Filters</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('warehouse-stocks.index') }}" method="GET">
                <div class="row g-3">

                    <div class="col-md-5">
                        <label class="form-label">Search Product</label>

                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Enter product name..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-5">
                        <label class="form-label">Warehouse</label>

                        <select name="warehouse_id" class="form-select">
                            <option value="">All Warehouses</option>

                            @foreach($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}"
                                    {{ request('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                    {{ $warehouse->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i> Search
                        </button>

                        <a href="{{ route('warehouse-stocks.index') }}"
                           class="btn btn-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Stocks Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Warehouse Stock List</h5>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Warehouse</th>
                        <th>Available Quantity</th>
                        <th>Damaged Quantity</th>
                        <th>Average Cost</th>
                        <th>Damaged Average Cost</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($stocks as $stock)
                        <tr>
                            <td>{{ $stocks->firstItem() + $loop->index }}</td>

                            <td>
                                {{ $stock->product->name ?? '-' }}
                            </td>

                            <td>
                                {{ $stock->warehouse->name ?? '-' }}
                            </td>

                            <td>
                                <span class="badge bg-primary">
                                    {{ number_format($stock->quantity, 3) }}
                                </span>
                            </td>

                            <td>
                                <span class="badge bg-danger">
                                    {{ number_format($stock->damaged_quantity, 3) }}
                                </span>
                            </td>

                            <td>
                                {{ number_format($stock->average_cost, 2) }}
                            </td>

                            <td>
                                {{ number_format($stock->damaged_average_cost, 2) }}
                            </td>

                            <td>
                                <a href="{{ route('warehouse-stocks.show', $stock) }}"
                                   class="btn btn-sm btn-outline-primary"
                                   title="View Details">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                No stock records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($stocks->hasPages())
            <div class="card-footer bg-white">
                {{ $stocks->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
