{{-- BALANCEWORK Dual-UI (Classic v1 & Healthcare+Office Modern v2) + Dual-Theme (Light & Night Mode) + Bilingual (ID <-> EN) Engine --}}
<script>
    (function() {
        const savedTheme = localStorage.getItem('bw_theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
        const savedUi = localStorage.getItem('bw_ui_version') || 'v2';
        const savedLang = localStorage.getItem('bw_lang') || 'id';
        document.documentElement.classList.toggle('dark', savedTheme === 'dark');
        document.documentElement.setAttribute('data-theme', savedTheme);
        document.documentElement.setAttribute('data-ui', savedUi);
        document.documentElement.setAttribute('lang', savedLang);
    })();
</script>

<style>
    /* =========================================================================
       BALANCEWORK DESIGN SYSTEM: CLASSIC (v1) & HEALTHCARE + OFFICE MODERN (v2)
       ========================================================================= */
    body, aside, header, main, section, footer, .bw-card, input, select, textarea, button, a {
        transition: background-color 0.25s ease, border-color 0.25s ease, color 0.2s ease, box-shadow 0.25s ease, transform 0.2s ease;
    }

    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.42); border-radius: 999px; }
    html.dark ::-webkit-scrollbar-thumb { background: rgba(71, 85, 105, 0.65); }

    /* =========================================================================
       MODERN UI (v2): HEALTHCARE + DAILY OFFICE WORKPLACE THEME
       ========================================================================= */
    html[data-ui="v2"] body {
        background-color: #f3f8fc;
        background-image:
            radial-gradient(at 0% 0%, rgba(14, 165, 233, 0.11) 0px, transparent 52%),
            radial-gradient(at 100% 0%, rgba(13, 148, 136, 0.11) 0px, transparent 52%),
            radial-gradient(at 100% 100%, rgba(37, 99, 235, 0.06) 0px, transparent 55%);
        background-attachment: fixed;
    }

    html[data-ui="v2"].dark body {
        background-color: #060d1b;
        background-image:
            radial-gradient(at 0% 0%, rgba(14, 165, 233, 0.16) 0px, transparent 50%),
            radial-gradient(at 100% 0%, rgba(16, 185, 129, 0.14) 0px, transparent 50%),
            radial-gradient(at 50% 100%, rgba(15, 23, 42, 0.92) 0px, transparent 60%);
        background-attachment: fixed;
    }

    html[data-ui="v2"] main .bg-white,
    html[data-ui="v2"] section .bg-white,
    html[data-ui="v2"] .bw-v2-card {
        background: rgba(255, 255, 255, 0.90) !important;
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        border-color: rgba(203, 213, 225, 0.85) !important;
        box-shadow: 0 12px 28px -12px rgba(2, 132, 199, 0.09), 0 2px 6px rgba(15, 23, 42, 0.03) !important;
    }

    html[data-ui="v2"] main .bg-white:hover {
        box-shadow: 0 18px 36px -14px rgba(13, 148, 136, 0.14), 0 4px 12px rgba(15, 23, 42, 0.05) !important;
    }

    html[data-ui="v2"] #app-sidebar {
        background: rgba(255, 255, 255, 0.92) !important;
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border-right-color: rgba(203, 213, 225, 0.85) !important;
        box-shadow: 4px 0 24px -12px rgba(2, 132, 199, 0.08);
    }

    html[data-ui="v2"] header {
        background: rgba(255, 255, 255, 0.84) !important;
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
    }

    html[data-ui="v2"] .bg-brand-600 {
        background-image: linear-gradient(135deg, #0284c7 0%, #0d9488 100%) !important;
        box-shadow: 0 6px 18px -4px rgba(2, 132, 199, 0.36);
    }
    html[data-ui="v2"] .bg-brand-600:hover {
        filter: brightness(1.05);
        transform: translateY(-1px);
    }

    /* =========================================================================
       NIGHT MODE (DARK) OVERRIDES FOR BOTH CLASSIC (v1) & MODERN (v2)
       ========================================================================= */
    html[data-ui="v1"].dark body {
        background-color: #0f172a !important;
        color: #e2e8f0 !important;
    }

    html.dark body {
        color: #e2e8f0 !important;
    }

    html[data-ui="v1"].dark .bg-white {
        background-color: #1e293b !important;
    }
    html[data-ui="v2"].dark main .bg-white,
    html[data-ui="v2"].dark section .bg-white,
    html[data-ui="v2"].dark .bw-v2-card {
        background: rgba(15, 23, 42, 0.80) !important;
        border-color: rgba(51, 65, 85, 0.7) !important;
        box-shadow: 0 14px 34px -12px rgba(0, 0, 0, 0.58) !important;
    }
    html[data-ui="v2"].dark #app-sidebar {
        background: rgba(10, 18, 34, 0.90) !important;
        border-right-color: rgba(51, 65, 85, 0.65) !important;
    }
    html[data-ui="v2"].dark header {
        background: rgba(10, 18, 34, 0.82) !important;
        border-bottom-color: rgba(51, 65, 85, 0.65) !important;
    }
    html[data-ui="v1"].dark #app-sidebar,
    html[data-ui="v1"].dark header {
        background-color: #1e293b !important;
        border-color: #334155 !important;
    }

    html.dark .bg-slate-50,
    html.dark .bg-slate-50\/70,
    html.dark .bg-slate-50\/60,
    html.dark .bg-slate-50\/50 {
        background-color: rgba(30, 41, 59, 0.68) !important;
    }
    html.dark .bg-slate-100 {
        background-color: #1e293b !important;
    }
    html.dark .hover\:bg-slate-100:hover,
    html.dark .hover\:bg-slate-200:hover,
    html.dark .hover\:bg-slate-50\/70:hover {
        background-color: #334155 !important;
    }

    html.dark .border-slate-100,
    html.dark .border-slate-200,
    html.dark .border-slate-200\/80,
    html.dark .border-slate-200\/70,
    html.dark .border-slate-300 {
        border-color: #334155 !important;
    }
    html.dark .divide-slate-100 > :not([hidden]) ~ :not([hidden]) {
        border-color: #334155 !important;
    }

    html.dark .text-slate-900 { color: #f8fafc !important; }
    html.dark .text-slate-800 { color: #f1f5f9 !important; }
    html.dark .text-slate-700 { color: #cbd5e1 !important; }
    html.dark .text-slate-600 { color: #94a3b8 !important; }
    html.dark .text-slate-500 { color: #94a3b8 !important; }
    html.dark .text-slate-400 { color: #64748b !important; }

    html.dark .bg-brand-50,
    html.dark .bg-brand-50\/70,
    html.dark .bg-brand-50\/50,
    html.dark .bg-brand-50\/40,
    html.dark .bg-sky-50,
    html.dark .bg-sky-50\/70 {
        background-color: rgba(14, 165, 233, 0.14) !important;
    }
    html.dark .bg-brand-100 {
        background-color: rgba(20, 184, 166, 0.22) !important;
    }
    html.dark .border-brand-100,
    html.dark .border-brand-200,
    html.dark .border-brand-300,
    html.dark .border-sky-100,
    html.dark .border-sky-200 {
        border-color: rgba(56, 189, 248, 0.35) !important;
    }
    html.dark .text-brand-700,
    html.dark .text-brand-800,
    html.dark .text-sky-700 {
        color: #7dd3fc !important;
    }
    html.dark .text-brand-600 {
        color: #2dd4bf !important;
    }

    html.dark .bg-indigo-50 { background-color: rgba(99, 102, 241, 0.16) !important; }
    html.dark .text-indigo-700, html.dark .text-indigo-600 { color: #a5b4fc !important; }
    html.dark .bg-emerald-50 { background-color: rgba(16, 185, 129, 0.16) !important; }
    html.dark .text-emerald-700, html.dark .text-emerald-800, html.dark .text-emerald-600 { color: #6ee7b7 !important; }
    html.dark .border-emerald-200 { border-color: rgba(16, 185, 129, 0.35) !important; }
    html.dark .bg-amber-50, html.dark .bg-amber-50\/40 { background-color: rgba(245, 158, 11, 0.16) !important; }
    html.dark .text-amber-700 { color: #fcd34d !important; }
    html.dark .border-amber-200\/70 { border-color: rgba(245, 158, 11, 0.35) !important; }
    html.dark .bg-rose-50 { background-color: rgba(244, 63, 94, 0.16) !important; }
    html.dark .text-rose-700, html.dark .text-rose-600 { color: #fda4af !important; }
    html.dark .border-rose-200 { border-color: rgba(244, 63, 94, 0.35) !important; }
    html.dark .bg-teal-50 { background-color: rgba(20, 184, 166, 0.16) !important; }
    html.dark .text-teal-700 { color: #5eead4 !important; }

    html.dark input:not([type="checkbox"]):not([type="radio"]):not([type="range"]),
    html.dark select,
    html.dark textarea {
        background-color: #0f172a !important;
        border-color: #334155 !important;
        color: #f1f5f9 !important;
    }
    html.dark input::placeholder,
    html.dark textarea::placeholder {
        color: #64748b !important;
    }
    html.dark code {
        background-color: #0f172a !important;
        color: #7dd3fc !important;
    }
</style>

<script>
    /* =========================================================================
       COMPLETE INDONESIAN -> ENGLISH DICTIONARY (ALL PAGES & DYNAMIC MESSAGES)
       ========================================================================= */
    const BW_EXACT_ID_TO_EN = {
        // Global Navbar & Landing Page
        "Beranda": "Home",
        "Layanan": "Services",
        "Modul": "Modules",
        "Aktivitas": "Activities",
        "Kontak & Info": "Contact & Info",
        "Masuk": "Sign In",
        "Mulai Gratis": "Start Free",
        "Kesehatan Kerja & Produktivitas Kantor": "Workplace Health & Office Productivity",
        "Keseimbangan": "Balance of",
        "Kesehatan & Kantor": "Health & Office",
        "Kelola ritme aktivitas kerja kantor, jadwal tugas dan proyek, serta pantau kondisi kesehatan fisik dan mental harian Anda dalam satu sistem cerdas berbasis": "Manage your office work rhythm, task and project schedules, and monitor your daily physical and mental health in one smart system powered by",
        "Mulai Sekarang": "Get Started",
        "Jelajahi Modul": "Explore Modules",
        "Kategori Aktivitas": "Activity Categories",
        "Kantor, Riset & Studi": "Office, Research & Study",
        "Indikator Keseimbangan Harian": "Daily Balance Indicators",
        "Ritme Jam Kerja & Jeda": "Work & Break Rhythm Hours",
        "Senin – Kamis (Kantor)": "Monday – Thursday (Office)",
        "Jeda Peregangan & Mata": "Eye & Stretch Breaks",
        "Tiap 60–90 Menit": "Every 60–90 Minutes",
        "Jumat (Evaluasi Mingguan)": "Friday (Weekly Review)",
        "Pemulihan & Waktu Pribadi": "Recovery & Personal Time",
        "Pemulihan & Wellness": "Recovery & Wellness",
        "Cek Kondisi Harian": "Daily Condition Check",
        "Pantau tingkat stres, kelelahan kerja, dan kualitas tidur secara berkala agar performa tetap terjaga tanpa memicu kelelahan berlebih.": "Monitor stress levels, work fatigue, and sleep quality regularly to sustain performance without triggering burnout.",
        "Mulai Sesi Keseimbangan": "Start Balance Session",
        "Aktivitas Kantor": "Office Activities",
        "Kesehatan & Istirahat": "Health & Rest",
        "Kuliah & Riset": "Study & Research",
        "Profesional": "Professional",
        "Mahasiswa": "Student",
        "Buat Rencana Keseimbangan": "Create Balance Plan",
        "Adaptif untuk Aktivitas Kantor & Akademik": "Adaptive for Office & Academic Activities",
        "Menyesuaikan target produktivitas, jeda pemulihan, dan rekomendasi berdasarkan profil Anda.": "Adapts productivity targets, recovery breaks, and recommendations based on your profile.",
        "Pekerja Kantor & Profesional": "Office Workers & Professionals",
        "Atur jadwal kerja kantor, rapat, dan tenggat proyek sambil menjaga kesehatan postur, hidrasi, dan waktu istirahat harian.": "Organize office schedules, meetings, and project deadlines while maintaining posture health, hydration, and daily rest.",
        "Log pekerjaan kantor, rapat, dan fokus mendalam": "Log office work, meetings, and deep focus",
        "Pemantauan kelelahan kerja & jam pemulihan": "Work fatigue & recovery hour monitoring",
        "Pelajar & Mahasiswa": "Students & Scholars",
        "Kelola perkuliahan, tugas akhir, dan jadwal riset tanpa mengorbankan kualitas tidur dan kesehatan mental.": "Manage classes, thesis work, and research schedules without sacrificing sleep quality and mental wellbeing.",
        "Pelacakan tugas kuliah, deadline, dan progres target": "Coursework, deadline, and goal progress tracking",
        "Evaluasi stres & ritme belajar harian": "Daily stress & study rhythm evaluation",
        "6 Modul Terintegrasi BALANCEWORK": "6 Integrated BALANCEWORK Modules",
        "Seluruh modul saling terhubung untuk menilai keseimbangan kerja, kesehatan, dan pemulihan Anda.": "All modules connect seamlessly to evaluate your work, health, and recovery balance.",
        "Catat aktivitas kantor atau studi, durasi aktual, rating fokus, dan interupsi harian.": "Log office or study activities, actual duration, focus rating, and daily interruptions.",
        "Kelola prioritas tugas, tenggat waktu, dan progres pencapaian target jangka panjang.": "Manage task priorities, deadlines, and long-term goal progress.",
        "Evaluasi harian skala 1–5 untuk stres, kelelahan, mood, energi, tidur, dan beban kerja.": "Daily 1–5 scale evaluation for stress, fatigue, mood, energy, sleep, and workload.",
        "Catat jeda istirahat, makan, olahraga, relaksasi, dan tidur lengkap dengan kualitasnya.": "Log rest breaks, meals, exercise, relaxation, and sleep complete with quality ratings.",
        "Hitung skor Produktivitas, Wellbeing, dan Life Balance beserta tingkat risikonya.": "Calculate Productivity, Wellbeing, and Life Balance scores along with risk levels.",
        "AI Balance Advisor & Notifikasi": "AI Balance Advisor & Notifications",
        "Diskusikan pembagian prioritas kerja dan pemulihan secara interaktif bersama AI.": "Discuss work priority allocation and recovery interactively with AI.",
        "Domain Aktivitas Terdaftar": "Registered Activity Domains",
        "Pusat Bantuan & Informasi": "Help & Information Center",
        "Kontak & Informasi BALANCEWORK": "BALANCEWORK Contact & Information",
        "Hubungi tim dukungan kami untuk pertanyaan seputar akun, integrasi aktivitas kantor & akademik, atau panduan penggunaan platform.": "Contact our support team for questions about accounts, office & academic activity integration, or platform guides.",
        "Masuk ke Akun": "Sign In to Account",
        "Email Dukungan": "Support Email",
        "Layanan bantuan teknis dan pertanyaan pengguna.": "Technical support and user inquiries.",
        "Telepon & WhatsApp": "Phone & WhatsApp",
        "Konsultasi operasional Senin – Jumat, 08.00 – 17.00 WIB.": "Operational consultation Monday – Friday, 08:00 – 17:00 WIB.",
        "Alamat Kantor": "Office Address",
        "Menara Kesehatan & Inovasi Lt. 8, Jl. Jend. Sudirman Kav. 45, Jakarta Selatan.": "Health & Innovation Tower 8th Floor, Jl. Jend. Sudirman Kav. 45, South Jakarta.",
        "Informasi Sistem": "System Information",
        "Platform pemantauan keseimbangan kerja, studi, istirahat, dan AI Balance Advisor v3.0.": "Work, study, rest, and AI Balance Advisor v3.0 balance monitoring platform.",
        "Gratis untuk Profesional & Mahasiswa": "Free for Professionals & Students",
        "Catatan Non-Klinis:": "Non-Clinical Disclaimer:",
        "Seluruh indikator kesejahteraan, evaluasi harian, dan rekomendasi AI pada BALANCEWORK berfungsi untuk membantu pengelolaan aktivitas kerja dan pemulihan pribadi, bukan sebagai diagnosis medis profesional.": "All wellbeing indicators, daily evaluations, and AI recommendations on BALANCEWORK serve to support personal work and recovery management, not as professional medical diagnosis.",

        // Auth (Login & Register)
        "Buat Akun BALANCEWORK": "Create BALANCEWORK Account",
        "Pilih peran utama Anda agar sistem menyesuaikan kategori dan target.": "Select your primary role so the system tailors categories and targets.",
        "Saya menggunakan BALANCEWORK sebagai:": "I use BALANCEWORK as a:",
        "Karyawan / Freelancer": "Employee / Freelancer",
        "Pelajar / Mahasiswa": "Student",
        "Nama Lengkap": "Full Name",
        "Alamat Email": "Email Address",
        "Kata Sandi": "Password",
        "Konfirmasi Sandi": "Confirm Password",
        "Daftar & Lanjut ke Setup Profil": "Register & Continue to Profile Setup",
        "Sudah memiliki akun?": "Already have an account?",
        "Masuk di sini": "Sign in here",
        "Masuk ke Akun Anda": "Sign In to Your Account",
        "Pantau produktivitas dan keseimbangan harian Anda.": "Track your daily productivity and balance.",
        "Masuk ke Dashboard": "Sign In to Dashboard",
        "Belum punya akun?": "Don't have an account yet?",
        "Daftar sekarang": "Register now",

        // Sidebar & Header Navigation
        "Modul Inti": "Core Modules",
        "Aktivitas & Log": "Activities & Logs",
        "Tugas & Goals": "Tasks & Goals",
        "Daftar Tugas & Goals": "Tasks & Goals List",
        "Wellbeing & Istirahat": "Wellbeing & Rest",
        "Check-in & Pemulihan": "Check-in & Recovery",
        "Konsultasi AI": "AI Consultation",
        "Akun": "Account",
        "Profil & Kategori": "Profile & Categories",
        "Keluar": "Log Out",

        // Dashboard Page
        "7 Snapshot Terakhir": "Last 7 Snapshots",
        "14 Snapshot Terakhir": "Last 14 Snapshots",
        "30 Snapshot Terakhir": "Last 30 Snapshots",
        "90 Snapshot Terakhir": "Last 90 Snapshots",
        "Kesehatan & Aktivitas Kantor": "Health & Office Activities",
        "Ritme Kerja Kantor Sehat & Terukur": "Healthy & Measurable Office Work Rhythm",
        "Hitung Skor Hari Ini": "Calculate Today's Score",
        "Ergonomi & Jeda Pemulihan": "Ergonomics & Recovery Breaks",
        "Jeda Aktif di Sela Blok Kerja": "Active Breaks Between Work Blocks",
        "Catat Aktivitas & Fokus": "Log Activity & Focus",
        "Evaluasi Energi, Tidur & Beban Kerja": "Evaluate Energy, Sleep & Workload",
        "Tanya AI Advisor": "Ask AI Advisor",
        "Cek Wellbeing": "Check Wellbeing",
        "Otomatis tiap 5 detik": "Auto every 5 seconds",
        "Target & Kategori": "Targets & Categories",
        "Produktivitas": "Productivity",
        "Tugas Terbuka": "Open Tasks",
        "tugas": "tasks",
        "Semua sesuai jadwal": "All on schedule",
        "Belum ada snapshot tersimpan": "No snapshots saved yet",
        "Lengkapi profil Anda": "Complete your profile",
        "Tren Skor Keseimbangan & Produktivitas": "Balance & Productivity Score Trends",
        "Perbandingan Life Balance, Produktivitas, dan Wellbeing dari riwayat snapshot.": "Comparison of Life Balance, Productivity, and Wellbeing from snapshot history.",
        "Belum Ada Riwayat Balance Snapshot": "No Balance Snapshot History Yet",
        "Mulai catat aktivitas dan wellbeing check-in Anda di Tahap 4 untuk menghasilkan grafik tren otomatis.": "Start logging your activities and wellbeing check-ins to generate automatic trend charts.",
        "Proporsi Alokasi Waktu": "Time Allocation Proportion",
        "Distribusi Kerja/Studi, Istirahat, dan Waktu Pribadi.": "Distribution of Work/Study, Rest, and Personal Time.",
        "Kerja/Studi": "Work/Study",
        "Kerja / Studi": "Work / Study",
        "Istirahat": "Rest",
        "Istirahat & Pemulihan": "Rest & Recovery",
        "Pribadi": "Personal",
        "Waktu Pribadi": "Personal Time",
        "Belum ada durasi aktivitas tercatat.": "No activity duration recorded yet.",
        "Tugas Aktif & Tenggat Waktu": "Active Tasks & Deadlines",
        "Dimuat langsung dari SQL View": "Loaded directly from SQL View",
        "Tidak ada tugas terbuka saat ini": "No open tasks right now",
        "Semua tugas telah selesai atau belum ada tugas baru.": "All tasks are completed or no new tasks added.",
        "Tanpa tenggat": "No deadline",
        "Tanpa Judul": "Untitled",
        "Ringkasan Aktivitas Harian": "Daily Activity Summary",
        "Tanggal": "Date",
        "Domain / Kategori": "Domain / Category",
        "Durasi": "Duration",
        "Fokus": "Focus",
        "Belum ada ringkasan aktivitas": "No activity summary yet",
        "Ringkasan akan tampil otomatis setelah ada log aktivitas tercatat.": "Summary will appear automatically once activity logs are recorded.",
        "Evaluasi Diri Terakhir": "Latest Self-Evaluation",
        "Skala 1–5": "Scale 1–5",
        "Energi": "Energy",
        "Suasana Hati (Mood)": "Mood",
        "Kualitas Tidur": "Sleep Quality",
        "Tingkat Stres": "Stress Level",
        "Kelelahan (Fatigue)": "Fatigue Level",
        "Persepsi Beban Kerja": "Workload Perception",
        "Belum ada Daily Wellbeing Check-in tercatat.": "No Daily Wellbeing Check-in recorded yet.",
        "Rekomendasi Keseimbangan": "Balance Recommendations",
        "Saran adaptif dari Rule Engine & AI Balance Advisor": "Adaptive suggestions from Rule Engine & AI Balance Advisor",
        "Saran Keseimbangan": "Balance Suggestion",
        "Terapkan": "Apply",
        "Abaikan": "Dismiss",
        "Belum ada rekomendasi aktif.": "No active recommendations.",
        "Notifikasi": "Notifications",
        "Tandai dibaca": "Mark as read",
        "Belum ada notifikasi.": "No notifications yet.",

        // Profile Setup Page
        "Profil & Preferensi Kategori": "Profile & Category Preferences",
        "Lengkapi Profil Keseimbangan Anda": "Complete Your Balance Profile",
        "1. Informasi Profesional": "1. Professional Information",
        "1. Informasi Akademik": "1. Academic Information",
        "Digunakan untuk mempersonalisasi analisis beban dan rekomendasi AI Balance Advisor.": "Used to personalize workload analysis and AI Balance Advisor recommendations.",
        "Zona Waktu": "Timezone",
        "Nama Perusahaan / Instansi": "Company / Organization Name",
        "Nama Universitas / Sekolah": "University / School Name",
        "Jabatan / Profesi": "Job Title / Profession",
        "Program Studi / Jurusan": "Study Program / Major",
        "Jenjang Pendidikan": "Education Level",
        "Departemen / Divisi": "Department / Division",
        "Fakultas": "Faculty",
        "Lama Pengalaman Kerja (Tahun)": "Years of Work Experience",
        "Tahun Studi / Semester ke-": "Study Year / Current Semester",
        "2. Target Ritme Kerja / Belajar & Istirahat": "2. Work / Study & Rest Rhythm Targets",
        "Nilai ini menjadi acuan perhitungan": "These values serve as the baseline for calculating your daily",
        "harian Anda.": ".",
        "Jam Mulai Ideal": "Ideal Start Time",
        "Default: 08:00": "Default: 08:00",
        "Jam Selesai Ideal": "Ideal End Time",
        "Default: 17:00": "Default: 17:00",
        "Target Produktif (Menit/Hari)": "Productive Target (Minutes/Day)",
        "Default: 360 menit (6 jam)": "Default: 360 minutes (6 hours)",
        "Target Istirahat (Menit/Hari)": "Rest Target (Minutes/Day)",
        "Default: 120 menit (2 jam)": "Default: 120 minutes (2 hours)",
        "Catatan Profil (Opsional)": "Profile Notes (Optional)",
        "3. Kategori Aktivitas Aktif": "3. Active Activity Categories",
        "Centang kategori yang relevan untuk aktivitas harian Anda. Anda juga dapat memberi label kustom.": "Check the categories relevant to your daily activities. You can also assign custom labels.",
        "Simpan Profil & Lanjut ke Dashboard": "Save Profile & Continue to Dashboard",

        // Activities & Focus Logger Page
        "Aktivitas & Focus Logger": "Activity & Focus Logger",
        "SESI FOKUS SEDANG BERJALAN": "FOCUS SESSION IN PROGRESS",
        "Sesi Fokus Mandiri": "Independent Focus Session",
        "Rating Fokus (1–5)": "Focus Rating (1–5)",
        "5 — Sangat Fokus": "5 — Highly Focused",
        "4 — Baik": "4 — Good",
        "3 — Cukup": "3 — Fair",
        "2 — Kurang Fokus": "2 — Distracted",
        "1 — Banyak Terganggu": "1 — Heavily Interrupted",
        "Jumlah Interupsi": "Interruption Count",
        "Catatan Singkat": "Short Notes",
        "Tandai aktivitas selesai": "Mark activity completed",
        "Selesai & Simpan Log": "Finish & Save Log",
        "Mode Fokus Mendalam (Deep Work / Study)": "Deep Focus Mode (Deep Work / Study)",
        "Klik tombol Mulai Fokus pada aktivitas di bawah atau mulai sesi fokus bebas sekarang.": "Click Start Focus on any activity below or start a free focus session now.",
        "+ Mulai Sesi Fokus Bebas": "+ Start Free Focus Session",
        "Jadwalkan / Catat Aktivitas": "Schedule / Log Activity",
        "Judul Aktivitas": "Activity Title",
        "Kategori": "Category",
        "Mulai": "Start",
        "Selesai": "End",
        "Estimasi (Mnt)": "Est. (Min)",
        "(Auto)": "(Auto)",
        "Prioritas": "Priority",
        "Status Awal": "Initial Status",
        "Hubungkan ke Goal (Opsional)": "Link to Goal (Optional)",
        "-- Tidak terhubung ke goal --": "-- Not linked to any goal --",
        "Deskripsi (Opsional)": "Description (Optional)",
        "Simpan Aktivitas": "Save Activity",
        "▶ Fokus": "▶ Focus",
        "✓ Selesai": "✓ Done",
        "Belum ada aktivitas pada tanggal ini": "No activities on this date",
        "Gunakan formulir di samping untuk menjadwalkan aktivitas baru.": "Use the form beside to schedule a new activity.",
        "Riwayat Sesi Fokus Terbaru": "Recent Focus Session History",
        "Interupsi": "Interruptions",
        "Tidak ada catatan": "No notes",
        "Belum ada sesi fokus yang selesai dicatat.": "No completed focus sessions recorded yet.",

        // Tasks & Goals Page
        "Manajemen Tugas & Goals": "Tasks & Goals Management",
        "1. Target & Goals Aktif": "1. Active Targets & Goals",
        "Pantau pencapaian target kerja, akademik, maupun kesejahteraan.": "Track work, academic, and wellbeing goal progress.",
        "+ Tambah Goal": "+ Add Goal",
        "Update": "Update",
        "Belum ada goal tercatat. Tambahkan goal pertama Anda di atas.": "No goals recorded yet. Add your first goal above.",
        "2. Tambah Tugas Baru": "2. Add New Task",
        "Judul Tugas": "Task Title",
        "Domain": "Domain",
        "Tenggat (Deadline)": "Deadline",
        "Estimasi (Menit)": "Est. Effort (Minutes)",
        "Terkait Goal (Opsional)": "Related Goal (Optional)",
        "-- Tanpa Goal --": "-- No Goal --",
        "Simpan Tugas": "Save Task",
        "Simpan": "Save",
        "Tidak ada tugas pada filter ini": "No tasks match this filter",
        "(Terlambat)": "(Overdue)",

        // Wellbeing & Rest Page
        "Daily Wellbeing Check-in & Pemulihan": "Daily Wellbeing Check-in & Recovery",
        "1. Evaluasi Kesejahteraan Harian": "1. Daily Wellbeing Assessment",
        "Sudah diisi hari ini": "Completed today",
        "Skala 1–5. Indikator non-klinis untuk memantau beban mental & pemulihan fisik Anda.": "Scale 1–5. Non-clinical indicators to monitor your mental load and physical recovery.",
        "Tingkat Kelelahan (Fatigue)": "Fatigue Level",
        "1 = Sangat Tenang, 5 = Sangat Stres": "1 = Very Calm, 5 = Very Stressed",
        "1 = Segar, 5 = Sangat Lelah": "1 = Refreshed, 5 = Exhausted",
        "1 = Sangat Rendah, 5 = Sangat Positif": "1 = Very Low, 5 = Very Positive",
        "Level Energi": "Energy Level",
        "1 = Terkuras, 5 = Penuh Energi": "1 = Drained, 5 = Full of Energy",
        "Kualitas Tidur Terakhir": "Last Sleep Quality",
        "1 = Sangat Buruk, 5 = Sangat Nyenyak": "1 = Very Poor, 5 = Very Restful",
        "Persepsi Beban Kerja / Studi": "Perceived Work / Study Load",
        "1 = Sangat Ringan, 5 = Sangat Berat": "1 = Very Light, 5 = Very Heavy",
        "Tanggal Evaluasi": "Assessment Date",
        "Catatan Refleksi Pribadi (Opsional)": "Personal Reflection Notes (Optional)",
        "Perbarui Evaluasi Hari Ini": "Update Today's Assessment",
        "Simpan Evaluasi Harian": "Save Daily Assessment",
        "2. Catat Sesi Istirahat & Pemulihan": "2. Log Rest & Recovery Session",
        "Jenis Pemulihan": "Recovery Type",
        "Istirahat Singkat (Short Break)": "Short Break",
        "Makan / Nutrisi (Meal)": "Meal / Nutrition",
        "Olahraga (Exercise)": "Exercise",
        "Relaksasi / Mindfulness": "Relaxation / Mindfulness",
        "Tidur (Sleep)": "Sleep",
        "Waktu Pribadi (Personal Time)": "Personal Time",
        "Lainnya": "Other",
        "Jam Mulai": "Start Time",
        "Durasi (Menit)": "Duration (Minutes)",
        "Kualitas (1–5)": "Quality (1–5)",
        "5 — Sangat Segar": "5 — Very Refreshed",
        "1 — Tidak Efektif": "1 — Ineffective",
        "Catatan (Opsional)": "Notes (Optional)",
        "+ Simpan Sesi Istirahat": "+ Save Rest Session",
        "Riwayat Sesi Pemulihan Terbaru": "Recent Recovery Session History",
        "Belum ada catatan sesi istirahat.": "No rest session records yet.",

        // AI Balance Advisor Page
        "Mulai Sesi Diskusi Baru": "Start New Discussion Session",
        "ACADEMIC (Kuliah / Riset)": "ACADEMIC (Study / Research)",
        "WORK (Pekerjaan / Proyek)": "WORK (Work / Project)",
        "Konteks: PERSONAL (Keseimbangan Hidup)": "Context: PERSONAL (Life Balance)",
        "Konteks: GENERAL (Umum)": "Context: GENERAL (General)",
        "Buat Sesi Percakapan": "Create Chat Session",
        "Belum ada sesi diskusi. Buat sesi baru di atas.": "No discussion sessions yet. Create a new session above.",
        "Konteks Data Aktif Anda": "Your Active Data Context",
        "Tutup Sesi": "Close Session",
        "Sesi Ditutup": "Session Closed",
        "Anda": "You",
        "+ Simpan ke Rekomendasi": "+ Save to Recommendations",
        "Kirim": "Send",
        "Selamat Datang di AI Balance Advisor": "Welcome to AI Balance Advisor",
        "Buat sesi percakapan baru di panel sebelah kiri untuk mendiskusikan prioritas kerja, jadwal studi, atau strategi pemulihan berdasarkan data BALANCEWORK Anda.": "Create a new chat session on the left panel to discuss work priorities, study schedules, or recovery strategies based on your BALANCEWORK data.",

        // Quick Prompts & Common Flash Messages
        "Tugas kuliah dan proyek saya menumpuk minggu ini, bagaimana membagi prioritasnya?": "My coursework and projects are piling up this week—how should I prioritize them?",
        "Saya merasa lelah setelah membaca dan mengerjakan tugas cukup lama. Apa saran pemulihannya?": "I feel fatigued after reading and working on assignments for a long time. What recovery tips do you suggest?",
        "Bagaimana menjaga ritme belajar agar tetap konsisten tanpa mengorbankan waktu tidur?": "How can I maintain a consistent study rhythm without sacrificing sleep time?",
        "Bagaimana memprioritaskan pekerjaan ketika beberapa tenggat proyek berdekatan?": "How do I prioritize work when several project deadlines are close together?",
        "Saya sering kelelahan setelah rapat dan pekerjaan intensif. Bagaimana mengatur jeda efektif?": "I often feel exhausted after meetings and intensive work. How can I structure effective breaks?",
        "Evaluasi keseimbangan waktu kerja dan waktu pribadi saya berdasarkan data hari ini.": "Evaluate my work and personal time balance based on today's data.",
        "Akun berhasil dibuat! Lengkapi profil keseimbangan Anda di bawah ini.": "Account created successfully! Complete your balance profile below.",
        "Anda telah keluar dari sesi.": "You have been logged out of your session.",
        "Profil dan preferensi kategori berhasil disimpan!": "Profile and category preferences saved successfully!",
        "Aktivitas berhasil ditambahkan.": "Activity added successfully.",
        "Status aktivitas diperbarui.": "Activity status updated.",
        "Aktivitas berhasil dihapus.": "Activity deleted successfully.",
        "Sesi fokus dimulai! Selamat bekerja/belajar.": "Focus session started! Have a productive work/study session.",
        "Goal baru berhasil ditambahkan.": "New goal added successfully.",
        "Progres goal diperbarui.": "Goal progress updated.",
        "Goal berhasil dihapus.": "Goal deleted successfully.",
        "Tugas baru berhasil ditambahkan.": "New task added successfully.",
        "Progres tugas berhasil diperbarui.": "Task progress updated.",
        "Tugas berhasil dihapus.": "Task deleted successfully.",
        "Evaluasi kesejahteraan harian berhasil disimpan!": "Daily wellbeing assessment saved successfully!",
        "Sesi istirahat / pemulihan berhasil dicatat.": "Rest / recovery session logged successfully.",
        "Catatan sesi istirahat dihapus.": "Rest session record deleted.",
        "Saran AI berhasil disimpan ke daftar Rekomendasi di Dashboard!": "AI advice saved to Dashboard Recommendations!",
        "Sesi percakapan telah ditutup.": "Chat session has been closed.",
        "Riwayat sesi dihapus.": "Session history deleted.",
        "Prioritaskan jeda pemulihan hari ini": "Prioritize a recovery break today",
        "Durasi istirahat tercatat masih di bawah target harian atau tingkat kelelahan meningkat. Sisipkan jeda 15–20 menit tanpa layar sebelum melanjutkan sesi berikutnya.": "Recorded rest duration is still below your daily target or fatigue is elevated. Take a 15–20 minute screen-free break before continuing.",
        "Pecah target studi menjadi blok fokus kecil": "Break study targets into small focus blocks",
        "Evaluasi ulang prioritas & kapasitas kerja": "Re-evaluate work priorities & capacity",
        "Fokus selesaikan 1–2 tugas prioritas tertinggi": "Focus on completing 1–2 highest-priority tasks",
        "Pertahankan ritme keseimbangan yang sehat": "Maintain your healthy balance rhythm",

        // Database Seeded Activity Categories
        "Pekerjaan Utama / Deep Work": "Core Work / Deep Work",
        "Rapat & Kolaborasi": "Meetings & Collaboration",
        "Administrasi & Email": "Administration & Email",
        "Pengembangan Skill": "Skill Development",
        "Perkuliahan & Kelas": "Lectures & Classes",
        "Tugas & Proyek Kuliah": "Coursework & Projects",
        "Riset & Skripsi / Tesis": "Research & Thesis",
        "Belajar Mandiri": "Self-Study",
        "Istirahat & Tidur Siang": "Rest & Power Nap",
        "Olahraga & Aktivitas Fisik": "Exercise & Physical Activity",
        "Kesehatan & Pemeriksaan": "Health & Check-up",
        "Relaksasi & Mindfulness": "Relaxation & Mindfulness",
        "Waktu Keluarga & Sosial": "Family & Social Time",
        "Hobi & Rekreasi": "Hobbies & Recreation"
    };

    const BW_PHRASE_PAIRS_ID_TO_EN = [
        ["Periode: ", "Period: "],
        ["Kerja/Studi: ", "Work/Study: "],
        ["Istirahat: ", "Rest: "],
        ["Tanggal: ", "Date: "],
        ["Progres: ", "Progress: "],
        ["Estimasi: ", "Est.: "],
        ["Aktual: ", "Actual: "],
        ["Total istirahat tercatat hari ini:", "Total rest recorded today:"],
        ["terlambat", "overdue"],
        ["menit", "minutes"],
        ["mnt", "min"],
        ["jam", "hours"]
    ];

    const BW_ATTR_ID_TO_EN = {
        "Nama Anda": "Your Name",
        "Target Jam (mis. 6j)": "Target Hours (e.g. 6h)",
        "Contoh: Andi Pratama": "Example: Andi Pratama",
        "nama@email.com": "name@email.com",
        "Min. 8 karakter": "Min. 8 characters",
        "Ulangi kata sandi": "Repeat password",
        "Otomatis": "Auto",
        "Opsional...": "Optional...",
        "Contoh: Analisis kebutuhan sistem / Kuliah Basis Data": "Example: System requirements analysis / Database Lecture",
        "Judul Goal baru...": "New Goal title...",
        "Target (100)": "Target (100)",
        "Unit (% / sesi)": "Unit (% / session)",
        "Contoh: Finalisasi modul autentikasi": "Example: Finalize authentication module",
        "Apa yang memengaruhi energi atau beban kerja Anda hari ini?": "What influenced your energy or workload today?",
        "Contoh: Jalan kaki sore 30 menit / Makan siang": "Example: 30-minute afternoon walk / Lunch",
        "Topik: Mengatur prioritas minggu ini...": "Topic: Organizing this week's priorities...",
        "Tulis pertanyaan seputar prioritas, jadwal, atau pemulihan energi...": "Write a question about priorities, schedule, or energy recovery...",
        "Contoh: Universitas Contoh": "Example: Example University",
        "Contoh: PT Digital Nusantara / Independen": "Example: Digital Nusantara Corp / Independent",
        "Contoh: Sistem Informasi": "Example: Information Systems",
        "Contoh: Business Analyst / Web Developer": "Example: Business Analyst / Web Developer",
        "Contoh: Fakultas Teknologi Informasi": "Example: Faculty of Information Technology",
        "Contoh: Business Technology": "Example: Business Technology",
        "Contoh: 3": "Example: 3",
        "Contoh: Fokus menyelesaikan proyek akhir sambil menjaga olahraga sore.": "Example: Focus on completing final project while keeping afternoon workouts.",
        "Label kustom (opsional, misal: Riset Tesis)": "Custom label (optional, e.g., Thesis Research)",
        "Slide Sebelumnya": "Previous Slide",
        "Slide Berikutnya": "Next Slide",
        "Tampilkan atau sembunyikan kata sandi": "Show or hide password",
        "Tampilkan / Sembunyikan Kata Sandi": "Show / Hide Password",
        "Tampilkan atau sembunyikan konfirmasi kata sandi": "Show or hide password confirmation",
        "Tampilkan / Sembunyikan Konfirmasi Kata Sandi": "Show / Hide Password Confirmation",
        "Ganti Tampilan UI (Classic v1 / Modern v2)": "Switch UI Appearance (Classic v1 / Modern v2)",
        "Aktifkan / Nonaktifkan Night Mode": "Toggle Night Mode"
    };

    function translateTextString(origText, isEn) {
        if (!isEn) return origText;
        const trimmed = origText.trim();
        if (!trimmed) return origText;

        if (BW_EXACT_ID_TO_EN[trimmed]) {
            return origText.replace(trimmed, BW_EXACT_ID_TO_EN[trimmed]);
        }

        let updated = trimmed;
        let changed = false;
        for (const [idPart, enPart] of BW_PHRASE_PAIRS_ID_TO_EN) {
            if (updated.includes(idPart)) {
                updated = updated.split(idPart).join(enPart);
                changed = true;
            }
        }
        return changed ? origText.replace(trimmed, updated) : origText;
    }

    function applyDOMLanguage(lang, rootNode = document.body) {
        if (!rootNode) return;
        const isEn = lang === 'en';

        const walker = document.createTreeWalker(rootNode, NodeFilter.SHOW_TEXT, null);
        let node;
        while ((node = walker.nextNode())) {
            const parent = node.parentElement;
            if (!parent || ['SCRIPT', 'STYLE', 'CODE', 'TEXTAREA'].includes(parent.tagName)) continue;
            if (parent.closest('[data-bw-lang-switch]') || parent.closest('[data-bw-no-translate]')) continue;

            const raw = node.nodeValue;
            if (!raw || !raw.trim()) continue;

            if (node._bwOrigText === undefined) {
                node._bwOrigText = raw;
            }
            const nextVal = translateTextString(node._bwOrigText, isEn);
            if (node.nodeValue !== nextVal) {
                node.nodeValue = nextVal;
            }
        }

        const elements = rootNode.querySelectorAll
            ? rootNode.querySelectorAll('input[placeholder], textarea[placeholder], [title], [aria-label]')
            : [];
        elements.forEach(el => {
            ['placeholder', 'title', 'aria-label'].forEach(attr => {
                if (!el.hasAttribute(attr)) return;
                const dataKey = 'bwOrig_' + attr.replace('-', '_');
                if (el.dataset[dataKey] === undefined) {
                    el.dataset[dataKey] = el.getAttribute(attr) || '';
                }
                const origAttr = el.dataset[dataKey];
                const nextAttr = isEn && BW_ATTR_ID_TO_EN[origAttr] ? BW_ATTR_ID_TO_EN[origAttr] : origAttr;
                if (el.getAttribute(attr) !== nextAttr) {
                    el.setAttribute(attr, nextAttr);
                }
            });
        });
    }

    window.BalanceUI = {
        getTheme() {
            return document.documentElement.classList.contains('dark') ? 'dark' : 'light';
        },
        getUI() {
            return document.documentElement.getAttribute('data-ui') || 'v2';
        },
        getLang() {
            return document.documentElement.getAttribute('lang') || 'id';
        },
        setTheme(theme) {
            const isDark = theme === 'dark';
            document.documentElement.classList.toggle('dark', isDark);
            document.documentElement.setAttribute('data-theme', theme);
            localStorage.setItem('bw_theme', theme);
            this.syncControls();
            window.dispatchEvent(new CustomEvent('bw:theme-changed', { detail: { theme, ui: this.getUI() } }));
        },
        toggleTheme() {
            this.setTheme(this.getTheme() === 'dark' ? 'light' : 'dark');
        },
        setUI(version) {
            document.documentElement.setAttribute('data-ui', version);
            localStorage.setItem('bw_ui_version', version);
            this.syncControls();
            window.dispatchEvent(new CustomEvent('bw:ui-changed', { detail: { ui: version, theme: this.getTheme() } }));
        },
        toggleUI() {
            this.setUI(this.getUI() === 'v2' ? 'v1' : 'v2');
        },
        setLang(lang) {
            const normalized = lang === 'en' ? 'en' : 'id';
            document.documentElement.setAttribute('lang', normalized);
            localStorage.setItem('bw_lang', normalized);
            applyDOMLanguage(normalized);
            this.syncControls();
            window.dispatchEvent(new CustomEvent('bw:lang-changed', { detail: { lang: normalized } }));
        },
        toggleLang() {
            this.setLang(this.getLang() === 'id' ? 'en' : 'id');
        },
        syncControls() {
            const theme = this.getTheme();
            const ui = this.getUI();
            const lang = this.getLang();

            document.querySelectorAll('[data-bw-lang-switch]').forEach(sw => {
                const knob = sw.querySelector('[data-lang-knob]');
                const label = sw.querySelector('[data-lang-label]');
                const isEn = lang === 'en';
                sw.setAttribute('aria-checked', isEn ? 'true' : 'false');
                if (knob) {
                    knob.style.transform = isEn ? 'translateX(1rem)' : 'translateX(0)';
                }
                if (label) {
                    label.textContent = isEn ? 'EN' : 'ID';
                }
            });

            document.querySelectorAll('[data-bw-theme-btn]').forEach(btn => {
                const iconSun = btn.querySelector('[data-icon-sun]');
                const iconMoon = btn.querySelector('[data-icon-moon]');
                const label = btn.querySelector('[data-theme-label]');
                if (iconSun && iconMoon) {
                    iconSun.classList.toggle('hidden', theme !== 'dark');
                    iconMoon.classList.toggle('hidden', theme === 'dark');
                }
                if (label) {
                    label.textContent = theme === 'dark' ? 'Day Mode' : 'Night Mode';
                }
            });

            document.querySelectorAll('[data-bw-ui-switch]').forEach(sw => {
                const knob = sw.querySelector('[data-ui-knob]');
                const badge = sw.querySelector('[data-ui-label]');
                const isModern = ui === 'v2';
                sw.setAttribute('aria-checked', isModern ? 'true' : 'false');
                if (knob) {
                    knob.style.transform = isModern ? 'translateX(1.25rem)' : 'translateX(0)';
                }
                if (badge) {
                    badge.textContent = isModern ? 'Health & Office v2' : 'Classic UI v1';
                }
            });
        }
    };

    document.addEventListener('DOMContentLoaded', () => {
        applyDOMLanguage(window.BalanceUI.getLang());
        window.BalanceUI.syncControls();

        // Pantau perubahan DOM dinamis (mis. Alpine.js x-text / chart / modal) agar tetap terjemah otomatis
        const observer = new MutationObserver((mutations) => {
            if (window.BalanceUI.getLang() !== 'en') return;
            for (const m of mutations) {
                for (const added of m.addedNodes) {
                    if (added.nodeType === Node.ELEMENT_NODE) {
                        applyDOMLanguage('en', added);
                    }
                }
            }
        });
        observer.observe(document.body, { childList: true, subtree: true });
    });
</script>