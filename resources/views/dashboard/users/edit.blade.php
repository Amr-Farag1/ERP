
@extends('dashboard.layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Edit User</h4>
            <p class="text-muted mb-0">Update user information and roles.</p>
        </div>

        <a href="{{ route('users.show', $user) }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white">
            <h5 class="mb-0">User Information</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('users.update', $user) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">
                            Name <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $user->name) }}"
                               maxlength="255"
                               required>

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Email <span class="text-danger">*</span>
                        </label>

                        <input type="email"
                               name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $user->email) }}"
                               maxlength="255"
                               required>

                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Branch</label>

                        <select name="branch_id"
                                class="form-select @error('branch_id') is-invalid @enderror">
                            <option value="">No Branch</option>

                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}"
                                    {{ old('branch_id', $user->branch_id) == $branch->id ? 'selected' : '' }}>
                                    {{ $branch->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('branch_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">New Password</label>

                        <input type="password"
                               name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               minlength="8"
                               autocomplete="new-password">

                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Leave empty to keep the current password.
                        </small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Confirm New Password</label>

                        <input type="password"
                               name="password_confirmation"
                               class="form-control"
                               minlength="8"
                               autocomplete="new-password">
                    </div>

                </div>

                <hr class="my-4">

                <h5 class="mb-3">Assigned Roles</h5>

                @error('role_ids')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

                @error('role_ids.*')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

                <div class="row g-3">
                    @forelse($roles as $role)
                        <div class="col-md-4">
                            <div class="form-check border rounded p-3 ps-5">
                                <input type="checkbox"
                                       name="role_ids[]"
                                       value="{{ $role->id }}"
                                       class="form-check-input"
                                       id="role-{{ $role->id }}"
                                       {{ in_array($role->id, old('role_ids', $user->roles->pluck('id')->toArray())) ? 'checked' : '' }}>

                                <label class="form-check-label fw-semibold"
                                       for="role-{{ $role->id }}">
                                    {{ $role->name }}
                                </label>

                                @if($role->description)
                                    <div class="small text-muted mt-1">
                                        {{ $role->description }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-warning mb-0">
                                No roles available.
                            </div>
                        </div>
                    @endforelse
                </div>

                <hr class="my-4">

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> Update User
                    </button>

                    <a href="{{ route('users.show', $user) }}" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
