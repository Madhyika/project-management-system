<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="container shell">
            <div>
                <h1>{{ config('app.name') }}</h1>
                <p>Laravel-based project and task tracking with user assignment.</p>
            </div>
            <nav>
                <a href="{{ route('projects.index') }}">Projects</a>
                <a href="{{ route('users.index') }}">Users</a>
            </nav>
        </div>
    </header>

    <main class="container page">
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Validation failed.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
    @include('sweetalert2::index')
</body>
</html>
