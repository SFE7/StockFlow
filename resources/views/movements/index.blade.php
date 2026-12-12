@extends('layouts.app')

@section('title', 'Stock Movements · StockFlow')
@section('page_title', 'Stock Movements')

@php
    $breadcrumbs = [
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Stock Movements'],
    ];
    $presetType = request('preset') === 'exit' ? 'exit' : old('type', 'entry');
@endphp

@section('content')
    <x-page-header
        eyebrow="Ledger"
        title="Stock Movements"
        description="Register stock entries and exits with atomic quantity validation and full audit history."
    />

    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Register Movement --}}
        <section class="sf-card h-fit p-5 lg:col-span-4">
            <h2 class="text-base font-semibold text-slate-900 dark:text-white">Register Movement</h2>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Stock cannot go negative; exits are validated against available units.</p>

            @if ($products->isEmpty())
                <div class="mt-5 rounded-xl border border-slate-200/70 p-4 text-center dark:border-white/10">
                    <p class="text-xs text-slate-500 dark:text-slate-400">Create a product first before recording stock movements.</p>
                    <x-button variant="primary" size="sm" :href="route('products.create')" class="mt-3">Add Product</x-button>
                </div>
            @else
                <form method="POST" action="{{ route('movements.store') }}" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label for="product_id" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-400">
                            Product
                        </label>
                        <select id="product_id" name="product_id" required class="w-full rounded-xl border border-slate-200/90 bg-white/80 px-3.5 py-2.5 text-sm text-slate-900 focus:border-slate-400 focus:outline-none dark:border-white/10 dark:bg-[#16161e] dark:text-white">
                            <option value="">Select a product...</option>
                            @foreach ($products as $item)
                                <option value="{{ $item->id }}" @selected((int) old('product_id') === $item->id)>
                                    {{ $item->name }} ({{ $item->sku }}) — {{ number_format($item->quantity) }} in stock
                                </option>
                            @endforeach
                        </select>
                        @error('product_id') <p class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="type" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-400">
                            Movement Type
                        </label>
                        <select id="type" name="type" required class="w-full rounded-xl border border-slate-200/90 bg-white/80 px-3.5 py-2.5 text-sm text-slate-900 focus:border-slate-400 focus:outline-none dark:border-white/10 dark:bg-[#16161e] dark:text-white">
                            <option value="entry" @selected($presetType === 'entry')>IN — Stock Entry (add)</option>
                            <option value="exit" @selected($presetType === 'exit')>OUT — Stock Exit (remove)</option>
                        </select>
                        @error('type') <p class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                    </div>

                    <x-input
                        label="Quantity"
                        name="quantity"
                        type="number"
                        min="1"
                        step="1"
                        :value="old('quantity')"
                        required
                        placeholder="Minimum 1"
                    />

                    <div>
                        <label for="description" class="mb-1.5 flex items-center justify-between text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-400">
                            <span>Description</span>
                            <span class="font-normal normal-case tracking-normal text-slate-400">Optional</span>
                        </label>
                        <textarea id="description" name="description" rows="3" maxlength="2000" placeholder="Supplier delivery, order dispatch, cycle count..." class="w-full rounded-xl border border-slate-200/90 bg-white/80 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-400 focus:outline-none dark:border-white/10 dark:bg-white/5 dark:text-white dark:placeholder:text-slate-500">{{ old('description') }}</textarea>
                        @error('description') <p class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                    </div>

                    <x-button type="submit" variant="primary" class="w-full">
                        Record Movement
                    </x-button>
                </form>
            @endif
        </section>

        {{-- History & Filters --}}
        <section class="sf-card overflow-hidden lg:col-span-8">
            <form method="GET" action="{{ route('movements.index') }}" class="border-b border-slate-200/70 p-4 dark:border-white/10">
                <div class="grid gap-3 sm:grid-cols-12">
                    <div class="sm:col-span-5">
                        <input
                            type="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search product or SKU..."
                            class="w-full rounded-xl border border-slate-200/90 bg-white/80 px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-400 focus:outline-none dark:border-white/10 dark:bg-white/5 dark:text-white"
                        >
                    </div>
                    <div class="sm:col-span-3">
                        <select name="type" class="w-full rounded-xl border border-slate-200/90 bg-white/80 px-3 py-2 text-sm text-slate-900 focus:border-slate-400 focus:outline-none dark:border-white/10 dark:bg-[#16161e] dark:text-white">
                            <option value="">All types</option>
                            <option value="IN" @selected(request('type') === 'IN')>IN (Entries)</option>
                            <option value="OUT" @selected(request('type') === 'OUT')>OUT (Exits)</option>
                        </select>
                    </div>
                    <div class="sm:col-span-4 flex items-center gap-2">
                        <input
                            type="date"
                            name="date"
                            value="{{ request('date') }}"
                            class="w-full rounded-xl border border-slate-200/90 bg-white/80 px-3 py-2 text-sm text-slate-900 focus:border-slate-400 focus:outline-none dark:border-white/10 dark:bg-white/5 dark:text-white"
                        >
                        <x-button type="submit" variant="primary" size="sm" class="shrink-0 py-2">Filter</x-button>
                    </div>
                </div>
                @if (request()->hasAny(['search', 'type', 'date']))
                    <div class="mt-2.5 flex justify-end">
                        <a href="{{ route('movements.index') }}" class="text-xs font-semibold text-slate-600 hover:underline dark:text-slate-300">Clear filters</a>
                    </div>
                @endif
            </form>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200/60 text-sm dark:divide-white/10">
                    <thead class="bg-slate-900/[0.02] text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:bg-white/[0.02] dark:text-slate-400">
                        <tr>
                            <th class="px-5 py-3">Date</th>
                            <th class="px-4 py-3">Product</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3 text-right">Qty</th>
                            <th class="px-4 py-3 text-right">Balance</th>
                            <th class="px-5 py-3">Description</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/60 dark:divide-white/10">
                        @forelse ($movements as $movement)
                            <tr class="transition hover:bg-slate-900/[0.02] dark:hover:bg-white/[0.03]">
                                <td class="whitespace-nowrap px-5 py-3.5 text-xs text-slate-500 dark:text-slate-400">
                                    {{ $movement->created_at->format('M j, Y H:i') }}
                                </td>
                                <td class="px-4 py-3.5">
                                    <a href="{{ route('products.movements.index', $movement->product) }}" class="font-medium text-slate-900 hover:underline dark:text-white">
                                        {{ $movement->product->name }}
                                    </a>
                                    <p class="text-[11px] font-mono text-slate-400">{{ $movement->product->sku }}</p>
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <x-status-badge :status="$movement->type" />
                                </td>
                                <td class="px-4 py-3.5 text-right font-semibold tabular-nums {{ $movement->type === \App\Models\StockMovement::TYPE_ENTRY ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                    {{ $movement->type === \App\Models\StockMovement::TYPE_ENTRY ? '+' : '−' }}{{ number_format($movement->quantity) }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-right text-xs tabular-nums text-slate-600 dark:text-slate-300">
                                    {{ $movement->quantity_before === null ? '—' : number_format($movement->quantity_before).' → '.number_format($movement->quantity_after) }}
                                </td>
                                <td class="max-w-44 truncate px-5 py-3.5 text-xs text-slate-500 dark:text-slate-400" title="{{ $movement->description }}">
                                    {{ $movement->description ?: '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <x-empty-state
                                        icon="arrow-left-right"
                                        title="No matching stock movements"
                                        description="Try clearing your filters or record a new movement on the left."
                                    />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($movements->hasPages())
                <div class="border-t border-slate-200/70 px-5 py-4 dark:border-white/10">
                    {{ $movements->links() }}
                </div>
            @endif
        </section>
    </div>
@endsection
