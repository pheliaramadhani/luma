@extends('layouts.app')

@section('title', 'Search')

@section('content')
    <div class="page-head">
        <div>
            <h1>Search</h1>
            <p class="muted" style="margin: 0;">Find subjects, materials, and assignments.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('search') }}" class="filters" role="search">
        <div class="field" style="flex: 2 1 240px;">
            <label for="global-search">Search</label>
            <input id="global-search" name="q" type="search" value="{{ $query }}" placeholder="Subject, material, or assignment">
        </div>
        <button type="submit" class="btn btn-primary btn-sm">Search</button>
    </form>

    @if ($query === '')
        <div class="empty">
            <strong>Start typing to search.</strong>
        </div>
    @else
        <div class="grid subject-layout">
            <div class="card">
                <h2>Subjects</h2>
                @if ($subjects->isEmpty())
                    <p class="muted">No subjects found.</p>
                @else
                    <div class="topic-list">
                        @foreach ($subjects as $subject)
                            <a class="topic-item" href="{{ route('subjects.show', $subject) }}" style="text-decoration: none; display: block;">
                                <strong>{{ $subject->name }}</strong>
                                @if ($subject->code)<span class="badge badge-accent">{{ $subject->code }}</span>@endif
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="card">
                <h2>Materials</h2>
                @if ($materials->isEmpty())
                    <p class="muted">No materials found.</p>
                @else
                    <div class="topic-list">
                        @foreach ($materials as $material)
                            <a class="topic-item" href="{{ route('materials.show', $material) }}" style="text-decoration: none; display: block;">
                                <strong>{{ $material->title }}</strong>
                                <small class="muted">{{ $material->subject->name }}</small>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="card" style="margin-top: 1.25rem;">
            <h2>Assignments</h2>
            @if ($assignments->isEmpty())
                <p class="muted">No assignments found.</p>
            @else
                <div class="topic-list">
                    @foreach ($assignments as $assignment)
                        <a class="topic-item" href="{{ route('subjects.show', $assignment->subject) }}" style="text-decoration: none; display: block;">
                            <strong>{{ $assignment->title }}</strong>
                            <small class="muted">{{ $assignment->subject->name }} · {{ $assignment->deadline->translatedFormat('d M Y') }}</small>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    @endif
@endsection
