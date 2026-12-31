@extends('layouts.app')

@section('title', $subject->name)

@section('content')
    <div style="margin-bottom: 0.75rem; display: flex; justify-content: flex-start;">
        <a class="icon-btn" href="{{ route('subjects.index') }}" aria-label="Back" title="Back" style="text-decoration: none;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M15 18l-6-6 6-6"/></svg>
        </a>
    </div>
    <div class="page-head">
        <div>
            <h1>{{ $subject->name }}</h1>
            <div class="subject-meta" style="margin-top: 0.35rem;">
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
        </div>
        <div class="actions">
            <a class="btn btn-primary" href="{{ route('subjects.edit', $subject) }}">Edit</a>
            <button type="button" class="btn btn-ghost btn-sm tab-btn" data-tab="topics">Learning topics</button>
            <button type="button" class="btn btn-ghost btn-sm tab-btn" data-tab="assignments">Assignments</button>
            <button type="button" class="btn btn-ghost btn-sm tab-btn" data-tab="materials">Materials</button>
        </div>
    </div>

    @if ($subject->description)
        <div class="card" style="margin-bottom: 1.25rem;">
            <p style="margin: 0;">{{ $subject->description }}</p>
        </div>
    @endif

    <div class="card" style="margin-bottom: 1.25rem;">
        <div style="display: flex; align-items: baseline; justify-content: space-between; gap: 1rem; flex-wrap: wrap;">
            <h2 style="margin: 0;">Progress topics</h2>
            <strong style="font-size: 1.4rem;">{{ $subject->progressPercent() }}%</strong>
        </div>
        <p class="muted" style="font-size: 0.85rem; margin: 0.35rem 0 0.75rem;">
            {{ $subject->completedTopicsCount() }} of {{ $subject->topics_count }} topics completed.
        </p>
        <div class="progress progress-lg" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $subject->progressPercent() }}" aria-label="Progress topics">
            <span style="width: {{ $subject->progressPercent() }}%;"></span>
        </div>
    </div>

    <div class="section-panel" data-section="topics">
    <div class="grid subject-layout">
        <div class="card">
            <h2>Learning topics</h2>

            @if ($topics->isEmpty())
                <div class="empty" style="margin-top: 0.75rem;">
                    No topics yet. Add the first topic in the form beside it.
                </div>
            @else
                <div class="topic-list" style="margin-top: 0.75rem;">
                    @foreach ($topics as $topic)
                        <div class="topic-item">
                            <div class="topic-item-head">
                                <div>
                                    <strong>{{ $topic->title }}</strong>
                                    <div class="subject-meta" style="margin-top: 0.3rem;">
                                        <span class="{{ $topic->status->badgeClass() }}">{{ $topic->status->label() }}</span>
                                    </div>
                                </div>

                                <div class="actions">
                                    <form method="POST" action="{{ route('topics.status', $topic) }}" class="topic-status-form">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" aria-label="Status for {{ $topic->title }}">
                                            @foreach ($statuses as $statusOption)
                                                <option value="{{ $statusOption->value }}" @selected($topic->status === $statusOption)>{{ $statusOption->label() }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-ghost btn-sm">Change status</button>
                                    </form>
                                </div>
                            </div>

                            @if ($topic->description)
                                <p class="muted" style="font-size: 0.85rem; margin: 0.5rem 0 0;">{{ $topic->description }}</p>
                            @endif

                            <details class="topic-edit">
                                <summary>Edit details or delete topic</summary>

                                <form method="POST" action="{{ route('topics.update', $topic) }}" class="stack">
                                    @csrf
                                    @method('PATCH')

                                    <div class="field">
                                        <label for="title-{{ $topic->id }}">Topic title</label>
                                        <input id="title-{{ $topic->id }}" name="title" type="text" value="{{ $topic->title }}" required>
                                    </div>

                                    <div class="field">
                                        <label for="description-{{ $topic->id }}">Description (optional)</label>
                                        <textarea id="description-{{ $topic->id }}" name="description">{{ $topic->description }}</textarea>
                                    </div>

                                    <div class="field">
                                        <label for="status-{{ $topic->id }}">Status</label>
                                        <select id="status-{{ $topic->id }}" name="status" required>
                                            @foreach ($statuses as $statusOption)
                                                <option value="{{ $statusOption->value }}" @selected($topic->status === $statusOption)>{{ $statusOption->label() }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="actions">
                                        <button type="submit" class="btn btn-primary btn-sm">Save topic</button>
                                    </div>
                                </form>

                                <form method="POST" action="{{ route('topics.destroy', $topic) }}" style="margin-top: 0.6rem;" data-confirm="Delete this topic?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete topic</button>
                                </form>
                            </details>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="card">
            <h2>Add topic</h2>
            <p class="muted" style="font-size: 0.85rem;">Topics are used to calculate progress for this subject.</p>

            <form method="POST" action="{{ route('topics.store', $subject) }}" class="stack" novalidate>
                @csrf

                <div class="field">
                    <label for="new-title">Topic title</label>
                    <input id="new-title" name="title" type="text" value="{{ old('title') }}" required placeholder="E.g. Time Complexity">
                    @error('title') <small style="color: var(--luma-danger);">{{ $message }}</small> @enderror
                </div>

                <div class="field">
                    <label for="new-description">Description (optional)</label>
                    <textarea id="new-description" name="description" placeholder="Short summary of the topic">{{ old('description') }}</textarea>
                    @error('description') <small style="color: var(--luma-danger);">{{ $message }}</small> @enderror
                </div>

                <div class="field">
                    <label for="new-status">Status</label>
                    <select id="new-status" name="status" required>
                        @foreach ($statuses as $statusOption)
                            <option value="{{ $statusOption->value }}" @selected(old('status', 'not_started') === $statusOption->value)>{{ $statusOption->label() }}</option>
                        @endforeach
                    </select>
                    @error('status') <small style="color: var(--luma-danger);">{{ $message }}</small> @enderror
                </div>

                <button type="submit" class="btn btn-primary">Add topic</button>
            </form>
        </div>
    </div>

    </div>
    <div class="section-panel" data-section="assignments">
    <div class="page-head" style="margin-top: 2rem; margin-bottom: 0.85rem;">
        <div>
            <h2 style="margin: 0;">Assignments</h2>
            <p class="muted" style="font-size: 0.85rem; margin: 0.25rem 0 0;">
                Record assignments with deadlines and progress status. Incomplete assignments past their deadline are marked overdue.
            </p>
        </div>
    </div>

    <div class="grid subject-layout">
        <div class="card">
            <h2>Register assignments</h2>

            @if ($assignments->isEmpty())
                <div class="empty" style="margin-top: 0.75rem;">
                    No assignments yet. Add the first assignment in the form beside it.
                </div>
            @else
                <div class="topic-list" style="margin-top: 0.75rem;">
                    @foreach ($assignments as $assignment)
                        <div class="topic-item">
                            <div class="topic-item-head">
                                <div>
                                    <strong>{{ $assignment->title }}</strong>
                                    <div class="subject-meta" style="margin-top: 0.3rem;">
                                        <span class="{{ $assignment->status->badgeClass() }}">{{ $assignment->status->label() }}</span>
                                        <span class="badge {{ $assignment->isOverdue() ? 'badge-danger' : '' }}">
                                            Deadline {{ $assignment->deadline->translatedFormat('d F Y, H:i') }}
                                        </span>
                                        @if ($assignment->isOverdue())
                                            <span class="badge badge-danger">Overdue</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="actions">
                                    <form method="POST" action="{{ route('assignments.status', $assignment) }}" class="topic-status-form">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" aria-label="Status for {{ $assignment->title }}">
                                            @foreach ($assignmentStatuses as $statusOption)
                                                <option value="{{ $statusOption->value }}" @selected($assignment->status === $statusOption)>{{ $statusOption->label() }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-ghost btn-sm">Change status</button>
                                    </form>
                                </div>
                            </div>

                            @if ($assignment->description)
                                <p class="muted" style="font-size: 0.85rem; margin: 0.5rem 0 0;">{{ $assignment->description }}</p>
                            @endif

                            <details class="topic-edit">
                                <summary>Edit details or delete assignment</summary>

                                <form method="POST" action="{{ route('assignments.update', $assignment) }}" class="stack">
                                    @csrf
                                    @method('PATCH')

                                    <div class="field">
                                        <label for="assignment-title-{{ $assignment->id }}">Assignment title</label>
                                        <input id="assignment-title-{{ $assignment->id }}" name="title" type="text" value="{{ $assignment->title }}" required>
                                    </div>

                                    <div class="field">
                                        <label for="assignment-description-{{ $assignment->id }}">Description (optional)</label>
                                        <textarea id="assignment-description-{{ $assignment->id }}" name="description">{{ $assignment->description }}</textarea>
                                    </div>

                                    <div class="field">
                                        <label for="assignment-deadline-{{ $assignment->id }}">Deadline</label>
                                        <input id="assignment-deadline-{{ $assignment->id }}" name="deadline" type="datetime-local" value="{{ $assignment->deadline->format('Y-m-d\TH:i') }}" required>
                                    </div>

                                    <div class="field">
                                        <label for="assignment-status-{{ $assignment->id }}">Status</label>
                                        <select id="assignment-status-{{ $assignment->id }}" name="status" required>
                                            @foreach ($assignmentStatuses as $statusOption)
                                                <option value="{{ $statusOption->value }}" @selected($assignment->status === $statusOption)>{{ $statusOption->label() }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="actions">
                                        <button type="submit" class="btn btn-primary btn-sm">Save assignment</button>
                                    </div>
                                </form>

                                <form method="POST" action="{{ route('assignments.destroy', $assignment) }}" style="margin-top: 0.6rem;" data-confirm="Delete this assignment?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete assignment</button>
                                </form>
                            </details>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="card">
            <h2>Add assignment</h2>
            <p class="muted" style="font-size: 0.85rem;">Enter a deadline so the assignment appears on the dashboard.</p>

            <form method="POST" action="{{ route('assignments.store', $subject) }}" class="stack" novalidate>
                @csrf

                <div class="field">
                    <label for="new-assignment-title">Assignment title</label>
                    <input id="new-assignment-title" name="title" type="text" value="{{ old('title') }}" required placeholder="E.g. Lab Report 1">
                    @error('title') <small style="color: var(--luma-danger);">{{ $message }}</small> @enderror
                </div>

                <div class="field">
                    <label for="new-assignment-description">Description (optional)</label>
                    <textarea id="new-assignment-description" name="description" placeholder="Assignment instructions or notes">{{ old('description') }}</textarea>
                    @error('description') <small style="color: var(--luma-danger);">{{ $message }}</small> @enderror
                </div>

                <div class="field">
                    <label for="new-assignment-deadline">Deadline</label>
                    <input id="new-assignment-deadline" name="deadline" type="datetime-local" value="{{ old('deadline') }}" required>
                    @error('deadline') <small style="color: var(--luma-danger);">{{ $message }}</small> @enderror
                </div>

                <div class="field">
                    <label for="new-assignment-status">Status</label>
                    <select id="new-assignment-status" name="status" required>
                        @foreach ($assignmentStatuses as $statusOption)
                            <option value="{{ $statusOption->value }}" @selected(old('status', 'not_started') === $statusOption->value)>{{ $statusOption->label() }}</option>
                        @endforeach
                    </select>
                    @error('status') <small style="color: var(--luma-danger);">{{ $message }}</small> @enderror
                </div>

                <button type="submit" class="btn btn-primary">Add assignment</button>
            </form>
        </div>
    </div>

    </div>
    <div class="section-panel" data-section="materials">
    <div class="card auth-card" style="margin-top: 2rem; margin-bottom: 0.85rem; width: auto; max-width: none;">
        <div class="page-head" style="margin: 0;">
            <div>
                <h2 style="margin: 0;">Materials</h2>
            <p class="muted" style="font-size: 0.85rem; margin: 0.25rem 0 0;">
                Material files are stored privately and can only be downloaded by the account owner.
                Maximum 20 MB per file (PDF, Office documents, text, images).
            </p>
        </div>
    </div>
    </div>

    <div class="grid subject-layout">
        <div class="card">
            <h2>Register materials</h2>

            @if ($materials->isEmpty())
                <div class="empty" style="margin-top: 0.75rem;">
                    No materials yet. Upload the first file in the form beside it.
                </div>
            @else
                <div class="grid grid-3" style="margin-top: 0.75rem;">
                    @foreach ($materials as $material)
                        <div class="topic-item auth-card" style="width: auto; max-width: none;">
                            <div class="topic-item-head">
                                <div>
                                    <strong>{{ $material->title }}</strong>
                                    <div class="subject-meta" style="margin-top: 0.3rem;">
                                        <span class="badge badge-accent">{{ strtoupper($material->extension() ?: 'FILE') }}</span>
                                        <span class="badge">{{ $material->humanSize() }}</span>
                                        <span class="muted" style="font-size: 0.78rem;">{{ $material->original_name }}</span>
                                    </div>
                                </div>

                                <div class="actions">
                                    <a class="btn btn-ghost btn-sm" href="{{ route('materials.show', $material) }}">View</a>
                                    <a class="btn btn-primary btn-sm" href="{{ route('materials.download', $material) }}">Download</a>
                                </div>
                            </div>

                            @if ($material->description)
                                <p class="muted" style="font-size: 0.85rem; margin: 0.5rem 0 0;">{{ $material->description }}</p>
                            @endif

                            <details class="topic-edit">
                                <summary>Edit details or delete material</summary>

                                <form method="POST" action="{{ route('materials.update', $material) }}" class="stack" enctype="multipart/form-data">
                                    @csrf
                                    @method('PATCH')

                                    <div class="field">
                                        <label for="material-title-{{ $material->id }}">Material title</label>
                                        <input id="material-title-{{ $material->id }}" name="title" type="text" value="{{ $material->title }}" required>
                                    </div>

                                    <div class="field">
                                        <label for="material-description-{{ $material->id }}">Description (optional)</label>
                                        <textarea id="material-description-{{ $material->id }}" name="description">{{ $material->description }}</textarea>
                                    </div>

                                    <div class="field">
                                        <label for="material-file-{{ $material->id }}">Replace file (optional)</label>
                                        <div class="file-picker">
                                            <input id="material-file-{{ $material->id }}" name="file" type="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.md,.jpg,.jpeg,.png,.webp" class="file-picker-input" data-file-input>
                                            <label for="material-file-{{ $material->id }}" class="btn btn-ghost btn-sm file-picker-button">Upload file</label>
                                            <span class="file-picker-name" data-file-name>No file selected</span>
                                        </div>
                                    </div>

                                    <div class="actions">
                                        <button type="submit" class="btn btn-primary btn-sm">Save material</button>
                                    </div>
                                </form>

                                <form method="POST" action="{{ route('materials.destroy', $material) }}" style="margin-top: 0.6rem;" data-confirm="Delete this material and its file?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete material</button>
                                </form>
                            </details>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="card">
            <h2>Upload material</h2>
            <p class="muted" style="font-size: 0.85rem;">Files are stored in private storage, not in a public folder.</p>

            <form method="POST" action="{{ route('materials.store', $subject) }}" class="stack" enctype="multipart/form-data">
                @csrf

                <div class="field">
                    <label for="material-title">Material title</label>
                    <input id="material-title" name="title" type="text" value="{{ old('title') }}" required placeholder="E.g. Module 1 — Introduction">
                    @error('title') <small style="color: var(--luma-danger);">{{ $message }}</small> @enderror
                </div>

                <div class="field">
                    <label for="material-description">Description (optional)</label>
                    <textarea id="material-description" name="description" placeholder="Summary of material content">{{ old('description') }}</textarea>
                    @error('description') <small style="color: var(--luma-danger);">{{ $message }}</small> @enderror
                </div>

                <div class="field">
                    <label for="material-file">File</label>
                    <div class="file-picker">
                        <input id="material-file" name="file" type="file" required accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.md,.jpg,.jpeg,.png,.webp" class="file-picker-input" data-file-input>
                        <label for="material-file" class="btn btn-ghost btn-sm file-picker-button">Upload file</label>
                        <span class="file-picker-name" data-file-name>No file selected</span>
                    </div>
                    @error('file') <small style="color: var(--luma-danger);">{{ $message }}</small> @enderror
                </div>

                <button type="submit" class="btn btn-primary">Upload material</button>
            </form>
        </div>
    </div>
    </div>

@push('scripts')
<script>
(function(){
  var panels = document.querySelectorAll('.section-panel');
  var buttons = document.querySelectorAll('.tab-btn');
  function show(tab){
    panels.forEach(function(p){ p.classList.toggle('is-active', p.dataset.section === tab); });
    buttons.forEach(function(b){ b.classList.toggle('is-active', b.dataset.tab === tab); });
    try { localStorage.setItem('luma-subject-tab', tab); } catch(e){}
  }
  var initial = 'topics';
  try { var saved = localStorage.getItem('luma-subject-tab'); if (saved) initial = saved; } catch(e){}
  if (location.hash) { var h = location.hash.replace('#',''); if (h) initial = h; }
  show(initial);
  buttons.forEach(function(b){ b.addEventListener('click', function(){ show(b.dataset.tab); }); });
})();
</script>
@endpush

<style>
.section-panel { display: none; }
.section-panel.is-active { display: block; }
.tab-btn.is-active { background: var(--luma-accent-soft); border-color: var(--luma-accent); color: var(--luma-text); }
</style>
@endsection
