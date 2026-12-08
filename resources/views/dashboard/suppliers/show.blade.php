
@extends('dashboard.layouts.app')

@section('title', 'Supplier Details')

@section('content')
<div class="container-fluid p-4">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Supplier Details</h1>
            <p class="text-muted mb-0">View supplier information</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>
                Back
            </a>

            @if(auth()->user()->hasPermission('suppliers.update'))
                <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-primary">
                    <i class="bi bi-pencil me-2"></i>
                    Edit Supplier
                </a>
            @endif
        </div>
    </div>

    <div class="row g-4">

        <div class="col-lg-8">
            <div class="card">

                <div class="card-header bg-white py-3">
                    <h2 class="h5 mb-0">General Information</h2>
                </div>

                <div class="card-body">
                    <div class="row g-4">

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">Supplier Name</small>
                            <strong>{{ $supplier->name }}</strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">Company Name</small>
                            <strong>{{ $supplier->company_name ?? '—' }}</strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">Phone Number</small>
                            <strong>{{ $supplier->phone ?? '—' }}</strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">Email Address</small>
                            <strong>{{ $supplier->email ?? '—' }}</strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">Tax Number</small>
                            <strong>{{ $supplier->tax_number ?? '—' }}</strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">Status</small>

                            @if($supplier->is_active)
                                <span class="badge bg-success bg-opacity-10 text-success">
                                    Active
                                </span>
                            @else
                                <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                    Inactive
                                </span>
                            @endif
                        </div>

                        <div class="col-12">
                            <small class="text-muted d-block mb-1">Address</small>
                            <p class="mb-0">{{ $supplier->address ?? '—' }}</p>
                        </div>

                        <div class="col-12">
                            <small class="text-muted d-block mb-1">Notes</small>
                            <p class="mb-0">{{ $supplier->notes ?? '—' }}</p>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">

            <div class="card mb-4">
                <div class="card-body text-center">

                    <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3"
                         style="width: 70px; height: 70px;">
                        <i class="bi bi-building fs-2 text-primary"></i>
                    </div>

                    <h2 class="h5 mb-1">{{ $supplier->name }}</h2>

                    <p class="text-muted mb-3">
                        {{ $supplier->company_name ?? 'No company name' }}
                    </p>

                    @if($supplier->is_active)
                        <span class="badge bg-success bg-opacity-10 text-success">
                            Active
                        </span>
                    @else
                        <span class="badge bg-secondary bg-opacity-10 text-secondary">
                            Inactive
                        </span>
                    @endif

                </div>
            </div>

            <div class="card">
                <div class="card-header bg-white py-3">
                    <h2 class="h5 mb-0">Supplier Information</h2>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Supplier ID</small>
                        <strong>#{{ $supplier->id }}</strong>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Created At</small>
                        <strong>{{ $supplier->created_at?->format('d M Y, h:i A') ?? '—' }}</strong>
                    </div>

                    <div>
                        <small class="text-muted d-block mb-1">Last Updated</small>
                        <strong>{{ $supplier->updated_at?->format('d M Y, h:i A') ?? '—' }}</strong>
                    </div>

                </div>
            </div>

        </div>

    </div>
</div>
@endsection
