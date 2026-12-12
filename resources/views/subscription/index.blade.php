@extends('layouts.app')

@section('title', 'Subscription · StockFlow')
@section('page_title', 'Subscription & Plans')

@php
    $breadcrumbs = [
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Settings', 'url' => route('settings.index')],
        ['label' => 'Subscription'],
    ];
    $free = $plans['free'];
    $pro = $plans['pro'];
@endphp

@section('content')
    <x-page-header
        eyebrow="Plans"
        title="StockFlow Subscription"
        description="You are currently on the Free Plan. All core inventory features are included."
    />

    <div class="grid gap-6 lg:grid-cols-2">
        {{-- Free Plan --}}
        <section class="sf-card flex flex-col justify-between p-6">
            <div>
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white">{{ $free['name'] }}</h2>
                    <span class="rounded-full bg-emerald-500/15 px-3 py-1 text-xs font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-300">
                        {{ $free['badge'] }} · ACTIVE
                    </span>
                </div>
                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">{{ $free['description'] }}</p>

                <div class="mt-6 flex items-baseline gap-1.5">
                    <span class="text-4xl font-bold tracking-tight text-slate-900 dark:text-white">{{ $free['price'] }}</span>
                    <span class="text-sm text-slate-500 dark:text-slate-400">/ {{ $free['period'] }}</span>
                </div>

                <ul class="mt-6 space-y-3 text-sm text-slate-700 dark:text-slate-300">
                    @foreach ($free['features'] as $feature)
                        <li class="flex items-center gap-2.5">
                            <i data-lucide="check-circle-2" class="h-4 w-4 shrink-0 text-emerald-500"></i>
                            <span>{{ $feature }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="mt-8 border-t border-slate-200/70 pt-5 dark:border-white/10">
                <x-button variant="secondary" class="w-full" disabled>Current Active Plan</x-button>
            </div>
        </section>

        {{-- Pro Plan (Coming Soon) --}}
        <section class="sf-card relative flex flex-col justify-between p-6">
            <div>
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white">{{ $pro['name'] }}</h2>
                    <span class="rounded-full bg-amber-500/15 px-3 py-1 text-xs font-bold uppercase tracking-wider text-amber-700 dark:text-amber-300">
                        {{ $pro['badge'] }}
                    </span>
                </div>
                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">{{ $pro['description'] }}</p>

                <div class="mt-6 flex items-baseline gap-1.5">
                    <span class="text-4xl font-bold tracking-tight text-slate-900 dark:text-white">{{ $pro['price'] }}</span>
                    <span class="text-sm text-slate-500 dark:text-slate-400">/ {{ $pro['period'] }}</span>
                </div>

                <ul class="mt-6 space-y-3 text-sm text-slate-700 dark:text-slate-300">
                    @foreach ($pro['features'] as $feature)
                        <li class="flex items-center gap-2.5">
                            <i data-lucide="sparkles" class="h-4 w-4 shrink-0 text-amber-500"></i>
                            <span>{{ $feature }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="mt-8 border-t border-slate-200/70 pt-5 dark:border-white/10">
                <x-button variant="primary" class="w-full" disabled title="Pro Plan billing is coming soon">
                    Upgrade to Pro · Coming Soon
                </x-button>
            </div>
        </section>
    </div>
@endsection
