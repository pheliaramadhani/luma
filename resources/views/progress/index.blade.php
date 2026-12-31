@extends('layouts.app')

@section('title', 'Academic Progress')

@section('content')
    <div class="page-head">
        <div>
            <h1>Academic Progress</h1>
            <p class="muted">Percentage is calculated from completed topics per subject, not from the number of files.</p>
        </div>
        <a class="btn btn-ghost" href="{{ route('subjects.index') }}">Manage topics</a>
    </div>

    <div class="grid grid-2" style="align-items: start; margin-bottom: 1rem;">
        <div class="card" style="display: flex; align-items: center; gap: 1.25rem; flex-wrap: wrap;">
            <div class="ring" style="--value: {{ $progressPercent }};">
                <div>
                    <strong>{{ $progressPercent }}%</strong>
                    <small>overall</small>
                </div>
            </div>
            <div style="min-width: 0; flex: 1;">
                <h2 style="margin-bottom: 0.35rem;">Overall progress</h2>
                <p class="muted" style="font-size: 0.88rem; margin-bottom: 0.85rem;">
                    {{ $completedTopics }} of {{ $totalTopics }} topics completed.
                </p>
                <div class="grid grid-2" style="gap: 0.6rem;">
                    <div class="stat" style="padding: 0.7rem 0.85rem;">
                        <span>Completed topics</span>
                        <strong style="font-size: 1.3rem;">{{ $completedTopics }}</strong>
                    </div>
                    <div class="stat" style="padding: 0.7rem 0.85rem;">
                        <span>In progress</span>
                        <strong style="font-size: 1.3rem;">{{ $inProgressTopics }}</strong>
                    </div>
                    <div class="stat" style="padding: 0.7rem 0.85rem;">
                        <span>Not started</span>
                        <strong style="font-size: 1.3rem;">{{ $notStartedTopics }}</strong>
                    </div>
                    <div class="stat" style="padding: 0.7rem 0.85rem;">
                        <span>Not completed</span>
                        <strong style="font-size: 1.3rem;">{{ $remainingTopics }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <h2>Topics in progress</h2>
            @if ($inProgressList->isEmpty())
                <div class="empty" style="padding: 1.4rem 1rem; margin-top: 0.75rem;">
                    No topics are currently in progress.
                </div>
            @else
                <div class="stack" style="margin-top: 0.75rem;">
                    @foreach ($inProgressList as $topic)
                        <div class="subject-card" >
                            <a href="{{ route('subjects.show', $topic->subject) }}"><strong>{{ $topic->title }}</strong></a>
                            <div class="subject-meta">
                                <span class="badge badge-accent">{{ $topic->subject->name }}</span>
                                <span class="badge badge-warning">In Progress</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="page-head" style="margin-top: 1.5rem; margin-bottom: 0.85rem;">
        <div>
            <h2 style="margin: 0;">By subject</h2>
            <p class="muted" style="font-size: 0.85rem; margin: 0.25rem 0 0;">Progress for each subject is calculated from completed topics inside it.</p>
        </div>
    </div>

    @if ($subjects->isEmpty())
        <div class="empty">
            <strong>No subjects yet.</strong>
            <p class="muted" style="margin: 0.35rem 0 1rem;">Add subjects and topics to see progress.</p>
            <a class="btn btn-primary" href="{{ route('subjects.create') }}">Add subject</a>
        </div>
    @else
        <div class="topic-list">
            @foreach ($subjects as $subject)
                @php
                    $total = $subject->topics_count;
                    $completed = $subject->completed_topics_count;
                    $percent = $total > 0 ? (int) round(($completed / $total) * 100) : 0;
                @endphp
                <div class="topic-item">
                    <div class="topic-item-head">
                        <div>
                            <strong>{{ $subject->name }}</strong>
                            <div class="subject-meta" style="margin-top: 0.3rem;">
                                @if ($subject->code)
                                    <span class="badge badge-accent">{{ $subject->code }}</span>
                                @endif
                                @if ($subject->semester)
                                    <span class="badge">Semester {{ $subject->semester }}</span>
                                @endif
                            </div>
                        </div>
                        <div style="text-align: right;">
                            <strong style="font-family: var(--luma-font-display); font-weight: 500; font-size: 1.35rem;">{{ $percent }}%</strong>
                            <small class="muted" style="display: block;">{{ $completed }}/{{ $total }} topics</small>
                        </div>
                    </div>
                    <div class="progress" style="margin-top: 0.6rem;">
                        <span style="width: {{ $percent }}%;"></span>
                    </div>
                    <div class="subject-meta" style="margin-top: 0.5rem;">
                        <span class="badge">{{ $subject->in_progress_topics_count }} in progress</span>
                        @if ($subject->assignments_count > 0)
                            <span class="badge">{{ $subject->completed_assignments_count }}/{{ $subject->assignments_count }} assignments completed</span>
                        @endif
                        <a class="btn btn-ghost btn-sm" href="{{ route('subjects.show', $subject) }}">Open</a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
