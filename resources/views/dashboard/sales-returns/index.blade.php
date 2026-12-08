
@extends('dashboard.layouts.app')

@section('title', 'Sales Returns')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Sales Returns</h4>
            <p class="text-muted mb-0">Manage sales returns and exchanges.</p>
        </div>

        @if(auth()->user()->hasPermission('sales_returns.create'))
            <a href="{{ route('sales-returns.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> New Sales Return
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Return Invoices</h5>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Return Invoice</th>
                        <th>Sale Invoice</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Returned Total</th>
                        <th>Replacement Total</th>
                        <th>Difference</th>
                        <th>Status</th>
                        <th>Settlement</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($salesReturns as $salesReturn)
                        <tr>
                            <td>
                                <strong>{{ $salesReturn->invoice_number }}</strong>
                            </td>

                            <td>
                                {{ $salesReturn->sale->invoice_number ?? '-' }}
                            </td>

                            <td>
                                {{ $salesReturn->customer->name ?? '-' }}
                            </td>

                            <td>
                                {{ $salesReturn->return_date?->format('Y-m-d') ?? '-' }}
                            </td>

                            <td>
                                @if($salesReturn->type === 'exchange')
                                    <span class="badge bg-info">Exchange</span>
                                @else
                                    <span class="badge bg-primary">Return</span>
                                @endif
                            </td>

                            <td>{{ number_format($salesReturn->old_items_total, 2) }}</td>

                            <td>{{ number_format($salesReturn->new_items_total, 2) }}</td>

                            <td>
                                @if($salesReturn->difference > 0)
                                    <span class="text-success">
                                        {{ number_format($salesReturn->difference, 2) }}
                                    </span>
                                @elseif($salesReturn->difference < 0)
                                    <span class="text-danger">
                                        {{ number_format(abs($salesReturn->difference), 2) }}
                                    </span>
                                @else
                                    {{ number_format(0, 2) }}
                                @endif
                            </td>

                            <td>
                                @if($salesReturn->status === 'completed')
                                    <span class="badge bg-success">Completed</span>
                                @else
                                    <span class="badge bg-danger">Cancelled</span>
                                @endif
                            </td>

                            <td>
                                @if($salesReturn->settled_at)
                                    <span class="badge bg-success">
                                        {{ ucfirst($salesReturn->settlement_type) }}
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </td>

                            <td class="text-end">
                                @if(auth()->user()->hasPermission('sales_returns.view'))
                                    <a href="{{ route('sales-returns.show', $salesReturn) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                @endif

                                @if(
                                    $salesReturn->status === 'completed' &&
                                    $salesReturn->settled_at === null &&
                                    auth()->user()->hasPermission('sales_returns.cancel')
                                )
                                    <form action="{{ route('sales-returns.destroy', $salesReturn) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to cancel this return?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-x-circle"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center text-muted py-4">
                                No sales returns found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($salesReturns->hasPages())
            <div class="card-footer bg-white">
                {{ $salesReturns->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
