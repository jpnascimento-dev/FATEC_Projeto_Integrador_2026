<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Painel administrativo') · Fairy Teacher</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/fairy-teacher.css') }}">
    @stack('styles')
</head>
<body class="ft-body ft-admin-body">
    <div class="admin-shell">
        @include('templates.components.admin-sidebar')
        <main class="admin-main">
            @include('templates.components.admin-topbar')
            <div class="admin-content">
                @include('templates.components.flash')
                @yield('content')
            </div>
            <footer class="ft-footer">Feito com carinho <span aria-hidden="true">♡</span> · Fairy Teacher</footer>
        </main>
    </div>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/fairy-teacher.js') }}"></script>
    @stack('scripts')
</body>
</html>
