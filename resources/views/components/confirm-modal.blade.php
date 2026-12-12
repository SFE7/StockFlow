<div id="sf-confirm-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="sf-confirm-title">
    <div class="fixed inset-0 bg-slate-950/40 backdrop-blur-xs" data-confirm-cancel></div>
    <div class="sf-glass-strong relative z-10 w-full max-w-md rounded-2xl p-6">
        <div class="flex items-start gap-3.5">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-rose-500/15 text-rose-600 dark:text-rose-400">
                <i data-lucide="alert-triangle" class="h-5 w-5"></i>
            </div>
            <div>
                <h3 id="sf-confirm-title" class="text-base font-semibold text-slate-900 dark:text-white">{{ __('app.common.confirm_action') }}</h3>
                <p id="sf-confirm-message" class="mt-1.5 text-sm text-slate-600 dark:text-slate-300">{{ __('app.common.confirm_default') }}</p>
            </div>
        </div>
        <div class="mt-6 flex justify-end gap-2.5">
            <x-button variant="secondary" size="sm" data-confirm-cancel>{{ __('app.common.cancel') }}</x-button>
            <x-button id="sf-confirm-accept" variant="danger" size="sm">{{ __('app.common.confirm') }}</x-button>
        </div>
    </div>
</div>
