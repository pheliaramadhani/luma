<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 · {{ config('app.name', 'LUMA') }}</title>
    <x-ui-styles />
</head>
<body>
    <div class="auth-shell">
        <div class="auth-card" style="text-align: center;">
            <div class="auth-brand">
                <strong>LUMA</strong>
                <small>Access denied</small>
            </div>

            <h1>403</h1>
            <p class="muted">You do not have permission to open this page.</p>

            <a class="btn btn-ghost btn-block" href="{{ route('home') }}">Back to home</a>
        </div>
    </div>
</body>
</html>
