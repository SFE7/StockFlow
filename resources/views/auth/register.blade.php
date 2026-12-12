@extends('layouts.guest')

@section('title', 'Sign up · StockFlow')

@section('content')
    <div class="mt-10">
        <h1 class="text-4xl font-bold tracking-tight text-white sm:text-[42px]">Create your free account</h1>
        <p class="mt-2.5 text-base text-slate-400">Start organizing your products today.</p>
    </div>

    <form method="POST" action="{{ route('register.store') }}" class="mt-8 space-y-5">
        @csrf

        <div>
            <label for="name" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Full name</label>
            <div class="relative">
                <i data-lucide="user" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500"></i>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Alex Morgan"
                    class="h-14 w-full rounded-2xl border border-white/12 bg-white/[0.04] pl-12 pr-4 text-sm text-white placeholder:text-slate-500 transition focus:border-[#983275] focus:bg-white/[0.07] focus:outline-none focus:ring-2 focus:ring-[#983275]/35"
                >
            </div>
            @error('name')
                <p class="mt-2 text-xs font-medium text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Email address</label>
            <div class="relative">
                <i data-lucide="mail" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500"></i>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                    placeholder="you@business.com"
                    class="h-14 w-full rounded-2xl border border-white/12 bg-white/[0.04] pl-12 pr-4 text-sm text-white placeholder:text-slate-500 transition focus:border-[#983275] focus:bg-white/[0.07] focus:outline-none focus:ring-2 focus:ring-[#983275]/35"
                >
            </div>
            @error('email')
                <p class="mt-2 text-xs font-medium text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Password</label>
            <div class="relative">
                <i data-lucide="lock" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500"></i>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="new-password"
                    placeholder="At least 8 characters"
                    class="h-14 w-full rounded-2xl border border-white/12 bg-white/[0.04] pl-12 pr-12 text-sm text-white placeholder:text-slate-500 transition focus:border-[#983275] focus:bg-white/[0.07] focus:outline-none focus:ring-2 focus:ring-[#983275]/35"
                >
                <button
                    type="button"
                    data-toggle-password="password"
                    aria-label="Show or hide password"
                    class="absolute right-3 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-xl text-slate-500 transition hover:bg-white/8 hover:text-white cursor-pointer"
                >
                    <i data-lucide="eye" class="h-4.5 w-4.5" data-eye-open></i>
                    <i data-lucide="eye-off" class="hidden h-4.5 w-4.5" data-eye-closed></i>
                </button>
            </div>
            @error('password')
                <p class="mt-2 text-xs font-medium text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Confirm password</label>
            <div class="relative">
                <i data-lucide="shield-check" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500"></i>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    required
                    autocomplete="new-password"
                    placeholder="Repeat your password"
                    class="h-14 w-full rounded-2xl border border-white/12 bg-white/[0.04] pl-12 pr-12 text-sm text-white placeholder:text-slate-500 transition focus:border-[#983275] focus:bg-white/[0.07] focus:outline-none focus:ring-2 focus:ring-[#983275]/35"
                >
                <button
                    type="button"
                    data-toggle-password="password_confirmation"
                    aria-label="Show or hide confirm password"
                    class="absolute right-3 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-xl text-slate-500 transition hover:bg-white/8 hover:text-white cursor-pointer"
                >
                    <i data-lucide="eye" class="h-4.5 w-4.5" data-eye-open></i>
                    <i data-lucide="eye-off" class="hidden h-4.5 w-4.5" data-eye-closed></i>
                </button>
            </div>
        </div>

        <button type="submit" class="sf-btn-glow h-14 w-full rounded-full text-sm font-semibold cursor-pointer">
            Create free account
        </button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-400">
        Already have an account?
        <a href="{{ route('login') }}" class="font-semibold text-[#f0b4db] transition hover:text-white hover:underline">
            Log in
        </a>
    </p>
@endsection
