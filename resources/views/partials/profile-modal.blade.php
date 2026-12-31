<div class="modal-backdrop" id="profile-modal" role="presentation" hidden>
    <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="profile-modal-title" style="width: min(560px, 100%); max-height: 90vh; overflow: auto;">
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; margin-bottom: 1rem;">
            <h2 class="modal-title" id="profile-modal-title" style="margin: 0;">Profile &amp; Account</h2>
            <button type="button" class="icon-btn" data-modal-close aria-label="Close profile modal">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="stack">
            <div class="card" style="padding: 0.9rem;">
                <h3 style="margin: 0 0 0.5rem;">Profile picture</h3>
                <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
                    <span class="avatar" id="profile-avatar-preview" style="width: 56px; height: 56px; font-size: 1.1rem; overflow: hidden;">
                        @if ($navUser->avatarUrl())
                            <img src="{{ $navUser->avatarUrl() }}" alt="Profile picture" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            {{ mb_strtoupper(mb_substr($navUser->name, 0, 1)) }}
                        @endif
                    </span>
                    <div class="actions">
                        <form method="POST" action="{{ route('profile.avatar.store') }}" enctype="multipart/form-data" data-ajax="profile-avatar">
                            @csrf
                            <input type="file" name="avatar" accept="image/*" class="file-picker-input" id="profile-avatar-input">
                            <label for="profile-avatar-input" class="btn btn-ghost btn-sm file-picker-button">Choose image</label>
                            <button type="submit" class="btn btn-primary btn-sm">Upload</button>
                        </form>
                        @if ($navUser->avatar_path)
                            <form method="POST" action="{{ route('profile.avatar.destroy') }}" data-confirm="Remove profile picture?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-ghost btn-sm">Remove</button>
                            </form>
                        @endif
                    </div>
                </div>
                <small class="muted" style="display: block; margin-top: 0.5rem;">JPG, PNG, or WebP. Max 2 MB. Files are stored locally and may be removed on redeploy.</small>
            </div>

            <div class="card" style="padding: 0.9rem;">
                <h3 style="margin: 0 0 0.5rem;">Account information</h3>
                <form method="POST" action="{{ route('profile.update') }}" class="stack" data-ajax="profile-update">
                    @csrf
                    @method('PATCH')
                    <div class="field">
                        <label for="profile-name">Full name</label>
                        <input id="profile-name" name="name" type="text" value="{{ old('name', $navUser->name) }}" required autocomplete="name">
                    </div>
                    <div class="field">
                        <label for="profile-email">Email</label>
                        <input id="profile-email" name="email" type="email" value="{{ old('email', $navUser->email) }}" required autocomplete="username">
                    </div>
                    <div class="field">
                        <label>Account created</label>
                        <div><strong>{{ $navUser->created_at?->format('d M Y') }}</strong></div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Save profile</button>
                </form>
            </div>

            <div class="card" style="padding: 0.9rem;">
                <h3 style="margin: 0 0 0.5rem;">Change password</h3>
                <form method="POST" action="{{ route('profile.password') }}" class="stack" data-ajax="profile-password">
                    @csrf
                    @method('PUT')
                    <div class="field">
                        <label for="profile-current-password">Current password</label>
                        <input id="profile-current-password" name="current_password" type="password" required autocomplete="current-password">
                    </div>
                    <div class="field">
                        <label for="profile-new-password">New password</label>
                        <input id="profile-new-password" name="password" type="password" required autocomplete="new-password">
                    </div>
                    <div class="field">
                        <label for="profile-password-confirmation">Repeat new password</label>
                        <input id="profile-password-confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
                    </div>
                    <button type="submit" class="btn btn-ghost btn-sm">Update password</button>
                </form>
            </div>

            <form method="POST" action="{{ route('logout') }}" style="text-align: right;">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm">Logout</button>
            </form>
        </div>
    </div>
</div>