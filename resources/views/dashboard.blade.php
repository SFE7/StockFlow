@extends('layouts.app')

@section('title', 'Dashboard · StockFlow')
@section('page_title', 'Dashboard')

@section('content')
    <x-page-header
        eyebrow="Overview"
        title="Inventory Dashboard"
        description="Live operational snapshot of your catalog, stock health, and recent movements."
    >
        <x-slot:actions>
            <x-button variant="secondary" size="sm" :href="route('movements.index')">
                <i data-lucide="arrow-left-right" class="h-4 w-4"></i>
                <span>Stock Movements</span>
            </x-button>
            <x-button variant="primary" size="sm" :href="route('products.create')">
                <i data-lucide="plus" class="h-4 w-4"></i>
                <span>Add Product</span>
            </x-button>
        </x-slot:actions>
    </x-page-header>

    {{-- 4 Main Statistics Cards --}}
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card
            label="Total Products"
            :value="number_format((int) $totals->total_products)"
            icon="package"
            accent="slate"
            :subtext="'Catalog value: $'.number_format((float) $totals->inventory_value, 2)"
            :href="route('products.index')"
        />
        <x-stat-card
            label="Total Stock Units"
            :value="number_format((int) $totals->total_stock_units)"
            icon="boxes"
            accent="emerald"
            subtext="Units across all SKUs"
            :href="route('reports.index')"
        />
        <x-stat-card
            label="Low Stock Products"
            :value="number_format($lowStockCount)"
            icon="alert-triangle"
            accent="amber"
            subtext="At or below min threshold"
            :href="route('products.index', ['status' => 'low_stock'])"
        />
        <x-stat-card
            label="Out of Stock Products"
            :value="number_format($outOfStockCount)"
            icon="package-x"
            accent="rose"
            subtext="Requires restocking"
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
                <p class="text-sm font-semibold text-slate-900 dark:text-white">Add Product</p>
                <p class="truncate text-xs text-slate-500 dark:text-slate-400">Create a new SKU</p>
            </div>
        </a>

        <a href="{{ route('movements.index', ['preset' => 'entry']) }}" class="sf-card sf-card-hover flex items-center gap-3.5 p-4">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-500/15 text-emerald-600 dark:text-emerald-400">
                <i data-lucide="arrow-down-left" class="h-5 w-5"></i>
            </div>
            <div class="min-w-0">
                <p class="text-sm font-semibold text-slate-900 dark:text-white">Register Stock Entry</p>
                <p class="truncate text-xs text-slate-500 dark:text-slate-400">Receive inventory (IN)</p>
            </div>
        </a>

        <a href="{{ route('movements.index', ['preset' => 'exit']) }}" class="sf-card sf-card-hover flex items-center gap-3.5 p-4">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-rose-500/15 text-rose-600 dark:text-rose-400">
                <i data-lucide="arrow-up-right" class="h-5 w-5"></i>
            </div>
            <div class="min-w-0">
                <p class="text-sm font-semibold text-slate-900 dark:text-white">Register Stock Exit</p>
                <p class="truncate text-xs text-slate-500 dark:text-slate-400">Dispatch inventory (OUT)</p>
            </div>
        </a>

        <a href="{{ route('products.index') }}" class="sf-card sf-card-hover flex items-center gap-3.5 p-4">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-900/8 text-slate-700 dark:bg-white/10 dark:text-slate-200">
                <i data-lucide="list-filter" class="h-5 w-5"></i>
            </div>
            <div class="min-w-0">
                <p class="text-sm font-semibold text-slate-900 dark:text-white">View Inventory</p>
                <p class="truncate text-xs text-slate-500 dark:text-slate-400">Search & manage catalog</p>
            </div>
        </a>
    </section>

    {{-- Analytics Charts --}}
    <section class="mt-6 grid gap-6 lg:grid-cols-12">
        <div class="sf-card p-5 lg:col-span-5">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-slate-900 dark:text-white">Inventory Distribution</h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Stock health across all products</p>
                </div>
                <span class="rounded-full bg-slate-900/5 px-2.5 py-1 text-xs font-semibold text-slate-600 dark:bg-white/10 dark:text-slate-300">
                    {{ number_format((int) $totals->total_products) }} SKUs
                </span>
            </div>

            <div class="mt-5 grid items-center gap-5 sm:grid-cols-2">
                <div class="relative mx-auto h-44 w-44">
                    <canvas id="sf-distribution-chart" data-chart='@json($distributionChart)'></canvas>
                    <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-2xl font-bold tabular-nums text-slate-900 dark:text-white">{{ number_format((int) $totals->total_products) }}</span>
                        <span class="text-[11px] font-medium text-slate-500 dark:text-slate-400">Products</span>
                    </div>
                </div>

                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="flex items-center gap-2 text-slate-600 dark:text-slate-300">
                            <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                            In Stock
                        </span>
                        <span class="font-semibold tabular-nums text-slate-900 dark:text-white">{{ number_format($inStockCount) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="flex items-center gap-2 text-slate-600 dark:text-slate-300">
                            <span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span>
                            Low Stock
                        </span>
                        <span class="font-semibold tabular-nums text-slate-900 dark:text-white">{{ number_format($lowStockOnlyCount) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="flex items-center gap-2 text-slate-600 dark:text-slate-300">
                            <span class="h-2.5 w-2.5 rounded-full bg-rose-500"></span>
                            Out of Stock
                        </span>
                        <span class="font-semibold tabular-nums text-slate-900 dark:text-white">{{ number_format($outOfStockCount) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="sf-card p-5 lg:col-span-7">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-slate-900 dark:text-white">Stock Movements (Last 14 Days)</h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Daily units received vs dispatched</p>
                </div>
                <a href="{{ route('movements.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">
                    Full ledger →
                </a>
            </div>
            <div class="mt-4 h-52">
                <canvas id="sf-timeline-chart" data-chart='@json($movementTimeline)'></canvas>
            </div>
        </div>
    </section>

    {{-- Recent Movements & Low-stock Alerts --}}
    <section class="mt-6 grid gap-6 lg:grid-cols-12">
        {{-- Recent Stock Movements --}}
        <div class="sf-card overflow-hidden lg:col-span-7">
            <div class="flex items-center justify-between border-b border-slate-200/70 px-5 py-4 dark:border-white/10">
                <div>
                    <h2 class="text-base font-semibold text-slate-900 dark:text-white">Recent Stock Movements</h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Latest inventory entries and exits</p>
                </div>
                <a href="{{ route('movements.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">
                    View all →
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200/60 text-sm dark:divide-white/10">
                    <thead class="bg-slate-900/[0.02] text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:bg-white/[0.02] dark:text-slate-400">
                        <tr>
                            <th class="px-5 py-3">Product</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3 text-right">Qty</th>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-5 py-3">Description</th>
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
                                <td class="px-4 py-3.5 text-right font-semibold tabular-nums {{ $movement->type === \App\Models\StockMovement::TYPE_ENTRY ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                    {{ $movement->type === \App\Models\StockMovement::TYPE_ENTRY ? '+' : '−' }}{{ number_format($movement->quantity) }}
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap text-xs text-slate-500 dark:text-slate-400">
                                    {{ $movement->created_at->format('M j, H:i') }}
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
                                        title="No movements recorded yet"
                                        description="Record your first stock entry or exit to see real-time movement activity."
                                    />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Low-Stock Alerts --}}
        <div class="sf-card overflow-hidden lg:col-span-5">
            <div class="flex items-center justify-between border-b border-slate-200/70 px-5 py-4 dark:border-white/10">
                <div>
                    <h2 class="text-base font-semibold text-slate-900 dark:text-white">Low-Stock Alerts</h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Products at or below threshold</p>
                </div>
                <a href="{{ route('products.index', ['status' => 'low_stock']) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">
                    All alerts →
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
                            <i data-lucide="chevron-right" class="h-4 w-4 text-slate-400"></i>
                        </div>
                    </a>
                @empty
                    <x-empty-state
                        icon="check-circle-2"
                        title="Inventory levels healthy"
                        description="No products are currently at or below their minimum stock threshold."
                    />
                @endforelse
            </div>
        </div>
    </section>
@endsection
