<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    <style>
        body { font-family: 'Poppins', sans-serif; }
        header { background: #003366; padding: 10px 0; color: #fff; }
        .hero { background: linear-gradient(90deg, #4e54c8, #8f94fb); color: #fff; padding: 100px 0; text-align: center; }
        .feature i { font-size: 40px; color: #4e54c8; }
        .cta-section { background: #ff4b2b; color: #fff; padding: 40px 0; text-align: center; }
        footer { background: #111; color: #fff; padding: 20px; text-align: center; }
        .btn-custom { background-color: #fcaf45; color: #fff; }
        .btn-custom:hover { background-color: #fff; color: #fcaf45; }
    </style>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
        <!-- Header Section -->
    <header class="container-fluid">
        <div class="container d-flex justify-content-between align-items-center">
            <h4 style="margin-left: 0;"><a href="{{route('public')}}" style="text-decoration: none; color:white;">Nangarhar University Research Department</a></h4>
            <nav>
                <a href="{{ route('home') }}" class="text-white me-3">Home</a>
                <a href="#" class="text-white me-3">About</a>
                <a href="#" class="text-white me-3">Research</a>
                <a href="#" class="text-white me-3">Contact</a>
                <a href="/login" class="btn btn-light me-2">Sign In</a>
                <a href="/register" class="btn btn-custom">Sign Up</a>
            </nav>
        </div>
    </header>
</body>
</html>