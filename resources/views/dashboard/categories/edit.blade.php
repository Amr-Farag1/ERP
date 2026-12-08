
@extends('dashboard.layouts.app')

@section('title', __('common.edit_category'))

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h1 class="h3 mb-1">{{ __('common.edit_category') }}</h1>
            <p class="text-muted mb-0">
                {{ __('common.update_category_information') }}
            </p>
        </div>

        <a href="{{ route('categories.index') }}"
class="btn btn-secondary d-inline-flex align-items-center gap-2 back-btn"
    <span>{{ __('common.back') }}</span>

    <i class="bi {{ app()->getLocale() === 'ar' ? 'bi-arrow-right' : 'bi-arrow-left' }}"></i>

</a>

    </div>



            <form action="{{ route('categories.update', $category) }}"
                  method="POST">

                @csrf
                @method('PUT')

                @if($errors->any())
                    <div class="alert alert-danger">

                        <strong>{{ __('common.fix_errors') }}</strong>

                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                    </div>
                @endif

                <div class="card mb-4">

                    <div class="card-header">

                        <h5 class="mb-0">
                            <i class="bi bi-tags me-2 text-primary"></i>
                            {{ __('common.category_information') }}
                        </h5>

                    </div>

                    <div class="card-body">

                        <div class="row g-3">

                            {{-- Category Name --}}
                            <div class="col-12">

                                <label class="form-label">
                                    {{ __('common.category_name') }}
                                    <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $category->name) }}"
                                    required>

                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                            {{-- Description --}}
                            <div class="col-12">

                                <label class="form-label">
                                    {{ __('common.description') }}
                                </label>

                                <textarea
                                    name="description"
                                    class="form-control @error('description') is-invalid @enderror"
                                    rows="4">{{ old('description', $category->description) }}</textarea>

                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                            {{-- Status --}}
                            <div class="col-12">

                                <label class="form-label">
                                    {{ __('common.status') }}
                                </label>

                                <select
                                    name="is_active"
                                    class="form-select @error('is_active') is-invalid @enderror"
                                    required>

                                    <option value="1"
                                        {{ old('is_active', (string) $category->is_active) == '1' ? 'selected' : '' }}>
                                        {{ __('common.active') }}
                                    </option>

                                    <option value="0"
                                        {{ old('is_active', (string) $category->is_active) == '0' ? 'selected' : '' }}>
                                        {{ __('common.inactive') }}
                                    </option>

                                </select>

                                @error('is_active')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                        </div>

                    </div>

                </div>

                <div class="d-flex justify-content-start gap-2 mb-4">

                    <a href="{{ route('categories.index') }}"
                       class="btn btn-light">
                        {{ __('common.cancel') }}
                    </a>

                    <button type="reset" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise me-2"></i>
                        {{ __('common.reset') }}
                    </button>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-2"></i>
                        {{ __('common.update_category') }}
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
@endsection
