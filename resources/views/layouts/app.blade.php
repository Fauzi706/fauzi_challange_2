{{-- File: resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') | Challenge Laravel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>

    {{-- ===== NAVBAR ===== --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                🔴 Challenge Laravel
            </a>
            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMain"
                aria-controls="navbarMain" aria-expanded="false">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav ms-auto align-items-center gap-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold' : '' }}"
                            href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tentang') ? 'active fw-semibold' : '' }}"
                            href="{{ route('tentang') }}">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('portofolio') ? 'active fw-semibold' : '' }}"
                            href="{{ route('portofolio') }}">Portofolio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('blog') ? 'active fw-semibold' : '' }}"
                            href="{{ route('blog') }}">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('kontak') ? 'active fw-semibold' : '' }}"
                            href="{{ route('kontak') }}">Kontak</a>
                    </li>
                    {{-- Tombol Dark Mode Toggle --}}
                    <li class="nav-item ms-2">
                        <button id="darkModeToggle" class="btn btn-sm btn-outline-light"
                            title="Ganti tema" aria-label="Toggle dark mode">
                            <span id="themeIcon">🌙</span>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- ===== KONTEN UTAMA ===== --}}
    <main class="container my-5">

        {{-- Flash message success --}}
        @if (session('success'))
            <x-alert type="success" :message="session('success')" />
        @endif

        {{-- Flash message error --}}
        @if (session('error'))
            <x-alert type="danger" :message="session('error')" />
        @endif

        @yield('content')
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="bg-dark text-light py-5 mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <h5 class="fw-bold text-danger mb-3">🔴 Challenge Laravel</h5>
                    <p class="text-secondary small">
                        Website praktikum Laravel 13 yang dibangun sebagai bagian dari Challenge Bab 2.
                        Menggunakan Bootstrap 5 dan Blade Template Engine.
                    </p>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-semibold mb-3">Navigasi</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-1"><a href="{{ route('home') }}" class="text-secondary">Beranda</a></li>
                        <li class="mb-1"><a href="{{ route('tentang') }}" class="text-secondary">Tentang</a></li>
                        <li class="mb-1"><a href="{{ route('portofolio') }}" class="text-secondary">Portofolio</a></li>
                        <li class="mb-1"><a href="{{ route('blog') }}" class="text-secondary">Blog</a></li>
                        <li class="mb-1"><a href="{{ route('kontak') }}" class="text-secondary">Kontak</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-semibold mb-3">Teknologi</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <x-badge color="danger">Laravel 13</x-badge>
                        <x-badge color="primary">Bootstrap 5</x-badge>
                        <x-badge color="warning">PHP 8.3</x-badge>
                        <x-badge color="success">Blade</x-badge>
                        <x-badge color="info">Vite</x-badge>
                    </div>
                </div>
            </div>
            <hr class="border-secondary mt-4">
            <p class="text-center text-secondary small mb-0">
                &copy; {{ date('Y') }} Challenge Laravel. Dibuat dengan ❤️ menggunakan Laravel 13.
            </p>
        </div>
    </footer>

        @stack('scripts')

    {{-- Script Dark Mode Global --}}
    <script>
        // =====================================================
        // DARK MODE TOGGLE
        // Menyimpan preferensi di localStorage
        // Menggunakan Bootstrap data-bs-theme attribute
        // =====================================================

        // Fungsi terapkan tema
        function applyTheme(theme) {
            document.documentElement.setAttribute('data-bs-theme', theme);
            const icon = document.getElementById('themeIcon');
            if (icon) {
                icon.textContent = theme === 'dark' ? '☀️' : '🌙';
            }
        }

        // Terapkan tema tersimpan saat halaman dimuat
        const savedTheme = localStorage.getItem('theme') || 'light';
        applyTheme(savedTheme);

        // Inisialisasi tombol toggle setelah DOM siap
        document.addEventListener('DOMContentLoaded', function () {
            const toggleBtn = document.getElementById('darkModeToggle');

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function () {
                    // Baca tema saat ini dari atribut HTML
                    const currentTheme = document.documentElement
                        .getAttribute('data-bs-theme');

                    // Tentukan tema baru
                    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

                    // Terapkan dan simpan
                    applyTheme(newTheme);
                    localStorage.setItem('theme', newTheme);
                });
            }
        });
    </script>

</body>
</html>
