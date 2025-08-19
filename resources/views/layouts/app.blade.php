<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laundry App - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            background: linear-gradient(135deg, #007bff, #00c6ff);
        }
        .navbar-brand, .nav-link, .dropdown-item {
            color: white !important;
        }
        .card {
            border: none;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: 0.3s;
        }
        .card:hover {
            transform: translateY(-3px);
        }
        footer {
            margin-top: 50px;
            text-align: center;
            padding: 15px;
            background: #007bff;
            color: white;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">LaundryApp</a>
            <div class="ms-auto">
                <a href="{{ url('/logout') }}" class="btn btn-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="container mt-4">
        @yield('back-button')
        @yield('content')
    </div>

    <footer>
        <p>&copy; {{ date('Y') }} LaundryApp. All Rights Reserved.</p>
    </footer>
</body>
</html>
