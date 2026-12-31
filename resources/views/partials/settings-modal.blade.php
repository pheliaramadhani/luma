<div class="modal-backdrop" id="settings-modal" role="presentation" hidden>
    <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="settings-modal-title" style="width: min(560px, 100%); max-height: 90vh; overflow: auto;">
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; margin-bottom: 1rem;">
            <h2 class="modal-title" id="settings-modal-title" style="margin: 0;">Settings</h2>
            <button type="button" class="icon-btn" data-modal-close aria-label="Close settings modal">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="stack">
            <div class="card" style="padding: 0.9rem;">
                <h3 style="margin: 0 0 0.5rem;">Appearance</h3>
                <form method="POST" action="{{ route('settings.update') }}" class="stack" data-ajax="settings-prefs">
                    @csrf
                    @method('PATCH')
                    <div class="field">
                        <label for="settings-theme">Theme</label>
                        <select id="settings-theme" name="theme">
                            <option value="system" @selected($navUser->theme === 'system')>System</option>
                            <option value="dark" @selected(in_array($navUser->theme, ['dark', 'dusk']))>Dark</option>
                            <option value="light" @selected(in_array($navUser->theme, ['light', 'ivory']))>Light</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="settings-week-starts-on">Week starts on</label>
                        <select id="settings-week-starts-on" name="week_starts_on">
                            <option value="monday" @selected($navUser->week_starts_on === 'monday')>Monday</option>
                            <option value="sunday" @selected($navUser->week_starts_on === 'sunday')>Sunday</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="settings-time-format">Time format</label>
                        <select id="settings-time-format" name="time_format">
                            <option value="24h" @selected($navUser->time_format === '24h')>24-hour</option>
                            <option value="12h" @selected($navUser->time_format === '12h')>12-hour</option>
                        </select>
                    </div>
                    <div class="actions" style="justify-content: flex-end;">
                        <button type="submit" class="btn btn-primary btn-sm">Save changes</button>
                    </div>
                </form>
            </div>

            <div class="card" style="padding: 0.9rem;">
                <h3 style="margin: 0 0 0.5rem;">Study overview</h3>
                <div class="grid grid-2" style="gap: 0.5rem;">
                    <div><small class="muted">Subjects</small><br><strong>{{ $stats['subjects'] }}</strong></div>
                    <div><small class="muted">Topics</small><br><strong>{{ $stats['topics'] }}</strong></div>
                    <div><small class="muted">Assignments</small><br><strong>{{ $stats['assignments'] }}</strong></div>
                    <div><small class="muted">Materials</small><br><strong>{{ $stats['materials'] }}</strong></div>
                </div>
            </div>

            <div class="card" style="padding: 0.9rem;">
                <h3 style="margin: 0 0 0.5rem;">Security</h3>
                <form method="POST" action="{{ route('settings.logout_other_devices') }}" class="stack" data-ajax="settings-logout-others">
                    @csrf
                    <div class="field">
                        <label for="settings-logout-password">Current password</label>
                        <input id="settings-logout-password" name="password" type="password" required autocomplete="current-password">
                    </div>
                    <div class="actions" style="justify-content: flex-end;">
                        <button type="submit" class="btn btn-ghost btn-sm">Sign out other devices</button>
                    </div>
                </form>
            </div>

            <div class="card" style="padding: 0.9rem;">
                <h3 style="margin: 0 0 0.5rem;">Danger zone</h3>
                <p class="muted" style="font-size: 0.85rem; margin: 0 0 0.75rem;">This permanently removes your account and all study data.</p>
                <form method="POST" action="{{ route('settings.destroy') }}" data-confirm="Delete your account and all study data permanently?" data-ajax="settings-delete">
                    @csrf
                    @method('DELETE')
                    <div class="field">
                        <label for="settings-delete-password">Current password</label>
                        <input id="settings-delete-password" name="password" type="password" required autocomplete="current-password">
                    </div>
                    <div class="actions" style="justify-content: flex-end; margin-top: 0.75rem;">
                        <button type="submit" class="btn btn-danger btn-sm">Delete account</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>