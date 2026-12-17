<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\AiMessage;
use App\Models\AiSession;
use App\Models\BalanceSnapshot;
use App\Models\Recommendation;
use App\Models\Task;
use App\Models\User;
use App\Models\WellbeingAssessment;
use Illuminate\Support\Facades\Http;

class AiAdvisorService
{
    /**
     * Kumpulkan konteks real-time pengguna untuk ditampilkan & dikirim ke AI Advisor.
     */
    public function buildUserContext(User $user): array
    {
        $user->loadMissing('profile');

        $latestSnapshot = BalanceSnapshot::where('user_id', $user->user_id)
            ->orderByDesc('snapshot_date')
            ->first();

        $latestWellbeing = WellbeingAssessment::where('user_id', $user->user_id)
            ->orderByDesc('assessment_date')
            ->first();

        $openTasks = Task::where('user_id', $user->user_id)
            ->whereIn('task_status', ['TODO', 'DOING'])
            ->orderByRaw("CASE WHEN deadline IS NULL THEN 1 ELSE 0 END, deadline ASC")
            ->limit(5)
            ->get();

        $todayActivities = Activity::with('category')
            ->where('user_id', $user->user_id)
            ->whereDate('activity_date', now()->toDateString())
            ->get();

        return [
            'user' => $user,
            'snapshot' => $latestSnapshot,
            'wellbeing' => $latestWellbeing,
            'openTasks' => $openTasks,
            'todayActivities' => $todayActivities,
        ];
    }

    /**
     * Proses pesan pengguna, hasilkan balasan AI, dan simpan keduanya ke ai_messages.
     */
    public function sendMessage(User $user, AiSession $session, string $userPrompt): AiMessage
    {
        // 1. Simpan pesan pengguna
        AiMessage::create([
            'ai_session_id' => $session->ai_session_id,
            'sender_role' => 'USER',
            'message_content' => $userPrompt,
        ]);

        // 2. Bangun konteks dan hasilkan respons asisten
        $context = $this->buildUserContext($user);
        $replyText = $this->generateResponse($userPrompt, $session, $context);

        // 3. Simpan balasan asisten
        $assistantMessage = AiMessage::create([
            'ai_session_id' => $session->ai_session_id,
            'sender_role' => 'ASSISTANT',
            'message_content' => $replyText,
        ]);

        return $assistantMessage;
    }

    /**
     * Simpan saran dari percakapan menjadi item Rekomendasi resmi (generated_by = 'AI').
     */
    public function saveAsRecommendation(User $user, AiSession $session, string $adviceText): Recommendation
    {
        $type = match ($session->context_type) {
            'WORK' => 'WORKLOAD',
            'ACADEMIC' => 'STUDY_HABIT',
            'PERSONAL' => 'WELLBEING',
            default => 'GENERAL',
        };

        $latestAssessment = WellbeingAssessment::where('user_id', $user->user_id)
            ->orderByDesc('assessment_date')
            ->first();

        return Recommendation::create([
            'user_id' => $user->user_id,
            'recommendation_type' => $type,
            'recommendation_title' => mb_strimwidth('Saran AI: ' . $session->session_title, 0, 175, '...'),
            'recommendation_text' => $adviceText,
            'rationale' => 'Dihasilkan dari sesi diskusi interaktif AI Balance Advisor.',
            'priority' => 'MEDIUM',
            'generated_by' => 'AI',
            'related_assessment_id' => $latestAssessment?->assessment_id,
            'recommendation_status' => 'NEW',
            'generated_at' => now(),
        ]);
    }

    private function generateResponse(string $prompt, AiSession $session, array $context): string
    {
        $apiKey = env('AI_API_KEY');
        if (!empty($apiKey)) {
            $apiReply = $this->callExternalLlm($apiKey, $prompt, $session, $context);
            if ($apiReply !== null) {
                return $apiReply;
            }
        }

        return $this->generateSmartLocalAdvice($prompt, $session, $context);
    }

    /**
     * Integrasi opsional ke API LLM (OpenAI / Groq / OpenRouter / Gemini compatible).
     */
    private function callExternalLlm(string $apiKey, string $prompt, AiSession $session, array $context): ?string
    {
        try {
            $baseUrl = rtrim((string) env('AI_BASE_URL', 'https://api.openai.com/v1'), '/');
            $model = (string) env('AI_MODEL', 'gpt-4o-mini');

            $systemPrompt = $this->buildSystemPrompt($session, $context);

            // Ambil 8 pesan terakhir sebagai riwayat percakapan
            $history = $session->messages()->latest('message_id')->limit(8)->get()->reverse();
            $messages = [['role' => 'system', 'content' => $systemPrompt]];

            foreach ($history as $msg) {
                $messages[] = [
                    'role' => $msg->sender_role === 'USER' ? 'user' : 'assistant',
                    'content' => $msg->message_content,
                ];
            }

            $response = Http::withToken($apiKey)
                ->timeout(20)
                ->post("{$baseUrl}/chat/completions", [
                    'model' => $model,
                    'messages' => $messages,
                    'temperature' => 0.6,
                    'max_tokens' => 500,
                ]);

            if ($response->successful()) {
                return trim((string) data_get($response->json(), 'choices.0.message.content'));
            }
        } catch (\Throwable) {
            return null;
        }

        return null;
    }

    private function buildSystemPrompt(AiSession $session, array $context): string
    {
        /** @var User $user */
        $user = $context['user'];
        $snapshot = $context['snapshot'];
        $wellbeing = $context['wellbeing'];
        $tasks = $context['openTasks'];

        $roleInfo = $user->isStudent()
            ? "Mahasiswa/Pelajar ({$user->profile?->education_level}, {$user->profile?->occupation_or_program})"
            : "Profesional ({$user->profile?->occupation_or_program})";

        $scoreText = $snapshot
            ? "Life Balance: {$snapshot->life_balance_score}/100, Produktivitas: {$snapshot->productivity_score}/100, Wellbeing: {$snapshot->wellbeing_score}/100, Risk Level: {$snapshot->risk_level}."
            : "Belum ada snapshot skor harian.";

        $wbText = $wellbeing
            ? "Stres: {$wellbeing->stress_level}/5, Kelelahan: {$wellbeing->fatigue_level}/5, Mood: {$wellbeing->mood_level}/5, Energi: {$wellbeing->energy_level}/5, Kualitas Tidur: {$wellbeing->sleep_quality}/5."
            : "Belum ada check-in wellbeing.";

        $taskList = $tasks->isNotEmpty()
            ? $tasks->map(fn ($t) => "- {$t->task_title} ({$t->priority}, progres {$t->completion_percentage}%)")->implode("\n")
            : "- Tidak ada tugas terbuka.";

        return "Anda adalah AI Balance Advisor pada aplikasi BALANCEWORK. Berikan saran pengelolaan waktu, prioritas kerja/studi, dan pemulihan dalam Bahasa Indonesia yang empatik, praktis, terstruktur, dan ringkas. Ingat: Anda memberikan dukungan manajemen aktivitas pribadi, bukan diagnosis medis.\n\n"
            . "Konteks Sesi: {$session->context_type}\n"
            . "Profil Pengguna: {$user->full_name} — {$roleInfo}\n"
            . "Skor Terakhir: {$scoreText}\n"
            . "Kondisi Wellbeing: {$wbText}\n"
            . "Tugas Aktif:\n{$taskList}";
    }

    /**
     * Smart Context-Aware Local Advisor (berjalan tanpa API key eksternal).
     */
    private function generateSmartLocalAdvice(string $prompt, AiSession $session, array $context): string
    {
        /** @var User $user */
        $user = $context['user'];
        $snapshot = $context['snapshot'];
        $wellbeing = $context['wellbeing'];
        $openTasks = $context['openTasks'];

        $lower = mb_strtolower($prompt);
        $firstName = explode(' ', trim($user->full_name))[0];
        $isStudent = $user->isStudent();

        $lines = [];

        // Sapaan kontekstual berdasarkan skor / kondisi aktual
        if ($snapshot) {
            $lines[] = "Halo {$firstName}, berdasarkan data BALANCEWORK Anda (Life Balance: **{$snapshot->life_balance_score}/100**, Wellbeing: **{$snapshot->wellbeing_score}/100**, Risk Level: **{$snapshot->risk_level}**), berikut langkah yang dapat Anda terapkan:";
        } else {
            $lines[] = "Halo {$firstName}, berikut strategi pengelolaan aktivitas yang disesuaikan dengan profil " . ($isStudent ? 'akademik' : 'profesional') . " Anda:";
        }

        // Deteksi topik pertanyaan pengguna
        if (str_contains($lower, 'lelah') || str_contains($lower, 'stres') || str_contains($lower, 'capek') || str_contains($lower, 'burnout') || str_contains($lower, 'tidur')) {
            $fatigueInfo = $wellbeing ? " (tingkat kelelahan Anda tercatat **{$wellbeing->fatigue_level}/5** dan stres **{$wellbeing->stress_level}/5**)" : '';
            $lines[] = "1. **Hentikan Beban Kognitif Sementara{$fatigueInfo}:** Ambil jeda pemulihan 15–20 menit jauh dari layar (peregangan ringan, minum air, atau jalan singkat).";
            $lines[] = "2. **Pangkas Target Non-Esensial:** Pilih maksimal 1 tugas paling krusial untuk diselesaikan hari ini dan jadwalkan ulang sisanya agar kualitas tidur tetap terjaga.";
            $lines[] = "3. **Catat Sesi Pemulihan:** Gunakan modul *Wellbeing & Istirahat* untuk mencatat waktu istirahat agar rasio pemulihan Anda kembali seimbang.";
        } elseif (str_contains($lower, 'prioritas') || str_contains($lower, 'deadline') || str_contains($lower, 'tenggat') || str_contains($lower, 'tugas') || str_contains($lower, 'menumpuk')) {
            $topTask = $openTasks->first();
            $topTaskText = $topTask
                ? "Fokus terlebih dahulu pada **\"{$topTask->task_title}\"** (prioritas {$topTask->priority}, progres {$topTask->completion_percentage}%)."
                : "Urutkan seluruh tugas berdasarkan matriks urgensi dan dampak.";
            $lines[] = "1. **Eksekusi Prioritas Utama:** {$topTaskText}";
            $lines[] = $isStudent
                ? "2. **Gunakan Blok Fokus Akademik 45–10:** Kerjakan tugas kuliah/riset selama 45 menit penuh tanpa berpindah aplikasi, lalu jeda 10 menit."
                : "2. **Time-Blocking & Batasi Interupsi:** Kelompokkan komunikasi/rapat dalam satu jendela waktu agar pekerjaan analitis memiliki blok fokus minimal 60–90 menit.";
            $lines[] = "3. **Komunikasikan Ekspektasi Lebih Awal:** Jika ada tenggat yang berhimpitan, sampaikan pembaruan progres secara proaktif kepada " . ($isStudent ? 'dosen pembimbing/tim kelompok.' : 'atasan atau klien.');
        } else {
            $targetProd = $user->profile->daily_productive_target_minutes ?? 360;
            $targetRest = $user->profile->daily_rest_target_minutes ?? 120;
            $lines[] = "1. **Jaga Rasio Target Harian:** Arahkan durasi fokus di kisaran **{$targetProd} menit/hari** dan pastikan pemulihan minimal **{$targetRest} menit/hari** terpenuhi.";
            $lines[] = "2. **Gunakan Live Focus Timer:** Aktifkan pelacakan fokus pada modul *Aktivitas & Log* untuk memantau tingkat konsentrasi serta meminimalkan interupsi.";
            $lines[] = "3. **Evaluasi Sebelum Hari Berakhir:** Isi *Daily Wellbeing Check-in* di sore/malam hari agar sistem dapat menyesuaikan rekomendasi esok hari.";
        }

        $lines[] = "_Catatan: Saran ini merupakan dukungan pengelolaan aktivitas & produktivitas pribadi, bukan penilaian atau diagnosis medis._";

        return implode("\n\n", $lines);
    }
}