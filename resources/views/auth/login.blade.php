@extends('layouts.guest')

@section('title', 'Log in · StockFlow')

@section('content')
    <div class="mt-10">
        <h1 class="text-4xl font-bold tracking-tight text-[#0F172A] sm:text-[42px] dark:text-white">Welcome back</h1>
        <p class="mt-2.5 text-base text-slate-600 dark:text-slate-400">Log in to see what's in stock.</p>
    </div>

    <form method="POST" action="{{ route('login.attempt') }}" class="mt-8 space-y-5">
        @csrf

        <div>
            <label for="email" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-400">Email address</label>
            <div class="relative">
                <i data-lucide="mail" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400 dark:text-slate-500"></i>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="you@business.com"
                    class="h-14 w-full rounded-2xl border border-slate-200 bg-white pl-12 pr-4 text-sm text-[#0F172A] placeholder:text-slate-400 shadow-xs transition focus:border-[#983275] focus:outline-none focus:ring-2 focus:ring-[#983275]/25 dark:border-white/12 dark:bg-white/[0.04] dark:text-white dark:placeholder:text-slate-500 dark:shadow-none dark:focus:bg-white/[0.07] dark:focus:ring-[#983275]/35"
                >
            </div>
            @error('email')
                <p class="mt-2 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-400">Password</label>
            <div class="relative">
                <i data-lucide="lock" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400 dark:text-slate-500"></i>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    placeholder="Enter your password"
                    class="h-14 w-full rounded-2xl border border-slate-200 bg-white pl-12 pr-12 text-sm text-[#0F172A] placeholder:text-slate-400 shadow-xs transition focus:border-[#983275] focus:outline-none focus:ring-2 focus:ring-[#983275]/25 dark:border-white/12 dark:bg-white/[0.04] dark:text-white dark:placeholder:text-slate-500 dark:shadow-none dark:focus:bg-white/[0.07] dark:focus:ring-[#983275]/35"
                >
                <button
                    type="button"
                    data-toggle-password="password"
                    aria-label="Show or hide password"
                    class="absolute right-3 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-xl text-slate-400 transition hover:bg-slate-900/5 hover:text-slate-700 dark:text-slate-500 dark:hover:bg-white/8 dark:hover:text-white cursor-pointer"
                >
                    <i data-lucide="eye" class="h-4.5 w-4.5" data-eye-open></i>
                    <i data-lucide="eye-off" class="hidden h-4.5 w-4.5" data-eye-closed></i>
                </button>
            </div>
            @error('password')
                <p class="mt-2 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex items-center gap-2.5 text-sm text-slate-600 dark:text-slate-400 cursor-pointer">
            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 bg-white text-[#983275] focus:ring-[#983275]/40 dark:border-white/20 dark:bg-white/5">
            <span>Keep me signed in</span>
        </label>

        <button type="submit" class="sf-btn-glow h-14 w-full rounded-full text-sm font-semibold cursor-pointer">
            Log in
        </button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-600 dark:text-slate-400">
        Don't have an account?
        <a href="{{ route('register') }}" class="font-semibold text-[#811d5e] transition hover:underline dark:text-[#f0b4db] dark:hover:text-white">
            Create your free account
        </a>
    </p>
@endsection
