
@extends('dashboard.layouts.app')

@section('title', 'Purchase Details')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Purchase Details</h4>
            <p class="text-muted mb-0">
                Invoice: {{ $purchase->invoice_number }}
            </p>
        </div>

        <div class="d-flex gap-2">

            @if($purchase->status === 'draft' && auth()->user()->hasPermission('purchases.update'))
                <a href="{{ route('purchases.edit', $purchase) }}" class="btn btn-primary">
                    Edit Purchase
                </a>
            @endif

            @if($purchase->status === 'draft' && auth()->user()->hasPermission('purchases.receive'))
                <form action="{{ route('purchases.receive', $purchase) }}"
                      method="POST"
                      onsubmit="return confirm('Are you sure you want to receive this purchase?')">
                    @csrf

                    <button type="submit" class="btn btn-success">
                        Receive Purchase
                    </button>
                </form>
            @endif

            <a href="{{ route('purchases.index') }}" class="btn btn-secondary">
                Back
            </a>
        </div>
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

    {{-- Invoice Information --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Invoice Information</h5>
        </div>

        <div class="card-body">
            <div class="row g-4">

                <div class="col-md-4">
                    <small class="text-muted">Invoice Number</small>
                    <h6>{{ $purchase->invoice_number }}</h6>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Supplier</small>
                    <h6>{{ $purchase->supplier->name ?? '-' }}</h6>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Warehouse</small>
                    <h6>{{ $purchase->warehouse->name ?? '-' }}</h6>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Purchase Date</small>
                    <h6>{{ $purchase->purchase_date }}</h6>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Created By</small>
                    <h6>{{ $purchase->user->name ?? '-' }}</h6>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Status</small>
                    <div>
                        @if($purchase->status === 'completed')
                            <span class="badge bg-success">Completed</span>
                        @elseif($purchase->status === 'cancelled')
                            <span class="badge bg-danger">Cancelled</span>
                        @else
                            <span class="badge bg-warning text-dark">Draft</span>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Purchase Items --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Purchase Items</h5>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Unit</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Discount</th>
                        <th>Total</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($purchase->purchaseItems as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->product->name ?? '-' }}</td>
                            <td>{{ $item->productUnit->unit->name ?? '-' }}</td>
                            <td>{{ number_format($item->quantity, 3) }}</td>
                            <td>{{ number_format($item->unit_price, 2) }}</td>
                            <td>{{ number_format($item->discount, 2) }}</td>
                            <td>{{ number_format($item->total, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                No items found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Invoice Summary --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Invoice Summary</h5>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-3">
                    <small class="text-muted">Subtotal</small>
                    <h5>{{ number_format($purchase->subtotal, 2) }}</h5>
                </div>

                <div class="col-md-3">
                    <small class="text-muted">Discount</small>
                    <h5>{{ number_format($purchase->discount, 2) }}</h5>
                </div>

                <div class="col-md-3">
                    <small class="text-muted">Additional Cost</small>
                    <h5>{{ number_format($purchase->additional_cost, 2) }}</h5>
                </div>

                <div class="col-md-3">
                    <small class="text-muted">Total</small>
                    <h5 class="text-primary">
                        {{ number_format($purchase->total, 2) }}
                    </h5>
                </div>

                <div class="col-md-3">
                    <small class="text-muted">Paid Amount</small>
                    <h5 class="text-success">
                        {{ number_format($purchase->paid_amount, 2) }}
                    </h5>
                </div>

                <div class="col-md-3">
                    <small class="text-muted">Remaining</small>
                    <h5 class="text-danger">
                        {{ number_format($purchase->total - $purchase->paid_amount, 2) }}
                    </h5>
                </div>

            </div>

            @if($purchase->notes)
                <hr>
                <h6>Notes</h6>
                <p class="mb-0">{{ $purchase->notes }}</p>
            @endif
        </div>
    </div>

</div>
@endsection
