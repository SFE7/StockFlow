@extends('layouts.app')

@section('title', 'Categories · StockFlow')
@section('page_title', 'Categories')

@php
    $breadcrumbs = [
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Categories'],
    ];
@endphp

@section('content')
    <x-page-header
        eyebrow="Organization"
        title="Product Categories"
        description="Organize your catalog and monitor stock distribution across categories."
    />

    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Create Category --}}
        <section class="sf-card h-fit p-5 lg:col-span-4">
            <h2 class="text-base font-semibold text-slate-900 dark:text-white">Create Category</h2>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Add a new category to group related products.</p>

            <form method="POST" action="{{ route('categories.store') }}" class="mt-5 space-y-4">
                @csrf
                <x-input
                    label="Category Name"
                    name="name"
                    :value="old('name')"
                    required
                    maxlength="100"
                    placeholder="e.g. Electronics"
                />
                <x-button type="submit" variant="primary" class="w-full">
                    <i data-lucide="plus" class="h-4 w-4"></i>
                    <span>Create Category</span>
                </x-button>
            </form>
        </section>

        {{-- Categories Table --}}
        <section class="sf-card overflow-hidden lg:col-span-8">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200/70 px-5 py-4 dark:border-white/10">
                <div>
                    <h2 class="text-base font-semibold text-slate-900 dark:text-white">All Categories</h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Categories with assigned products are protected from deletion.</p>
                </div>

                <form method="GET" action="{{ route('categories.index') }}" class="flex items-center gap-2">
                    <input
                        type="search"
                        name="search"
                        value="{{ $search ?? '' }}"
                        placeholder="Search categories..."
                        class="w-44 rounded-xl border border-slate-200/90 bg-white/80 px-3 py-1.5 text-xs text-slate-900 placeholder:text-slate-400 focus:border-slate-400 focus:outline-none dark:border-white/10 dark:bg-white/5 dark:text-white"
                    >
                    <x-button type="submit" variant="secondary" size="sm">Search</x-button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200/60 text-sm dark:divide-white/10">
                    <thead class="bg-slate-900/[0.02] text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:bg-white/[0.02] dark:text-slate-400">
                        <tr>
                            <th class="px-5 py-3.5">Category</th>
                            <th class="px-4 py-3.5 text-right">Products</th>
                            <th class="px-4 py-3.5 text-right">Total Units</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/60 dark:divide-white/10">
                        @forelse ($categories as $category)
                            <tr class="transition hover:bg-slate-900/[0.02] dark:hover:bg-white/[0.03]">
                                <td class="px-5 py-3.5">
                                    <form method="POST" action="{{ route('categories.update', $category) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PUT')
                                        <input
                                            type="text"
                                            name="name"
                                            value="{{ $category->name }}"
                                            required
                                            maxlength="100"
                                            class="w-full max-w-56 rounded-lg border border-transparent bg-transparent px-2 py-1 font-medium text-slate-900 transition hover:border-slate-200 focus:border-slate-400 focus:bg-white focus:outline-none dark:text-white dark:hover:border-white/15 dark:focus:bg-white/10"
                                        >
                                        <button type="submit" class="rounded-lg px-2 py-1 text-xs font-semibold text-slate-500 transition hover:bg-slate-900/5 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-white/10 dark:hover:text-white cursor-pointer" title="Save rename">
                                            Save
                                        </button>
                                    </form>
                                </td>
                                <td class="px-4 py-3.5 text-right tabular-nums">
                                    <a href="{{ route('products.index', ['category' => $category->name]) }}" class="rounded-full bg-slate-900/5 px-2.5 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-900/10 dark:bg-white/10 dark:text-slate-200">
                                        {{ number_format($category->products_count) }}
                                    </a>
                                </td>
                                <td class="px-4 py-3.5 text-right font-medium tabular-nums text-slate-700 dark:text-slate-300">
                                    {{ number_format((int) ($category->total_units ?? 0)) }}
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    @if ($category->products_count === 0)
                                        <form method="POST" action="{{ route('categories.destroy', $category) }}" class="inline" data-confirm="Delete category {{ $category->name }}?" data-confirm-title="Delete Category">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-500/10 dark:text-rose-400 cursor-pointer">
                                                Delete
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-400 dark:text-slate-500" title="Remove or reassign products before deleting">In use</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <x-empty-state
                                        icon="folder-tree"
                                        title="No categories found"
                                        description="Create your first category on the left to organize your inventory."
                                    />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($categories->hasPages())
                <div class="border-t border-slate-200/70 px-5 py-4 dark:border-white/10">
                    {{ $categories->links() }}
                </div>
            @endif
        </section>
    </div>
@endsection
