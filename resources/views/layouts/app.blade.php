<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🌸Jee Sokhin🌸</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Battambang:wght@400;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

    <style>
        /* បន្ថែមស្ទាយតិចតួចសម្រាប់ Navbar បែប Sakura */
        .navbar-sakura {
            background-color: rgba(255, 255, 255, 0.9);
            border-bottom: 2px solid #f8bbd0;
        }
        .navbar-brand, .nav-link {
            font-family: 'Battambang', cursive;
            color: #d81b60 !important;
            font-weight: bold;
        }
        .nav-link:hover {
            color: #f06292 !important;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-sakura sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                🌸 Jee Sokhin 🌸
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('products.index') }}">បញ្ជីទំនិញ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('products.create') }}">បញ្ចូលថ្មី</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="main-background py-5">
        <div class="container sakura-card">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
