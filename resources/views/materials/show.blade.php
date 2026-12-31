@extends('layouts.app')

@section('title', $material->title)

@section('content')
    <div style="margin-bottom: 0.75rem; display: flex; justify-content: flex-start;">
        <a class="icon-btn" href="{{ route('subjects.show', $material->subject) }}" aria-label="Back" title="Back" style="text-decoration: none;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M15 18l-6-6 6-6"/></svg>
        </a>
    </div>
    <div class="card auth-card" style="margin-bottom: 1rem; width: auto; max-width: none;">
        <div class="page-head" style="margin: 0;">
            <div>
                <h1>{{ $material->title }}</h1>
            <div class="subject-meta" style="margin-top: 0.35rem;">
                <span class="badge badge-accent">{{ strtoupper($material->extension() ?: 'FILE') }}</span>
                <span class="badge">{{ $material->humanSize() }}</span>
                <a href="{{ route('subjects.show', $material->subject) }}">{{ $material->subject->name }}</a>
            </div>
        </div>
        <div class="actions">
            <a class="icon-btn" href="{{ route('materials.download', $material) }}" aria-label="Download file" title="Download file" style="text-decoration: none;">
                <i class="fi fi-rr-download"></i>
            </a>
        </div>
    </div>
    </div>

    @if ($material->description)
        <div class="card" style="margin-bottom: 1.25rem;">
            <p style="margin: 0;">{{ $material->description }}</p>
        </div>
    @endif

    <div class="card" style="margin-bottom: 1.25rem;">
        <div class="page-head" style="margin: 0 0 0.75rem;">
            <h2 style="margin: 0;">File</h2>
            <a class="icon-btn" href="{{ route('materials.download', $material) }}" aria-label="Download file" title="Download file" style="text-decoration: none;">
                <i class="fi fi-rr-download"></i>
            </a>
        </div>
        <div style="overflow: auto; max-height: 70vh; border-radius: var(--luma-radius-sm);">
            @if (str_starts_with((string) $material->mime_type, 'image/'))
                <div style="display: flex; gap: 0.5rem; overflow-x: auto; scroll-snap-type: x mandatory;">
                    <img src="{{ route('materials.view', $material) }}" alt="{{ $material->original_name }}" style="max-width: 100%; height: auto; border-radius: var(--luma-radius-sm); scroll-snap-align: start;">
                </div>
            @elseif ($material->mime_type === 'application/pdf')
                <iframe src="{{ route('materials.view', $material) }}" title="{{ $material->original_name }}" style="width: 100%; min-height: 480px; border: 0; border-radius: var(--luma-radius-sm);"></iframe>
            @elseif (str_starts_with((string) $material->mime_type, 'text/'))
                <iframe src="{{ route('materials.view', $material) }}" title="{{ $material->original_name }}" style="width: 100%; min-height: 320px; border: 0; border-radius: var(--luma-radius-sm);"></iframe>
            @else
                <p class="muted" style="margin: 0;">This file type cannot be previewed in the browser. Use Download to open it.</p>
            @endif
        </div>
    </div>

    <div class="card auth-card" style="width: 100%; max-width: none; margin-bottom: 1.25rem;">
        <div class="page-head" style="margin: 0 0 0.75rem;">
            <div>
                <h2 style="margin: 0;">Notes</h2>
                <p class="muted" style="font-size: 0.85rem; margin: 0.2rem 0 0;">Notes are saved to this material. Click a note to read or edit it.</p>
            </div>
            <button type="button" class="btn btn-sm note-add-btn" data-note-add>Add note</button>
        </div>

        @if ($notes->isEmpty())
            <div class="empty" style="margin-top: 0.75rem;">No notes yet.</div>
        @else
            <div class="grid grid-5" style="grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));">
                @foreach ($notes as $note)
                    <button type="button" class="note-card card auth-card" data-note-open data-note-title="{{ $note->title }}" data-note-body="{{ $note->body }}" data-note-date="{{ $note->created_at?->translatedFormat('d M Y, H:i') }}" data-note-update="{{ route('notes.update', $note) }}" data-note-destroy="{{ route('notes.destroy', $note) }}" data-note-id="{{ $note->id }}">
                        <strong>{{ $note->title ?: 'Note' }}</strong>
                        <small class="muted">{{ $note->created_at?->translatedFormat('d M Y, H:i') }}</small>
                    </button>
                @endforeach
            </div>
        @endif
    </div>

    <style>
        .note-card { display: grid; gap: 0.35rem; align-content: start; text-align: left; width: auto; max-width: none; aspect-ratio: 1 / 1; overflow: auto; cursor: pointer; padding: 0.9rem; color: var(--luma-text); font: inherit; background: radial-gradient(circle at var(--mx, 50%) var(--my, 50%), rgba(255, 255, 255, 0.16), transparent 60%), linear-gradient(135deg, rgba(92, 63, 44, 0.55), rgba(62, 44, 32, 0.62)); border-color: rgba(255, 255, 255, 0.18); }
        .note-card strong { display: block; color: #ffffff; font-weight: 700; font-size: 1.1rem; line-height: 1.25; }
        .note-add-btn { display: inline-flex; align-items: center; justify-content: center; min-width: 110px; padding: 0.5rem 0.85rem; border-radius: 10px; background: radial-gradient(circle at var(--mx, 50%) var(--my, 50%), rgba(255, 255, 255, 0.16), transparent 60%), linear-gradient(135deg, rgba(62, 44, 32, 0.88), rgba(92, 63, 44, 0.78)); border: 1px solid rgba(255, 255, 255, 0.18); backdrop-filter: blur(14px); color: #ffffff; font-weight: 700; }
    </style>

    @push('scripts')
    <script>
    (function () {
        var readModal = document.getElementById('note-read-modal');
        var addModal = document.getElementById('note-add-modal');
        var readTitle = document.getElementById('note-read-title');
        var readDate = document.getElementById('note-read-date');
        var readBody = document.getElementById('note-read-body');
        var readView = document.getElementById('note-read-view');
        var readForm = document.getElementById('note-read-form');
        var readDelete = document.getElementById('note-read-delete');
        var editTitle = document.getElementById('note-read-edit-title');
        var editBody = document.getElementById('note-read-edit-body');

        function openModal(modal) {
            if (!modal) return;
            modal.hidden = false;
            modal.classList.add('is-open');
            document.body.classList.add('modal-open');
        }
        function closeModal(modal) {
            if (!modal) return;
            modal.classList.remove('is-open');
            modal.hidden = true;
            if (!document.querySelector('.modal-backdrop.is-open')) {
                document.body.classList.remove('modal-open');
            }
        }
        function showView() {
            if (readView) readView.hidden = false;
            if (readForm) readForm.hidden = true;
        }
        function showEdit() {
            if (readView) readView.hidden = true;
            if (readForm) readForm.hidden = false;
            if (editBody) editBody.focus();
        }

        document.addEventListener('click', function (e) {
            var noteBtn = e.target.closest('[data-note-open]');
            if (noteBtn) {
                e.preventDefault();
                readTitle.textContent = noteBtn.getAttribute('data-note-title') || 'Note';
                readDate.textContent = noteBtn.getAttribute('data-note-date') || '';
                readBody.textContent = noteBtn.getAttribute('data-note-body') || '';
                editTitle.value = noteBtn.getAttribute('data-note-title') || '';
                editBody.value = noteBtn.getAttribute('data-note-body') || '';
                readForm.action = noteBtn.getAttribute('data-note-update') || '';
                readDelete.action = noteBtn.getAttribute('data-note-destroy') || '';
                showView();
                openModal(readModal);
                return;
            }
            if (e.target.closest('[data-note-add]')) {
                e.preventDefault();
                openModal(addModal);
                window.setTimeout(function () {
                    var t = document.getElementById('note-title');
                    if (t) t.focus();
                }, 30);
                return;
            }
            if (e.target.closest('[data-note-cancel]')) {
                e.preventDefault();
                showView();
                return;
            }
            if (e.target.closest('[data-note-edit]')) {
                e.preventDefault();
                showEdit();
                return;
            }
        });

        if (readModal) {
            readModal.addEventListener('click', function (e) {
                if (e.target === readModal) closeModal(readModal);
                if (e.target.closest('[data-modal-close]')) closeModal(readModal);
            });
        }
        if (addModal) {
            addModal.addEventListener('click', function (e) {
                if (e.target === addModal) closeModal(addModal);
                if (e.target.closest('[data-modal-close]')) closeModal(addModal);
            });
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                if (readModal && !readModal.hidden) closeModal(readModal);
                if (addModal && !addModal.hidden) closeModal(addModal);
            }
        });
    })();
    </script>
    @endpush
@endsection

@section('modals')
    <div class="modal-backdrop" id="note-read-modal" role="presentation" hidden style="z-index: 100000;">
            <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="note-read-title" style="width: min(560px, 96vw); max-height: 90vh; overflow: auto;">
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; margin-bottom: 0.75rem;">
                    <h2 class="modal-title" id="note-read-title" style="margin: 0; font-size: 1.6rem; font-weight: 700;">Note</h2>
                    <button type="button" class="icon-btn" data-modal-close aria-label="Close note">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 6 6 18M6 6l12 12"/></svg>
                    </button>
                </div>
                <small class="muted" id="note-read-date" style="display: block; margin-bottom: 1rem;"></small>
    
                <div id="note-read-view">
                    <p id="note-read-body" style="white-space: pre-wrap; overflow-wrap: anywhere; word-break: break-word; margin: 0 0 1.25rem;"></p>
                    <div class="actions">
                        <button type="button" class="btn btn-primary btn-sm" id="note-read-edit" data-note-edit>Edit</button>
                        <form method="POST" id="note-read-delete" data-confirm="Delete this note?" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </div>
                </div>
    
                <form method="POST" id="note-read-form" class="stack" hidden style="gap: 0.75rem;">
                    @csrf
                    @method('PATCH')
                    <div class="field">
                        <label for="note-read-edit-title">Title (optional)</label>
                        <input id="note-read-edit-title" name="title" type="text">
                    </div>
                    <div class="field">
                        <label for="note-read-edit-body">Note</label>
                        <textarea id="note-read-edit-body" name="body" required style="min-height: 260px;"></textarea>
                    </div>
                    <div class="actions" style="justify-content: flex-end;">
                        <button type="button" class="btn btn-ghost btn-sm" id="note-read-cancel" data-note-cancel>Cancel</button>
                        <button type="submit" class="btn btn-primary btn-sm">Save note</button>
                    </div>
                </form>
            </div>
        </div>
    
        <div class="modal-backdrop" id="note-add-modal" role="presentation" hidden style="z-index: 100000;">
            <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="note-add-title" style="width: min(560px, 96vw); max-height: 90vh; overflow: auto;">
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; margin-bottom: 1rem;">
                    <h2 class="modal-title" id="note-add-title" style="margin: 0;">New note</h2>
                    <button type="button" class="icon-btn" data-modal-close aria-label="Close add note">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 6 6 18M6 6l12 12"/></svg>
                    </button>
                </div>
                <form method="POST" action="{{ route('notes.store', $material) }}" class="stack" style="gap: 0.75rem;">
                    @csrf
                    <div class="field">
                        <label for="note-title">Title (optional)</label>
                        <input id="note-title" name="title" type="text" value="{{ old('title') }}" placeholder="Note title">
                    </div>
                    <div class="field">
                        <label for="note-body">Note</label>
                        <textarea id="note-body" name="body" required placeholder="Write your note here" style="min-height: 260px;">{{ old('body') }}</textarea>
                        @error('body') <small style="color: var(--luma-danger);">{{ $message }}</small> @enderror
                    </div>
                    <div class="actions" style="justify-content: flex-end;">
                        <button type="button" class="btn btn-ghost btn-sm" data-modal-close>Cancel</button>
                        <button type="submit" class="btn btn-primary btn-sm">Save note</button>
                    </div>
                </form>
            </div>
        </div>
@endsection

