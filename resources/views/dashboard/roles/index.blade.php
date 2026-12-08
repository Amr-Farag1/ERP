
@extends('dashboard.layouts.app')

@section('title', 'Roles')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Roles</h4>
            <p class="text-muted mb-0">Manage roles and their assigned permissions.</p>
        </div>

        @if(auth()->user()->hasPermission('roles.create'))
            <a href="{{ route('roles.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Add Role
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Search --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form action="{{ route('roles.index') }}" method="GET">
                <div class="row g-3">
                    <div class="col-md-9">
                        <label class="form-label">Search Role</label>

                        <input type="text"
                               name="search"
                               class="form-control"
                               value="{{ request('search') }}"
                               placeholder="Search by role name or slug">
                    </div>

                    <div class="col-md-3 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i> Search
                        </button>

                        <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Roles Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Roles List</h5>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Users</th>
                        <th>Permissions</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($roles as $role)
                        <tr>
                            <td>{{ $roles->firstItem() + $loop->index }}</td>

                            <td class="fw-semibold">{{ $role->name }}</td>

                            <td>
                                <code>{{ $role->slug }}</code>
                            </td>

                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ $role->users_count }}
                                </span>
                            </td>

                            <td>
                                <span class="badge bg-primary">
                                    {{ $role->permissions_count }}
                                </span>
                            </td>

                            <td>
                                {{ $role->created_at?->format('Y-m-d') ?? '-' }}
                            </td>

                            <td>
                                @if(auth()->user()->hasPermission('roles.view'))
                                    <a href="{{ route('roles.show', $role) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                @endif

                                @if(auth()->user()->hasPermission('roles.update'))
                                    <a href="{{ route('roles.edit', $role) }}"
                                       class="btn btn-sm btn-outline-warning"
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                @endif

                                @if(auth()->user()->hasPermission('roles.delete'))
                                    <form action="{{ route('roles.destroy', $role) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this role?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No roles found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($roles->hasPages())
            <div class="card-footer bg-white">
                {{ $roles->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
