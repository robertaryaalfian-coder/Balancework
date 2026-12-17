<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityCategory;
use App\Models\ActivityLog;
use App\Models\Goal;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $selectedDate = $request->input('date', now()->toDateString());

        // Ambil kategori aktif sesuai segmen user (beserta custom_label jika ada)
        $preferences = $user->categoryPreferences()->where('is_enabled', true)->get()->keyBy('category_id');
        $categories = ActivityCategory::where('is_active', true)
            ->whereIn('applicable_to', ['ALL', $user->user_type])
            ->orderBy('activity_domain')
            ->get()
            ->map(function ($cat) use ($preferences) {
                $pref = $preferences->get($cat->category_id);
                $cat->display_name = ($pref && $pref->custom_label) ? $pref->custom_label : $cat->category_name;
                return $cat;
            });

        $goals = Goal::where('user_id', $user->user_id)
            ->whereIn('goal_status', ['NOT_STARTED', 'IN_PROGRESS'])
            ->orderBy('goal_title')
            ->get();

        // Daftar aktivitas pada tanggal terpilih
        $activities = Activity::with(['category', 'goal'])
            ->where('user_id', $user->user_id)
            ->whereDate('activity_date', $selectedDate)
            ->orderByRaw("CASE WHEN start_time IS NULL THEN 1 ELSE 0 END, start_time ASC")
            ->orderByDesc('activity_id')
            ->get();

        // Cek apakah ada sesi fokus yang sedang berjalan (ended_at IS NULL)
        $activeLog = ActivityLog::with('activity')
            ->where('user_id', $user->user_id)
            ->whereNull('ended_at')
            ->latest('started_at')
            ->first();

        // Riwayat log fokus terbaru
        $recentLogs = ActivityLog::with('activity')
            ->where('user_id', $user->user_id)
            ->whereNotNull('ended_at')
            ->orderByDesc('started_at')
            ->limit(10)
            ->get();

        return view('activities.index', compact(
            'selectedDate',
            'categories',
            'goals',
            'activities',
            'activeLog',
            'recentLogs'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'activity_title' => ['required', 'string', 'max:180'],
            'category_id' => ['required', 'integer', 'exists:activity_categories,category_id'],
            'goal_id' => ['nullable', 'integer', 'exists:goals,goal_id'],
            'activity_date' => ['required', 'date'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i'],
            'estimated_duration_minutes' => ['nullable', 'integer', 'min:5', 'max:1440'],
            'priority' => ['required', 'in:LOW,MEDIUM,HIGH,URGENT'],
            'energy_required' => ['required', 'in:LOW,MEDIUM,HIGH'],
            'activity_status' => ['required', 'in:PLANNED,IN_PROGRESS,COMPLETED,CANCELLED,POSTPONED'],
            'activity_description' => ['nullable', 'string', 'max:1000'],
        ]);

        // Hitung estimasi otomatis dari start_time dan end_time
        $estimated = $validated['estimated_duration_minutes'] ?? null;
        if (!empty($validated['start_time']) && !empty($validated['end_time'])) {
            $start = Carbon::createFromFormat('H:i', $validated['start_time']);
            $end = Carbon::createFromFormat('H:i', $validated['end_time']);
            if ($end->lessThanOrEqualTo($start)) {
                $end->addDay();
            }
            if ($estimated === null) {
                $estimated = $start->diffInMinutes($end);
            }
        }

        Activity::create([
            'user_id' => Auth::id(),
            'category_id' => $validated['category_id'],
            'goal_id' => $validated['goal_id'] ?? null,
            'activity_title' => $validated['activity_title'],
            'activity_description' => $validated['activity_description'] ?? null,
            'activity_date' => $validated['activity_date'],
            'start_time' => !empty($validated['start_time']) ? $validated['start_time'] . ':00' : null,
            'end_time' => !empty($validated['end_time']) ? $validated['end_time'] . ':00' : null,
            'estimated_duration_minutes' => $estimated,
            'actual_duration_minutes' => $validated['activity_status'] === 'COMPLETED' ? $estimated : null,
            'priority' => $validated['priority'],
            'energy_required' => $validated['energy_required'],
            'activity_status' => $validated['activity_status'],
            'source_type' => 'MANUAL',
        ]);

        return redirect()
            ->route('activities.index', ['date' => $validated['activity_date']])
            ->with('success', 'Aktivitas berhasil ditambahkan.');
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'activity_status' => ['required', 'in:PLANNED,IN_PROGRESS,COMPLETED,CANCELLED,POSTPONED'],
        ]);

        $activity = Activity::where('user_id', Auth::id())->findOrFail($id);
        $updateData = ['activity_status' => $validated['activity_status']];

        if ($validated['activity_status'] === 'COMPLETED' && !$activity->actual_duration_minutes) {
            $updateData['actual_duration_minutes'] = $activity->estimated_duration_minutes ?? 30;
        }

        $activity->update($updateData);

        return back()->with('success', 'Status aktivitas diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        Activity::where('user_id', Auth::id())->findOrFail($id)->delete();

        return back()->with('success', 'Aktivitas berhasil dihapus.');
    }

    /**
     * Memulai Live Focus Timer untuk aktivitas tertentu atau sesi fokus umum.
     */
    public function startFocus(Request $request): RedirectResponse
    {
        $userId = Auth::id();

        // Cegah double active timer
        $existing = ActivityLog::where('user_id', $userId)->whereNull('ended_at')->first();
        if ($existing) {
            return back()->withErrors(['focus' => 'Masih ada sesi fokus yang sedang berjalan. Selesaikan terlebih dahulu.']);
        }

        $activityId = $request->input('activity_id');
        if ($activityId) {
            $activity = Activity::where('user_id', $userId)->findOrFail($activityId);
            if ($activity->activity_status === 'PLANNED') {
                $activity->update(['activity_status' => 'IN_PROGRESS']);
            }
        }

        ActivityLog::create([
            'user_id' => $userId,
            'activity_id' => $activityId ?: null,
            'log_date' => now()->toDateString(),
            'started_at' => now(),
            'interruption_count' => 0,
        ]);

        return back()->with('success', 'Sesi fokus dimulai! Selamat bekerja/belajar.');
    }

    /**
     * Mengakhiri Live Focus Timer dan menyimpan rating fokus + interupsi.
     */
    public function stopFocus(Request $request, int $logId): RedirectResponse
    {
        $validated = $request->validate([
            'focus_rating' => ['required', 'integer', 'min:1', 'max:5'],
            'interruption_count' => ['required', 'integer', 'min:0', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
            'mark_activity_completed' => ['nullable', 'boolean'],
        ]);

        $log = ActivityLog::where('user_id', Auth::id())
            ->whereNull('ended_at')
            ->findOrFail($logId);

        $endedAt = now();
        $duration = max(1, (int) $log->started_at->diffInMinutes($endedAt));

        DB::transaction(function () use ($log, $endedAt, $duration, $validated) {
            $log->update([
                'ended_at' => $endedAt,
                'duration_minutes' => $duration,
                'focus_rating' => $validated['focus_rating'],
                'interruption_count' => $validated['interruption_count'],
                'notes' => $validated['notes'] ?? null,
            ]);

            if ($log->activity_id) {
                $activity = Activity::find($log->activity_id);
                if ($activity) {
                    $newActual = ($activity->actual_duration_minutes ?? 0) + $duration;
                    $activityUpdate = ['actual_duration_minutes' => $newActual];
                    if (!empty($validated['mark_activity_completed'])) {
                        $activityUpdate['activity_status'] = 'COMPLETED';
                    }
                    $activity->update($activityUpdate);
                }
            }
        });

        return back()->with('success', "Sesi fokus selesai ({$duration} menit) dan berhasil dicatat!");
    }
}