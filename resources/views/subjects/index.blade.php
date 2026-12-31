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
                <div class="card subject-card">
                    <div>
                        <a href="{{ route('subjects.show', $subject) }}"><strong>{{ $subject->name }}</strong></a>
                        <div class="subject-meta" style="margin-top: 0.4rem;">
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

                    <div>
                        <div style="display: flex; justify-content: space-between; font-size: 0.82rem; margin-bottom: 0.3rem;">
                            <span class="muted">{{ $subject->completedTopicsCount() }}/{{ $subject->topics_count }} topics completed</span>
                            <span>{{ $subject->progressPercent() }}%</span>
                        </div>
                        <div class="progress">
                            <span style="width: {{ $subject->progressPercent() }}%;"></span>
                        </div>
                    </div>

                    <div class="actions">
                        <a class="btn btn-ghost btn-sm" href="{{ route('subjects.show', $subject) }}">Open</a>
                        <a class="btn btn-ghost btn-sm" href="{{ route('subjects.edit', $subject) }}">Edit</a>
                    </div>
                </div>
            @endforeach
        </div>

        {{ $subjects->links() }}
    @endif
@endsection
