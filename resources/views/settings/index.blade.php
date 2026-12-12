@extends('layouts.app')

@section('title', __('app.settings.title'))
@section('page_title', __('app.nav.settings'))

@php
    $breadcrumbs = [
        ['label' => __('app.nav.dashboard'), 'url' => route('dashboard')],
        ['label' => __('app.nav.settings')],
    ];
@endphp

@section('content')
    <x-page-header
        :eyebrow="__('app.settings.eyebrow')"
        :title="__('app.settings.heading')"
        :description="__('app.settings.sub')"
    />

    <div class="grid gap-6 lg:grid-cols-12">
        <div class="space-y-6 lg:col-span-8">
            <section id="appearance" class="sf-card p-6">
                <h2 class="text-base font-semibold text-slate-900 dark:text-white">{{ __('app.settings.appearance') }}</h2>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ __('app.settings.appearance_sub') }}</p>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <button
                        type="button"
                        data-theme-choice="light"
                        onclick="window.setStockFlowTheme('light')"
                        class="sf-card flex items-start gap-3.5 p-4 text-start transition hover:border-slate-300 cursor-pointer"
                    >
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-900">
                            <i data-lucide="sun" class="h-5 w-5"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ __('app.settings.light_theme') }}</p>
                            <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">{{ __('app.settings.light_desc') }}</p>
                        </div>
                    </button>

                    <button
                        type="button"
                        data-theme-choice="dark"
                        onclick="window.setStockFlowTheme('dark')"
                        class="sf-card flex items-start gap-3.5 p-4 text-start transition hover:border-slate-300 dark:hover:border-white/25 cursor-pointer"
                    >
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-900 text-white">
                            <i data-lucide="moon" class="h-5 w-5"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ __('app.settings.dark_theme') }}</p>
                            <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">{{ __('app.settings.dark_desc') }}</p>
                        </div>
                    </button>
                </div>
            </section>

            <section id="profile" class="sf-card p-6">
                <h2 class="text-base font-semibold text-slate-900 dark:text-white">{{ __('app.settings.profile_heading') }}</h2>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ __('app.settings.profile_sub') }}</p>

                @if ($user)
                    <form method="POST" action="{{ route('settings.profile.update') }}" enctype="multipart/form-data" class="mt-5 space-y-5">
                        @csrf
                        @method('PUT')

                        <div class="flex flex-wrap items-center gap-4">
                            @if ($user->avatarUrl())
                                <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="h-16 w-16 rounded-2xl object-cover shadow-sm">
                            @else
                                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-900 text-lg font-bold text-white dark:bg-white dark:text-slate-950">
                                    {{ $user->initials() }}
                                </div>
                            @endif

                            <div class="flex-1 min-w-48">
                                <label for="avatar" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-400">
                                    {{ __('app.settings.profile_picture') }}
                                </label>
                                <input id="avatar" name="avatar" type="file" accept="image/png,image/jpeg,image/webp" class="mt-1.5 block w-full text-xs text-slate-500 file:me-3 file:rounded-xl file:border-0 file:bg-slate-900/8 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-slate-700 hover:file:bg-slate-900/15 dark:text-slate-400 dark:file:bg-white/10 dark:file:text-slate-200">
                                <p class="mt-1 text-[11px] text-slate-400">{{ __('app.settings.avatar_hint') }}</p>
                                @error('avatar') <p class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <x-input :label="__('app.auth.full_name')" name="name" :value="old('name', $user->name)" required />
                            <x-input :label="__('app.auth.email')" name="email" type="email" :value="old('email', $user->email)" required />
                        </div>

                        <div class="flex flex-wrap items-center gap-3 pt-1">
                            <x-button type="submit" variant="primary">{{ __('app.settings.save_profile') }}</x-button>
                        </div>
                    </form>

                    @if ($user->avatarUrl())
                        <form method="POST" action="{{ route('settings.profile.avatar.remove') }}" class="mt-3">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline dark:text-rose-400 cursor-pointer">
                                {{ __('app.settings.remove_avatar') }}
                            </button>
                        </form>
                    @endif
                @endif
            </section>

            @if ($user)
                <section id="account" class="sf-card p-6">
                    <h2 class="text-base font-semibold text-slate-900 dark:text-white">{{ __('app.settings.security_heading') }}</h2>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ __('app.settings.security_sub') }}</p>

                    <form method="POST" action="{{ route('settings.password.update') }}" class="mt-5 space-y-4">
                        @csrf
                        @method('PUT')
                        <x-input :label="__('app.settings.current_password')" name="current_password" type="password" required />
                        <div class="grid gap-4 sm:grid-cols-2">
                            <x-input :label="__('app.settings.new_password')" name="password" type="password" required />
                            <x-input :label="__('app.settings.confirm_password')" name="password_confirmation" type="password" required />
                        </div>
                        <x-button type="submit" variant="secondary">{{ __('app.settings.update_password') }}</x-button>
                    </form>
                </section>
            @endif
        </div>

        <div class="space-y-6 lg:col-span-4">
            <section class="sf-card p-6">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ __('app.nav.subscription') }}</span>
                    <span class="rounded-full bg-slate-900/8 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-slate-900 dark:bg-white/12 dark:text-white">
                        {{ __('app.common.free_plan') }}
                    </span>
                </div>
                <h3 class="mt-3 text-lg font-bold text-slate-900 dark:text-white">{{ __('app.common.free') }}</h3>
                <p class="mt-1 text-xs leading-relaxed text-slate-500 dark:text-slate-400">{{ __('app.landing.pricing_free_desc') }}</p>

                <ul class="mt-4 space-y-2 text-xs text-slate-600 dark:text-slate-300">
                    @foreach (__('app.landing.pricing_free_features') as $feature)
                        <li class="flex items-center gap-2">
                            <i data-lucide="check" class="h-3.5 w-3.5 shrink-0 text-emerald-500"></i>
                            <span>{{ $feature }}</span>
                        </li>
                    @endforeach
                </ul>

                <div class="mt-5 border-t border-slate-200/70 pt-4 dark:border-white/10">
                    <x-button variant="secondary" class="w-full" :href="route('subscription.index')">
                        {{ __('app.settings.view_pro') }}
                    </x-button>
                </div>
            </section>

            <section class="sf-card p-6">
                <h3 class="text-base font-semibold text-slate-900 dark:text-white">{{ __('app.onboarding.replay_heading') }}</h3>
                <p class="mt-1 text-xs leading-relaxed text-slate-500 dark:text-slate-400">{{ __('app.onboarding.replay_sub') }}</p>
                <form method="POST" action="{{ route('onboarding.replay') }}" class="mt-4">
                    @csrf
                    <x-button type="submit" variant="secondary" class="w-full">
                        <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
                        <span>{{ __('app.onboarding.replay_btn') }}</span>
                    </x-button>
                </form>
            </section>
        </div>
    </div>
@endsection
