
@extends('dashboard.layouts.app')

@section('title', __('common.brands'))

@section('content')
<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h4 class="mb-1">{{ __('common.brands') }}</h4>
            <p class="text-muted mb-0">{{ __('common.manage_product_brands') }}</p>
        </div>

        @if(auth()->user()->hasPermission('brands.create'))
            <a href="{{ route('brands.create') }}" class="btn btn-primary px-4 py-2">
                <i class="fas fa-plus me-2"></i>
                {{ __('common.add_brand') }}
            </a>
        @endif
    </div>

    {{-- Alerts --}}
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

    {{-- Brands Card --}}
    <div class="card">

        <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div>
                <h5 class="mb-1">{{ __('common.all_brands') }}</h5>
                <p class="text-muted small mb-0">
                    {{ __('common.organize_product_brands') }}
                </p>
            </div>

            <span class="badge bg-primary rounded-pill px-3 py-2">
                {{ $brands->total() }} {{ __('common.brands') }}
            </span>
        </div>

        <div class="card-body">

            {{-- Filters --}}
            <form action="{{ route('brands.index') }}" method="GET">

                <div class="row g-3 mb-4">

                    <div class="col-md-6">
                        <input
                            type="search"
                            name="search"
                            class="form-control"
                            placeholder="{{ __('common.search_brands') }}"
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <select name="status" class="form-select">

                            <option value="">{{ __('common.all_status') }}</option>

                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>
                                {{ __('common.active') }}
                            </option>

                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>
                                {{ __('common.inactive') }}
                            </option>

                        </select>
                    </div>

                    <div class="col-md-3">
                        <select name="sort" class="form-select">

                            <option value="newest" {{ request('sort', 'newest') == 'newest' ? 'selected' : '' }}>
                                {{ __('common.newest_first') }}
                            </option>

                            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>
                                {{ __('common.oldest_first') }}
                            </option>

                            <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>
                                {{ __('common.name_a_z') }}
                            </option>

                            <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>
                                {{ __('common.name_z_a') }}
                            </option>

                        </select>
                    </div>

                    <div class="col-12 d-flex gap-2">

                        <button type="submit" class="btn btn-primary px-3">
                            <i class="fas fa-search me-1"></i>
                            {{ __('common.search') }}
                        </button>

                        <a href="{{ route('brands.index') }}"
                           class="btn btn-secondary back-btn px-3">
                            {{ __('common.reset') }}
                        </a>

                    </div>

                </div>

            </form>

            {{-- Brands Table --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>{{ __('common.brand_name') }}</th>
                            <th>{{ __('common.description') }}</th>
                            <th>{{ __('common.products') }}</th>
                            <th>{{ __('common.status') }}</th>
                            <th class="text-nowrap">{{ __('common.created_at') }}</th>
                            <th class="text-end">{{ __('common.actions') }}</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($brands as $brand)

                            <tr>

                                <td>
                                    {{ $brands->firstItem() + $loop->index }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $brand->name }}
                                </td>

                                <td class="text-muted">
                                    {{ $brand->description ?: '-' }}
                                </td>

                                <td>
                                    <span class="badge bg-primary">
                                        {{ $brand->products_count }}
                                    </span>
                                </td>

                                <td>
                                    @if($brand->is_active)
                                        <span class="badge bg-success-subtle text-success">
                                            {{ __('common.active') }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">
                                            {{ __('common.inactive') }}
                                        </span>
                                    @endif
                                </td>

                                <td class="text-nowrap">
                                    {{ $brand->created_at->format('Y-m-d') }}
                                </td>

                                <td class="text-end">

                                    <div class="dropdown">

    <button
        class="btn btn-sm btn-secondary back-btn"
        type="button"
        data-bs-toggle="dropdown">

        <i class="bi bi-three-dots"></i>

    </button>

    <ul class="dropdown-menu dropdown-menu-end">

        @if(auth()->user()->hasPermission('brands.view'))
            <li>
                <a class="dropdown-item"
                   href="{{ route('brands.show', $brand) }}">

                    <i class="bi bi-eye me-2"></i>
                    {{ __('common.view') }}

                </a>
            </li>
        @endif

        @if(auth()->user()->hasPermission('brands.update'))
            <li>
                <a class="dropdown-item"
                   href="{{ route('brands.edit', $brand) }}">

                    <i class="bi bi-pencil me-2"></i>
                    {{ __('common.edit') }}

                </a>
            </li>
        @endif

        @if(auth()->user()->hasPermission('brands.delete'))

            @if(auth()->user()->hasPermission('brands.view') || auth()->user()->hasPermission('brands.update'))
                <li>
                    <hr class="dropdown-divider">
                </li>
            @endif

            <li>
                <form action="{{ route('brands.destroy', $brand) }}"
                      method="POST"
                      onsubmit="return confirm('{{ __('common.confirm_delete_brand') }}')">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="dropdown-item text-danger">
                        <i class="bi bi-trash me-2"></i>
                        {{ __('common.delete') }}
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

                                    <i class="bi bi-inbox fs-1 text-muted"></i>

                                    <h5 class="mt-3">{{ __('common.no_brands_found') }}</h5>

                                    <p class="text-muted mb-0">
                                        {{ __('common.add_first_brand') }}
                                    </p>

                                    @if(auth()->user()->hasPermission('brands.create'))
                                        <a href="{{ route('brands.create') }}"
                                           class="btn btn-primary mt-3">

                                            <i class="fas fa-plus me-2"></i>
                                            {{ __('common.add_brand') }}

                                        </a>
                                    @endif

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mt-4">

                <p class="text-muted small mb-0">

                    {{ __('common.showing') }}
                    {{ $brands->firstItem() ?? 0 }}
                    {{ __('common.to') }}
                    {{ $brands->lastItem() ?? 0 }}
                    {{ __('common.of') }}
                    {{ $brands->total() }}
                    {{ __('common.brands') }}

                </p>

                {{ $brands->links() }}

            </div>

        </div>
    </div>

</div>
@endsection
