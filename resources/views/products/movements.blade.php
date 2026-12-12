@extends('layouts.app')

@section('title', __('app.nav.stock_movements').' · '.$product->name.' · StockFlow')
@section('page_title', __('app.movements.product_ledger'))

@php
    $breadcrumbs = [
        ['label' => __('app.nav.dashboard'), 'url' => route('dashboard')],
        ['label' => __('app.nav.inventory'), 'url' => route('products.index')],
        ['label' => $product->name],
    ];
@endphp

@section('content')
    <x-page-header
        :eyebrow="'SKU '.$product->sku.' · '.($product->category?->name ?? '—')"
        :title="$product->name"
        :description="__('app.movements.product_ledger_sub')"
    >
        <x-slot:actions>
            <div class="sf-card flex items-center gap-4 px-4 py-2.5">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">{{ __('app.movements.available') }}</p>
                    <p class="text-xl font-bold tabular-nums text-slate-900 dark:text-white">{{ number_format($product->quantity) }}</p>
                </div>
                <x-status-badge :status="$product->stockStatus()" />
            </div>
            <x-button variant="secondary" size="sm" :href="route('products.index')">
                <i data-lucide="arrow-left" class="sf-rtl-flip h-4 w-4"></i>
                <span>{{ __('app.common.back') }}</span>
            </x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="grid gap-6 lg:grid-cols-12">
        <section class="sf-card h-fit p-5 lg:col-span-4">
            <h2 class="text-base font-semibold text-slate-900 dark:text-white">{{ __('app.movements.register_heading') }}</h2>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ __('app.movements.register_sub') }}</p>

            <form method="POST" action="{{ route('products.movements.store', $product) }}" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label for="type" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-400">
                        {{ __('app.movements.movement_type') }}
                    </label>
                    <select id="type" name="type" required class="w-full rounded-xl border border-slate-200/90 bg-white/80 px-3.5 py-2.5 text-sm text-slate-900 focus:border-slate-400 focus:outline-none dark:border-white/10 dark:bg-[#16161e] dark:text-white">
                        <option value="entry" @selected(old('type') === 'entry')>{{ __('app.movements.entry_option') }}</option>
                        <option value="exit" @selected(old('type') === 'exit')>{{ __('app.movements.exit_option') }}</option>
                    </select>
                    @error('type') <p class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                </div>

                <x-input
                    :label="__('app.common.quantity')"
                    name="quantity"
                    type="number"
                    min="1"
                    step="1"
                    :value="old('quantity')"
                    required
                    :placeholder="__('app.movements.qty_placeholder')"
                />

                <div>
                    <label for="description" class="mb-1.5 flex items-center justify-between text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-400">
                        <span>{{ __('app.common.description') }}</span>
                        <span class="font-normal normal-case tracking-normal text-slate-400">{{ __('app.common.optional') }}</span>
                    </label>
                    <textarea id="description" name="description" rows="3" maxlength="2000" placeholder="{{ __('app.movements.desc_placeholder') }}" class="w-full rounded-xl border border-slate-200/90 bg-white/80 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-400 focus:outline-none dark:border-white/10 dark:bg-white/5 dark:text-white dark:placeholder:text-slate-500">{{ old('description') }}</textarea>
                    @error('description') <p class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                </div>

                <x-button type="submit" variant="primary" class="w-full">
                    {{ __('app.movements.record_btn') }}
                </x-button>
            </form>
        </section>

        <section class="sf-card overflow-hidden lg:col-span-8">
            <div class="border-b border-slate-200/70 px-5 py-4 dark:border-white/10">
                <h2 class="text-base font-semibold text-slate-900 dark:text-white">{{ __('app.movements.history_heading') }}</h2>
                <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">{{ __('app.movements.history_sub', ['name' => $product->name]) }}</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200/60 text-sm dark:divide-white/10">
                    <thead class="bg-slate-900/[0.02] text-start text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:bg-white/[0.02] dark:text-slate-400">
                        <tr>
                            <th class="px-5 py-3 text-start">{{ __('app.common.date') }}</th>
                            <th class="px-4 py-3 text-start">{{ __('app.movements.movement_type') }}</th>
                            <th class="px-4 py-3 text-end">{{ __('app.movements.col_change') }}</th>
                            <th class="px-4 py-3 text-end">{{ __('app.movements.col_stock') }}</th>
                            <th class="px-5 py-3 text-start">{{ __('app.common.description') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/60 dark:divide-white/10">
                        @forelse ($movements as $movement)
                            <tr class="transition hover:bg-slate-900/[0.02] dark:hover:bg-white/[0.03]">
                                <td class="whitespace-nowrap px-5 py-3.5 text-xs text-slate-500 dark:text-slate-400">
                                    {{ $movement->created_at->translatedFormat('M j, Y H:i') }}
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <x-status-badge :status="$movement->type" />
                                </td>
                                <td class="px-4 py-3.5 text-end font-semibold tabular-nums {{ $movement->type === \App\Models\StockMovement::TYPE_ENTRY ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                    {{ $movement->type === \App\Models\StockMovement::TYPE_ENTRY ? '+' : '−' }}{{ number_format($movement->quantity) }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-end text-xs tabular-nums text-slate-600 dark:text-slate-300">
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
                                        :title="__('app.dashboard.no_movements_title')"
                                        :description="__('app.dashboard.no_movements_desc')"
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
