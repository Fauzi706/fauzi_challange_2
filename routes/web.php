<?php
// File: routes/web.php

use Illuminate\Support\Facades\Route;

// ============================================================
// Halaman Beranda
// ============================================================
Route::get('/', function () {
    $fitur = [
        [
            'icon'  => '🚀',
            'judul' => 'MVC Architecture',
            'desc'  => 'Struktur kode yang rapi dan terorganisir dengan pemisahan Model, View, dan Controller.',
        ],
        [
            'icon'  => '🗄️',
            'judul' => 'Eloquent ORM',
            'desc'  => 'Akses database dengan cara yang elegan dan intuitif tanpa menulis SQL manual.',
        ],
        [
            'icon'  => '🎨',
            'judul' => 'Blade Template',
            'desc'  => 'Template engine yang powerful dan fleksibel untuk membuat tampilan web yang dinamis.',
        ],
        [
            'icon'  => '🔐',
            'judul' => 'Security',
            'desc'  => 'Fitur keamanan bawaan yang komprehensif seperti CSRF protection dan XSS escaping.',
        ],
        [
            'icon'  => '⚡',
            'judul' => 'Artisan CLI',
            'desc'  => 'Command line tool yang mempercepat proses pengembangan aplikasi Laravel.',
        ],
        [
            'icon'  => '📦',
            'judul' => 'Package Ecosystem',
            'desc'  => 'Ribuan paket siap pakai dari Composer untuk memperluas fitur aplikasi.',
        ],
    ];

    return view('pages.home', compact('fitur'));
})->name('home');

// ============================================================
// Halaman Tentang
// ============================================================
Route::get('/tentang', function () {
    $tim = [
        [
            'nama'  => 'Dina Budhi Utami, M.T.',
            'peran' => 'Dosen Pengampu',
            'icon'  => '👩‍🏫',
            'desc'  => 'Bertanggung jawab atas penyusunan materi dan evaluasi modul praktikum.',
        ],
        [
            'nama'  => 'Firayza',
            'peran' => 'Asisten Lab',
            'icon'  => '👨‍💻',
            'desc'  => 'Membantu mahasiswa selama sesi praktikum dan menjawab pertanyaan teknis.',
        ],
        [
            'nama'  => 'Fahmy',
            'peran' => 'Asisten Lab',
            'icon'  => '👨‍💻',
            'desc'  => 'Membantu mahasiswa selama sesi praktikum dan menjawab pertanyaan teknis.',
        ],
    ];

    $teknologi = [
        ['nama' => 'Laravel 13', 'versi' => '13.x', 'icon' => '🔴'],
        ['nama' => 'PHP',        'versi' => '8.3+',  'icon' => '🐘'],
        ['nama' => 'Bootstrap',  'versi' => '5.x',   'icon' => '🎨'],
        ['nama' => 'MySQL',      'versi' => '8.x',   'icon' => '🗄️'],
        ['nama' => 'Vite',       'versi' => '5.x',   'icon' => '⚡'],
        ['nama' => 'Node.js',    'versi' => '22.x',  'icon' => '📦'],
    ];

    return view('pages.tentang', compact('tim', 'teknologi'));
})->name('tentang');

// ============================================================
// Halaman Portofolio
// ============================================================
Route::get('/portofolio', function () {
    $proyek = [
        [
            'judul'    => 'Sistem Informasi Akademik',
            'desc'     => 'Aplikasi web untuk mengelola data mahasiswa, mata kuliah, dan nilai secara terpusat.',
            'tags'     => ['Laravel', 'MySQL', 'Bootstrap'],
            'status'   => 'Selesai',
            'icon'     => '🎓',
            'warna'    => 'primary',
        ],
        [
            'judul'    => 'Toko Online Sederhana',
            'desc'     => 'Platform e-commerce dengan fitur katalog produk, keranjang belanja, dan checkout.',
            'tags'     => ['Laravel', 'Midtrans', 'Tailwind'],
            'status'   => 'Selesai',
            'icon'     => '🛒',
            'warna'    => 'success',
        ],
        [
            'judul'    => 'Dashboard Admin Klinik',
            'desc'     => 'Dashboard untuk mengelola jadwal dokter, data pasien, dan rekam medis.',
            'tags'     => ['Laravel', 'Chart.js', 'Bootstrap'],
            'status'   => 'Dalam Pengerjaan',
            'icon'     => '🏥',
            'warna'    => 'info',
        ],
        [
            'judul'    => 'Aplikasi Manajemen Tugas',
            'desc'     => 'Aplikasi kanban board untuk mengelola tugas tim secara kolaboratif.',
            'tags'     => ['Laravel', 'Vue.js', 'Pusher'],
            'status'   => 'Dalam Pengerjaan',
            'icon'     => '📋',
            'warna'    => 'warning',
        ],
        [
            'judul'    => 'Blog Personal',
            'desc'     => 'Blog sederhana dengan fitur CRUD artikel, kategori, dan komentar.',
            'tags'     => ['Laravel', 'MySQL', 'Bootstrap'],
            'status'   => 'Selesai',
            'icon'     => '✍️',
            'warna'    => 'danger',
        ],
        [
            'judul'    => 'REST API Perpustakaan',
            'desc'     => 'API untuk mengelola data buku, anggota, dan peminjaman di perpustakaan.',
            'tags'     => ['Laravel', 'Sanctum', 'Postman'],
            'status'   => 'Selesai',
            'icon'     => '📚',
            'warna'    => 'secondary',
        ],
    ];

    return view('pages.portofolio', compact('proyek'));
})->name('portofolio');

// ============================================================
// Halaman Blog
// ============================================================
Route::get('/blog', function () {
    $artikel = [
        [
            'judul'    => 'Mengenal Laravel 13: Fitur Baru dan Perubahannya',
            'ringkasan' => 'Laravel 13 hadir dengan berbagai peningkatan performa dan fitur baru yang memudahkan developer. Artikel ini membahas hal-hal penting yang perlu kamu ketahui.',
            'penulis'  => 'Dina Budhi Utami',
            'tanggal'  => '01 Juni 2026',
            'kategori' => 'Tutorial',
            'warna'    => 'primary',
            'icon'     => '🚀',
            'menit'    => 5,
        ],
        [
            'judul'    => 'Panduan Lengkap Blade Template Engine',
            'ringkasan' => 'Blade adalah template engine bawaan Laravel yang sangat powerful. Pelajari semua sintaks penting mulai dari kondisional, perulangan, hingga template inheritance.',
            'penulis'  => 'Firayza',
            'tanggal'  => '03 Juni 2026',
            'kategori' => 'Tutorial',
            'warna'    => 'success',
            'icon'     => '🎨',
            'menit'    => 8,
        ],
        [
            'judul'    => 'Eloquent ORM: Cara Elegan Berinteraksi dengan Database',
            'ringkasan' => 'Eloquent memungkinkan kamu berinteraksi dengan database menggunakan sintaks PHP yang bersih tanpa harus menulis query SQL secara manual.',
            'penulis'  => 'Fahmy',
            'tanggal'  => '04 Juni 2026',
            'kategori' => 'Database',
            'warna'    => 'info',
            'icon'     => '🗄️',
            'menit'    => 7,
        ],
        [
            'judul'    => 'Membangun REST API dengan Laravel Sanctum',
            'ringkasan' => 'Laravel Sanctum menyediakan cara yang ringan dan mudah untuk mengautentikasi aplikasi SPA dan API sederhana menggunakan token.',
            'penulis'  => 'Dina Budhi Utami',
            'tanggal'  => '05 Juni 2026',
            'kategori' => 'API',
            'warna'    => 'warning',
            'icon'     => '🔐',
            'menit'    => 10,
        ],
        [
            'judul'    => 'Optimasi Performa Aplikasi Laravel',
            'ringkasan' => 'Beberapa teknik yang bisa diterapkan untuk meningkatkan performa aplikasi Laravel, mulai dari caching, eager loading, hingga optimasi query database.',
            'penulis'  => 'Firayza',
            'tanggal'  => '06 Juni 2026',
            'kategori' => 'Tips',
            'warna'    => 'danger',
            'icon'     => '⚡',
            'menit'    => 6,
        ],
        [
            'judul'    => 'Cara Membuat Blade Component yang Reusable',
            'ringkasan' => 'Blade Components memungkinkan kamu membuat elemen UI yang dapat digunakan kembali di seluruh aplikasi, mirip seperti komponen di React atau Vue.js.',
            'penulis'  => 'Fahmy',
            'tanggal'  => '07 Juni 2026',
            'kategori' => 'Tutorial',
            'warna'    => 'secondary',
            'icon'     => '🧩',
            'menit'    => 9,
        ],
    ];

    return view('pages.blog', compact('artikel'));
})->name('blog');

// ============================================================
// Halaman Kontak
// ============================================================
Route::get('/kontak', function () {
    return view('pages.kontak');
})->name('kontak');
