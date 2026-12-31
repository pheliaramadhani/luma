<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Membatasi area administrator hanya untuk akun berperan admin.
 */
class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || ! $user->isAdmin()) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Halaman tersebut hanya dapat diakses administrator.');
        }

        return $next($request);
    }
}
