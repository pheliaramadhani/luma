@extends('layouts.app')

@section('title', 'Materials')

@section('content')
    <div class="page-head">
        <div>
            <h1>Materials</h1>
            <p class="muted">Library of material files from all your subjects. All files are stored privately.</p>
        </div>
        <a class="btn btn-ghost" href="{{ route('subjects.index') }}">View subjects</a>
    </div>

    <form method="GET" action="{{ route('materials.index') }}" class="filters" role="search">
        <div class="field" style="flex: 2 1 240px;">
            <label for="material-search">Search materials</label>
            <input id="material-search" name="q" type="search" value="{{ $search }}" placeholder="Title, file name, or description">
        </div>
        <div class="field">
            <label for="material-subject">Subject</label>
            <select id="material-subject" name="subject">
                <option value="">All subjects</option>
                @foreach ($subjects as $subject)
                    <option value="{{ $subject->id }}" @selected($subjectFilter === $subject->id)>{{ $subject->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary btn-sm">Apply</button>
        @if ($search !== '' || $subjectFilter > 0)
            <a href="{{ route('materials.index') }}" class="btn btn-ghost btn-sm">Reset</a>
        @endif
    </form>

    @if ($materials->isEmpty())
        <div class="empty">
            <strong>No materials yet.</strong>
            <p class="muted" style="margin: 0.35rem 0 1rem;">
                Upload files from the subject page. Uploaded materials will appear here.
            </p>
            <a class="btn btn-primary" href="{{ route('subjects.index') }}">Open subjects</a>
        </div>
    @else
        <div class="material-carousel" role="list">
            @foreach ($materials as $material)
                <article class="material-card glass" role="listitem">
                    <div class="material-card-head">
                        <span class="badge badge-accent">{{ strtoupper($material->extension() ?: 'FILE') }}</span>
                        <strong>{{ $material->title }}</strong>
                    </div>
                    @if ($material->description)
                        <small class="muted">{{ \Illuminate\Support\Str::limit($material->description, 80) }}</small>
                    @endif
                    <div class="material-card-meta">
                        <a href="{{ route('subjects.show', $material->subject) }}">{{ $material->subject->name }}</a>
                        <span class="muted">{{ $material->humanSize() }}</span>
                        <span class="muted">{{ $material->created_at?->translatedFormat('d M Y') }}</span>
                    </div>
                    <a class="btn btn-primary btn-sm" href="{{ route('materials.download', $material) }}">Download</a>
                </article>
            @endforeach
        </div>

        {{ $materials->links() }}
    @endif
@endsection