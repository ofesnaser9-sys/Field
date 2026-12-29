<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Restaurant Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/portal.css') }}" rel="stylesheet">
</head>
<body>
<nav class="navbar topbar py-3 mb-4">
    <div class="container">
        <a class="brand" href="{{ route('home') }}">Restaurant Portal</a>
        <div class="d-flex flex-wrap gap-2">
            @auth
                <a class="btn btn-outline-light" href="{{ route('dashboard') }}">Dashboard</a>
                <a class="btn btn-outline-light" href="{{ route('categories.index') }}">Categories</a>
                <a class="btn btn-outline-light" href="{{ route('meals.index') }}">Meals</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-danger">Logout</button>
                </form>
            @else
                <a class="btn btn-outline-light" href="{{ route('login') }}">Login</a>
                <a class="btn btn-warning" href="{{ route('register') }}">Register</a>
            @endauth
        </div>
    </div>
</nav>
<main class="container pb-5">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif
    @yield('content')
</main>
</body>
</html>