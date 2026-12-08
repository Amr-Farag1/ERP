
@extends('dashboard.layouts.app')

@section('title', __('common.add_brand'))

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center  mb-4">
        <div>
            <h4 class="mb-1">{{ __('common.add_brand') }}</h4>
            <p class="text-muted mb-0">{{ __('common.create_new_product_brand') }}</p>
        </div>

        <a href="{{ route('brands.index') }}"
           class="btn btn-secondary back-btn d-inline-flex align-items-center gap-2">

            <span>{{ __('common.back') }}</span>

            <i class="fas {{ app()->getLocale() === 'ar' ? 'fa-arrow-right' : 'fa-arrow-left' }}"></i>
        </a>
    </div>

    <div class="card border rounded-3">
      <div class="card-header py-3">
    <h5 class="mb-1">{{ __('common.brand_information') }}</h5>
    <p class="text-muted mb-0">{{ __('common.enter_brand_details') }}</p>
</div>

        <div class="card-body">

            <form action="{{ route('brands.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">
                        {{ __('common.brand_name') }}
                        <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}"
                           placeholder="{{ __('common.enter_brand_name') }}">

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">{{ __('common.description') }}</label>

                    <textarea name="description"
                              rows="4"
                              class="form-control @error('description') is-invalid @enderror"
                              placeholder="{{ __('common.enter_brand_description') }}">{{ old('description') }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        {{ __('common.status') }}
                        <span class="text-danger">*</span>
                    </label>

                    <select name="is_active"
                            class="form-select @error('is_active') is-invalid @enderror">

                        <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>
                            {{ __('common.active') }}
                        </option>

                        <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>
                            {{ __('common.inactive') }}
                        </option>

                    </select>

                    @error('is_active')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-save me-1"></i>
                        {{ __('common.save_brand') }}
                    </button>

                    <a href="{{ route('brands.index') }}"
                       class="btn btn-secondary back-btn px-4">
                        {{ __('common.cancel') }}
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>
@endsection
