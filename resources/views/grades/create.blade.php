@extends('layouts.app')

@section('content')
<h1>Add Graded Activity</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('grades.store') }}" method="POST">
    @csrf

    <input type="hidden" name="subject_id" value="{{ request('subject_id') }}">

    <div class="mb-3">
        <label class="form-label">Activity Type</label>
        <input type="text" name="activity_type" class="form-control" placeholder="Homework, Activity, Quick Test, Midterm...">
    </div>

    <div class="mb-3">
        <label class="form-label">Grade</label>
        <input type="number" step="0.01" name="grade" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Date</label>
        <input type="date" name="activity_date" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Note (optional)</label>
        <textarea name="note" class="form-control" rows="4"></textarea>
    </div>

    <button class="btn btn-success">Save</button>
    <a href="{{ route('subjects.show', request('subject_id')) }}" class="btn btn-secondary">Back</a>
</form>
@endsection