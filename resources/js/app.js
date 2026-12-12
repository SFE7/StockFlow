import './bootstrap';
import { createIcons, icons } from 'lucide';
import Chart from 'chart.js/auto';

const THEME_KEY = 'stockflow_theme';
const SIDEBAR_KEY = 'stockflow_sidebar_collapsed';

function initIcons() {
    createIcons({ icons });
}

function getActiveTheme() {
    return document.documentElement.classList.contains('dark') ? 'dark' : 'light';
}

function i18n(key, fallback) {
    return (window.StockFlowI18n && window.StockFlowI18n[key]) || fallback;
}

function syncThemeButtons() {
    const isDark = getActiveTheme() === 'dark';
    document.querySelectorAll('[data-theme-label]').forEach((el) => {
        el.textContent = isDark ? i18n('themeDark', 'Dark') : i18n('themeLight', 'Light');
    });
    document.querySelectorAll('[data-theme-toggle-btn]').forEach((btn) => {
        const label = isDark ? i18n('toLight', 'Switch to light theme') : i18n('toDark', 'Switch to dark theme');
        btn.setAttribute('aria-label', label);
        btn.setAttribute('title', label);
    });
    document.querySelectorAll('[data-theme-choice]').forEach((btn) => {
        const active = btn.getAttribute('data-theme-choice') === (isDark ? 'dark' : 'light');
        btn.setAttribute('aria-pressed', active ? 'true' : 'false');
        btn.classList.toggle('ring-2', active);
        btn.classList.toggle('ring-slate-900', active && !isDark);
        btn.classList.toggle('dark:ring-white', active && isDark);
    });
}

window.setStockFlowTheme = function setStockFlowTheme(theme) {
    const resolved = theme === 'dark' ? 'dark' : 'light';
    localStorage.setItem(THEME_KEY, resolved);
    document.documentElement.classList.toggle('dark', resolved === 'dark');
    syncThemeButtons();
    window.dispatchEvent(new CustomEvent('stockflow:theme-changed', { detail: { theme: resolved } }));
};

window.toggleStockFlowTheme = function toggleStockFlowTheme() {
    window.setStockFlowTheme(getActiveTheme() === 'dark' ? 'light' : 'dark');
};

function initSidebar() {
    const collapseBtn = document.getElementById('sf-sidebar-collapse-btn');
    const mobileOpenBtn = document.getElementById('sf-mobile-menu-btn');
    const mobileCloseBtn = document.getElementById('sf-sidebar-close-btn');
    const backdrop = document.getElementById('sf-sidebar-backdrop');
    const sidebar = document.getElementById('sf-sidebar');

    if (localStorage.getItem(SIDEBAR_KEY) === 'true') {
        document.documentElement.classList.add('sf-sidebar-collapsed');
    }

    collapseBtn?.addEventListener('click', () => {
        const collapsed = document.documentElement.classList.toggle('sf-sidebar-collapsed');
        localStorage.setItem(SIDEBAR_KEY, collapsed ? 'true' : 'false');
    });

    function openMobileDrawer() {
        sidebar?.classList.remove('-translate-x-full');
        backdrop?.classList.remove('hidden');
        document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
    }

    function closeMobileDrawer() {
        sidebar?.classList.add('-translate-x-full');
        backdrop?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
    }

    mobileOpenBtn?.addEventListener('click', openMobileDrawer);
    mobileCloseBtn?.addEventListener('click', closeMobileDrawer);
    backdrop?.addEventListener('click', closeMobileDrawer);
}

function initDropdowns() {
    const triggers = document.querySelectorAll('[data-dropdown-toggle]');

    function closeAll(exceptId = null) {
        document.querySelectorAll('[data-dropdown-menu]').forEach((menu) => {
            if (menu.id !== exceptId) {
                menu.classList.add('hidden');
            }
        });
        triggers.forEach((btn) => {
            const targetId = btn.getAttribute('data-dropdown-toggle');
            btn.setAttribute('aria-expanded', targetId === exceptId ? 'true' : 'false');
        });
    }

    triggers.forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const targetId = btn.getAttribute('data-dropdown-toggle');
            const menu = document.getElementById(targetId);
            if (!menu) return;
            const willOpen = menu.classList.contains('hidden');
            closeAll(willOpen ? targetId : null);
            if (willOpen) {
                menu.classList.remove('hidden');
            }
        });
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('[data-dropdown-menu]') && !e.target.closest('[data-dropdown-toggle]')) {
            closeAll();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeAll();
        }
    });
}

function initGlobalSearch() {
    const input = document.getElementById('sf-global-search');
    const resultsBox = document.getElementById('sf-global-search-results');
    if (!input || !resultsBox) return;

    let debounceTimer = null;
    let controller = null;

    function hideResults() {
        resultsBox.classList.add('hidden');
    }

    input.addEventListener('input', () => {
        const query = input.value.trim();
        clearTimeout(debounceTimer);

        if (query.length < 2) {
            hideResults();
            resultsBox.innerHTML = '';
            return;
        }

        debounceTimer = setTimeout(async () => {
            if (controller) controller.abort();
            controller = new AbortController();

            try {
                const url = new URL(input.dataset.searchUrl, window.location.origin);
                url.searchParams.set('q', query);
                const res = await fetch(url.toString(), {
                    headers: { Accept: 'application/json' },
                    signal: controller.signal,
                });
                if (!res.ok) return;
                const data = await res.json();
                renderResults(data.items || [], query);
            } catch (err) {
                if (err.name !== 'AbortError') {
                    hideResults();
                }
            }
        }, 180);
    });

    function renderResults(items, query) {
        if (items.length === 0) {
            resultsBox.innerHTML = `
                <div class="px-4 py-4 text-center text-sm text-slate-500 dark:text-slate-400">
                    ${escapeHtml(i18n('noMatches', 'No products found for'))} "<span class="font-medium text-slate-800 dark:text-slate-200">${escapeHtml(query)}</span>"
                </div>
            `;
            resultsBox.classList.remove('hidden');
            return;
        }

        resultsBox.innerHTML = items.map((item) => {
            const badge = item.status === 'out_of_stock'
                ? `<span class="rounded-full bg-rose-500/10 px-2 py-0.5 text-[11px] font-semibold text-rose-600 dark:text-rose-400">${escapeHtml(i18n('outOfStock', 'Out of Stock'))}</span>`
                : item.status === 'low_stock'
                    ? `<span class="rounded-full bg-amber-500/10 px-2 py-0.5 text-[11px] font-semibold text-amber-600 dark:text-amber-400">${escapeHtml(i18n('lowStock', 'Low Stock'))}</span>`
                    : `<span class="rounded-full bg-emerald-500/10 px-2 py-0.5 text-[11px] font-semibold text-emerald-600 dark:text-emerald-400">${escapeHtml(i18n('inStock', 'In Stock'))}</span>`;

            return `
                <a href="${item.url}" class="flex items-center justify-between gap-3 px-4 py-2.5 text-sm transition hover:bg-slate-900/5 dark:hover:bg-white/5">
                    <div class="min-w-0">
                        <p class="truncate font-medium text-slate-900 dark:text-slate-100">${escapeHtml(item.name)}</p>
                        <p class="truncate text-xs text-slate-500 dark:text-slate-400">SKU ${escapeHtml(item.sku)} · ${escapeHtml(item.category)}</p>
                    </div>
                    <div class="flex shrink-0 items-center gap-2">
                        <span class="text-xs font-semibold tabular-nums text-slate-700 dark:text-slate-300">${item.quantity}</span>
                        ${badge}
                    </div>
                </a>
            `;
        }).join('') + `
            <a href="/products?search=${encodeURIComponent(query)}" class="block border-t border-slate-200/70 px-4 py-2.5 text-center text-xs font-semibold text-slate-700 transition hover:bg-slate-900/5 dark:border-white/10 dark:text-slate-300 dark:hover:bg-white/5">
                ${escapeHtml(i18n('viewAllMatching', 'View all matching products'))}
            </a>
        `;

        resultsBox.classList.remove('hidden');
    }

    document.addEventListener('click', (e) => {
        if (!e.target.closest('#sf-global-search-wrapper')) {
            hideResults();
        }
    });
}

function escapeHtml(str) {
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function initConfirmModal() {
    const modal = document.getElementById('sf-confirm-modal');
    const titleEl = document.getElementById('sf-confirm-title');
    const messageEl = document.getElementById('sf-confirm-message');
    const confirmBtn = document.getElementById('sf-confirm-accept');
    const cancelBtns = document.querySelectorAll('[data-confirm-cancel]');
    let pendingForm = null;

    if (!modal) return;

    function openModal(form, title, message) {
        pendingForm = form;
        titleEl.textContent = title || i18n('confirmTitle', 'Confirm action');
        messageEl.textContent = message || i18n('confirmDefault', 'Are you sure you want to continue?');
        modal.classList.remove('hidden');
        confirmBtn.focus();
    }

    function closeModal() {
        modal.classList.add('hidden');
        pendingForm = null;
    }

    document.addEventListener('submit', (e) => {
        const form = e.target.closest('form[data-confirm]');
        if (!form || form.dataset.confirmed === 'true') return;
        e.preventDefault();
        openModal(form, form.dataset.confirmTitle, form.dataset.confirm);
    });

    confirmBtn?.addEventListener('click', () => {
        if (!pendingForm) return;
        pendingForm.dataset.confirmed = 'true';
        pendingForm.submit();
        closeModal();
    });

    cancelBtns.forEach((btn) => btn.addEventListener('click', closeModal));
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
}

function initModals() {
    document.querySelectorAll('[data-modal-open]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const modal = document.getElementById(trigger.getAttribute('data-modal-open'));
            modal?.classList.remove('hidden');
        });
    });

    document.querySelectorAll('[data-modal-close]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const modal = trigger.closest('[data-modal]');
            modal?.classList.add('hidden');
        });
    });
}

function initToasts() {
    document.querySelectorAll('[data-toast]').forEach((toast) => {
        const closeBtn = toast.querySelector('[data-toast-close]');
        const dismiss = () => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(-6px)';
            setTimeout(() => toast.remove(), 220);
        };
        closeBtn?.addEventListener('click', dismiss);
        setTimeout(dismiss, 5500);
    });
}

function initDashboardCharts() {
    const distCanvas = document.getElementById('sf-distribution-chart');
    const timelineCanvas = document.getElementById('sf-timeline-chart');
    if (!distCanvas && !timelineCanvas) return;

    const chartInstances = [];

    function chartTheme() {
        const isDark = getActiveTheme() === 'dark';
        return {
            text: isDark ? '#94a3b8' : '#64748b',
            grid: isDark ? 'rgba(255, 255, 255, 0.06)' : 'rgba(15, 23, 42, 0.06)',
            tooltipBg: isDark ? 'rgba(15, 15, 20, 0.94)' : 'rgba(255, 255, 255, 0.96)',
            tooltipText: isDark ? '#f8fafc' : '#0f172a',
            tooltipBorder: isDark ? 'rgba(255, 255, 255, 0.12)' : 'rgba(15, 23, 42, 0.08)',
        };
    }

    function buildCharts() {
        while (chartInstances.length) {
            chartInstances.pop().destroy();
        }
        const t = chartTheme();

        if (distCanvas) {
            const payload = JSON.parse(distCanvas.dataset.chart || '{}');
            const total = (payload.inStock || 0) + (payload.lowStock || 0) + (payload.outOfStock || 0);
            chartInstances.push(new Chart(distCanvas, {
                type: 'doughnut',
                data: {
                    labels: [i18n('inStock', 'In Stock'), i18n('lowStock', 'Low Stock'), i18n('outOfStock', 'Out of Stock')],
                    datasets: [{
                        data: total > 0 ? [payload.inStock, payload.lowStock, payload.outOfStock] : [1],
                        backgroundColor: total > 0
                            ? ['#10b981', '#f59e0b', '#ef4444']
                            : ['rgba(148, 163, 184, 0.25)'],
                        borderWidth: 0,
                        hoverOffset: 4,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '72%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            enabled: total > 0,
                            backgroundColor: t.tooltipBg,
                            titleColor: t.tooltipText,
                            bodyColor: t.tooltipText,
                            borderColor: t.tooltipBorder,
                            borderWidth: 1,
                            padding: 10,
                            cornerRadius: 10,
                        },
                    },
                },
            }));
        }

        if (timelineCanvas) {
            const payload = JSON.parse(timelineCanvas.dataset.chart || '{}');
            chartInstances.push(new Chart(timelineCanvas, {
                type: 'bar',
                data: {
                    labels: payload.labels || [],
                    datasets: [
                        {
                            label: i18n('chartIn', 'Stock IN'),
                            data: payload.in || [],
                            backgroundColor: 'rgba(16, 185, 129, 0.85)',
                            borderRadius: 6,
                            maxBarThickness: 18,
                        },
                        {
                            label: i18n('chartOut', 'Stock OUT'),
                            data: payload.out || [],
                            backgroundColor: 'rgba(244, 63, 94, 0.82)',
                            borderRadius: 6,
                            maxBarThickness: 18,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: t.text, font: { size: 11 } },
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: t.grid },
                            ticks: { color: t.text, precision: 0, font: { size: 11 } },
                        },
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                            align: 'end',
                            labels: {
                                color: t.text,
                                boxWidth: 10,
                                boxHeight: 10,
                                usePointStyle: true,
                                pointStyle: 'circle',
                            },
                        },
                        tooltip: {
                            backgroundColor: t.tooltipBg,
                            titleColor: t.tooltipText,
                            bodyColor: t.tooltipText,
                            borderColor: t.tooltipBorder,
                            borderWidth: 1,
                            padding: 10,
                            cornerRadius: 10,
                        },
                    },
                },
            }));
        }
    }

    buildCharts();
    window.addEventListener('stockflow:theme-changed', buildCharts);
}

function initFaqAccordion() {
    document.querySelectorAll('[data-faq-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const item = btn.closest('.sf-faq-item');
            if (!item) return;
            const isOpen = item.getAttribute('data-open') === 'true';

            document.querySelectorAll('.sf-faq-item').forEach((other) => {
                other.setAttribute('data-open', 'false');
                other.querySelector('[data-faq-toggle]')?.setAttribute('aria-expanded', 'false');
            });

            if (!isOpen) {
                item.setAttribute('data-open', 'true');
                btn.setAttribute('aria-expanded', 'true');
            }
        });
    });
}

function initScrollReveal() {
    const items = document.querySelectorAll('.sf-reveal');
    if (!items.length) return;

    if (!('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    items.forEach((el) => observer.observe(el));
}

function initPasswordToggles() {
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.getAttribute('data-toggle-password'));
            if (!input) return;
            const showing = input.type === 'text';
            input.type = showing ? 'password' : 'text';
            btn.querySelector('[data-eye-open]')?.classList.toggle('hidden', !showing);
            btn.querySelector('[data-eye-closed]')?.classList.toggle('hidden', showing);
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initIcons();
    syncThemeButtons();
    initSidebar();
    initDropdowns();
    initGlobalSearch();
    initConfirmModal();
    initModals();
    initToasts();
    initDashboardCharts();
    initFaqAccordion();
    initScrollReveal();
    initPasswordToggles();
});
