@php
    $navUser = auth()->user();
    $isAdmin = $navUser->isAdmin();
    $navStats = ['subjects' => 0, 'topics' => 0, 'assignments' => 0, 'materials' => 0];
    if ($navUser && ! $isAdmin) {
        $subjectIds = $navUser->subjects()->pluck('id');
        $navStats = [
            'subjects' => $subjectIds->count(),
            'topics' => \App\Models\Topic::whereIn('subject_id', $subjectIds)->count(),
            'assignments' => \App\Models\Assignment::whereIn('subject_id', $subjectIds)->count(),
            'materials' => \App\Models\Material::whereIn('subject_id', $subjectIds)->count(),
        ];
    }
    $current = (string) (request()->route()?->getName() ?? '');
    $isActive = fn (array $patterns) => collect($patterns)->contains(fn ($p) => str_starts_with($current, $p));

@endphp
<!DOCTYPE html>
@php
    $themePreference = auth()->user()?->theme ?? 'system';
    $initialTheme = match ($themePreference) {
        'light', 'ivory' => 'ivory',
        'dark', 'dusk' => 'dusk',
        default => 'dusk',
    };
@endphp
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $initialTheme }}" data-theme-preference="{{ $themePreference }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · {{ config('app.name', 'LUMA') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-rounded/css/uicons-regular-rounded.css">
    <script>
        (function () {
            try {
                var pref = document.documentElement.getAttribute('data-theme-preference') || 'system';
                if (pref === 'system') {
                    var dark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                    document.documentElement.setAttribute('data-theme', dark ? 'dusk' : 'ivory');
                }
            } catch (e) {}
        })();
    </script>
    <x-ui-styles />
</head>
<body class="app-body font-poppins">
    <div class="app-shell">
        <div class="app-frame">
            <aside class="sidebar glass" aria-label="Side navigation">
                <div>
                    <a class="brand" href="{{ route($navUser->dashboardRoute()) }}">LUMA<span>.</span></a>
                    <small class="muted" style="display: block; padding-left: 0.5rem; font-size: 0.7rem;">Academic workspace</small>
                </div>

                @if ($isAdmin)
                    <div>
                        <div class="side-label">Administration</div>
                        <nav class="side-nav" aria-label="Admin navigation">
                            <a class="side-link {{ $isActive(['admin.dashboard']) ? 'is-active' : '' }}" href="{{ route('admin.dashboard') }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/></svg>
                                Dashboard
                            </a>
                            <a class="side-link {{ $isActive(['admin.users']) ? 'is-active' : '' }}" href="{{ route('admin.users.index') }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="9" cy="8" r="3.2"/><path d="M3 20c0-3.3 2.7-5.5 6-5.5s6 2.2 6 5.5"/><path d="M16 4.5a3.2 3.2 0 0 1 0 6.2M18 14.8c2 .7 3.2 2.4 3.2 5.2"/></svg>
                                Users
                            </a>
                        </nav>
                    </div>
                    <div>
                        <div class="side-label">Account</div>
                        <nav class="side-nav" aria-label="Account navigation">
                            <a class="side-link {{ $isActive(['profile']) ? 'is-active' : '' }}" href="{{ route('profile.edit') }}" data-open-modal="profile">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="8" r="3.4"/><path d="M4.5 20c0-3.8 3.2-6.2 7.5-6.2s7.5 2.4 7.5 6.2"/></svg>
                                Profile
                            </a>
                        </nav>
                    </div>
                @else
                    <div>
                        <div class="side-label">Study space</div>
                        <nav class="side-nav" aria-label="Study navigation">
                            <a class="side-link {{ $isActive(['dashboard']) ? 'is-active' : '' }}" href="{{ route('dashboard') }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/></svg>
                                Dashboard
                            </a>
                            <a class="side-link {{ $isActive(['subjects']) ? 'is-active' : '' }}" href="{{ route('subjects.index') }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v15H6.5A2.5 2.5 0 0 0 4 20.5z"/><path d="M4 20.5A2.5 2.5 0 0 1 6.5 18H20v3H6.5A2.5 2.5 0 0 1 4 20.5z"/></svg>
                                Subjects
                            </a>
                            <a class="side-link {{ $isActive(['materials']) ? 'is-active' : '' }}" href="{{ route('materials.index') }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M7 3h7l5 5v13H7z"/><path d="M14 3v5h5"/><path d="M10 13h6M10 17h4"/></svg>
                                Materials
                            </a>
                            <a class="side-link {{ $isActive(['assignments']) ? 'is-active' : '' }}" href="{{ route('assignments.index') }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M9 5h11M9 12h11M9 19h11"/><path d="m3.5 5 1.4 1.4L7 4.2M3.5 12 4.9 13.4 7 11.2M3.5 19l1.4 1.4L7 18.2"/></svg>
                                Assignments
                                @if (($navOverdueCount ?? 0) > 0)
                                    <span class="side-count">{{ $navOverdueCount }}</span>
                                @endif
                            </a>
                            <a class="side-link {{ $isActive(['planner']) ? 'is-active' : '' }}" href="{{ route('planner.index') }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3.5" y="5" width="17" height="15" rx="3"/><path d="M8 3v4M16 3v4M3.5 10h17"/></svg>
                                Planner
                            </a>
                            <a class="side-link {{ $isActive(['progress']) ? 'is-active' : '' }}" href="{{ route('progress.index') }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg>
                                Progress
                            </a>
                        </nav>
                    </div>
                    <div>
                        <div class="side-label">Account</div>
                        <nav class="side-nav" aria-label="Account navigation">
                            <a class="side-link {{ $isActive(['settings']) ? 'is-active' : '' }}" href="{{ route('settings.index') }}" data-open-modal="settings" data-open-modal="settings">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                                Settings
                            </a>
                            <a class="side-link {{ $isActive(['profile']) ? 'is-active' : '' }}" href="{{ route('profile.edit') }}" data-open-modal="profile">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="8" r="3.4"/><path d="M4.5 20c0-3.8 3.2-6.2 7.5-6.2s7.5 2.4 7.5 6.2"/></svg>
                                Profile &amp; Security
                            </a>
                        </nav>
                    </div>
                @endif

                <div class="side-foot">
                    <div class="side-user">
                        <span class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($navUser->name, 0, 1)) }}</span>
                        <span class="side-user-info">
                            <strong>{{ $navUser->name }}</strong>
                            <small class="muted">{{ $navUser->role->label() }}</small>
                        </span>
                    </div>
                </div>
            </aside>

            <div class="app-main">
                <header class="topbar glass">
                    <details class="menu mobile-nav">
                        <summary class="icon-btn" aria-label="Open navigation">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </summary>
                        <div class="menu-panel auth-card" style="left: 0; right: auto;">
                            @if ($isAdmin)
                                <a class="side-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
                                <a class="side-link" href="{{ route('admin.users.index') }}">Users</a>
                            @else
                                <a class="side-link" href="{{ route('dashboard') }}">Dashboard</a>
                                <a class="side-link" href="{{ route('subjects.index') }}">Subjects</a>
                                <a class="side-link" href="{{ route('materials.index') }}">Materials</a>
                                <a class="side-link" href="{{ route('assignments.index') }}">Assignments</a>
                                <a class="side-link" href="{{ route('planner.index') }}">Planner</a>
                                <a class="side-link" href="{{ route('progress.index') }}">Progress</a>
                                <a class="side-link" href="{{ route('settings.index') }}" data-open-modal="settings" data-open-modal="settings">Settings</a>
                            @endif
                            <a class="side-link" href="{{ route('profile.edit') }}" data-open-modal="profile" data-open-modal="profile">Profile</a>
                        </div>
                    </details>

                    <button type="button" class="icon-btn sidebar-toggle" id="sidebar-toggle" aria-label="Toggle navigation" title="Toggle navigation">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>

                    <form class="topbar-search" method="GET" action="{{ $isAdmin ? route('admin.users.index') : route('search') }}" role="search">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="6.5"/><path d="m20 20-4.2-4.2"/></svg>
                        <input
                            type="search"
                            name="q"
                            value="{{ $isAdmin ? (request()->routeIs('admin.users.*') ? request('q') : '') : (request()->routeIs('subjects.*') ? request('q') : '') }}"
                            placeholder="{{ $isAdmin ? 'Search users...' : 'Search subjects, materials, assignments...' }}"
                            aria-label="{{ $isAdmin ? 'Search users' : 'Search workspace' }}"
                        >
                    </form>

                    <div class="topbar-actions">
                            @unless ($isAdmin)
                            <details class="menu">
                                <summary class="icon-btn" aria-label="Notifications">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M6 9a6 6 0 1 1 12 0c0 5 2 6 2 6H4s2-1 2-6z"/><path d="M10 20a2.2 2.2 0 0 0 4 0"/></svg>
                                </summary>
                                <div class="menu-panel auth-card">
                                    <div class="menu-title">Notifications</div>
                                    @if (($navOverdueCount ?? 0) > 0)
                                        <p class="menu-note">{{ $navOverdueCount }} assignments are past their deadline and not completed.</p>
                                        <a class="side-link" href="{{ route('assignments.index', ['filter' => 'overdue']) }}">View overdue assignments</a>
                                    @else
                                        <p class="menu-note">No overdue assignments. All under control.</p>
                                    @endif
                                </div>
                            </details>
                        @endunless

                        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="icon-btn" aria-label="Logout" title="Logout">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                            </button>
                        </form>
                        <details class="menu">
                            <summary class="avatar" aria-label="Menu akun">{{ mb_strtoupper(mb_substr($navUser->name, 0, 1)) }}</summary>
                            <div class="menu-panel auth-card">
                                <div class="menu-note">
                                    <strong style="display: block; color: var(--luma-text);">{{ $navUser->name }}</strong>
                                    <span>{{ $navUser->email }}</span>
                                </div>
                                <a class="side-link" href="{{ route('profile.edit') }}" data-open-modal="profile" data-open-modal="profile">Profile &amp; Security</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="side-link" style="width: 100%; text-align: left;">Logout</button>
                                </form>
                            </div>
                        </details>
                    </div>
                </header>

                <main class="page">
                    <x-flash />
                    @yield('content')
                </main>
            </div>

            <nav class="bottom-nav" aria-label="Mobile navigation">
                <a href="{{ route('dashboard') }}" class="{{ str_starts_with($current, 'dashboard') ? 'is-active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" width="20" height="20"><rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/></svg>
                    <span>Home</span>
                </a>
                <a href="{{ route('subjects.index') }}" class="{{ str_starts_with($current, 'subjects') ? 'is-active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" width="20" height="20"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v15H6.5A2.5 2.5 0 0 0 4 20.5z"/></svg>
                    <span>Subjects</span>
                </a>
                <a href="{{ route('materials.index') }}" class="{{ str_starts_with($current, 'materials') ? 'is-active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" width="20" height="20"><path d="M7 3h7l5 5v13H7z"/></svg>
                    <span>Materials</span>
                </a>
                <a href="{{ route('planner.index') }}" class="{{ str_starts_with($current, 'planner') ? 'is-active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" width="20" height="20"><rect x="3.5" y="5" width="17" height="15" rx="3"/></svg>
                    <span>Planner</span>
                </a>
                <a href="{{ route('profile.edit') }}" data-open-modal="profile" class="{{ str_starts_with($current, 'profile') ? 'is-active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" width="20" height="20"><circle cx="12" cy="8" r="3.4"/></svg>
                    <span>Profile</span>
                </a>
            </nav>
        </div>
    </div>

    <script>
        (function () {
            var root = document.documentElement;
            var frame = document.querySelector('.app-frame');
            var sidebarToggle = document.getElementById('sidebar-toggle');
            try {
                if (localStorage.getItem('luma-sidebar') === 'collapsed' && frame) {
                    frame.classList.add('sidebar-collapsed');
                }
            } catch (e) {}
            if (sidebarToggle && frame) {
                sidebarToggle.addEventListener('click', function () {
                    frame.classList.toggle('sidebar-collapsed');
                    try {
                        localStorage.setItem('luma-sidebar', frame.classList.contains('sidebar-collapsed') ? 'collapsed' : 'expanded');
                    } catch (e) {}
                });
            }
        })();
    </script>
    <div class="modal-backdrop" id="luma-confirm" role="presentation" hidden>
        <div class="modal-panel" role="alertdialog" aria-modal="true" aria-labelledby="luma-confirm-title" aria-describedby="luma-confirm-text">
            <div class="modal-icon" aria-hidden="true">!</div>
            <h2 class="modal-title" id="luma-confirm-title">Confirm delete</h2>
            <p class="modal-text" id="luma-confirm-text"></p>
            <div class="modal-actions">
                <button type="button" class="btn btn-ghost" data-modal-cancel>Cancel</button>
                <button type="button" class="btn btn-danger" data-modal-confirm>Delete</button>
            </div>
        </div>
    </div>
    <script>
        (function () {
            var modal = document.getElementById('luma-confirm');
            if (!modal) { return; }
            var textEl = modal.querySelector('#luma-confirm-text');
            var confirmBtn = modal.querySelector('[data-modal-confirm]');
            var cancelBtn = modal.querySelector('[data-modal-cancel]');
            var pendingForm = null;
            var lastFocus = null;
            function open(form) {
                pendingForm = form;
                textEl.textContent = form.getAttribute('data-confirm') || 'Are you sure you want to continue?';
                lastFocus = document.activeElement;
                modal.hidden = false;
                modal.classList.add('is-open');
                document.body.classList.add('modal-open');
                window.setTimeout(function () { confirmBtn.focus(); }, 30);
            }
            function close() {
                modal.classList.remove('is-open');
                modal.hidden = true;
                document.body.classList.remove('modal-open');
                pendingForm = null;
                if (lastFocus && lastFocus.focus) { lastFocus.focus(); }
            }
            document.addEventListener('submit', function (e) {
                var form = e.target;
                if (!form || !form.matches || !form.matches('form[data-confirm]')) { return; }
                if (form.dataset.confirmed === '1') { form.dataset.confirmed = '0'; return; }
                e.preventDefault();
                open(form);
            }, true);
            confirmBtn.addEventListener('click', function () {
                var form = pendingForm;
                if (!form) { close(); return; }
                form.dataset.confirmed = '1';
                modal.classList.remove('is-open');
                modal.hidden = true;
                document.body.classList.remove('modal-open');
                pendingForm = null;
                if (form.requestSubmit) { form.requestSubmit(); } else { form.submit(); }
            });
            cancelBtn.addEventListener('click', close);
            modal.addEventListener('click', function (e) { if (e.target === modal) { close(); } });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !modal.hidden) { e.preventDefault(); close(); }
            });
        })();
    <script>
        (function () {
            document.querySelectorAll(".menu").forEach(function (menu) {
                var summary = menu.querySelector("summary");
                if (!summary) { return; }
                summary.addEventListener("click", function (e) {
                    e.preventDefault();
                    menu.open = !menu.open;
                });
            });
            document.addEventListener("click", function (e) {
                document.querySelectorAll(".menu[open]").forEach(function (menu) {
                    if (!menu.contains(e.target)) { menu.open = false; }
                });
            });
        })();
    </script>
    @stack('scripts')
    <script>
        (function () {
            if (window.matchMedia('(pointer: coarse)').matches) { return; }
            var dot = document.createElement('div');
            dot.className = 'luma-pointer';
            document.body.appendChild(dot);
            var x = window.innerWidth / 2, y = window.innerHeight / 2;
            var tx = x, ty = y;
            window.addEventListener('mousemove', function (e) { tx = e.clientX; ty = e.clientY; });
            document.addEventListener('mouseover', function (e) {
                var t = e.target;
                if (t && (t.matches('a, button, input, label, select, textarea, .btn, .side-link, .nav-link') || t.closest('a, button, label'))) {
                    dot.classList.add('is-hover');
                } else {
                    dot.classList.remove('is-hover');
                }
            });
            function loop() {
                x += (tx - x) * 0.18;
                y += (ty - y) * 0.18;
                dot.style.transform = 'translate(' + x + 'px, ' + y + 'px) translate(-50%, -50%)';
                requestAnimationFrame(loop);
            }
            loop();
        })();
        (function () {
            document.addEventListener('pointerdown', function (e) {
                var target = e.target.closest('.glass, .card, .card-soft, .stat, .side-link, .btn, .icon-btn, .tab, .link-button, .feature-card, .step-card, .subject-card, .topbar, .sidebar, .menu-panel, .filters, .table-wrap');
                if (!target) { return; }
                target.classList.add('is-pressed');
                setTimeout(function () { target.classList.remove('is-pressed'); }, 450);
            });
        })();
        (function () {
            document.addEventListener('click', function (e) {
                var target = e.target.closest('.btn, .glass, .card, .side-link, .tab, .icon-btn, .feature-card');
                if (!target) { return; }
                if (getComputedStyle(target).position === 'static') { target.style.position = 'relative'; }
                target.classList.add('ripple-host');
                var rect = target.getBoundingClientRect();
                var size = Math.max(rect.width, rect.height);
                var ripple = document.createElement('span');
                ripple.className = 'ripple';
                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
                ripple.style.top = (e.clientY - rect.top - size / 2) + 'px';
                target.appendChild(ripple);
                setTimeout(function () { ripple.remove(); }, 650);
            });
        })();
        (function () {
            document.querySelectorAll('[data-file-input]').forEach(function (input) {
                var nameEl = input.parentElement.querySelector('[data-file-name]');
                if (!nameEl) { return; }
                input.addEventListener('change', function () {
                    var file = input.files && input.files[0];
                    nameEl.textContent = file ? file.name : 'No file selected';
                });
            });
        })();
    </script>
    <script>
        (function () {
            var page = document.querySelector("main.page");
            if (page) {
                window.addEventListener("scroll", function () {
                    var p = Math.min(window.scrollY / 900, 1);
                    page.style.transformOrigin = "top center";
                    page.style.transition = "transform 0.1s linear";
                    page.style.transform = "scale(" + (1 - p * 0.05) + ")";
                });
            }
            var cards = document.querySelectorAll(".card, .stat, .feature-card, .hero-card, .subject-card");
            cards.forEach(function (card) {
                card.addEventListener("mousemove", function (e) {
                    var r = card.getBoundingClientRect();
                    var x = (e.clientX - r.left) / r.width - 0.5;
                    var y = (e.clientY - r.top) / r.height - 0.5;
                    card.style.transform = "perspective(900px) rotateY(" + (x * 8) + "deg) rotateX(" + (-y * 8) + "deg) scale(1.03)";
                });
                card.addEventListener("mouseleave", function () { card.style.transform = ""; });
            });
        })();
    </script>
@if(auth()->check())
    @include('partials.profile-modal')
    @if(!auth()->user()->isAdmin())
        @include('partials.settings-modal', ['stats' => $navStats + ['assignments_open' => 0, 'assignments_overdue' => 0, 'notes' => 0, 'plans' => 0]])
    @endif
@endif
<script>
(function () {
    function openModal(id) {
        var modal = document.getElementById(id);
        if (!modal) { return; }
        modal.hidden = false;
        modal.classList.add('is-open');
        document.body.classList.add('modal-open');
    }
    function closeModal(modal) {
        if (!modal) { return; }
        modal.classList.remove('is-open');
        modal.hidden = true;
        document.body.classList.remove('modal-open');
    }
    document.addEventListener('click', function (e) {
        var trigger = e.target.closest('[data-open-modal]');
        if (trigger) {
            e.preventDefault();
            var id = trigger.getAttribute('data-open-modal') === 'profile' ? 'profile-modal' : 'settings-modal';
            openModal(id);
            return;
        }
        var closer = e.target.closest('[data-modal-close]');
        if (closer) {
            closeModal(closer.closest('.modal-backdrop'));
            return;
        }
        if (e.target.classList && e.target.classList.contains('modal-backdrop')) {
            closeModal(e.target);
        }
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-backdrop.is-open').forEach(closeModal);
        }
    });

    document.querySelectorAll('form[data-ajax]').forEach(function (form) {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            var submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) { submitBtn.disabled = true; }
            var isMultipart = form.enctype === 'multipart/form-data';
            var body = isMultipart ? new FormData(form) : new URLSearchParams(new FormData(form));
            var method = (form.getAttribute('method') || 'POST').toUpperCase();
            var headers = { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' };
            var csrf = document.querySelector('meta[name="csrf-token"]');
            if (csrf) { headers['X-CSRF-TOKEN'] = csrf.getAttribute('content'); }
            var opts = { method: method, headers: headers, body: body, credentials: 'same-origin' };
            if (isMultipart) { delete headers['Content-Type']; }
            try {
                var response = await fetch(form.action, opts);
                var data = await response.json().catch(function () { return {}; });
                if (!response.ok) {
                    var message = data.message || 'Request failed.';
                    if (data.errors) { message = Object.values(data.errors).flat().join(' '); }
                    alert(message);
                    return;
                }
                if (form.getAttribute('data-ajax') === 'settings-delete') {
                    window.location.href = '{{ route('home') }}';
                    return;
                }
                window.location.reload();
            } catch (err) {
                alert('Request failed. Please try again.');
            } finally {
                if (submitBtn) { submitBtn.disabled = false; }
            }
        });
    });
})();
</script>
</body>
</html>
