<?php

namespace App\Http\Controllers;

use App\Http\Requests\PasswordUpdateRequest;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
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
    public function update(ProfileUpdateRequest $request): RedirectResponse|JsonResponse
    {
        $request->user()->fill($request->validated())->save();

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'Profile updated successfully.',
                'user' => [
                    'name' => $request->user()->name,
                    'email' => $request->user()->email,
                ],
            ]);
        }

        return redirect()
            ->route('profile.edit')
            ->with('status', 'Profile updated successfully.');
    }

    /**
     * Unggah atau ganti foto profil.
     */
    public function updateAvatar(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $user = $request->user();

        if ($user->avatar_path) {
            Storage::disk('public')->delete($user->avatar_path);
        }

        $path = $request->file('avatar')->store('avatars', 'public');

        $user->forceFill(['avatar_path' => $path])->save();

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'Profile picture updated successfully.',
                'avatar_url' => $user->avatarUrl(),
            ]);
        }

        return redirect()
            ->route('profile.edit')
            ->with('status', 'Profile picture updated successfully.');
    }

    /**
     * Hapus foto profil.
     */
    public function destroyAvatar(Request $request): RedirectResponse|JsonResponse
    {
        $user = $request->user();

        if ($user->avatar_path) {
            Storage::disk('public')->delete($user->avatar_path);
            $user->forceFill(['avatar_path' => null])->save();
        }

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'Profile picture removed successfully.',
                'avatar_url' => null,
            ]);
        }

        return redirect()
            ->route('profile.edit')
            ->with('status', 'Profile picture removed successfully.');
    }

    /**
     * Ganti kata sandi setelah memverifikasi kata sandi saat ini.
     */
    public function updatePassword(PasswordUpdateRequest $request): RedirectResponse|JsonResponse
    {
        $request->user()->forceFill([
            'password' => $request->validated('password'),
        ])->save();

        $request->session()->regenerate();

        if ($request->expectsJson()) {
            return response()->json(['status' => 'Password updated successfully.']);
        }

        return redirect()
            ->route('profile.edit')
            ->with('status', 'Password updated successfully.');
    }
}