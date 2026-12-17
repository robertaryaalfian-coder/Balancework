@extends('layouts.app')

@section('title', 'Tugas & Goals — BALANCEWORK')
@section('header', 'Manajemen Tugas & Goals')

@section('content')
<div class="space-y-8">
    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- BAGIAN 1: GOALS / TARGET JANGKA PANJANG --}}
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-lg font-bold text-slate-900">1. Target & Goals Aktif</h2>
                <p class="text-xs text-slate-500">Pantau pencapaian target kerja, akademik, maupun kesejahteraan.</p>
            </div>
        </div>

        {{-- Form Tambah Goal Ringkas --}}
        <form method="POST" action="{{ route('goals.store') }}" class="grid sm:grid-cols-2 lg:grid-cols-6 gap-3 p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
            @csrf
            <div class="lg:col-span-2">
                <input type="text" name="goal_title" required placeholder="Judul Goal baru..."
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs">
            </div>
            <div>
                <select name="goal_domain" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs">
                    <option value="WORK">WORK</option>
                    <option value="ACADEMIC">ACADEMIC</option>
                    <option value="PERSONAL">PERSONAL</option>
                    <option value="WELLBEING">WELLBEING</option>
                </select>
            </div>
            <div class="flex gap-2">
                <input type="number" step="0.1" name="target_value" placeholder="Target (100)"
                       class="w-1/2 px-2.5 py-2 rounded-xl border border-slate-300 bg-white text-xs">
                <input type="text" name="unit" placeholder="Unit (% / sesi)"
                       class="w-1/2 px-2.5 py-2 rounded-xl border border-slate-300 bg-white text-xs">
            </div>
            <div>
                <input type="date" name="start_date" value="{{ now()->toDateString() }}" required
                       class="w-full px-2.5 py-2 rounded-xl border border-slate-300 bg-white text-xs">
            </div>
            <div>
                <button type="submit" class="w-full py-2 px-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold transition">
                    + Tambah Goal
                </button>
            </div>
        </form>

        {{-- Grid Daftar Goals --}}
        @if ($goals->isNotEmpty())
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($goals as $goal)
                    <div class="p-4 rounded-2xl border border-slate-200 bg-white flex flex-col justify-between space-y-3">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 text-[10px] font-bold">
                                    {{ $goal->goal_domain }}
                                </span>
                                <form method="POST" action="{{ route('goals.destroy', $goal->goal_id) }}" onsubmit="return confirm('Hapus goal ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-slate-400 hover:text-rose-600">
                                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                    </button>
                                </form>
                            </div>
                            <h3 class="text-sm font-bold text-slate-900 mt-1.5">{{ $goal->goal_title }}</h3>
                            <p class="text-xs text-slate-500 mt-1">
                                Progres: <strong>{{ $goal->current_value }}</strong> / {{ $goal->target_value ?? '-' }} {{ $goal->unit }}
                                ({{ $goal->progress_percent }}%)
                            </p>
                            <div class="w-full bg-slate-100 h-2 rounded-full mt-2 overflow-hidden">
                                <div class="bg-brand-600 h-2 rounded-full" style="width: {{ $goal->progress_percent }}%"></div>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('goals.progress', $goal->goal_id) }}" class="flex items-center gap-2 pt-2 border-t border-slate-100">
                            @csrf
                            @method('PATCH')
                            <input type="number" step="0.1" min="0" name="current_value" value="{{ $goal->current_value }}"
                                   class="w-24 px-2.5 py-1 rounded-lg border border-slate-300 text-xs">
                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">
                                Update
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-xs text-slate-500">Belum ada goal tercatat. Tambahkan goal pertama Anda di atas.</p>
        @endif
    </div>

    {{-- BAGIAN 2: TASK & DEADLINE MANAGEMENT --}}
    <div class="grid lg:grid-cols-12 gap-6">
        {{-- Form Tambah Tugas --}}
        <div class="lg:col-span-4 bg-white p-6 rounded-3xl border border-slate-200 shadow-sm h-fit">
            <h2 class="text-base font-bold text-slate-900 mb-4">2. Tambah Tugas Baru</h2>
            <form method="POST" action="{{ route('tasks.store') }}" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Tugas</label>
                    <input type="text" name="task_title" required placeholder="Contoh: Finalisasi modul autentikasi"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Domain</label>
                        <select name="task_domain" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white">
                            <option value="WORK">WORK</option>
                            <option value="ACADEMIC">ACADEMIC</option>
                            <option value="PERSONAL">PERSONAL</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Prioritas</label>
                        <select name="priority" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white">
                            <option value="MEDIUM">MEDIUM</option>
                            <option value="HIGH">HIGH</option>
                            <option value="URGENT">URGENT</option>
                            <option value="LOW">LOW</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tenggat (Deadline)</label>
                        <input type="datetime-local" name="deadline"
                               class="w-full px-2.5 py-2 rounded-xl border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Estimasi (Menit)</label>
                        <input type="number" name="estimated_effort_minutes" min="5" placeholder="60"
                               class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                    </div>
                </div>

                @if ($goals->isNotEmpty())
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Terkait Goal (Opsional)</label>
                        <select name="goal_id" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white">
                            <option value="">-- Tanpa Goal --</option>
                            @foreach ($goals as $g)
                                <option value="{{ $g->goal_id }}">{{ $g->goal_title }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <button type="submit"
                        class="w-full py-2.5 px-4 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-bold shadow-sm transition">
                    Simpan Tugas
                </button>
            </form>
        </div>

        {{-- Daftar Tugas --}}
        <div class="lg:col-span-8 bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                <h2 class="text-base font-bold text-slate-900">Daftar Tugas ({{ $tasks->count() }})</h2>
                <div class="flex items-center gap-1.5 bg-slate-100 p-1 rounded-xl text-xs font-semibold">
                    @foreach (['OPEN' => 'Aktif', 'DONE' => 'Selesai', 'ALL' => 'Semua'] as $key => $label)
                        <a href="{{ route('tasks.index', ['filter' => $key]) }}"
                           class="px-3 py-1 rounded-lg transition {{ $filter === $key ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>

            @if ($tasks->isNotEmpty())
                <div class="space-y-3">
                    @foreach ($tasks as $task)
                        @php
                            $isOverdue = $task->deadline && $task->deadline->isPast() && $task->task_status !== 'DONE';
                            $prioColor = match ($task->priority) {
                                'URGENT', 'HIGH' => 'bg-rose-50 text-rose-700',
                                'LOW' => 'bg-slate-100 text-slate-600',
                                default => 'bg-amber-50 text-amber-700',
                            };
                        @endphp
                        <div class="p-4 rounded-2xl border border-slate-200/80 bg-slate-50/50 space-y-3">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold {{ $prioColor }}">{{ $task->priority }}</span>
                                        <span class="px-2 py-0.5 rounded-md bg-slate-200/70 text-slate-700 text-[10px] font-bold">{{ $task->task_domain }}</span>
                                        @if ($task->goal)
                                            <span class="text-[11px] text-brand-700 font-semibold">• {{ $task->goal->goal_title }}</span>
                                        @endif
                                    </div>
                                    <h3 class="text-sm font-bold text-slate-900 mt-1 {{ $task->task_status === 'DONE' ? 'line-through text-slate-400' : '' }}">
                                        {{ $task->task_title }}
                                    </h3>
                                    @if ($task->deadline)
                                        <p class="text-xs mt-0.5 {{ $isOverdue ? 'text-rose-600 font-bold' : 'text-slate-500' }}">
                                            Tenggat: {{ $task->deadline->format('d M Y, H:i') }} {{ $isOverdue ? '(Terlambat)' : '' }}
                                        </p>
                                    @endif
                                </div>

                                <form method="POST" action="{{ route('tasks.destroy', $task->task_id) }}" onsubmit="return confirm('Hapus tugas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-slate-400 hover:text-rose-600 p-1">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>

                            {{-- Form Update Persentase Progres (0-100%) --}}
                            <form method="POST" action="{{ route('tasks.progress', $task->task_id) }}"
                                  class="flex flex-wrap items-center gap-3 pt-2 border-t border-slate-200/70">
                                @csrf
                                @method('PATCH')
                                <div class="flex-1 min-w-[140px] flex items-center gap-2">
                                    <input type="range" name="completion_percentage" min="0" max="100" step="5"
                                           value="{{ $task->completion_percentage }}"
                                           oninput="this.nextElementSibling.textContent = this.value + '%'"
                                           class="w-full accent-brand-600 cursor-pointer">
                                    <span class="text-xs font-bold text-slate-700 w-10 text-right">{{ $task->completion_percentage }}%</span>
                                </div>
                                <select name="task_status" class="px-2.5 py-1 rounded-lg border border-slate-300 bg-white text-xs">
                                    @foreach (['TODO', 'DOING', 'DONE', 'CANCELLED'] as $st)
                                        <option value="{{ $st }}" {{ $task->task_status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="px-3 py-1 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-semibold">
                                    Simpan
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-8 text-center rounded-2xl bg-slate-50 border border-dashed border-slate-200">
                    <p class="text-sm font-semibold text-slate-700">Tidak ada tugas pada filter ini</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection