
@extends('dashboard.layouts.app')

@section('title', 'Stock Transfer Details')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Stock Transfer Details</h4>
            <p class="text-muted mb-0">
                Transfer #{{ $transfer->transfer_number }}
            </p>
        </div>

        <a href="{{ route('stock-transfers.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Transfer Information --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Transfer Information</h5>
        </div>

        <div class="card-body">
            <div class="row g-4">

                <div class="col-md-4">
                    <label class="text-muted small">Transfer Number</label>
                    <div class="fw-semibold">
                        {{ $transfer->transfer_number }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Transfer Date</label>
                    <div class="fw-semibold">
                        {{ $transfer->transfer_date }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Created At</label>
                    <div class="fw-semibold">
                        {{ $transfer->created_at?->format('Y-m-d H:i') ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">From Warehouse</label>
                    <div class="fw-semibold">
                        {{ $transfer->fromWarehouse->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">To Warehouse</label>
                    <div class="fw-semibold">
                        {{ $transfer->toWarehouse->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Created By</label>
                    <div class="fw-semibold">
                        {{ $transfer->user->name ?? 'System' }}
                    </div>
                </div>

                <div class="col-12">
                    <label class="text-muted small">Notes</label>
                    <div>
                        {{ $transfer->notes ?: '-' }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Transfer Items --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white">
            <h5 class="mb-0">Transferred Products</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Unit Cost</th>
                            <th>Total Cost</th>
                        </tr>
                    </thead>

                    <tbody>
                        @php
                            $totalCost = 0;
                        @endphp

                        @forelse($transfer->items as $item)
                            @php
                                $itemTotal = $item->quantity * $item->unit_cost;
                                $totalCost += $itemTotal;
                            @endphp

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $item->product->name ?? '-' }}
                                </td>

                                <td>
                                    {{ number_format($item->quantity, 3) }}
                                </td>

                                <td>
                                    {{ number_format($item->unit_cost, 2) }}
                                </td>

                                <td>
                                    {{ number_format($itemTotal, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    No products found in this transfer.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end">Total Cost</th>
                            <th>{{ number_format($totalCost, 2) }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
