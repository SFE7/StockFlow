@props([
    'id',
    'title',
    'maxWidth' => 'max-w-lg',
])

<div id="{{ $id }}" data-modal class="fixed inset-0 z-50 hidden flex items-center justify-center p-4" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-950/45 backdrop-blur-xs" data-modal-close></div>
    <div class="sf-glass-strong relative z-10 w-full {{ $maxWidth }} rounded-2xl p-6">
        <div class="flex items-center justify-between gap-4 border-b border-slate-200/70 pb-4 dark:border-white/10">
            <h3 class="text-base font-semibold text-slate-900 dark:text-white">{{ $title }}</h3>
            <button type="button" data-modal-close class="rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-900/5 hover:text-slate-700 dark:hover:bg-white/10 dark:hover:text-white" aria-label="Close">
                <i data-lucide="x" class="h-4 w-4"></i>
            </button>
        </div>
        <div class="mt-5">
            {{ $slot }}
        </div>
    </div>
</div>
