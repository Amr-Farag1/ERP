
<header class="admin-header">

    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
        <div class="container-fluid">

            {{-- Brand --}}
            <a class="navbar-brand dflex- align-items-center" href="{{ route('dashboard') }}">
                <span class="h4 mb-0 fw-bold text-primary-emphasis">
                    {{ __('common.erp_system') }}
                </span>
            </a>

            {{-- Sidebar Toggle --}}
            <button class="hamburger-menu"
                    type="button"
                    data-sidebar-toggle
                    aria-label="{{ __('common.toggle_sidebar') }}">
                <i class="bi bi-list"></i>
            </button>

            {{-- Search --}}
            <div class="search-container flex-grow-1 mx-4"
                 x-data="searchComponent">
                <div class="position-relative">
                    <input type="search"
                           class="form-control"
                           placeholder="{{ __('common.search') }}"
                           x-model="query"
                           @input="search()"
                           data-search-input
                           aria-label="{{ __('common.search') }}">

                    <i class="bi bi-search position-absolute top-50 end-0 translate-middle-y me-3"></i>

                    <div x-show="results.length > 0"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="position-absolute top-100 start-0 w-100 bg-white border rounded-2 shadow-lg mt-1 z-3">

                        <template x-for="result in results" :key="result.title">
                            <a :href="result.url"
                               class="d-block px-3 py-2 text-decoration-none text-dark border-bottom">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-file-earmark-text me-2 text-muted"></i>
                                    <span x-text="result.title"></span>
                                    <small class="ms-auto text-muted"
                                           x-text="result.type"></small>
                                </div>
                            </a>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Right Side Actions --}}
            <div class="navbar-nav flex-row align-items-center">

                {{-- Language --}}
                <div class="dropdown me-2">
                    <button class="btn btn-outline-secondary"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">
                        <i class="bi bi-translate me-1"></i>
                        {{ app()->getLocale() === 'ar' ? 'العربية' : 'English' }}
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="{{ route('language.switch', 'ar') }}">
                                العربية
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('language.switch', 'en') }}">
                                English
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- Theme Toggle --}}
                <div x-data="themeSwitch">
                    <button class="btn btn-outline-secondary me-2"
                            type="button"
                            @click="toggle()"
                            data-bs-toggle="tooltip"
                            data-bs-placement="bottom"
                            title="{{ __('common.toggle_theme') }}">
                        <i class="bi bi-sun-fill"
                           x-show="currentTheme === 'light'"></i>
                        <i class="bi bi-moon-fill"
                           x-show="currentTheme === 'dark'"></i>
                    </button>
                </div>

                {{-- Fullscreen --}}
                <button class="btn btn-outline-secondary me-2 d-none d-lg-inline-block"
                        type="button"
                        data-fullscreen-toggle
                        data-bs-toggle="tooltip"
                        data-bs-placement="bottom"
                        title="{{ __('common.toggle_fullscreen') }}">
                    <i class="bi bi-arrows-fullscreen icon-hover"></i>
                </button>

                {{-- User Menu --}}
                <div class="dropdown">
                    <button class="btn btn-outline-secondary d-flex align-items-center"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">

                        <i class="bi bi-person-circle me-2"></i>

                        <span class="d-none d-md-inline">
                            {{ auth()->user()->name }}
                        </span>

                        <i class="bi bi-chevron-down ms-2"></i>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <span class="dropdown-item-text fw-bold">
                                {{ auth()->user()->name }}
                            </span>
                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>
                                    {{ __('common.logout') }}
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </nav>
</header>
