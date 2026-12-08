
@extends('dashboard.layouts.app')

@section('title', 'Purchase Return Details')

@section('content')
<div class="container-fluid p-4">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 mb-1">Purchase Return Details</h1>
            <p class="text-muted mb-0">
                Invoice: {{ $purchaseReturn->invoice_number }}
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('purchase-returns.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>

            @if($purchaseReturn->status === 'completed'
                && !$purchaseReturn->settled_at
                && auth()->user()->hasPermission('purchase_returns.cancel'))

                <form action="{{ route('purchase-returns.destroy', $purchaseReturn) }}"
                      method="POST"
                      onsubmit="return confirm('Are you sure you want to cancel this return? Stock will be restored.')">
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

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please check the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Return Information --}}
    <div class="card mb-4">
        <div class="card-header">
            <h2 class="h5 mb-0">Return Information</h2>
        </div>

        <div class="card-body">
            <div class="row g-4">

                <div class="col-md-3">
                    <small class="text-muted d-block">Return Invoice</small>
                    <strong>{{ $purchaseReturn->invoice_number }}</strong>
                </div>

                <div class="col-md-3">
                    <small class="text-muted d-block">Original Purchase</small>
                    <strong>{{ $purchaseReturn->purchase?->invoice_number ?? '-' }}</strong>
                </div>

                <div class="col-md-3">
                    <small class="text-muted d-block">Supplier</small>
                    <strong>{{ $purchaseReturn->supplier?->name ?? '-' }}</strong>
                </div>

                <div class="col-md-3">
                    <small class="text-muted d-block">Created By</small>
                    <strong>{{ $purchaseReturn->user?->name ?? '-' }}</strong>
                </div>

                <div class="col-md-3">
                    <small class="text-muted d-block">Return Date</small>
                    <strong>{{ $purchaseReturn->return_date?->format('Y-m-d') ?? '-' }}</strong>
                </div>

                <div class="col-md-3">
                    <small class="text-muted d-block">Status</small>

                    @if($purchaseReturn->status === 'completed')
                        <span class="badge bg-success">Completed</span>
                    @elseif($purchaseReturn->status === 'cancelled')
                        <span class="badge bg-danger">Cancelled</span>
                    @else
                        <span class="badge bg-secondary">{{ ucfirst($purchaseReturn->status) }}</span>
                    @endif
                </div>

                <div class="col-md-3">
                    <small class="text-muted d-block">Created At</small>
                    <strong>{{ $purchaseReturn->created_at?->format('Y-m-d H:i') ?? '-' }}</strong>
                </div>

                <div class="col-md-3">
                    <small class="text-muted d-block">Notes</small>
                    <strong>{{ $purchaseReturn->notes ?: '-' }}</strong>
                </div>

            </div>
        </div>
    </div>

    {{-- Returned Items --}}
    <div class="card mb-4">
        <div class="card-header">
            <h2 class="h5 mb-0">Returned Items</h2>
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
                        <th>Total</th>
                        <th>Notes</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($purchaseReturn->items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->product?->name ?? '-' }}</td>
                            <td>{{ $item->productUnit?->unit?->name ?? '-' }}</td>
                            <td>{{ number_format($item->quantity, 3) }}</td>
                            <td>{{ number_format($item->unit_price, 2) }}</td>
                            <td>{{ number_format($item->total, 2) }}</td>
                            <td>{{ $item->notes ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                No return items found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="5" class="text-end">Return Total</th>
                        <th colspan="2">{{ number_format($purchaseReturn->total, 2) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- Settlement Information --}}
    <div class="card mb-4">
        <div class="card-header">
            <h2 class="h5 mb-0">Settlement Information</h2>
        </div>

        <div class="card-body">

            @if(!$purchaseReturn->settled_at)
                <div class="alert alert-warning">
                    This return has not been settled yet.
                </div>
            @else
                <div class="row g-3 mb-4">

                    <div class="col-md-3">
                        <small class="text-muted d-block">Settlement Type</small>
                        <strong>{{ ucfirst($purchaseReturn->settlement_type ?? '-') }}</strong>
                    </div>

                    <div class="col-md-3">
                        <small class="text-muted d-block">Deducted Amount</small>
                        <strong>{{ number_format($purchaseReturn->deducted_amount, 2) }}</strong>
                    </div>

                    <div class="col-md-3">
                        <small class="text-muted d-block">Cash Refund</small>
                        <strong>{{ number_format($purchaseReturn->cash_refund_amount, 2) }}</strong>
                    </div>

                    <div class="col-md-3">
                        <small class="text-muted d-block">Deferred Refund</small>
                        <strong>{{ number_format($purchaseReturn->deferred_amount, 2) }}</strong>
                    </div>

                    <div class="col-md-3">
                        <small class="text-muted d-block">Deferred Received</small>
                        <strong>{{ number_format($purchaseReturn->deferred_received_amount, 2) }}</strong>
                    </div>

                    <div class="col-md-3">
                        <small class="text-muted d-block">Deferred Remaining</small>
                        <strong>
                            {{ number_format($purchaseReturn->deferred_amount - $purchaseReturn->deferred_received_amount, 2) }}
                        </strong>
                    </div>

                    <div class="col-md-3">
                        <small class="text-muted d-block">Settlement Cashbox</small>
                        <strong>{{ $purchaseReturn->settlementCashbox?->name ?? '-' }}</strong>
                    </div>

                    <div class="col-md-3">
                        <small class="text-muted d-block">Settled At</small>
                        <strong>{{ $purchaseReturn->settled_at?->format('Y-m-d H:i') ?? '-' }}</strong>
                    </div>

                </div>
            @endif

            @if($purchaseReturn->status === 'completed'
                && !$purchaseReturn->settled_at
                && auth()->user()->hasPermission('purchase_returns.settle'))

                <hr>

                <h3 class="h6 mb-3">Settle This Return</h3>

                <form action="{{ route('purchase-returns.settle-refund', $purchaseReturn) }}"
                      method="POST">
                    @csrf

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="settlement_type" class="form-label">
                                Settlement Type <span class="text-danger">*</span>
                            </label>

                            <select name="settlement_type" id="settlement_type"
                                    class="form-select" required>
                                <option value="">Select Settlement Type</option>
                                <option value="deduct">Deduct from Supplier Balance</option>
                                <option value="cash">Cash Refund</option>
                                <option value="deferred">Deferred Refund</option>
                            </select>
                        </div>

                        <div class="col-md-6" id="settlement-cashbox-field">
                            <label for="cashbox_id" class="form-label">Cashbox ID</label>
                            <input type="number" name="cashbox_id" id="cashbox_id"
                                   class="form-control" min="1"
                                   value="{{ old('cashbox_id') }}">
                            <small class="text-muted">
                                Required only for cash refund.
                            </small>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-primary"
                                    onclick="return confirm('Confirm settlement for this purchase return?')">
                                <i class="bi bi-check-circle me-1"></i> Settle Return
                            </button>
                        </div>

                    </div>
                </form>
            @endif

            @if($purchaseReturn->status === 'completed'
                && $purchaseReturn->settlement_type === 'deferred'
                && $purchaseReturn->settled_at
                && ($purchaseReturn->deferred_amount - $purchaseReturn->deferred_received_amount) > 0
                && auth()->user()->hasPermission('purchase_returns.settle'))

                <hr>

                <h3 class="h6 mb-3">Receive Deferred Refund</h3>

                <form action="{{ route('purchase-returns.receive-deferred-refund', $purchaseReturn) }}"
                      method="POST">
                    @csrf

                    <div class="row g-3">

                        <div class="col-md-4">
                            <label for="refund_cashbox_id" class="form-label">
                                Cashbox ID <span class="text-danger">*</span>
                            </label>

                            <input type="number" name="cashbox_id" id="refund_cashbox_id"
                                   class="form-control" min="1"
                                   value="{{ old('cashbox_id') }}" required>
                        </div>

                        <div class="col-md-4">
                            <label for="amount" class="form-label">
                                Received Amount <span class="text-danger">*</span>
                            </label>

                            <input type="number" name="amount" id="amount"
                                   class="form-control" min="0.01" step="0.01"
                                   max="{{ $purchaseReturn->deferred_amount - $purchaseReturn->deferred_received_amount }}"
                                   required>
                            <small class="text-muted">
                                Remaining:
                                {{ number_format($purchaseReturn->deferred_amount - $purchaseReturn->deferred_received_amount, 2) }}
                            </small>
                        </div>

                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-cash-coin me-1"></i> Receive Refund
                            </button>
                        </div>

                    </div>
                </form>
            @endif

        </div>
    </div>

    {{-- Cash Transactions --}}
    <div class="card">
        <div class="card-header">
            <h2 class="h5 mb-0">Cash Transactions</h2>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Cashbox</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Description</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($purchaseReturn->cashTransactions as $transaction)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $transaction->cashbox?->name ?? '-' }}</td>
                            <td>{{ ucfirst($transaction->type) }}</td>
                            <td>{{ number_format($transaction->amount, 2) }}</td>
                            <td>{{ $transaction->transaction_date }}</td>
                            <td>{{ $transaction->description ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                No cash transactions recorded for this return.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    const settlementType = document.getElementById('settlement_type');
    const cashboxField = document.getElementById('settlement-cashbox-field');
    const cashboxInput = document.getElementById('cashbox_id');

    function updateCashboxField() {
        if (!settlementType) {
            return;
        }

        const isCash = settlementType.value === 'cash';

        cashboxField.style.display = isCash ? '' : 'none';
        cashboxInput.required = isCash;
    }

    if (settlementType) {
        settlementType.addEventListener('change', updateCashboxField);
        updateCashboxField();
    }
</script>
@endpush
