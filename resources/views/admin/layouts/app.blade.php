<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Sistem Informasi PERKIM</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
        }
        .sidebar {
            height: 100vh;
            width: 240px;
            background: #0d6efd;
            color: white;
            position: fixed;
            padding-top: 20px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
        }
        .sidebar a:hover {
            background: rgba(255,255,255,0.1);
        }
        .content {
            margin-left: 250px;
            padding: 25px;
        }
    </style>
</head>
<body>

    {{-- Sidebar --}}
    <div class="sidebar">
        <h4 class="text-center fw-bold mb-4">ADMIN PERKIM</h4>

        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.sliders.index') }}">Slider</a>
        <a href="{{ route('admin.news.index') }}">Berita</a>
        <a href="{{ route('admin.programs.index') }}">Program</a>
        <a href="{{ route('admin.galleries.index') }}">Galeri</a>
        <a href="{{ route('admin.staff.index') }}">Staf</a>
        <a href="{{ route('admin.contacts.index') }}">Kontak</a>
        <a href="{{ route('admin.pembangunan.index') }}">Data Pembangunan</a>

        {{-- Logout --}}
        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf
            <button class="btn btn-light w-100 text-danger fw-bold">Logout</button>
        </form>
    </div>

    {{-- Content --}}
    <div class="content">
        @yield('content')
    </div>

</body>
</html>
