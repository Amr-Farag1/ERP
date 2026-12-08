
@extends('dashboard.layouts.app')

@section('title', __('common.categories'))

@section('content')
<div class="container-fluid ">

    {{-- Page Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">

        <div>
            <h1 class="h3 mb-1">{{ __('common.categories') }}</h1>
            <p class="text-muted mb-0">{{ __('common.manage_product_categories') }}</p>
        </div>

        <a href="{{ route('categories.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>
            {{ __('common.add_category') }}
        </a>

    </div>

    {{-- Messages --}}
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

    {{-- Categories Card --}}
    <div class="card">

        <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">

            <div>
                <h2 class="h5 mb-1">{{ __('common.all_categories') }}</h2>
                <p class="text-muted small mb-0">
                    {{ __('common.organize_product_categories') }}
                </p>
            </div>

            <span class="badge bg-primary rounded-pill">
                {{ __('common.categories_count', ['count' => $categories->total()]) }}
            </span>

        </div>

        <div class="card-body">

            {{-- Search and Filters --}}
            <form action="{{ route('categories.index') }}" method="GET">

                <div class="row g-3 mb-4">

                    <div class="col-md-6">
                        <input
                            type="search"
                            name="search"
                            class="form-control"
                            placeholder="{{ __('common.search_categories') }}"
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <select name="is_active" class="form-select">

                            <option value="">{{ __('common.all_status') }}</option>

                            <option value="1"
                                {{ request('is_active') === '1' ? 'selected' : '' }}>
                                {{ __('common.active') }}
                            </option>

                            <option value="0"
                                {{ request('is_active') === '0' ? 'selected' : '' }}>
                                {{ __('common.inactive') }}
                            </option>

                        </select>
                    </div>

                    <div class="col-md-3">
                        <select name="sort" class="form-select">

                            <option value="">{{ __('common.newest_first') }}</option>

                            <option value="name_asc"
                                {{ request('sort') == 'name_asc' ? 'selected' : '' }}>
                                {{ __('common.name_asc') }}
                            </option>

                            <option value="name_desc"
                                {{ request('sort') == 'name_desc' ? 'selected' : '' }}>
                                {{ __('common.name_desc') }}
                            </option>

                            <option value="oldest"
                                {{ request('sort') == 'oldest' ? 'selected' : '' }}>
                                {{ __('common.oldest_first') }}
                            </option>

                        </select>
                    </div>

                    <div class="col-12 d-flex gap-2">

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i>
                            {{ __('common.search') }}
                        </button>

                        <a href="{{ route('categories.index') }}"
                           class="btn btn-secondary back-btn">
                            {{ __('common.reset') }}
                        </a>

                    </div>

                </div>

            </form>

            {{-- Categories Table --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>{{ __('common.category_name') }}</th>
                            <th>{{ __('common.description') }}</th>
                            <th>{{ __('common.products') }}</th>
                            <th>{{ __('common.status') }}</th>
                            <th class="text-nowrap">{{ __('common.created_at') }}</th>
                            <th class="text-end">{{ __('common.actions') }}</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($categories as $category)

                            <tr>

                                <td>
                                    {{ $categories->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <div class="d-flex align-items-center">

                                        <div class="stats-icon bg-primary bg-opacity-10 text-primary me-3">
                                            <i class="bi bi-grid"></i>
                                        </div>

                                        <span class="fw-semibold">
                                            {{ $category->name }}
                                        </span>

                                    </div>
                                </td>

                                <td class="text-muted">
                                    {{ $category->description ?: __('common.no_description') }}
                                </td>

                                <td>
                                    <span class="badge bg-primary">
                                        {{ $category->products_count }}
                                    </span>
                                </td>

                                <td>

                                    @if($category->is_active)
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
                                    {{ $category->created_at->format('d M Y') }}
                                </td>

                                <td class="text-end">

                                    <div class="dropdown">

                                        <button
                                            class="btn btn-secondary dropdown-toggle back-btn"
                                            type="button"
                                            data-bs-toggle="dropdown">

                                            <i class="bi bi-three-dots"></i>

                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end">

                                            <li>
                                                <a
                                                    class="dropdown-item"
                                                    href="{{ route('categories.show', $category) }}">

                                                    <i class="bi bi-eye me-2"></i>
                                                    {{ __('common.view') }}

                                                </a>
                                            </li>

                                            <li>
                                                <a
                                                    class="dropdown-item"
                                                    href="{{ route('categories.edit', $category) }}">

                                                    <i class="bi bi-pencil me-2"></i>
                                                    {{ __('common.edit') }}

                                                </a>
                                            </li>

                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>

                                            <li>

                                                <form
                                                    action="{{ route('categories.destroy', $category) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('{{ __('common.confirm_delete_category') }}')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="dropdown-item text-danger">

                                                        <i class="bi bi-trash me-2"></i>
                                                        {{ __('common.delete') }}

                                                    </button>

                                                </form>

                                            </li>

                                        </ul>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-5">

                                    <i class="bi bi-inbox fs-1 text-muted"></i>

                                    <h5 class="mt-3">{{ __('common.no_categories_found') }}</h5>

                                    <p class="text-muted mb-0">
                                        {{ __('common.add_first_category') }}
                                    </p>

                                    <a href="{{ route('categories.create') }}"
                                       class="btn btn-primary mt-3">

                                        <i class="bi bi-plus-lg me-2"></i>
                                        {{ __('common.add_category') }}

                                    </a>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mt-4">

                <p class="text-muted small mb-0">
                    {{ __('common.showing_categories', [
                        'first' => $categories->firstItem() ?? 0,
                        'last' => $categories->lastItem() ?? 0,
                        'total' => $categories->total()
                    ]) }}
                </p>

                {{ $categories->links() }}

            </div>

        </div>

    </div>

</div>
@endsection
