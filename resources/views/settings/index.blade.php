@extends('layouts.app')

@section('title', 'Settings')

@section('content')
    <div class="page-head">
        <div>
            <h1>Settings</h1>
            <p class="muted">Account, study data, security, and app preferences.</p>
        </div>
        <a class="btn btn-ghost" href="{{ route('profile.edit') }}">Profile &amp; Security</a>
    </div>

    <div class="grid grid-2" style="align-items: start; gap: 1.25rem;">
        <div class="card">
            <h2>Account</h2>
            <p class="muted" style="font-size: 0.85rem;">Your identity and security settings.</p>

            <div class="stack" style="margin-top: 0.75rem;">
                <div>
                    <small class="muted" style="display: block;">Name</small>
                    <strong>{{ $user->name }}</strong>
                </div>
                <div>
                    <small class="muted" style="display: block;">Email</small>
                    <strong>{{ $user->email }}</strong>
                </div>
                <div>
                    <small class="muted" style="display: block;">Role</small>
                    <strong>{{ $user->role->label() }}</strong>
                </div>
            </div>

            <div class="actions" style="margin-top: 1rem;">
                <a class="btn btn-primary btn-sm" href="{{ route('profile.edit') }}">Open profile</a>
            </div>
        </div>

        <div class="card">
            <h2>Study overview</h2>
            <p class="muted" style="font-size: 0.85rem;">Current counts across your workspace.</p>

            <div class="grid grid-2" style="margin-top: 0.75rem; gap: 0.75rem;">
                <div class="card" style="padding: 0.85rem;">
                    <small class="muted">Subjects</small>
                    <strong style="display: block; font-size: 1.4rem;">{{ $stats['subjects'] }}</strong>
                </div>
                <div class="card" style="padding: 0.85rem;">
                    <small class="muted">Topics</small>
                    <strong style="display: block; font-size: 1.4rem;">{{ $stats['topics'] }}</strong>
                </div>
                <div class="card" style="padding: 0.85rem;">
                    <small class="muted">Assignments</small>
                    <strong style="display: block; font-size: 1.4rem;">{{ $stats['assignments'] }}</strong>
                    <small class="muted">{{ $stats['assignments_open'] }} open · {{ $stats['assignments_overdue'] }} overdue</small>
                </div>
                <div class="card" style="padding: 0.85rem;">
                    <small class="muted">Materials</small>
                    <strong style="display: block; font-size: 1.4rem;">{{ $stats['materials'] }}</strong>
                    <small class="muted">{{ $stats['notes'] }} notes</small>
                </div>
                <div class="card" style="padding: 0.85rem;">
                    <small class="muted">Study plans</small>
                    <strong style="display: block; font-size: 1.4rem;">{{ $stats['plans'] }}</strong>
                </div>
            </div>

            <div class="actions" style="margin-top: 1rem;">
                <a class="btn btn-ghost btn-sm" href="{{ route('subjects.index') }}">Subjects</a>
                <a class="btn btn-ghost btn-sm" href="{{ route('materials.index') }}">Materials</a>
                <a class="btn btn-ghost btn-sm" href="{{ route('planner.index') }}">Planner</a>
                <a class="btn btn-ghost btn-sm" href="{{ route('progress.index') }}">Progress</a>
            </div>
        </div>

        <div class="card">
            <h2>Appearance</h2>
            <p class="muted" style="font-size: 0.85rem;">Theme and study display preferences.</p>
            <form method="POST" action="{{ route('settings.update') }}" class="stack" style="margin-top: 0.75rem;">
                @csrf
                @method('PATCH')
                <div class="field">
                    <label for="page-theme">Theme</label>
                    <select id="page-theme" name="theme">
                        <option value="system" @selected($user->theme === 'system')>System</option>
                        <option value="dark" @selected(in_array($user->theme, ['dark', 'dusk']))>Dark</option>
                        <option value="light" @selected(in_array($user->theme, ['light', 'ivory']))>Light</option>
                    </select>
                </div>
                <div class="field">
                    <label for="page-week-starts-on">Week starts on</label>
                    <select id="page-week-starts-on" name="week_starts_on">
                        <option value="monday" @selected($user->week_starts_on === 'monday')>Monday</option>
                        <option value="sunday" @selected($user->week_starts_on === 'sunday')>Sunday</option>
                    </select>
                </div>
                <div class="field">
                    <label for="page-time-format">Time format</label>
                    <select id="page-time-format" name="time_format">
                        <option value="24h" @selected($user->time_format === '24h')>24-hour</option>
                        <option value="12h" @selected($user->time_format === '12h')>12-hour</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary btn-sm">Save changes</button>
            </form>
        </div>

        <div class="card">
            <h2>Security</h2>
            <p class="muted" style="font-size: 0.85rem;">Manage active sessions and account access.</p>

            <form method="POST" action="{{ route('settings.logout_other_devices') }}" class="stack" style="margin-top: 0.75rem;">
                @csrf
                <div class="field">
                    <label for="logout-password">Current password</label>
                    <input id="logout-password" name="password" type="password" required autocomplete="current-password">
                    @error('password') <small style="color: var(--luma-danger);">{{ $message }}</small> @enderror
                </div>
                <button type="submit" class="btn btn-ghost btn-sm">Sign out other devices</button>
            </form>

            <div style="margin-top: 1.25rem; padding-top: 1rem; border-top: 1px solid var(--luma-border);">
                <h3 style="margin: 0 0 0.35rem;">Delete account</h3>
                <p class="muted" style="font-size: 0.85rem;">This permanently removes your account and all study data.</p>
                <form method="POST" action="{{ route('settings.destroy') }}" data-confirm="Delete your account and all study data permanently?" style="margin-top: 0.75rem;">
                    @csrf
                    @method('DELETE')
                    <div class="field">
                        <label for="delete-password">Current password</label>
                        <input id="delete-password" name="password" type="password" required autocomplete="current-password">
                    </div>
                    <button type="submit" class="btn btn-danger btn-sm">Delete account</button>
                </form>
            </div>
        </div>
    </div>
@endsection