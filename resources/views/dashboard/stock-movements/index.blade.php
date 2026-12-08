
@extends('dashboard.layouts.app')

@section('title', 'Stock Movements')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Stock Movements</h4>
            <p class="text-muted mb-0">View and manage inventory movements.</p>
        </div>

        @if(auth()->user()->hasPermission('stock_movements.create'))
            <a href="{{ route('stock-movements.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Add Movement
            </a>
        @endif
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

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Filters --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Filters</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('stock-movements.index') }}" method="GET">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">Search Product</label>

                        <input type="text"
                               name="search"
                               class="form-control"
                               value="{{ request('search') }}"
                               placeholder="Product name">
                    </div>

                    <div class="col-md-4">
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

                    <div class="col-md-4">
                        <label class="form-label">Movement Type</label>

                        <select name="type" class="form-select">
                            <option value="">All Types</option>

                            @foreach($types as $type)
                                <option value="{{ $type }}"
                                    {{ request('type') == $type ? 'selected' : '' }}>
                                    {{ ucfirst(str_replace('_', ' ', $type)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i> Filter
                        </button>

                        <a href="{{ route('stock-movements.index') }}" class="btn btn-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Movements Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Movements List</h5>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Warehouse</th>
                        <th>Type</th>
                        <th>Quantity</th>
                        <th>Unit Cost</th>
                        <th>User</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($movements as $movement)
                        <tr>
                            <td>{{ $movement->id }}</td>

                            <td>{{ $movement->product->name ?? '-' }}</td>

                            <td>{{ $movement->warehouse->name ?? '-' }}</td>

                            <td>
                                <span class="badge bg-secondary">
                                    {{ ucfirst(str_replace('_', ' ', $movement->type)) }}
                                </span>
                            </td>

                            <td>{{ number_format($movement->quantity, 3) }}</td>

                            <td>{{ number_format($movement->unit_cost, 2) }}</td>

                            <td>{{ $movement->user->name ?? '-' }}</td>

                            <td>
                                {{ $movement->created_at?->format('Y-m-d H:i') ?? '-' }}
                            </td>

                            <td>
                                @if(auth()->user()->hasPermission('stock_movements.view'))
                                    <a href="{{ route('stock-movements.show', $movement) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="View Details">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                No stock movements found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($movements->hasPages())
            <div class="card-footer bg-white">
                {{ $movements->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
