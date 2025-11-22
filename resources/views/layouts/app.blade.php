<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>@yield('title','Product Review Manager')</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <script>window.csrfToken = '{{ csrf_token() }}';</script>
    @stack('head')
</head>
<body class="layout-root">

<header class="topbar">
    <div class="container topbar-inner">
        <a class="brand" href="{{ route('products.index') }}">PRM</a>

        <nav class="main-nav">
            <a href="{{ route('products.index') }}">Products</a>
            <a href="{{ route('admin.reviews.index') }}">Moderation</a>
        </nav>

        <div class="actions">
            <a class="btn" href="{{ route('products.create') }}">New Product</a>
        </div>
    </div>
</header>

<main class="container main-content">
    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    @yield('content')
</main>

<footer class="site-footer">
    <div class="container">© {{ date('Y') }} Product Review Manager</div>
</footer>

<script src="{{ asset('assets/js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
