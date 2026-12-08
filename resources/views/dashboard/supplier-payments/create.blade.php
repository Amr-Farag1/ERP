
@extends('dashboard.layouts.app')

@section('title', 'Register Supplier Payment')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Register Supplier Payment</h4>
            <p class="text-muted mb-0">Record a payment against a purchase invoice.</p>
        </div>

        <a href="{{ route('supplier-payments.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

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

    <form action="{{ route('supplier-payments.store') }}" method="POST">
        @csrf

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Payment Information</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">
                            Purchase Invoice <span class="text-danger">*</span>
                        </label>

                        <select name="purchase_id"
                                id="purchase-id"
                                class="form-select @error('purchase_id') is-invalid @enderror"
                                required>
                            <option value="">Select Purchase Invoice</option>

                            @foreach($purchases as $purchase)
                                <option value="{{ $purchase->id }}"
                                        data-supplier="{{ $purchase->supplier->name ?? '-' }}"
                                        data-total="{{ $purchase->total }}"
                                        data-paid="{{ $purchase->paid_amount }}"
                                        data-remaining="{{ $purchase->remaining_amount }}"
                                        @if($purchase->remaining_amount <= 0) disabled @endif
                                        {{ old('purchase_id') == $purchase->id ? 'selected' : '' }}>

                                    {{ $purchase->invoice_number }}
                                    - {{ $purchase->supplier->name ?? '-' }}

                                    @if($purchase->remaining_amount <= 0)
                                        (Fully Paid)
                                    @endif
                                </option>
                            @endforeach
                        </select>

                        @error('purchase_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Supplier</label>

                        <input type="text"
                               id="supplier-name"
                               class="form-control"
                               readonly>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Purchase Total</label>

                        <input type="text"
                               id="purchase-total"
                               class="form-control"
                               readonly>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Previously Paid</label>

                        <input type="text"
                               id="paid-amount"
                               class="form-control"
                               readonly>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Remaining Balance</label>

                        <input type="text"
                               id="remaining-amount"
                               class="form-control text-danger fw-semibold"
                               readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Payment Amount <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="amount"
                               id="payment-amount"
                               class="form-control @error('amount') is-invalid @enderror"
                               value="{{ old('amount') }}"
                               min="0.01"
                               step="0.01"
                               required>

                        @error('amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted" id="amount-hint">
                            Select an invoice to see its remaining balance.
                        </small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Cashbox <span class="text-danger">*</span>
                        </label>

                        <select name="cashbox_id"
                                class="form-select @error('cashbox_id') is-invalid @enderror"
                                required>
                            <option value="">Select Cashbox</option>

                            @foreach($cashboxes as $cashbox)
                                <option value="{{ $cashbox->id }}"
                                        {{ old('cashbox_id') == $cashbox->id ? 'selected' : '' }}>
                                    {{ $cashbox->name }}
                                    - {{ $cashbox->branch->name ?? '' }}
                                </option>
                            @endforeach
                        </select>

                        @error('cashbox_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Payment Method</label>

                        <select name="payment_method"
                                class="form-select @error('payment_method') is-invalid @enderror">

                            <option value="cash" {{ old('payment_method', 'cash') === 'cash' ? 'selected' : '' }}>
                                Cash
                            </option>

                            <option value="bank_transfer" {{ old('payment_method') === 'bank_transfer' ? 'selected' : '' }}>
                                Bank Transfer
                            </option>

                            <option value="card" {{ old('payment_method') === 'card' ? 'selected' : '' }}>
                                Card
                            </option>

                            <option value="other" {{ old('payment_method') === 'other' ? 'selected' : '' }}>
                                Other
                            </option>
                        </select>

                        @error('payment_method')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Reference Number</label>

                        <input type="text"
                               name="reference_number"
                               class="form-control @error('reference_number') is-invalid @enderror"
                               value="{{ old('reference_number') }}"
                               maxlength="255">

                        @error('reference_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Notes</label>

                        <textarea name="notes"
                                  rows="3"
                                  class="form-control @error('notes') is-invalid @enderror"
                                  placeholder="Optional notes...">{{ old('notes') }}</textarea>

                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        <div class="d-flex gap-2 mb-4">
            <button type="submit" class="btn btn-primary" id="submit-payment">
                <i class="bi bi-check-lg me-1"></i> Register Payment
            </button>

            <a href="{{ route('supplier-payments.index') }}" class="btn btn-secondary">
                Cancel
            </a>
        </div>

    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const purchaseSelect = document.getElementById('purchase-id');
    const supplierName = document.getElementById('supplier-name');
    const purchaseTotal = document.getElementById('purchase-total');
    const paidAmount = document.getElementById('paid-amount');
    const remainingAmount = document.getElementById('remaining-amount');
    const paymentAmount = document.getElementById('payment-amount');
    const amountHint = document.getElementById('amount-hint');
    const submitButton = document.getElementById('submit-payment');

    function updatePurchaseInformation() {

        const option = purchaseSelect.options[purchaseSelect.selectedIndex];

        if (!purchaseSelect.value) {
            supplierName.value = '';
            purchaseTotal.value = '';
            paidAmount.value = '';
            remainingAmount.value = '';
            paymentAmount.removeAttribute('max');

            amountHint.textContent = 'Select an invoice first.';
            submitButton.disabled = true;

            return;
        }

        const total = Number(option.dataset.total || 0);
        const paid = Number(option.dataset.paid || 0);
        const remaining = Number(option.dataset.remaining || 0);

        supplierName.value = option.dataset.supplier || '';
        purchaseTotal.value = total.toFixed(2);
        paidAmount.value = paid.toFixed(2);
        remainingAmount.value = remaining.toFixed(2);

        paymentAmount.max = remaining.toFixed(2);

        amountHint.textContent =
            'Maximum payment: ' + remaining.toFixed(2);

        submitButton.disabled = remaining <= 0;
    }

    paymentAmount.addEventListener('input', function () {

        const max = Number(this.max || 0);
        const amount = Number(this.value || 0);

        if (max > 0 && amount > max) {
            amountHint.textContent =
                'Payment cannot exceed ' + max.toFixed(2);
        } else {
            const option = purchaseSelect.options[purchaseSelect.selectedIndex];

            amountHint.textContent = option.value
                ? 'Maximum payment: ' + Number(option.dataset.remaining).toFixed(2)
                : 'Select an invoice first.';
        }
    });

    purchaseSelect.addEventListener('change', updatePurchaseInformation);

    updatePurchaseInformation();

});
</script>
@endpush
