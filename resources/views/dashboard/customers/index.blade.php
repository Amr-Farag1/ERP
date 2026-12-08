
@extends('dashboard.layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Customers</h4>
            <p class="text-muted mb-0">Manage your customers</p>
        </div>

        @if(auth()->user()->hasPermission('customers.create'))
            <a href="{{ route('customers.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Add Customer
            </a>
        @endif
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

    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('customers.index') }}" method="GET">
                <div class="row g-2">
                    <div class="col-md-9">
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search by customer name or phone..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="bi bi-search me-1"></i> Search
                        </button>

                        <a href="{{ route('customers.index') }}"
                           class="btn btn-outline-secondary flex-shrink-0">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Customers List</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Tax Number</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($customers as $customer)
                            <tr>
                                <td>{{ $customers->firstItem() + $loop->index }}</td>

                                <td>{{ $customer->name }}</td>

                                <td>{{ $customer->phone ?? '-' }}</td>

                                <td>{{ $customer->email ?? '-' }}</td>

                                <td>{{ $customer->tax_number ?? '-' }}</td>

                                <td>
                                    @if($customer->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>

                                <td class="text-end">
                                    <div class="dropdown">
                                        <button
                                            class="btn btn-sm btn-outline-secondary"
                                            type="button"
                                            data-bs-toggle="dropdown">
                                            <i class="bi bi-three-dots"></i>
                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end">

                                            @if(auth()->user()->hasPermission('customers.view'))
                                                <li>
                                                    <a class="dropdown-item"
                                                       href="{{ route('customers.show', $customer) }}">
                                                        <i class="bi bi-eye me-2"></i>
                                                        View
                                                    </a>
                                                </li>
                                            @endif

                                            @if(auth()->user()->hasPermission('customers.update'))
                                                <li>
                                                    <a class="dropdown-item"
                                                       href="{{ route('customers.edit', $customer) }}">
                                                        <i class="bi bi-pencil me-2"></i>
                                                        Edit
                                                    </a>
                                                </li>
                                            @endif

                                            @if(auth()->user()->hasPermission('customers.delete'))
                                                @if(auth()->user()->hasPermission('customers.view') || auth()->user()->hasPermission('customers.update'))
                                                    <li>
                                                        <hr class="dropdown-divider">
                                                    </li>
                                                @endif

                                                <li>
                                                    <form
                                                        action="{{ route('customers.destroy', $customer) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Are you sure you want to delete this customer?')">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit" class="dropdown-item text-danger">
                                                            <i class="bi bi-trash me-2"></i>
                                                            Delete
                                                        </button>
                                                    </form>
                                                </li>
                                            @endif

                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    No customers found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <small class="text-muted">
                    Showing {{ $customers->firstItem() ?? 0 }}
                    to {{ $customers->lastItem() ?? 0 }}
                    of {{ $customers->total() }} customers
                </small>

                {{ $customers->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
