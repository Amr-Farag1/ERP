
@extends('dashboard.layouts.app')

@section('title', 'Role Details')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Role Details</h4>
            <p class="text-muted mb-0">{{ $role->name }}</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>

            @if(auth()->user()->hasPermission('roles.update'))
                <a href="{{ route('roles.edit', $role) }}" class="btn btn-warning">
                    <i class="bi bi-pencil me-1"></i> Edit
                </a>
            @endif
        </div>
    </div>

    {{-- Role Information --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Role Information</h5>
        </div>

        <div class="card-body">
            <div class="row g-4">

                <div class="col-md-4">
                    <label class="text-muted small">Role ID</label>
                    <div class="fw-semibold">#{{ $role->id }}</div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Role Name</label>
                    <div class="fw-semibold">{{ $role->name }}</div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Slug</label>
                    <div><code>{{ $role->slug }}</code></div>
                </div>

                <div class="col-12">
                    <label class="text-muted small">Description</label>
                    <div>{{ $role->description ?: '-' }}</div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Users Count</label>
                    <h5>{{ $role->users->count() }}</h5>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Permissions Count</label>
                    <h5>{{ $role->permissions->count() }}</h5>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Created At</label>
                    <div class="fw-semibold">
                        {{ $role->created_at?->format('Y-m-d H:i') ?? '-' }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Permissions --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Assigned Permissions</h5>
        </div>

        <div class="card-body">
            @if($role->permissions->isEmpty())
                <div class="alert alert-warning mb-0">
                    No permissions assigned to this role.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Permission</th>
                                <th>Slug</th>
                                <th>Group</th>
                                <th>Description</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($role->permissions as $permission)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td class="fw-semibold">
                                        {{ $permission->name }}
                                    </td>

                                    <td>
                                        <code>{{ $permission->slug }}</code>
                                    </td>

                                    <td>
                                        {{ $permission->group ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $permission->description ?? '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- Users --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white">
            <h5 class="mb-0">Users Assigned to This Role</h5>
        </div>

        <div class="card-body">
            @if($role->users->isEmpty())
                <div class="alert alert-info mb-0">
                    No users are assigned to this role.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($role->users as $user)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td class="fw-semibold">
                                        {{ $user->name }}
                                    </td>

                                    <td>{{ $user->email }}</td>

                                    <td>
                                        @if(auth()->user()->hasPermission('users.view'))
                                            <a href="{{ route('users.show', $user) }}"
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye me-1"></i> View User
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
