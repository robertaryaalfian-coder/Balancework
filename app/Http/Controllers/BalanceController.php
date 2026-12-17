<?php

namespace App\Http\Controllers;

use App\Services\BalanceCalculationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BalanceController extends Controller
{
    public function __construct(
        private readonly BalanceCalculationService $calculationService
    ) {}

    public function calculate(Request $request): RedirectResponse
    {
        $date = $request->input('date', now()->toDateString());
        $snapshot = $this->calculationService->calculateDailySnapshot(Auth::user(), $date);

        return back()->with(
            'success',
            "Balance Snapshot berhasil diperbarui! Skor Life Balance: {$snapshot->life_balance_score}/100 (Risk Level: {$snapshot->risk_level})."
        );
    }
}