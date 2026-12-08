
@extends('dashboard.layouts.app')

@section('title', 'Edit Sale')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Edit Sale</h1>
            <p class="text-muted mb-0">Edit invoice {{ $sale->invoice_number }}.</p>
        </div>

        <a href="{{ route('sales.show', $sale) }}" class="btn btn-light">
            <i class="bi bi-arrow-left me-2"></i> Back
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('sales.update', $sale) }}" method="POST" id="sale-form">
        @csrf
        @method('PUT')

        {{-- Invoice Information --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Invoice Information</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Customer</label>

                        <select name="customer_id"
                                class="form-select @error('customer_id') is-invalid @enderror">
                            <option value="">Walk-in Customer</option>

                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}"
                                    {{ old('customer_id', $sale->customer_id) == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('customer_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Warehouse <span class="text-danger">*</span>
                        </label>

                        <select name="warehouse_id"
                                class="form-select @error('warehouse_id') is-invalid @enderror"
                                required>
                            <option value="">Select Warehouse</option>

                            @foreach($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}"
                                    {{ old('warehouse_id', $sale->warehouse_id) == $warehouse->id ? 'selected' : '' }}>
                                    {{ $warehouse->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('warehouse_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Sale Date <span class="text-danger">*</span>
                        </label>

                        <input type="date"
                               name="sale_date"
                               class="form-control @error('sale_date') is-invalid @enderror"
                               value="{{ old('sale_date', $sale->sale_date instanceof \Carbon\Carbon ? $sale->sale_date->format('Y-m-d') : $sale->sale_date) }}"
                               required>

                        @error('sale_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- Sale Items --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Sale Items</h5>

                <button type="button" id="add-item" class="btn btn-sm btn-success">
                    <i class="bi bi-plus-lg"></i> Add Item
                </button>
            </div>

            <div class="card-body">

                @error('items')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="min-width: 220px;">Product</th>
                                <th style="min-width: 150px;">Unit</th>
                                <th style="min-width: 110px;">Quantity</th>
                                <th style="min-width: 130px;">Unit Price</th>
                                <th style="min-width: 120px;">Discount</th>
                                <th style="min-width: 130px;">Total</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody id="items-container"></tbody>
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
                        <label class="form-label">Subtotal</label>
                        <input type="text" id="subtotal" class="form-control" readonly>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Invoice Discount</label>
                        <input type="number"
                               name="discount"
                               id="invoice-discount"
                               class="form-control @error('discount') is-invalid @enderror"
                               min="0"
                               step="0.01"
                               value="{{ old('discount', $sale->discount) }}">

                        @error('discount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Additional Cost</label>
                        <input type="number"
                               name="additional_cost"
                               id="additional-cost"
                               class="form-control @error('additional_cost') is-invalid @enderror"
                               min="0"
                               step="0.01"
                               value="{{ old('additional_cost', $sale->additional_cost) }}">

                        @error('additional_cost')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Total</label>
                        <input type="text" id="grand-total" class="form-control" readonly>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Paid Amount</label>
                        <input type="number"
                               name="paid_amount"
                               id="paid-amount"
                               class="form-control @error('paid_amount') is-invalid @enderror"
                               min="0"
                               step="0.01"
                               value="{{ old('paid_amount', $sale->paid_amount) }}">

                        @error('paid_amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Remaining</label>
                        <input type="text" id="remaining" class="form-control" readonly>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Notes</label>
                        <textarea name="notes"
                                  class="form-control @error('notes') is-invalid @enderror"
                                  rows="3">{{ old('notes', $sale->notes) }}</textarea>

                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        <div class="d-flex gap-2 mb-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-2"></i> Update Sale
            </button>

            <a href="{{ route('sales.show', $sale) }}" class="btn btn-secondary">
                Cancel
            </a>
        </div>

    </form>
</div>
@endsection

@push('scripts')
<script>
    window.saleProducts = @json(
        $products->load('productUnits.unit')->values()
    );

    window.saleInitialItems = @json(old('items', $sale->saleItems->map(function ($item) {
        return [
            'product_id' => $item->product_id,
            'product_unit_id' => $item->product_unit_id,
            'quantity' => $item->quantity,
            'unit_price' => $item->unit_price,
            'discount' => $item->discount,
        ];
    })->values()));
</script>

<script src="{{ asset('admin/assets/sales.js') }}"></script>
@endpush
