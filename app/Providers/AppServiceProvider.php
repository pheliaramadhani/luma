<?php

namespace App\Providers;

use App\Enums\AssignmentStatus;
use App\Models\Assignment;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Password::defaults(fn () => Password::min(10)->letters()->numbers());

        RateLimiter::for('register', function (Request $request) {
            return Limit::perMinute(5)
                ->by($request->ip())
                ->response(fn () => back()->withErrors([
                    'email' => 'Too many registration attempts. Please try again shortly.',
                ]));
        });

        View::composer('layouts.app', function ($view) {
            $user = auth()->user();
            $overdue = 0;

            if ($user !== null && ! $user->isAdmin()) {
                $overdue = Assignment::query()
                    ->whereHas('subject', fn ($query) => $query->where('user_id', $user->id))
                    ->where('status', '!=', AssignmentStatus::Completed)
                    ->where('deadline', '<', now())
                    ->count();
            }

            $view->with('navOverdueCount', $overdue);
        });
    }
}
