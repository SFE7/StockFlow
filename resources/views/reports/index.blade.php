@extends('layouts.app')

@section('title', __('app.reports.title'))
@section('page_title', __('app.nav.reports'))

@php
    $breadcrumbs = [
        ['label' => __('app.nav.dashboard'), 'url' => route('dashboard')],
        ['label' => __('app.nav.reports')],
    ];
@endphp

@section('content')
    <x-page-header
        :eyebrow="__('app.reports.eyebrow')"
        :title="__('app.reports.heading')"
        :description="__('app.reports.sub')"
    >
        <x-slot:actions>
            <x-button variant="primary" size="sm" :href="route('reports.export.inventory')">
                <i data-lucide="download" class="h-4 w-4"></i>
                <span>{{ __('app.reports.export_csv') }}</span>
            </x-button>
        </x-slot:actions>
    </x-page-header>

    <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card
            :label="__('app.reports.catalog_valuation')"
            :value="'$'.number_format((float) ($summary->total_value ?? 0), 2)"
            icon="dollar-sign"
            accent="emerald"
            :subtext="__('app.reports.valuation_sub')"
        />
        <x-stat-card
            :label="__('app.reports.total_units')"
            :value="number_format((int) ($summary->total_units ?? 0))"
            icon="boxes"
            accent="slate"
            :subtext="__('app.reports.total_skus', ['count' => number_format((int) ($summary->total_products ?? 0))])"
        />
        <x-stat-card
            :label="__('app.reports.total_in')"
            :value="number_format((int) ($movementSummary->total_in ?? 0))"
            icon="arrow-down-left"
            accent="emerald"
            :subtext="__('app.reports.total_in_sub')"
        />
        <x-stat-card
            :label="__('app.reports.total_out')"
            :value="number_format((int) ($movementSummary->total_out ?? 0))"
            icon="arrow-up-right"
            accent="rose"
            :subtext="__('app.reports.total_out_sub')"
        />
    </section>

    <section class="sf-card mt-6 overflow-hidden">
        <div class="border-b border-slate-200/70 px-5 py-4 dark:border-white/10">
            <h2 class="text-base font-semibold text-slate-900 dark:text-white">{{ __('app.reports.by_category') }}</h2>
            <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">{{ __('app.reports.by_category_sub') }}</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200/60 text-sm dark:divide-white/10">
                <thead class="bg-slate-900/[0.02] text-start text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:bg-white/[0.02] dark:text-slate-400">
                    <tr>
                        <th class="px-5 py-3.5 text-start">{{ __('app.common.category') }}</th>
                        <th class="px-4 py-3.5 text-end">{{ __('app.common.products') }}</th>
                        <th class="px-4 py-3.5 text-end">{{ __('app.categories.total_units') }}</th>
                        <th class="px-5 py-3.5 text-end">{{ __('app.reports.col_value') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/60 dark:divide-white/10">
                    @forelse ($categoryBreakdown as $row)
                        <tr class="transition hover:bg-slate-900/[0.02] dark:hover:bg-white/[0.03]">
                            <td class="px-5 py-3.5 font-semibold text-slate-900 dark:text-white">
                                <a href="{{ route('products.index', ['category' => $row->name]) }}" class="hover:underline">{{ $row->name }}</a>
                            </td>
                            <td class="px-4 py-3.5 text-end tabular-nums text-slate-600 dark:text-slate-300">{{ number_format($row->products_count) }}</td>
                            <td class="px-4 py-3.5 text-end tabular-nums text-slate-600 dark:text-slate-300">{{ number_format((int) $row->total_units) }}</td>
                            <td class="px-5 py-3.5 text-end font-semibold tabular-nums text-slate-900 dark:text-white">${{ number_format((float) $row->total_value, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <x-empty-state icon="bar-chart-3" :title="__('app.reports.empty_title')" :description="__('app.reports.empty_desc')" />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
