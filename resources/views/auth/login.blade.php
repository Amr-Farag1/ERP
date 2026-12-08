
<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-slate-100 px-4 py-10">

        <div class="w-full max-w-md">

            {{-- Logo --}}
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-900 rounded-2xl shadow-lg shadow-blue-900/20 mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2"
                            d="M13 2L4 14h7l-1 8 10-12h-7l1-8z"/>
                    </svg>
                </div>

                <h1 class="text-2xl font-bold text-slate-800">
                    Electrical ERP
                </h1>

                <p class="text-sm text-slate-500 mt-1">
                    Business Management System
                </p>
            </div>

            {{-- Login Card --}}
            <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/70 border border-slate-200 p-8 sm:p-10">

                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-slate-800">
                        Welcome Back
                    </h2>

                    <p class="text-sm text-slate-500 mt-2">
                        Sign in to access your dashboard.
                    </p>
                </div>

                @if (session('status'))
                    <div class="mb-5 rounded-lg bg-green-50 border border-green-200 p-3 text-sm text-green-700">
                        {{ session('status') }}
                    </div>
                @endif

                <x-validation-errors class="mb-5" />

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    {{-- Email --}}
                    <div>
                        <x-label for="email" value="Email Address"
                            class="text-sm font-semibold text-slate-700"/>

                        <div class="mt-2">
                            <x-input
                                id="email"
                                type="email"
                                name="email"
                                :value="old('email')"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="name@example.com"
                                class="block w-full rounded-lg border-slate-300 py-3 text-sm focus:border-blue-700 focus:ring-blue-700"
                            />
                        </div>
                    </div>

                    {{-- Password --}}
                    <div class="mt-5">
                        <x-label for="password" value="Password"
                            class="text-sm font-semibold text-slate-700"/>

                        <div class="mt-2">
                            <x-input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Enter your password"
                                class="block w-full rounded-lg border-slate-300 py-3 text-sm focus:border-blue-700 focus:ring-blue-700"
                            />
                        </div>
                    </div>

                    {{-- Remember & Forgot Password --}}
                    <div class="flex items-center justify-between mt-5">

                        <label for="remember_me" class="flex items-center gap-2 cursor-pointer">
                            <x-checkbox id="remember_me" name="remember"/>
                            <span class="text-sm text-slate-600">
                                Remember me
                            </span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                                class="text-sm font-medium text-blue-700 hover:text-blue-900">
                                Forgot password?
                            </a>
                        @endif

                    </div>

                    {{-- Submit --}}
                    <button type="submit"
                        class="w-full mt-7 bg-blue-900 hover:bg-blue-800 text-white font-semibold py-3 rounded-lg shadow-md shadow-blue-900/20 transition duration-200">
                        Sign In
                    </button>

                </form>

                <div class="border-t border-slate-100 mt-8 pt-5 text-center">
                    <p class="text-xs text-slate-400">
                        Secure Business Management
                    </p>
                </div>

            </div>

            <p class="text-center text-xs text-slate-400 mt-6">
                © {{ date('Y') }} Electrical ERP. All rights reserved.
            </p>

        </div>
    </div>
</x-guest-layout>
