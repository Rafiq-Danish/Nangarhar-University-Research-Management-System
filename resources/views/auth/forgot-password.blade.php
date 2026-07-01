
<!-- resources/views/auth/login.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Research Department - Sign In</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom Styles -->
    <style>
        body {
            background-color: #f4f4f4;
            font-family: 'Poppins', sans-serif;
        }

        .container {
            margin-top: 100px;
        }

        .card {
            border: none;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background: #003366;
            color: #fff;
            text-align: center;
            font-weight: bold;
            font-size: 24px;
        }

        .btn-custom {
            background-color: #003366;
            color: #fff;
        }

        .btn-custom:hover {
            background-color: #002244;
        }

        a {
            color: #003366;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <!-- Sign In Form -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">

                    {{-- @if (session('status'))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @endif --}}

                    @if(session('status'))
                        <div class="alert mt-3 alert-success alert-dismissible fade show">
                            {{ session('status') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            Gmail is not in the system!
                        </div>
                    @endif
                    <div class="card">
                        <div class="card-header">
                            <h3>Forgot Password</h3>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('password.email') }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="email">Email Address</label>
                                    <input type="email" name="email" id="email" class="form-control mt-1" required>
                                </div>
                                <button type="submit" class="btn btn-custom w-100">Send Password Reset Link</button>
                            </form>
                        </div>
                    </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

