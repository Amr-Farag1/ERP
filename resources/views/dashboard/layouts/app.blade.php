<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}"
      dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}"
      data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ERP Management System">

    <title>@yield('title', 'ERP Dashboard')</title>

    <link rel="icon" type="image/svg+xml"
        href="{{ asset('admin/assets/icons/favicon.svg') }}">

    <link rel="stylesheet"
        href="{{ asset('admin/assets/main-ClkrVWiF.css') }}">

    @stack('styles')
</head>

<body data-page="dashboard" class="admin-layout">

    <div class="admin-app">
        <div class="admin-wrapper" id="admin-wrapper">

            @include('dashboard.partials.navbar')

            @include('dashboard.partials.sidebar')

            <div class="sidebar-backdrop" aria-hidden="true"></div>

            <main id="main-content" class="admin-main">
                @yield('content')
            </main>


        </div>
    </div>

    <script type="module" crossorigin src="{{ asset('admin/assets/main-BRpeuKCG.js') }}"></script>
    <script type="module" crossorigin src="{{ asset('admin/assets/rolldown-runtime-hePW80VL.js') }}"></script>
    <script type="module" crossorigin src="{{ asset('admin/assets/vendor-ui-Be8JR3ju.js') }}"></script>
    <script type="module" crossorigin src="{{ asset('admin/assets/vendor-bootstrap-Dj44xPS1.js') }}"></script>
    <script type="module" crossorigin src="{{ asset('admin/assets/vendor-charts-D2Sbi086.js') }}"></script>
    <script type="module" crossorigin src="{{ asset('admin/assets/main-BomV8aNu.js') }}"></script>

    @stack('scripts')

</body>

</html>
