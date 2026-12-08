
@extends('dashboard.layouts.app')

@section('title', 'Product Unit Details')

@section('content')
<div class="container-fluid p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Product Unit Details</h1>
            <p class="text-muted mb-0">View product measurement unit information</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('product-units.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>

            @if(auth()->user()->hasPermission('product_units.update'))
                <a href="{{ route('product-units.edit', $productUnit) }}" class="btn btn-primary">
                    <i class="bi bi-pencil me-1"></i> Edit
                </a>
            @endif
        </div>
    </div>

    <div class="row g-4">

        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h2 class="h5 mb-0">Unit Information</h2>
                </div>

                <div class="card-body">

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Product</div>
                        <div class="col-md-8 fw-semibold">
                            {{ $productUnit->product?->name ?? '-' }}
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Unit</div>
                        <div class="col-md-8">
                            {{ $productUnit->unit?->name ?? '-' }}
                            @if($productUnit->unit?->symbol)
                                ({{ $productUnit->unit->symbol }})
                            @endif
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Conversion Factor</div>
                        <div class="col-md-8">{{ $productUnit->conversion_factor }}</div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Selling Price</div>
                        <div class="col-md-8">
                            {{ number_format($productUnit->selling_price, 2) }}
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Unit Type</div>
                        <div class="col-md-8">
                            @if($productUnit->is_base_unit)
                                <span class="badge bg-success">Base Unit</span>
                            @else
                                <span class="badge bg-secondary">Additional Unit</span>
                            @endif
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Created At</div>
                        <div class="col-md-8">
                            {{ $productUnit->created_at?->format('d F Y H:i') ?? '-' }}
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 text-muted">Last Updated</div>
                        <div class="col-md-8">
                            {{ $productUnit->updated_at?->format('d F Y H:i') ?? '-' }}
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h2 class="h5 mb-0">Transaction Usage</h2>
                </div>

                <div class="card-body">

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Purchase Items</span>
                        <strong>{{ $productUnit->purchaseItems()->count() }}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Sale Items</span>
                        <strong>{{ $productUnit->saleItems()->count() }}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Purchase Returns</span>
                        <strong>{{ $productUnit->purchaseReturnItems()->count() }}</strong>
                    </div>

                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Sales Returns</span>
                        <strong>{{ $productUnit->salesReturnItems()->count() }}</strong>
                    </div>

                </div>
            </div>
        </div>

    </div>

</div>
@endsection
