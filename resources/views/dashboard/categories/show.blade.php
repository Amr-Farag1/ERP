
@extends('dashboard.layouts.app')

@section('title', __('common.category_details'))

@section('content')

@php
    $productsCount = $category->products()->count();
@endphp

<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">

        <div>
            <h1 class="h3 mb-1">{{ __('common.category_details') }}</h1>
            <p class="text-muted mb-0">
                {{ __('common.view_category_information') }}
            </p
        </div>

        <div class="d-flex gap-2">

            <a href="{{ route('categories.index') }}"
class="btn btn-secondary d-inline-flex align-items-center gap-2 back-btn"
                <span>{{ __('common.back') }}</span>
                <i class="bi {{ app()->getLocale() === 'ar' ? 'bi-arrow-right' : 'bi-arrow-left' }}"></i>

            </a>

            <a href="{{ route('categories.edit', $category) }}"
               class="btn btn-primary">

                <i class="bi bi-pencil me-2"></i>
                {{ __('common.edit_category') }}

            </a>

        </div>

    </div>

    <div class="row g-4">

        {{-- Category Information --}}
        <div class="col-lg-8">

            <div class="card h-100">

                <div class="card-header">

                    <h2 class="h5 mb-0">
                        <i class="bi bi-grid me-2 text-primary"></i>
                        {{ __('common.category_information') }}
                    </h2>

                </div>

                <div class="card-body">

                    <div class="mb-4">

                        <label class="form-label text-muted">
                            {{ __('common.category_name') }}
                        </label>

                        <h4 class="mb-0">
                            {{ $category->name }}
                        </h4>

                    </div>

                    <hr>

                    <div class="mb-4">

                        <label class="form-label text-muted">
                            {{ __('common.description') }}
                        </label>

                        <p class="mb-0">
                            {{ $category->description ?: __('common.no_description_available') }}
                        </p>

                    </div>

                    <hr>

                    <div class="row g-4">

                        {{-- Status --}}
                        <div class="col-md-6">

                            <label class="form-label text-muted">
                                {{ __('common.status') }}
                            </label>

                            <div>

                                @if($category->is_active)
                                    <span class="badge bg-success-subtle text-success">
                                        {{ __('common.active') }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">
                                        {{ __('common.inactive') }}
                                    </span>
                                @endif

                            </div>

                        </div>

                        {{-- Created At --}}
                        <div class="col-md-6">

                            <label class="form-label text-muted">
                                {{ __('common.created_at') }}
                            </label>

                            <p class="mb-0">
                                {{ $category->created_at->format('d M Y') }}
                            </p>

                        </div>

                        {{-- Updated At --}}
                        <div class="col-md-6">

                            <label class="form-label text-muted">
                                {{ __('common.last_updated') }}
                            </label>

                            <p class="mb-0">
                                {{ $category->updated_at->format('d M Y') }}
                            </p>

                        </div>

                        {{-- ID --}}
                        <div class="col-md-6">

                            <label class="form-label text-muted">
                                {{ __('common.category_id') }}
                            </label>

                            <p class="mb-0">
                                #{{ $category->id }}
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- Category Statistics --}}
        <div class="col-lg-4">

            {{-- Products Count --}}
            <div class="card mb-4">

                <div class="card-body">

                    <div class="d-flex align-items-center justify-content-between">

                        <div>

                            <p class="text-muted mb-1">
                                {{ __('common.total_products') }}
                            </p>

                            <h3 class="mb-0">
                                {{ $productsCount }}
                            </h3>

                        </div>

                        <div class="stats-icon bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-box"></i>
                        </div>

                    </div>

                </div>

            </div>

            {{-- Category Status --}}
            <div class="card">

                <div class="card-body">

                    <div class="d-flex align-items-center justify-content-between">

                        <div>

                            <p class="text-muted mb-1">
                                {{ __('common.category_status') }}
                            </p>

                            @if($category->is_active)
                                <h5 class="mb-0 text-success">
                                    {{ __('common.active') }}
                                </h5>
                            @else
                                <h5 class="mb-0 text-secondary">
                                    {{ __('common.inactive') }}
                                </h5>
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
