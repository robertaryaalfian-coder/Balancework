@extends('layouts.app')

@section('title', 'AI Balance Advisor — BALANCEWORK')
@section('header', 'AI Balance Advisor')

@section('content')
@php
    $user = $context['user'];
    $snapshot = $context['snapshot'];
    $wellbeing = $context['wellbeing'];
    $openTasks = $context['openTasks'];

    $quickPrompts = $user->isStudent()
        ? [
            'Tugas kuliah dan proyek saya menumpuk minggu ini, bagaimana membagi prioritasnya?',
            'Saya merasa lelah setelah membaca dan mengerjakan tugas cukup lama. Apa saran pemulihannya?',
            'Bagaimana menjaga ritme belajar agar tetap konsisten tanpa mengorbankan waktu tidur?',
        ]
        : [
            'Bagaimana memprioritaskan pekerjaan ketika beberapa tenggat proyek berdekatan?',
            'Saya sering kelelahan setelah rapat dan pekerjaan intensif. Bagaimana mengatur jeda efektif?',
            'Evaluasi keseimbangan waktu kerja dan waktu pribadi saya berdasarkan data hari ini.',
        ];
@endphp

<div class="grid lg:grid-cols-12 gap-6">
    {{-- PANEL KIRI: SESI BARU & RIWAYAT PERCAKAPAN --}}
    <div class="lg:col-span-4 space-y-5">
        {{-- Buat Sesi Baru --}}
        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm space-y-3.5">
            <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                <i data-lucide="plus-circle" class="w-4 h-4 text-brand-600"></i>
                Mulai Sesi Diskusi Baru
            </h2>

            <form method="POST" action="{{ route('advisor.sessions.store') }}" class="space-y-3">
                @csrf
                <div>
                    <input type="text" name="session_title" required
                           placeholder="Topik: Mengatur prioritas minggu ini..."
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div>
                    <select name="context_type" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white">
                        <option value="{{ $user->isStudent() ? 'ACADEMIC' : 'WORK' }}">
                            Konteks: {{ $user->isStudent() ? 'ACADEMIC (Kuliah / Riset)' : 'WORK (Pekerjaan / Proyek)' }}
                        </option>
                        <option value="PERSONAL">Konteks: PERSONAL (Keseimbangan Hidup)</option>
                        <option value="GENERAL">Konteks: GENERAL (Umum)</option>
                    </select>
                </div>
                <button type="submit"
                        class="w-full py-2.5 px-4 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold shadow-sm transition">
                    Buat Sesi Percakapan
                </button>
            </form>
        </div>

        {{-- Daftar Riwayat Sesi --}}
        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm space-y-3">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Riwayat Sesi Anda ({{ $sessions->count() }})</h3>

            @if ($sessions->isNotEmpty())
                <div class="space-y-2 max-h-80 overflow-y-auto pr-1">
                    @foreach ($sessions as $sess)
                        @php
                            $isSelected = $activeSession && $activeSession->ai_session_id === $sess->ai_session_id;
                        @endphp
                        <div class="p-3 rounded-2xl border transition {{ $isSelected ? 'bg-brand-50/70 border-brand-300' : 'bg-slate-50 border-slate-100 hover:border-slate-200' }}">
                            <div class="flex items-start justify-between gap-2">
                                <a href="{{ route('advisor.index', ['session' => $sess->ai_session_id]) }}" class="min-w-0 flex-1">
                                    <div class="flex items-center gap-1.5 mb-1">
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-white border border-slate-200 text-slate-600">
                                            {{ $sess->context_type }}
                                        </span>
                                        <span class="text-[10px] font-bold {{ $sess->session_status === 'OPEN' ? 'text-emerald-600' : 'text-slate-400' }}">
                                            {{ $sess->session_status }}
                                        </span>
                                    </div>
                                    <p class="text-xs font-bold text-slate-900 truncate">{{ $sess->session_title }}</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">{{ $sess->started_at->format('d M Y, H:i') }}</p>
                                </a>

                                <form method="POST" action="{{ route('advisor.sessions.destroy', $sess->ai_session_id) }}"
                                      onsubmit="return confirm('Hapus sesi percakapan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-slate-400 hover:text-rose-600 p-1">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-slate-500">Belum ada sesi diskusi. Buat sesi baru di atas.</p>
            @endif
        </div>

        {{-- Ringkasan Konteks Data yang Dibaca AI --}}
        <div class="bg-slate-900 text-white p-5 rounded-3xl space-y-3">
            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-400">Konteks Data Aktif Anda</p>
            <div class="grid grid-cols-2 gap-2 text-xs">
                <div class="p-2.5 rounded-xl bg-slate-800">
                    <p class="text-slate-400 text-[11px]">Life Balance</p>
                    <p class="font-extrabold text-brand-400 text-base">{{ $snapshot->life_balance_score ?? '-' }}/100</p>
                </div>
                <div class="p-2.5 rounded-xl bg-slate-800">
                    <p class="text-slate-400 text-[11px]">Tugas Terbuka</p>
                    <p class="font-extrabold text-white text-base">{{ $openTasks->count() }} tugas</p>
                </div>
            </div>
            @if ($wellbeing)
                <p class="text-[11px] text-slate-400">
                    Wellbeing terakhir: Stres {{ $wellbeing->stress_level }}/5 • Kelelahan {{ $wellbeing->fatigue_level }}/5 • Energi {{ $wellbeing->energy_level }}/5
                </p>
            @endif
        </div>
    </div>

    {{-- PANEL KANAN: RUANG CHAT INTERAKTIF --}}
    <div class="lg:col-span-8 bg-white rounded-3xl border border-slate-200 shadow-sm flex flex-col min-h-[600px]">
        @if ($activeSession)
            {{-- Header Sesi --}}
            <div class="p-5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded-md bg-brand-100 text-brand-800 text-[11px] font-bold">
                            {{ $activeSession->context_type }}
                        </span>
                        <h2 class="text-base font-bold text-slate-900">{{ $activeSession->session_title }}</h2>
                    </div>
                    <p class="text-xs text-slate-400 mt-0.5">Dimulai {{ $activeSession->started_at->format('d M Y, H:i') }}</p>
                </div>

                @if ($activeSession->session_status === 'OPEN')
                    <form method="POST" action="{{ route('advisor.sessions.close', $activeSession->ai_session_id) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                            Tutup Sesi
                        </button>
                    </form>
                @else
                    <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-500 text-xs font-bold">Sesi Ditutup</span>
                @endif
            </div>

            {{-- Daftar Pesan --}}
            <div id="chat-messages" class="p-5 space-y-4 flex-1 overflow-y-auto max-h-[430px] bg-slate-50/50">
                @foreach ($activeSession->messages as $msg)
                    @php
                        $isUser = $msg->sender_role === 'USER';
                    @endphp
                    <div class="flex {{ $isUser ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-[85%] rounded-2xl p-4 text-xs sm:text-sm leading-relaxed {{ $isUser ? 'bg-brand-600 text-white rounded-br-sm' : 'bg-white border border-slate-200 text-slate-800 rounded-bl-sm shadow-sm' }}">
                            <div class="whitespace-pre-line">{!! nl2br(e($msg->message_content)) !!}</div>

                            <div class="mt-2 pt-2 border-t {{ $isUser ? 'border-brand-500/50 text-brand-100' : 'border-slate-100 text-slate-400' }} flex items-center justify-between gap-4 text-[11px]">
                                <span>{{ $isUser ? 'Anda' : 'AI Balance Advisor' }} • {{ $msg->created_at?->format('H:i') }}</span>

                                @if (!$isUser)
                                    <form method="POST" action="{{ route('advisor.messages.recommend', $msg->message_id) }}">
                                        @csrf
                                        <button type="submit" class="font-semibold text-brand-600 hover:text-brand-700">
                                            + Simpan ke Rekomendasi
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Quick Prompts & Input Form --}}
            @if ($activeSession->session_status === 'OPEN')
                <div class="p-4 border-t border-slate-100 space-y-3 bg-white rounded-b-3xl">
                    <div class="flex flex-wrap gap-1.5">
                        @foreach ($quickPrompts as $qp)
                            <button type="button"
                                    onclick="document.getElementById('advisor-input').value = this.dataset.prompt"
                                    data-prompt="{{ $qp }}"
                                    class="text-left text-[11px] px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-brand-50 hover:text-brand-700 text-slate-600 transition">
                                {{ Str::limit($qp, 58) }}
                            </button>
                        @endforeach
                    </div>

                    <form method="POST" action="{{ route('advisor.messages.store', $activeSession->ai_session_id) }}" class="flex gap-2.5">
                        @csrf
                        <input type="text" id="advisor-input" name="message_content" required
                               placeholder="Tulis pertanyaan seputar prioritas, jadwal, atau pemulihan energi..."
                               class="flex-1 px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                        <button type="submit"
                                class="px-5 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-bold shadow-sm transition inline-flex items-center gap-1.5">
                            <span>Kirim</span>
                            <i data-lucide="send" class="w-4 h-4"></i>
                        </button>
                    </form>
                </div>
            @endif
        @else
            <div class="flex-1 flex flex-col items-center justify-center text-center p-8">
                <div class="w-14 h-14 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center mb-4">
                    <i data-lucide="bot" class="w-7 h-7"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Selamat Datang di AI Balance Advisor</h3>
                <p class="text-sm text-slate-500 max-w-md mt-1.5">
                    Buat sesi percakapan baru di panel sebelah kiri untuk mendiskusikan prioritas kerja, jadwal studi, atau strategi pemulihan berdasarkan data BALANCEWORK Anda.
                </p>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    const chatBox = document.getElementById('chat-messages');
    if (chatBox) {
        chatBox.scrollTop = chatBox.scrollHeight;
    }
</script>
@endpush