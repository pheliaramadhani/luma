@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="page-head">
        <div>
            <h1>Administrator Dashboard</h1>
            <p class="muted">LUMA account summary. Administrators do not have access to users' private academic content.</p>
        </div>
        <a class="btn btn-ghost" href="{{ route('admin.users.index') }}">Manage users</a>
    </div>

    <div class="grid grid-5" style="margin-bottom: 1.25rem;">
        <div class="stat"><span>Users</span><strong>{{ $totalUsers }}</strong></div>
        <div class="stat"><span>Administrator</span><strong>{{ $totalAdmins }}</strong></div>
        <div class="stat"><span>Active</span><strong>{{ $activeUsers }}</strong></div>
        <div class="stat"><span>Suspended</span><strong>{{ $suspendedUsers }}</strong></div>
        <div class="stat"><span>Deactivated</span><strong>{{ $deactivatedUsers }}</strong></div>
    </div>

    <div class="card">
        <h2>Recent accounts</h2>

        @if ($recentUsers->isEmpty())
            <div class="empty">No registered accounts.</div>
        @else
            <div class="table-wrap" style="margin-top: 0.75rem;">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Registered</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentUsers as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td class="muted">{{ $user->email }}</td>
                                <td><span class="badge {{ $user->isAdmin() ? 'badge-accent' : '' }}">{{ $user->role->label() }}</span></td>
                                <td>
                                    <span class="badge {{ $user->status->value === 'active' ? 'badge-success' : ($user->status->value === 'suspended' ? 'badge-warning' : 'badge-danger') }}">
                                        {{ $user->status->label() }}
                                    </span>
                                </td>
                                <td class="muted">{{ $user->created_at?->translatedFormat('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
