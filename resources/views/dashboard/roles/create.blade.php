
@extends('dashboard.layouts.app')

@section('title', 'Create Role')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Create Role</h4>
            <p class="text-muted mb-0">Create a role and assign permissions to it.</p>
        </div>

        <a href="{{ route('roles.index') }}" class="btn btn-secondary">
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

    <form action="{{ route('roles.store') }}" method="POST">
        @csrf

        {{-- Role Information --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Role Information</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">
                            Role Name <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
                               maxlength="255"
                               required>

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Slug <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="slug"
                               class="form-control @error('slug') is-invalid @enderror"
                               value="{{ old('slug') }}"
                               maxlength="255"
                               placeholder="Example: store-manager"
                               required>

                        @error('slug')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Description</label>

                        <textarea name="description"
                                  rows="3"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Describe this role">{{ old('description') }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- Permissions --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Assign Permissions</h5>
                <span class="text-muted small">
                    Select the permissions this role should have.
                </span>
            </div>

            <div class="card-body">

                @error('permission_ids')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

                @error('permission_ids.*')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

                @if($permissions->isEmpty())
                    <div class="alert alert-warning mb-0">
                        No permissions found. Create permissions first.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px">Select</th>
                                    <th>Permission</th>
                                    <th>Slug</th>
                                    <th>Group</th>
                                    <th>Description</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($permissions as $permission)
                                    <tr>
                                        <td>
                                            <input type="checkbox"
                                                   name="permission_ids[]"
                                                   value="{{ $permission->id }}"
                                                   class="form-check-input"
                                                   id="permission-{{ $permission->id }}"
                                                   {{ in_array($permission->id, old('permission_ids', [])) ? 'checked' : '' }}>
                                        </td>

                                        <td>
                                            <label for="permission-{{ $permission->id }}"
                                                   class="mb-0 fw-semibold">
                                                {{ $permission->name }}
                                            </label>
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

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-1"></i> Create Role
            </button>

            <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                Cancel
            </a>
        </div>

    </form>

</div>
@endsection
