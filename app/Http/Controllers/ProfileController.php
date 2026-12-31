<?php

namespace App\Http\Controllers;

use App\Http\Requests\PasswordUpdateRequest;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Halaman "Profile & Security" untuk kedua peran.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Perbarui nama dan email. Role/status tidak termasuk dalam masukan.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated())->save();

        return redirect()
            ->route('profile.edit')
            ->with('status', 'Profile updated successfully.');
    }

    /**
     * Ganti kata sandi setelah memverifikasi kata sandi saat ini.
     */
    public function updatePassword(PasswordUpdateRequest $request): RedirectResponse
    {
        $request->user()->forceFill([
            'password' => $request->validated('password'),
        ])->save();

        $request->session()->regenerate();

        return redirect()
            ->route('profile.edit')
            ->with('status', 'Password updated successfully.');
    }
}
