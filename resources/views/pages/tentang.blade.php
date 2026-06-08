{{-- File: resources/views/pages/tentang.blade.php --}}
@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')

    {{-- Breadcrumb --}}
    <x-breadcrumb :items="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Tentang', 'url' => null]]" />

    {{-- Header --}}
    <div class="mb-5">
        <h1 class="display-5 fw-bold">Tentang <span class="text-danger">Modul Ini</span></h1>
        <p class="lead text-muted">Mengenal lebih jauh tentang modul praktikum Laravel 13.</p>
        <hr>
    </div>

    <div class="row g-5">

        {{-- Konten Kiri --}}
        <div class="col-md-7">

            <h3 class="fw-bold mb-3">📖 Apa Itu Modul Ini?</h3>
            <p>
                Modul Praktikum Laravel adalah panduan lengkap untuk mempelajari pengembangan web
                menggunakan framework <strong>Laravel 13</strong>. Modul ini dirancang untuk mahasiswa
                semester awal yang baru mulai belajar pemrograman web berbasis framework.
            </p>
            <p>
                Setiap bab disusun secara sistematis dengan pendekatan <em>hands-on learning</em>,
                di mana setiap konsep teori langsung diikuti dengan langkah-langkah praktikum
                yang dapat dicoba secara mandiri.
            </p>

            <x-alert type="info" message="Modul ini terdiri dari 9 bab yang tersusun secara berurutan dan saling berkaitan." />

            {{-- Struktur Bab --}}
            <h4 class="fw-bold mt-4 mb-3">📋 Struktur Setiap Bab</h4>
            <div class="row g-2">
                @foreach (['Tujuan Pembelajaran', 'Teori Dasar', 'Langkah Praktikum', 'Potongan Kode', 'Troubleshooting', 'Ringkasan Materi', 'Soal Latihan', 'Challenge Praktikum'] as $index => $item)
                <div class="col-md-6">
                    <div class="d-flex align-items-center gap-2 p-2 rounded border">
                        <span class="badge bg-danger rounded-circle" style="width:24px;height:24px;line-height:16px;text-align:center;">
                            {{ $index + 1 }}
                        </span>
                        <span class="small fw-medium">{{ $item }}</span>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Tim --}}
            <h4 class="fw-bold mt-5 mb-3">👥 Tim Pengajar</h4>
            <div class="row g-3">
                @foreach ($tim as $anggota)
                <div class="col-md-4">
                    <x-card>
                        <x-slot name="title">
                            <span class="fs-3">{{ $anggota['icon'] }}</span>
                        </x-slot>
                        <div class="text-center">
                            <h6 class="fw-bold mb-1">{{ $anggota['nama'] }}</h6>
                            <x-badge color="danger">{{ $anggota['peran'] }}</x-badge>
                            <p class="small text-muted mt-2 mb-0">{{ $anggota['desc'] }}</p>
                        </div>
                    </x-card>
                </div>
                @endforeach
            </div>

        </div>

        {{-- Sidebar Kanan --}}
        <div class="col-md-5">

            <x-card>
                <x-slot name="title">📊 Info Modul</x-slot>
                <ul class="list-group list-group-flush">
                    @foreach ([['label' => 'Versi Laravel', 'nilai' => '13.x'], ['label' => 'Total Bab', 'nilai' => '9 Bab'], ['label' => 'Bahasa', 'nilai' => 'Indonesia'], ['label' => 'Level', 'nilai' => 'Pemula'], ['label' => 'Versi PHP', 'nilai' => '8.3+'], ['label' => 'Tahun', 'nilai' => '2025/2026']] as $info)
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span class="text-muted">{{ $info['label'] }}</span>
                        <strong>{{ $info['nilai'] }}</strong>
                    </li>
                    @endforeach
                </ul>
            </x-card>

            <div class="mt-4">
                <h5 class="fw-bold mb-3">🛠️ Teknologi yang Digunakan</h5>
                <div class="row g-2">
                    @foreach ($teknologi as $tek)
                    <div class="col-6">
                        <div class="card border-0 shadow-sm p-3 text-center h-100">
                            <div class="fs-2">{{ $tek['icon'] }}</div>
                            <div class="fw-semibold small mt-1">{{ $tek['nama'] }}</div>
                            <x-badge color="secondary">{{ $tek['versi'] }}</x-badge>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

@endsection
