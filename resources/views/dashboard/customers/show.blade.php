
@extends('dashboard.layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Customer Details</h4>
            <p class="text-muted mb-0">{{ $customer->name }}</p>
        </div>

        <div class="d-flex gap-2">

            @if(auth()->user()->hasPermission('customers.update'))
                <a href="{{ route('customers.edit', $customer) }}" class="btn btn-warning">
                    <i class="bi bi-pencil me-1"></i> Edit
                </a>
            @endif

            <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">
                Back
            </a>
        </div>
    </div>

    <div class="row g-3">

        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Customer Information</h5>
                </div>

                <div class="card-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <small class="text-muted">Customer Name</small>
                            <p class="fw-bold">{{ $customer->name }}</p>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Phone</small>
                            <p class="fw-bold">{{ $customer->phone ?? '-' }}</p>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Email</small>
                            <p class="fw-bold">{{ $customer->email ?? '-' }}</p>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Tax Number</small>
                            <p class="fw-bold">{{ $customer->tax_number ?? '-' }}</p>
                        </div>

                        <div class="col-12">
                            <small class="text-muted">Address</small>
                            <p>{{ $customer->address ?? '-' }}</p>
                        </div>

                        <div class="col-12">
                            <small class="text-muted">Notes</small>
                            <p>{{ $customer->notes ?? '-' }}</p>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">

            <div class="card mb-3">
                <div class="card-body">
                    <small class="text-muted">Status</small>

                    <div class="mt-2">
                        @if($customer->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <small class="text-muted">Total Sales</small>
                    <h3>{{ $customer->sales->count() }}</h3>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <small class="text-muted">Total Payments</small>
                    <h3>{{ $customer->customerPayments->count() }}</h3>
                </div>
            </div>

        </div>

    </div>

    <div class="card mt-3">
        <div class="card-body">
            <div class="row">

                <div class="col-md-6">
                    <small class="text-muted">Created At</small>
                    <p>{{ $customer->created_at?->format('Y-m-d H:i') ?? '-' }}</p>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Last Updated</small>
                    <p>{{ $customer->updated_at?->format('Y-m-d H:i') ?? '-' }}</p>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection
