@extends('layouts.app')

@section('title', 'Aktivitas & Focus Log — BALANCEWORK')
@section('header', 'Aktivitas & Focus Logger')

@section('header_actions')
    <form method="GET" action="{{ route('activities.index') }}" class="flex items-center gap-2">
        <input type="date" name="date" value="{{ $selectedDate }}" onchange="this.form.submit()"
               class="text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 px-3 py-1.5 rounded-xl border border-slate-200 outline-none cursor-pointer">
    </form>
@endsection

@section('content')
<div class="space-y-6">
    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- LIVE FOCUS TIMER BANNER --}}
    @if ($activeLog)
        <div class="p-6 rounded-3xl bg-slate-900 text-white shadow-lg flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="space-y-1">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-500/20 text-brand-300 text-xs font-bold">
                    <span class="w-2 h-2 rounded-full bg-brand-400 animate-ping"></span>
                    SESI FOKUS SEDANG BERJALAN
                </div>
                <h3 class="text-xl font-extrabold mt-2">
                    {{ $activeLog->activity->activity_title ?? 'Sesi Fokus Mandiri' }}
                </h3>
                <p class="text-xs text-slate-400">
                    Mulai pukul {{ $activeLog->started_at->format('H:i:s') }} •
                    Durasi berjalan: <span id="live-timer" class="text-brand-400 font-bold text-sm">00:00</span>
                </p>
            </div>

            <form method="POST" action="{{ route('focus.stop', $activeLog->log_id) }}"
                  class="grid sm:grid-cols-4 gap-3 items-end bg-slate-800/80 p-4 rounded-2xl border border-slate-700">
                @csrf
                <div>
                    <label class="block text-[11px] text-slate-400 mb-1">Rating Fokus (1–5)</label>
                    <select name="focus_rating" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                        <option value="5">5 — Sangat Fokus</option>
                        <option value="4" selected>4 — Baik</option>
                        <option value="3">3 — Cukup</option>
                        <option value="2">2 — Kurang Fokus</option>
                        <option value="1">1 — Banyak Terganggu</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] text-slate-400 mb-1">Jumlah Interupsi</label>
                    <input type="number" name="interruption_count" value="0" min="0" max="100"
                           class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                </div>
                <div>
                    <label class="block text-[11px] text-slate-400 mb-1">Catatan Singkat</label>
                    <input type="text" name="notes" placeholder="Opsional..."
                           class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                </div>
                <div class="flex flex-col gap-1.5">
                    @if ($activeLog->activity_id)
                        <label class="flex items-center gap-1.5 text-[11px] text-slate-300 cursor-pointer">
                            <input type="checkbox" name="mark_activity_completed" value="1" class="rounded text-brand-600">
                            Tandai aktivitas selesai
                        </label>
                    @endif
                    <button type="submit"
                            class="w-full py-2 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition">
                        Selesai & Simpan Log
                    </button>
                </div>
            </form>
        </div>
    @else
        <div class="p-4 rounded-2xl bg-brand-50 border border-brand-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-brand-600 text-white flex items-center justify-center shrink-0">
                    <i data-lucide="timer" class="w-4 h-4"></i>
                </div>
                <div>
                    <p class="text-sm font-bold text-slate-900">Mode Fokus Mendalam (Deep Work / Study)</p>
                    <p class="text-xs text-slate-600">Klik tombol Mulai Fokus pada aktivitas di bawah atau mulai sesi fokus bebas sekarang.</p>
                </div>
            </div>
            <form method="POST" action="{{ route('focus.start') }}">
                @csrf
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold shadow-sm transition">
                    + Mulai Sesi Fokus Bebas
                </button>
            </form>
        </div>
    @endif

    <div class="grid lg:grid-cols-12 gap-6">
        {{-- FORM TAMBAH AKTIVITAS BARU --}}
        <div class="lg:col-span-5 bg-white p-6 rounded-3xl border border-slate-200 shadow-sm h-fit">
            <h2 class="text-base font-bold text-slate-900 mb-4">Jadwalkan / Catat Aktivitas</h2>

            <form method="POST" action="{{ route('activities.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Aktivitas</label>
                    <input type="text" name="activity_title" required
                           placeholder="Contoh: Analisis kebutuhan sistem / Kuliah Basis Data"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>

                <div class="grid sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori</label>
                        <select name="category_id" required class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->category_id }}">[{{ $cat->activity_domain }}] {{ $cat->display_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal</label>
                        <input type="date" name="activity_date" value="{{ $selectedDate }}" required
                               class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Mulai</label>
                        <input type="time" id="act-start-time" name="start_time" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Selesai</label>
                        <input type="time" id="act-end-time" name="end_time" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">
                            Estimasi (Mnt)
                            <span id="auto-est-badge" class="hidden ml-1 text-[10px] font-bold text-teal-600">(Auto)</span>
                        </label>
                        <input type="number" id="act-estimated-minutes" name="estimated_duration_minutes" min="1" max="1440" placeholder="Otomatis"
                               class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm bg-slate-50/70">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Prioritas</label>
                        <select name="priority" class="w-full px-2.5 py-2 rounded-xl border border-slate-300 text-xs bg-white">
                            <option value="MEDIUM">MEDIUM</option>
                            <option value="HIGH">HIGH</option>
                            <option value="URGENT">URGENT</option>
                            <option value="LOW">LOW</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Energi</label>
                        <select name="energy_required" class="w-full px-2.5 py-2 rounded-xl border border-slate-300 text-xs bg-white">
                            <option value="MEDIUM">MEDIUM</option>
                            <option value="HIGH">HIGH</option>
                            <option value="LOW">LOW</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Status Awal</label>
                        <select name="activity_status" class="w-full px-2.5 py-2 rounded-xl border border-slate-300 text-xs bg-white">
                            <option value="PLANNED">PLANNED</option>
                            <option value="IN_PROGRESS">IN_PROGRESS</option>
                            <option value="COMPLETED">COMPLETED</option>
                        </select>
                    </div>
                </div>

                @if ($goals->isNotEmpty())
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Hubungkan ke Goal (Opsional)</label>
                        <select name="goal_id" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white">
                            <option value="">-- Tidak terhubung ke goal --</option>
                            @foreach ($goals as $g)
                                <option value="{{ $g->goal_id }}">{{ $g->goal_title }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi (Opsional)</label>
                    <textarea name="activity_description" rows="2" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm"></textarea>
                </div>

                <button type="submit"
                        class="w-full py-2.5 px-4 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-bold shadow-sm transition">
                    Simpan Aktivitas
                </button>
            </form>
        </div>

        {{-- DAFTAR AKTIVITAS TANGGAL TERPILIH & RIWAYAT LOG --}}
        <div class="lg:col-span-7 space-y-6">
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Daftar Aktivitas ({{ \Carbon\Carbon::parse($selectedDate)->format('d M Y') }})</h2>
                        <p class="text-xs text-slate-500">Total {{ $activities->count() }} aktivitas terjadwal</p>
                    </div>
                </div>

                @if ($activities->isNotEmpty())
                    <div class="space-y-3">
                        @foreach ($activities as $act)
                            @php
                                $statusBadge = match ($act->activity_status) {
                                    'COMPLETED' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'IN_PROGRESS' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                    'POSTPONED', 'CANCELLED' => 'bg-slate-100 text-slate-600 border-slate-200',
                                    default => 'bg-amber-50 text-amber-700 border-amber-200',
                                };
                            @endphp
                            <div class="p-4 rounded-2xl border border-slate-200/80 bg-slate-50/60 space-y-3">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="px-2 py-0.5 rounded-md bg-brand-100 text-brand-800 text-[11px] font-bold">
                                                {{ $act->category->category_name ?? 'Kategori' }}
                                            </span>
                                            <span class="px-2 py-0.5 rounded-md border text-[11px] font-bold {{ $statusBadge }}">
                                                {{ $act->activity_status }}
                                            </span>
                                            <span class="text-[11px] font-semibold text-slate-400">
                                                Prioritas: {{ $act->priority }} • Energi: {{ $act->energy_required }}
                                            </span>
                                        </div>
                                        <h3 class="text-sm font-bold text-slate-900 mt-1.5">{{ $act->activity_title }}</h3>
                                        @if ($act->activity_description)
                                            <p class="text-xs text-slate-600 mt-0.5">{{ $act->activity_description }}</p>
                                        @endif
                                    </div>

                                    <form method="POST" action="{{ route('activities.destroy', $act->activity_id) }}"
                                          onsubmit="return confirm('Hapus aktivitas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-slate-400 hover:text-rose-600 p-1">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>

                                <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-slate-200/70 text-xs">
                                    <div class="text-slate-500">
                                        @if ($act->start_time)
                                            <span>{{ substr($act->start_time, 0, 5) }}{{ $act->end_time ? ' – ' . substr($act->end_time, 0, 5) : '' }} •</span>
                                        @endif
                                        <span>Estimasi: <strong>{{ $act->estimated_duration_minutes ?? '-' }} mnt</strong></span>
                                        @if ($act->actual_duration_minutes)
                                            <span> • Aktual: <strong class="text-brand-700">{{ $act->actual_duration_minutes }} mnt</strong></span>
                                        @endif
                                    </div>

                                    <div class="flex items-center gap-2">
                                        @if (!$activeLog && $act->activity_status !== 'COMPLETED')
                                            <form method="POST" action="{{ route('focus.start') }}">
                                                @csrf
                                                <input type="hidden" name="activity_id" value="{{ $act->activity_id }}">
                                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold">
                                                    ▶ Fokus
                                                </button>
                                            </form>
                                        @endif

                                        @if ($act->activity_status !== 'COMPLETED')
                                            <form method="POST" action="{{ route('activities.status', $act->activity_id) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="activity_status" value="COMPLETED">
                                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold">
                                                    ✓ Selesai
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-8 text-center rounded-2xl bg-slate-50 border border-dashed border-slate-200">
                        <p class="text-sm font-semibold text-slate-700">Belum ada aktivitas pada tanggal ini</p>
                        <p class="text-xs text-slate-500 mt-1">Gunakan formulir di samping untuk menjadwalkan aktivitas baru.</p>
                    </div>
                @endif
            </div>

            {{-- RIWAYAT FOCUS LOGS --}}
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
                <h3 class="text-base font-bold text-slate-900 mb-3">Riwayat Sesi Fokus Terbaru</h3>
                @if ($recentLogs->isNotEmpty())
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="border-b border-slate-100 text-[11px] font-bold uppercase text-slate-400">
                                    <th class="pb-2">Aktivitas</th>
                                    <th class="pb-2">Durasi</th>
                                    <th class="pb-2">Fokus</th>
                                    <th class="pb-2">Interupsi</th>
                                    <th class="pb-2">Catatan Singkat</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($recentLogs as $log)
                                    <tr>
                                        <td class="py-2.5 pr-3">
                                            <p class="font-bold text-slate-800">{{ $log->activity->activity_title ?? 'Sesi Fokus Mandiri' }}</p>
                                            <p class="text-[11px] text-slate-400">{{ $log->started_at->format('d M Y, H:i') }}</p>
                                        </td>
                                        <td class="py-2.5 pr-2 font-bold text-brand-700 whitespace-nowrap">{{ $log->duration_minutes }} mnt</td>
                                        <td class="py-2.5 pr-2 font-semibold text-amber-600 whitespace-nowrap">{{ $log->focus_rating ?? '-' }}/5</td>
                                        <td class="py-2.5 pr-2 text-slate-600 whitespace-nowrap">{{ $log->interruption_count }}x</td>
                                        <td class="py-2.5 text-slate-600 max-w-[200px]">
                                            @if ($log->notes)
                                                <span class="inline-block px-2 py-1 rounded-lg bg-slate-100 text-slate-700 text-[11px] leading-snug">{{ $log->notes }}</span>
                                            @else
                                                <span class="text-slate-400 italic">Tidak ada catatan</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-xs text-slate-500">Belum ada sesi fokus yang selesai dicatat.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Otomatis hitung Estimasi (Menit) dari jam Mulai & Selesai
    (function () {
        const startInput = document.getElementById('act-start-time');
        const endInput = document.getElementById('act-end-time');
        const estInput = document.getElementById('act-estimated-minutes');
        const badgeEl = document.getElementById('auto-est-badge');
        let userEditedEst = false;

        if (estInput) {
            estInput.addEventListener('input', () => {
                userEditedEst = estInput.value.trim() !== '';
                if (badgeEl) badgeEl.classList.add('hidden');
            });
        }

        function recalcEstimatedMinutes() {
            if (!startInput || !endInput || !estInput) return;
            if (!startInput.value || !endInput.value) return;

            const [sh, sm] = startInput.value.split(':').map(Number);
            const [eh, em] = endInput.value.split(':').map(Number);
            let diff = (eh * 60 + em) - (sh * 60 + sm);
            if (diff <= 0) {
                // Jika melewati tengah malam (mis. 23:00 - 01:00)
                diff += 24 * 60;
            }
            if (diff > 0 && (!userEditedEst || estInput.value === '')) {
                estInput.value = diff;
                if (badgeEl) badgeEl.classList.remove('hidden');
            }
        }

        if (startInput && endInput) {
            startInput.addEventListener('change', () => { userEditedEst = false; recalcEstimatedMinutes(); });
            endInput.addEventListener('change', () => { userEditedEst = false; recalcEstimatedMinutes(); });
            startInput.addEventListener('input', () => { userEditedEst = false; recalcEstimatedMinutes(); });
            endInput.addEventListener('input', () => { userEditedEst = false; recalcEstimatedMinutes(); });
        }
    })();
</script>
@if ($activeLog)
<script>
    const startedTimestamp = {{ $activeLog->started_at->timestamp }} * 1000;
    const timerEl = document.getElementById('live-timer');

    function updateFocusClock() {
        const diffSec = Math.max(0, Math.floor((Date.now() - startedTimestamp) / 1000));
        const mins = String(Math.floor(diffSec / 60)).padStart(2, '0');
        const secs = String(diffSec % 60).padStart(2, '0');
        if (timerEl) timerEl.textContent = `${mins}:${secs}`;
    }
    updateFocusClock();
    setInterval(updateFocusClock, 1000);
</script>
@endif
@endpush