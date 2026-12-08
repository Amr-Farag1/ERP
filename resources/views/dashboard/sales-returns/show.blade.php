
@extends('dashboard.layouts.app')

@section('title', 'Sales Return Details')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Sales Return Details</h4>
            <p class="text-muted mb-0">{{ $salesReturn->invoice_number }}</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('sales-returns.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>

            @if(
                $salesReturn->status === 'completed' &&
                $salesReturn->settled_at === null &&
                auth()->user()->hasPermission('sales_returns.cancel')
            )
                <form action="{{ route('sales-returns.destroy', $salesReturn) }}"
                      method="POST"
                      onsubmit="return confirm('Are you sure you want to cancel this return?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-outline-danger">
                        <i class="bi bi-x-circle me-1"></i> Cancel Return
                    </button>
                </form>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Basic Information --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Return Information</h5>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-3">
                    <label class="text-muted small">Return Invoice</label>
                    <div class="fw-semibold">{{ $salesReturn->invoice_number }}</div>
                </div>

                <div class="col-md-3">
                    <label class="text-muted small">Original Sale</label>
                    <div class="fw-semibold">
                        {{ $salesReturn->sale->invoice_number ?? '-' }}
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="text-muted small">Customer</label>
                    <div class="fw-semibold">
                        {{ $salesReturn->customer->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="text-muted small">Return Date</label>
                    <div class="fw-semibold">
                        {{ $salesReturn->return_date?->format('Y-m-d') ?? '-' }}
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="text-muted small">Type</label>
                    <div>
                        @if($salesReturn->type === 'exchange')
                            <span class="badge bg-info">Exchange</span>
                        @else
                            <span class="badge bg-primary">Return</span>
                        @endif
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="text-muted small">Status</label>
                    <div>
                        @if($salesReturn->status === 'completed')
                            <span class="badge bg-success">Completed</span>
                        @else
                            <span class="badge bg-danger">Cancelled</span>
                        @endif
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="text-muted small">Created By</label>
                    <div class="fw-semibold">{{ $salesReturn->user->name ?? '-' }}</div>
                </div>

                <div class="col-md-3">
                    <label class="text-muted small">Settlement Status</label>
                    <div>
                        @if($salesReturn->settled_at)
                            <span class="badge bg-success">Settled</span>
                        @else
                            <span class="badge bg-warning text-dark">Pending</span>
                        @endif
                    </div>
                </div>

                @if($salesReturn->notes)
                    <div class="col-12">
                        <label class="text-muted small">Notes</label>
                        <div>{{ $salesReturn->notes }}</div>
                    </div>
                @endif

            </div>
        </div>
    </div>

    {{-- Return Items --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Return Items</h5>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Product</th>
                        <th>Item Type</th>
                        <th>Unit</th>
                        <th>Quantity</th>
                        <th>Condition</th>
                        <th>Unit Price</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($salesReturn->items as $item)
                        <tr>
                            <td>{{ $item->product->name ?? '-' }}</td>

                            <td>
                                @if($item->type === 'replacement')
                                    <span class="badge bg-info">Replacement</span>
                                @else
                                    <span class="badge bg-primary">Returned</span>
                                @endif
                            </td>

                            <td>{{ $item->productUnit->unit->name ?? '-' }}</td>

                            <td>{{ number_format($item->quantity, 3) }}</td>

                            <td>
                                @if($item->type === 'replacement')
                                    -
                                @elseif($item->condition === 'good')
                                    <span class="badge bg-success">Good</span>
                                @else
                                    <span class="badge bg-warning text-dark">Damaged</span>
                                @endif
                            </td>

                            <td>{{ number_format($item->unit_price, 2) }}</td>

                            <td>{{ number_format($item->total, 2) }}</td>

                            <td>
                                <a href="{{ route('sales-return-items.show', $item) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                No items found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Financial Summary --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Financial Summary</h5>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-3">
                    <label class="text-muted small">Returned Items Total</label>
                    <h5>{{ number_format($salesReturn->old_items_total, 2) }}</h5>
                </div>

                <div class="col-md-3">
                    <label class="text-muted small">Replacement Items Total</label>
                    <h5>{{ number_format($salesReturn->new_items_total, 2) }}</h5>
                </div>

                <div class="col-md-3">
                    <label class="text-muted small">Difference</label>
                    <h5>{{ number_format($salesReturn->difference, 2) }}</h5>

                    @if($salesReturn->difference > 0)
                        <small class="text-success">Amount due to customer before deductions</small>
                    @elseif($salesReturn->difference < 0)
                        <small class="text-danger">Amount due from customer</small>
                    @else
                        <small class="text-muted">No difference</small>
                    @endif
                </div>

                <div class="col-md-3">
                    <label class="text-muted small">Deducted from Sale Balance</label>
                    <h5>{{ number_format($salesReturn->deducted_amount, 2) }}</h5>
                </div>

                <div class="col-md-3">
                    <label class="text-muted small">Settlement Type</label>
                    <div class="fw-semibold">
                        {{ $salesReturn->settlement_type ? ucfirst($salesReturn->settlement_type) : '-' }}
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="text-muted small">Cash Settled</label>
                    <div class="fw-semibold">
                        {{ number_format($salesReturn->settled_amount, 2) }}
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="text-muted small">Deferred Amount</label>
                    <div class="fw-semibold">
                        {{ number_format($salesReturn->deferred_amount, 2) }}
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="text-muted small">Deferred Received</label>
                    <div class="fw-semibold">
                        {{ number_format($salesReturn->deferred_settled_amount, 2) }}
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="text-muted small">Cashbox</label>
                    <div class="fw-semibold">
                        {{ $salesReturn->cashbox->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="text-muted small">Settled At</label>
                    <div class="fw-semibold">
                        {{ $salesReturn->settled_at?->format('Y-m-d H:i') ?? '-' }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Initial Settlement --}}
    @if(
        $salesReturn->status === 'completed' &&
        $salesReturn->settled_at === null &&
        auth()->user()->hasPermission('sales_returns.settle')
    )
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Settle Return</h5>
            </div>

            <div class="card-body">
                <p class="text-muted">
                    Choose how to settle the difference. The system will calculate any amount deducted from the original sale balance.
                </p>

                <form action="{{ route('sales-returns.settle', $salesReturn) }}" method="POST">
                    @csrf

                    <div class="row g-3">

                        <div class="col-md-4">
                            <label class="form-label">Settlement Type</label>

                            <select name="settlement_type"
                                    id="settlement-type"
                                    class="form-select"
                                    required>
                                <option value="">Select Settlement Type</option>
                                <option value="cash">Cash</option>
                                <option value="deferred">Deferred</option>
                                <option value="none">None</option>
                            </select>
                        </div>

                        <div class="col-md-4 d-none" id="settlement-cashbox-wrapper">
                            <label class="form-label">Cashbox</label>

                            <select name="cashbox_id"
                                    id="settlement-cashbox"
                                    class="form-select">
                                <option value="">Select Cashbox</option>

                                @foreach($cashboxes as $cashbox)
                                    <option value="{{ $cashbox->id }}">
                                        {{ $cashbox->name }}
                                        - {{ $cashbox->branch->name ?? '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i> Settle Return
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Receive Deferred Amount --}}
    @if(
        $salesReturn->status === 'completed' &&
        $salesReturn->settlement_type === 'deferred' &&
        $salesReturn->settled_at !== null &&
        $salesReturn->deferred_settled_amount < $salesReturn->deferred_amount &&
        auth()->user()->hasPermission('sales_returns.settle')
    )
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Receive Deferred Amount</h5>
            </div>

            <div class="card-body">
                <p class="text-muted">
                    Remaining deferred amount:
                    <strong>
                        {{ number_format($salesReturn->deferred_amount - $salesReturn->deferred_settled_amount, 2) }}
                    </strong>
                </p>

                <form action="{{ route('sales-returns.receive-deferred', $salesReturn) }}"
                      method="POST">
                    @csrf

                    <div class="row g-3">

                        <div class="col-md-4">
                            <label class="form-label">Cashbox</label>

                            <select name="cashbox_id" class="form-select" required>
                                <option value="">Select Cashbox</option>

                                @foreach($cashboxes as $cashbox)
                                    <option value="{{ $cashbox->id }}">
                                        {{ $cashbox->name }}
                                        - {{ $cashbox->branch->name ?? '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Amount</label>

                            <input type="number"
                                   name="amount"
                                   class="form-control"
                                   min="0.01"
                                   max="{{ $salesReturn->deferred_amount - $salesReturn->deferred_settled_amount }}"
                                   step="0.01"
                                   required>
                        </div>

                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-cash me-1"></i> Receive Amount
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    @endif

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const settlementType = document.getElementById('settlement-type');
    const cashboxWrapper = document.getElementById('settlement-cashbox-wrapper');
    const cashboxSelect = document.getElementById('settlement-cashbox');

    if (!settlementType) {
        return;
    }

    function updateCashboxField() {
        const isCash = settlementType.value === 'cash';

        cashboxWrapper.classList.toggle('d-none', !isCash);
        cashboxSelect.required = isCash;

        if (!isCash) {
            cashboxSelect.value = '';
        }
    }

    settlementType.addEventListener('change', updateCashboxField);
    updateCashboxField();

});
</script>
@endpush
