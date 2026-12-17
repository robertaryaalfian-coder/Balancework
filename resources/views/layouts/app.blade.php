<!DOCTYPE html>
<html lang="id" data-ui="v2">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard — BALANCEWORK')</title>

    @include('partials.ui-theme-engine')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        brand: {
                            50: '#f0fdfa',
                            100: '#ccfbf1',
                            400: '#2dd4bf',
                            500: '#14b8a6',
                            600: '#0d9488',
                            700: '#0f766e',
                            900: '#134e4a',
                        }
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-100 antialiased">
    {{-- Backdrop Mobile --}}
    <div id="sidebar-backdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-30 hidden lg:hidden"></div>

    <div class="min-h-screen flex">
        {{-- SIDEBAR --}}
        <aside id="app-sidebar"
               class="w-68 w-64 bg-white dark:bg-slate-900 border-r border-slate-200 dark:border-slate-800 flex flex-col justify-between fixed inset-y-0 left-0 z-40 -translate-x-full lg:translate-x-0 transition-transform duration-300">
            <div class="overflow-y-auto flex-1">
                <div class="h-16 px-6 flex items-center justify-between border-b border-slate-100 dark:border-slate-800">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 group">
                        <div class="w-9 h-9 rounded-xl bg-brand-600 text-white flex items-center justify-center shadow-sm group-hover:scale-105 transition-transform">
                            <i data-lucide="scale" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <span class="font-extrabold text-slate-900 dark:text-white tracking-tight block leading-none">
                                BALANCE<span class="text-brand-600 dark:text-brand-400">WORK</span>
                            </span>
                            <span class="text-[10px] font-semibold text-slate-400 tracking-wider uppercase">Intelligence</span>
                        </div>
                    </a>
                    <button type="button" onclick="toggleSidebar()" class="lg:hidden text-slate-400 hover:text-slate-700 dark:hover:text-slate-200">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <nav class="p-4 space-y-1.5 text-sm font-medium">
                    {{-- Dashboard --}}
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('dashboard') ? 'bg-brand-50 text-brand-700 font-semibold shadow-2xs' : 'text-slate-600 hover:bg-slate-100' }}">
                        <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Dashboard
                    </a>

                    <p class="px-3.5 pt-3 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-400">Modul Inti</p>

                    {{-- Aktivitas & Log --}}
                    <a href="{{ Route::has('activities.index') ? route('activities.index') : '#' }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('activities.*') ? 'bg-brand-50 text-brand-700 font-semibold' : 'text-slate-600 hover:bg-slate-100' }} {{ !Route::has('activities.index') ? 'opacity-50 cursor-not-allowed' : '' }}">
                        <i data-lucide="calendar-clock" class="w-4 h-4"></i> Aktivitas & Log
                    </a>

                    {{-- Collapsible: Tugas & Goals --}}
                    <div x-data="{ openTasks: {{ request()->routeIs('tasks.*') ? 'true' : 'false' }} }" class="space-y-1">
                        <button type="button"
                                @click="openTasks = !openTasks"
                                :aria-expanded="openTasks"
                                class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('tasks.*') ? 'bg-brand-50 text-brand-700 font-semibold' : 'text-slate-600 hover:bg-slate-100' }} focus:outline-none">
                            <span class="flex items-center gap-3">
                                <i data-lucide="list-checks" class="w-4 h-4"></i>
                                <span>Tugas & Goals</span>
                            </span>
                            <i data-lucide="chevron-down"
                               class="w-4 h-4 text-slate-400 transition-transform duration-300"
                               :class="{ 'rotate-180': openTasks }"></i>
                        </button>
                        <div x-show="openTasks"
                             x-collapse
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 -translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-200"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 -translate-y-2"
                             class="space-y-1 pl-6">
                            <a href="{{ Route::has('tasks.index') ? route('tasks.index') : '#' }}"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs transition {{ request()->routeIs('tasks.*') ? 'bg-brand-50 text-brand-700 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">
                                <i data-lucide="check-square" class="w-3.5 h-3.5"></i> Daftar Tugas & Goals
                            </a>
                        </div>
                    </div>

                    {{-- Collapsible: Wellbeing & Istirahat --}}
                    <div x-data="{ openWellbeing: {{ request()->routeIs('wellbeing.*') ? 'true' : 'false' }} }" class="space-y-1">
                        <button type="button"
                                @click="openWellbeing = !openWellbeing"
                                :aria-expanded="openWellbeing"
                                class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('wellbeing.*') ? 'bg-brand-50 text-brand-700 font-semibold' : 'text-slate-600 hover:bg-slate-100' }} focus:outline-none">
                            <span class="flex items-center gap-3">
                                <i data-lucide="heart-pulse" class="w-4 h-4"></i>
                                <span>Wellbeing & Istirahat</span>
                            </span>
                            <i data-lucide="chevron-down"
                               class="w-4 h-4 text-slate-400 transition-transform duration-300"
                               :class="{ 'rotate-180': openWellbeing }"></i>
                        </button>
                        <div x-show="openWellbeing"
                             x-collapse
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 -translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-200"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 -translate-y-2"
                             class="space-y-1 pl-6">
                            <a href="{{ Route::has('wellbeing.index') ? route('wellbeing.index') : '#' }}"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs transition {{ request()->routeIs('wellbeing.*') ? 'bg-brand-50 text-brand-700 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">
                                <i data-lucide="activity" class="w-3.5 h-3.5"></i> Check-in & Pemulihan
                            </a>
                        </div>
                    </div>

                    {{-- Collapsible: AI Balance Advisor --}}
                    <div x-data="{ openAdvisor: {{ request()->routeIs('advisor.*') ? 'true' : 'false' }} }" class="space-y-1">
                        <button type="button"
                                @click="openAdvisor = !openAdvisor"
                                :aria-expanded="openAdvisor"
                                class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('advisor.*') ? 'bg-brand-50 text-brand-700 font-semibold' : 'text-slate-600 hover:bg-slate-100' }} focus:outline-none">
                            <span class="flex items-center gap-3">
                                <i data-lucide="bot" class="w-4 h-4"></i>
                                <span>AI Balance Advisor</span>
                            </span>
                            <i data-lucide="chevron-down"
                               class="w-4 h-4 text-slate-400 transition-transform duration-300"
                               :class="{ 'rotate-180': openAdvisor }"></i>
                        </button>
                        <div x-show="openAdvisor"
                             x-collapse
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 -translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-200"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 -translate-y-2"
                             class="space-y-1 pl-6">
                            <a href="{{ Route::has('advisor.index') ? route('advisor.index') : '#' }}"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs transition {{ request()->routeIs('advisor.*') ? 'bg-brand-50 text-brand-700 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">
                                <i data-lucide="sparkles" class="w-3.5 h-3.5"></i> Konsultasi AI
                            </a>
                        </div>
                    </div>

                    {{-- Collapsible Terpisah: Akun --}}
                    <div x-data="{ openAccount: {{ request()->routeIs('profile.*') ? 'true' : 'false' }} }" class="pt-2 space-y-1">
                        <p class="px-3.5 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-400">Akun</p>
                        <button type="button"
                                @click="openAccount = !openAccount"
                                :aria-expanded="openAccount"
                                class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('profile.*') ? 'bg-brand-50 text-brand-700 font-semibold' : 'text-slate-600 hover:bg-slate-100' }} focus:outline-none">
                            <span class="flex items-center gap-3">
                                <i data-lucide="user-cog" class="w-4 h-4"></i>
                                <span>Akun</span>
                            </span>
                            <i data-lucide="chevron-down"
                               class="w-4 h-4 text-slate-400 transition-transform duration-300"
                               :class="{ 'rotate-180': openAccount }"></i>
                        </button>
                        <div x-show="openAccount"
                             x-collapse
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 -translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-200"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 -translate-y-2"
                             class="space-y-1 pl-6">
                            <a href="{{ route('profile.edit') }}"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs transition {{ request()->routeIs('profile.*') ? 'bg-brand-50 text-brand-700 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">
                                <i data-lucide="sliders" class="w-3.5 h-3.5"></i> Profil & Kategori
                            </a>
                        </div>
                    </div>
                </nav>
            </div>

            {{-- User Info & Logout --}}
            <div class="p-4 border-t border-slate-100 dark:border-slate-800">
                <div class="flex items-center gap-3 px-2 mb-3">
                    <div class="w-9 h-9 rounded-full bg-brand-100 dark:bg-brand-900/50 text-brand-700 dark:text-brand-300 font-bold flex items-center justify-center text-sm shrink-0">
                        {{ strtoupper(substr(Auth::user()->full_name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-slate-900 dark:text-white truncate">{{ Auth::user()->full_name }}</p>
                        <p class="text-xs text-slate-500">{{ Auth::user()->user_type }}</p>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center justify-center gap-2 py-2 px-3 rounded-xl text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 transition">
                        <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Keluar
                    </button>
                </form>
            </div>
        </aside>

        {{-- MAIN CONTENT --}}
        <div class="flex-1 lg:pl-64 flex flex-col min-h-screen min-w-0">
            <header class="h-16 bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 px-4 sm:px-8 flex items-center justify-between sticky top-0 z-20 gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <h1 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white truncate">@yield('header', 'Dashboard')</h1>
                </div>

                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    @yield('header_actions')

                    {{-- Dual Switch Controls: Classic v1 <-> Modern v2 + Night Mode Button --}}
                    @include('partials.ui-switcher-controls')

                    <span class="hidden xl:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold {{ Auth::user()->isProfessional() ? 'bg-indigo-50 text-indigo-700' : 'bg-brand-50 text-brand-700' }}">
                        <i data-lucide="{{ Auth::user()->isProfessional() ? 'briefcase' : 'graduation-cap' }}" class="w-3.5 h-3.5"></i>
                        {{ Auth::user()->isProfessional() ? 'Profesional' : 'Mahasiswa' }}
                    </span>
                </div>
            </header>

            <main class="p-4 sm:p-8 flex-1">
                @if (session('success'))
                    <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center gap-2.5">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        lucide.createIcons();
        function toggleSidebar() {
            const sidebar = document.getElementById('app-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }
    </script>
    @stack('scripts')
</body>
</html>
