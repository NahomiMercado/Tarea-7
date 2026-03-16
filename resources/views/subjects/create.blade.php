@extends('layouts.app')

@section('content')
<h1>Add Subject</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('subjects.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Subject Name</label>
        <input type="text" name="name" class="form-control">
    </div>
    <button class="btn btn-success">Save</button>
    <a href="{{ route('subjects.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection