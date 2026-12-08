
@extends('dashboard.layouts.app')

@section('title', 'Branches')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Branches</h4>
            <p class="text-muted mb-0">Manage your company branches</p>
        </div>

        <a href="{{ route('branches.create') }}" class="btn btn-primary">
            Add Branch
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

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card border rounded-3">

        <div class="card-header bg-white py-3">
            <h5 class="mb-1">All Branches</h5>
            <p class="text-muted mb-0">
                {{ $branches->total() }} Branches
            </p>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Code</th>
                            <th>Warehouses</th>
                            <th>Users</th>
                            <th>Cashboxes</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($branches as $branch)

                            <tr>

                                <td>
                                    {{ $branches->firstItem() + $loop->index }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $branch->name }}
                                </td>

                                <td>
                                    <code>{{ $branch->code }}</code>
                                </td>

                                <td>{{ $branch->warehouses_count }}</td>

                                <td>{{ $branch->users_count }}</td>

                                <td>{{ $branch->cashboxes_count }}</td>

                                <td>
                                    @if($branch->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-2">

                                        <a href="{{ route('branches.show', $branch) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            View
                                        </a>

                                        <a href="{{ route('branches.edit', $branch) }}"
                                           class="btn btn-sm btn-outline-secondary">
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('branches.toggle-status', $branch) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to change this branch status?')">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="btn btn-sm {{ $branch->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">

                                                {{ $branch->is_active ? 'Deactivate' : 'Activate' }}

                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    No branches found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">
                {{ $branches->links() }}
            </div>

        </div>

    </div>

</div>
@endsection
