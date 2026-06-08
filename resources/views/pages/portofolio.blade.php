{{-- File: resources/views/pages/portofolio.blade.php --}}
@extends('layouts.app')

@section('title', 'Portofolio')

@section('content')

    {{-- Breadcrumb --}}
    <x-breadcrumb :items="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Portofolio', 'url' => null]]" />

    {{-- Header --}}
    <div class="mb-5">
        <h1 class="display-5 fw-bold">🗂️ <span class="text-danger">Portofolio</span> Proyek</h1>
        <p class="lead text-muted">Kumpulan proyek yang telah dibangun menggunakan Laravel dan teknologi modern.</p>
        <hr>
    </div>

    {{-- Ringkasan --}}
    <div class="row g-3 mb-5">
        @php
            $selesai       = collect($proyek)->where('status', 'Selesai')->count();
            $dalamPengerjaan = collect($proyek)->where('status', 'Dalam Pengerjaan')->count();
        @endphp
        <div class="col-md-4">
            <div class="card text-center border-0 shadow-sm p-4">
                <div class="fs-1">🗂️</div>
                <h3 class="fw-bold text-danger">{{ count($proyek) }}</h3>
                <p class="text-muted mb-0">Total Proyek</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center border-0 shadow-sm p-4">
                <div class="fs-1">✅</div>
                <h3 class="fw-bold text-success">{{ $selesai }}</h3>
                <p class="text-muted mb-0">Selesai</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center border-0 shadow-sm p-4">
                <div class="fs-1">⏳</div>
                <h3 class="fw-bold text-warning">{{ $dalamPengerjaan }}</h3>
                <p class="text-muted mb-0">Dalam Pengerjaan</p>
            </div>
        </div>
    </div>

    {{-- Grid Proyek --}}
    <div class="row g-4">
        @foreach ($proyek as $item)
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-header bg-{{ $item['warna'] }} bg-opacity-10 border-0 pt-4 pb-2 text-center">
                    <span style="font-size: 3rem;">{{ $item['icon'] }}</span>
                </div>
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="card-title fw-bold mb-0">{{ $item['judul'] }}</h5>
                        @if ($item['status'] === 'Selesai')
                            <x-badge color="success">✅ Selesai</x-badge>
                        @else
                            <x-badge color="warning">⏳ Progress</x-badge>
                        @endif
                    </div>
                    <p class="card-text text-muted small flex-grow-1">{{ $item['desc'] }}</p>
                    <div class="d-flex flex-wrap gap-1 mt-3">
                        @foreach ($item['tags'] as $tag)
                            <x-badge color="{{ $item['warna'] }}">{{ $tag }}</x-badge>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- CTA --}}
    <div class="text-center mt-5">
        <x-alert type="info" message="Tertarik berkolaborasi? Hubungi kami melalui halaman Kontak." />
        <x-button href="{{ route('kontak') }}" variant="danger">
            📬 Hubungi Kami
        </x-button>
    </div>

@endsection
