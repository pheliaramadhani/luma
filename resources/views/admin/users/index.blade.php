@extends('layouts.app')

@section('title', 'Manage Users')

@section('content')
    <div class="page-head">
        <div>
            <h1>Manage Users</h1>
            <p class="muted">Search accounts, then change their status. You cannot change your own account status.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.users.index') }}" class="filters">
        <div class="field" style="flex: 2 1 240px;">
            <label for="q">Search name or email</label>
            <input id="q" name="q" type="text" value="{{ $search }}" placeholder="E.g. John or john@email.com">
        </div>

        <div class="field">
            <label for="role">Role</label>
            <select id="role" name="role">
                <option value="">All roles</option>
                @foreach ($roles as $roleOption)
                    <option value="{{ $roleOption->value }}" @selected($role === $roleOption->value)>{{ $roleOption->label() }}</option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">All statuses</option>
                @foreach ($statuses as $statusOption)
                    <option value="{{ $statusOption->value }}" @selected($status === $statusOption->value)>{{ $statusOption->label() }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary btn-sm">Apply</button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-ghost btn-sm">Reset</a>
    </form>

    @if ($users->isEmpty())
        <div class="empty">
            <strong>No matching accounts.</strong>
            <p class="muted" style="margin: 0.35rem 0 0;">Change the keyword or filter, then try again.</p>
        </div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Last login</th>
                        <th>Change status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>
                                {{ $user->name }}
                                @if ($user->is(auth()->user()))
                                    <span class="badge badge-accent">Your account</span>
                                @endif
                            </td>
                            <td class="muted">{{ $user->email }}</td>
                            <td>
                                <span class="badge {{ $user->isAdmin() ? 'badge-accent' : '' }}">{{ $user->role->label() }}</span>
                            </td>
                            <td>
                                <span class="badge {{ $user->status->value === 'active' ? 'badge-success' : ($user->status->value === 'suspended' ? 'badge-warning' : 'badge-danger') }}">
                                    {{ $user->status->label() }}
                                </span>
                            </td>
                            <td class="muted">
                                {{ $user->last_login_at?->translatedFormat('d M Y, H:i') ?? 'Never' }}
                            </td>
                            <td>
                                @if ($user->is(auth()->user()))
                                    <span class="muted" style="font-size: 0.8rem;">Cannot be changed</span>
                                @else
                                    <form method="POST" action="{{ route('admin.users.status', $user) }}" style="display: flex; gap: 0.4rem; align-items: center;">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" aria-label="Status for {{ $user->name }}" style="padding: 0.35rem 0.5rem; font-size: 0.8rem;">
                                            @foreach ($statuses as $statusOption)
                                                <option value="{{ $statusOption->value }}" @selected($user->status->value === $statusOption->value)>{{ $statusOption->label() }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-ghost btn-sm">Save</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $users->links() }}
    @endif
@endsection
