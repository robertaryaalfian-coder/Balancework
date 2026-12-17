@extends('layouts.guest')

@section('title', 'Daftar — BALANCEWORK')

@section('content')
<div class="min-h-screen flex flex-col justify-center py-12 px-4 sm:px-6 lg:px-8 bg-slate-50 dark:bg-slate-950 relative">
    <div class="absolute top-5 right-5">@include('partials.ui-switcher-controls')</div>
    <div class="sm:mx-auto sm:w-full sm:max-w-lg text-center">
        <a href="{{ route('landing') }}" class="inline-flex items-center gap-2.5">
            <div class="w-10 h-10 rounded-xl bg-brand-600 text-white flex items-center justify-center shadow-sm">
                <i data-lucide="scale" class="w-5 h-5"></i>
            </div>
            <span class="text-xl font-extrabold tracking-tight text-slate-900">
                BALANCE<span class="text-brand-600">WORK</span>
            </span>
        </a>
        <h2 class="mt-6 text-2xl font-extrabold text-slate-900">Buat Akun BALANCEWORK</h2>
        <p class="mt-1.5 text-sm text-slate-600">Pilih peran utama Anda agar sistem menyesuaikan kategori dan target.</p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-lg">
        <div class="bg-white py-8 px-6 sm:px-8 rounded-3xl border border-slate-200 shadow-lg shadow-slate-200/50">
            @if ($errors->any())
                <div class="mb-5 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.submit') }}" method="POST" class="space-y-5">
                @csrf

                {{-- Pilihan Tipe Pengguna: PROFESSIONAL / STUDENT --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Saya menggunakan BALANCEWORK sebagai:</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="relative cursor-pointer">
                            <input type="radio" name="user_type" value="PROFESSIONAL" class="peer sr-only"
                                   {{ old('user_type', 'PROFESSIONAL') === 'PROFESSIONAL' ? 'checked' : '' }}>
                            <div class="p-4 rounded-2xl border-2 border-slate-200 peer-checked:border-brand-600 peer-checked:bg-brand-50/50 transition text-center">
                                <i data-lucide="briefcase" class="w-6 h-6 mx-auto text-indigo-600 mb-1.5"></i>
                                <p class="text-sm font-bold text-slate-900">Profesional</p>
                                <p class="text-xs text-slate-500 mt-0.5">Karyawan / Freelancer</p>
                            </div>
                        </label>

                        <label class="relative cursor-pointer">
                            <input type="radio" name="user_type" value="STUDENT" class="peer sr-only"
                                   {{ old('user_type') === 'STUDENT' ? 'checked' : '' }}>
                            <div class="p-4 rounded-2xl border-2 border-slate-200 peer-checked:border-brand-600 peer-checked:bg-brand-50/50 transition text-center">
                                <i data-lucide="graduation-cap" class="w-6 h-6 mx-auto text-brand-600 mb-1.5"></i>
                                <p class="text-sm font-bold text-slate-900">Pelajar / Mahasiswa</p>
                                <p class="text-xs text-slate-500 mt-0.5">SMA/SMK, D3, S1–S3</p>
                            </div>
                        </label>
                    </div>
                </div>

                <div>
                    <label for="full_name" class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                    <input type="text" name="full_name" id="full_name" value="{{ old('full_name') }}" required
                           placeholder="Contoh: Andi Pratama"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none text-sm">
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Alamat Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                           placeholder="nama@email.com"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none text-sm">
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                        <div class="relative">
                            <input type="password" name="password" id="password" required placeholder="Min. 8 karakter"
                                   class="w-full pl-4 pr-11 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none text-sm">
                            <button type="button"
                                    onclick="togglePasswordVisibility('password', this)"
                                    aria-label="Tampilkan atau sembunyikan kata sandi"
                                    title="Tampilkan / Sembunyikan Kata Sandi"
                                    class="password-toggle-btn absolute inset-y-0 right-0 z-10 px-3 flex items-center justify-center text-slate-500 hover:text-brand-600 focus:outline-none">
                                <svg data-eye-open xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                <svg data-eye-closed xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 pointer-events-none hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>
                                    <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
                                    <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
                                    <line x1="2" x2="22" y1="2" y2="22"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1.5">Konfirmasi Sandi</label>
                        <div class="relative">
                            <input type="password" name="password_confirmation" id="password_confirmation" required placeholder="Ulangi kata sandi"
                                   class="w-full pl-4 pr-11 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none text-sm">
                            <button type="button"
                                    onclick="togglePasswordVisibility('password_confirmation', this)"
                                    aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi"
                                    title="Tampilkan / Sembunyikan Konfirmasi Kata Sandi"
                                    class="password-toggle-btn absolute inset-y-0 right-0 z-10 px-3 flex items-center justify-center text-slate-500 hover:text-brand-600 focus:outline-none">
                                <svg data-eye-open xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                <svg data-eye-closed xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 pointer-events-none hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>
                                    <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
                                    <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
                                    <line x1="2" x2="22" y1="2" y2="22"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit"
                        class="w-full py-3 px-4 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm shadow-sm transition">
                    Daftar & Lanjut ke Setup Profil
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">
                Sudah memiliki akun?
                <a href="{{ route('login') }}" class="font-semibold text-brand-600 hover:text-brand-700">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function togglePasswordVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input || !btn) return;
        const isPassword = input.getAttribute('type') === 'password';
        input.setAttribute('type', isPassword ? 'text' : 'password');

        const eyeOpen = btn.querySelector('[data-eye-open]');
        const eyeClosed = btn.querySelector('[data-eye-closed]');
        if (eyeOpen) eyeOpen.classList.toggle('hidden', isPassword);
        if (eyeClosed) eyeClosed.classList.toggle('hidden', !isPassword);
        btn.style.display = 'flex';
        btn.style.visibility = 'visible';
        btn.style.opacity = '1';
    }
</script>
@endpush
@endsection