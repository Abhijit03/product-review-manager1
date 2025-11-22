<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>@yield('title','Admin - Product Review Manager')</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <script>window.csrfToken = '{{ csrf_token() }}';</script>
</head>
<body class="layout-root admin-layout">

<header class="topbar dark">
    <div class="container topbar-inner">
        <a class="brand" href="{{ route('admin.dashboard') }}">PRM Admin</a>
        <nav class="main-nav">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.reviews.index') }}">Reviews</a>
            <a href="{{ route('products.index') }}">Products</a>
        </nav>
    </div>
</header>

<main class="container main-content">
    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    @yield('content')
</main>

<footer class="site-footer">
    <div class="container">Admin • © {{ date('Y') }}</div>
</footer>

<script src="{{ asset('assets/js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
