@extends('layouts.app')

@section('title', __('app.subscription.title'))
@section('page_title', __('app.nav.subscription'))

@php
    $breadcrumbs = [
        ['label' => __('app.nav.dashboard'), 'url' => route('dashboard')],
        ['label' => __('app.nav.settings'), 'url' => route('settings.index')],
        ['label' => __('app.nav.subscription')],
    ];
    $free = $plans['free'];
    $pro = $plans['pro'];
@endphp

@section('content')
    <x-page-header
        :eyebrow="__('app.subscription.eyebrow')"
        :title="__('app.subscription.heading')"
        :description="__('app.subscription.sub')"
    />

    <div class="grid gap-6 lg:grid-cols-2">
        <section class="sf-card flex flex-col justify-between p-6">
            <div>
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white">{{ __('app.common.free') }}</h2>
                    <span class="rounded-full bg-emerald-500/15 px-3 py-1 text-xs font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-300">
                        {{ __('app.subscription.active_badge') }}
                    </span>
                </div>
                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">{{ __('app.landing.pricing_free_desc') }}</p>

                <ul class="mt-6 space-y-3 text-sm text-slate-700 dark:text-slate-300">
                    @foreach (__('app.landing.pricing_free_features') as $feature)
                        <li class="flex items-center gap-2.5">
                            <i data-lucide="check-circle-2" class="h-4 w-4 shrink-0 text-emerald-500"></i>
                            <span>{{ $feature }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="mt-8 border-t border-slate-200/70 pt-5 dark:border-white/10">
                <x-button variant="secondary" class="w-full" disabled>{{ __('app.subscription.current_btn') }}</x-button>
            </div>
        </section>

        <section class="sf-card relative flex flex-col justify-between p-6">
            <div>
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white">PRO</h2>
                    <span class="rounded-full bg-amber-500/15 px-3 py-1 text-xs font-bold uppercase tracking-wider text-amber-700 dark:text-amber-300">
                        {{ __('app.common.coming_soon') }}
                    </span>
                </div>
                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">{{ __('app.landing.pricing_pro_desc') }}</p>

                <ul class="mt-6 space-y-3 text-sm text-slate-700 dark:text-slate-300">
                    @foreach (__('app.landing.pricing_pro_features') as $feature)
                        <li class="flex items-center gap-2.5">
                            <i data-lucide="sparkles" class="h-4 w-4 shrink-0 text-amber-500"></i>
                            <span>{{ $feature }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="mt-8 border-t border-slate-200/70 pt-5 dark:border-white/10">
                <x-button variant="primary" class="w-full" disabled>{{ __('app.subscription.upgrade_btn') }}</x-button>
            </div>
        </section>
    </div>
@endsection
