{{-- Reusable Controls: Language Switcher (ID <-> EN) + UI Version Switch + Night Mode Button --}}
<div class="flex items-center gap-1.5 sm:gap-2">
    {{-- 1. Tombol Switch Bahasa (Indonesia <-> English) --}}
    <button type="button"
            onclick="window.BalanceUI.toggleLang()"
            data-bw-lang-switch
            role="switch"
            aria-checked="false"
            title="Ganti Bahasa / Switch Language (Indonesia / English)"
            class="group inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 hover:border-sky-500/50 text-xs font-bold text-slate-700 dark:text-slate-200 transition shadow-sm">
        <span class="relative inline-flex h-4 w-8 shrink-0 items-center rounded-full bg-sky-100 dark:bg-slate-700 p-0.5 transition-colors">
            <span data-lang-knob
                  class="inline-block h-3 w-3 rounded-full bg-sky-600 dark:bg-teal-400 shadow transform transition-transform duration-300"
                  style="transform: translateX(0);"></span>
        </span>
        <span data-lang-label class="tracking-wide">ID</span>
    </button>

    {{-- 2. Tombol Switch Versi UI (Classic v1 <-> Modern v2) --}}
    <button type="button"
            onclick="window.BalanceUI.toggleUI()"
            data-bw-ui-switch
            role="switch"
            aria-checked="true"
            title="Ganti Tampilan UI (Classic v1 / Modern v2)"
            class="group inline-flex items-center gap-2 px-2.5 py-1.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-100/80 dark:bg-slate-800/80 hover:border-brand-500/50 text-xs font-semibold text-slate-700 dark:text-slate-200 transition shadow-sm">
        <span class="relative inline-flex h-4 w-9 shrink-0 items-center rounded-full bg-slate-300 dark:bg-slate-700 p-0.5 transition-colors group-hover:bg-brand-500/30">
            <span data-ui-knob
                  class="inline-block h-3 w-3 rounded-full bg-brand-600 dark:bg-brand-400 shadow transform transition-transform duration-300"
                  style="transform: translateX(1.25rem);"></span>
        </span>
        <span data-ui-label class="hidden md:inline whitespace-nowrap">Modern UI v2</span>
    </button>

    {{-- 3. Tombol Tersendiri untuk Night Mode (Light / Dark) --}}
    <button type="button"
            onclick="window.BalanceUI.toggleTheme()"
            data-bw-theme-btn
            title="Aktifkan / Nonaktifkan Night Mode"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 text-xs font-semibold text-slate-700 dark:text-amber-300 transition shadow-sm">
        <i data-lucide="moon" data-icon-moon class="w-3.5 h-3.5 text-indigo-600"></i>
        <i data-lucide="sun" data-icon-sun class="w-3.5 h-3.5 text-amber-400 hidden"></i>
        <span data-theme-label class="hidden sm:inline">Night Mode</span>
    </button>
</div>
