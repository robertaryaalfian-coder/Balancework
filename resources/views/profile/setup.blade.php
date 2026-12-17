@extends('layouts.app')

@section('title', ($isOnboarding ? 'Setup Profil' : 'Pengaturan Profil') . ' — BALANCEWORK')
@section('header', $isOnboarding ? 'Lengkapi Profil Keseimbangan Anda' : 'Profil & Preferensi Kategori')

@section('content')
@php
    $profile = $user->profile;
    $isStudent = $user->isStudent();
@endphp

<div class="max-w-4xl mx-auto">
    @if ($errors->any())
        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('profile.update') }}" method="POST" class="space-y-8">
        @csrf

        {{-- SECTION 1: IDENTITAS & PERAN --}}
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-sm space-y-5">
            <div>
                <h2 class="text-lg font-bold text-slate-900">1. Informasi {{ $isStudent ? 'Akademik' : 'Profesional' }}</h2>
                <p class="text-sm text-slate-500 mt-0.5">Digunakan untuk mempersonalisasi analisis beban dan rekomendasi AI Balance Advisor.</p>
            </div>

            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                    <input type="text" name="full_name" value="{{ old('full_name', $user->full_name) }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Zona Waktu</label>
                    <select name="timezone" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:ring-2 focus:ring-brand-500 outline-none">
                        @foreach (['Asia/Jakarta' => 'WIB (Asia/Jakarta)', 'Asia/Makassar' => 'WITA (Asia/Makassar)', 'Asia/Jayapura' => 'WIT (Asia/Jayapura)'] as $tz => $label)
                            <option value="{{ $tz }}" {{ old('timezone', $user->timezone) === $tz ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        {{ $isStudent ? 'Nama Universitas / Sekolah' : 'Nama Perusahaan / Instansi' }}
                    </label>
                    <input type="text" name="institution_or_company"
                           value="{{ old('institution_or_company', $profile->institution_or_company ?? '') }}"
                           placeholder="{{ $isStudent ? 'Contoh: Universitas Contoh' : 'Contoh: PT Digital Nusantara / Independen' }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        {{ $isStudent ? 'Program Studi / Jurusan' : 'Jabatan / Profesi' }}
                    </label>
                    <input type="text" name="occupation_or_program"
                           value="{{ old('occupation_or_program', $profile->occupation_or_program ?? '') }}"
                           placeholder="{{ $isStudent ? 'Contoh: Sistem Informasi' : 'Contoh: Business Analyst / Web Developer' }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>

                @if ($isStudent)
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Jenjang Pendidikan</label>
                        <select name="education_level" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:ring-2 focus:ring-brand-500 outline-none">
                            @foreach (['SMA_SMK' => 'SMA / SMK', 'D3' => 'Diploma 3 (D3)', 'D4_S1' => 'Sarjana (D4 / S1)', 'S2' => 'Magister (S2)', 'S3' => 'Doktor (S3)'] as $val => $text)
                                <option value="{{ $val }}" {{ old('education_level', $profile->education_level ?? 'D4_S1') === $val ? 'selected' : '' }}>{{ $text }}</option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <input type="hidden" name="education_level" value="NOT_APPLICABLE">
                @endif

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        {{ $isStudent ? 'Fakultas' : 'Departemen / Divisi' }}
                    </label>
                    <input type="text" name="faculty_or_department"
                           value="{{ old('faculty_or_department', $profile->faculty_or_department ?? '') }}"
                           placeholder="{{ $isStudent ? 'Contoh: Fakultas Teknologi Informasi' : 'Contoh: Business Technology' }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        {{ $isStudent ? 'Tahun Studi / Semester ke-' : 'Lama Pengalaman Kerja (Tahun)' }}
                    </label>
                    <input type="number" min="1" max="50" name="study_or_work_year"
                           value="{{ old('study_or_work_year', $profile->study_or_work_year ?? '') }}"
                           placeholder="Contoh: 3"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
            </div>
        </div>

        {{-- SECTION 2: JAM IDEAL & TARGET HARIAN --}}
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-sm space-y-5">
            <div>
                <h2 class="text-lg font-bold text-slate-900">2. Target Ritme Kerja / Belajar & Istirahat</h2>
                <p class="text-sm text-slate-500 mt-0.5">Nilai ini menjadi acuan perhitungan <em>Balance Snapshot</em> harian Anda.</p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5 items-start">
                <div class="flex flex-col">
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5 min-h-[2.5rem] flex items-end">Jam Mulai Ideal</label>
                    <input type="time" name="preferred_work_start"
                           value="{{ old('preferred_work_start', isset($profile->preferred_work_start) ? substr($profile->preferred_work_start, 0, 5) : '08:00') }}"
                           class="w-full h-11 px-4 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                    <p class="text-xs text-slate-400 mt-1">Default: 08:00</p>
                </div>

                <div class="flex flex-col">
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5 min-h-[2.5rem] flex items-end">Jam Selesai Ideal</label>
                    <input type="time" name="preferred_work_end"
                           value="{{ old('preferred_work_end', isset($profile->preferred_work_end) ? substr($profile->preferred_work_end, 0, 5) : '17:00') }}"
                           class="w-full h-11 px-4 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                    <p class="text-xs text-slate-400 mt-1">Default: 17:00</p>
                </div>

                <div class="flex flex-col">
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5 min-h-[2.5rem] flex items-end">Target Produktif (Menit/Hari)</label>
                    <input type="number" min="30" max="960" name="daily_productive_target_minutes" required
                           value="{{ old('daily_productive_target_minutes', $profile->daily_productive_target_minutes ?? 360) }}"
                           class="w-full h-11 px-4 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                    <p class="text-xs text-slate-400 mt-1">Default: 360 menit (6 jam)</p>
                </div>

                <div class="flex flex-col">
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5 min-h-[2.5rem] flex items-end">Target Istirahat (Menit/Hari)</label>
                    <input type="number" min="15" max="720" name="daily_rest_target_minutes" required
                           value="{{ old('daily_rest_target_minutes', $profile->daily_rest_target_minutes ?? 120) }}"
                           class="w-full h-11 px-4 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                    <p class="text-xs text-slate-400 mt-1">Default: 120 menit (2 jam)</p>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Catatan Profil (Opsional)</label>
                <textarea name="profile_notes" rows="2" placeholder="Contoh: Fokus menyelesaikan proyek akhir sambil menjaga olahraga sore."
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-brand-500 outline-none">{{ old('profile_notes', $profile->profile_notes ?? '') }}</textarea>
            </div>
        </div>

        {{-- SECTION 3: PREFERENSI KATEGORI AKTIVITAS --}}
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-sm space-y-5">
            <div>
                <h2 class="text-lg font-bold text-slate-900">3. Kategori Aktivitas Aktif</h2>
                <p class="text-sm text-slate-500 mt-0.5">Centang kategori yang relevan untuk aktivitas harian Anda. Anda juga dapat memberi label kustom.</p>
            </div>

            <div class="space-y-6">
                @foreach ($categories as $domain => $items)
                    <div>
                        <span class="inline-block text-xs font-bold uppercase tracking-wider px-2.5 py-1 rounded-lg bg-brand-100 text-brand-800 mb-3">
                            Domain: {{ $domain }}
                        </span>
                        <div class="grid sm:grid-cols-2 gap-3">
                            @foreach ($items as $cat)
                                @php
                                    $pref = $preferences->get($cat->category_id);
                                    $isChecked = $isOnboarding ? true : ($pref && $pref->is_enabled);
                                @endphp
                                <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/70 space-y-2.5">
                                    <label class="flex items-start gap-3 cursor-pointer">
                                        <input type="checkbox" name="categories[]" value="{{ $cat->category_id }}"
                                               {{ $isChecked ? 'checked' : '' }}
                                               class="mt-0.5 w-4 h-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                                        <div>
                                            <p class="text-sm font-bold text-slate-900">{{ $cat->category_name }}</p>
                                            <p class="text-xs text-slate-500">{{ $cat->description }}</p>
                                        </div>
                                    </label>
                                    <input type="text" name="custom_labels[{{ $cat->category_id }}]"
                                           value="{{ old('custom_labels.' . $cat->category_id, $pref->custom_label ?? '') }}"
                                           placeholder="Label kustom (opsional, misal: Riset Tesis)"
                                           class="w-full px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-xs focus:ring-2 focus:ring-brand-500 outline-none">
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <button type="submit"
                    class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm shadow-sm transition">
                <i data-lucide="save" class="w-4 h-4"></i>
                Simpan Profil & Lanjut ke Dashboard
            </button>
        </div>
    </form>
</div>
@endsection