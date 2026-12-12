@extends('layouts.app')

@section('title', 'Stock movements · StockFlow')

@section('content')
    <div class="mb-6">
        <a href="{{ route('products.index') }}" class="text-sm font-medium text-indigo-700 hover:text-indigo-900">← Products</a>
        <div class="mt-3 flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="text-sm font-medium text-indigo-700">SKU {{ $product->sku }}</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight">{{ $product->name }}</h1>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white px-5 py-3 text-right shadow-sm">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Available stock</p>
                <p class="text-2xl font-bold tabular-nums">{{ number_format($product->quantity) }}</p>
            </div>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.5fr)]">
        <section class="h-fit rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-lg font-semibold">Record a movement</h2>
            <p class="mt-1 text-sm text-slate-500">Entries add stock; exits cannot exceed what is available.</p>
            <form method="POST" action="{{ route('products.movements.store', $product) }}" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label for="type" class="mb-1 block text-sm font-medium text-slate-700">Movement type</label>
                    <select id="type" name="type" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                        <option value="entry" @selected(old('type') === 'entry')>Entry — add stock</option>
                        <option value="exit" @selected(old('type') === 'exit')>Exit — remove stock</option>
                    </select>
                    @error('type') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="quantity" class="mb-1 block text-sm font-medium text-slate-700">Quantity</label>
                    <input id="quantity" name="quantity" type="number" min="1" step="1" value="{{ old('quantity') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                    @error('quantity') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="description" class="mb-1 block text-sm font-medium text-slate-700">Note <span class="font-normal text-slate-400">(optional)</span></label>
                    <textarea id="description" name="description" rows="3" maxlength="2000" class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">{{ old('description') }}</textarea>
                    @error('description') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
                <button class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Record movement</button>
            </form>
        </section>

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="font-semibold">Movement history</h2>
                <p class="mt-1 text-sm text-slate-500">Every stock change is recorded with its before and after quantity.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr><th class="px-5 py-3">Date</th><th class="px-5 py-3">Type</th><th class="px-5 py-3 text-right">Change</th><th class="px-5 py-3 text-right">Stock</th><th class="px-5 py-3">Note</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($movements as $movement)
                            <tr>
                                <td class="whitespace-nowrap px-5 py-3 text-slate-600">{{ $movement->created_at->format('M j, Y H:i') }}</td>
                                <td class="px-5 py-3">
                                    <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $movement->type === \App\Models\StockMovement::TYPE_ENTRY ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">{{ $movement->type === \App\Models\StockMovement::TYPE_ENTRY ? 'Entry' : 'Exit' }}</span>
                                </td>
                                <td class="px-5 py-3 text-right font-medium tabular-nums">{{ $movement->type === \App\Models\StockMovement::TYPE_ENTRY ? '+' : '−' }}{{ number_format($movement->quantity) }}</td>
                                <td class="whitespace-nowrap px-5 py-3 text-right tabular-nums">{{ $movement->quantity_before === null ? '—' : number_format($movement->quantity_before).' → '.number_format($movement->quantity_after) }}</td>
                                <td class="max-w-48 truncate px-5 py-3 text-slate-600" title="{{ $movement->description }}">{{ $movement->description ?: '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-10 text-center text-slate-500">No stock movements yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($movements->hasPages())
                <div class="border-t border-slate-100 px-5 py-4">{{ $movements->links() }}</div>
            @endif
        </section>
    </div>
@endsection
