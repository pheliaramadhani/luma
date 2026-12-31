@extends('layouts.app')

@section('title', 'Subjects')

@section('content')
    <div class="page-head">
        <div>
            <h1>Subjects</h1>
            <p class="muted">Manage subjects and track their learning topic progress.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('subjects.create') }}">Add subject</a>
    </div>

    <form method="GET" action="{{ route('subjects.index') }}" class="filters" role="search">
        <div class="field" style="flex: 2 1 240px;">
            <label for="subject-search">Search subjects</label>
            <input id="subject-search" name="q" type="search" value="{{ $search ?? '' }}" placeholder="Name, code, or description">
        </div>
        <button type="submit" class="btn btn-primary btn-sm">Search</button>
        @if (($search ?? '') !== '')
            <a href="{{ route('subjects.index') }}" class="btn btn-ghost btn-sm">Reset</a>
        @endif
    </form>

    @if ($subjects->isEmpty())
        <div class="empty">
            <strong>No subjects yet.</strong>
            <p class="muted" style="margin: 0.35rem 0 1rem;">Start by adding subjects for this semester.</p>
            <a class="btn btn-primary" href="{{ route('subjects.create') }}">Add subject</a>
        </div>
    @else
        <div class="grid grid-3">
            @foreach ($subjects as $subject)
                <div class="card subject-card" data-subject-card="{{ $subject->id }}">
                    <div style="display: flex; align-items: start; justify-content: space-between; gap: 0.5rem;">
                        <a href="{{ route('subjects.show', $subject) }}" style="color: inherit; text-decoration: none; flex: 1; min-width: 0; display: grid; gap: 0.5rem;">
                            <strong data-subject-name="{{ $subject->id }}">{{ $subject->name }}</strong>
                            <div class="subject-meta">
                                @if ($subject->code)
                                    <span class="badge badge-accent">{{ $subject->code }}</span>
                                @endif
                                @if ($subject->semester)
                                    <span class="badge">Semester {{ $subject->semester }}</span>
                                @endif
                                @if ($subject->credits)
                                    <span class="badge">{{ $subject->credits }} Credits</span>
                                @endif
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 0.82rem;">
                                <span class="muted">{{ $subject->completedTopicsCount() }}/{{ $subject->topics_count }} topics completed</span>
                                <span>{{ $subject->progressPercent() }}%</span>
                            </div>
                            <div class="progress">
                                <span style="width: {{ $subject->progressPercent() }}%;"></span>
                            </div>
                        </a>
                        <button type="button" class="icon-btn" style="width: 30px; height: 30px; position: relative; z-index: 2;" data-edit-subject="{{ $subject->id }}" data-subject-name-value="{{ $subject->name }}" aria-label="Edit subject">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="modal-backdrop" id="subject-quick-edit" role="presentation" hidden>
            <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="subject-quick-edit-title" style="width: min(420px, 100%);">
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; margin-bottom: 1rem;">
                    <h2 class="modal-title" id="subject-quick-edit-title" style="margin: 0;">Edit subject</h2>
                    <button type="button" class="icon-btn" data-modal-close aria-label="Close edit modal">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 6 6 18M6 6l12 12"/></svg>
                    </button>
                </div>
                <form id="subject-quick-edit-form" method="POST" class="stack" data-ajax="subject-quick-edit">
                    @csrf
                    @method('PATCH')
                    <div class="field">
                        <label for="subject-quick-edit-name">Subject name</label>
                        <input id="subject-quick-edit-name" name="name" type="text" required>
                    </div>
                    <div class="actions" style="justify-content: flex-end;">
                        <button type="button" class="btn btn-ghost btn-sm" data-modal-close>Cancel</button>
                        <button type="submit" class="btn btn-primary btn-sm">Save changes</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
        (function () {
            var modal = document.getElementById('subject-quick-edit');
            var form = document.getElementById('subject-quick-edit-form');
            var input = document.getElementById('subject-quick-edit-name');
            var currentId = null;
            var urlTemplate = '{{ route('subjects.update', ['subject' => 'SUBJECT_ID']) }}';
            function open(id, name) {
                currentId = id;
                input.value = name;
                form.action = urlTemplate.replace('SUBJECT_ID', id);
                modal.hidden = false;
                modal.classList.add('is-open');
                document.body.classList.add('modal-open');
                window.setTimeout(function () { input.focus(); }, 30);
            }
            function close() {
                modal.classList.remove('is-open');
                modal.hidden = true;
                document.body.classList.remove('modal-open');
                currentId = null;
            }
            document.addEventListener('click', function (e) {
                var btn = e.target.closest('[data-edit-subject]');
                if (btn) {
                    e.preventDefault();
                    open(btn.getAttribute('data-edit-subject'), btn.getAttribute('data-subject-name-value'));
                    return;
                }
                if (e.target === modal) { close(); }
                var closer = e.target.closest('[data-modal-close]');
                if (closer && closer.closest('#subject-quick-edit')) { close(); }
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !modal.hidden) { e.preventDefault(); close(); }
            });
            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                var btn = form.querySelector('button[type="submit"]');
                if (btn) { btn.disabled = true; }
                var csrf = document.querySelector('meta[name="csrf-token"]');
                try {
                    var res = await fetch(form.action, {
                        method: 'PATCH',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrf ? csrf.getAttribute('content') : ''
                        },
                        body: new URLSearchParams(new FormData(form)),
                        credentials: 'same-origin'
                    });
                    var data = await res.json().catch(function () { return {}; });
                    if (!res.ok) {
                        var msg = data.message || 'Update failed.';
                        if (data.errors) { msg = Object.values(data.errors).flat().join(' '); }
                        alert(msg);
                        return;
                    }
                    var nameEl = document.querySelector('[data-subject-name="' + currentId + '"]');
                    if (nameEl) { nameEl.textContent = data.subject.name; }
                    var trigger = document.querySelector('[data-edit-subject="' + currentId + '"]');
                    if (trigger) { trigger.setAttribute('data-subject-name-value', data.subject.name); }
                    close();
                } catch (err) {
                    alert('Update failed. Please try again.');
                } finally {
                    if (btn) { btn.disabled = false; }
                }
            });
        })();
        </script>

        {{ $subjects->links() }}
    @endif
@endsection
