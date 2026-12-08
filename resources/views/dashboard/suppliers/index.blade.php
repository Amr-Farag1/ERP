
@extends('dashboard.layouts.app')

@section('title', 'Suppliers')

@section('content')
<div class="container-fluid p-4">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Suppliers</h1>
            <p class="text-muted mb-0">Manage your suppliers and their information</p>
        </div>

        @if(auth()->user()->hasPermission('suppliers.create'))
            <a href="{{ route('suppliers.create') }}" class="btn btn-primary px-3 py-2">
                <i class="bi bi-plus-lg me-2"></i>
                Add Supplier
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">

        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="h5 mb-1">All Suppliers</h2>
                    <p class="text-muted small mb-0">Supplier records</p>
                </div>

                <span class="badge bg-primary rounded-pill">
                    {{ $suppliers->total() }} Suppliers
                </span>
            </div>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>SUPPLIER NAME</th>
                            <th>COMPANY</th>
                            <th>PHONE</th>
                            <th>EMAIL</th>
                            <th>STATUS</th>
                            <th class="text-end">ACTIONS</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($suppliers as $supplier)
                            <tr>
                                <td>{{ $suppliers->firstItem() + $loop->index }}</td>

                                <td class="fw-semibold">
                                    {{ $supplier->name }}
                                </td>

                                <td>
                                    {{ $supplier->company_name ?? '—' }}
                                </td>

                                <td>
                                    {{ $supplier->phone ?? '—' }}
                                </td>

                                <td>
                                    {{ $supplier->email ?? '—' }}
                                </td>

                                <td>
                                    @if($supplier->is_active)
                                        <span class="badge bg-success bg-opacity-10 text-success">
                                            Active
                                        </span>
                                    @else
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td class="text-end">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light"
                                                type="button"
                                                data-bs-toggle="dropdown">
                                            <i class="bi bi-three-dots"></i>
                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end">

                                            @if(auth()->user()->hasPermission('suppliers.view'))
                                                <li>
                                                    <a class="dropdown-item"
                                                       href="{{ route('suppliers.show', $supplier) }}">
                                                        <i class="bi bi-eye me-2"></i>
                                                        View
                                                    </a>
                                                </li>
                                            @endif

                                            @if(auth()->user()->hasPermission('suppliers.update'))
                                                <li>
                                                    <a class="dropdown-item"
                                                       href="{{ route('suppliers.edit', $supplier) }}">
                                                        <i class="bi bi-pencil me-2"></i>
                                                        Edit
                                                    </a>
                                                </li>
                                            @endif

                                            @if(auth()->user()->hasPermission('suppliers.delete'))
                                                @if(auth()->user()->hasPermission('suppliers.view') || auth()->user()->hasPermission('suppliers.update'))
                                                    <li>
                                                        <hr class="dropdown-divider">
                                                    </li>
                                                @endif

                                                <li>
                                                    <form action="{{ route('suppliers.destroy', $supplier) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Are you sure you want to delete this supplier?')">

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
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted"></i>
                                    <h5 class="mt-3 mb-1">No Suppliers Found</h5>
                                    <p class="text-muted mb-0">
                                        No suppliers have been added yet.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mt-4">

                <small class="text-muted">
                    Showing {{ $suppliers->firstItem() ?? 0 }}
                    to {{ $suppliers->lastItem() ?? 0 }}
                    of {{ $suppliers->total() }} suppliers
                </small>

                {{ $suppliers->links() }}

            </div>

        </div>
    </div>

</div>
@endsection
