@extends('layouts.app')

@section('title', 'Edit Subject')

@section('content')
    <div style="margin-bottom: 0.75rem; display: flex; justify-content: flex-start;">
        <a class="icon-btn" href="{{ route('subjects.show', $subject) }}" aria-label="Back" title="Back" style="text-decoration: none;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M15 18l-6-6 6-6"/></svg>
        </a>
    </div>
    <div class="page-head">
        <div>
            <h1>Edit Subject</h1>
            <p class="muted">{{ $subject->name }}</p>
        </div>
    </div>

    <div class="card" style="max-width: 640px;">
        <form method="POST" action="{{ route('subjects.update', $subject) }}" class="stack" novalidate>
            @csrf
            @method('PATCH')
            @include('subjects._form')

            <div class="actions">
                <button type="submit" class="btn btn-primary">Save changes</button>
                <a class="btn btn-ghost" href="{{ route('subjects.show', $subject) }}">Cancel</a>
            </div>
        </form>
    </div>

    <div class="card" style="max-width: 640px; margin-top: 1rem; border-color: rgba(255, 143, 163, 0.3);">
        <h2 style="font-size: 1rem;">Delete subject</h2>
        <p class="muted" style="font-size: 0.85rem;">
            All topics in this subject will also be deleted and cannot be restored.
        </p>
        <form method="POST" action="{{ route('subjects.destroy', $subject) }}" data-confirm="Delete this subject and all of its topics?">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">Delete subject</button>
        </form>
    </div>
@endsection
