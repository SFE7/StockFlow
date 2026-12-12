@extends('layouts.app')

@section('title', 'Reports · StockFlow')
@section('page_title', 'Reports')

@php
    $breadcrumbs = [
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Reports'],
    ];
@endphp

@section('content')
    <x-page-header
        eyebrow="Analytics"
        title="Inventory Reports"
        description="Real-time valuation, stock health breakdown, and category performance."
    >
        <x-slot:actions>
            <x-button variant="primary" size="sm" :href="route('reports.export.inventory')">
                <i data-lucide="download" class="h-4 w-4"></i>
                <span>Export Inventory CSV</span>
            </x-button>
        </x-slot:actions>
    </x-page-header>

    <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card
            label="Catalog Valuation"
            :value="'$'.number_format((float) ($summary->total_value ?? 0), 2)"
            icon="dollar-sign"
            accent="emerald"
            subtext="Total units × unit price"
        />
        <x-stat-card
            label="Total Units"
            :value="number_format((int) ($summary->total_units ?? 0))"
            icon="boxes"
            accent="slate"
            :subtext="number_format((int) ($summary->total_products ?? 0)).' total SKUs'"
        />
        <x-stat-card
            label="Total Stock IN"
            :value="number_format((int) ($movementSummary->total_in ?? 0))"
            icon="arrow-down-left"
            accent="emerald"
            subtext="Cumulative units received"
        />
        <x-stat-card
            label="Total Stock OUT"
            :value="number_format((int) ($movementSummary->total_out ?? 0))"
            icon="arrow-up-right"
            accent="rose"
            subtext="Cumulative units dispatched"
        />
    </section>

    <section class="sf-card mt-6 overflow-hidden">
        <div class="border-b border-slate-200/70 px-5 py-4 dark:border-white/10">
            <h2 class="text-base font-semibold text-slate-900 dark:text-white">Valuation by Category</h2>
            <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Breakdown of products, units, and value across categories</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200/60 text-sm dark:divide-white/10">
                <thead class="bg-slate-900/[0.02] text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:bg-white/[0.02] dark:text-slate-400">
                    <tr>
                        <th class="px-5 py-3.5">Category</th>
                        <th class="px-4 py-3.5 text-right">Products</th>
                        <th class="px-4 py-3.5 text-right">Stock Units</th>
                        <th class="px-5 py-3.5 text-right">Total Value</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/60 dark:divide-white/10">
                    @forelse ($categoryBreakdown as $row)
                        <tr class="transition hover:bg-slate-900/[0.02] dark:hover:bg-white/[0.03]">
                            <td class="px-5 py-3.5 font-semibold text-slate-900 dark:text-white">
                                <a href="{{ route('products.index', ['category' => $row->name]) }}" class="hover:underline">{{ $row->name }}</a>
                            </td>
                            <td class="px-4 py-3.5 text-right tabular-nums text-slate-600 dark:text-slate-300">{{ number_format($row->products_count) }}</td>
                            <td class="px-4 py-3.5 text-right tabular-nums text-slate-600 dark:text-slate-300">{{ number_format((int) $row->total_units) }}</td>
                            <td class="px-5 py-3.5 text-right font-semibold tabular-nums text-slate-900 dark:text-white">${{ number_format((float) $row->total_value, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <x-empty-state icon="bar-chart-3" title="No category data yet" description="Add categories and products to see valuation reports." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
