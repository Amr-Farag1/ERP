
@extends('dashboard.layouts.app')

@section('title', 'Sales')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Sales</h1>
            <p class="text-muted mb-0">Manage sales invoices.</p>
        </div>

        <a href="{{ route('sales.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i> Create Sale
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white">
            <h5 class="mb-0">Sales Invoices</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Invoice Number</th>
                            <th>Customer</th>
                            <th>Warehouse</th>
                            <th>Sale Date</th>
                            <th>Total</th>
                            <th>Paid</th>
                            <th>Remaining</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($sales as $sale)
                            <tr>
                                <td>{{ $sale->invoice_number }}</td>
                                <td>{{ $sale->customer?->name ?? 'Walk-in Customer' }}</td>
                                <td>{{ $sale->warehouse->name }}</td>
                                <td>{{ $sale->sale_date }}</td>
                                <td>{{ number_format($sale->total, 2) }}</td>
                                <td>{{ number_format($sale->paid_amount, 2) }}</td>
                                <td>{{ number_format($sale->total - $sale->paid_amount, 2) }}</td>

                                <td>
                                    @if($sale->status === 'completed')
                                        <span class="badge bg-success">Completed</span>
                                    @elseif($sale->status === 'cancelled')
                                        <span class="badge bg-danger">Cancelled</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Draft</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-light btn-sm"
                                                type="button"
                                                data-bs-toggle="dropdown">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <a href="{{ route('sales.show', $sale) }}"
                                                   class="dropdown-item">
                                                    <i class="bi bi-eye me-2"></i> View
                                                </a>
                                            </li>

                                            @if($sale->status === 'draft')
                                                <li>
                                                    <a href="{{ route('sales.edit', $sale) }}"
                                                       class="dropdown-item">
                                                        <i class="bi bi-pencil me-2"></i> Edit
                                                    </a>
                                                </li>

                                                <li>
                                                    <form action="{{ route('sales.complete', $sale) }}"
                                                          method="POST">
                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="submit"
                                                                class="dropdown-item text-success"
                                                                onclick="return confirm('Complete this sale?')">
                                                            <i class="bi bi-check-circle me-2"></i> Complete
                                                        </button>
                                                    </form>
                                                </li>

                                                <li>
                                                    <form action="{{ route('sales.destroy', $sale) }}"
                                                          method="POST">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                                class="dropdown-item text-danger"
                                                                onclick="return confirm('Cancel this sale?')">
                                                            <i class="bi bi-x-circle me-2"></i> Cancel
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
                                <td colspan="9" class="text-center text-muted py-4">
                                    No sales invoices found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $sales->links() }}
        </div>
    </div>

</div>
@endsection
