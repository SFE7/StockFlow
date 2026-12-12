@extends('layouts.app')

@section('title', 'Inventory · StockFlow')
@section('page_title', 'Inventory')

@php
    $breadcrumbs = [
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Inventory'],
    ];
@endphp

@section('content')
    <x-page-header
        eyebrow="Catalog"
        title="Inventory Management"
        description="Search, filter, sort, and manage your products and stock thresholds."
    >
        <x-slot:actions>
            <x-button variant="secondary" size="sm" :href="route('categories.index')">
                <i data-lucide="folder-tree" class="h-4 w-4"></i>
                <span>Categories</span>
            </x-button>
            <x-button variant="primary" size="sm" :href="route('products.create')">
                <i data-lucide="plus" class="h-4 w-4"></i>
                <span>Add Product</span>
            </x-button>
        </x-slot:actions>
    </x-page-header>

    {{-- Filters --}}
    <form method="GET" action="{{ route('products.index') }}" class="sf-card mb-5 p-4">
        <div class="grid gap-3 md:grid-cols-12">
            <div class="relative md:col-span-4">
                <i data-lucide="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search by product name or SKU..."
                    class="w-full rounded-xl border border-slate-200/90 bg-white/80 py-2.5 pl-10 pr-3.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-400 focus:outline-none dark:border-white/10 dark:bg-white/5 dark:text-white dark:placeholder:text-slate-500"
                >
            </div>

            <div class="md:col-span-3">
                <select name="category" class="w-full rounded-xl border border-slate-200/90 bg-white/80 px-3.5 py-2.5 text-sm text-slate-900 focus:border-slate-400 focus:outline-none dark:border-white/10 dark:bg-[#16161e] dark:text-white">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <select name="status" class="w-full rounded-xl border border-slate-200/90 bg-white/80 px-3.5 py-2.5 text-sm text-slate-900 focus:border-slate-400 focus:outline-none dark:border-white/10 dark:bg-[#16161e] dark:text-white">
                    <option value="">All statuses</option>
                    <option value="in_stock" @selected(request('status') === 'in_stock')>In Stock</option>
                    <option value="low_stock" @selected(request('status') === 'low_stock')>Low Stock</option>
                    <option value="out_of_stock" @selected(request('status') === 'out_of_stock')>Out of Stock</option>
                </select>
            </div>

            <div class="md:col-span-3 flex items-center gap-2">
                <select name="sort" class="w-full rounded-xl border border-slate-200/90 bg-white/80 px-3 py-2.5 text-sm text-slate-900 focus:border-slate-400 focus:outline-none dark:border-white/10 dark:bg-[#16161e] dark:text-white">
                    <option value="name" @selected(($sort ?? 'name') === 'name')>Sort: Name</option>
                    <option value="sku" @selected(($sort ?? '') === 'sku')>Sort: SKU</option>
                    <option value="price" @selected(($sort ?? '') === 'price')>Sort: Price</option>
                    <option value="quantity" @selected(($sort ?? '') === 'quantity')>Sort: Quantity</option>
                    <option value="min_stock" @selected(($sort ?? '') === 'min_stock')>Sort: Min Stock</option>
                </select>
                <select name="direction" class="w-24 rounded-xl border border-slate-200/90 bg-white/80 px-2.5 py-2.5 text-sm text-slate-900 focus:border-slate-400 focus:outline-none dark:border-white/10 dark:bg-[#16161e] dark:text-white">
                    <option value="asc" @selected(($direction ?? 'asc') === 'asc')>Asc</option>
                    <option value="desc" @selected(($direction ?? '') === 'desc')>Desc</option>
                </select>
                <x-button type="submit" variant="primary" size="md" class="shrink-0">Filter</x-button>
            </div>
        </div>

        @if (request()->hasAny(['search', 'category', 'status', 'sort', 'direction']))
            <div class="mt-3 flex items-center justify-between border-t border-slate-200/60 pt-3 text-xs dark:border-white/10">
                <span class="text-slate-500 dark:text-slate-400">Showing {{ $products->total() }} matching {{ Str::plural('product', $products->total()) }}</span>
                <a href="{{ route('products.index') }}" class="font-semibold text-slate-700 hover:underline dark:text-slate-300">Clear filters</a>
            </div>
        @endif
    </form>

    {{-- Table --}}
    <div class="sf-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200/60 text-sm dark:divide-white/10">
                <thead class="bg-slate-900/[0.02] text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:bg-white/[0.02] dark:text-slate-400">
                    <tr>
                        <th class="px-5 py-3.5">Product Name</th>
                        <th class="px-4 py-3.5">SKU</th>
                        <th class="px-4 py-3.5">Category</th>
                        <th class="px-4 py-3.5 text-right">Unit Price</th>
                        <th class="px-4 py-3.5 text-right">Quantity</th>
                        <th class="px-4 py-3.5 text-right">Min Stock</th>
                        <th class="px-4 py-3.5">Stock Status</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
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
                            <td class="px-4 py-4 text-right font-medium tabular-nums text-slate-800 dark:text-slate-200">
                                ${{ number_format((float) $product->price, 2) }}
                            </td>
                            <td class="px-4 py-4 text-right font-semibold tabular-nums text-slate-900 dark:text-white">
                                {{ number_format($product->quantity) }}
                            </td>
                            <td class="px-4 py-4 text-right tabular-nums text-slate-500 dark:text-slate-400">
                                {{ number_format($product->min_stock) }}
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <x-status-badge :status="$product->stockStatus()" />
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-1.5 whitespace-nowrap">
                                    <a href="{{ route('products.movements.index', $product) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-900/5 dark:text-slate-300 dark:hover:bg-white/10">
                                        Movements
                                    </a>
                                    <a href="{{ route('products.edit', $product) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-900/5 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-white/10 dark:hover:text-white">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('products.destroy', $product) }}" data-confirm="Are you sure you want to delete {{ $product->name }}?" data-confirm-title="Delete Product">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-500/10 dark:text-rose-400 cursor-pointer">
                                            Delete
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
                                    title="No products found"
                                    description="Add your first product or adjust your search and filter criteria."
                                >
                                    <x-button variant="primary" size="sm" :href="route('products.create')">
                                        <i data-lucide="plus" class="h-4 w-4"></i>
                                        <span>Add Product</span>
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
