<?php

namespace App\Http\Controllers;

use App\Models\RestSession;
use App\Models\WellbeingAssessment;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class WellbeingController extends Controller
{
    public function index(): View
    {
        $userId = Auth::id();
        $today = now()->toDateString();

        // Ambil check-in hari ini jika sudah ada
        $todayAssessment = WellbeingAssessment::where('user_id', $userId)
            ->whereDate('assessment_date', $today)
            ->first();

        // Riwayat 7 assessment terakhir
        $recentAssessments = WellbeingAssessment::where('user_id', $userId)
            ->orderByDesc('assessment_date')
            ->limit(7)
            ->get();

        // Riwayat 12 sesi istirahat terakhir
        $restSessions = RestSession::where('user_id', $userId)
            ->orderByDesc('started_at')
            ->limit(12)
            ->get();

        $todayRestMinutes = RestSession::where('user_id', $userId)
            ->whereDate('session_date', $today)
            ->sum('duration_minutes');

        return view('wellbeing.index', compact(
            'today',
            'todayAssessment',
            'recentAssessments',
            'restSessions',
            'todayRestMinutes'
        ));
    }

    public function storeAssessment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'assessment_date' => ['required', 'date'],
            'stress_level' => ['required', 'integer', 'min:1', 'max:5'],
            'fatigue_level' => ['required', 'integer', 'min:1', 'max:5'],
            'mood_level' => ['required', 'integer', 'min:1', 'max:5'],
            'energy_level' => ['required', 'integer', 'min:1', 'max:5'],
            'sleep_quality' => ['required', 'integer', 'min:1', 'max:5'],
            'perceived_workload' => ['required', 'integer', 'min:1', 'max:5'],
            'assessment_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        // Gunakan updateOrCreate karena tabel memiliki UNIQUE KEY (user_id, assessment_date)
        WellbeingAssessment::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'assessment_date' => $validated['assessment_date'],
            ],
            [
                'stress_level' => $validated['stress_level'],
                'fatigue_level' => $validated['fatigue_level'],
                'mood_level' => $validated['mood_level'],
                'energy_level' => $validated['energy_level'],
                'sleep_quality' => $validated['sleep_quality'],
                'perceived_workload' => $validated['perceived_workload'],
                'assessment_notes' => $validated['assessment_notes'] ?? null,
            ]
        );

        return back()->with('success', 'Evaluasi kesejahteraan harian berhasil disimpan!');
    }

    public function storeRestSession(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'rest_type' => ['required', 'in:SHORT_BREAK,MEAL,EXERCISE,MINDFULNESS,SLEEP,PERSONAL_TIME,OTHER'],
            'session_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'duration_minutes' => ['required', 'integer', 'min:5', 'max:960'],
            'quality_rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $startedAt = Carbon::parse($validated['session_date'] . ' ' . $validated['start_time'] . ':00');
        $endedAt = (clone $startedAt)->addMinutes((int) $validated['duration_minutes']);

        RestSession::create([
            'user_id' => Auth::id(),
            'rest_type' => $validated['rest_type'],
            'session_date' => $validated['session_date'],
            'started_at' => $startedAt,
            'ended_at' => $endedAt,
            'duration_minutes' => $validated['duration_minutes'],
            'quality_rating' => $validated['quality_rating'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', 'Sesi istirahat / pemulihan berhasil dicatat.');
    }

    public function destroyRestSession(int $id): RedirectResponse
    {
        RestSession::where('user_id', Auth::id())->findOrFail($id)->delete();

        return back()->with('success', 'Catatan sesi istirahat dihapus.');
    }
}