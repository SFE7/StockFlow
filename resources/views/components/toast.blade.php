@if (session('success'))
    <div data-toast class="sf-glass-strong mb-5 flex items-center justify-between gap-3 rounded-2xl border-emerald-500/25 px-4 py-3 text-sm text-emerald-800 transition duration-200 dark:border-emerald-500/30 dark:text-emerald-300" role="status">
        <div class="flex items-center gap-2.5">
            <i data-lucide="check-circle-2" class="h-4 w-4 shrink-0 text-emerald-600 dark:text-emerald-400"></i>
            <span>{{ session('success') }}</span>
        </div>
        <button type="button" data-toast-close class="rounded-lg p-1 text-emerald-700/70 hover:bg-emerald-500/10 hover:text-emerald-900 dark:text-emerald-300/70 dark:hover:text-emerald-100" aria-label="{{ __('app.common.dismiss') }}">
            <i data-lucide="x" class="h-4 w-4"></i>
        </button>
    </div>
@endif

@if ($errors->any())
    <div data-toast class="sf-glass-strong mb-5 rounded-2xl border-rose-500/25 px-4 py-3.5 text-sm text-rose-800 transition duration-200 dark:border-rose-500/30 dark:text-rose-300" role="alert">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-start gap-2.5">
                <i data-lucide="alert-circle" class="mt-0.5 h-4 w-4 shrink-0 text-rose-600 dark:text-rose-400"></i>
                <div>
                    <p class="font-semibold">{{ __('app.common.review_errors') }}</p>
                    <ul class="mt-1 list-inside list-disc space-y-0.5 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button type="button" data-toast-close class="rounded-lg p-1 text-rose-700/70 hover:bg-rose-500/10 dark:text-rose-300/70" aria-label="{{ __('app.common.dismiss') }}">
                <i data-lucide="x" class="h-4 w-4"></i>
            </button>
        </div>
    </div>
@endif
