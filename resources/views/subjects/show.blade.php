@extends('layouts.app')

@section('content')
<h1>{{ $subject->name }}</h1>

<div class="mb-3">
    <a href="{{ route('grades.create', ['subject_id' => $subject->id]) }}" class="btn btn-success">Add Graded Activity</a>
    <a href="{{ route('subjects.index') }}" class="btn btn-secondary">Back</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Activity Type</th>
            <th>Grade</th>
            <th>Date</th>
            <th>Note</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($subject->grades as $grade)
            <tr>
                <td>{{ $grade->id }}</td>
                <td>{{ $grade->activity_type }}</td>
                <td>{{ $grade->grade }}</td>
                <td>{{ $grade->activity_date }}</td>
                <td>{{ $grade->note }}</td>
                <td class="d-flex gap-2">
                    <a href="{{ route('grades.edit', $grade->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('grades.destroy', $grade->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">No graded activities yet.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection