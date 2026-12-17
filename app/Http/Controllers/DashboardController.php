<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardService $dashboardService
    ) {}

    public function index(Request $request): View
    {
        $limit = (int) $request->integer('range', 14);
        if (!in_array($limit, [7, 14, 30, 90], true)) {
            $limit = 14;
        }

        $data = $this->dashboardService->getDashboardData(Auth::user(), $limit);

        return view('dashboard', $data);
    }

    public function updateRecommendation(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:ACCEPTED,APPLIED,DISMISSED,COMPLETED'],
        ]);

        $mappedStatus = $validated['status'] === 'APPLIED' ? 'ACCEPTED' : $validated['status'];

        $this->dashboardService->updateRecommendationStatus(
            Auth::user(),
            $id,
            $mappedStatus
        );

        return back()->with('success', 'Status rekomendasi berhasil diperbarui.');
    }

    public function markNotificationRead(int $id): RedirectResponse
    {
        $this->dashboardService->markNotificationRead(Auth::user(), $id);

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }
}