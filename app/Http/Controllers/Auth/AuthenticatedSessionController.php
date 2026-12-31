<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Tampilkan halaman masuk bersama untuk admin dan pengguna.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Proses masuk lalu arahkan sesuai peran yang tersimpan di basis data.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = $request->user();
        $user->markLoggedIn();

        return redirect()
            ->intended(route($user->dashboardRoute()))
            ->with('status', 'Welcome back, '.$user->name.'.');
    }

    /**
     * Logout dari sesi aktif.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('status', 'You have logged out of LUMA.');
    }
}
