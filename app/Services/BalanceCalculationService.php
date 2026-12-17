<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\ActivityLog;
use App\Models\BalanceSnapshot;
use App\Models\Notification;
use App\Models\Recommendation;
use App\Models\RestSession;
use App\Models\Task;
use App\Models\User;
use App\Models\WellbeingAssessment;
use Illuminate\Support\Facades\DB;

class BalanceCalculationService
{
    /**
     * Hitung ulang Balance Snapshot harian & jalankan Rule Engine untuk rekomendasi/notifikasi.
     */
    public function calculateDailySnapshot(User $user, ?string $date = null): BalanceSnapshot
    {
        $targetDate = $date ?? now()->toDateString();
        $user->loadMissing('profile');

        $targetProductive = max(60, (int) ($user->profile->daily_productive_target_minutes ?? 360));
        $targetRest = max(30, (int) ($user->profile->daily_rest_target_minutes ?? 120));

        // 1. Hitung menit aktivitas berdasarkan domain pada tanggal target
        $activities = Activity::with('category')
            ->where('user_id', $user->user_id)
            ->whereDate('activity_date', $targetDate)
            ->whereNotIn('activity_status', ['CANCELLED', 'POSTPONED'])
            ->get();

        $workloadMinutes = 0;
        $activityRestMinutes = 0;
        $personalMinutes = 0;

        foreach ($activities as $act) {
            $mins = (int) ($act->actual_duration_minutes ?? $act->estimated_duration_minutes ?? 0);
            $domain = strtoupper((string) ($act->category->activity_domain ?? 'WORK'));

            if (in_array($domain, ['WORK', 'ACADEMIC'], true)) {
                $workloadMinutes += $mins;
            } elseif (in_array($domain, ['REST', 'HEALTH'], true)) {
                $activityRestMinutes += $mins;
            } else {
                $personalMinutes += $mins;
            }
        }

        // 2. Hitung menit istirahat dari tabel rest_sessions
        $restSessions = RestSession::where('user_id', $user->user_id)
            ->whereDate('session_date', $targetDate)
            ->get();

        $sessionRestMinutes = 0;
        foreach ($restSessions as $rest) {
            $mins = (int) ($rest->duration_minutes ?? 0);
            if ($rest->rest_type === 'PERSONAL_TIME') {
                $personalMinutes += $mins;
            } else {
                $sessionRestMinutes += $mins;
            }
        }

        $totalRestMinutes = $activityRestMinutes + $sessionRestMinutes;

        // 3. Hitung statistik tugas (completed vs pending)
        $completedTasks = Task::where('user_id', $user->user_id)
            ->where('task_status', 'DONE')
            ->whereDate('completed_at', $targetDate)
            ->count();

        $pendingTasks = Task::where('user_id', $user->user_id)
            ->whereIn('task_status', ['TODO', 'DOING'])
            ->count();

        // 4. Rata-rata focus rating dari activity_logs hari tersebut
        $avgFocus = ActivityLog::where('user_id', $user->user_id)
            ->whereDate('log_date', $targetDate)
            ->whereNotNull('focus_rating')
            ->avg('focus_rating');

        // 5. Ambil wellbeing assessment pada tanggal target (atau terakhir)
        $assessment = WellbeingAssessment::where('user_id', $user->user_id)
            ->whereDate('assessment_date', '<=', $targetDate)
            ->orderByDesc('assessment_date')
            ->first();

        // ==================== KALKULASI SKOR (0 - 100) ====================

        // A. Productivity Score (0 - 100)
        // Komponen: rasio durasi produktif terhadap target (maks 65 poin) + penyelesaian tugas (maks 20 poin) + kualitas fokus (maks 15 poin)
        $productiveRatio = min(1.15, $workloadMinutes / $targetProductive);
        $durationPoints = min(65, $productiveRatio * 60);
        $taskRatio = ($completedTasks + $pendingTasks) > 0
            ? ($completedTasks / ($completedTasks + $pendingTasks))
            : 0.6;
        $taskPoints = $taskRatio * 20;
        $focusPoints = $avgFocus ? (($avgFocus / 5) * 15) : 10;

        // Penalti overwork jika bekerja/belajar > 135% dari target harian tanpa pemulihan
        $overworkPenalty = $workloadMinutes > ($targetProductive * 1.35) ? 10 : 0;
        $productivityScore = $this->clampScore($durationPoints + $taskPoints + $focusPoints - $overworkPenalty);

        // B. Wellbeing Score (0 - 100)
        // Komponen: rasio istirahat terhadap target (maks 40 poin) + skor self-assessment (maks 60 poin)
        $restRatio = min(1.2, $totalRestMinutes / $targetRest);
        $restPoints = min(40, $restRatio * 35);

        if ($assessment) {
            // Skala 1-5: stress, fatigue, workload makin tinggi makin menurunkan skor
            $positiveWellbeing = (
                (6 - $assessment->stress_level) +
                (6 - $assessment->fatigue_level) +
                $assessment->mood_level +
                $assessment->energy_level +
                $assessment->sleep_quality +
                (6 - $assessment->perceived_workload)
            ) / 30; // hasil 0.2 s.d. 1.0
            $assessmentPoints = $positiveWellbeing * 60;
        } else {
            $assessmentPoints = 38; // nilai netral jika belum mengisi check-in
        }

        $wellbeingScore = $this->clampScore($restPoints + $assessmentPoints);

        // C. Life Balance Score (0 - 100)
        // Keseimbangan berkelanjutan = rata-rata terbobot + bonus harmoni waktu personal, dikurangi penalti ketimpangan tajam
        $gapPenalty = abs($productivityScore - $wellbeingScore) > 30 ? 8 : 0;
        $personalBonus = $personalMinutes >= 30 ? 4 : 0;
        $lifeBalanceScore = $this->clampScore(($productivityScore * 0.45) + ($wellbeingScore * 0.55) + $personalBonus - $gapPenalty);

        // D. Risk Level ('LOW', 'MODERATE', 'HIGH')
        $riskLevel = 'LOW';
        if ($wellbeingScore < 50 || $lifeBalanceScore < 55 || ($assessment && ($assessment->stress_level >= 5 || $assessment->fatigue_level >= 5))) {
            $riskLevel = 'HIGH';
        } elseif ($wellbeingScore < 70 || $lifeBalanceScore < 72 || $pendingTasks >= 4) {
            $riskLevel = 'MODERATE';
        }

        $notes = sprintf(
            'Kalkulasi otomatis (%s): beban %d mnt, istirahat %d mnt, personal %d mnt.',
            $user->user_type,
            $workloadMinutes,
            $totalRestMinutes,
            $personalMinutes
        );

        return DB::transaction(function () use (
            $user,
            $targetDate,
            $productivityScore,
            $wellbeingScore,
            $lifeBalanceScore,
            $workloadMinutes,
            $totalRestMinutes,
            $personalMinutes,
            $completedTasks,
            $pendingTasks,
            $riskLevel,
            $notes,
            $assessment,
            $targetRest
        ) {
            $snapshot = BalanceSnapshot::updateOrCreate(
                [
                    'user_id' => $user->user_id,
                    'snapshot_date' => $targetDate,
                    'period_type' => 'DAILY',
                ],
                [
                    'productivity_score' => $productivityScore,
                    'wellbeing_score' => $wellbeingScore,
                    'life_balance_score' => $lifeBalanceScore,
                    'workload_minutes' => $workloadMinutes,
                    'rest_minutes' => $totalRestMinutes,
                    'personal_minutes' => $personalMinutes,
                    'completed_tasks' => $completedTasks,
                    'pending_tasks' => $pendingTasks,
                    'risk_level' => $riskLevel,
                    'calculation_notes' => $notes,
                ]
            );

            // Jalankan Rule Engine untuk menghasilkan rekomendasi & notifikasi kontekstual
            $this->runRuleEngine($user, $snapshot, $assessment, $targetRest);

            return $snapshot;
        });
    }

    /**
     * Rule Engine berbasis kondisi skor, beban kerja, dan wellbeing assessment.
     */
    private function runRuleEngine(User $user, BalanceSnapshot $snapshot, ?WellbeingAssessment $assessment, int $targetRest): void
    {
        $rulesTriggered = [];

        // Rule 1: Kelelahan tinggi atau durasi istirahat kurang dari 50% target
        if (($assessment && $assessment->fatigue_level >= 4) || $snapshot->rest_minutes < ($targetRest * 0.5)) {
            $rulesTriggered[] = [
                'type' => 'REST',
                'priority' => 'HIGH',
                'title' => 'Prioritaskan jeda pemulihan hari ini',
                'text' => 'Durasi istirahat tercatat masih di bawah target harian atau tingkat kelelahan meningkat. Sisipkan jeda 15–20 menit tanpa layar sebelum melanjutkan sesi berikutnya.',
                'rationale' => "Istirahat tercatat {$snapshot->rest_minutes} menit dari target {$targetRest} menit.",
                'notif_type' => 'REST_REMINDER',
            ];
        }

        // Rule 2: Stres tinggi atau beban kerja berat
        if ($assessment && ($assessment->stress_level >= 4 || $assessment->perceived_workload >= 4)) {
            $isStudent = $user->isStudent();
            $rulesTriggered[] = [
                'type' => $isStudent ? 'STUDY_HABIT' : 'WORKLOAD',
                'priority' => 'HIGH',
                'title' => $isStudent ? 'Pecah target studi menjadi blok fokus kecil' : 'Evaluasi ulang prioritas & kapasitas kerja',
                'text' => $isStudent
                    ? 'Beban akademik terasa berat. Bagi tugas kuliah/penelitian menjadi sesi fokus 45 menit dengan jeda teratur dan tunda aktivitas non-esensial.'
                    : 'Tekanan beban kerja cukup tinggi. Urutkan tugas berdasarkan urgensi serta komunikasikan penyesuaian tenggat jika diperlukan.',
                'rationale' => "Skor stres {$assessment->stress_level}/5 dan persepsi beban {$assessment->perceived_workload}/5.",
                'notif_type' => 'RECOMMENDATION',
            ];
        }

        // Rule 3: Penumpukan tugas pending
        if ($snapshot->pending_tasks >= 3) {
            $rulesTriggered[] = [
                'type' => 'TIME_MANAGEMENT',
                'priority' => 'MEDIUM',
                'title' => 'Fokus selesaikan 1–2 tugas prioritas tertinggi',
                'text' => "Terdapat {$snapshot->pending_tasks} tugas aktif yang masih berjalan. Hindari multitasking dan selesaikan tugas dengan tenggat terdekat terlebih dahulu.",
                'rationale' => "Jumlah tugas terbuka saat ini: {$snapshot->pending_tasks} tugas.",
                'notif_type' => 'TASK_DEADLINE',
            ];
        }

        // Rule 4: Kondisi seimbang (Positive reinforcement)
        if (empty($rulesTriggered) && $snapshot->life_balance_score >= 75) {
            $rulesTriggered[] = [
                'type' => 'GENERAL',
                'priority' => 'LOW',
                'title' => 'Pertahankan ritme keseimbangan yang sehat',
                'text' => 'Distribusi waktu produktif, pemulihan, dan kondisi kesejahteraan Anda berada pada zona seimbang. Pertahankan konsistensi ini.',
                'rationale' => "Life Balance Score mencapai {$snapshot->life_balance_score}/100.",
                'notif_type' => 'RECOMMENDATION',
            ];
        }

        foreach ($rulesTriggered as $rule) {
            // Hindari duplikasi rekomendasi yang sama pada hari yang sama
            $existsToday = Recommendation::where('user_id', $user->user_id)
                ->where('recommendation_title', $rule['title'])
                ->whereDate('generated_at', now()->toDateString())
                ->exists();

            if (!$existsToday) {
                Recommendation::create([
                    'user_id' => $user->user_id,
                    'recommendation_type' => $rule['type'],
                    'recommendation_title' => $rule['title'],
                    'recommendation_text' => $rule['text'],
                    'rationale' => $rule['rationale'],
                    'priority' => $rule['priority'],
                    'generated_by' => 'RULE_ENGINE',
                    'related_assessment_id' => $assessment?->assessment_id,
                    'recommendation_status' => 'NEW',
                    'generated_at' => now(),
                ]);

                Notification::create([
                    'user_id' => $user->user_id,
                    'notification_type' => $rule['notif_type'],
                    'title' => $rule['title'],
                    'message' => $rule['text'],
                    'scheduled_at' => now(),
                    'sent_at' => now(),
                    'is_read' => false,
                ]);
            }
        }
    }

    private function clampScore(float $value): float
    {
        return round(max(0, min(100, $value)), 2);
    }
}