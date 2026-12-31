<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AccountStatus;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateUserStatusRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Register akun dengan pencarian dan penyaringan sederhana.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $status = (string) $request->query('status');
        $role = (string) $request->query('role');

        $users = User::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->when(in_array($status, AccountStatus::values(), true), fn ($query) => $query->where('status', $status))
            ->when(in_array($role, Role::values(), true), fn ($query) => $query->where('role', $role))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'search' => $search,
            'status' => $status,
            'role' => $role,
            'statuses' => AccountStatus::cases(),
            'roles' => Role::cases(),
        ]);
    }

    /**
     * Change status akun. Administrator tidak dapat mengubah statusnya sendiri.
     */
    public function updateStatus(UpdateUserStatusRequest $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return back()->with('error', 'You cannot change your own account status.');
        }

        $status = AccountStatus::from($request->validated('status'));

        $user->forceFill(['status' => $status])->save();

        if (! $status->isActive()) {
            // Putuskan sesi aktif milik akun tersebut agar pembatasan langsung berlaku.
            DB::table('sessions')->where('user_id', $user->id)->delete();
        }

        return back()->with('status', "Account status for {$user->name} changed to {$status->label()}.");
    }
}
