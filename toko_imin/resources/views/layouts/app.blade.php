<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Toko Saya') - Aplikasi Toko</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f3f6fb; }
        .navbar-brand { font-weight: 700; letter-spacing: .5px; }
        .navbar { background: linear-gradient(90deg, #1e3a8a, #2563eb); }
        .card { border: 0; border-radius: 14px; box-shadow: 0 4px 16px rgba(30, 58, 138, .08); }
        .table thead th { background: #1e3a8a; color: #fff; border: 0; }
        footer { color: #6b7280; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ route('products.index') }}">
                <i class="bi bi-shop me-2"></i>Aplikasi Toko
            </a>
            <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-light">
                <i class="bi bi-box-seam me-1"></i>Data Produk
            </a>
        </div>
    </nav>

    <main class="container my-4 flex-grow-1">
        {{-- Flash message (soal no. 15) --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="text-center py-3 small">
        &copy; {{ date('Y') }} Aplikasi Toko - SMK Bina Mandiri Multimedia
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
