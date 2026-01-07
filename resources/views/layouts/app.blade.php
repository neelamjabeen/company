<!DOCTYPE html>
<html>
<head>
    <title>Emerald - Pakistani Clothing Brand</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        :root {
            --emerald: #009878;
            --emerald-dark: #006f5f;
            --emerald-light: #e6f7f3;
        }
        body { background: var(--emerald-light); }
        .navbar-brand {
            font-weight: bold;
            letter-spacing: 2px;
            font-size: 2rem;
            color: var(--emerald) !important;
            font-family: 'Segoe Script', cursive, sans-serif;
        }
        .brand-banner {
            background: linear-gradient(90deg, var(--emerald), var(--emerald-dark));
            color: #fff;
            padding: 2.5rem 0 2rem 0;
            text-align: center;
            margin-bottom: 2rem;
            border-radius: 0 0 2rem 2rem;
            box-shadow: 0 4px 16px rgba(0,152,120,0.15);
        }
        .brand-banner h1 {
            font-family: 'Segoe Script', cursive, sans-serif;
            font-size: 3rem;
            letter-spacing: 3px;
        }
        .card-title { color: var(--emerald-dark); font-weight: bold; }
        .footer {
            background: var(--emerald-dark);
            color: #fff;
            text-align: center;
            padding: 1rem 0;
            margin-top: 2rem;
            border-radius: 2rem 2rem 0 0;
        }
        .btn-emerald {
            background: var(--emerald);
            color: #fff;
            border: none;
            transition: background 0.2s;
        }
        .btn-emerald:hover {
            background: var(--emerald-dark);
            color: #fff;
        }
        .navbar {
            background: var(--emerald) !important;
        }
        .nav-link.active, .nav-link:hover {
            color: #fff !important;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="/products">Emerald</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="/products">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Men</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Women</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Kids</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="brand-banner">
        <h1>Emerald</h1>
        <p>Authentic Pakistani Fashion, Inspired by Emerald Elegance</p>
    </div>
    <div class="container mt-4">
        @yield('content')
    </div>
    <div class="footer">
        &copy; {{ date('Y') }} Emerald. All rights reserved.
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
