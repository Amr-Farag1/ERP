
@extends('dashboard.layouts.app')

@section('title', 'Product Details')

@section('content')
<div class="container-fluid p-4">

    {{-- Page Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">

        <div>
            <h1 class="h3 mb-1">Product Details</h1>
            <p class="text-muted mb-0">View product information and units</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>
                Back to Products
            </a>

            <a href="{{ route('products.edit', $product) }}" class="btn btn-primary">
                <i class="bi bi-pencil me-2"></i>
                Edit Product
            </a>
        </div>

    </div>

    <div class="row g-4">

        {{-- Main Information --}}
        <div class="col-lg-8">

            {{-- Product Information --}}
            <div class="card mb-4">

                <div class="card-header">
                    <h2 class="h5 mb-0">
                        <i class="bi bi-box me-2 text-primary"></i>
                        Product Information
                    </h2>
                </div>

                <div class="card-body">

                    <div class="row g-4">

                        <div class="col-md-6">
                            <label class="form-label text-muted">Product Name</label>
                            <h5 class="mb-0">{{ $product->name }}</h5>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-muted">SKU</label>
                            <h5 class="mb-0">{{ $product->sku }}</h5>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-muted">Category</label>
                            <p class="mb-0">{{ $product->category?->name ?? '-' }}</p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-muted">Brand</label>
                            <p class="mb-0">{{ $product->brand?->name ?? '-' }}</p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-muted">Status</label>

                            @if ($product->is_active)
                                <span class="badge bg-success-subtle text-success">Active</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary">Inactive</span>
                            @endif
                        </div>

                        <div class="col-12">
                            <label class="form-label text-muted">Description</label>
                            <p class="mb-0">{{ $product->description ?? '-' }}</p>
                        </div>

                    </div>

                </div>
            </div>

            {{-- Pricing Information --}}
            <div class="card mb-4">

                <div class="card-header">
                    <h2 class="h5 mb-0">
                        <i class="bi bi-currency-dollar me-2 text-primary"></i>
                        Pricing Information
                    </h2>
                </div>

                <div class="card-body">

                    <div class="row g-4">

                        <div class="col-md-6">
                            <label class="form-label text-muted">Purchase Price</label>
                            <h4 class="mb-0">
                                {{ $product->purchase_price !== null ? number_format($product->purchase_price, 3) : '-' }}
                            </h4>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-muted">Selling Price</label>
                            <h4 class="mb-0 text-success">
                                {{ number_format($product->selling_price, 2) }}
                            </h4>
                        </div>

                    </div>

                </div>
            </div>

            {{-- Product Units --}}
            <div class="card">

                <div class="card-header">
                    <h2 class="h5 mb-0">
                        <i class="bi bi-rulers me-2 text-primary"></i>
                        Product Units
                    </h2>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">

                            <thead class="table-light">
                                <tr>
                                    <th>Unit</th>
                                    <th>Symbol</th>
                                    <th>Conversion Factor</th>
                                    <th>Selling Price</th>
                                    <th>Base Unit</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($product->productUnits as $productUnit)
                                    <tr>
                                        <td>{{ $productUnit->unit?->name ?? '-' }}</td>
                                        <td>{{ $productUnit->unit?->symbol ?? '-' }}</td>
                                        <td>{{ $productUnit->conversion_factor }}</td>
                                        <td>{{ number_format($productUnit->selling_price, 2) }}</td>

                                        <td>
                                            @if ($productUnit->is_base_unit)
                                                <span class="badge bg-primary">Base Unit</span>
                                            @else
                                                <span class="badge bg-light text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-3">
                                            No units found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                </div>
            </div>

        </div>

        {{-- Statistics --}}
        <div class="col-lg-4">

            <div class="card mb-4">
                <div class="card-body">
                    <p class="text-muted mb-1">Product ID</p>
                    <h3 class="mb-0">#{{ $product->id }}</h3>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <p class="text-muted mb-1">Available Units</p>
                    <h3 class="mb-0">{{ $product->productUnits->count() }}</h3>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <p class="text-muted mb-1">Created At</p>
                    <h5 class="mb-0">{{ $product->created_at->format('d F Y') }}</h5>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <p class="text-muted mb-1">Last Updated</p>
                    <h5 class="mb-0">{{ $product->updated_at->format('d F Y') }}</h5>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection
