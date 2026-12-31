<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AccountStatus;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Ringkasan akun saja. Administrator tidak mengakses konten akademik privat.
     */
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'totalUsers' => User::query()->where('role', Role::User)->count(),
            'totalAdmins' => User::query()->where('role', Role::Admin)->count(),
            'activeUsers' => User::query()->where('status', AccountStatus::Active)->count(),
            'suspendedUsers' => User::query()->where('status', AccountStatus::Suspended)->count(),
            'deactivatedUsers' => User::query()->where('status', AccountStatus::Deactivated)->count(),
            'recentUsers' => User::query()->latest()->limit(5)->get(),
        ]);
    }
}
