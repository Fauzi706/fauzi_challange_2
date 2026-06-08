{{-- File: resources/views/pages/blog.blade.php --}}
@extends('layouts.app')

@section('title', 'Blog')

@section('content')

    {{-- Breadcrumb --}}
    <x-breadcrumb :items="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Blog', 'url' => null]]" />

    {{-- Header --}}
    <div class="mb-5">
        <h1 class="display-5 fw-bold">📰 Artikel <span class="text-danger">Blog</span></h1>
        <p class="lead text-muted">Kumpulan artikel seputar Laravel, PHP, dan pengembangan web modern.</p>
        <hr>
    </div>

    {{-- Artikel Utama (artikel pertama ditampilkan besar) --}}
    @php $artikelUtama = $artikel[0]; @endphp
    <div class="card border-0 shadow-sm mb-5">
        <div class="row g-0">
            <div class="col-md-5 d-flex align-items-center justify-content-center
                        bg-primary bg-opacity-10 rounded-start p-5">
                <span style="font-size: 6rem;">{{ $artikelUtama['icon'] }}</span>
            </div>
            <div class="col-md-7">
                <div class="card-body p-4">
                    <div class="d-flex gap-2 mb-3">
                        <x-badge color="{{ $artikelUtama['warna'] }}">{{ $artikelUtama['kategori'] }}</x-badge>
                        <span class="text-muted small">⭐ Artikel Pilihan</span>
                    </div>
                    <h3 class="fw-bold mb-2">{{ $artikelUtama['judul'] }}</h3>
                    <p class="text-muted">{{ $artikelUtama['ringkasan'] }}</p>
                    <div class="blog-meta text-muted d-flex gap-3 mb-3">
                        <span>✍️ {{ $artikelUtama['penulis'] }}</span>
                        <span>📅 {{ $artikelUtama['tanggal'] }}</span>
                        <span>⏱️ {{ $artikelUtama['menit'] }} menit baca</span>
                    </div>
                    <x-button href="#" variant="primary">Baca Selengkapnya →</x-button>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar Artikel (mulai dari index 1) --}}
    <h4 class="fw-bold mb-4">Artikel Lainnya</h4>
    <div class="row g-4">
        @foreach ($artikel as $index => $item)
            @if ($index > 0)
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-header bg-{{ $item['warna'] }} bg-opacity-10 border-0 text-center py-4">
                        <span style="font-size: 2.5rem;">{{ $item['icon'] }}</span>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <x-badge color="{{ $item['warna'] }}">{{ $item['kategori'] }}</x-badge>
                        <h5 class="fw-bold mt-2 mb-2">{{ $item['judul'] }}</h5>
                        <p class="text-muted small flex-grow-1">{{ $item['ringkasan'] }}</p>
                        <div class="blog-meta text-muted d-flex flex-column gap-1 mt-3 mb-3">
                            <span>✍️ {{ $item['penulis'] }}</span>
                            <span>📅 {{ $item['tanggal'] }} · ⏱️ {{ $item['menit'] }} menit</span>
                        </div>
                        <x-button href="#" variant="outline-{{ $item['warna'] }}">
                            Baca →
                        </x-button>
                    </div>
                </div>
            </div>
            @endif
        @endforeach
    </div>

    {{-- Total Artikel --}}
    <div class="text-center mt-5">
        <x-alert type="success" message="Menampilkan {{ count($artikel) }} artikel dari total {{ count($artikel) }} artikel yang tersedia." />
    </div>

@endsection
