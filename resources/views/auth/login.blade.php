@extends('layouts.guest')

@section('title', 'Welcome')

@section('content')
    <div class="stack">

        <form method="POST" action="{{ route('login') }}" class="stack" novalidate>
            @csrf

            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="name@email.com">
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="••••••••">
            </div>

            <label class="checkbox">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                Remember me on this device
            </label>

            <button type="submit" class="btn btn-primary btn-block">Enter</button>
        </form>

        <p class="auth-footer">
            No account yet? <a href="{{ route('register') }}">Register as a user</a>
        </p>
        <p class="auth-footer" style="margin-top: 0.25rem;">
            <a href="{{ route('home') }}">Back to previous page</a>
        </p>
    </div>
@endsection
