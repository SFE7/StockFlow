@extends('layouts.app')

@section('title', 'Create Account · StockFlow')
@section('page_title', 'Create Account')

@section('content')
    <div class="mx-auto max-w-md py-8">
        <section class="sf-card p-6 sm:p-8">
            <div class="text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-900 text-white dark:bg-white dark:text-slate-950">
                    <i data-lucide="user-plus" class="h-5 w-5"></i>
                </div>
                <h1 class="mt-4 text-xl font-bold text-slate-900 dark:text-white">Create your account</h1>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Start managing your inventory with StockFlow.</p>
            </div>

            <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
                @csrf
                <x-input label="Full Name" name="name" :value="old('name')" required autofocus />
                <x-input label="Email Address" name="email" type="email" :value="old('email')" required />
                <x-input label="Password" name="password" type="password" required />
                <x-input label="Confirm Password" name="password_confirmation" type="password" required />

                <x-button type="submit" variant="primary" class="w-full">Create Account</x-button>
            </form>

            <p class="mt-6 text-center text-xs text-slate-500 dark:text-slate-400">
                Already have an account?
                <a href="{{ route('login') }}" class="font-semibold text-slate-900 hover:underline dark:text-white">Sign in</a>
            </p>
        </section>
    </div>
@endsection
