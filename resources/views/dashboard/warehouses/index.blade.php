
@extends('dashboard.layouts.app')

@section('title', 'Warehouses')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Warehouses</h4>
            <p class="text-muted mb-0">Manage warehouses and shops</p>
        </div>

        <a href="{{ route('warehouses.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>
            Add Warehouse
        </a>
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
        <div class="card-header">
            <h5 class="mb-0">Warehouses List</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Code</th>
                            <th>Type</th>
                            <th>Branch</th>
                            <th>Address</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($warehouses as $warehouse)

                            <tr>
                                <td>{{ $warehouses->firstItem() + $loop->index }}</td>

                                <td>{{ $warehouse->name }}</td>

                                <td>
                                    <code>{{ $warehouse->code }}</code>
                                </td>

                                <td>
                                    <span class="badge bg-info">
                                        {{ ucfirst($warehouse->type) }}
                                    </span>
                                </td>

                                <td>{{ $warehouse->branch->name ?? '-' }}</td>

                                <td>{{ $warehouse->address ?? '-' }}</td>

                                <td>
                                    @if($warehouse->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="dropdown">

                                        <button
                                            class="btn btn-sm btn-outline-secondary"
                                            type="button"
                                            data-bs-toggle="dropdown">
                                            <i class="bi bi-three-dots"></i>
                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end">

                                            <li>
                                                <a class="dropdown-item"
                                                   href="{{ route('warehouses.show', $warehouse) }}">
                                                    <i class="bi bi-eye me-2"></i>
                                                    View
                                                </a>
                                            </li>

                                            <li>
                                                <a class="dropdown-item"
                                                   href="{{ route('warehouses.edit', $warehouse) }}">
                                                    <i class="bi bi-pencil me-2"></i>
                                                    Edit
                                                </a>
                                            </li>

                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>

                                            <li>
                                                <form
                                                    action="{{ route('warehouses.destroy', $warehouse) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Are you sure you want to delete this warehouse?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="dropdown-item text-danger">
                                                        <i class="bi bi-trash me-2"></i>
                                                        Delete
                                                    </button>

                                                </form>
                                            </li>

                                        </ul>
                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    No warehouses found.
                                </td>
                            </tr>

                        @endforelse
                    </tbody>

                </table>

            </div>

            <div class="mt-3">
                {{ $warehouses->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
