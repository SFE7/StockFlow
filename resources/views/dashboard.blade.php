@extends('layouts.app')

@section('title', __('app.dashboard.title'))
@section('page_title', __('app.nav.dashboard'))

@section('content')
    <x-page-header
        :eyebrow="__('app.dashboard.eyebrow')"
        :title="__('app.dashboard.heading')"
        :description="__('app.dashboard.sub')"
    >
        <x-slot:actions>
            <x-button variant="secondary" size="sm" :href="route('movements.index')">
                <i data-lucide="arrow-left-right" class="h-4 w-4"></i>
                <span>{{ __('app.nav.stock_movements') }}</span>
            </x-button>
            <x-button variant="primary" size="sm" :href="route('products.create')" data-tour="add-product">
                <i data-lucide="plus" class="h-4 w-4"></i>
                <span>{{ __('app.dashboard.add_product') }}</span>
            </x-button>
        </x-slot:actions>
    </x-page-header>

    {{-- 4 Main Statistics Cards --}}
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card
            :label="__('app.dashboard.total_products')"
            :value="number_format((int) $totals->total_products)"
            icon="package"
            accent="slate"
            :subtext="__('app.dashboard.catalog_value', ['value' => '$'.number_format((float) $totals->inventory_value, 2)])"
            :href="route('products.index')"
        />
        <x-stat-card
            :label="__('app.dashboard.total_stock_units')"
            :value="number_format((int) $totals->total_stock_units)"
            icon="boxes"
            accent="emerald"
            :subtext="__('app.dashboard.units_across_skus')"
            :href="route('reports.index')"
        />
        <x-stat-card
            :label="__('app.dashboard.low_stock_products')"
            :value="number_format($lowStockCount)"
            icon="alert-triangle"
            accent="amber"
            :subtext="__('app.dashboard.at_or_below')"
            :href="route('products.index', ['status' => 'low_stock'])"
        />
        <x-stat-card
            :label="__('app.dashboard.out_of_stock_products')"
            :value="number_format($outOfStockCount)"
            icon="package-x"
            accent="rose"
            :subtext="__('app.dashboard.requires_restocking')"
            :href="route('products.index', ['status' => 'out_of_stock'])"
        />
    </section>

    {{-- Quick Actions --}}
    <section class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <a href="{{ route('products.create') }}" class="sf-card sf-card-hover flex items-center gap-3.5 p-4">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-900 text-white dark:bg-white dark:text-slate-950">
                <i data-lucide="plus-circle" class="h-5 w-5"></i>
            </div>
            <div class="min-w-0">
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ __('app.dashboard.add_product') }}</p>
                <p class="truncate text-xs text-slate-500 dark:text-slate-400">{{ __('app.dashboard.quick_add_sub') }}</p>
            </div>
        </a>

        <a href="{{ route('movements.index', ['preset' => 'entry']) }}" class="sf-card sf-card-hover flex items-center gap-3.5 p-4">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-500/15 text-emerald-600 dark:text-emerald-400">
                <i data-lucide="arrow-down-left" class="h-5 w-5"></i>
            </div>
            <div class="min-w-0">
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ __('app.dashboard.quick_entry') }}</p>
                <p class="truncate text-xs text-slate-500 dark:text-slate-400">{{ __('app.dashboard.quick_entry_sub') }}</p>
            </div>
        </a>

        <a href="{{ route('movements.index', ['preset' => 'exit']) }}" class="sf-card sf-card-hover flex items-center gap-3.5 p-4">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-rose-500/15 text-rose-600 dark:text-rose-400">
                <i data-lucide="arrow-up-right" class="h-5 w-5"></i>
            </div>
            <div class="min-w-0">
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ __('app.dashboard.quick_exit') }}</p>
                <p class="truncate text-xs text-slate-500 dark:text-slate-400">{{ __('app.dashboard.quick_exit_sub') }}</p>
            </div>
        </a>

        <a href="{{ route('products.index') }}" class="sf-card sf-card-hover flex items-center gap-3.5 p-4">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-900/8 text-slate-700 dark:bg-white/10 dark:text-slate-200">
                <i data-lucide="list-filter" class="h-5 w-5"></i>
            </div>
            <div class="min-w-0">
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ __('app.dashboard.quick_inventory') }}</p>
                <p class="truncate text-xs text-slate-500 dark:text-slate-400">{{ __('app.dashboard.quick_inventory_sub') }}</p>
            </div>
        </a>
    </section>

    {{-- Analytics Charts --}}
    <section class="mt-6 grid gap-6 lg:grid-cols-12">
        <div class="sf-card p-5 lg:col-span-5" data-tour="stock-chart">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-slate-900 dark:text-white">{{ __('app.dashboard.distribution_title') }}</h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">{{ __('app.dashboard.distribution_sub') }}</p>
                </div>
                <span class="rounded-full bg-slate-900/5 px-2.5 py-1 text-xs font-semibold tabular-nums text-slate-600 dark:bg-white/10 dark:text-slate-300">
                    {{ __('app.dashboard.skus_badge', ['count' => number_format((int) $totals->total_products)]) }}
                </span>
            </div>

            <div class="mt-5 grid items-center gap-5 sm:grid-cols-2">
                <div class="relative mx-auto h-44 w-44">
                    <canvas id="sf-distribution-chart" data-chart='@json($distributionChart)'></canvas>
                    <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-2xl font-bold tabular-nums text-slate-900 dark:text-white">{{ number_format((int) $totals->total_products) }}</span>
                        <span class="text-[11px] font-medium text-slate-500 dark:text-slate-400">{{ __('app.common.products') }}</span>
                    </div>
                </div>

                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="flex items-center gap-2 text-slate-600 dark:text-slate-300">
                            <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                            {{ __('app.common.in_stock') }}
                        </span>
                        <span class="font-semibold tabular-nums text-slate-900 dark:text-white">{{ number_format($inStockCount) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="flex items-center gap-2 text-slate-600 dark:text-slate-300">
                            <span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span>
                            {{ __('app.common.low_stock') }}
                        </span>
                        <span class="font-semibold tabular-nums text-slate-900 dark:text-white">{{ number_format($lowStockOnlyCount) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="flex items-center gap-2 text-slate-600 dark:text-slate-300">
                            <span class="h-2.5 w-2.5 rounded-full bg-rose-500"></span>
                            {{ __('app.common.out_of_stock') }}
                        </span>
                        <span class="font-semibold tabular-nums text-slate-900 dark:text-white">{{ number_format($outOfStockCount) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="sf-card p-5 lg:col-span-7">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-slate-900 dark:text-white">{{ __('app.dashboard.movements_title') }}</h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">{{ __('app.dashboard.movements_sub') }}</p>
                </div>
                <a href="{{ route('movements.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">
                    {{ __('app.dashboard.full_ledger') }}
                </a>
            </div>
            <div class="mt-4 h-52">
                <canvas id="sf-timeline-chart" data-chart='@json($movementTimeline)'></canvas>
            </div>
        </div>
    </section>

    {{-- Recent Movements & Low-stock Alerts --}}
    <section class="mt-6 grid gap-6 lg:grid-cols-12">
        <div class="sf-card overflow-hidden lg:col-span-7">
            <div class="flex items-center justify-between border-b border-slate-200/70 px-5 py-4 dark:border-white/10">
                <div>
                    <h2 class="text-base font-semibold text-slate-900 dark:text-white">{{ __('app.dashboard.recent_movements') }}</h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">{{ __('app.dashboard.recent_movements_sub') }}</p>
                </div>
                <a href="{{ route('movements.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">
                    {{ __('app.common.view_all') }}
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200/60 text-sm dark:divide-white/10">
                    <thead class="bg-slate-900/[0.02] text-start text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:bg-white/[0.02] dark:text-slate-400">
                        <tr>
                            <th class="px-5 py-3 text-start">{{ __('app.common.product') }}</th>
                            <th class="px-4 py-3 text-start">{{ __('app.movements.movement_type') }}</th>
                            <th class="px-4 py-3 text-end">{{ __('app.common.quantity') }}</th>
                            <th class="px-4 py-3 text-start">{{ __('app.common.date') }}</th>
                            <th class="px-5 py-3 text-start">{{ __('app.common.description') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/60 dark:divide-white/10">
                        @forelse ($recentMovements as $movement)
                            <tr class="transition hover:bg-slate-900/[0.02] dark:hover:bg-white/[0.03]">
                                <td class="px-5 py-3.5">
                                    <a href="{{ route('products.movements.index', $movement->product) }}" class="font-medium text-slate-900 hover:underline dark:text-white">
                                        {{ $movement->product->name }}
                                    </a>
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <x-status-badge :status="$movement->type" />
                                </td>
                                <td class="px-4 py-3.5 text-end font-semibold tabular-nums {{ $movement->type === \App\Models\StockMovement::TYPE_ENTRY ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                    {{ $movement->type === \App\Models\StockMovement::TYPE_ENTRY ? '+' : '−' }}{{ number_format($movement->quantity) }}
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap text-xs text-slate-500 dark:text-slate-400">
                                    {{ $movement->created_at->translatedFormat('M j, H:i') }}
                                </td>
                                <td class="max-w-44 truncate px-5 py-3.5 text-xs text-slate-500 dark:text-slate-400" title="{{ $movement->description }}">
                                    {{ $movement->description ?: '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <x-empty-state
                                        icon="arrow-left-right"
                                        :title="__('app.dashboard.no_movements_title')"
                                        :description="__('app.dashboard.no_movements_desc')"
                                    />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="sf-card overflow-hidden lg:col-span-5" data-tour="low-stock-alerts">
            <div class="flex items-center justify-between border-b border-slate-200/70 px-5 py-4 dark:border-white/10">
                <div>
                    <h2 class="text-base font-semibold text-slate-900 dark:text-white">{{ __('app.dashboard.low_stock_alerts') }}</h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">{{ __('app.dashboard.low_stock_alerts_sub') }}</p>
                </div>
                <a href="{{ route('products.index', ['status' => 'low_stock']) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">
                    {{ __('app.dashboard.all_alerts') }}
                </a>
            </div>

            <div class="divide-y divide-slate-200/60 dark:divide-white/10">
                @forelse ($lowStockProducts as $product)
                    <a href="{{ route('products.movements.index', $product) }}" class="flex items-center justify-between gap-3 px-5 py-3.5 transition hover:bg-slate-900/[0.025] dark:hover:bg-white/[0.04]">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $product->name }}</p>
                            <p class="truncate text-xs text-slate-500 dark:text-slate-400">
                                SKU {{ $product->sku }} · {{ $product->category->name }}
                            </p>
                        </div>
                        <div class="flex shrink-0 items-center gap-2.5">
                            <span class="text-xs font-semibold tabular-nums {{ $product->quantity <= 0 ? 'text-rose-600 dark:text-rose-400' : 'text-amber-600 dark:text-amber-400' }}">
                                {{ number_format($product->quantity) }} / {{ number_format($product->min_stock) }}
                            </span>
                            <i data-lucide="chevron-right" class="sf-rtl-flip h-4 w-4 text-slate-400"></i>
                        </div>
                    </a>
                @empty
                    <x-empty-state
                        icon="check-circle-2"
                        :title="__('app.dashboard.healthy_title')"
                        :description="__('app.dashboard.healthy_desc')"
                    />
                @endforelse
            </div>
        </div>
    </section>

    <x-onboarding />
@endsection
