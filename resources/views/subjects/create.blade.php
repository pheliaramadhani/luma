@extends('layouts.app')

@section('title', 'Add Subject')

@section('content')
    <div class="page-head">
        <div>
            <h1>Add Subject</h1>
            <p class="muted">Enter basic subject information. Topics can be added afterwards.</p>
        </div>
        <a class="btn btn-ghost" href="{{ route('subjects.index') }}">Back</a>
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
