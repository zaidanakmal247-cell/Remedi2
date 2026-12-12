<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') | JobFinder</title>
    <script>
        // Dipasang sebelum CSS agar tema tidak berkedip saat halaman dibuka.
        document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('tema') || 'light');
    </script>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap.min.css') }}">
    <style>
        body { min-height: 100vh; display: flex; flex-direction: column; background: var(--bs-tertiary-bg); }
        main { flex: 1; }
        .kepala { background: linear-gradient(120deg, #0b5ed7, #0a8f7a); }
        .deskripsi { min-width: 12rem; max-width: 20rem; white-space: pre-line; overflow-wrap: anywhere; }
        #loading { position: fixed; inset: 0; z-index: 2000; background: rgba(0,0,0,.35); }
    </style>
</head>
<body>
    <header class="kepala text-white py-3">
        <div class="container d-flex justify-content-between align-items-center gap-3">
            <h1 class="h5 mb-0">JobFinder – Portal Lowongan Kerja Kabupaten Bandung</h1>
            <button type="button" class="btn btn-sm btn-light text-nowrap" id="btnTema">Mode Gelap</button>
        </div>
    </header>

    @auth
        @include('partials.navbar')
    @endauth

    <main class="container py-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="border-top py-3 text-center text-body-secondary bg-body">
        &copy; 2025 JobFinder Bandung
    </footer>

    <div id="loading" class="d-none justify-content-center align-items-center">
        <div class="spinner-border text-light" role="status"><span class="visually-hidden">Memproses...</span></div>
    </div>

    <script src="{{ asset('vendor/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap.bundle.min.js') }}"></script>
    <script>
        function labelTema() {
            const gelap = document.documentElement.getAttribute('data-bs-theme') === 'dark';
            $('#btnTema').text(gelap ? 'Mode Terang' : 'Mode Gelap');
        }
        $('#btnTema').on('click', function () {
            const tema = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-bs-theme', tema);
            localStorage.setItem('tema', tema);
            labelTema();
        });
        labelTema();

        // Tanda loading untuk form biasa (form AJAX punya spinner sendiri).
        $('form:not([data-ajax])').on('submit', function () {
            $('#loading').removeClass('d-none').addClass('d-flex');
        });
        $(window).on('pageshow', function () {
            $('#loading').removeClass('d-flex').addClass('d-none');
        });
    </script>
    @stack('scripts')
</body>
</html>
