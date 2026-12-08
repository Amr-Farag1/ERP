
@extends('dashboard.layouts.app')

@section('title', 'Product Units')

@section('content')
<div class="container-fluid p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Product Units</h1>
            <p class="text-muted mb-0">Manage product units and conversion factors</p>
        </div>

        @if(auth()->user()->hasPermission('product_units.create'))
            <a href="{{ route('product-units.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-2"></i> Add Product Unit
            </a>
        @endif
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

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h2 class="h5 mb-1">All Product Units</h2>
                <p class="text-muted small mb-0">Products with their available measurement units</p>
            </div>

            <span class="badge bg-primary rounded-pill">
                {{ $productUnits->total() }} Records
            </span>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th>Unit</th>
                            <th>Conversion Factor</th>
                            <th>Selling Price</th>
                            <th>Base Unit</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($productUnits as $productUnit)
                            <tr>
                                <td>{{ $productUnits->firstItem() + $loop->index }}</td>

                                <td class="fw-semibold">
                                    {{ $productUnit->product?->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $productUnit->unit?->name ?? '-' }}
                                    @if($productUnit->unit?->symbol)
                                        <span class="text-muted">
                                            ({{ $productUnit->unit->symbol }})
                                        </span>
                                    @endif
                                </td>

                                <td>{{ $productUnit->conversion_factor }}</td>

                                <td>{{ number_format($productUnit->selling_price, 2) }}</td>

                                <td>
                                    @if($productUnit->is_base_unit)
                                        <span class="badge bg-success">Base Unit</span>
                                    @else
                                        <span class="badge bg-secondary">Additional Unit</span>
                                    @endif
                                </td>

                                <td class="text-end">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary"
                                                type="button"
                                                data-bs-toggle="dropdown">
                                            <i class="bi bi-three-dots"></i>
                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end">
                                            @if(auth()->user()->hasPermission('product_units.view'))
                                                <li>
                                                    <a class="dropdown-item"
                                                       href="{{ route('product-units.show', $productUnit) }}">
                                                        <i class="bi bi-eye me-2"></i> View
                                                    </a>
                                                </li>
                                            @endif

                                            @if(auth()->user()->hasPermission('product_units.update'))
                                                <li>
                                                    <a class="dropdown-item"
                                                       href="{{ route('product-units.edit', $productUnit) }}">
                                                        <i class="bi bi-pencil me-2"></i> Edit
                                                    </a>
                                                </li>
                                            @endif

                                            @if(auth()->user()->hasPermission('product_units.delete'))
                                                @if(auth()->user()->hasPermission('product_units.view') || auth()->user()->hasPermission('product_units.update'))
                                                    <li><hr class="dropdown-divider"></li>
                                                @endif

                                                <li>
                                                    <form action="{{ route('product-units.destroy', $productUnit) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Are you sure you want to delete this product unit?')">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit" class="dropdown-item text-danger">
                                                            <i class="bi bi-trash me-2"></i> Delete
                                                        </button>
                                                    </form>
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-rulers fs-1 text-muted"></i>
                                    <h5 class="mt-3">No Product Units Found</h5>
                                    <p class="text-muted mb-0">There are no product units to display yet.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-3">
                <small class="text-muted">
                    Showing {{ $productUnits->firstItem() ?? 0 }}
                    to {{ $productUnits->lastItem() ?? 0 }}
                    of {{ $productUnits->total() }} records
                </small>

                {{ $productUnits->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
