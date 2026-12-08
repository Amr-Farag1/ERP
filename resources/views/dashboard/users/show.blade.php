
@extends('dashboard.layouts.app')

@section('title', 'User Details')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>User Details</h4>
            <p class="text-muted mb-0">{{ $user->name }}</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>

            @if(auth()->user()->hasPermission('users.update'))
                <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">
                    <i class="bi bi-pencil me-1"></i> Edit
                </a>
            @endif
        </div>
    </div>

    {{-- User Information --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">User Information</h5>
        </div>

        <div class="card-body">
            <div class="row g-4">

                <div class="col-md-4">
                    <label class="text-muted small">User ID</label>
                    <div class="fw-semibold">#{{ $user->id }}</div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Name</label>
                    <div class="fw-semibold">{{ $user->name }}</div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Email</label>
                    <div class="fw-semibold">{{ $user->email }}</div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Branch</label>
                    <div class="fw-semibold">
                        {{ $user->branch->name ?? 'No Branch' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Email Verified At</label>
                    <div class="fw-semibold">
                        {{ $user->email_verified_at?->format('Y-m-d H:i') ?? 'Not Verified' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Created At</label>
                    <div class="fw-semibold">
                        {{ $user->created_at?->format('Y-m-d H:i') ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Last Updated</label>
                    <div class="fw-semibold">
                        {{ $user->updated_at?->format('Y-m-d H:i') ?? '-' }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Assigned Roles --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Assigned Roles</h5>
        </div>

        <div class="card-body">
            <div class="row g-3">

                @forelse($user->roles as $role)
                    <div class="col-md-6">
                        <div class="border rounded p-3 h-100">

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0">{{ $role->name }}</h6>

                                <a href="{{ route('roles.show', $role) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    View Role
                                </a>
                            </div>

                            <div class="small text-muted mb-2">
                                {{ $role->description ?: 'No description' }}
                            </div>

                            <div class="small fw-semibold mb-2">
                                Permissions
                            </div>

                            @forelse($role->permissions as $permission)
                                <span class="badge bg-light text-dark border mb-1">
                                    {{ $permission->name }}
                                </span>
                            @empty
                                <span class="text-muted small">
                                    No permissions assigned.
                                </span>
                            @endforelse

                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-warning mb-0">
                            This user has no assigned roles.
                        </div>
                    </div>
                @endforelse

            </div>
        </div>
    </div>

</div>
@endsection
