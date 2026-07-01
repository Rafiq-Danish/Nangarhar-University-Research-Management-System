
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Research Department - Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap icon --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    {{-- FontAwsome link --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Custom Styles -->
    <style>
        /* Basic body styling */
        body {
            background-color: #f4f4f4;
            font-family: "Poppins", sans-serif;
        }

        /* Sidebar styling */
        .sidebar {
            height: 100%;
            background-color: #003366;
            color: #fff;
            padding-top: 20px;
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            transform: translateX(-100%);
            transition: transform 0.3s ease-in-out;
            z-index: 10;
        }

        .sidebar .sidebar-content a {
            color: #fff;
            text-decoration: none;
            padding: 15px;
            display: block;
        }

        .sidebar a:hover {
            background-color: #002244;
        }

        /* Header styling */
        .dashboard-header {
            background-color: #003366;
            color: #fff;
            padding: 15px;
            text-align: center;
            font-weight: bold;
        }

        /* Card shadow styling */
        .card {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        /* Logout button styling */
        .logout-btn {
            background-color: #990000;
            color: #fff;
            display: block;
            width: 100%;
            padding: 15px;
            border: none;
            text-align: start;
        }

        .logout-btn:hover {
            background-color: #770000;
        }

        /* Hamburger Menu Styling */
        .hamburger {
            display: inline;
            cursor: pointer;
            font-size: 20px;
            padding: 4px 15px;
            color: #003366;
            background-color: transparent;
            border: none;
            /* margin: 10px; */
            position: absolute;
            top: 7px;
            left: 10px;
            z-index: 20;
        }

        .hamburger:focus {
            outline: none;
        }

        /* Show sidebar when active */
        .sidebar.active {
            transform: translateX(0);
        }

        /* Responsive tweaks */
        @media (min-width: 768px) {
            .hamburger {
                display: none;
            }

            .sidebar {
                transform: translateX(0);
                width: 200px;

                max-height: 100vh; /* Prevent overflow beyond viewport */
                overflow-y: auto;  /* Add vertical scrollbar if needed */
            }

            main {
                margin-left: 200px;
            }
        }

    </style>

    {{-- Three dots buttons --}}
    <style>
        .dropdown-container {
            position: relative;
            display: inline-block;
        }

        .dropdown-toggle {
            appearance: none !important;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            background: none !important;
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
        }

        .dropdown-toggle::after {
            content: none !important;
            display: none !important;
        }



        .dropdown-menu-actions {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            background-color: #fff;
            min-width: 120px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            z-index: 100;
            padding: 5px 0;
            border-radius: 6px;
        }

        .dropdown-container.show .dropdown-menu-actions {
            display: block;
        }

        .dropdown-menu-actions form,
        .dropdown-menu-actions a {
            display: block;
            padding: 6px 15px;
            text-decoration: none;
            background: none;
            border: none;
            width: 100%;
            text-align: left;
            font-size: 14px;
            color: #333;
        }

        .dropdown-menu-actions a:hover,
        .dropdown-menu-actions form:hover {
            background-color: #f1f1f1;
        }

        .dropdown-menu-actions i {
            margin-right: 8px;
        }


        .blurred {
            filter: blur(5px);
            transition: filter 0.3s ease;
            pointer-events: none; /* prevent interaction with background while blurred */
            user-select: none;
        }


    </style>
</head>
<body>

    @include('layout.header')

    <!-- Main Content Area -->
    <main class="px-4">
        @yield('content')
    </main>

    @include('delete_message')


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Sidebar Toggle Script -->
<script>
    function toggleSidebar() {
        const sidebar = document.querySelector('.sidebar');
        sidebar.classList.toggle('active');
    }
</script>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    {{-- د  JavaScript لینکونه --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    {{-- sweetalert لینک --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- sweetalert لینک --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    {{-- fontawsome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <script>
        @if(session('success'))
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });
        @endif

        @if(session('error'))
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: '{{ session('error') }}',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });
        @endif
    </script>

    // show three dots buttons
    <script>
        function toggleDropdown(button) {
            // Close other dropdowns
            document.querySelectorAll('.dropdown-container').forEach(container => {
                if (container !== button.parentElement) {
                    container.classList.remove('show');
                }
            });

            // Toggle current
            const container = button.parentElement;
            container.classList.toggle('show');
        }

        // Optional: Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.dropdown-container')) {
                document.querySelectorAll('.dropdown-container').forEach(container => {
                    container.classList.remove('show');
                });
            }
        });
    </script>

    {{-- show password eye button --}}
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
