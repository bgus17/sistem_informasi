<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Sistem Informasi PERKIM') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800">

    {{-- Header --}}
    <header class="bg-green-700 text-white py-4 shadow">
        <div class="container mx-auto flex justify-between items-center px-4">
            <h1 class="text-xl font-semibold">Dinas PERKIM</h1>
            <nav>
                <a href="/" class="px-2 hover:underline">Beranda</a>
                <a href="#" class="px-2 hover:underline">Program</a>
                <a href="#" class="px-2 hover:underline">Berita</a>
                <a href="#" class="px-2 hover:underline">Galeri</a>
                <a href="#" class="px-2 hover:underline">Kontak</a>
            </nav>
        </div>
    </header>

    {{-- Konten --}}
    <main class="container mx-auto mt-6 px-4">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-900 text-white mt-10 py-4 text-center">
        <p class="text-sm">&copy; {{ date('Y') }} Dinas Perumahan dan Kawasan Permukiman. Semua hak dilindungi.</p>
    </footer>

</body>
</html>


