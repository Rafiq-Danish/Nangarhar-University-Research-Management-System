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

        @if (session('password_success'))
            <div class="alert alert-success">{{ session('password_success') }}</div>
        @endif
    </div>

    <!-- Password Settings -->
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5><b>Change Password</b></h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ url('/admin/settings/password') }}">
                    @csrf
                    <label for="" class="mb-1">Email</label>
                    <input type="email" id="email" name="email" class="form-control mb-2" required>
                    
                    {{-- <div class="form-group position-relative">
                        <label for="current_password" class="mb-1">Current Password</label>
                        <input type="password" id="current_password" name="current_password" class="form-control mb-2" required>
                        
                        <i class="fas fa-eye toggle-password" onclick="togglePassword()" id="toggleIcon"
                        style="position: absolute; top: 40px; right: 10px; cursor: pointer; color: #aaa;"></i>
                    </div> --}}

                    <div class="form-group position-relative">
                        <label for="password" class="form-label">Password</label>
                        
                        <input type="password" class="form-control pl-4 pr-5" id="password" name="current_password" placeholder="Enter current password" required>

                        <i class="fas fa-eye toggle-password" onclick="togglePassword()" id="toggleIcon"
                        style="position: absolute; top: 40px; right: 10px; cursor: pointer; color: #aaa;"></i>
                    </div>


                    <label for="new_password" class="mb-1">New Password</label>
                    <input type="password" id="new_password" name="new_password" class="form-control mb-2" required>

                    <label for="confirm_password" class="mb-1">Confirm New Password</label>
                    <input type="password" id="confirm_password" name="new_password_confirmation" class="form-control mb-2" required>

                    <button type="submit" class="btn btn-primary">Change Password</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Change Email -->
    <div class="col-12 my-2">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5><b>Change Email</b></h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ url('/admin/settings/email') }}">
                    @csrf

                    <label for="" class="mb-1">Email</label>
                    <input type="email" id="email" name="email" class="form-control mb-2" required>

                    <label for="current_password" class="mb-1">Current Password</label>
                    <input type="password" id="current_password" name="current_password" class="form-control mb-2" required>
                    
                    <label for="" class="mb-1">New Email</label>
                    <input type="new_email" id="new_email" name="new_email" class="form-control mb-2" required>

                    <button type="submit" class="btn btn-primary">Change Email</button>
                </form>
            </div>
        </div>
    </div>

</div>

// password show button script
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById("password");
            const toggleIcon = document.getElementById("toggleIcon");

            const isPassword = passwordInput.type === "password";
            passwordInput.type = isPassword ? "text" : "password";

            toggleIcon.classList.toggle("fa-eye");
            toggleIcon.classList.toggle("fa-eye-slash");
        }
    </script>


@endsection
