
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Product Manager')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
            color: #263248;
        }

        .navbar {
            background: #17243b;
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: .3px;
        }

        .page-title {
            font-weight: 700;
            letter-spacing: -.5px;
        }

        .card {
            border: 0;
            border-radius: 14px;
            box-shadow: 0 5px 24px rgba(30, 50, 80, .06);
        }

        .btn {
            border-radius: 8px;
        }

        .product-image {
            width: 52px;
            height: 52px;
            object-fit: cover;
            border-radius: 9px;
        }

        .table th {
            color: #718096;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .table td, .table th {
            padding: 16px 12px;
            vertical-align: middle;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('products.index') }}">
            <i class="bi bi-box-seam me-2"></i>ProductHub
        </a>
        <span class="navbar-text text-white-50">
            Product Management
        </span>
    </div>
</nav>

<main class="container py-5">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
