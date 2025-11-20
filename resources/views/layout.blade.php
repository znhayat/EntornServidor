<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Gestor DAW2</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa; /* fons clar i elegant */
            color: #212529;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar {
            background: linear-gradient(90deg, #6a11cb, #2575fc); /* gradient modern blau-violeta */
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.4rem;
            color: #fff !important;
        }
        .nav-link {
            color: #e0e0e0 !important;
            transition: color 0.3s;
        }
        .nav-link:hover {
            color: #fff !important;
        }
        main {
            padding: 30px;
        }
        footer {
            background-color: #f1f1f1;
            color: #555;
            padding: 15px;
            text-align: center;
            margin-top: 40px;
            border-top: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Gestor DAW2</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                    data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" 
                    aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('movies.index') }}">Pel·lícules</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('series.index') }}">Sèries</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('genres.index') }}">Gèneres</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('casts.index') }}">Actors</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('providers.index') }}">Proveïdors</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contingut -->
    <main class="container">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; {{ date('Y') }} Gestor DAW2 - Projecte Laravel</p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
