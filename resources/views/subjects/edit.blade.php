@extends('layouts.app')

@section('content')
<h1>Edit Subject</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('subjects.update', $subject->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Subject Name</label>
        <input type="text" name="name" class="form-control" value="{{ $subject->name }}">
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="{{ route('subjects.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection