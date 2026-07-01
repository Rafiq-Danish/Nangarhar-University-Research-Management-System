@extends('layout.app')

@section('content')

<div class="container my-5">

    <div class="card p-4">
        <div class="row">
            <div class="col-md-6">
                <h3>Create Faculty</h3> 
            </div>
    
            <div class="col-md-6" style="text-align: right">
                <a href="{{ route('faculties.index') }}" class="btn btn-secondary">Cancel</a>
            </div>   
        </div>

        <form action="{{ route('faculties.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="name" class="">Faculty Name</label>
                <input type="text" class="form-control" placeholder="Enter Facutly Name" id="name" name="name" required>
            </div>
            <button type="submit" class="btn btn-primary">Create</button>
        </form>


    </div> 
    
</div>

@endsection