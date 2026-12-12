@extends('layouts.app')

@section('title', __('app.products.title'))
@section('page_title', __('app.nav.inventory'))

@php
    $breadcrumbs = [
        ['label' => __('app.nav.dashboard'), 'url' => route('dashboard')],
        ['label' => __('app.nav.inventory')],
    ];
@endphp

@section('content')
    <x-page-header
        :eyebrow="__('app.products.eyebrow')"
        :title="__('app.products.heading')"
        :description="__('app.products.sub')"
    >
        <x-slot:actions>
            <x-button variant="secondary" size="sm" :href="route('categories.index')">
                <i data-lucide="folder-tree" class="h-4 w-4"></i>
                <span>{{ __('app.nav.categories') }}</span>
            </x-button>
            <x-button variant="primary" size="sm" :href="route('products.create')">
                <i data-lucide="plus" class="h-4 w-4"></i>
                <span>{{ __('app.dashboard.add_product') }}</span>
            </x-button>
        </x-slot:actions>
    </x-page-header>

    {{-- Filters --}}
    <form method="GET" action="{{ route('products.index') }}" class="sf-card mb-5 p-4">
        <div class="grid gap-3 md:grid-cols-12">
            <div class="relative md:col-span-4">
                <i data-lucide="search" class="pointer-events-none absolute start-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="{{ __('app.products.search_placeholder') }}"
                    class="w-full rounded-xl border border-slate-200/90 bg-white/80 py-2.5 ps-10 pe-3.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-400 focus:outline-none dark:border-white/10 dark:bg-white/5 dark:text-white dark:placeholder:text-slate-500"
                >
            </div>

            <div class="md:col-span-3">
                <select name="category" class="w-full rounded-xl border border-slate-200/90 bg-white/80 px-3.5 py-2.5 text-sm text-slate-900 focus:border-slate-400 focus:outline-none dark:border-white/10 dark:bg-[#16161e] dark:text-white">
                    <option value="">{{ __('app.products.all_categories') }}</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <select name="status" class="w-full rounded-xl border border-slate-200/90 bg-white/80 px-3.5 py-2.5 text-sm text-slate-900 focus:border-slate-400 focus:outline-none dark:border-white/10 dark:bg-[#16161e] dark:text-white">
                    <option value="">{{ __('app.products.all_statuses') }}</option>
                    <option value="in_stock" @selected(request('status') === 'in_stock')>{{ __('app.common.in_stock') }}</option>
                    <option value="low_stock" @selected(request('status') === 'low_stock')>{{ __('app.common.low_stock') }}</option>
                    <option value="out_of_stock" @selected(request('status') === 'out_of_stock')>{{ __('app.common.out_of_stock') }}</option>
                </select>
            </div>

            <div class="md:col-span-3 flex items-center gap-2">
                <select name="sort" class="w-full rounded-xl border border-slate-200/90 bg-white/80 px-3 py-2.5 text-sm text-slate-900 focus:border-slate-400 focus:outline-none dark:border-white/10 dark:bg-[#16161e] dark:text-white">
                    <option value="name" @selected(($sort ?? 'name') === 'name')>{{ __('app.products.sort_name') }}</option>
                    <option value="sku" @selected(($sort ?? '') === 'sku')>{{ __('app.products.sort_sku') }}</option>
                    <option value="price" @selected(($sort ?? '') === 'price')>{{ __('app.products.sort_price') }}</option>
                    <option value="quantity" @selected(($sort ?? '') === 'quantity')>{{ __('app.products.sort_quantity') }}</option>
                    <option value="min_stock" @selected(($sort ?? '') === 'min_stock')>{{ __('app.products.sort_min_stock') }}</option>
                </select>
                <select name="direction" class="w-24 rounded-xl border border-slate-200/90 bg-white/80 px-2.5 py-2.5 text-sm text-slate-900 focus:border-slate-400 focus:outline-none dark:border-white/10 dark:bg-[#16161e] dark:text-white">
                    <option value="asc" @selected(($direction ?? 'asc') === 'asc')>{{ __('app.common.asc') }}</option>
                    <option value="desc" @selected(($direction ?? '') === 'desc')>{{ __('app.common.desc') }}</option>
                </select>
                <x-button type="submit" variant="primary" size="md" class="shrink-0">{{ __('app.common.filter') }}</x-button>
            </div>
        </div>

        @if (request()->hasAny(['search', 'category', 'status', 'sort', 'direction']))
            <div class="mt-3 flex items-center justify-between border-t border-slate-200/60 pt-3 text-xs dark:border-white/10">
                <span class="text-slate-500 dark:text-slate-400">{{ trans_choice('app.common.products_count', $products->total(), ['count' => $products->total()]) }}</span>
                <a href="{{ route('products.index') }}" class="font-semibold text-slate-700 hover:underline dark:text-slate-300">{{ __('app.common.clear_filters') }}</a>
            </div>
        @endif
    </form>

    {{-- Table --}}
    <div class="sf-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200/60 text-sm dark:divide-white/10">
                <thead class="bg-slate-900/[0.02] text-start text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:bg-white/[0.02] dark:text-slate-400">
                    <tr>
                        <th class="px-5 py-3.5 text-start">{{ __('app.products.col_name') }}</th>
                        <th class="px-4 py-3.5 text-start">{{ __('app.common.sku') }}</th>
                        <th class="px-4 py-3.5 text-start">{{ __('app.common.category') }}</th>
                        <th class="px-4 py-3.5 text-end">{{ __('app.products.col_price') }}</th>
                        <th class="px-4 py-3.5 text-end">{{ __('app.products.col_qty') }}</th>
                        <th class="px-4 py-3.5 text-end">{{ __('app.products.col_min') }}</th>
                        <th class="px-4 py-3.5 text-start">{{ __('app.products.col_status') }}</th>
                        <th class="px-5 py-3.5 text-end">{{ __('app.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/60 dark:divide-white/10">
                    @forelse ($products as $product)
                        <tr class="transition hover:bg-slate-900/[0.02] dark:hover:bg-white/[0.03]">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-900 dark:text-white">{{ $product->name }}</p>
                                @if ($product->description)
                                    <p class="mt-0.5 max-w-64 truncate text-xs text-slate-500 dark:text-slate-400">{{ $product->description }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-4 font-mono text-xs text-slate-600 dark:text-slate-300">{{ $product->sku }}</td>
                            <td class="px-4 py-4">
                                <span class="rounded-lg bg-slate-900/5 px-2.5 py-1 text-xs font-medium text-slate-700 dark:bg-white/10 dark:text-slate-300">
                                    {{ $product->category->name }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-end font-medium tabular-nums text-slate-800 dark:text-slate-200">
                                ${{ number_format((float) $product->price, 2) }}
                            </td>
                            <td class="px-4 py-4 text-end font-semibold tabular-nums text-slate-900 dark:text-white">
                                {{ number_format($product->quantity) }}
                            </td>
                            <td class="px-4 py-4 text-end tabular-nums text-slate-500 dark:text-slate-400">
                                {{ number_format($product->min_stock) }}
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <x-status-badge :status="$product->stockStatus()" />
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-1.5 whitespace-nowrap">
                                    <a href="{{ route('products.movements.index', $product) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-900/5 dark:text-slate-300 dark:hover:bg-white/10">
                                        {{ __('app.products.movements') }}
                                    </a>
                                    <a href="{{ route('products.edit', $product) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-900/5 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-white/10 dark:hover:text-white">
                                        {{ __('app.common.edit') }}
                                    </a>
                                    <form method="POST" action="{{ route('products.destroy', $product) }}" data-confirm="{{ __('app.products.delete_confirm', ['name' => $product->name]) }}" data-confirm-title="{{ __('app.products.delete_title') }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-500/10 dark:text-rose-400 cursor-pointer">
                                            {{ __('app.common.delete') }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <x-empty-state
                                    icon="package-open"
                                    :title="__('app.products.empty_title')"
                                    :description="__('app.products.empty_desc')"
                                >
                                    <x-button variant="primary" size="sm" :href="route('products.create')">
                                        <i data-lucide="plus" class="h-4 w-4"></i>
                                        <span>{{ __('app.dashboard.add_product') }}</span>
                                    </x-button>
                                </x-empty-state>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($products->hasPages())
            <div class="border-t border-slate-200/70 px-5 py-4 dark:border-white/10">
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection
