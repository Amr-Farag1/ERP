
@extends('dashboard.layouts.app')

@section('title', 'Show Unit')

@section('content')
<div class="container-fluid p-4">

    {{-- Page Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Unit Details</h1>
            <p class="text-muted mb-0">View measurement unit information</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('units.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>
                Back to Units
            </a>

            @if(auth()->user()->hasPermission('units.update'))
                <a href="{{ route('units.edit', $unit) }}" class="btn btn-primary">
                    <i class="bi bi-pencil me-2"></i>
                    Edit Unit
                </a>
            @endif
        </div>
    </div>

    <div class="row g-4">

        {{-- Unit Information --}}
        <div class="col-lg-8">
            <div class="card h-100">

                <div class="card-header">
                    <h2 class="h5 card-title mb-0">
                        <i class="bi bi-rulers me-2 text-primary"></i>
                        Unit Information
                    </h2>
                </div>

                <div class="card-body">

                    <div class="mb-4">
                        <label class="form-label text-muted">Unit Name</label>
                        <h4 class="mb-0">{{ $unit->name }}</h4>
                    </div>

                    <hr>

                    <div class="mb-4">
                        <label class="form-label text-muted">Unit Symbol</label>
                        <h5 class="mb-0">
                            <span class="badge bg-primary-subtle text-primary">
                                {{ $unit->symbol }}
                            </span>
                        </h5>
                    </div>

                    <hr>

                    <div class="row g-4">

                        <div class="col-md-6">
                            <label class="form-label text-muted">Status</label>

                            <div>
                                @if($unit->is_active)
                                    <span class="badge bg-success-subtle text-success">
                                        Active
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger">
                                        Inactive
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-muted">Unit ID</label>
                            <p class="mb-0">#{{ $unit->id }}</p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-muted">Created At</label>
                            <p class="mb-0">
                                {{ $unit->created_at?->format('d F Y') ?? '-' }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-muted">Last Updated</label>
                            <p class="mb-0">
                                {{ $unit->updated_at?->format('d F Y') ?? '-' }}
                            </p>
                        </div>

                    </div>

                </div>
            </div>
        </div>

        {{-- Unit Statistics --}}
        <div class="col-lg-4">

            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">

                        <div>
                            <p class="text-muted mb-1">Products Using This Unit</p>
                            <h3 class="mb-0">
                                {{ $unit->productUnits()->count() }}
                            </h3>
                        </div>

                        <div class="stats-icon bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-box"></i>
                        </div>

                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">

                        <div>
                            <p class="text-muted mb-1">Unit Status</p>

                            @if($unit->is_active)
                                <h5 class="mb-0 text-success">Active</h5>
                            @else
                                <h5 class="mb-0 text-danger">Inactive</h5>
                            @endif
                        </div>

                        <div class="stats-icon bg-success bg-opacity-10 text-success">
                            <i class="bi bi-check-circle"></i>
                        </div>

                    </div>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection
