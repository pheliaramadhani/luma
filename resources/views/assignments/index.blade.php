@extends('layouts.app')

@section('title', 'Assignments')

@section('content')
    <div class="page-head">
        <div>
            <h1>Assignments</h1>
            <p class="muted">All assignments from all subjects, sorted by nearest deadline.</p>
        </div>
        <a class="btn btn-ghost" href="{{ route('subjects.index') }}">Add from subjects</a>
    </div>

    <div class="grid grid-3" style="margin-bottom: 1rem;">
        <div class="stat">
            <span>Not completed</span>
            <strong>{{ $totalOpen }}</strong>
        </div>
        <div class="stat">
            <span>Overdue</span>
            <strong style="color: {{ $totalOverdue > 0 ? 'var(--luma-danger)' : 'inherit' }};">{{ $totalOverdue }}</strong>
        </div>
        <div class="stat">
            <span>Completed</span>
            <strong>{{ $totalCompleted }}</strong>
        </div>
    </div>

    <form method="GET" action="{{ route('assignments.index') }}" class="filters" role="search">
        <div class="field" style="flex: 2 1 220px;">
            <label for="assignment-search">Search assignments</label>
            <input id="assignment-search" name="q" type="search" value="{{ $search }}" placeholder="Title or description">
        </div>
        <div class="field">
            <label for="assignment-subject">Subject</label>
            <select id="assignment-subject" name="subject">
                <option value="">All subjects</option>
                @foreach ($subjects as $subject)
                    <option value="{{ $subject->id }}" @selected($subjectFilter === $subject->id)>{{ $subject->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="assignment-status">Status</label>
            <select id="assignment-status" name="status">
                <option value="">All statuses</option>
                @foreach ($statuses as $statusOption)
                    <option value="{{ $statusOption->value }}" @selected($statusFilter === $statusOption->value)>{{ $statusOption->label() }}</option>
                @endforeach
            </select>
        </div>
        <div class="field" style="flex: 0 1 auto;">
            <label for="assignment-filter">Deadline</label>
            <select id="assignment-filter" name="filter">
                <option value="">All</option>
                <option value="overdue" @selected($overdueFilter)>Overdue only</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary btn-sm">Apply</button>
        @if ($search !== '' || $subjectFilter > 0 || $statusFilter !== '' || $overdueFilter)
            <a href="{{ route('assignments.index') }}" class="btn btn-ghost btn-sm">Reset</a>
        @endif
    </form>

    @if ($assignments->isEmpty())
        <div class="empty">
            <strong>No matching assignments.</strong>
            <p class="muted" style="margin: 0.35rem 0 1rem;">
                Add assignments from the subject detail page, or change the search filter.
            </p>
            <a class="btn btn-primary" href="{{ route('subjects.index') }}">Open subjects</a>
        </div>
    @else
        <div class="topic-list">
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
                                <a class="badge badge-accent" href="{{ route('subjects.show', $assignment->subject) }}">{{ $assignment->subject->name }}</a>
                            </div>
                        </div>

                        <div class="actions">
                            <form method="POST" action="{{ route('assignments.status', $assignment) }}" class="topic-status-form">
                                @csrf
                                @method('PATCH')
                                <select name="status" aria-label="Status for {{ $assignment->title }}">
                                    @foreach ($statuses as $statusOption)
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
                </div>
            @endforeach
        </div>

        {{ $assignments->links() }}
    @endif
@endsection
