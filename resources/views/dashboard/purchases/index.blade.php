
@extends('dashboard.layouts.app')

@section('title', 'Purchases')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Purchases</h4>
            <p class="text-muted mb-0">Manage purchase invoices</p>
        </div>

        @if(auth()->user()->hasPermission('purchases.create'))
            <a href="{{ route('purchases.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> New Purchase
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Statistics --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Purchases</p>
                    <h4>{{ $stats['total'] }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">Draft</p>
                    <h4>{{ $stats['draft'] }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">Completed</p>
                    <h4>{{ $stats['completed'] }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">Completed Amount</p>
                    <h4>{{ number_format($stats['total_amount'], 2) }}</h4>
                </div>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form action="{{ route('purchases.index') }}" method="GET">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Search</label>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Invoice number or supplier..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>
                                Draft
                            </option>
                            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>
                                Completed
                            </option>
                            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>
                                Cancelled
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary">
                            Filter
                        </button>

                        <a href="{{ route('purchases.index') }}" class="btn btn-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Purchases Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Purchase Invoices</h5>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Invoice</th>
                        <th>Supplier</th>
                        <th>Warehouse</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Paid</th>
                        <th>Remaining</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($purchases as $purchase)
                        <tr>
                            <td>{{ $purchase->invoice_number }}</td>
                            <td>{{ $purchase->supplier->name ?? '-' }}</td>
                            <td>{{ $purchase->warehouse->name ?? '-' }}</td>
                            <td>{{ $purchase->purchase_date }}</td>
                            <td>{{ number_format($purchase->total, 2) }}</td>
                            <td>{{ number_format($purchase->paid_amount, 2) }}</td>
                            <td>{{ number_format($purchase->total - $purchase->paid_amount, 2) }}</td>

                            <td>
                                @if($purchase->status === 'completed')
                                    <span class="badge bg-success">Completed</span>
                                @elseif($purchase->status === 'cancelled')
                                    <span class="badge bg-danger">Cancelled</span>
                                @else
                                    <span class="badge bg-warning text-dark">Draft</span>
                                @endif
                            </td>

                            <td class="text-end">
                                <div class="dropdown">
                                    <button
                                        class="btn btn-sm btn-outline-secondary"
                                        type="button"
                                        data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots"></i>
                                    </button>

                                    <ul class="dropdown-menu dropdown-menu-end">

                                        @if(auth()->user()->hasPermission('purchases.view'))
                                            <li>
                                                <a class="dropdown-item"
                                                   href="{{ route('purchases.show', $purchase) }}">
                                                    <i class="bi bi-eye me-2"></i>
                                                    View
                                                </a>
                                            </li>
                                        @endif

                                        @if($purchase->status === 'draft' && auth()->user()->hasPermission('purchases.update'))
                                            <li>
                                                <a class="dropdown-item"
                                                   href="{{ route('purchases.edit', $purchase) }}">
                                                    <i class="bi bi-pencil me-2"></i>
                                                    Edit
                                                </a>
                                            </li>
                                        @endif

                                        @if($purchase->status === 'draft' && auth()->user()->hasPermission('purchases.receive'))
                                            <li>
                                                <form action="{{ route('purchases.receive', $purchase) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Are you sure you want to receive this purchase?')">
                                                    @csrf

                                                    <button type="submit" class="dropdown-item text-success">
                                                        <i class="bi bi-box-seam me-2"></i>
                                                        Receive Purchase
                                                    </button>
                                                </form>
                                            </li>
                                        @endif

                                        @if($purchase->status === 'draft' && auth()->user()->hasPermission('purchases.delete'))
                                            <li>
                                                @if(auth()->user()->hasPermission('purchases.view') || auth()->user()->hasPermission('purchases.update') || auth()->user()->hasPermission('purchases.receive'))
                                                    <hr class="dropdown-divider">
                                                @endif

                                                <form action="{{ route('purchases.destroy', $purchase) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Are you sure you want to delete this draft purchase?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="dropdown-item text-danger">
                                                        <i class="bi bi-trash me-2"></i>
                                                        Delete
                                                    </button>
                                                </form>
                                            </li>
                                        @endif

                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">
                                No purchases found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-body">
            {{ $purchases->links() }}
        </div>
    </div>

</div>
@endsection
