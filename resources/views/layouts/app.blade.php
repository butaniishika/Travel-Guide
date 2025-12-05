<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Guide - @yield('title', 'Home')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<style>
/* Remove default dark background */
.navbar {
    background: transparent !important;
    border-bottom: none !important;
        box-shadow: none !important;
}

/* Navbar links */
.custom-nav-link {
    color: #ff5e62 !important;
    font-weight: 500;
    font-size:1.1rem;
    margin: 0 10px;
    transition: color 0.3s;
}
.custom-nav-link:hover {
    color: #ff9a5a !important;
    text-decoration: none;
}

/* Remove dropdown arrow */
.navbar .dropdown-toggle::after {
    display: none !important;
}

/* Dropdown menu with warm colors and transparent feel */
.navbar .dropdown-menu {
    background: #fff5f5 !important; /* soft warm color */
    border-radius: 12px;
    min-width: 180px;
    padding: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

/* Dropdown items */
.navbar .dropdown-item {
    color: #ff5e62 !important;
    padding: 8px 15px;
    border-radius: 8px;
    transition: background 0.3s, color 0.3s;
}
.navbar .dropdown-item:hover {
    background: #ff9a5a !important;
    color: #fff !important;
}

/* User name inside dropdown */
.navbar .dropdown-menu li.fw-bold {
    color: #ff5e62;
    padding: 5px 15px;
    font-weight: 600;
    border-bottom: 1px solid rgba(255,94,98,0.2);
    margin-bottom: 5px;
}

</style>

</head>
<body>
    @include('partials.navbar')

    <div class="container mx-auto" style="margin-top: 40px;">
        @yield('content')
    </div>

    <footer class="text-center mt-10 py-4 bg-gray-200">
        &copy; {{ date('Y') }} Travel Guide
    </footer>
</body>
</html>
