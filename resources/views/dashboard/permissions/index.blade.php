
@extends('dashboard.layouts.app')

@section('title', 'Permissions')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Permissions</h4>
            <p class="text-muted mb-0">Manage system permissions.</p>
        </div>

        @if(auth()->user()->hasPermission('permissions.create'))
            <a href="{{ route('permissions.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Add Permission
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Search and Filter --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form action="{{ route('permissions.index') }}" method="GET">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Search</label>
                        <input type="text"
                               name="search"
                               class="form-control"
                               value="{{ request('search') }}"
                               placeholder="Search by name or slug">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Group</label>
                        <select name="group" class="form-select">
                            <option value="">All Groups</option>

                            @foreach($groups as $group)
                                <option value="{{ $group }}"
                                    {{ request('group') == $group ? 'selected' : '' }}>
                                    {{ $group }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Search
                        </button>

                        <a href="{{ route('permissions.index') }}"
                           class="btn btn-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Permissions Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Permissions List</h5>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Group</th>
                        <th>Assigned Roles</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($permissions as $permission)
                        <tr>
                            <td>{{ $permissions->firstItem() + $loop->index }}</td>

                            <td class="fw-semibold">{{ $permission->name }}</td>

                            <td>
                                <code>{{ $permission->slug }}</code>
                            </td>

                            <td>
                                @if($permission->group)
                                    <span class="badge bg-info text-dark">
                                        {{ $permission->group }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                <span class="badge bg-primary">
                                    {{ $permission->roles_count }}
                                </span>
                            </td>

                            <td>
                                {{ $permission->created_at?->format('Y-m-d') ?? '-' }}
                            </td>

                            <td>
                                @if(auth()->user()->hasPermission('permissions.view'))
                                    <a href="{{ route('permissions.show', $permission) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                @endif

                                @if(auth()->user()->hasPermission('permissions.update'))
                                    <a href="{{ route('permissions.edit', $permission) }}"
                                       class="btn btn-sm btn-outline-warning"
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                @endif

                                @if(auth()->user()->hasPermission('permissions.delete'))
                                    <form action="{{ route('permissions.destroy', $permission) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this permission?')">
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
                                No permissions found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($permissions->hasPages())
            <div class="card-footer bg-white">
                {{ $permissions->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
