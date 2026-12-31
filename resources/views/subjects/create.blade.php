@extends('layouts.app')

@section('title', 'Add Subject')

@section('content')
    <div style="margin-bottom: 0.75rem; display: flex; justify-content: flex-start;">
        <a class="icon-btn" href="{{ route('subjects.index') }}" aria-label="Back" title="Back" style="text-decoration: none;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M15 18l-6-6 6-6"/></svg>
        </a>
    </div>
    <div class="page-head">
        <div>
            <h1>Add Subject</h1>
            <p class="muted">Enter basic subject information. Topics can be added afterwards.</p>
        </div>
    </div>

    <div class="card" style="max-width: 640px;">
        <form method="POST" action="{{ route('subjects.store') }}" class="stack" novalidate>
            @csrf
            @include('subjects._form')

            <div class="actions">
                <button type="submit" class="btn btn-primary">Save subject</button>
                <a class="btn btn-ghost" href="{{ route('subjects.index') }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection
