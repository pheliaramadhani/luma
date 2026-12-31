@extends('layouts.app')

@section('title', 'Settings')

@section('content')
    <div class="page-head">
        <div>
            <h1>Settings</h1>
            <p class="muted">Display preferences and account settings.</p>
        </div>
        <a class="btn btn-ghost" href="{{ route('profile.edit') }}">Profile &amp; Security</a>
    </div>

    <div class="grid grid-2" style="align-items: start;">
        <div class="card">
            <h2>Appearance</h2>
            <p class="muted" style="font-size: 0.85rem;">Choose a theme that is comfortable for your eyes. This choice is stored on this device.</p>

            <div class="stack" style="margin-top: 0.75rem;">
                <label class="checkbox">
                    <input type="radio" name="luma-theme-choice" value="dusk" @checked(true)>
                    Dark theme (Dusk)
                </label>
                <label class="checkbox">
                    <input type="radio" name="luma-theme-choice" value="ivory">
                    Light theme (Ivory)
                </label>
            </div>
        </div>

        <div class="card">
            <h2>Account</h2>
            <p class="muted" style="font-size: 0.85rem;">Manage your identity and password through the profile page.</p>

            <div class="stack" style="margin-top: 0.75rem;">
                <div>
                    <small class="muted" style="display: block;">Name</small>
                    <strong>{{ $user->name }}</strong>
                </div>
                <div>
                    <small class="muted" style="display: block;">Email</small>
                    <strong>{{ $user->email }}</strong>
                </div>
            </div>

            <div class="actions" style="margin-top: 1rem;">
                <a class="btn btn-primary" href="{{ route('profile.edit') }}">Open profile</a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            var root = document.documentElement;
            var radios = document.querySelectorAll('input[name="luma-theme-choice"]');
            if (!radios.length) { return; }
            var current = root.getAttribute('data-theme') === 'ivory' ? 'ivory' : 'dusk';
            radios.forEach(function (radio) {
                radio.checked = radio.value === current;
                radio.addEventListener('change', function () {
                    if (!radio.checked) { return; }
                    root.setAttribute('data-theme', radio.value);
                    try { localStorage.setItem('luma-theme', radio.value); } catch (e) {}
                });
            });
        })();
    </script>
@endpush
