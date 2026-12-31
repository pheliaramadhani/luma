@extends('layouts.app')

@section('title', 'Profile & Security')

@section('content')
    <div class="page-head">
        <div>
            <h1>Profile &amp; Security</h1>
            <p class="muted">Manage your account identity and password.</p>
        </div>
        <span class="badge {{ $user->isAdmin() ? 'badge-accent' : '' }}">{{ $user->role->label() }}</span>
    </div>

    <div class="grid grid-2" style="align-items: start;">
        <div class="card">
            <h2>Account information</h2>
            <p class="muted" style="font-size: 0.85rem;">
                Role and status can only be changed through the system, not from this form.
            </p>

            <form method="POST" action="{{ route('profile.update') }}" class="stack" novalidate>
                @csrf
                @method('PATCH')

                <div class="field">
                    <label for="name">Full name</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autocomplete="name">
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username">
                </div>

                <div class="field">
                    <label>Account status</label>
                    <div>
                        <span class="badge {{ $user->status->value === 'active' ? 'badge-success' : ($user->status->value === 'suspended' ? 'badge-warning' : 'badge-danger') }}">
                            {{ $user->status->label() }}
                        </span>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Save profile</button>
            </form>
        </div>

        <div class="card">
            <h2>Change password</h2>
            <p class="muted" style="font-size: 0.85rem;">Use at least 10 characters with letters and numbers.</p>

            <form method="POST" action="{{ route('profile.password') }}" class="stack" novalidate>
                @csrf
                @method('PUT')

                <div class="field">
                    <label for="current_password">Current password</label>
                    <input id="current_password" name="current_password" type="password" required autocomplete="current-password">
                </div>

                <div class="field">
                    <label for="password">New password</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password">
                </div>

                <div class="field">
                    <label for="password_confirmation">Repeat new password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
                </div>

                <button type="submit" class="btn btn-ghost">Update password</button>
            </form>
        </div>
    </div>
@endsection
