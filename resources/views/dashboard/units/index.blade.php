
@extends('dashboard.layouts.app')

@section('title', 'Units')

@section('content')
<div class="container-fluid p-4">

    {{-- Page Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Units</h1>
            <p class="text-muted mb-0">Manage product measurement units</p>
        </div>

        @if(auth()->user()->hasPermission('units.create'))
            <a href="{{ route('units.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-2"></i>
                Add Unit
            </a>
        @endif
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Units Table --}}
    <div class="card">

        <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div>
                <h2 class="h5 card-title mb-1">All Units</h2>
                <p class="text-muted small mb-0">
                    Manage and organize your measurement units
                </p>
            </div>

            <span class="badge bg-primary rounded-pill">
                {{ $units->total() }} Units
            </span>
        </div>

        <div class="card-body">

            {{-- Filters --}}
            <form action="{{ route('units.index') }}" method="GET">
                <div class="row g-3 mb-4">

                    <div class="col-md-6">
                        <input
                            type="search"
                            name="search"
                            class="form-control"
                            placeholder="Search by unit name or symbol..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i>
                            Search
                        </button>

                        <a href="{{ route('units.index') }}" class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>

            {{-- Table --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Unit Name</th>
                            <th>Symbol</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($units as $unit)
                            <tr>
                                <td>{{ $units->firstItem() + $loop->index }}</td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="stats-icon bg-primary bg-opacity-10 text-primary me-3">
                                            <i class="bi bi-rulers"></i>
                                        </div>
                                        <span class="fw-semibold">{{ $unit->name }}</span>
                                    </div>
                                </td>

                                <td>
                                    <span class="badge bg-light text-dark">
                                        {{ $unit->symbol }}
                                    </span>
                                </td>

                                <td>
                                    @if($unit->is_active)
                                        <span class="badge bg-success-subtle text-success">
                                            Active
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td>{{ $unit->created_at->format('d M Y') }}</td>

                                <td class="text-end">
                                    <div class="dropdown">
                                        <button
                                            class="btn btn-sm btn-outline-secondary"
                                            type="button"
                                            data-bs-toggle="dropdown">
                                            <i class="bi bi-three-dots"></i>
                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end">

                                            @if(auth()->user()->hasPermission('units.view'))
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('units.show', $unit) }}">
                                                        <i class="bi bi-eye me-2"></i>
                                                        View
                                                    </a>
                                                </li>
                                            @endif

                                            @if(auth()->user()->hasPermission('units.update'))
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('units.edit', $unit) }}">
                                                        <i class="bi bi-pencil me-2"></i>
                                                        Edit
                                                    </a>
                                                </li>
                                            @endif

                                            @if(auth()->user()->hasPermission('units.delete'))
                                                @if(auth()->user()->hasPermission('units.view') || auth()->user()->hasPermission('units.update'))
                                                    <li>
                                                        <hr class="dropdown-divider">
                                                    </li>
                                                @endif

                                                <li>
                                                    <form
                                                        action="{{ route('units.destroy', $unit) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Are you sure you want to delete this unit?')">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit" class="dropdown-item text-danger">
                                                            <i class="bi bi-trash me-2"></i>
                                                            Delete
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
                                <td colspan="6" class="text-center py-5">
                                    <i class="bi bi-rulers fs-1 text-muted"></i>
                                    <h5 class="mt-3 mb-1">No Units Found</h5>
                                    <p class="text-muted mb-0">
                                        No measurement units match your search.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mt-4">
                <p class="text-muted small mb-0">
                    Showing {{ $units->firstItem() ?? 0 }}
                    to {{ $units->lastItem() ?? 0 }}
                    of {{ $units->total() }} units
                </p>

                {{ $units->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
