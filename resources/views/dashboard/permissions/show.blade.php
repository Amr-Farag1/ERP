
@extends('dashboard.layouts.app')

@section('title', 'Permission Details')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Permission Details</h4>
            <p class="text-muted mb-0">{{ $permission->name }}</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('permissions.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>

            @if(auth()->user()->hasPermission('permissions.update'))
                <a href="{{ route('permissions.edit', $permission) }}"
                   class="btn btn-warning">
                    <i class="bi bi-pencil me-1"></i> Edit
                </a>
            @endif
        </div>
    </div>

    {{-- Permission Information --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Permission Information</h5>
        </div>

        <div class="card-body">
            <div class="row g-4">

                <div class="col-md-4">
                    <label class="text-muted small">Permission ID</label>
                    <div class="fw-semibold">#{{ $permission->id }}</div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Name</label>
                    <div class="fw-semibold">{{ $permission->name }}</div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Slug</label>
                    <div><code>{{ $permission->slug }}</code></div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Group</label>
                    <div>
                        {{ $permission->group ?: '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Assigned Roles</label>
                    <h5>{{ $permission->roles->count() }}</h5>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Created At</label>
                    <div class="fw-semibold">
                        {{ $permission->created_at?->format('Y-m-d H:i') ?? '-' }}
                    </div>
                </div>

                <div class="col-12">
                    <label class="text-muted small">Description</label>
                    <div>{{ $permission->description ?: '-' }}</div>
                </div>

            </div>
        </div>
    </div>

    {{-- Assigned Roles --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white">
            <h5 class="mb-0">Roles Using This Permission</h5>
        </div>

        <div class="card-body">
            @if($permission->roles->isEmpty())
                <div class="alert alert-info mb-0">
                    This permission is not assigned to any role.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Role Name</th>
                                <th>Slug</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($permission->roles as $role)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td class="fw-semibold">
                                        {{ $role->name }}
                                    </td>

                                    <td>
                                        <code>{{ $role->slug }}</code>
                                    </td>

                                    <td>
                                        @if(auth()->user()->hasPermission('roles.view'))
                                            <a href="{{ route('roles.show', $role) }}"
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye me-1"></i> View Role
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
