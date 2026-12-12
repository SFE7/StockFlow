@php
    $user = auth()->user();
    $stage = $user?->onboarding_stage ?? 'completed';
    $step = (int) ($user?->onboarding_step ?? 0);
@endphp

@if ($user && $stage !== \App\Models\User::ONBOARDING_COMPLETED)
    @php
        $tourSteps = [
            ['target' => 'add-product', 'sidebar' => false, 'title' => __('app.onboarding.steps.add_product_title'), 'desc' => __('app.onboarding.steps.add_product_desc')],
            ['target' => 'inventory', 'sidebar' => true, 'title' => __('app.onboarding.steps.inventory_title'), 'desc' => __('app.onboarding.steps.inventory_desc')],
            ['target' => 'categories', 'sidebar' => true, 'title' => __('app.onboarding.steps.categories_title'), 'desc' => __('app.onboarding.steps.categories_desc')],
            ['target' => 'stock-movements', 'sidebar' => true, 'title' => __('app.onboarding.steps.movements_title'), 'desc' => __('app.onboarding.steps.movements_desc')],
            ['target' => 'stock-chart', 'sidebar' => false, 'title' => __('app.onboarding.steps.chart_title'), 'desc' => __('app.onboarding.steps.chart_desc')],
            ['target' => 'low-stock-alerts', 'sidebar' => false, 'title' => __('app.onboarding.steps.alerts_title'), 'desc' => __('app.onboarding.steps.alerts_desc')],
            ['target' => 'reports', 'sidebar' => true, 'title' => __('app.onboarding.steps.reports_title'), 'desc' => __('app.onboarding.steps.reports_desc')],
            ['target' => 'search', 'sidebar' => false, 'title' => __('app.onboarding.steps.search_title'), 'desc' => __('app.onboarding.steps.search_desc')],
            ['target' => 'controls', 'sidebar' => false, 'title' => __('app.onboarding.steps.controls_title'), 'desc' => __('app.onboarding.steps.controls_desc')],
        ];
        $onboardingConfig = [
            'stage' => $stage,
            'step' => $step,
            'progressUrl' => route('onboarding.progress'),
            'steps' => $tourSteps,
            'labels' => [
                'next' => __('app.onboarding.intro_next'),
                'startTour' => __('app.onboarding.intro_start_tour'),
                'finish' => __('app.onboarding.finish'),
            ],
        ];
    @endphp

    <div id="sf-onboarding-root" data-onboarding='@json($onboardingConfig, JSON_UNESCAPED_UNICODE)'>
        {{-- PART 1: THREE-CARD INTRO (CANNOT BE SKIPPED) --}}
        <div
            id="sf-intro-overlay"
            class="fixed inset-0 z-[60] flex items-center justify-center overflow-y-auto bg-slate-950/55 p-4 backdrop-blur-lg dark:bg-black/75 {{ $stage === 'intro' ? '' : 'hidden' }}"
            role="dialog"
            aria-modal="true"
            aria-labelledby="sf-intro-heading"
        >
            <div class="mx-auto w-full max-w-5xl py-6">
                <div class="text-center">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#f0b4db]">
                        {{ __('app.onboarding.intro_eyebrow') }}
                    </p>
                    <h2 id="sf-intro-heading" class="mt-2 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        {{ __('app.onboarding.intro_heading') }}
                    </h2>
                </div>

                {{-- 3 Cards + Connecting Arrows (Row on Desktop, Column on Mobile) --}}
                <div class="mt-8 flex flex-col items-center justify-center gap-3 md:flex-row md:items-stretch md:gap-4">
                    {{-- Card 1 --}}
                    <article data-intro-card="0" class="sf-topbar sf-intro-card flex w-full max-w-xs flex-col justify-between p-6 text-white md:flex-1">
                        <div>
                            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#983275]/25 text-[#f0c0df]">
                                <i data-lucide="package-plus" class="h-5 w-5"></i>
                            </div>
                            <h3 class="mt-4 text-lg font-bold text-white">{{ __('app.onboarding.card_1_title') }}</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-slate-200">{{ __('app.onboarding.card_1_desc') }}</p>
                        </div>
                        <span class="mt-5 text-[11px] font-semibold tabular-nums text-white/50">01</span>
                    </article>

                    {{-- Arrow 1 --}}
                    <div data-intro-arrow="0" class="sf-intro-arrow flex items-center justify-center opacity-0">
                        <svg class="sf-intro-arrow-svg hidden h-6 w-12 md:block sf-rtl-flip" viewBox="0 0 48 24" fill="none" aria-hidden="true">
                            <path class="sf-arrow-path" d="M2 12H44M44 12L36 5M44 12L36 19" stroke="#f0b4db" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <svg class="sf-intro-arrow-svg h-10 w-6 md:hidden" viewBox="0 0 24 40" fill="none" aria-hidden="true">
                            <path class="sf-arrow-path" d="M12 2V36M12 36L5 28M12 36L19 28" stroke="#f0b4db" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>

                    {{-- Card 2 --}}
                    <article data-intro-card="1" class="sf-topbar sf-intro-card sf-intro-hidden flex w-full max-w-xs flex-col justify-between p-6 text-white md:flex-1">
                        <div>
                            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-500/20 text-emerald-300">
                                <i data-lucide="arrow-left-right" class="h-5 w-5"></i>
                            </div>
                            <h3 class="mt-4 text-lg font-bold text-white">{{ __('app.onboarding.card_2_title') }}</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-slate-200">{{ __('app.onboarding.card_2_desc') }}</p>
                        </div>
                        <span class="mt-5 text-[11px] font-semibold tabular-nums text-white/50">02</span>
                    </article>

                    {{-- Arrow 2 --}}
                    <div data-intro-arrow="1" class="sf-intro-arrow flex items-center justify-center opacity-0">
                        <svg class="sf-intro-arrow-svg hidden h-6 w-12 md:block sf-rtl-flip" viewBox="0 0 48 24" fill="none" aria-hidden="true">
                            <path class="sf-arrow-path" d="M2 12H44M44 12L36 5M44 12L36 19" stroke="#f0b4db" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <svg class="sf-intro-arrow-svg h-10 w-6 md:hidden" viewBox="0 0 24 40" fill="none" aria-hidden="true">
                            <path class="sf-arrow-path" d="M12 2V36M12 36L5 28M12 36L19 28" stroke="#f0b4db" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>

                    {{-- Card 3 --}}
                    <article data-intro-card="2" class="sf-topbar sf-intro-card sf-intro-hidden flex w-full max-w-xs flex-col justify-between p-6 text-white md:flex-1">
                        <div>
                            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-amber-500/20 text-amber-300">
                                <i data-lucide="bell-ring" class="h-5 w-5"></i>
                            </div>
                            <h3 class="mt-4 text-lg font-bold text-white">{{ __('app.onboarding.card_3_title') }}</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-slate-200">{{ __('app.onboarding.card_3_desc') }}</p>
                        </div>
                        <span class="mt-5 text-[11px] font-semibold tabular-nums text-white/50">03</span>
                    </article>
                </div>

                <div class="mt-8 flex justify-center">
                    <button id="sf-intro-next" type="button" class="sf-btn-glow rounded-full px-8 py-3 text-sm font-semibold cursor-pointer">
                        {{ __('app.onboarding.intro_next') }}
                    </button>
                </div>
            </div>
        </div>

        {{-- PART 2: GUIDED TOUR (CAN BE SKIPPED) --}}
        <div id="sf-tour-layer" class="{{ $stage === 'tour' ? '' : 'hidden' }}" role="dialog" aria-modal="true" aria-labelledby="sf-tour-title">
            {{-- 4-panel blurred & dimmed curtain around the sharp target --}}
            <div id="sf-tour-curtain-top" class="sf-tour-curtain"></div>
            <div id="sf-tour-curtain-bottom" class="sf-tour-curtain"></div>
            <div id="sf-tour-curtain-left" class="sf-tour-curtain"></div>
            <div id="sf-tour-curtain-right" class="sf-tour-curtain"></div>

            {{-- Full-page interaction blocker --}}
            <div id="sf-tour-blocker" class="fixed inset-0 z-[56]"></div>

            {{-- Gliding plum spotlight ring --}}
            <div id="sf-tour-ring" class="sf-tour-ring"></div>

            {{-- Tooltip (Desktop) / Bottom Sheet (Mobile) --}}
            <div id="sf-tour-tooltip" class="sf-glass-strong sf-tour-tooltip">
                <div class="flex items-center justify-between gap-3">
                    <span id="sf-tour-progress" class="rounded-full bg-[#983275]/15 px-2.5 py-0.5 text-[11px] font-bold tabular-nums text-[#811d5e] dark:bg-[#983275]/25 dark:text-[#f0b4db]">
                        1 / 9
                    </span>
                    <button id="sf-tour-skip" type="button" class="text-xs font-semibold text-slate-500 transition hover:text-slate-900 dark:text-slate-400 dark:hover:text-white cursor-pointer">
                        {{ __('app.onboarding.skip') }}
                    </button>
                </div>

                <h3 id="sf-tour-title" class="mt-3 text-base font-bold text-slate-900 dark:text-white"></h3>
                <p id="sf-tour-desc" class="mt-1 text-sm leading-relaxed text-slate-600 dark:text-slate-300"></p>

                <div class="mt-5 flex items-center justify-between gap-2">
                    <x-button id="sf-tour-back" variant="secondary" size="sm">
                        {{ __('app.onboarding.back') }}
                    </x-button>
                    <button id="sf-tour-next" type="button" class="sf-btn-glow rounded-full px-5 py-2 text-xs font-semibold cursor-pointer">
                        {{ __('app.onboarding.next') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
@endif
