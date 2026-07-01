@extends('layout.app')

@section('content')

<h3 class="mt-3">Setting</h3>

<div class="row">
    <div class="col-12">
        @if (!empty(session('success')))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>   
        @endif

        @if ($errors->has('email'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ $errors->first('email') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div> 
        @endif

        @if ($errors->has('current_password'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ $errors->first('current_password') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div> 
        @endif

        @if (session('account_deleted'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('account_deleted') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div> 
        @endif
    </div>

    <!-- Profile Information -->
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5><b>Profile Information</b></h5>
            </div>
            <div class="card-body">
                @php
                  $user = Auth::user(); 
                  $instructor = $user->instructor;
                @endphp
                
                <a href="{{ route('instructors.edit', $instructor->id ) }}" class="btn btn-sm btn-warning">Edit</a>
            </div>
        </div>
    </div>

    <!-- Password Settings -->
    <div class="col-12 my-2">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5><b>Change Password</b></h5>
            </div>
            <div class="card-body">
                @if (session('password_success'))
                    <div class="alert mt-4 alert-success alert-dismissible fade show">
                        {{ session('password_success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($errors->has('current_password'))
                    <div class="alert mt-4 alert-danger alert-dismissible fade show">
                        {{ $errors->first('current_password') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if ($errors->has('email'))
                    <div class="alert mt-4 alert-danger alert-dismissible fade show">
                        {{ $errors->first('email') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <form method="POST" action="{{ url('/instructor/settings/password') }}">
                    @csrf
                    <label for="" class="mb-1">Email</label>
                    <input type="email" id="email" name="email" class="form-control mb-2" required>

                    <label for="current_password" class="mb-1">Current Password</label>
                    <input type="password" id="current_password" name="current_password" class="form-control mb-2" required>

                    <label for="new_password" class="mb-1">New Password</label>
                    <input type="password" id="new_password" name="new_password" class="form-control mb-2" required>

                    <label for="confirm_password" class="mb-1">Confirm New Password</label>
                    <input type="password" id="confirm_password" name="new_password_confirmation" class="form-control mb-2" required>

                    <button type="submit" class="btn btn-primary">Change Password</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Account Deletion -->
    <div class="col-12 mb-2">
        <div class="card">
            <div class="card-header bg-danger text-white">
                <h5><b>Delete Account</b></h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ url('/instructor/settings/delete') }}">
                    @csrf
                    @method('DELETE')
                    
                    <label for="current_password" class="mb-1">Current Password</label>
                    <input type="password" id="current_password" name="current_password" class="form-control mb-2" required>

                    <p>Once you delete your account, there is no going back. Please be certain.</p>
                    <button type="submit" class="btn btn-danger">Delete Account</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
