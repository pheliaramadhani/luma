@extends('layouts.app')

@section('title', 'Study Planner')

@section('content')
    <div class="page-head">
        <div>
            <h1>Study Planner</h1>
            <p class="muted">Schedule study sessions per subject. Assignment deadlines are also shown in the calendar.</p>
        </div>
        <a class="btn btn-ghost" href="{{ route('subjects.index') }}">Subjects</a>
    </div>

    <div class="dash-layout">
        <div class="dash-main">
            <div class="card" style="margin-bottom: 1.5rem;">
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; flex-wrap: wrap; margin-bottom: 0.85rem;">
                    <div>
                        <h2 style="margin: 0;">{{ $month->translatedFormat('F Y') }}</h2>
                        <small class="muted">{{ count($monthPlans) }} plans this month</small>
                    </div>
                    <div class="actions">
                        <a class="btn btn-ghost btn-sm" href="{{ route('planner.index', ['month' => $prevMonth]) }}">Previous month</a>
                        <a class="btn btn-ghost btn-sm" href="{{ route('planner.index') }}">Today</a>
                        <a class="btn btn-ghost btn-sm" href="{{ route('planner.index', ['month' => $nextMonth]) }}">Next month</a>
                    </div>
                </div>

                <div class="calendar-grid">
                    @foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $dayName)
                        <div class="calendar-head">{{ $dayName }}</div>
                    @endforeach

                    @foreach ($days as $day)
                        <div class="calendar-cell {{ $day['inMonth'] ? '' : 'is-empty' }} {{ $day['isToday'] ? 'is-today' : '' }}">
                            <span class="calendar-day">{{ $day['date']->format('j') }}</span>
                            @foreach ($day['plans'] as $plan)
                                <span class="calendar-event {{ $plan->status->isCompleted() ? 'is-done' : '' }}" title="{{ $plan->title }}">
                                    {{ $plan->title }}
                                </span>
                            @endforeach
                            @foreach ($day['deadlines'] as $deadline)
                                <span class="calendar-event is-deadline {{ $deadline->deadline->isPast() ? 'is-overdue' : '' }}" title="Deadline: {{ $deadline->title }}">
                                    Assignments: {{ $deadline->title }}
                                </span>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card" style="margin-bottom: 1.5rem;">
                <h2>Plans this month</h2>
                @if ($monthPlans->isEmpty())
                    <div class="empty" style="padding: 1.4rem 1rem; margin-top: 0.75rem;">
                        No study plans this month.
                    </div>
                @else
                    <div class="topic-list" style="margin-top: 0.75rem;">
                        @foreach ($monthPlans as $plan)
                            <div class="topic-item">
                                <div class="topic-item-head">
                                    <div>
                                        <strong>{{ $plan->title }}</strong>
                                        <div class="subject-meta" style="margin-top: 0.3rem;">
                                            <span class="{{ $plan->status->badgeClass() }}">{{ $plan->status->label() }}</span>
                                            <a class="badge badge-accent" href="{{ route('subjects.show', $plan->subject) }}">{{ $plan->subject->name }}</a>
                                            <span class="badge">{{ $plan->start_at->translatedFormat('d M Y, H:i') }} – {{ $plan->end_at->translatedFormat('H:i') }}</span>
                                        </div>
                                    </div>

                                    <div class="actions">
                                        <form method="POST" action="{{ route('planner.status', $plan) }}" class="topic-status-form">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" aria-label="Status for {{ $plan->title }}">
                                                @foreach ($statuses as $statusOption)
                                                    <option value="{{ $statusOption->value }}" @selected($plan->status === $statusOption)>{{ $statusOption->label() }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="btn btn-ghost btn-sm">Change status</button>
                                        </form>
                                    </div>
                                </div>

                                @if ($plan->notes)
                                    <p class="muted" style="font-size: 0.85rem; margin: 0.5rem 0 0;">{{ $plan->notes }}</p>
                                @endif

                                <details class="topic-edit">
                                    <summary>Edit details or delete plan</summary>

                                    <form method="POST" action="{{ route('planner.update', $plan) }}" class="stack">
                                        @csrf
                                        @method('PATCH')

                                        <div class="field">
                                            <label for="plan-subject-{{ $plan->id }}">Subject</label>
                                            <select id="plan-subject-{{ $plan->id }}" disabled>
                                                <option>{{ $plan->subject->name }}</option>
                                            </select>
                                        </div>

                                        <div class="field">
                                            <label for="plan-title-{{ $plan->id }}">Plan title</label>
                                            <input id="plan-title-{{ $plan->id }}" name="title" type="text" value="{{ $plan->title }}" required>
                                        </div>

                                        <div class="field">
                                            <label for="plan-notes-{{ $plan->id }}">Notes (optional)</label>
                                            <textarea id="plan-notes-{{ $plan->id }}" name="notes">{{ $plan->notes }}</textarea>
                                        </div>

                                        <div class="grid grid-2">
                                            <div class="field">
                                                <label for="plan-start-{{ $plan->id }}">Start</label>
                                                <input id="plan-start-{{ $plan->id }}" name="start_at" type="datetime-local" value="{{ $plan->start_at->format('Y-m-d\\TH:i') }}" required>
                                            </div>
                                            <div class="field">
                                                <label for="plan-end-{{ $plan->id }}">End</label>
                                                <input id="plan-end-{{ $plan->id }}" name="end_at" type="datetime-local" value="{{ $plan->end_at->format('Y-m-d\\TH:i') }}" required>
                                            </div>
                                        </div>

                                        <div class="field">
                                            <label for="plan-status-{{ $plan->id }}">Status</label>
                                            <select id="plan-status-{{ $plan->id }}" name="status" required>
                                                @foreach ($statuses as $statusOption)
                                                    <option value="{{ $statusOption->value }}" @selected($plan->status === $statusOption)>{{ $statusOption->label() }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="actions">
                                            <button type="submit" class="btn btn-primary btn-sm">Save changes</button>
                                        </div>
                                    </form>

                                    <form method="POST" action="{{ route('planner.destroy', $plan) }}" style="margin-top: 0.6rem;" data-confirm="Delete this study plan?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete plan</button>
                                    </form>
                                </details>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="dash-side">
            <div class="card" style="margin-bottom: 1.5rem;">
                <h2>Add study plans</h2>
                <p class="muted" style="font-size: 0.85rem;">Choose a subject and set the study time.</p>

                <form method="POST" action="{{ route('planner.store') }}" class="stack" novalidate>
                    @csrf

                    <div class="field">
                        <label for="new-plan-subject">Subject</label>
                        <select id="new-plan-subject" name="subject_id" required>
                            <option value="">Choose a subject</option>
                            @foreach ($subjects as $subject)
                                <option value="{{ $subject->id }}" @selected(old('subject_id') == $subject->id)>{{ $subject->name }}</option>
                            @endforeach
                        </select>
                        @error('subject_id') <small style="color: var(--luma-danger);">{{ $message }}</small> @enderror
                    </div>

                    <div class="field">
                        <label for="new-plan-title">Plan title</label>
                        <input id="new-plan-title" name="title" type="text" value="{{ old('title') }}" required placeholder="E.g. Review Chapter 3">
                        @error('title') <small style="color: var(--luma-danger);">{{ $message }}</small> @enderror
                    </div>

                    <div class="field">
                        <label for="new-plan-notes">Notes (optional)</label>
                        <textarea id="new-plan-notes" name="notes" placeholder="Focus or material to study">{{ old('notes') }}</textarea>
                        @error('notes') <small style="color: var(--luma-danger);">{{ $message }}</small> @enderror
                    </div>

                    <div class="field">
                        <label for="new-plan-start">Start</label>
                        <input id="new-plan-start" name="start_at" type="datetime-local" value="{{ old('start_at') }}" required>
                        @error('start_at') <small style="color: var(--luma-danger);">{{ $message }}</small> @enderror
                    </div>

                    <div class="field">
                        <label for="new-plan-end">End</label>
                        <input id="new-plan-end" name="end_at" type="datetime-local" value="{{ old('end_at') }}" required>
                        @error('end_at') <small style="color: var(--luma-danger);">{{ $message }}</small> @enderror
                    </div>

                    <div class="field">
                        <label for="new-plan-status">Status</label>
                        <select id="new-plan-status" name="status" required>
                            @foreach ($statuses as $statusOption)
                                <option value="{{ $statusOption->value }}" @selected(old('status', 'planned') === $statusOption->value)>{{ $statusOption->label() }}</option>
                            @endforeach
                        </select>
                        @error('status') <small style="color: var(--luma-danger);">{{ $message }}</small> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Add plan</button>
                </form>
            </div>

            <div class="card" style="margin-bottom: 1.5rem;">
                <h2>Upcoming plans</h2>
                @if ($upcomingPlans->isEmpty())
                    <div class="empty" style="padding: 1.4rem 1rem; margin-top: 0.75rem;">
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
                                    <span class="{{ $plan->status->badgeClass() }}">{{ $plan->status->label() }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
