@extends('layouts.guest')

@section('title', __('app.auth.register_title'))

@section('content')
    <div class="mt-10">
        <h1 class="text-4xl font-bold tracking-tight text-[#0F172A] sm:text-[42px] dark:text-white">{{ __('app.auth.register_heading') }}</h1>
        <p class="mt-2.5 text-base text-slate-600 dark:text-slate-400">{{ __('app.auth.register_sub') }}</p>
    </div>

    <form method="POST" action="{{ route('register.store') }}" class="mt-8 space-y-5">
        @csrf

        <div>
            <label for="name" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-400">{{ __('app.auth.full_name') }}</label>
            <div class="relative">
                <i data-lucide="user" class="pointer-events-none absolute start-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400 dark:text-slate-500"></i>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="{{ __('app.auth.name_placeholder') }}"
                    class="h-14 w-full rounded-2xl border border-slate-200 bg-white ps-12 pe-4 text-sm text-[#0F172A] placeholder:text-slate-400 shadow-xs transition focus:border-[#983275] focus:outline-none focus:ring-2 focus:ring-[#983275]/25 dark:border-white/12 dark:bg-white/[0.04] dark:text-white dark:placeholder:text-slate-500 dark:shadow-none dark:focus:bg-white/[0.07] dark:focus:ring-[#983275]/35"
                >
            </div>
            @error('name')
                <p class="mt-2 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-400">{{ __('app.auth.email') }}</label>
            <div class="relative">
                <i data-lucide="mail" class="pointer-events-none absolute start-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400 dark:text-slate-500"></i>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                    placeholder="{{ __('app.auth.email_placeholder') }}"
                    class="h-14 w-full rounded-2xl border border-slate-200 bg-white ps-12 pe-4 text-sm text-[#0F172A] placeholder:text-slate-400 shadow-xs transition focus:border-[#983275] focus:outline-none focus:ring-2 focus:ring-[#983275]/25 dark:border-white/12 dark:bg-white/[0.04] dark:text-white dark:placeholder:text-slate-500 dark:shadow-none dark:focus:bg-white/[0.07] dark:focus:ring-[#983275]/35"
                >
            </div>
            @error('email')
                <p class="mt-2 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-400">{{ __('app.auth.password') }}</label>
            <div class="relative">
                <i data-lucide="lock" class="pointer-events-none absolute start-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400 dark:text-slate-500"></i>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="new-password"
                    placeholder="{{ __('app.auth.password_new_placeholder') }}"
                    class="h-14 w-full rounded-2xl border border-slate-200 bg-white ps-12 pe-12 text-sm text-[#0F172A] placeholder:text-slate-400 shadow-xs transition focus:border-[#983275] focus:outline-none focus:ring-2 focus:ring-[#983275]/25 dark:border-white/12 dark:bg-white/[0.04] dark:text-white dark:placeholder:text-slate-500 dark:shadow-none dark:focus:bg-white/[0.07] dark:focus:ring-[#983275]/35"
                >
                <button
                    type="button"
                    data-toggle-password="password"
                    aria-label="{{ __('app.auth.show_hide_password') }}"
                    class="absolute end-3 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-xl text-slate-400 transition hover:bg-slate-900/5 hover:text-slate-700 dark:text-slate-500 dark:hover:bg-white/8 dark:hover:text-white cursor-pointer"
                >
                    <i data-lucide="eye" class="h-4.5 w-4.5" data-eye-open></i>
                    <i data-lucide="eye-off" class="hidden h-4.5 w-4.5" data-eye-closed></i>
                </button>
            </div>
            @error('password')
                <p class="mt-2 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-400">{{ __('app.auth.password_confirm') }}</label>
            <div class="relative">
                <i data-lucide="shield-check" class="pointer-events-none absolute start-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400 dark:text-slate-500"></i>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    required
                    autocomplete="new-password"
                    placeholder="{{ __('app.auth.password_confirm_placeholder') }}"
                    class="h-14 w-full rounded-2xl border border-slate-200 bg-white ps-12 pe-12 text-sm text-[#0F172A] placeholder:text-slate-400 shadow-xs transition focus:border-[#983275] focus:outline-none focus:ring-2 focus:ring-[#983275]/25 dark:border-white/12 dark:bg-white/[0.04] dark:text-white dark:placeholder:text-slate-500 dark:shadow-none dark:focus:bg-white/[0.07] dark:focus:ring-[#983275]/35"
                >
                <button
                    type="button"
                    data-toggle-password="password_confirmation"
                    aria-label="{{ __('app.auth.show_hide_password') }}"
                    class="absolute end-3 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-xl text-slate-400 transition hover:bg-slate-900/5 hover:text-slate-700 dark:text-slate-500 dark:hover:bg-white/8 dark:hover:text-white cursor-pointer"
                >
                    <i data-lucide="eye" class="h-4.5 w-4.5" data-eye-open></i>
                    <i data-lucide="eye-off" class="hidden h-4.5 w-4.5" data-eye-closed></i>
                </button>
            </div>
        </div>

        <button type="submit" class="sf-btn-glow h-14 w-full rounded-full text-sm font-semibold cursor-pointer">
            {{ __('app.auth.register_btn') }}
        </button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-600 dark:text-slate-400">
        {{ __('app.auth.have_account') }}
        <a href="{{ route('login') }}" class="font-semibold text-[#811d5e] transition hover:underline dark:text-[#f0b4db] dark:hover:text-white">
            {{ __('app.auth.login_link') }}
        </a>
    </p>
@endsection
