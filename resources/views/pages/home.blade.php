{{-- File: resources/views/pages/home.blade.php --}}
@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

    {{-- Breadcrumb --}}
    <x-breadcrumb :items="[['label' => 'Beranda', 'url' => null]]" />

    {{-- Hero Section --}}
    <div class="hero-section text-white mb-5">
        <div class="row align-items-center">
            <div class="col-md-7">
                <span class="badge bg-danger mb-3 px-3 py-2">✨ Laravel 13 · Bootstrap 5</span>
                <h1 class="display-4 fw-bold mb-3">
                    Belajar Laravel <span class="text-danger">13</span>
                </h1>
                <p class="lead text-secondary mb-4">
                    Selamat datang di modul praktikum Laravel. Mari belajar membangun
                    aplikasi web modern yang powerful bersama!
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <x-button href="{{ route('portofolio') }}" variant="primary">
                        🗂️ Lihat Portofolio
                    </x-button>
                    <x-button href="{{ route('tentang') }}" variant="outline-light">
                        👋 Tentang Kami
                    </x-button>
                </div>
            </div>
            <div class="col-md-5 text-center mt-4 mt-md-0">
                <div style="font-size: 8rem; line-height: 1;">⚙️</div>
                <p class="text-secondary mt-2 small">Framework PHP #1 di Dunia</p>
            </div>
        </div>
    </div>

    {{-- Statistik --}}
    <div class="row g-3 mb-5">
        @foreach ([['angka' => '9', 'label' => 'Total Bab', 'icon' => '📚'], ['angka' => '6', 'label' => 'Proyek Portfolio', 'icon' => '🗂️'], ['angka' => '5', 'label' => 'Komponen Blade', 'icon' => '🧩'], ['angka' => '13', 'label' => 'Versi Laravel', 'icon' => '🚀']] as $stat)
        <div class="col-6 col-md-3">
            <div class="card text-center border-0 shadow-sm h-100 p-3">
                <div class="fs-1 mb-1">{{ $stat['icon'] }}</div>
                <h3 class="fw-bold text-danger mb-0">{{ $stat['angka'] }}</h3>
                <p class="text-muted small mb-0">{{ $stat['label'] }}</p>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Fitur Cards --}}
    <h2 class="fw-bold mb-4">🌟 Fitur Unggulan Laravel</h2>
    <div class="row g-4">
        @foreach ($fitur as $item)
        <div class="col-md-4">
            <x-card>
                <x-slot name="title">{{ $item['icon'] }} {{ $item['judul'] }}</x-slot>
                {{ $item['desc'] }}
                <x-slot name="footer">
                    <x-badge color="danger">Laravel 13</x-badge>
                </x-slot>
            </x-card>
        </div>
        @endforeach
    </div>

    {{-- CTA --}}
    <div class="card bg-danger text-white mt-5 border-0">
        <div class="card-body text-center py-5">
            <h3 class="fw-bold mb-2">Siap Mulai Belajar? 🎉</h3>
            <p class="mb-4 opacity-75">Jelajahi portofolio, baca artikel blog, atau langsung hubungi kami.</p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <x-button href="{{ route('blog') }}" variant="light">
                    📰 Baca Blog
                </x-button>
                <x-button href="{{ route('kontak') }}" variant="outline-light">
                    📬 Hubungi Kami
                </x-button>
            </div>
        </div>
    </div>

@endsection
