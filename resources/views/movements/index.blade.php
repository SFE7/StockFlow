@extends('layouts.app')

@section('title', __('app.movements.title'))
@section('page_title', __('app.nav.stock_movements'))

@php
    $breadcrumbs = [
        ['label' => __('app.nav.dashboard'), 'url' => route('dashboard')],
        ['label' => __('app.nav.stock_movements')],
    ];
    $presetType = request('preset') === 'exit' ? 'exit' : old('type', 'entry');
@endphp

@section('content')
    <x-page-header
        :eyebrow="__('app.movements.eyebrow')"
        :title="__('app.movements.heading')"
        :description="__('app.movements.sub')"
    />

    <div class="grid gap-6 lg:grid-cols-12">
        <section class="sf-card h-fit p-5 lg:col-span-4">
            <h2 class="text-base font-semibold text-slate-900 dark:text-white">{{ __('app.movements.register_heading') }}</h2>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ __('app.movements.register_sub') }}</p>

            @if ($products->isEmpty())
                <div class="mt-5 rounded-xl border border-slate-200/70 p-4 text-center dark:border-white/10">
                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ __('app.movements.need_product') }}</p>
                    <x-button variant="primary" size="sm" :href="route('products.create')" class="mt-3">{{ __('app.dashboard.add_product') }}</x-button>
                </div>
            @else
                <form method="POST" action="{{ route('movements.store') }}" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label for="product_id" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-400">
                            {{ __('app.common.product') }}
                        </label>
                        <select id="product_id" name="product_id" required class="w-full rounded-xl border border-slate-200/90 bg-white/80 px-3.5 py-2.5 text-sm text-slate-900 focus:border-slate-400 focus:outline-none dark:border-white/10 dark:bg-[#16161e] dark:text-white">
                            <option value="">{{ __('app.movements.select_product') }}</option>
                            @foreach ($products as $item)
                                <option value="{{ $item->id }}" @selected((int) old('product_id') === $item->id)>
                                    {{ $item->name }} ({{ $item->sku }}) — {{ number_format($item->quantity) }} {{ __('app.movements.in_stock_suffix') }}
                                </option>
                            @endforeach
                        </select>
                        @error('product_id') <p class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="type" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-400">
                            {{ __('app.movements.movement_type') }}
                        </label>
                        <select id="type" name="type" required class="w-full rounded-xl border border-slate-200/90 bg-white/80 px-3.5 py-2.5 text-sm text-slate-900 focus:border-slate-400 focus:outline-none dark:border-white/10 dark:bg-[#16161e] dark:text-white">
                            <option value="entry" @selected($presetType === 'entry')>{{ __('app.movements.entry_option') }}</option>
                            <option value="exit" @selected($presetType === 'exit')>{{ __('app.movements.exit_option') }}</option>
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
            @endif
        </section>

        <section class="sf-card overflow-hidden lg:col-span-8">
            <form method="GET" action="{{ route('movements.index') }}" class="border-b border-slate-200/70 p-4 dark:border-white/10">
                <div class="grid gap-3 sm:grid-cols-12">
                    <div class="sm:col-span-5">
                        <input
                            type="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="{{ __('app.products.search_placeholder') }}"
                            class="w-full rounded-xl border border-slate-200/90 bg-white/80 px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-400 focus:outline-none dark:border-white/10 dark:bg-white/5 dark:text-white"
                        >
                    </div>
                    <div class="sm:col-span-3">
                        <select name="type" class="w-full rounded-xl border border-slate-200/90 bg-white/80 px-3 py-2 text-sm text-slate-900 focus:border-slate-400 focus:outline-none dark:border-white/10 dark:bg-[#16161e] dark:text-white">
                            <option value="">{{ __('app.movements.all_types') }}</option>
                            <option value="IN" @selected(request('type') === 'IN')>{{ __('app.movements.in_entries') }}</option>
                            <option value="OUT" @selected(request('type') === 'OUT')>{{ __('app.movements.out_exits') }}</option>
                        </select>
                    </div>
                    <div class="sm:col-span-4 flex items-center gap-2">
                        <input
                            type="date"
                            name="date"
                            value="{{ request('date') }}"
                            class="w-full rounded-xl border border-slate-200/90 bg-white/80 px-3 py-2 text-sm text-slate-900 focus:border-slate-400 focus:outline-none dark:border-white/10 dark:bg-white/5 dark:text-white"
                        >
                        <x-button type="submit" variant="primary" size="sm" class="shrink-0 py-2">{{ __('app.common.filter') }}</x-button>
                    </div>
                </div>
                @if (request()->hasAny(['search', 'type', 'date']))
                    <div class="mt-2.5 flex justify-end">
                        <a href="{{ route('movements.index') }}" class="text-xs font-semibold text-slate-600 hover:underline dark:text-slate-300">{{ __('app.common.clear_filters') }}</a>
                    </div>
                @endif
            </form>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200/60 text-sm dark:divide-white/10">
                    <thead class="bg-slate-900/[0.02] text-start text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:bg-white/[0.02] dark:text-slate-400">
                        <tr>
                            <th class="px-5 py-3 text-start">{{ __('app.common.date') }}</th>
                            <th class="px-4 py-3 text-start">{{ __('app.common.product') }}</th>
                            <th class="px-4 py-3 text-start">{{ __('app.movements.movement_type') }}</th>
                            <th class="px-4 py-3 text-end">{{ __('app.common.quantity') }}</th>
                            <th class="px-4 py-3 text-end">{{ __('app.movements.col_balance') }}</th>
                            <th class="px-5 py-3 text-start">{{ __('app.common.description') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/60 dark:divide-white/10">
                        @forelse ($movements as $movement)
                            <tr class="transition hover:bg-slate-900/[0.02] dark:hover:bg-white/[0.03]">
                                <td class="whitespace-nowrap px-5 py-3.5 text-xs text-slate-500 dark:text-slate-400">
                                    {{ $movement->created_at->translatedFormat('M j, Y H:i') }}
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
                                <td class="px-4 py-3.5 text-end font-semibold tabular-nums {{ $movement->type === \App\Models\StockMovement::TYPE_ENTRY ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                    {{ $movement->type === \App\Models\StockMovement::TYPE_ENTRY ? '+' : '−' }}{{ number_format($movement->quantity) }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-end text-xs tabular-nums text-slate-600 dark:text-slate-300">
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
                                        :title="__('app.movements.empty_title')"
                                        :description="__('app.movements.empty_desc')"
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
