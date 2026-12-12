@extends('layouts.app')

@section('title', 'Dashboard · StockFlow')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm font-medium text-indigo-700">Overview</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight">Inventory dashboard</h1>
            <p class="mt-1 text-sm text-slate-500">A live view of products, stock, and inventory value.</p>
        </div>
        <a href="{{ route('products.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">Add product</a>
    </div>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total products</p>
            <p class="mt-2 text-3xl font-bold tracking-tight">{{ number_format($totals->total_products) }}</p>
        </article>
        <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total stock units</p>
            <p class="mt-2 text-3xl font-bold tracking-tight">{{ number_format($totals->total_stock_units) }}</p>
        </article>
        <article class="rounded-xl border border-amber-200 bg-amber-50 p-5 shadow-sm">
            <p class="text-sm font-medium text-amber-800">Low-stock products</p>
            <p class="mt-2 text-3xl font-bold tracking-tight text-amber-950">{{ number_format($lowStockCount) }}</p>
        </article>
        <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Inventory value</p>
            <p class="mt-2 text-3xl font-bold tracking-tight">{{ number_format((float) $totals->inventory_value, 2) }}</p>
            <p class="mt-1 text-xs text-slate-500">Stock units × unit price</p>
        </article>
    </section>

    <section class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <div><h2 class="font-semibold">Low-stock products</h2><p class="mt-1 text-sm text-slate-500">At or below their reorder threshold</p></div>
                <a href="{{ route('products.index') }}" class="text-sm font-medium text-indigo-700 hover:text-indigo-900">All products</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($lowStockProducts as $product)
                    <a href="{{ route('products.movements.index', $product) }}" class="flex items-center justify-between gap-4 px-5 py-3 hover:bg-slate-50">
                        <div><p class="font-medium">{{ $product->name }}</p><p class="text-xs text-slate-500">{{ $product->sku }} · {{ $product->category->name }}</p></div>
                        <span class="whitespace-nowrap text-sm font-semibold text-amber-700">{{ number_format($product->quantity) }} / {{ number_format($product->min_stock) }}</span>
                    </a>
                @empty
                    <p class="px-5 py-8 text-center text-sm text-slate-500">No products need restocking.</p>
                @endforelse
            </div>
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="font-semibold">Recent stock movements</h2>
                <p class="mt-1 text-sm text-slate-500">The latest inventory entries and exits</p>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($recentMovements as $movement)
                    <a href="{{ route('products.movements.index', $movement->product) }}" class="flex items-center justify-between gap-4 px-5 py-3 hover:bg-slate-50">
                        <div><p class="font-medium">{{ $movement->product->name }}</p><p class="text-xs text-slate-500">{{ $movement->created_at->format('M j, Y H:i') }}</p></div>
                        <span class="whitespace-nowrap text-sm font-semibold {{ $movement->type === \App\Models\StockMovement::TYPE_ENTRY ? 'text-emerald-700' : 'text-rose-700' }}">{{ $movement->type === \App\Models\StockMovement::TYPE_ENTRY ? '+' : '−' }}{{ number_format($movement->quantity) }} {{ $movement->type === \App\Models\StockMovement::TYPE_ENTRY ? 'entry' : 'exit' }}</span>
                    </a>
                @empty
                    <p class="px-5 py-8 text-center text-sm text-slate-500">No stock movements recorded yet.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
