
@extends('dashboard.layouts.app')

@section('title', 'Purchase Returns')

@section('content')
<div class="container-fluid p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Purchase Returns</h1>
            <p class="text-muted mb-0">Manage returned purchases</p>
        </div>

        @if(auth()->user()->hasPermission('purchase_returns.create'))
            <a href="{{ route('purchase-returns.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-2"></i> Create Return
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

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h2 class="h5 mb-1">All Purchase Returns</h2>
                <p class="text-muted small mb-0">Purchase return records</p>
            </div>

            <span class="badge bg-primary rounded-pill">
                {{ $purchaseReturns->total() }} Returns
            </span>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Return Invoice</th>
                            <th>Purchase Invoice</th>
                            <th>Supplier</th>
                            <th>Return Date</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Settlement</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($purchaseReturns as $return)
                            <tr>
                                <td>{{ $purchaseReturns->firstItem() + $loop->index }}</td>

                                <td class="fw-semibold">
                                    {{ $return->invoice_number }}
                                </td>

                                <td>
                                    {{ $return->purchase?->invoice_number ?? '-' }}
                                </td>

                                <td>
                                    {{ $return->supplier?->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $return->return_date?->format('Y-m-d') ?? $return->return_date }}
                                </td>

                                <td>
                                    {{ number_format($return->total, 2) }}
                                </td>

                                <td>
                                    @if($return->status === 'completed')
                                        <span class="badge bg-success">Completed</span>
                                    @elseif($return->status === 'cancelled')
                                        <span class="badge bg-danger">Cancelled</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($return->status) }}</span>
                                    @endif
                                </td>

                                <td>
                                    @if($return->settled_at)
                                        <span class="badge bg-success">Settled</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @endif
                                </td>

                                <td class="text-end">
                                    @if(auth()->user()->hasPermission('purchase_returns.view'))
                                        <a href="{{ route('purchase-returns.show', $return) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> View
                                        </a>
                                    @endif

                                    @if($return->status === 'completed'
                                        && !$return->settled_at
                                        && auth()->user()->hasPermission('purchase_returns.cancel'))
                                        <form action="{{ route('purchase-returns.destroy', $return) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Cancel this purchase return? Stock will be restored.')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-x-circle"></i> Cancel
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <i class="bi bi-arrow-return-left fs-1 text-muted"></i>
                                    <h5 class="mt-3">No Purchase Returns Found</h5>
                                    <p class="text-muted mb-0">
                                        No purchase returns have been created yet.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-3">
                <small class="text-muted">
                    Showing {{ $purchaseReturns->firstItem() ?? 0 }}
                    to {{ $purchaseReturns->lastItem() ?? 0 }}
                    of {{ $purchaseReturns->total() }} returns
                </small>

                {{ $purchaseReturns->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
