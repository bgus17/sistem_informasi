<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Informasi Dinas PERKIM')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f9fa;
        }
        nav {
            background: #0d6efd;
        }
        nav a {
            color: white !important;
            font-weight: bold;
        }
        footer {
            background: #0d6efd;
            color: white;
            padding: 15px 0;
            margin-top: 40px;
            text-align: center;
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg" style="background: #0d6efd;">
        <div class="container">

            <!-- Logo -->
            <a class="navbar-brand d-flex align-items-center" href="/">
                <img src="{{ asset('images/logo-perkim.png') }}" 
                    alt="Logo PERKIM" 
                    style="height: 45px; border-radius: 5px;">

                <span class="ms-2 fw-bold text-white">
                    Dinas PERKIM
                </span>
            </a>


            <button class="navbar-toggler bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navContent">

                <ul class="navbar-nav ms-auto">

                    <li class="nav-item"><a href="/" class="nav-link text-white fw-bold">Beranda</a></li>
                    <li class="nav-item"><a href="/berita" class="nav-link text-white fw-bold">Berita</a></li>
                    <li class="nav-item"><a href="/profil-dinas" class="nav-link text-white fw-bold">Profil</a></li>
                    <li class="nav-item"><a href="/galeri" class="nav-link text-white fw-bold">Galeri</a></li>
                    <li class="nav-item"><a href="/kontak" class="nav-link text-white fw-bold">Kontak</a></li>

                    <!-- Tombol Login -->
                    <li class="nav-item">
                        <a href="/login" class="btn btn-warning btn-sm ms-3 fw-bold text-dark">
                            Login
                        </a>
                    </li>

                </ul>

            </div>

        </div>
    </nav>


    <!-- CONTENT -->
    <div class="py-4">
        @yield('content')
    </div>

    <footer>
        © {{ date('Y') }} Dinas PERKIM — Semua Hak Dilindungi.
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
