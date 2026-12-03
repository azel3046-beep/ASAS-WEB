<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Vierraloka</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="auth-body">
    <div class="auth-wrap">
        <aside class="auth-hero">
            <div class="auth-hero-inner">
                <span class="logo logo-lg">V</span>
                <h1>@yield('hero-title')</h1>
                <p>@yield('hero-text')</p>
            </div>
        </aside>
        <section class="auth-panel">
            <div class="auth-card @yield('card-class')">
                @yield('content')
            </div>
        </section>
    </div>
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
