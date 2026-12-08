
@extends('dashboard.layouts.app')

@section('title', 'Create Purchase')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Create Purchase</h1>
            <p class="text-muted mb-0">Create a new purchase invoice.</p>
        </div>

        <a href="{{ route('purchases.index') }}" class="btn btn-light">
            <i class="bi bi-arrow-left me-2"></i> Back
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

    <form action="{{ route('purchases.store') }}" method="POST" id="purchase-form">
        @csrf

        {{-- Invoice Information --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Invoice Information</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Supplier <span class="text-danger">*</span></label>

                        <select name="supplier_id"
                                class="form-select @error('supplier_id') is-invalid @enderror"
                                required>
                            <option value="">Select Supplier</option>

                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}"
                                    {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('supplier_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Warehouse <span class="text-danger">*</span></label>

                        <select name="warehouse_id"
                                class="form-select @error('warehouse_id') is-invalid @enderror"
                                required>
                            <option value="">Select Warehouse</option>

                            @foreach($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}"
                                    {{ old('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                    {{ $warehouse->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('warehouse_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Invoice Number</label>
                        <input type="text" class="form-control" value="{{ $invoiceNumber }}" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Purchase Date <span class="text-danger">*</span></label>

                        <input type="date"
                               name="purchase_date"
                               class="form-control @error('purchase_date') is-invalid @enderror"
                               value="{{ old('purchase_date', now()->toDateString()) }}"
                               required>

                        @error('purchase_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- Purchase Items --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Purchase Items</h5>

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
                                <th>Product</th>
                                <th>Unit</th>
                                <th>Quantity</th>
                                <th>Unit Price</th>
                                <th>Discount</th>
                                <th>Total</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody id="items-container">
                            @foreach(old('items', [[
                                'product_id' => '',
                                'product_unit_id' => '',
                                'quantity' => 1,
                                'unit_price' => 0,
                                'discount' => 0,
                            ]]) as $index => $item)

                                <tr class="purchase-item">
                                    <td>
                                        <div class="position-relative">
                                            <input type="text"
                                                   class="form-control product-search"
                                                   placeholder="Search product..."
                                                   autocomplete="off"
                                                   value="{{ $products->firstWhere('id', $item['product_id'] ?? null)?->name ?? '' }}">

                                            <div class="product-results list-group position-absolute w-100 shadow-sm"
                                                 style="display:none; max-height:220px; overflow-y:auto; z-index:1050;">
                                            </div>

                                            <input type="hidden"
                                                   name="items[{{ $index }}][product_id]"
                                                   class="product-select"
                                                   value="{{ $item['product_id'] ?? '' }}">
                                        </div>
                                    </td>

                                    <td>
                                        <select name="items[{{ $index }}][product_unit_id]"
                                                class="form-select unit-select"
                                                data-selected="{{ $item['product_unit_id'] ?? '' }}"
                                                required>
                                            <option value="">Select Unit</option>
                                        </select>

                                        @error("items.$index.product_unit_id")
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </td>

                                    <td>
                                        <input type="number"
                                               name="items[{{ $index }}][quantity]"
                                               class="form-control quantity"
                                               min="0.001"
                                               step="0.001"
                                               value="{{ $item['quantity'] ?? 1 }}"
                                               required>

                                        @error("items.$index.quantity")
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </td>

                                    <td>
                                        <input type="number"
                                               name="items[{{ $index }}][unit_price]"
                                               class="form-control unit-price"
                                               min="0"
                                               step="0.01"
                                               value="{{ $item['unit_price'] ?? 0 }}"
                                               required>

                                        @error("items.$index.unit_price")
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </td>

                                    <td>
                                        <input type="number"
                                               name="items[{{ $index }}][discount]"
                                               class="form-control item-discount"
                                               min="0"
                                               step="0.01"
                                               value="{{ $item['discount'] ?? 0 }}">
                                    </td>

                                    <td>
                                        <input type="text" class="form-control item-total" readonly>
                                    </td>

                                    <td>
                                        <button type="button" class="btn btn-sm btn-danger remove-item">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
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
                               value="{{ old('discount', 0) }}">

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
                               value="{{ old('additional_cost', 0) }}">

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
                        <input type="number" id="paid-amount" class="form-control" value="0" readonly>
                        <small class="text-muted">Payments are recorded separately.</small>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Remaining</label>
                        <input type="text" id="remaining" class="form-control" readonly>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Notes</label>
                        <textarea name="notes"
                                  class="form-control @error('notes') is-invalid @enderror"
                                  rows="3">{{ old('notes') }}</textarea>

                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        <div class="d-flex gap-2 mb-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-2"></i>
                Save Purchase
            </button>

            <a href="{{ route('purchases.index') }}" class="btn btn-secondary">
                Cancel
            </a>
        </div>

    </form>
</div>
@endsection

@push('scripts')
<script>
    window.purchaseProducts = @json($products->values());
</script>

<script src="{{ asset('admin/assets/purchases.js') }}"></script>
@endpush
