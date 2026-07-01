@extends('layout.app')

@section('content')

<div class="container my-5">

    <div class="card p-4">

        <div class="row mb-3">
            <div class="col-md-6">
                <h3>Edit Faculty</h3> 
            </div>
    
            <div class="col-md-6" style="text-align: right">
                <a href="{{ route('faculties.index') }}" class="btn btn-secondary">Cancel</a>
            </div>   
        </div>

        <form action="{{ route('faculties.update', $faculty->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Faculty Name</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ $faculty->name }}" required>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
        
    </div>

</div>

@endsection