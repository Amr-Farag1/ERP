
@extends('dashboard.layouts.app')

@section('title', __('common.add_category'))

@section('content')
<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h4 class="mb-1">{{ __('common.add_new_category') }}</h4>
            <p class="text-muted mb-0">{{ __('common.create_category_description') }}</p>
        </div>

        <a href="{{ route('categories.index') }}"
class="btn btn-secondary d-inline-flex align-items-center gap-2 back-btn"
            <span>{{ __('common.back') }}</span>
            <i class="bi {{ app()->getLocale() === 'ar' ? 'bi-arrow-right' : 'bi-arrow-left' }}"></i>

        </a>

    </div>

    {{-- Category Form --}}


            <div class="card border rounded-3">

                <div class="card-header py-3">
                    <h5 class="mb-0">{{ __('common.category_information') }}</h5>
                </div>

                <div class="card-body">

                    <form action="{{ route('categories.store') }}" method="POST">
                        @csrf

                        {{-- Category Name --}}
                        <div class="mb-3">

                            <label class="form-label">
                                {{ __('common.category_name') }}
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}"
                                placeholder="{{ __('common.enter_category_name') }}"
                                required>

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                        {{-- Description --}}
                        <div class="mb-3">

                            <label class="form-label">
                                {{ __('common.description') }}
                            </label>

                            <textarea
                                name="description"
                                rows="4"
                                class="form-control @error('description') is-invalid @enderror"
                                placeholder="{{ __('common.enter_category_description') }}">{{ old('description') }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                        {{-- Status --}}
                        <div class="mb-3">

                            <label class="form-label">
                                {{ __('common.status') }}
                            </label>

                            <select
                                name="is_active"
                                class="form-select @error('is_active') is-invalid @enderror">

                                <option value="1"
                                    {{ old('is_active', '1') == '1' ? 'selected' : '' }}>
                                    {{ __('common.active') }}
                                </option>

                                <option value="0"
                                    {{ old('is_active') == '0' ? 'selected' : '' }}>
                                    {{ __('common.inactive') }}
                                </option>

                            </select>

                            @error('is_active')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                        {{-- Buttons --}}
                        <div class="mt-4 d-flex flex-wrap align-items-center gap-2">

                            <button type="submit" class="btn btn-primary px-4">
                                {{ __('common.save_category') }}
                                <i class="bi bi-check-lg ms-1"></i>
                            </button>

                            <button type="reset" class="btn btn-outline-secondary px-4">
                                {{ __('common.reset') }}
                                <i class="bi bi-arrow-counterclockwise ms-1"></i>
                            </button>

                            <a href="{{ route('categories.index') }}"
                               class="btn btn-link text-decoration-none">
                                {{ __('common.cancel') }}
                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>
@endsection
