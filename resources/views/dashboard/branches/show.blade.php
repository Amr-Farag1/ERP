
@extends('dashboard.layouts.app')

@section('title', 'Branch Details')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h4 class="mb-1">Branch Details</h4>
            <p class="text-muted mb-0">
                View branch information and related records
            </p>
        </div>

        <div class="d-flex gap-2">

            <a href="{{ route('branches.edit', $branch) }}"
               class="btn btn-primary">
                Edit Branch
            </a>

            <a href="{{ route('branches.index') }}"
               class="btn btn-outline-secondary">
                Back
            </a>

        </div>

    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Branch Information --}}
    <div class="card border rounded-3 mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Branch Information</h5>
        </div>

        <div class="card-body">

            <div class="row g-4">

                <div class="col-md-6">
                    <label class="text-muted small">Branch Name</label>
                    <p class="fw-semibold mb-0">{{ $branch->name }}</p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Branch Code</label>
                    <p class="mb-0">
                        <code>{{ $branch->code }}</code>
                    </p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Phone</label>
                    <p class="mb-0">{{ $branch->phone ?: '-' }}</p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Status</label>

                    <p class="mb-0">
                        @if($branch->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </p>
                </div>

                <div class="col-12">
                    <label class="text-muted small">Address</label>
                    <p class="mb-0">{{ $branch->address ?: '-' }}</p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Created At</label>
                    <p class="mb-0">
                        {{ $branch->created_at->format('Y-m-d H:i') }}
                    </p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Last Updated</label>
                    <p class="mb-0">
                        {{ $branch->updated_at->format('Y-m-d H:i') }}
                    </p>
                </div>

            </div>

        </div>

    </div>

    {{-- Warehouses --}}
    <div class="card border rounded-3 mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">
                Warehouses ({{ $branch->warehouses->count() }})
            </h5>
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
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($branch->warehouses as $warehouse)

                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $warehouse->name }}</td>
                                <td><code>{{ $warehouse->code }}</code></td>

                                <td>
                                    {{ $warehouse->type == 'shop' ? 'Shop' : 'Warehouse' }}
                                </td>

                                <td>
                                    @if($warehouse->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">
                                    No warehouses found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    {{-- Cashboxes --}}
    <div class="card border rounded-3 mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">
                Cashboxes ({{ $branch->cashboxes->count() }})
            </h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Code</th>
                            <th>Current Balance</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($branch->cashboxes as $cashbox)

                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $cashbox->name }}</td>
                                <td><code>{{ $cashbox->code }}</code></td>

                                <td>
                                    {{ number_format($cashbox->current_balance, 2) }}
                                </td>

                                <td>
                                    @if($cashbox->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">
                                    No cashboxes found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    {{-- Users --}}
    <div class="card border rounded-3">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">
                Users ({{ $branch->users->count() }})
            </h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($branch->users as $user)

                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="3" class="text-center text-muted py-3">
                                    No users assigned to this branch.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>
@endsection
