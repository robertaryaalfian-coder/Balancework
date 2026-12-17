<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Pastikan status akun ACTIVE
        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password_hash)) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])
                ->onlyInput('email');
        }

        if ($user->account_status !== 'ACTIVE') {
            return back()
                ->withErrors(['email' => 'Akun Anda berstatus ' . $user->account_status . '. Hubungi administrator.'])
                ->onlyInput('email');
        }

        Auth::login($user);
        $request->session()->regenerate();

        // Jika profil belum diisi, arahkan ke halaman onboarding
        if (!$user->profile) {
            return redirect()->route('profile.onboarding');
        }

        return redirect()->intended(route('dashboard'));
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'user_type' => ['required', 'in:PROFESSIONAL,STUDENT'],
            'timezone' => ['nullable', 'string', 'max:60'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'password_hash' => Hash::make($validated['password']),
            'user_type' => $validated['user_type'],
            'account_status' => 'ACTIVE',
            'timezone' => $validated['timezone'] ?? 'Asia/Jakarta',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('profile.onboarding')
            ->with('success', 'Akun berhasil dibuat! Lengkapi profil keseimbangan Anda di bawah ini.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing')->with('success', 'Anda telah keluar dari sesi.');
    }
}