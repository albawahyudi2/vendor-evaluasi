<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Evaluasi Vendor Proyek</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body class="layout-wrapper">

<div class="d-flex">
    @include('partials.sidebar')

    <div class="main-content d-flex flex-column">
        @include('partials.navbar')

        <!-- CONTENT -->
        <div class="container-fluid p-4 flex-grow-1">
            @yield('content')
        </div>

        <!-- FOOTER -->
        <footer class="footer-dark text-center">
            © {{ date('Y') }} Sistem Evaluasi Vendor Proyek |
            <span class="text-muted">AlbaWhy™</span>
        </footer>
    </div>
</div>

</body>

</html>
