@extends('layouts.app')

@section('title', 'Sign In · StockFlow')
@section('page_title', 'Sign In')

@section('content')
    <div class="mx-auto max-w-md py-8">
        <section class="sf-card p-6 sm:p-8">
            <div class="text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-900 text-white dark:bg-white dark:text-slate-950">
                    <i data-lucide="layers" class="h-5 w-5"></i>
                </div>
                <h1 class="mt-4 text-xl font-bold text-slate-900 dark:text-white">Sign in to StockFlow</h1>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Access your profile, avatar, and workspace settings.</p>
            </div>

            <form method="POST" action="{{ route('login.attempt') }}" class="mt-6 space-y-4">
                @csrf
                <x-input label="Email Address" name="email" type="email" :value="old('email')" required autofocus />
                <x-input label="Password" name="password" type="password" required />

                <label class="flex items-center gap-2 text-xs text-slate-600 dark:text-slate-300">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 dark:border-white/20">
                    <span>Keep me signed in</span>
                </label>

                <x-button type="submit" variant="primary" class="w-full">Sign In</x-button>
            </form>

            <p class="mt-6 text-center text-xs text-slate-500 dark:text-slate-400">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-semibold text-slate-900 hover:underline dark:text-white">Create one</a>
            </p>
        </section>
    </div>
@endsection
