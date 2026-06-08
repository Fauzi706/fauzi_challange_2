{{-- File: resources/views/pages/kontak.blade.php --}}
@extends('layouts.app')

@section('title', 'Kontak')

@section('content')

    {{-- Breadcrumb --}}
    <x-breadcrumb :items="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Kontak', 'url' => null]]" />

    {{-- Header --}}
    <div class="mb-5">
        <h1 class="display-5 fw-bold">📬 Hubungi <span class="text-danger">Kami</span></h1>
        <p class="lead text-muted">Ada pertanyaan atau ingin berkolaborasi? Kami siap membantu.</p>
        <hr>
    </div>

    <div class="row g-5">

        {{-- Form Kontak --}}
        <div class="col-md-7">
            <x-card>
                <x-slot name="title">✉️ Kirim Pesan</x-slot>

                <x-alert type="warning" message="Form ini hanya tampilan dan belum berfungsi. Akan diimplementasikan di bab selanjutnya." />

                <div class="mb-3">
                    <label for="nama" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="nama"
                           placeholder="Masukkan nama lengkap Anda">
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="email"
                           placeholder="contoh@email.com">
                </div>

                <div class="mb-3">
                    <label for="subjek" class="form-label fw-semibold">Subjek</label>
                    <select class="form-select" id="subjek">
                        <option value="">-- Pilih Subjek --</option>
                        <option>Pertanyaan Umum</option>
                        <option>Kolaborasi Proyek</option>
                        <option>Laporan Bug</option>
                        <option>Saran & Masukan</option>
                        <option>Lainnya</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="pesan" class="form-label fw-semibold">Pesan <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="pesan" rows="5"
                              placeholder="Tulis pesan Anda di sini..."></textarea>
                </div>

                <x-button href="#" variant="danger">
                    🚀 Kirim Pesan
                </x-button>

                <x-slot name="footer">
                    <small class="text-muted">Kami akan membalas pesan dalam 1-2 hari kerja.</small>
                </x-slot>
            </x-card>
        </div>

        {{-- Info Kontak --}}
        <div class="col-md-5">

            <h5 class="fw-bold mb-4">📍 Informasi Kontak</h5>

            @foreach ([['icon' => '📧', 'label' => 'Email', 'nilai' => 'admin@challenge-laravel.test'], ['icon' => '📞', 'label' => 'Telepon', 'nilai' => '0812-3456-7890'], ['icon' => '📍', 'label' => 'Alamat', 'nilai' => 'Bandung, Jawa Barat, Indonesia'], ['icon' => '🕐', 'label' => 'Jam Kerja', 'nilai' => 'Senin - Jumat, 08.00 - 17.00 WIB']] as $kontak)
            <div class="contact-info-item">
                <div class="fs-3">{{ $kontak['icon'] }}</div>
                <div>
                    <div class="text-muted small">{{ $kontak['label'] }}</div>
                    <div class="fw-semibold">{{ $kontak['nilai'] }}</div>
                </div>
            </div>
            @endforeach

            <div class="mt-4">
                <h6 class="fw-bold mb-3">🔗 Media Sosial</h6>
                <div class="d-flex gap-2 flex-wrap">
                    <x-button href="#" variant="dark">GitHub</x-button>
                    <x-button href="#" variant="primary">LinkedIn</x-button>
                    <x-button href="#" variant="info">Twitter</x-button>
                </div>
            </div>

            <div class="mt-4">
                <x-card>
                    <x-slot name="title">💡 Catatan</x-slot>
                    Form kontak ini bersifat <strong>tampilan saja</strong> dan belum memproses data.
                    Fungsionalitas pengiriman form akan diimplementasikan pada Bab 4 (Form &amp; Validasi).
                </x-card>
            </div>

        </div>
    </div>

@endsection
