@extends('layouts.guest')

@section('title', 'Register')

@section('content')
    <div class="stack">
        <div>
            <h1>Create LUMA account</h1>
            <p class="muted">Public registration always creates a regular user account. Administrator access is created only by the owner through the terminal.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="stack" novalidate>
            @csrf

            <div class="field">
                <label for="name">Full name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Your name">
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" placeholder="name@email.com">
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required autocomplete="new-password" placeholder="At least 10 characters, letters and numbers">
            </div>

            <div class="field">
                <label for="password_confirmation">Repeat password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="Repeat password">
            </div>

            <button type="submit" class="btn btn-primary btn-block">Register</button>
        </form>

        <p class="auth-footer">
            Already have an account? <a href="{{ route('login') }}">Login</a>
        </p>
    </div>
@endsection
