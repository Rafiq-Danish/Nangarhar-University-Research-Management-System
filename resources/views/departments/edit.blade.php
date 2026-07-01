@extends('layout.app')

@section('content')

<div class="container mt-4">

    <div class="card p-4">
        <div class="row mb-3">
            <div class="col-md-6">
                <h3>Edit Department</h3>
            </div>
            <div class="col-md-6" style="text-align: right">
                <a href="{{ route('departments.index') }}" class="btn btn-secondary">Cancel</a>
            </div>      
        </div>

        <form action="{{ route('departments.update', $department->id) }}" method="POST">
            @csrf @method('PUT')
    
            <div class="form-group mb-2">
                <label>Department Name</label>
                <input type="text" name="name" value="{{ $department->name }}" class="form-control" required>
            </div>
    
            <div class="form-group">
                <label>Faculty</label>
                <select name="faculty_id" class="form-control" required>
                    @foreach ($faculties as $faculty)
                        <option value="{{ $faculty->id }}" {{ $faculty->id == $department->faculty_id ? 'selected' : '' }}>
                            {{ $faculty->name }}
                        </option>
                    @endforeach
                </select>
            </div>
    
            <button type="submit" class="btn btn-primary mt-3">Update</button>
        </form>
    </div>
    
</div>

@endsection