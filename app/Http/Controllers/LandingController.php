<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        // Mengambil jumlah kategori & pengguna dari database untuk verifikasi koneksi
        $stats = [
            'categories_count' => DB::table('activity_categories')->where('is_active', true)->count(),
            'active_users' => DB::table('users')->where('account_status', 'ACTIVE')->count(),
        ];

        $categories = DB::table('activity_categories')
            ->where('is_active', true)
            ->orderBy('activity_domain')
            ->get()
            ->groupBy('activity_domain');

        return view('landing', compact('stats', 'categories'));
    }
}