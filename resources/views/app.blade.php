<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jelajah Alam Nusantara</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <nav class="navigasi-utama">
        <div class="merek">NUSANTARA</div>
        <div class="daftar-tautan">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('destinations.index') }}">Destinasi</a>
            <a href="{{ route('gallery.index') }}">Galeri</a>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="kaki-halaman">
        <p>&copy; {{ date('Y') }} Lestari Alamku. Semua hak dilindungi.</p>
    </footer>
</body>
</html>