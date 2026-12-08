
@extends('dashboard.layouts.app')

@section('title', 'Purchase Return Items')

@section('content')
<div class="container-fluid p-4">

    <div class="mb-4">
        <h1 class="h3 mb-1">Purchase Return Items</h1>
        <p class="text-muted mb-0">View items recorded in purchase returns</p>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h2 class="h5 mb-1">All Return Items</h2>
                <p class="text-muted small mb-0">Returned product details</p>
            </div>

            <span class="badge bg-primary rounded-pill">
                {{ $items->total() }} Items
            </span>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Return Invoice</th>
                            <th>Product</th>
                            <th>Unit</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Total</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($items as $item)
                            <tr>
                                <td>{{ $items->firstItem() + $loop->index }}</td>

                                <td>
                                    {{ $item->purchaseReturn?->invoice_number ?? '-' }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $item->product?->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->productUnit?->unit?->name ?? '-' }}

                                    @if($item->productUnit?->unit?->symbol)
                                        <span class="text-muted">
                                            ({{ $item->productUnit->unit->symbol }})
                                        </span>
                                    @endif
                                </td>

                                <td>{{ number_format($item->quantity, 3) }}</td>

                                <td>{{ number_format($item->unit_price, 2) }}</td>

                                <td>{{ number_format($item->total, 2) }}</td>

                                <td class="text-end">
                                    <a href="{{ route('purchase-return-items.show', $item) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye me-1"></i> View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted"></i>
                                    <h5 class="mt-3 mb-1">No Return Items Found</h5>
                                    <p class="text-muted mb-0">
                                        Returned items will appear here after creating a purchase return.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-3">
                <small class="text-muted">
                    Showing {{ $items->firstItem() ?? 0 }}
                    to {{ $items->lastItem() ?? 0 }}
                    of {{ $items->total() }} items
                </small>

                {{ $items->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
