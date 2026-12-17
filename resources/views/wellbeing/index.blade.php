@extends('layouts.app')

@section('title', 'Wellbeing & Istirahat — BALANCEWORK')
@section('header', 'Daily Wellbeing Check-in & Pemulihan')

@section('content')
<div class="space-y-6">
    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="grid lg:grid-cols-12 gap-6">
        {{-- KOLOM KIRI: DAILY WELLBEING SELF-ASSESSMENT (1-5) --}}
        <div class="lg:col-span-6 bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-sm space-y-5">
            <div>
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900">1. Evaluasi Kesejahteraan Harian</h2>
                    @if ($todayAssessment)
                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold">
                            Sudah diisi hari ini
                        </span>
                    @endif
                </div>
                <p class="text-xs text-slate-500 mt-1">
                    Skala 1–5. Indikator non-klinis untuk memantau beban mental & pemulihan fisik Anda.
                </p>
            </div>

            @php
                $indicators = [
                    ['name' => 'stress_level', 'label' => 'Tingkat Stres', 'hint' => '1 = Sangat Tenang, 5 = Sangat Stres', 'default' => $todayAssessment->stress_level ?? 3],
                    ['name' => 'fatigue_level', 'label' => 'Tingkat Kelelahan (Fatigue)', 'hint' => '1 = Segar, 5 = Sangat Lelah', 'default' => $todayAssessment->fatigue_level ?? 3],
                    ['name' => 'mood_level', 'label' => 'Suasana Hati (Mood)', 'hint' => '1 = Sangat Rendah, 5 = Sangat Positif', 'default' => $todayAssessment->mood_level ?? 4],
                    ['name' => 'energy_level', 'label' => 'Level Energi', 'hint' => '1 = Terkuras, 5 = Penuh Energi', 'default' => $todayAssessment->energy_level ?? 3],
                    ['name' => 'sleep_quality', 'label' => 'Kualitas Tidur Terakhir', 'hint' => '1 = Sangat Buruk, 5 = Sangat Nyenyak', 'default' => $todayAssessment->sleep_quality ?? 4],
                    ['name' => 'perceived_workload', 'label' => 'Persepsi Beban Kerja / Studi', 'hint' => '1 = Sangat Ringan, 5 = Sangat Berat', 'default' => $todayAssessment->perceived_workload ?? 3],
                ];
            @endphp

            <form method="POST" action="{{ route('wellbeing.assessment.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Evaluasi</label>
                    <input type="date" name="assessment_date" value="{{ $today }}" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                </div>

                <div class="space-y-3">
                    @foreach ($indicators as $ind)
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-bold text-slate-800">{{ $ind['label'] }}</span>
                                <span class="text-[11px] text-slate-400">{{ $ind['hint'] }}</span>
                            </div>
                            <div class="grid grid-cols-5 gap-2">
                                @for ($i = 1; $i <= 5; $i++)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="{{ $ind['name'] }}" value="{{ $i }}" class="peer sr-only"
                                               {{ (int) old($ind['name'], $ind['default']) === $i ? 'checked' : '' }}>
                                        <div class="py-1.5 text-center rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-600 peer-checked:bg-brand-600 peer-checked:text-white peer-checked:border-brand-600 transition">
                                            {{ $i }}
                                        </div>
                                    </label>
                                @endfor
                            </div>
                        </div>
                    @endforeach
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Refleksi Pribadi (Opsional)</label>
                    <textarea name="assessment_notes" rows="2" placeholder="Apa yang memengaruhi energi atau beban kerja Anda hari ini?"
                              class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">{{ old('assessment_notes', $todayAssessment->assessment_notes ?? '') }}</textarea>
                </div>

                <button type="submit"
                        class="w-full py-3 px-4 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-bold shadow-sm transition">
                    {{ $todayAssessment ? 'Perbarui Evaluasi Hari Ini' : 'Simpan Evaluasi Harian' }}
                </button>
            </form>
        </div>

        {{-- KOLOM KANAN: REST & RECOVERY SESSIONS + RIWAYAT --}}
        <div class="lg:col-span-6 space-y-6">
            {{-- Form Catat Sesi Istirahat --}}
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">2. Catat Sesi Istirahat & Pemulihan</h2>
                        <p class="text-xs text-slate-500">Total istirahat tercatat hari ini: <strong class="text-brand-600">{{ $todayRestMinutes }} menit</strong></p>
                    </div>
                </div>

                <form method="POST" action="{{ route('wellbeing.rest.store') }}" class="space-y-3.5">
                    @csrf
                    <div class="grid sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Pemulihan</label>
                            <select name="rest_type" required class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                                <option value="SHORT_BREAK">Istirahat Singkat (Short Break)</option>
                                <option value="MEAL">Makan / Nutrisi (Meal)</option>
                                <option value="EXERCISE">Olahraga (Exercise)</option>
                                <option value="MINDFULNESS">Relaksasi / Mindfulness</option>
                                <option value="SLEEP">Tidur (Sleep)</option>
                                <option value="PERSONAL_TIME">Waktu Pribadi (Personal Time)</option>
                                <option value="OTHER">Lainnya</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal</label>
                            <input type="date" name="session_date" value="{{ $today }}" required
                                   class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Jam Mulai</label>
                            <input type="time" name="start_time" value="{{ now()->format('H:i') }}" required
                                   class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Durasi (Menit)</label>
                            <input type="number" name="duration_minutes" value="15" min="5" max="960" required
                                   class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Kualitas (1–5)</label>
                            <select name="quality_rating" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white">
                                <option value="5">5 — Sangat Segar</option>
                                <option value="4" selected>4 — Baik</option>
                                <option value="3">3 — Cukup</option>
                                <option value="2">2 — Kurang</option>
                                <option value="1">1 — Tidak Efektif</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan (Opsional)</label>
                        <input type="text" name="notes" placeholder="Contoh: Jalan kaki sore 30 menit / Makan siang"
                               class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                    </div>

                    <button type="submit"
                            class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold transition">
                        + Simpan Sesi Istirahat
                    </button>
                </form>
            </div>

            {{-- Daftar Riwayat Istirahat --}}
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
                <h3 class="text-base font-bold text-slate-900 mb-3">Riwayat Sesi Pemulihan Terbaru</h3>
                @if ($restSessions->isNotEmpty())
                    <div class="space-y-2.5">
                        @foreach ($restSessions as $rest)
                            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-between gap-3">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="px-2 py-0.5 rounded-md bg-teal-50 text-teal-700 text-[11px] font-bold">
                                            {{ $rest->rest_type }}
                                        </span>
                                        <span class="text-xs font-bold text-slate-900">{{ $rest->duration_minutes }} menit</span>
                                        @if ($rest->quality_rating)
                                            <span class="text-[11px] text-amber-600 font-semibold">• Kualitas {{ $rest->quality_rating }}/5</span>
                                        @endif
                                    </div>
                                    <p class="text-[11px] text-slate-500 mt-1">
                                        {{ $rest->session_date->format('d M Y') }} ({{ $rest->started_at->format('H:i') }})
                                        {{ $rest->notes ? '— ' . $rest->notes : '' }}
                                    </p>
                                </div>
                                <form method="POST" action="{{ route('wellbeing.rest.destroy', $rest->rest_session_id) }}" onsubmit="return confirm('Hapus catatan istirahat ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-slate-400 hover:text-rose-600 p-1">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-slate-500">Belum ada catatan sesi istirahat.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection