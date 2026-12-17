@extends('layouts.app')

@section('title', 'Dashboard Intelligence — BALANCEWORK')
@section('header', 'Dashboard Intelligence')

@section('header_actions')
    <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2">
        <select name="range" onchange="this.form.submit()"
                class="text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 px-3 py-1.5 rounded-xl border border-slate-200 outline-none cursor-pointer">
            @foreach ([7 => '7 Snapshot Terakhir', 14 => '14 Snapshot Terakhir', 30 => '30 Snapshot Terakhir', 90 => '90 Snapshot Terakhir'] as $val => $label)
                <option value="{{ $val }}" {{ $limit === $val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </form>
@endsection

@section('content')
@php
    $risk = $latestSnapshot['risk_level'] ?? 'LOW';
    $riskBadgeClass = match ($risk) {
        'HIGH', 'CRITICAL' => 'bg-rose-50 text-rose-700 border-rose-200',
        'MEDIUM', 'MODERATE' => 'bg-amber-50 text-amber-700 border-amber-200',
        default => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    };

    $targetProductive = $user->profile->daily_productive_target_minutes ?? 360;
    $targetRest = $user->profile->daily_rest_target_minutes ?? 120;
@endphp

<div class="space-y-6">
    {{-- BANNER GAMBAR SLIDER OTOMATIS (5 DETIK) + ARROW KIRI/KANAN (TEMA KESEHATAN & KERJA KANTOR) --}}
    @php
        $slides = [
            [
                'image' => asset('images/banners/banner-health-office.png'),
                'num' => '01',
                'tag' => 'Kesehatan & Aktivitas Kantor',
                'title' => 'Ritme Kerja Kantor Sehat & Terukur',
                'desc' => 'Padukan target produktivitas harian, jadwal rapat, dan pemulihan fisik agar energi tetap stabil sepanjang jam kantor.',
                'cta_label' => 'Hitung Skor Hari Ini',
                'cta_type' => 'calc',
            ],
            [
                'image' => asset('images/banners/banner-focus-break.png'),
                'num' => '02',
                'tag' => 'Ergonomi & Jeda Pemulihan',
                'title' => 'Jeda Aktif di Sela Blok Kerja',
                'desc' => 'Cegah kelelahan layar dan ketegangan otot dengan peregangan singkat, hidrasi, serta sesi istirahat terjadwal.',
                'cta_label' => 'Catat Aktivitas & Fokus',
                'cta_type' => 'activities',
            ],
            [
                'image' => asset('images/banners/banner-wellbeing-insight.png'),
                'num' => '03',
                'tag' => 'Wellbeing & AI Balance Advisor',
                'title' => 'Evaluasi Energi, Tidur & Beban Kerja',
                'desc' => 'Pantau kondisi wellbeing harian dan konsultasikan pembagian prioritas kerja bersama AI Balance Advisor.',
                'cta_label' => 'Tanya AI Advisor',
                'cta_type' => 'advisor',
            ],
        ];
    @endphp

    <div x-data="{
            activeSlide: 0,
            totalSlides: {{ count($slides) }},
            intervalId: null,
            next() { this.activeSlide = (this.activeSlide + 1) % this.totalSlides; },
            prev() { this.activeSlide = (this.activeSlide - 1 + this.totalSlides) % this.totalSlides; },
            startAutoSlide() {
                this.stopAutoSlide();
                this.intervalId = setInterval(() => this.next(), 5000);
            },
            stopAutoSlide() {
                if (this.intervalId) clearInterval(this.intervalId);
            }
         }"
         x-init="startAutoSlide()"
         @mouseenter="stopAutoSlide()"
         @mouseleave="startAutoSlide()"
         class="relative overflow-hidden rounded-3xl border border-sky-200/80 dark:border-slate-700/80 bg-gradient-to-r from-sky-50 via-white to-teal-50 dark:from-slate-900 dark:via-slate-900 dark:to-slate-800 shadow-lg">

        {{-- Slides Track (Grid Overlap Stack agar tinggi tetap stabil dan tidak stretch saat transisi) --}}
        <div class="relative grid overflow-hidden h-[300px] sm:h-[285px]">
            @foreach ($slides as $idx => $slide)
                <div x-show="activeSlide === {{ $idx }}"
                     x-transition:enter="transition-opacity ease-out duration-500"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition-opacity ease-in duration-300"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     style="{{ $idx === 0 ? '' : 'display: none;' }}"
                     class="col-start-1 row-start-1 relative h-full grid lg:grid-cols-12 items-center gap-6 p-6 sm:p-8 lg:px-14 overflow-hidden">

                    {{-- Background Banner Image --}}
                    <img src="{{ $slide['image'] }}"
                         alt="{{ $slide['title'] }}"
                         class="absolute inset-0 w-full h-full object-cover opacity-25 dark:opacity-20 pointer-events-none select-none">
                    <div class="absolute inset-0 bg-gradient-to-r from-white/95 via-white/80 to-sky-50/70 dark:from-slate-950/95 dark:via-slate-900/85 dark:to-slate-900/65 pointer-events-none"></div>

                    {{-- Left Content --}}
                    <div class="relative z-10 lg:col-span-7 space-y-3">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-100/90 dark:bg-sky-950/80 text-sky-800 dark:text-sky-300 text-xs font-bold border border-sky-200/70 dark:border-sky-800">
                            <span class="w-2 h-2 rounded-full bg-teal-500 animate-pulse"></span>
                            <span>{{ $slide['num'] }} • {{ $slide['tag'] }}</span>
                        </div>

                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                            {{ $slide['title'] }}
                        </h2>

                        <p class="text-sm text-slate-600 dark:text-slate-300 max-w-2xl leading-relaxed">
                            {{ $slide['desc'] }}
                        </p>

                        <div class="pt-2 flex flex-wrap items-center gap-3">
                            @if ($slide['cta_type'] === 'calc')
                                <form method="POST" action="{{ route('balance.calculate') }}">
                                    @csrf
                                    <button type="submit"
                                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold shadow-sm transition">
                                        <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i> {{ $slide['cta_label'] }}
                                    </button>
                                </form>
                            @elseif ($slide['cta_type'] === 'activities')
                                <a href="{{ route('activities.index') }}"
                                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold shadow-sm transition">
                                    <i data-lucide="calendar-clock" class="w-3.5 h-3.5"></i> {{ $slide['cta_label'] }}
                                </a>
                            @else
                                <a href="{{ route('advisor.index') }}"
                                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold shadow-sm transition">
                                    <i data-lucide="bot" class="w-3.5 h-3.5"></i> {{ $slide['cta_label'] }}
                                </a>
                            @endif

                            <a href="{{ route('wellbeing.index') }}"
                               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/90 dark:bg-slate-800 hover:bg-slate-100 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 text-xs font-semibold transition">
                                <i data-lucide="heart-pulse" class="w-3.5 h-3.5 text-teal-600"></i> Cek Wellbeing
                            </a>
                        </div>
                    </div>

                    {{-- Right Visual Preview Pill Card (Health + Office Snapshot) --}}
                    <div class="relative z-10 lg:col-span-5 hidden sm:block">
                        <div class="rounded-2xl overflow-hidden border border-sky-200/80 dark:border-slate-700 bg-white/90 dark:bg-slate-900/90 shadow-md p-2.5">
                            <img src="{{ $slide['image'] }}"
                                 alt="{{ $slide['title'] }}"
                                 class="w-full h-40 object-cover rounded-xl">
                            <div class="mt-2.5 px-2 pb-1 flex items-center justify-between text-xs">
                                <span class="font-bold text-slate-800 dark:text-slate-100 flex items-center gap-1.5">
                                    <i data-lucide="activity" class="w-3.5 h-3.5 text-teal-600"></i>
                                    {{ $user->full_name }}
                                </span>
                                <span class="px-2 py-0.5 rounded-md font-bold border {{ $riskBadgeClass }}">
                                    Risk: {{ $risk }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Arrow Slide Kiri --}}
        <button type="button"
                @click="prev(); startAutoSlide();"
                aria-label="Slide Sebelumnya"
                class="absolute left-3 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-white/90 dark:bg-slate-800/90 hover:bg-sky-600 hover:text-white text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 shadow-md flex items-center justify-center transition">
            <i data-lucide="chevron-left" class="w-4 h-4"></i>
        </button>

        {{-- Arrow Slide Kanan --}}
        <button type="button"
                @click="next(); startAutoSlide();"
                aria-label="Slide Berikutnya"
                class="absolute right-3 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-white/90 dark:bg-slate-800/90 hover:bg-sky-600 hover:text-white text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 shadow-md flex items-center justify-center transition">
            <i data-lucide="chevron-right" class="w-4 h-4"></i>
        </button>

        {{-- Indikator Slide & Auto-Slide Badge (5s) --}}
        <div class="relative z-20 px-6 sm:px-14 pb-4 flex items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                @foreach ($slides as $idx => $s)
                    <button type="button"
                            @click="activeSlide = {{ $idx }}; startAutoSlide();"
                            :class="activeSlide === {{ $idx }} ? 'w-7 bg-sky-600 dark:bg-teal-400' : 'w-2.5 bg-slate-300 dark:bg-slate-600 hover:bg-slate-400'"
                            class="h-2.5 rounded-full transition-all duration-300"
                            aria-label="Ke slide {{ $idx + 1 }}"></button>
                @endforeach
            </div>
            <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 flex items-center gap-1.5">
                <i data-lucide="clock" class="w-3 h-3 text-sky-600"></i>
                Otomatis tiap 5 detik
            </span>
        </div>
    </div>

    {{-- STRIP PROFIL SINGKAT & AKSI CEPAT --}}
    <div class="bg-white p-4 sm:px-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <p class="text-xs sm:text-sm text-slate-600">
            <strong class="text-slate-900">{{ $user->profile->occupation_or_program ?? 'Lengkapi profil Anda' }}</strong>
            @if ($user->profile?->institution_or_company)
                • {{ $user->profile->institution_or_company }}
            @endif
            @if ($latestSnapshot)
                • <span class="text-slate-400">Snapshot terakhir: {{ $latestSnapshot['date'] }}</span>
            @endif
        </p>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('advisor.index') }}"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-900 dark:bg-slate-800 hover:bg-slate-800 text-white text-xs font-semibold transition">
                <i data-lucide="bot" class="w-3.5 h-3.5"></i> Tanya AI Advisor
            </a>
            <a href="{{ route('profile.edit') }}"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5"></i> Target & Kategori
            </a>
        </div>
    </div>

    {{-- BARIS 2: 4 KPI CARDS UTAMA --}}
    <div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-4">
        {{-- KPI 1: Life Balance Score --}}
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Life Balance Score</p>
                <div class="w-8 h-8 rounded-lg bg-brand-50 text-brand-600 flex items-center justify-center">
                    <i data-lucide="scale" class="w-4 h-4"></i>
                </div>
            </div>
            <p class="text-3xl font-extrabold text-brand-600 mt-2">
                {{ $latestSnapshot['life_balance_score'] ?? 0 }}<span class="text-sm font-semibold text-slate-400">/100</span>
            </p>
            <div class="w-full bg-slate-100 h-2 rounded-full mt-3 overflow-hidden">
                <div class="bg-brand-600 h-2 rounded-full transition-all" style="width: {{ min(100, $latestSnapshot['life_balance_score'] ?? 0) }}%"></div>
            </div>
            <p class="text-xs text-slate-500 mt-2">
                {{ $latestSnapshot ? 'Periode: ' . $latestSnapshot['period_type'] : 'Belum ada snapshot tersimpan' }}
            </p>
        </div>

        {{-- KPI 2: Productivity Score --}}
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Produktivitas</p>
                <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <i data-lucide="zap" class="w-4 h-4"></i>
                </div>
            </div>
            <p class="text-3xl font-extrabold text-slate-900 mt-2">
                {{ $latestSnapshot['productivity_score'] ?? 0 }}<span class="text-sm font-semibold text-slate-400">/100</span>
            </p>
            <div class="w-full bg-slate-100 h-2 rounded-full mt-3 overflow-hidden">
                <div class="bg-indigo-500 h-2 rounded-full transition-all" style="width: {{ min(100, $latestSnapshot['productivity_score'] ?? 0) }}%"></div>
            </div>
            <p class="text-xs text-slate-500 mt-2">
                Kerja/Studi: <strong>{{ $timeBreakdown['work_study_formatted'] }}</strong> (Target {{ \App\Services\DashboardService::formatMinutes($targetProductive) }})
            </p>
        </div>

        {{-- KPI 3: Wellbeing Score --}}
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Wellbeing Score</p>
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i data-lucide="heart-pulse" class="w-4 h-4"></i>
                </div>
            </div>
            <p class="text-3xl font-extrabold text-emerald-600 mt-2">
                {{ $latestSnapshot['wellbeing_score'] ?? 0 }}<span class="text-sm font-semibold text-slate-400">/100</span>
            </p>
            <div class="w-full bg-slate-100 h-2 rounded-full mt-3 overflow-hidden">
                <div class="bg-emerald-500 h-2 rounded-full transition-all" style="width: {{ min(100, $latestSnapshot['wellbeing_score'] ?? 0) }}%"></div>
            </div>
            <p class="text-xs text-slate-500 mt-2">
                Istirahat: <strong>{{ $timeBreakdown['rest_formatted'] }}</strong> (Target {{ \App\Services\DashboardService::formatMinutes($targetRest) }})
            </p>
        </div>

        {{-- KPI 4: Open Tasks (SQL View) --}}
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Tugas Terbuka</p>
                <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i data-lucide="list-todo" class="w-4 h-4"></i>
                </div>
            </div>
            <p class="text-3xl font-extrabold text-slate-900 mt-2">
                {{ $openTasks->count() }} <span class="text-sm font-semibold text-slate-400">tugas</span>
            </p>
            <div class="mt-3 flex items-center gap-2 text-xs">
                @if ($overdueTasksCount > 0)
                    <span class="px-2 py-0.5 rounded-md bg-rose-50 text-rose-700 font-semibold">
                        {{ $overdueTasksCount }} melewati tenggat
                    </span>
                @else
                    <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 font-semibold">
                        Semua sesuai jadwal
                    </span>
                @endif
            </div>
            <p class="text-xs text-slate-500 mt-2">Sumber: <code class="text-[11px]">v_user_open_tasks</code></p>
        </div>
    </div>

    {{-- BARIS 3: GRAFIK TREN SKOR & DISTRIBUSI WAKTU --}}
    <div class="grid lg:grid-cols-12 gap-6">
        {{-- Line Chart: Tren Balance vs Productivity vs Wellbeing --}}
        <div class="lg:col-span-8 bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Tren Skor Keseimbangan & Produktivitas</h3>
                    <p class="text-xs text-slate-500">Perbandingan Life Balance, Produktivitas, dan Wellbeing dari riwayat snapshot.</p>
                </div>
                <span class="text-xs font-semibold text-slate-400">{{ $snapshotsCount }} titik data</span>
            </div>

            @if ($snapshotsCount > 0)
                <div class="relative h-72">
                    <canvas id="balanceTrendChart"></canvas>
                </div>
            @else
                <div class="h-64 flex flex-col items-center justify-center text-center bg-slate-50 rounded-2xl border border-dashed border-slate-200 p-6">
                    <i data-lucide="line-chart" class="w-8 h-8 text-slate-300 mb-2"></i>
                    <p class="text-sm font-semibold text-slate-700">Belum Ada Riwayat Balance Snapshot</p>
                    <p class="text-xs text-slate-500 mt-1 max-w-sm">Mulai catat aktivitas dan wellbeing check-in Anda di Tahap 4 untuk menghasilkan grafik tren otomatis.</p>
                </div>
            @endif
        </div>

        {{-- Doughnut Chart: Distribusi Waktu --}}
        <div class="lg:col-span-4 bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900">Proporsi Alokasi Waktu</h3>
                <p class="text-xs text-slate-500">Distribusi Kerja/Studi, Istirahat, dan Waktu Pribadi.</p>
            </div>

            @php
                $totalAllocated = $timeBreakdown['work_study_minutes'] + $timeBreakdown['rest_minutes'] + $timeBreakdown['personal_minutes'];
            @endphp

            @if ($totalAllocated > 0)
                <div class="relative h-52 my-4 flex items-center justify-center">
                    <canvas id="timeDistributionChart"></canvas>
                </div>
                <div class="grid grid-cols-3 gap-2 pt-3 border-t border-slate-100 text-center">
                    <div>
                        <span class="inline-block w-2.5 h-2.5 rounded-full bg-indigo-500"></span>
                        <p class="text-[11px] text-slate-500 mt-0.5">Kerja/Studi</p>
                        <p class="text-xs font-bold text-slate-900">{{ $timeBreakdown['work_study_formatted'] }}</p>
                    </div>
                    <div>
                        <span class="inline-block w-2.5 h-2.5 rounded-full bg-teal-500"></span>
                        <p class="text-[11px] text-slate-500 mt-0.5">Istirahat</p>
                        <p class="text-xs font-bold text-slate-900">{{ $timeBreakdown['rest_formatted'] }}</p>
                    </div>
                    <div>
                        <span class="inline-block w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                        <p class="text-[11px] text-slate-500 mt-0.5">Pribadi</p>
                        <p class="text-xs font-bold text-slate-900">{{ $timeBreakdown['personal_formatted'] }}</p>
                    </div>
                </div>
            @else
                <div class="h-56 my-4 flex flex-col items-center justify-center text-center bg-slate-50 rounded-2xl border border-dashed border-slate-200 p-4">
                    <i data-lucide="pie-chart" class="w-8 h-8 text-slate-300 mb-2"></i>
                    <p class="text-xs text-slate-500">Belum ada durasi aktivitas tercatat.</p>
                </div>
            @endif
        </div>
    </div>

    {{-- BARIS 4: SQL VIEWS (OPEN TASKS & DAILY ACTIVITY SUMMARY) --}}
    <div class="grid lg:grid-cols-12 gap-6">
        {{-- Panel Tugas Terbuka (v_user_open_tasks) --}}
        <div class="lg:col-span-6 bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Tugas Aktif & Tenggat Waktu</h3>
                    <p class="text-xs text-slate-500">Dimuat langsung dari SQL View <code class="bg-slate-100 px-1 rounded">v_user_open_tasks</code></p>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-bold">{{ $openTasks->count() }}</span>
            </div>

            @if ($openTasks->isNotEmpty())
                <div class="space-y-3">
                    @foreach ($openTasks as $task)
                        @php
                            $prioClass = match ($task['priority']) {
                                'HIGH', 'URGENT' => 'bg-rose-50 text-rose-700',
                                'LOW' => 'bg-slate-100 text-slate-600',
                                default => 'bg-amber-50 text-amber-700',
                            };
                        @endphp
                        <div class="p-4 rounded-2xl border border-slate-100 bg-slate-50/70 hover:border-slate-200 transition">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-slate-900 truncate">{{ $task['title'] }}</p>
                                    @if ($task['goal_title'])
                                        <p class="text-xs text-slate-500 mt-0.5">{{ $task['goal_title'] }}</p>
                                    @endif
                                </div>
                                <span class="shrink-0 px-2 py-0.5 rounded-md text-[11px] font-bold {{ $prioClass }}">
                                    {{ $task['priority'] }}
                                </span>
                            </div>

                            <div class="mt-3 flex items-center justify-between text-xs text-slate-500">
                                <span class="flex items-center gap-1 {{ $task['is_overdue'] ? 'text-rose-600 font-semibold' : '' }}">
                                    <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                                    {{ $task['due_formatted'] }}
                                </span>
                                <span class="font-bold text-slate-700">{{ $task['progress'] }}%</span>
                            </div>
                            <div class="w-full bg-slate-200 h-1.5 rounded-full mt-1.5 overflow-hidden">
                                <div class="bg-brand-600 h-1.5 rounded-full" style="width: {{ min(100, $task['progress']) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-8 text-center rounded-2xl bg-slate-50 border border-dashed border-slate-200">
                    <p class="text-sm font-semibold text-slate-700">Tidak ada tugas terbuka saat ini</p>
                    <p class="text-xs text-slate-500 mt-1">Semua tugas telah selesai atau belum ada tugas baru.</p>
                </div>
            @endif
        </div>

        {{-- Panel Ringkasan Aktivitas Harian (v_user_daily_activity_summary) --}}
        <div class="lg:col-span-6 bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Ringkasan Aktivitas Harian</h3>
                    <p class="text-xs text-slate-500">Dimuat langsung dari SQL View <code class="bg-slate-100 px-1 rounded">v_user_daily_activity_summary</code></p>
                </div>
            </div>

            @if ($dailySummaries->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                <th class="pb-2.5 pr-3">Tanggal</th>
                                <th class="pb-2.5 pr-3">Domain / Kategori</th>
                                <th class="pb-2.5 pr-3 text-right">Durasi</th>
                                <th class="pb-2.5 text-right">Fokus</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($dailySummaries as $row)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="py-3 pr-3 text-xs font-medium text-slate-600 whitespace-nowrap">{{ $row['date'] }}</td>
                                    <td class="py-3 pr-3">
                                        <span class="inline-block px-2 py-0.5 rounded-md bg-brand-50 text-brand-700 text-[11px] font-bold">
                                            {{ $row['domain'] }}
                                        </span>
                                        @if ($row['category'] && $row['category'] !== $row['domain'])
                                            <span class="text-xs text-slate-600 ml-1">{{ $row['category'] }}</span>
                                        @endif
                                    </td>
                                    <td class="py-3 pr-3 text-right text-xs font-bold text-slate-900 whitespace-nowrap">
                                        {{ $row['duration_formatted'] }}
                                    </td>
                                    <td class="py-3 text-right text-xs text-slate-600 whitespace-nowrap">
                                        @if ($row['avg_focus'] !== null)
                                            <span class="font-semibold text-amber-600">{{ number_format((float) $row['avg_focus'], 1) }}/5</span>
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-8 text-center rounded-2xl bg-slate-50 border border-dashed border-slate-200">
                    <p class="text-sm font-semibold text-slate-700">Belum ada ringkasan aktivitas</p>
                    <p class="text-xs text-slate-500 mt-1">Ringkasan akan tampil otomatis setelah ada log aktivitas tercatat.</p>
                </div>
            @endif
        </div>
    </div>

    {{-- BARIS 5: WELLBEING CHECK-IN TERBARU, REKOMENDASI & NOTIFIKASI --}}
    <div class="grid lg:grid-cols-12 gap-6">
        {{-- Panel Wellbeing Terakhir --}}
        <div class="lg:col-span-4 bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Evaluasi Diri Terakhir</h3>
                    <p class="text-xs text-slate-500">{{ $latestWellbeing ? 'Tanggal: ' . $latestWellbeing['date'] : 'Skala 1–5' }}</p>
                </div>
                <i data-lucide="smile" class="w-5 h-5 text-brand-600"></i>
            </div>

            @if ($latestWellbeing)
                @php
                    $metrics = [
                        ['label' => 'Energi', 'val' => $latestWellbeing['energy_level'], 'color' => 'bg-emerald-500'],
                        ['label' => 'Suasana Hati (Mood)', 'val' => $latestWellbeing['mood_score'], 'color' => 'bg-brand-500'],
                        ['label' => 'Kualitas Tidur', 'val' => $latestWellbeing['sleep_quality'], 'color' => 'bg-indigo-500'],
                        ['label' => 'Tingkat Stres', 'val' => $latestWellbeing['stress_level'], 'color' => 'bg-rose-500'],
                        ['label' => 'Kelelahan (Fatigue)', 'val' => $latestWellbeing['fatigue_level'], 'color' => 'bg-amber-500'],
                        ['label' => 'Persepsi Beban Kerja', 'val' => $latestWellbeing['workload_perception'], 'color' => 'bg-slate-600'],
                    ];
                @endphp
                <div class="space-y-3">
                    @foreach ($metrics as $m)
                        <div>
                            <div class="flex justify-between text-xs mb-1">
                                <span class="text-slate-600 font-medium">{{ $m['label'] }}</span>
                                <span class="font-bold text-slate-900">{{ $m['val'] }}/5</span>
                            </div>
                            <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                                <div class="{{ $m['color'] }} h-2 rounded-full" style="width: {{ min(100, ($m['val'] / 5) * 100) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($latestWellbeing['notes'])
                    <p class="mt-4 p-3 rounded-xl bg-slate-50 text-xs text-slate-600 italic border border-slate-100">
                        "{{ $latestWellbeing['notes'] }}"
                    </p>
                @endif
            @else
                <div class="p-6 text-center rounded-2xl bg-slate-50 border border-dashed border-slate-200">
                    <p class="text-xs text-slate-500">Belum ada Daily Wellbeing Check-in tercatat.</p>
                </div>
            @endif
        </div>

        {{-- Panel Rekomendasi Aktif --}}
        <div class="lg:col-span-5 bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Rekomendasi Keseimbangan</h3>
                    <p class="text-xs text-slate-500">Saran adaptif dari Rule Engine & AI Balance Advisor</p>
                </div>
                <i data-lucide="sparkles" class="w-5 h-5 text-brand-600"></i>
            </div>

            @if ($recommendations->isNotEmpty())
                <div class="space-y-3">
                    @foreach ($recommendations as $rec)
                        <div class="p-4 rounded-2xl border {{ $rec['is_completed'] ? 'bg-slate-50 border-slate-100 opacity-70' : 'bg-brand-50/40 border-brand-100' }}">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span class="text-xs font-bold text-brand-800">{{ $rec['title'] }}</span>
                                <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-white border border-slate-200 text-slate-600">
                                    {{ $rec['source'] }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-700 leading-relaxed">{{ $rec['message'] }}</p>

                            @if (!$rec['is_completed'] && $rec['id'])
                                <div class="mt-3 flex items-center gap-2">
                                    <form method="POST" action="{{ route('dashboard.recommendations.update', $rec['id']) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="APPLIED">
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-[11px] font-semibold transition">
                                            Terapkan
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('dashboard.recommendations.update', $rec['id']) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="DISMISSED">
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-white hover:bg-slate-100 text-slate-600 border border-slate-200 text-[11px] font-semibold transition">
                                            Abaikan
                                        </button>
                                    </form>
                                </div>
                            @else
                                <p class="mt-2 text-[11px] font-semibold text-emerald-600">Status: {{ $rec['status'] }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-6 text-center rounded-2xl bg-slate-50 border border-dashed border-slate-200">
                    <p class="text-xs text-slate-500">Belum ada rekomendasi aktif.</p>
                </div>
            @endif
        </div>

        {{-- Panel Notifikasi --}}
        <div class="lg:col-span-3 bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-slate-900">Notifikasi</h3>
                @if ($unreadNotificationsCount > 0)
                    <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-700 text-xs font-bold">
                        {{ $unreadNotificationsCount }} baru
                    </span>
                @endif
            </div>

            @if ($notifications->isNotEmpty())
                <div class="space-y-3">
                    @foreach ($notifications as $notif)
                        <div class="p-3.5 rounded-2xl border {{ $notif['is_read'] ? 'bg-slate-50/50 border-slate-100' : 'bg-amber-50/40 border-amber-200/70' }}">
                            <div class="flex items-start justify-between gap-2">
                                <p class="text-xs font-bold text-slate-900">{{ $notif['title'] }}</p>
                                <span class="text-[10px] text-slate-400 shrink-0">{{ $notif['time_formatted'] }}</span>
                            </div>
                            <p class="text-xs text-slate-600 mt-1">{{ $notif['message'] }}</p>

                            @if (!$notif['is_read'] && $notif['id'])
                                <form method="POST" action="{{ route('dashboard.notifications.read', $notif['id']) }}" class="mt-2">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-[11px] font-semibold text-brand-600 hover:text-brand-700">
                                        Tandai dibaca
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-6 text-center rounded-2xl bg-slate-50 border border-dashed border-slate-200">
                    <p class="text-xs text-slate-500">Belum ada notifikasi.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const trendData = @json($chartTrend);
    const distData = @json($chartDistribution);

    let trendChartInstance = null;
    function getChartPalette() {
        const isDark = document.documentElement.classList.contains('dark');
        return {
            grid: isDark ? 'rgba(51, 65, 85, 0.45)' : '#f1f5f9',
            tick: isDark ? '#94a3b8' : '#64748b',
            legend: isDark ? '#cbd5e1' : '#334155',
        };
    }

    // 1. Grafik Tren Skor (Line Chart)
    const trendCanvas = document.getElementById('balanceTrendChart');
    if (trendCanvas && trendData.labels.length > 0) {
        const pal = getChartPalette();
        trendChartInstance = new Chart(trendCanvas, {
            type: 'line',
            data: {
                labels: trendData.labels,
                datasets: [
                    {
                        label: 'Life Balance',
                        data: trendData.life_balance,
                        borderColor: '#0d9488',
                        backgroundColor: 'rgba(13, 148, 136, 0.12)',
                        borderWidth: 3,
                        tension: 0.35,
                        fill: true,
                        pointRadius: 4,
                    },
                    {
                        label: 'Produktivitas',
                        data: trendData.productivity,
                        borderColor: '#6366f1',
                        borderWidth: 2,
                        borderDash: [5, 4],
                        tension: 0.35,
                        pointRadius: 3,
                    },
                    {
                        label: 'Wellbeing',
                        data: trendData.wellbeing,
                        borderColor: '#10b981',
                        borderWidth: 2,
                        tension: 0.35,
                        pointRadius: 3,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                scales: {
                    y: {
                        min: 0,
                        max: 100,
                        grid: { color: pal.grid },
                        ticks: { color: pal.tick, font: { size: 11 } }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: pal.tick, font: { size: 11 } }
                    }
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: pal.legend, usePointStyle: true, boxWidth: 8, font: { size: 12 } }
                    }
                }
            }
        });
    }

    // 2. Grafik Proporsi Alokasi Waktu (Doughnut Chart)
    const distCanvas = document.getElementById('timeDistributionChart');
    if (distCanvas) {
        new Chart(distCanvas, {
            type: 'doughnut',
            data: {
                labels: distData.labels,
                datasets: [{
                    data: distData.values,
                    backgroundColor: ['#6366f1', '#14b8a6', '#fbbf24'],
                    borderWidth: 0,
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => `${ctx.label}: ${ctx.raw} menit`
                        }
                    }
                }
            }
        });
    }
    window.addEventListener('bw:theme-changed', () => {
        if (trendChartInstance) {
            const p = getChartPalette();
            trendChartInstance.options.scales.y.grid.color = p.grid;
            trendChartInstance.options.scales.y.ticks.color = p.tick;
            trendChartInstance.options.scales.x.ticks.color = p.tick;
            trendChartInstance.options.plugins.legend.labels.color = p.legend;
            trendChartInstance.update();
        }
    });
</script>
@endpush