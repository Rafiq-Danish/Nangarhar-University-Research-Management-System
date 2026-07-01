<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Research Portal | Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
<style>
        :root {
            --primary: #003366;
            --primary-dark: #002244;
            --accent: #0066cc;
            --light-bg: #f4f4f4;
            --white: #ffffff;
            --text: #333333;
            --border: #dddddd;
            --shadow: 0 8px 30px rgba(0, 51, 102, 0.12);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #f0f5ff 0%, #f4f4f4 100%);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 20px;
            color: var(--text);
        }
        
        .login-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            background: var(--white);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }
        
        .login-left {
            flex: 1;
            background: linear-gradient(to bottom right, var(--primary), var(--primary-dark));
            color: white;
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        .login-left::before {
            content: "";
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
        }
        
        .login-left::after {
            content: "";
            position: absolute;
            bottom: -80px;
            left: -30px;
            width: 250px;
            height: 250px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
        }
        
        .login-right {
            flex: 1;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
            color: var(--white);
            z-index: 2;
        }
        
        .logo i {
            font-size: 32px;
            margin-right: 12px;
        }
        
        .logo h1 {
            font-weight: 700;
            font-size: 26px;
            letter-spacing: 0.5px;
        }
        
        .welcome-title {
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.3;
            z-index: 2;
        }
        
        .welcome-text {
            font-size: 16px;
            line-height: 1.8;
            opacity: 0.9;
            margin-bottom: 30px;
            z-index: 2;
        }
        
        .features {
            margin-top: 30px;
            z-index: 2;
        }
        
        .feature {
            display: flex;
            align-items: flex-start;
            margin-bottom: 20px;
        }
        
        .feature i {
            background: rgba(255, 255, 255, 0.15);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            flex-shrink: 0;
            font-size: 18px;
        }
        
        .feature-text h4 {
            font-size: 18px;
            margin-bottom: 5px;
            font-weight: 600;
        }
        
        .feature-text p {
            font-size: 14px;
            opacity: 0.85;
            margin-bottom: 0;
        }
        
        .login-header {
            margin-bottom: 40px;
        }
        
        .login-header h2 {
            font-weight: 700;
            font-size: 32px;
            color: var(--primary);
            margin-bottom: 8px;
        }
        
        .login-header p {
            color: #666;
            font-size: 16px;
        }
        
        .form-group {
            margin-bottom: 25px;
            position: relative;
        }
        
        .form-label {
            font-weight: 500;
            margin-bottom: 8px;
            display: block;
            color: #555;
        }
        
        .form-control {
            height: 52px;
            border: 2px solid var(--border);
            border-radius: 10px;
            padding: 0 15px 0 48px;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(0, 51, 102, 0.1);
        }
        
        .input-icon {
            position: absolute;
            left: 16px;
            top: 42px;
            color: #777;
            font-size: 18px;
        }
        
        .form-check {
            margin-bottom: 25px;
            display: flex;
            align-items: center;
        }
        
        .form-check-input {
            width: 18px;
            height: 18px;
            margin-right: 10px;
            margin-top: 0;
        }
        
        .form-check-label {
            color: #555;
            font-weight: 500;
        }
        
        .btn-login {
            background: var(--primary);
            color: white;
            height: 52px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 17px;
            letter-spacing: 0.5px;
            transition: all 0.3s;
            border: none;
            width: 100%;
            margin-bottom: 20px;
        }
        
        .btn-login:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 51, 102, 0.2);
        }
        
        .divider {
            display: flex;
            align-items: center;
            margin: 25px 0;
        }
        
        .divider::before, .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: var(--border);
        }
        
        .divider span {
            padding: 0 15px;
            color: #777;
            font-size: 14px;
        }
        
        .social-login {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .social-btn {
            flex: 1;
            height: 50px;
            border: 1px solid var(--border);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            transition: all 0.3s;
        }
        
        .social-btn:hover {
            border-color: var(--primary);
            transform: translateY(-2px);
        }
        
        .social-btn i {
            font-size: 20px;
            margin-right: 8px;
        }
        
        .social-btn.google i {
            color: #DB4437;
        }
        
        .social-btn.microsoft i {
            color: #0078D7;
        }
        
        .footer-links {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
            font-size: 15px;
        }
        
        .footer-links a {
            color: var(--primary);
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .footer-links a:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }
        
        .copyright {
            margin-top: 40px;
            text-align: center;
            color: #777;
            font-size: 14px;
        }
        
        /* Responsive design */
        @media (max-width: 992px) {
            .login-container {
                flex-direction: column;
            }
            
            .login-left {
                padding: 40px 30px;
            }
            
            .login-right {
                padding: 50px 40px;
            }
        }
        
        @media (max-width: 576px) {
            .social-login {
                flex-direction: column;
            }
            
            .footer-links {
                flex-direction: column;
                align-items: center;
                gap: 10px;
            }
            
            .logo h1 {
                font-size: 22px;
            }
            
            .welcome-title {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Right Panel with Login Form -->
        <div class="login-right">
            <div class="login-header">
                <h2>Sign In to Account</h2>
                <p>Enter your credentials to access your research dashboard</p>
            </div>
            
            <form action="{{ route('login') }}" method="POST">
                @csrf
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            <li>Email or Password is Incorrect!</li>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email address" required>
                </div>
                
                <div class="form-group position-relative">
                    <label for="password" class="form-label">Password</label>
                    <i class="fas fa-lock input-icon" style="position: absolute; top: 40px; left: 10px; color: #aaa;"></i>

                    <input type="password" class="form-control pl-4 pr-5" id="password" name="password" placeholder="Enter your password" required style="padding-left: 35px; padding-right: 40px;">

                    <i class="fas fa-eye toggle-password" onclick="togglePassword()" id="toggleIcon"
                    style="position: absolute; top: 40px; right: 10px; cursor: pointer; color: #aaa;"></i>
                </div>

                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label" for="remember">Remember me</label>
                </div>
                
                <button type="submit" class="btn btn-login">Sign In</button>
            </form>

            
            <div class="footer-links">
                <a href="{{ route('password.request')}}">
                    <i class="fas fa-key"></i> Forgot Password?
                </a>
                <a href="/register">
                    <i class="fas fa-user-plus"></i> Create an Account
                </a>
                <a href="/" style="text-decoration: none;">
                   <i class="fas fa-arrow-left"></i> Back to Home
               </a>
            </div>
            
            <div class="copyright">
                &copy; 2023 Research Portal. All rights reserved.
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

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

</body>
</html>