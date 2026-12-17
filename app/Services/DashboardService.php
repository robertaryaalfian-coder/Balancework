<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardService
{
    /**
     * Mengumpulkan seluruh data Dashboard Intelligence untuk pengguna aktif.
     */
    public function getDashboardData(User $user, int $limit = 14): array
    {
        $user->loadMissing(['profile', 'categoryPreferences.category']);

        $snapshots = $this->getBalanceSnapshots($user->user_id, $limit);
        $latestSnapshot = $snapshots->last();

        $dailySummaries = $this->getDailyActivitySummary($user->user_id, 10);
        $openTasks = $this->getOpenTasks($user->user_id, 10);
        $latestWellbeing = $this->getLatestWellbeing($user->user_id);
        $recommendations = $this->getRecommendations($user->user_id, 6);
        $notifications = $this->getNotifications($user->user_id, 6);

        // Hitung distribusi waktu (ambil dari snapshot terbaru, fallback ke daily summary)
        $workStudyMinutes = $latestSnapshot['work_study_minutes'] ?? 0;
        $restMinutes = $latestSnapshot['rest_minutes'] ?? 0;
        $personalMinutes = $latestSnapshot['personal_minutes'] ?? 0;

        if ($workStudyMinutes === 0 && $restMinutes === 0 && $personalMinutes === 0 && $dailySummaries->isNotEmpty()) {
            foreach ($dailySummaries as $row) {
                $domain = strtoupper((string) ($row['domain'] ?? ''));
                $mins = (int) ($row['total_minutes'] ?? 0);
                if (in_array($domain, ['WORK', 'ACADEMIC'], true)) {
                    $workStudyMinutes += $mins;
                } elseif (in_array($domain, ['REST', 'HEALTH'], true)) {
                    $restMinutes += $mins;
                } else {
                    $personalMinutes += $mins;
                }
            }
        }

        // Data grafik tren untuk Chart.js
        $chartTrend = [
            'labels' => $snapshots->pluck('label')->values()->all(),
            'life_balance' => $snapshots->pluck('life_balance_score')->values()->all(),
            'productivity' => $snapshots->pluck('productivity_score')->values()->all(),
            'wellbeing' => $snapshots->pluck('wellbeing_score')->values()->all(),
        ];

        $chartDistribution = [
            'labels' => ['Kerja / Studi', 'Istirahat & Pemulihan', 'Waktu Pribadi'],
            'values' => [$workStudyMinutes, $restMinutes, $personalMinutes],
        ];

        $overdueTasksCount = $openTasks->filter(fn ($t) => $t['is_overdue'])->count();
        $unreadNotificationsCount = $notifications->filter(fn ($n) => !$n['is_read'])->count();

        return [
            'user' => $user,
            'limit' => $limit,
            'latestSnapshot' => $latestSnapshot,
            'snapshotsCount' => $snapshots->count(),
            'chartTrend' => $chartTrend,
            'chartDistribution' => $chartDistribution,
            'timeBreakdown' => [
                'work_study_minutes' => $workStudyMinutes,
                'rest_minutes' => $restMinutes,
                'personal_minutes' => $personalMinutes,
                'work_study_formatted' => self::formatMinutes($workStudyMinutes),
                'rest_formatted' => self::formatMinutes($restMinutes),
                'personal_formatted' => self::formatMinutes($personalMinutes),
            ],
            'dailySummaries' => $dailySummaries,
            'openTasks' => $openTasks,
            'overdueTasksCount' => $overdueTasksCount,
            'latestWellbeing' => $latestWellbeing,
            'recommendations' => $recommendations,
            'notifications' => $notifications,
            'unreadNotificationsCount' => $unreadNotificationsCount,
        ];
    }

    /**
     * Ambil riwayat Balance Snapshot milik user.
     */
    private function getBalanceSnapshots(int $userId, int $limit): Collection
    {
        $table = $this->resolveTable(['balance_snapshots', 'daily_balance_snapshots']);
        if (!$table) {
            return collect();
        }

        $orderCol = $this->resolveColumn($table, [
            'snapshot_date', 'period_start_date', 'period_end_date', 'period_date', 'created_at', 'snapshot_id',
        ]) ?? 'snapshot_id';

        $rows = DB::table($table)
            ->where('user_id', $userId)
            ->orderByDesc($orderCol)
            ->limit($limit)
            ->get()
            ->reverse()
            ->values();

        return $rows->map(function ($row) {
            $rawDate = $this->pick($row, ['snapshot_date', 'period_end_date', 'period_start_date', 'period_date', 'created_at']);
            $label = $rawDate ? date('d M', strtotime((string) $rawDate)) : '-';

            return [
                'id' => $this->pick($row, ['snapshot_id', 'id']),
                'date' => $rawDate ? date('d M Y', strtotime((string) $rawDate)) : '-',
                'label' => $label,
                'period_type' => strtoupper((string) $this->pick($row, ['snapshot_period', 'period_type', 'granularity'], 'DAILY')),
                'life_balance_score' => round((float) $this->pick($row, ['life_balance_score', 'balance_score', 'overall_balance_score'], 0), 1),
                'productivity_score' => round((float) $this->pick($row, ['productivity_score', 'work_productivity_score'], 0), 1),
                'wellbeing_score' => round((float) $this->pick($row, ['wellbeing_score', 'wellness_score'], 0), 1),
                'risk_level' => strtoupper((string) $this->pick($row, ['risk_level', 'burnout_risk_level', 'imbalance_risk_level'], 'LOW')),
                'work_study_minutes' => (int) $this->pick($row, ['total_work_study_minutes', 'work_study_minutes', 'productive_minutes', 'total_productive_minutes'], 0),
                'rest_minutes' => (int) $this->pick($row, ['total_rest_minutes', 'rest_minutes', 'recovery_minutes'], 0),
                'personal_minutes' => (int) $this->pick($row, ['total_personal_minutes', 'personal_minutes'], 0),
                'summary_notes' => $this->pick($row, ['summary_notes', 'snapshot_summary', 'notes']),
            ];
        });
    }

    /**
     * Ambil data dari SQL View: v_user_daily_activity_summary.
     */
    private function getDailyActivitySummary(int $userId, int $limit): Collection
    {
        if (!$this->tableExists('v_user_daily_activity_summary')) {
            return collect();
        }

        $orderCol = $this->resolveColumn('v_user_daily_activity_summary', [
            'activity_date', 'log_date', 'summary_date', 'date',
        ]);

        $query = DB::table('v_user_daily_activity_summary')->where('user_id', $userId);
        if ($orderCol) {
            $query->orderByDesc($orderCol);
        }

        return $query->limit($limit)->get()->map(function ($row) {
            $rawDate = $this->pick($row, ['activity_date', 'log_date', 'summary_date', 'date']);
            $minutes = (int) $this->pick($row, [
                'total_actual_minutes', 'total_duration_minutes', 'total_minutes', 'duration_minutes', 'actual_minutes',
            ], 0);

            return [
                'date' => $rawDate ? date('d M Y', strtotime((string) $rawDate)) : '-',
                'domain' => $this->pick($row, ['activity_domain', 'domain'], 'UMUM'),
                'category' => $this->pick($row, ['category_name', 'category', 'activity_domain'], '-'),
                'sessions_count' => (int) $this->pick($row, ['total_sessions', 'session_count', 'activity_count', 'log_count'], 1),
                'total_minutes' => $minutes,
                'duration_formatted' => self::formatMinutes($minutes),
                'avg_focus' => $this->pick($row, ['avg_focus_rating', 'average_focus_rating', 'avg_focus']),
            ];
        });
    }

    /**
     * Ambil data dari SQL View: v_user_open_tasks.
     */
    private function getOpenTasks(int $userId, int $limit): Collection
    {
        if (!$this->tableExists('v_user_open_tasks')) {
            return collect();
        }

        $orderCol = $this->resolveColumn('v_user_open_tasks', [
            'due_datetime', 'due_date', 'deadline', 'created_at',
        ]);

        $query = DB::table('v_user_open_tasks')->where('user_id', $userId);
        if ($orderCol) {
            $query->orderBy($orderCol);
        }

        return $query->limit($limit)->get()->map(function ($row) {
            $dueRaw = $this->pick($row, ['due_datetime', 'due_date', 'deadline']);
            $dueTimestamp = $dueRaw ? strtotime((string) $dueRaw) : null;
            $status = strtoupper((string) $this->pick($row, ['task_status', 'status'], 'TODO'));

            return [
                'id' => $this->pick($row, ['task_id', 'id']),
                'title' => $this->pick($row, ['task_title', 'title'], 'Tanpa Judul'),
                'goal_title' => $this->pick($row, ['goal_title', 'category_name']),
                'priority' => strtoupper((string) $this->pick($row, ['priority_level', 'priority'], 'MEDIUM')),
                'status' => $status,
                'progress' => (int) $this->pick($row, ['progress_percent', 'completion_percentage', 'progress'], 0),
                'due_formatted' => $dueTimestamp ? date('d M Y, H:i', $dueTimestamp) : 'Tanpa tenggat',
                'is_overdue' => $dueTimestamp !== null && $dueTimestamp < time() && !in_array($status, ['DONE', 'COMPLETED'], true),
            ];
        });
    }

    /**
     * Ambil evaluasi kesejahteraan (Daily Wellbeing Assessment) terakhir.
     */
    private function getLatestWellbeing(int $userId): ?array
    {
        $table = $this->resolveTable(['daily_wellbeing_assessments', 'wellbeing_assessments', 'wellbeing_checkins']);
        if (!$table) {
            return null;
        }

        $orderCol = $this->resolveColumn($table, [
            'assessment_date', 'checkin_date', 'recorded_at', 'created_at', 'assessment_id',
        ]) ?? 'assessment_id';

        $row = DB::table($table)
            ->where('user_id', $userId)
            ->orderByDesc($orderCol)
            ->first();

        if (!$row) {
            return null;
        }

        $rawDate = $this->pick($row, ['assessment_date', 'checkin_date', 'created_at']);

        return [
            'date' => $rawDate ? date('d M Y', strtotime((string) $rawDate)) : '-',
            'stress_level' => (int) $this->pick($row, ['stress_level', 'stress_score'], 0),
            'fatigue_level' => (int) $this->pick($row, ['fatigue_level', 'fatigue_score'], 0),
            'mood_score' => (int) $this->pick($row, ['mood_score', 'mood_level', 'mood_rating'], 0),
            'energy_level' => (int) $this->pick($row, ['energy_level', 'energy_score'], 0),
            'sleep_quality' => (int) $this->pick($row, ['sleep_quality', 'sleep_quality_score'], 0),
            'workload_perception' => (int) $this->pick($row, ['workload_perception', 'perceived_workload'], 0),
            'notes' => $this->pick($row, ['reflection_notes', 'notes', 'wellbeing_notes']),
        ];
    }

    /**
     * Ambil daftar rekomendasi terbaru milik user.
     */
    private function getRecommendations(int $userId, int $limit): Collection
    {
        $table = $this->resolveTable(['recommendations', 'balance_recommendations']);
        if (!$table) {
            return collect();
        }

        $orderCol = $this->resolveColumn($table, ['created_at', 'generated_at', 'recommendation_id']) ?? 'recommendation_id';

        return DB::table($table)
            ->where('user_id', $userId)
            ->orderByDesc($orderCol)
            ->limit($limit)
            ->get()
            ->map(function ($row) {
                $status = strtoupper((string) $this->pick($row, ['recommendation_status', 'status'], 'NEW'));

                return [
                    'id' => $this->pick($row, ['recommendation_id', 'id']),
                    'title' => $this->pick($row, ['recommendation_title', 'title'], 'Saran Keseimbangan'),
                    'message' => $this->pick($row, ['recommendation_text', 'message', 'description', 'action_suggestion'], '-'),
                    'source' => strtoupper((string) $this->pick($row, ['source_type', 'recommendation_source', 'generated_by'], 'RULE_ENGINE')),
                    'priority' => strtoupper((string) $this->pick($row, ['priority_level', 'priority'], 'MEDIUM')),
                    'status' => $status,
                    'is_completed' => in_array($status, ['APPLIED', 'COMPLETED', 'ACCEPTED', 'DISMISSED'], true),
                ];
            });
    }

    /**
     * Ambil notifikasi terbaru milik user.
     */
    private function getNotifications(int $userId, int $limit): Collection
    {
        $table = $this->resolveTable(['notifications', 'user_notifications']);
        if (!$table) {
            return collect();
        }

        $orderCol = $this->resolveColumn($table, ['scheduled_at', 'created_at', 'notification_id']) ?? 'notification_id';

        return DB::table($table)
            ->where('user_id', $userId)
            ->orderByDesc($orderCol)
            ->limit($limit)
            ->get()
            ->map(function ($row) {
                $status = strtoupper((string) $this->pick($row, ['notification_status', 'status'], 'UNREAD'));
                $isReadFlag = $this->pick($row, ['is_read']);
                $isRead = $isReadFlag !== null
                    ? (bool) $isReadFlag
                    : in_array($status, ['READ', 'DISMISSED', 'SENT_READ'], true);

                $createdRaw = $this->pick($row, ['created_at', 'scheduled_at', 'sent_at']);

                return [
                    'id' => $this->pick($row, ['notification_id', 'id']),
                    'title' => $this->pick($row, ['notification_title', 'title'], 'Notifikasi'),
                    'message' => $this->pick($row, ['notification_message', 'message', 'body'], '-'),
                    'type' => strtoupper((string) $this->pick($row, ['notification_type', 'type'], 'REMINDER')),
                    'is_read' => $isRead,
                    'time_formatted' => $createdRaw ? date('d M, H:i', strtotime((string) $createdRaw)) : '-',
                ];
            });
    }

    /**
     * Perbarui status rekomendasi (misal ditandai APPLIED / DISMISSED).
     */
    public function updateRecommendationStatus(User $user, int $recommendationId, string $targetStatus): bool
    {
        $table = $this->resolveTable(['recommendations', 'balance_recommendations']);
        if (!$table) {
            return false;
        }

        $pkCol = $this->resolveColumn($table, ['recommendation_id', 'id']);
        $statusCol = $this->resolveColumn($table, ['recommendation_status', 'status']);

        if (!$pkCol || !$statusCol) {
            return false;
        }

        $updateData = [$statusCol => $targetStatus];
        if ($actedCol = $this->resolveColumn($table, ['acted_at', 'responded_at', 'updated_at'])) {
            $updateData[$actedCol] = now();
        }

        return DB::table($table)
            ->where($pkCol, $recommendationId)
            ->where('user_id', $user->user_id)
            ->update($updateData) > 0;
    }

    /**
     * Tandai notifikasi sebagai sudah dibaca.
     */
    public function markNotificationRead(User $user, int $notificationId): bool
    {
        $table = $this->resolveTable(['notifications', 'user_notifications']);
        if (!$table) {
            return false;
        }

        $pkCol = $this->resolveColumn($table, ['notification_id', 'id']);
        if (!$pkCol) {
            return false;
        }

        $updateData = [];
        if ($isReadCol = $this->resolveColumn($table, ['is_read'])) {
            $updateData[$isReadCol] = true;
        }
        if ($statusCol = $this->resolveColumn($table, ['notification_status', 'status'])) {
            $updateData[$statusCol] = 'READ';
        }
        if ($readAtCol = $this->resolveColumn($table, ['read_at'])) {
            $updateData[$readAtCol] = now();
        }

        if (empty($updateData)) {
            return false;
        }

        return DB::table($table)
            ->where($pkCol, $notificationId)
            ->where('user_id', $user->user_id)
            ->update($updateData) > 0;
    }

    public static function formatMinutes(int $minutes): string
    {
        if ($minutes <= 0) {
            return '0m';
        }
        $hours = intdiv($minutes, 60);
        $rem = $minutes % 60;

        if ($hours > 0 && $rem > 0) {
            return "{$hours}j {$rem}m";
        }
        if ($hours > 0) {
            return "{$hours}j";
        }
        return "{$rem}m";
    }

    private function resolveTable(array $candidates): ?string
    {
        foreach ($candidates as $table) {
            if ($this->tableExists($table)) {
                return $table;
            }
        }
        return null;
    }

    private function tableExists(string $table): bool
    {
        try {
            return Schema::hasTable($table);
        } catch (\Throwable) {
            return false;
        }
    }

    private function resolveColumn(string $table, array $candidates): ?string
    {
        try {
            $columns = Schema::getColumnListing($table);
            foreach ($candidates as $col) {
                if (in_array($col, $columns, true)) {
                    return $col;
                }
            }
        } catch (\Throwable) {
            return null;
        }
        return null;
    }

    private function pick(object $row, array $candidates, mixed $default = null): mixed
    {
        foreach ($candidates as $col) {
            if (property_exists($row, $col) && $row->{$col} !== null) {
                return $row->{$col};
            }
        }
        return $default;
    }
}