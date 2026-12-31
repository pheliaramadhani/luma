@extends('layouts.app')

@section('title', 'Materials')

@section('content')
    @php
        $selectedSubject = $subjects->firstWhere('id', $subjectFilter);
    @endphp

    @if ($subjectFilter > 0 && $selectedSubject)
        <div style="margin-bottom: 0.75rem; display: flex; justify-content: flex-start;">
            <a class="icon-btn" href="{{ route('materials.index') }}" aria-label="Back to subjects" title="Back to subjects" style="text-decoration: none;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M15 18l-6-6 6-6"/></svg>
            </a>
        </div>
    @endif

    @php
        $pageHeadColor = ($subjectFilter > 0 && $selectedSubject) ? ($selectedSubject->color ?: '#c9959d') : null;
    @endphp
    <div class="card auth-card" style="margin-bottom: 1rem; width: auto; max-width: none; @if($pageHeadColor) background: radial-gradient(circle at var(--mx, 50%) var(--my, 50%), rgba(255, 255, 255, 0.16), transparent 60%), linear-gradient(135deg, {{ $pageHeadColor }}55, rgba(62, 44, 32, 0.52)); border-color: {{ $pageHeadColor }}66; @endif">
        <div class="page-head" style="margin: 0;">
            <div>
                @if ($subjectFilter > 0 && $selectedSubject)
                    <h1>{{ $selectedSubject->name }} materials</h1>
                @elseif ($search !== '')
                    <h1>Materials</h1>
                    <p class="muted">Search results for materials.</p>
                @else
                    <h1>Materials</h1>
                    <p class="muted">Library of material files from all your subjects. All files are stored privately.</p>
                @endif
            </div>
            <div style="display: flex; flex-direction: column; gap: 0.5rem; align-items: flex-end;">
                @if ($subjectFilter > 0 && $selectedSubject)
                    <details class="color-picker" style="display: inline-block; position: relative;">
                        <summary class="icon-btn" style="cursor: pointer; list-style: none;" aria-label="Color" title="Color">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width: 17px; height: 17px;"><path d="M12 2a10 10 0 0 0 0 20 3 3 0 0 0 3-3 2.5 2.5 0 0 1 2.5-2.5H19a3 3 0 0 0 3-3A10 10 0 0 0 12 2z"/><circle cx="8.5" cy="9" r="1.2" fill="currentColor"/><circle cx="12" cy="7" r="1.2" fill="currentColor"/><circle cx="15.5" cy="9" r="1.2" fill="currentColor"/></svg>
                        </summary>
                        <div class="card auth-card color-picker-panel" style="position: absolute; right: 0; top: calc(100% + 0.5rem); min-width: 220px; z-index: var(--luma-z-dropdown); padding: 0.85rem;">
                            <form method="POST" action="{{ route('subjects.color', $selectedSubject) }}" class="stack">
                                @csrf
                                @method('PATCH')
                                <div class="field">
                                    <label for="subject-color">Subject color</label>
                                    <input type="color" id="subject-color" name="color" value="{{ $selectedSubject->color ?: '#c9959d' }}" aria-label="Color {{ $selectedSubject->name }}">
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm">Save</button>
                            </form>
                        </div>
                    </details>
                @endif
                <a class="btn btn-ghost" href="{{ route('subjects.index') }}">View subjects</a>
            </div>
        </div>
    </div>

    @if ($subjectFilter <= 0 && $search === '')
        @if ($subjects->isEmpty())
            <div class="empty">
                <strong>No subjects yet.</strong>
                <p class="muted" style="margin: 0.35rem 0 1rem;">Create a subject first, then upload materials.</p>
                <a class="btn btn-primary" href="{{ route('subjects.index') }}">Open subjects</a>
            </div>
        @else
            <div class="grid grid-5" style="margin-bottom: 1.25rem; grid-template-columns: repeat(auto-fill, 180px);">
                @foreach ($subjects as $subject)
                    @php
                        $subjectColor = $subject->color ?: '#c9959d';
                    @endphp
                    <a class="subject-card card auth-card" href="{{ route('materials.index', ['subject' => $subject->id]) }}" style="text-decoration: none; color: inherit; width: auto; max-width: none; aspect-ratio: 1 / 1; background: radial-gradient(circle at var(--mx, 50%) var(--my, 50%), rgba(255, 255, 255, 0.18), transparent 60%), linear-gradient(135deg, {{ $subjectColor }}55, rgba(62, 44, 32, 0.52)); border-color: {{ $subjectColor }}66;">
                        <strong>{{ $subject->name }}</strong>
                        <span class="muted" style="font-size: 0.82rem;">{{ $subject->materials()->count() }} materials</span>
                    </a>
                @endforeach
            </div>
        @endif
    @elseif ($subjectFilter > 0 || $search !== '')
        @php
            $selectedSubject = $subjects->firstWhere('id', $subjectFilter);
        @endphp

        <div class="page-head" style="margin-top: 0.5rem; margin-bottom: 0.75rem;">
            <div>
                <h2 style="margin: 0;">{{ $selectedSubject?->name ?? 'Materials' }}</h2>
            </div>
        </div>

        @if ($materials->isEmpty())
            <div class="empty">
                <strong>No materials yet.</strong>
                <p class="muted" style="margin: 0.35rem 0 1rem;">
                    Upload files from the subject page. Uploaded materials will appear here.
                </p>
                @if ($selectedSubject)
                    <a class="btn btn-primary" href="{{ route('subjects.show', $selectedSubject) }}">Open subject</a>
                @endif
            </div>
        @else
            <div class="grid grid-5" role="list" style="grid-template-columns: repeat(auto-fill, 180px);">
                @foreach ($materials as $material)
                    @php
                        $materialColor = $material->subject->color ?: '#c9959d';
                    @endphp
                    <a class="material-card glass auth-card" href="{{ route('materials.show', $material) }}" role="listitem" style="text-decoration: none; color: inherit; width: auto; max-width: none; aspect-ratio: 1 / 1; overflow: auto; display: grid; gap: 0.35rem; background: radial-gradient(circle at var(--mx, 50%) var(--my, 50%), rgba(255, 255, 255, 0.16), transparent 60%), linear-gradient(135deg, {{ $materialColor }}55, rgba(62, 44, 32, 0.52)); border-color: {{ $materialColor }}66;">
                        <div class="material-card-head">
                            <span class="badge badge-accent">{{ strtoupper($material->extension() ?: 'FILE') }}</span>
                            <strong>{{ $material->title }}</strong>
                        </div>
                        @if ($material->description)
                            <small class="muted">{{ \Illuminate\Support\Str::limit($material->description, 80) }}</small>
                        @endif
                        <div class="material-card-meta">
                            <span>{{ $material->subject->name }}</span>
                            <span class="muted">{{ $material->humanSize() }}</span>
                            <span class="muted">{{ $material->created_at?->translatedFormat('d M Y') }}</span>
                        </div>
                    </a>
                @endforeach
            </div>

            {{ $materials->links() }}
        @endif
    @endif
@endsection