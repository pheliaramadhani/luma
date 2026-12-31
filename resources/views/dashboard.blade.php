@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="page-head">
        <div>
            <h1>Hello, {{ $user->name }}</h1>
            <p class="muted">{{ $today }} · Your academic activity summary. All figures are calculated from saved data.</p>
        </div>
        <span class="badge badge-success">{{ $user->status->label() }}</span>
    </div>

    <div class="grid grid-4" style="margin-bottom: 1rem;">
        <div class="stat">
            <span>Subjects</span>
            <strong>{{ $totalSubjects }}</strong>
            <small class="muted">registered</small>
        </div>
        <div class="stat">
            <span>Completed topics</span>
            <strong>{{ $completedTopics }}</strong>
            <small class="muted">of {{ $totalTopics }} topics</small>
        </div>
        <div class="stat">
            <span>Active assignments</span>
            <strong>{{ $activeAssignments }}</strong>
            <small class="muted">{{ $overdueAssignments }} overdue</small>
        </div>
        <div class="stat">
            <span>Upcoming deadlines</span>
            <strong>{{ $upcomingDeadlines }}</strong>
            <small class="muted">within 14 days</small>
        </div>
    </div>

    @if ($totalSubjects === 0)
        <div class="empty" style="margin-bottom: 1rem;">
            <strong>No subjects yet.</strong>
            <p class="muted" style="margin: 0.35rem 0 1rem;">
                Add your first subject, then create learning topics to start tracking progress.
            </p>
            <a class="btn btn-primary" href="{{ route('subjects.create') }}">Add subject</a>
        </div>
    @else
        <div class="dash-layout">
            <div class="dash-main">
                <div class="card" style="display: flex; align-items: center; gap: 1.25rem; flex-wrap: wrap;">
                    <div class="ring" style="--value: {{ $progressPercent }};">
                        <div>
                            <strong>{{ $progressPercent }}%</strong>
                            <small>overall</small>
                        </div>
                    </div>
                    <div style="min-width: 0; flex: 1;">
                        <h2 style="margin-bottom: 0.3rem;">Academic progress</h2>
                        <p class="muted" style="font-size: 0.88rem; margin-bottom: 0.85rem;">
                            Calculated from {{ $completedTopics }} completed topics of {{ $totalTopics }} topics.
                        </p>
                        <div class="progress progress-lg" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $progressPercent }}" aria-label="Academic progress">
                            <span style="width: {{ $progressPercent }}%;"></span>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h2 style="margin: 0;">Monthly progress</h2>
                    <p class="muted" style="font-size: 0.85rem; margin: 0.35rem 0 0.75rem;">Cumulative completed topics over the last 6 months.</p>
                    @php
                        $monthlyMax = max(array_merge($monthlyValues ?? [0], [1]));
                        $monthlyPoints = [];
                        foreach (($monthlyValues ?? []) as $i => $value) {
                            $x = count($monthlyValues ?? []) > 1 ? ($i / (count($monthlyValues) - 1)) * 100 : 50;
                            $y = 100 - (($value / $monthlyMax) * 80) - 10;
                            $monthlyPoints[] = round($x, 2) . "," . round($y, 2);
                        }
                    @endphp
                    <svg viewBox="0 0 100 100" preserveAspectRatio="none" style="width: 100%; height: 160px; display: block;">
                        <polyline points="{{ implode(' ', $monthlyPoints) }}" fill="none" stroke="var(--luma-accent-strong)" stroke-width="2" vector-effect="non-scaling-stroke" />
                    </svg>
                    <div style="display: grid; grid-template-columns: repeat({{ count($monthlyLabels ?? []) }}, minmax(0, 1fr)); gap: 0.25rem; margin-top: 0.5rem; text-align: center; font-size: 0.75rem; color: var(--luma-muted);">
                        @foreach (($monthlyLabels ?? []) as $label)
                            <span>{{ $label }}</span>
                        @endforeach
                    </div>
                </div>

                <div class="card">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; margin-bottom: 0.85rem; flex-wrap: wrap;">
                        <h2 style="margin: 0;">Recent subjects</h2>
                        <a href="{{ route('subjects.index') }}" style="font-size: 0.85rem;">View all</a>
                    </div>

                    <div class="stack">
                        @foreach ($recentSubjects as $subject)
                            <div class="subject-card">
                                <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; flex-wrap: wrap;">
                                    <a href="{{ route('subjects.show', $subject) }}"><strong>{{ $subject->name }}</strong></a>
                                    <span class="muted" style="font-size: 0.82rem;">{{ $subject->progressPercent() }}%</span>
                                </div>
                                <div class="progress">
                                    <span style="width: {{ $subject->progressPercent() }}%;"></span>
                                </div>
                                <small class="muted">
                                    {{ $subject->completedTopicsCount() }} of {{ $subject->topics_count }} topics completed
                                </small>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-2" style="align-items: start;">
                    <div class="card">
                        <h2>In progress</h2>

                        @if ($activeTopics->isEmpty())
                            <div class="empty" style="padding: 1.5rem 1rem; margin-top: 0.75rem;">
                                No topics are currently in progress.
                            </div>
                        @else
                            <div class="stack" style="margin-top: 0.75rem;">
                                @foreach ($activeTopics as $topic)
                                    <div class="subject-card" >
                                        <a href="{{ route('subjects.show', $topic->subject) }}"><strong>{{ $topic->title }}</strong></a>
                                        <div class="subject-meta">
                                            <span class="badge badge-accent">{{ $topic->subject->name }}</span>
                                            <span class="badge badge-warning">{{ $topic->status->label() }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="card">
                        <h2>Recent activity</h2>
                        <div class="stack" style="margin-top: 0.75rem;">
                            @foreach ($recentAssignments as $assignment)
                                <div class="subject-card" >
                                    <a href="{{ route('subjects.show', $assignment->subject) }}"><strong>{{ $assignment->title }}</strong></a>
                                    <div class="subject-meta">
                                        <span class="badge">{{ $assignment->subject->name }}</span>
                                        <span class="{{ $assignment->status->badgeClass() }}">{{ $assignment->status->label() }}</span>
                                        <span class="badge {{ $assignment->isOverdue() ? 'badge-danger' : '' }}">
                                            {{ $assignment->deadline->translatedFormat('d M Y') }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach

                            @foreach ($recentMaterials as $material)
                                <div class="subject-card" >
                                    <a href="{{ route('materials.download', $material) }}"><strong>{{ $material->title }}</strong></a>
                                    <div class="subject-meta">
                                        <span class="badge">{{ $material->subject->name }}</span>
                                        <span class="badge badge-accent">{{ strtoupper($material->extension() ?: 'FILE') }}</span>
                                        <span class="muted" style="font-size: 0.78rem;">New materials uploaded</span>
                                    </div>
                                </div>
                            @endforeach

                            @if ($recentAssignments->isEmpty() && $recentMaterials->isEmpty())
                                <div class="muted" style="font-size: 0.85rem;">No recent activity.</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="dash-side">
                <div class="card">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; margin-bottom: 0.85rem; flex-wrap: wrap;">
                        <h2 style="margin: 0;">Upcoming assignments</h2>
                        @if ($overdueAssignments > 0)
                            <span class="badge badge-danger">{{ $overdueAssignments }} overdue assignments</span>
                        @endif
                    </div>

                    @if ($upcomingAssignments->isEmpty())
                        <div class="empty" style="padding: 1.5rem 1rem;">
                            No upcoming assignments.
                        </div>
                    @else
                        <div class="stack">
                            @foreach ($upcomingAssignments as $assignment)
                                <div class="subject-card" >
                                    <a href="{{ route('subjects.show', $assignment->subject) }}"><strong>{{ $assignment->title }}</strong></a>
                                    <div class="subject-meta">
                                        <span class="badge">{{ $assignment->subject->name }}</span>
                                        <span class="{{ $assignment->status->badgeClass() }}">{{ $assignment->status->label() }}</span>
                                        <span class="badge badge-accent">Deadline {{ $assignment->deadline->translatedFormat('d M Y, H:i') }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div style="margin-top: 0.85rem;">
                        <a class="btn btn-ghost btn-sm" href="{{ route('assignments.index') }}">All assignments</a>
                    </div>
                </div>

                <div class="card">
                    <h2>Study plans</h2>
                    @if ($upcomingPlans->isEmpty())
                        <div class="empty" style="padding: 1.5rem 1rem; margin-top: 0.75rem;">
                            No upcoming study plans.
                        </div>
                    @else
                        <div class="stack" style="margin-top: 0.75rem;">
                            @foreach ($upcomingPlans as $plan)
                                <div class="subject-card" >
                                    <strong>{{ $plan->title }}</strong>
                                    <div class="subject-meta">
                                        <span class="badge badge-accent">{{ $plan->subject->name }}</span>
                                        <span class="badge">{{ $plan->start_at->translatedFormat('d M Y, H:i') }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div style="margin-top: 0.85rem;">
                        <a class="btn btn-ghost btn-sm" href="{{ route('planner.index') }}">Open planner</a>
                    </div>
                </div>

                <div class="card">
                    <h2>Shortcuts</h2>
                    <div class="stack" style="margin-top: 0.75rem; gap: 0.5rem;">
                        <a class="side-link" style="border: 1px solid var(--luma-border); border-radius: 12px;" href="{{ route('materials.index') }}">
                            Material library
                        </a>
                        <a class="side-link" style="border: 1px solid var(--luma-border); border-radius: 12px;" href="{{ route('progress.index') }}">
                            Academic progress
                        </a>
                        <a class="side-link" style="border: 1px solid var(--luma-border); border-radius: 12px;" href="{{ route('subjects.create') }}">
                            Add subject
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
