@extends('layout.app')

@section('content')

<div class="container mt-4">

    <div class="card p-4">
        <div class="row mb-3">
            <div class="col-md-6">
                <h3>Add Department</h3>
            </div>
            <div class="col-md-6" style="text-align: right">
                <a href="{{ route('departments.index') }}" class="btn btn-secondary">Cancel</a>
            </div>    
        </div>

        <form action="{{ route('departments.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Department Name</label>
                <input type="text" name="name" placeholder="Enter Department Name" class="form-control" required>
            </div>
    
            <div class="form-group mt-2">
                <label>Faculty</label>
                <select name="faculty_id" class="form-control" required>
                    <option value="">Select Faculty</option>
                    @foreach ($faculties as $faculty)
                        <option value="{{ $faculty->id }}">{{ $faculty->name }}</option>
                    @endforeach
                </select>
            </div>
    
            <button type="submit" class="btn btn-success mt-3">Create</button>
        </form>

    </div>
    
</div>

@endsection