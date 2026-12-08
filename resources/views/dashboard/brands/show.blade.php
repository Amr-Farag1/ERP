
@extends('dashboard.layouts.app')

@section('title', __('common.brand_details'))

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">{{ __('common.brand_details') }}</h4>
            <p class="text-muted mb-0">{{ __('common.view_brand_information') }}</p>
        </div>

        <div class="d-flex gap-2">

            @if(auth()->user()->hasPermission('brands.update'))
                <a href="{{ route('brands.edit', $brand) }}" class="btn btn-primary">
                    <i class="fas fa-edit me-1"></i>
                    {{ __('common.edit_brand') }}
                </a>
            @endif

            <a href="{{ route('brands.index') }}"
               class="btn btn-secondary back-btn d-inline-flex align-items-center gap-2">

                <span>{{ __('common.back') }}</span>

                <i class="fas {{ app()->getLocale() === 'ar' ? 'fa-arrow-right' : 'fa-arrow-left' }}"></i>
            </a>

        </div>
    </div>

    <div class="card border rounded-3">

        <div class="card-header py-3">
            <h5 class="mb-1">{{ __('common.brand_information') }}</h5>
            <p class="text-muted mb-0">
                {{ __('common.details_of') }} {{ $brand->name }}
            </p>
        </div>

        <div class="card-body">

            <div class="row mb-3">
                <div class="col-md-3 text-muted">
                    {{ __('common.brand_name') }}
                </div>
                <div class="col-md-9 fw-semibold">
                    {{ $brand->name }}
                </div>
            </div>

            <hr>

            <div class="row mb-3">
                <div class="col-md-3 text-muted">
                    {{ __('common.description') }}
                </div>
                <div class="col-md-9">
                    {{ $brand->description ?: '-' }}
                </div>
            </div>

            <hr>

            <div class="row mb-3">
                <div class="col-md-3 text-muted">
                    {{ __('common.products') }}
                </div>
                <div class="col-md-9">
                    {{ $brand->products()->count() }}
                </div>
            </div>

            <hr>

            <div class="row mb-3">
                <div class="col-md-3 text-muted">
                    {{ __('common.status') }}
                </div>
                <div class="col-md-9">
                    @if($brand->is_active)
                        <span class="badge bg-success">
                            {{ __('common.active') }}
                        </span>
                    @else
                        <span class="badge bg-secondary">
                            {{ __('common.inactive') }}
                        </span>
                    @endif
                </div>
            </div>

            <hr>

            <div class="row">
                <div class="col-md-3 text-muted">
                    {{ __('common.created_at') }}
                </div>
                <div class="col-md-9">
                    {{ $brand->created_at->format('Y-m-d H:i') }}
                </div>
            </div>

        </div>
    </div>

</div>
@endsection
