@extends('layouts.app')

@section('title', 'Stock Movements · '.$product->name.' · StockFlow')
@section('page_title', 'Product Stock Ledger')

@php
    $breadcrumbs = [
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Inventory', 'url' => route('products.index')],
        ['label' => $product->name],
    ];
@endphp

@section('content')
    <x-page-header
        :eyebrow="'SKU '.$product->sku.' · '.($product->category?->name ?? 'Uncategorized')"
        :title="$product->name"
        description="Every stock entry and exit is recorded atomically with before and after quantities."
    >
        <x-slot:actions>
            <div class="sf-card flex items-center gap-4 px-4 py-2.5">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Available</p>
                    <p class="text-xl font-bold tabular-nums text-slate-900 dark:text-white">{{ number_format($product->quantity) }}</p>
                </div>
                <x-status-badge :status="$product->stockStatus()" />
            </div>
            <x-button variant="secondary" size="sm" :href="route('products.index')">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
                <span>Back</span>
            </x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Record Movement Form --}}
        <section class="sf-card h-fit p-5 lg:col-span-4">
            <h2 class="text-base font-semibold text-slate-900 dark:text-white">Record Movement</h2>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Entries add stock; exits cannot exceed available stock.</p>

            <form method="POST" action="{{ route('products.movements.store', $product) }}" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label for="type" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-400">
                        Movement Type
                    </label>
                    <select id="type" name="type" required class="w-full rounded-xl border border-slate-200/90 bg-white/80 px-3.5 py-2.5 text-sm text-slate-900 focus:border-slate-400 focus:outline-none dark:border-white/10 dark:bg-[#16161e] dark:text-white">
                        <option value="entry" @selected(old('type') === 'entry')>IN — Entry (add stock)</option>
                        <option value="exit" @selected(old('type') === 'exit')>OUT — Exit (remove stock)</option>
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
                    placeholder="Enter quantity"
                />

                <div>
                    <label for="description" class="mb-1.5 flex items-center justify-between text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-400">
                        <span>Description</span>
                        <span class="font-normal normal-case tracking-normal text-slate-400">Optional</span>
                    </label>
                    <textarea id="description" name="description" rows="3" maxlength="2000" placeholder="Purchase order, customer shipment, adjustment..." class="w-full rounded-xl border border-slate-200/90 bg-white/80 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-400 focus:outline-none dark:border-white/10 dark:bg-white/5 dark:text-white dark:placeholder:text-slate-500">{{ old('description') }}</textarea>
                    @error('description') <p class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                </div>

                <x-button type="submit" variant="primary" class="w-full">
                    Record Movement
                </x-button>
            </form>
        </section>

        {{-- Movement History --}}
        <section class="sf-card overflow-hidden lg:col-span-8">
            <div class="border-b border-slate-200/70 px-5 py-4 dark:border-white/10">
                <h2 class="text-base font-semibold text-slate-900 dark:text-white">Movement History</h2>
                <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Complete audit trail for {{ $product->name }}</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200/60 text-sm dark:divide-white/10">
                    <thead class="bg-slate-900/[0.02] text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:bg-white/[0.02] dark:text-slate-400">
                        <tr>
                            <th class="px-5 py-3">Date</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3 text-right">Change</th>
                            <th class="px-4 py-3 text-right">Stock</th>
                            <th class="px-5 py-3">Description</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/60 dark:divide-white/10">
                        @forelse ($movements as $movement)
                            <tr class="transition hover:bg-slate-900/[0.02] dark:hover:bg-white/[0.03]">
                                <td class="whitespace-nowrap px-5 py-3.5 text-xs text-slate-500 dark:text-slate-400">
                                    {{ $movement->created_at->format('M j, Y H:i') }}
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
                                <td class="max-w-52 truncate px-5 py-3.5 text-xs text-slate-500 dark:text-slate-400" title="{{ $movement->description }}">
                                    {{ $movement->description ?: '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <x-empty-state
                                        icon="arrow-left-right"
                                        title="No stock movements yet"
                                        description="Record an entry or exit on the left to start tracking stock changes."
                                    />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($movements->hasPages())
                <div class="border-t border-slate-200/70 px-5 py-4 dark:border-white/10">{{ $movements->links() }}</div>
            @endif
        </section>
    </div>
@endsection
