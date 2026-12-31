<?php

namespace App\Http\Controllers\Auth;

use App\Enums\AccountStatus;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Tampilkan formulir pendaftaran publik.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Pendaftaran publik selalu membuat akun berperan "user" dan berstatus aktif.
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        $user = new User($request->safe()->only(['name', 'email', 'password']));
        $user->role = Role::User;
        $user->status = AccountStatus::Active;
        $user->save();

        event(new Registered($user));

        Auth::login($user);

        $request->session()->regenerate();
        $user->markLoggedIn();

        return redirect()
            ->route('dashboard')
            ->with('status', 'LUMA account created successfully. Welcome, '.$user->name.'.');
    }
}
