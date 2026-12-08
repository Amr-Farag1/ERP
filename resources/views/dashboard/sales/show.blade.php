
@extends('dashboard.layouts.app')

@section('title', 'Sale Details')

@section('content')
<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Sale Details</h1>
            <p class="text-muted mb-0">{{ $sale->invoice_number }}</p>
        </div>

        <div class="d-flex gap-2 align-items-center flex-wrap">

            {{-- Download PDF --}}
            <a href="{{ route('sales.pdf', $sale) }}" class="btn btn-danger">
                <i class="bi bi-file-earmark-pdf me-1"></i>
                Download PDF
            </a>

            {{-- Draft Actions --}}
            @if($sale->status === 'draft')

                <a href="{{ route('sales.edit', $sale) }}" class="btn btn-primary">
                    <i class="bi bi-pencil me-1"></i>
                    Edit
                </a>

                <form action="{{ route('sales.complete', $sale) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <button type="submit"
                            class="btn btn-success"
                            onclick="return confirm('Complete this sale?')">
                        <i class="bi bi-check-lg me-1"></i>
                        Complete Sale
                    </button>
                </form>

                <form action="{{ route('sales.destroy', $sale) }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn btn-danger"
                            onclick="return confirm('Cancel this sale?')">
                        <i class="bi bi-x-lg me-1"></i>
                        Cancel Sale
                    </button>
                </form>

            @endif

            {{-- Back --}}
            <a href="{{ route('sales.index') }}" class="btn btn-light">
                <i class="bi bi-arrow-left me-1"></i>
                Back
            </a>

        </div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Invoice Information --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Invoice Information</h5>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-3">
                    <label class="text-muted small">Invoice Number</label>
                    <div class="fw-semibold">{{ $sale->invoice_number }}</div>
                </div>

                <div class="col-md-3">
                    <label class="text-muted small">Customer</label>
                    <div class="fw-semibold">
                        {{ $sale->customer?->name ?? 'Walk-in Customer' }}
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="text-muted small">Warehouse</label>
                    <div class="fw-semibold">{{ $sale->warehouse->name }}</div>
                </div>

                <div class="col-md-3">
                    <label class="text-muted small">Sale Date</label>
                    <div class="fw-semibold">{{ $sale->sale_date }}</div>
                </div>

                <div class="col-md-3">
                    <label class="text-muted small">Created By</label>
                    <div class="fw-semibold">{{ $sale->user?->name ?? '-' }}</div>
                </div>

                <div class="col-md-3">
                    <label class="text-muted small">Status</label>
                    <div>
                        @if($sale->status === 'completed')
                            <span class="badge bg-success">Completed</span>
                        @elseif($sale->status === 'cancelled')
                            <span class="badge bg-danger">Cancelled</span>
                        @else
                            <span class="badge bg-warning text-dark">Draft</span>
                        @endif
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Notes</label>
                    <div class="fw-semibold">{{ $sale->notes ?: '-' }}</div>
                </div>

            </div>
        </div>
    </div>

    {{-- Sale Items --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Sale Items</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th>Unit</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Unit Cost</th>
                            <th>Discount</th>
                            <th>Total</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($sale->saleItems as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->product->name }}</td>
                                <td>{{ $item->productUnit->unit->name }}</td>
                                <td>{{ number_format($item->quantity, 3) }}</td>
                                <td>{{ number_format($item->unit_price, 2) }}</td>
                                <td>{{ number_format($item->unit_cost, 2) }}</td>
                                <td>{{ number_format($item->discount, 2) }}</td>
                                <td>{{ number_format($item->total, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">
                                    No items found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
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
                    <label class="text-muted small">Subtotal</label>
                    <div class="fw-semibold">
                        {{ number_format($sale->subtotal, 2) }}
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="text-muted small">Invoice Discount</label>
                    <div class="fw-semibold">
                        {{ number_format($sale->discount, 2) }}
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="text-muted small">Additional Cost</label>
                    <div class="fw-semibold">
                        {{ number_format($sale->additional_cost, 2) }}
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="text-muted small">Total</label>
                    <div class="fw-bold fs-5">
                        {{ number_format($sale->total, 2) }}
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="text-muted small">Paid Amount</label>
                    <div class="fw-semibold">
                        {{ number_format($sale->paid_amount, 2) }}
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="text-muted small">Remaining</label>
                    <div class="fw-semibold">
                        {{ number_format($sale->total - $sale->paid_amount, 2) }}
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection
