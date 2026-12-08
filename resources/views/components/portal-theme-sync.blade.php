@once
<style>
    .portal-theme-btn {
        width: 36px;
        height: 36px;
        border-radius: 9999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #1e293b;
        font-size: 16px;
        transition: all 0.2s ease;
        box-shadow: 0 1px 4px rgba(15, 23, 42, 0.08);
        flex-shrink: 0;
    }

    .portal-theme-btn--dark-header {
        background: rgba(15, 23, 42, 0.45);
        border-color: rgba(255, 255, 255, 0.3);
        color: #ffffff;
    }

    .portal-theme-btn:hover {
        transform: translateY(-1px);
    }

    html.ks3m-portal-dark .portal-theme-btn {
        background: #1e293b;
        border-color: #334155;
        color: #fde047;
    }

    html.ks3m-portal-dark body,
    html.ks3m-portal-dark .min-h-screen.bg-gray-100,
    html.ks3m-portal-dark .bg-slate-50.min-h-screen {
        background-color: #091326 !important;
        color: #e2e8f0 !important;
    }

    html.ks3m-portal-dark nav.bg-white,
    html.ks3m-portal-dark header.bg-white {
        background-color: #0f1d36 !important;
        border-color: #1e3357 !important;
        color: #f1f5f9 !important;
    }

    html.ks3m-portal-dark nav a,
    html.ks3m-portal-dark header h2,
    html.ks3m-portal-dark main h1,
    html.ks3m-portal-dark main h2,
    html.ks3m-portal-dark main h3,
    html.ks3m-portal-dark main h4,
    html.ks3m-portal-dark main label {
        color: #f1f5f9 !important;
    }

    html.ks3m-portal-dark main .bg-white {
        background-color: #111f38 !important;
        border-color: #1f3459 !important;
        color: #e2e8f0 !important;
    }

    html.ks3m-portal-dark main .bg-slate-50,
    html.ks3m-portal-dark main .bg-gray-50,
    html.ks3m-portal-dark main thead.bg-slate-50 {
        background-color: #162847 !important;
        border-color: #253d66 !important;
        color: #cbd5e1 !important;
    }

    html.ks3m-portal-dark main [class*="bg-blue-50"],
    html.ks3m-portal-dark main [class*="bg-emerald-50"],
    html.ks3m-portal-dark main [class*="bg-pink-50"],
    html.ks3m-portal-dark main [class*="bg-amber-50"] {
        background-color: #172a4a !important;
        border-color: #28426e !important;
    }

    html.ks3m-portal-dark main .text-gray-900,
    html.ks3m-portal-dark main .text-gray-800,
    html.ks3m-portal-dark main .text-slate-900,
    html.ks3m-portal-dark main .text-slate-800,
    html.ks3m-portal-dark main .text-slate-700,
    html.ks3m-portal-dark main .text-blue-900 {
        color: #f1f5f9 !important;
    }

    html.ks3m-portal-dark main .text-gray-700,
    html.ks3m-portal-dark main .text-gray-600,
    html.ks3m-portal-dark main .text-gray-500,
    html.ks3m-portal-dark main .text-slate-600,
    html.ks3m-portal-dark main .text-slate-500,
    html.ks3m-portal-dark main .text-slate-400 {
        color: #94a3b8 !important;
    }

    html.ks3m-portal-dark main [class*="border-gray-"],
    html.ks3m-portal-dark main [class*="border-slate-"] {
        border-color: #1f3459 !important;
    }

    html.ks3m-portal-dark main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
    html.ks3m-portal-dark main select,
    html.ks3m-portal-dark main textarea {
        background-color: #0b1629 !important;
        border-color: #2b4470 !important;
        color: #f8fafc !important;
    }

    html.ks3m-portal-dark main .text-blue-700 {
        color: #60a5fa !important;
    }

    html.ks3m-portal-dark main .bg-white\/95 {
        background-color: #111f38 !important;
    }
</style>

<script>
    (function () {
        const applyPortalTheme = function (isDark) {
            document.documentElement.classList.toggle('ks3m-portal-dark', isDark);
            document.documentElement.classList.toggle('ks3m-site-dark', isDark);
            document.querySelectorAll('[data-portal-theme-icon]').forEach(function (iconEl) {
                iconEl.textContent = isDark ? '☀️' : '🌙';
            });
            document.querySelectorAll('[data-portal-theme-btn]').forEach(function (btnEl) {
                btnEl.setAttribute('title', isDark ? 'Chuyển về Nền Sáng' : 'Chuyển sang Nền Tối');
            });
        };

        const initialDark = localStorage.getItem('ql_dpks_cards_theme') === 'dark';
        applyPortalTheme(initialDark);

        document.addEventListener('DOMContentLoaded', function () {
            applyPortalTheme(localStorage.getItem('ql_dpks_cards_theme') === 'dark');
        });

        window.togglePortalTheme = function () {
            const nextDark = !document.documentElement.classList.contains('ks3m-portal-dark');
            localStorage.setItem('ql_dpks_cards_theme', nextDark ? 'dark' : 'light');
            applyPortalTheme(nextDark);
            window.dispatchEvent(new CustomEvent('ks3m-theme-changed', { detail: { dark: nextDark } }));
        };

        window.addEventListener('storage', function (event) {
            if (event.key === 'ql_dpks_cards_theme') {
                applyPortalTheme(event.newValue === 'dark');
            }
        });
    })();
</script>
@endonce
