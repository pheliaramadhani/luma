<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Membatasi area pengguna biasa. Administrator diarahkan ke dashboardnya sendiri
 * agar tidak pernah melihat ruang kerja akademik pengguna.
 */
class EnsureUserHasUserRole
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || ! $user->isUser()) {
            return redirect()
                ->route('admin.dashboard')
                ->with('error', 'User area is not available for administrator accounts.');
        }

        return $next($request);
    }
}
