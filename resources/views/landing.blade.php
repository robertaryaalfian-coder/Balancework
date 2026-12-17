@extends('layouts.guest')

@section('title', 'BALANCEWORK — Healthcare & Daily Office Balance Intelligence')

@section('content')
    {{-- TOP NAVBAR (Inspired by test2.jpg + Dual-UI & Night Mode Switcher) --}}
    <header class="sticky top-0 z-50 bg-white/90 dark:bg-slate-900/90 backdrop-blur-md border-b border-slate-200/80 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
            <a href="{{ route('landing') }}" class="flex items-center gap-2.5 shrink-0">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-sky-500 to-teal-600 text-white flex items-center justify-center shadow-sm">
                    <i data-lucide="heart-pulse" class="w-5 h-5"></i>
                </div>
                <span class="text-lg font-extrabold tracking-tight text-slate-900 dark:text-white">
                    BALANCE<span class="text-sky-600 dark:text-teal-400">WORK</span>
                </span>
            </a>

            <nav class="hidden lg:flex items-center gap-7 text-sm font-semibold text-slate-600 dark:text-slate-300">
                <a href="#beranda" class="text-sky-600 dark:text-teal-400 transition">Beranda</a>
                <a href="#segmen" class="hover:text-sky-600 transition">Layanan</a>
                <a href="#fitur" class="hover:text-sky-600 transition">Modul</a>
                <a href="#kategori" class="hover:text-sky-600 transition">Aktivitas</a>
                <a href="#kontak-info" class="hover:text-sky-600 transition">Kontak & Info</a>
            </nav>

            <div class="flex items-center gap-2 sm:gap-3">
                @include('partials.ui-switcher-controls')

                @auth
                    <a href="{{ route('dashboard') }}"
                       class="text-xs sm:text-sm font-bold bg-gradient-to-r from-sky-500 to-teal-600 hover:opacity-95 text-white px-4 py-2 rounded-full shadow-sm transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ Route::has('login') ? route('login') : '#mulai' }}"
                       class="hidden sm:inline-block text-sm font-semibold text-slate-700 dark:text-slate-200 hover:text-sky-600 px-3 py-2 transition">
                        Masuk
                    </a>
                    <a href="{{ Route::has('register') ? route('register') : '#mulai' }}"
                       class="text-xs sm:text-sm font-bold bg-gradient-to-r from-sky-500 to-teal-600 hover:opacity-95 text-white px-4 py-2 rounded-full shadow-sm transition">
                        Mulai Gratis
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- HERO SECTION (Matching test2.jpg layout: Left Step Rail 01-03, Headline, CTA + Right Sweeping Blue/Teal Wave & Health+Office Showcase) --}}
    <section id="beranda" class="relative overflow-hidden bg-white dark:bg-slate-950 pt-10 pb-14 lg:pt-14 lg:pb-20">
        {{-- Sweeping Right Wave Graphic (test2.jpg inspired) --}}
        <svg class="hidden lg:block absolute top-0 right-0 h-full w-[58%] pointer-events-none select-none" viewBox="0 0 820 640" fill="none" preserveAspectRatio="none">
            <path d="M295 0C165 145 205 335 435 450C605 535 725 545 820 530V0H295Z" fill="#E0F2FE" fill-opacity="0.75"/>
            <path d="M235 0C115 160 175 365 445 485C610 558 725 570 820 558V595C665 612 490 578 335 482C130 355 95 155 195 0H235Z" fill="url(#bwWaveGrad)"/>
            <defs>
                <linearGradient id="bwWaveGrad" x1="150" y1="0" x2="780" y2="590" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#2563EB"/>
                    <stop offset="55%" stop-color="#0284C7"/>
                    <stop offset="100%" stop-color="#14B8A6"/>
                </linearGradient>
            </defs>
        </svg>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-10 items-center">
                {{-- Left Rail (01, 02, 03) + Main Hero Copy --}}
                <div class="lg:col-span-6 flex items-start gap-5 sm:gap-8">
                    {{-- Vertical Step Indicator (01 / 02 / 03 like test2.jpg) --}}
                    <div class="hidden sm:flex flex-col items-center gap-4 pt-2 text-xs font-bold select-none">
                        <a href="#beranda" class="text-sky-600 dark:text-teal-400 border-b-2 border-sky-600 pb-0.5">01</a>
                        <a href="#segmen" class="text-slate-400 hover:text-sky-600 transition">02</a>
                        <a href="#fitur" class="text-slate-400 hover:text-sky-600 transition">03</a>
                    </div>

                    <div class="space-y-5">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-50 dark:bg-sky-950/70 border border-sky-200/80 dark:border-sky-800 text-sky-700 dark:text-sky-300 text-xs font-bold">
                            <i data-lucide="stethoscope" class="w-3.5 h-3.5 text-teal-600"></i>
                            <span>Kesehatan Kerja & Produktivitas Kantor</span>
                        </div>

                        <h1 class="text-4xl sm:text-5xl font-extrabold text-slate-900 dark:text-white leading-[1.14] tracking-tight">
                            Keseimbangan <br>
                            <span class="bg-gradient-to-r from-sky-600 to-teal-600 bg-clip-text text-transparent">Kesehatan &amp; Kantor</span>
                        </h1>

                        <p class="text-sm sm:text-base text-slate-500 dark:text-slate-400 leading-relaxed max-w-lg">
                            Kelola ritme aktivitas kerja kantor, jadwal tugas dan proyek, serta pantau kondisi kesehatan fisik dan mental harian Anda dalam satu sistem cerdas berbasis <strong>AI Balance Advisor</strong>.
                        </p>

                        <div class="pt-1 flex flex-wrap items-center gap-3">
                            <a href="{{ Route::has('register') ? route('register') : '#mulai' }}"
                               class="inline-flex items-center justify-center px-7 py-3 rounded-full bg-gradient-to-r from-blue-600 via-sky-500 to-teal-500 hover:opacity-95 text-white text-sm font-bold shadow-md shadow-sky-500/25 transition">
                                Mulai Sekarang
                            </a>
                            <a href="#fitur"
                               class="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 text-slate-700 dark:text-slate-200 text-xs sm:text-sm font-semibold transition">
                                Jelajahi Modul
                            </a>
                        </div>

                        <div class="pt-3 flex flex-wrap items-center gap-5 text-xs text-slate-500">
                            <span class="inline-flex items-center gap-1.5">
                                <i data-lucide="layers" class="w-4 h-4 text-sky-600"></i>
                                <strong>{{ $stats['categories_count'] }}</strong> Kategori Aktivitas
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <i data-lucide="shield-check" class="w-4 h-4 text-teal-600"></i>
                                <strong>Kantor, Riset &amp; Studi</strong>
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Right Visual Showcase (Medical + Office Daily Balance Card) --}}
                <div class="lg:col-span-6">
                    <div class="relative rounded-3xl bg-white dark:bg-slate-900 border border-sky-100 dark:border-slate-800 shadow-2xl shadow-sky-900/10 p-5 sm:p-6 space-y-5">
                        <div class="rounded-2xl overflow-hidden border border-sky-100 dark:border-slate-800">
                            <img src="{{ asset('images/banners/banner-health-office.png') }}"
                                 alt="Ilustrasi Kesehatan dan Aktivitas Kantor BALANCEWORK"
                                 class="w-full h-44 sm:h-52 object-cover">
                        </div>

                        <div class="flex items-center justify-between gap-2">
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-wider text-sky-600 dark:text-teal-400">Daily Health &amp; Office Snapshot</p>
                                <h3 class="text-base font-extrabold text-slate-900 dark:text-white">Indikator Keseimbangan Harian</h3>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Status: Optimal
                            </span>
                        </div>

                        <div class="grid grid-cols-3 gap-3">
                            <div class="p-3.5 rounded-2xl bg-sky-50/70 dark:bg-slate-800/80 border border-sky-100 dark:border-slate-700">
                                <p class="text-[11px] text-slate-500 font-semibold">Life Balance</p>
                                <p class="text-xl sm:text-2xl font-extrabold text-sky-700 dark:text-sky-400 mt-0.5">82<span class="text-xs font-semibold text-slate-400">/100</span></p>
                            </div>
                            <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-slate-800/80 border border-slate-200/70 dark:border-slate-700">
                                <p class="text-[11px] text-slate-500 font-semibold">Fokus Kantor</p>
                                <p class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white mt-0.5">85<span class="text-xs font-semibold text-slate-400">/100</span></p>
                            </div>
                            <div class="p-3.5 rounded-2xl bg-teal-50/70 dark:bg-slate-800/80 border border-teal-100 dark:border-slate-700">
                                <p class="text-[11px] text-slate-500 font-semibold">Wellbeing</p>
                                <p class="text-xl sm:text-2xl font-extrabold text-teal-700 dark:text-teal-400 mt-0.5">79<span class="text-xs font-semibold text-slate-400">/100</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3-COLUMN BOTTOM BAR (Directly mirroring test2.jpg: Jam Operasional/Ritme, Pemulihan/Alert, & Quick Check-in) --}}
    <section class="bg-white dark:bg-slate-900 border-t border-slate-200/80 dark:border-slate-800 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-3 gap-8 items-start">
                {{-- Kolom 1: Jam Ritme Kerja & Pemulihan (Seperti "Opening Hours" di gambar) --}}
                <div class="space-y-4">
                    <h2 class="text-lg font-extrabold text-slate-900 dark:text-white">Ritme Jam Kerja &amp; Jeda</h2>
                    <div class="border-l-2 border-sky-400 pl-4 space-y-2.5 text-xs sm:text-sm">
                        <div class="flex justify-between gap-4">
                            <span class="text-slate-500">Senin – Kamis (Kantor)</span>
                            <span class="font-semibold text-slate-800 dark:text-slate-200">08.00 – 17.00</span>
                        </div>
                        <div class="flex justify-between gap-4">
                            <span class="text-slate-500">Jeda Peregangan &amp; Mata</span>
                            <span class="font-semibold text-teal-600 dark:text-teal-400">Tiap 60–90 Menit</span>
                        </div>
                        <div class="flex justify-between gap-4">
                            <span class="text-slate-500">Jumat (Evaluasi Mingguan)</span>
                            <span class="font-semibold text-slate-800 dark:text-slate-200">08.00 – 16.30</span>
                        </div>
                        <div class="flex justify-between gap-4">
                            <span class="text-slate-500">Pemulihan &amp; Waktu Pribadi</span>
                            <span class="font-semibold text-sky-600 dark:text-sky-400">17.30 – 22.00</span>
                        </div>
                    </div>
                </div>

                {{-- Kolom 2: Pemantauan Kelelahan & Akses Cepat (Seperti "Emergency" pill button di gambar) --}}
                <div class="space-y-4">
                    <h2 class="text-lg font-extrabold text-slate-900 dark:text-white">Pemulihan &amp; Wellness</h2>
                    <a href="{{ Route::has('wellbeing.index') ? route('wellbeing.index') : route('login') }}"
                       class="inline-flex items-center gap-2.5 px-5 py-2.5 rounded-full bg-gradient-to-r from-blue-600 to-sky-500 hover:opacity-95 text-white text-xs sm:text-sm font-bold shadow-sm transition">
                        <i data-lucide="heart-pulse" class="w-4 h-4"></i>
                        <span>Cek Kondisi Harian</span>
                    </a>
                    <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                        Pantau tingkat stres, kelelahan kerja, dan kualitas tidur secara berkala agar performa tetap terjaga tanpa memicu kelelahan berlebih.
                    </p>
                </div>

                {{-- Kolom 3: Form Cepat Check-in / Mulai Sesi (Seperti "Make an Appointment" card di gambar) --}}
                <div class="rounded-2xl border border-sky-200/80 dark:border-slate-700 bg-white dark:bg-slate-950/60 p-5 shadow-sm space-y-3.5">
                    <h2 class="text-base font-extrabold text-slate-900 dark:text-white">Mulai Sesi Keseimbangan</h2>
                    <form method="GET" action="{{ Route::has('register') ? route('register') : route('login') }}" class="space-y-3">
                        <div class="grid grid-cols-2 gap-2.5">
                            <select name="fokus" class="px-3 py-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white text-xs text-slate-700 outline-none">
                                <option value="office">Aktivitas Kantor</option>
                                <option value="health">Kesehatan &amp; Istirahat</option>
                                <option value="study">Kuliah &amp; Riset</option>
                            </select>
                            <select name="peran" class="px-3 py-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white text-xs text-slate-700 outline-none">
                                <option value="PROFESSIONAL">Profesional</option>
                                <option value="STUDENT">Mahasiswa</option>
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-2.5">
                            <input type="text" name="nama" placeholder="Nama Anda"
                                   class="px-3 py-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white text-xs outline-none">
                            <input type="text" name="target_jam" placeholder="Target Jam (mis. 6j)"
                                   class="px-3 py-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white text-xs outline-none">
                        </div>
                        <button type="submit"
                                class="w-full py-2.5 px-4 rounded-full bg-gradient-to-r from-blue-600 via-sky-500 to-teal-500 hover:opacity-95 text-white text-xs font-bold shadow-sm transition">
                            Buat Rencana Keseimbangan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    {{-- SEGMEN PENGGUNA (PROFESSIONAL & STUDENT) --}}
    <section id="segmen" class="py-16 bg-slate-50/70 dark:bg-slate-950/60 border-t border-slate-200/80 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">Adaptif untuk Aktivitas Kantor &amp; Akademik</h2>
                <p class="text-slate-600 dark:text-slate-400 mt-2 text-sm">
                    Menyesuaikan target produktivitas, jeda pemulihan, dan rekomendasi berdasarkan profil Anda.
                </p>
            </div>

            <div class="grid md:grid-cols-2 gap-8">
                <div class="p-7 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
                    <div class="w-12 h-12 rounded-2xl bg-sky-100 dark:bg-sky-950 text-sky-700 dark:text-sky-300 flex items-center justify-center mb-4">
                        <i data-lucide="briefcase" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white">Pekerja Kantor &amp; Profesional</h3>
                    <p class="text-slate-600 dark:text-slate-400 mt-2 text-sm leading-relaxed">
                        Atur jadwal kerja kantor, rapat, dan tenggat proyek sambil menjaga kesehatan postur, hidrasi, dan waktu istirahat harian.
                    </p>
                    <ul class="mt-4 space-y-2 text-sm text-slate-700 dark:text-slate-300">
                        <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-teal-600"></i> Log pekerjaan kantor, rapat, dan fokus mendalam</li>
                        <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-teal-600"></i> Pemantauan kelelahan kerja &amp; jam pemulihan</li>
                    </ul>
                </div>

                <div class="p-7 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
                    <div class="w-12 h-12 rounded-2xl bg-teal-100 dark:bg-teal-950 text-teal-700 dark:text-teal-300 flex items-center justify-center mb-4">
                        <i data-lucide="graduation-cap" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white">Pelajar &amp; Mahasiswa</h3>
                    <p class="text-slate-600 dark:text-slate-400 mt-2 text-sm leading-relaxed">
                        Kelola perkuliahan, tugas akhir, dan jadwal riset tanpa mengorbankan kualitas tidur dan kesehatan mental.
                    </p>
                    <ul class="mt-4 space-y-2 text-sm text-slate-700 dark:text-slate-300">
                        <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-teal-600"></i> Pelacakan tugas kuliah, deadline, dan progres target</li>
                        <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-teal-600"></i> Evaluasi stres &amp; ritme belajar harian</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- 6 MODUL UTAMA --}}
    <section id="fitur" class="py-16 bg-white dark:bg-slate-900 border-t border-slate-200/80 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">6 Modul Terintegrasi BALANCEWORK</h2>
                <p class="text-slate-600 dark:text-slate-400 mt-2 text-sm">
                    Seluruh modul saling terhubung untuk menilai keseimbangan kerja, kesehatan, dan pemulihan Anda.
                </p>
            </div>

            @php
                $features = [
                    ['icon' => 'calendar-clock', 'title' => 'Activity & Focus Logger', 'desc' => 'Catat aktivitas kantor atau studi, durasi aktual, rating fokus, dan interupsi harian.'],
                    ['icon' => 'list-checks', 'title' => 'Goals & Task Management', 'desc' => 'Kelola prioritas tugas, tenggat waktu, dan progres pencapaian target jangka panjang.'],
                    ['icon' => 'heart-pulse', 'title' => 'Daily Wellbeing Check-in', 'desc' => 'Evaluasi harian skala 1–5 untuk stres, kelelahan, mood, energi, tidur, dan beban kerja.'],
                    ['icon' => 'coffee', 'title' => 'Rest & Recovery Sessions', 'desc' => 'Catat jeda istirahat, makan, olahraga, relaksasi, dan tidur lengkap dengan kualitasnya.'],
                    ['icon' => 'bar-chart-3', 'title' => 'Balance Intelligence Snapshot', 'desc' => 'Hitung skor Produktivitas, Wellbeing, dan Life Balance beserta tingkat risikonya.'],
                    ['icon' => 'bot', 'title' => 'AI Balance Advisor & Notifikasi', 'desc' => 'Diskusikan pembagian prioritas kerja dan pemulihan secara interaktif bersama AI.'],
                ];
            @endphp

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($features as $feature)
                    <div class="bg-slate-50/70 dark:bg-slate-950/60 p-6 rounded-2xl border border-slate-200/80 dark:border-slate-800 transition">
                        <div class="w-11 h-11 rounded-xl bg-sky-100 dark:bg-sky-950 text-sky-700 dark:text-sky-300 flex items-center justify-center mb-4">
                            <i data-lucide="{{ $feature['icon'] }}" class="w-5 h-5"></i>
                        </div>
                        <h3 class="text-base font-bold text-slate-900 dark:text-white">{{ $feature['title'] }}</h3>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-2 leading-relaxed">{{ $feature['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- DOMAIN AKTIVITAS --}}
    <section id="kategori" class="py-14 bg-slate-50/70 dark:bg-slate-950/60 border-t border-slate-200/80 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white mb-6">Domain Aktivitas Terdaftar</h2>
            <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-4">
                @foreach ($categories as $domain => $items)
                    <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
                        <span class="inline-block text-xs font-bold uppercase tracking-wider px-2.5 py-1 rounded-lg bg-sky-100 dark:bg-sky-950 text-sky-800 dark:text-sky-300 mb-3">
                            {{ $domain }}
                        </span>
                        <ul class="space-y-1.5 text-sm text-slate-700 dark:text-slate-300">
                            @foreach ($items as $item)
                                <li class="flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span>
                                    {{ $item->category_name }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- KONTAK & INFO (BAGIAN PALING BAWAH SEBELUM LOGIN/MASUK) --}}
    <section id="kontak-info" class="py-16 bg-white dark:bg-slate-900 border-t border-slate-200/80 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sky-50 dark:bg-sky-950/70 border border-sky-200/80 dark:border-sky-800 text-sky-700 dark:text-sky-300 text-xs font-bold mb-3">
                        <i data-lucide="info" class="w-3.5 h-3.5 text-teal-600"></i>
                        <span>Pusat Bantuan &amp; Informasi</span>
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">Kontak &amp; Informasi BALANCEWORK</h2>
                    <p class="text-sm text-slate-600 dark:text-slate-400 mt-1.5 max-w-2xl">
                        Hubungi tim dukungan kami untuk pertanyaan seputar akun, integrasi aktivitas kantor &amp; akademik, atau panduan penggunaan platform.
                    </p>
                </div>
                <a href="{{ Route::has('login') ? route('login') : '#beranda' }}"
                   class="inline-flex items-center gap-2 self-start md:self-auto px-5 py-2.5 rounded-full bg-slate-900 dark:bg-slate-800 hover:bg-sky-600 text-white text-xs sm:text-sm font-bold transition">
                    <i data-lucide="log-in" class="w-4 h-4"></i>
                    <span>Masuk ke Akun</span>
                </a>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="p-5 rounded-2xl bg-slate-50/80 dark:bg-slate-950/60 border border-slate-200/80 dark:border-slate-800 space-y-2.5">
                    <div class="w-10 h-10 rounded-xl bg-sky-100 dark:bg-sky-950 text-sky-700 dark:text-sky-300 flex items-center justify-center">
                        <i data-lucide="mail" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">Email Dukungan</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">Layanan bantuan teknis dan pertanyaan pengguna.</p>
                    <p class="text-xs sm:text-sm font-bold text-sky-600 dark:text-teal-400">support@balancework.id</p>
                </div>

                <div class="p-5 rounded-2xl bg-slate-50/80 dark:bg-slate-950/60 border border-slate-200/80 dark:border-slate-800 space-y-2.5">
                    <div class="w-10 h-10 rounded-xl bg-teal-100 dark:bg-teal-950 text-teal-700 dark:text-teal-300 flex items-center justify-center">
                        <i data-lucide="phone-call" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">Telepon &amp; WhatsApp</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">Konsultasi operasional Senin – Jumat, 08.00 – 17.00 WIB.</p>
                    <p class="text-xs sm:text-sm font-bold text-slate-800 dark:text-slate-200">+62 21 5088 2410</p>
                </div>

                <div class="p-5 rounded-2xl bg-slate-50/80 dark:bg-slate-950/60 border border-slate-200/80 dark:border-slate-800 space-y-2.5">
                    <div class="w-10 h-10 rounded-xl bg-indigo-100 dark:bg-indigo-950 text-indigo-700 dark:text-indigo-300 flex items-center justify-center">
                        <i data-lucide="map-pin" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">Alamat Kantor</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">Menara Kesehatan &amp; Inovasi Lt. 8, Jl. Jend. Sudirman Kav. 45, Jakarta Selatan.</p>
                    <p class="text-xs font-semibold text-teal-600 dark:text-teal-400">Indonesia 12930</p>
                </div>

                <div class="p-5 rounded-2xl bg-slate-50/80 dark:bg-slate-950/60 border border-slate-200/80 dark:border-slate-800 space-y-2.5">
                    <div class="w-10 h-10 rounded-xl bg-amber-100 dark:bg-amber-950 text-amber-700 dark:text-amber-300 flex items-center justify-center">
                        <i data-lucide="book-open-check" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">Informasi Sistem</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">Platform pemantauan keseimbangan kerja, studi, istirahat, dan AI Balance Advisor v3.0.</p>
                    <p class="text-xs font-semibold text-slate-700 dark:text-slate-300">Gratis untuk Profesional &amp; Mahasiswa</p>
                </div>
            </div>
        </div>
    </section>

    {{-- FOOTER & NON-CLINICAL DISCLAIMER --}}
    <footer id="cara-kerja" class="bg-slate-900 text-slate-400 py-10 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-2 text-white font-bold">
                    <i data-lucide="heart-pulse" class="w-5 h-5 text-teal-400"></i>
                    <span>BALANCEWORK</span>
                </div>
                <p class="text-xs text-slate-500">© {{ date('Y') }} BALANCEWORK. Healthcare &amp; Daily Office Balance Intelligence.</p>
            </div>
            <p class="text-xs text-slate-500 leading-relaxed border-t border-slate-800/80 pt-4">
                <strong>Catatan Non-Klinis:</strong> Seluruh indikator kesejahteraan, evaluasi harian, dan rekomendasi AI pada BALANCEWORK berfungsi untuk membantu pengelolaan aktivitas kerja dan pemulihan pribadi, bukan sebagai diagnosis medis profesional.
            </p>
        </div>
    </footer>
@endsection
