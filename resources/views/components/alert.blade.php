{{-- File: resources/views/components/alert.blade.php --}}
{{--
    Props:
    - type    : 'success' | 'danger' | 'warning' | 'info'  (default: 'info')
    - message : string — teks pesan yang ditampilkan

    Contoh penggunaan:
    <x-alert type="success" message="Data berhasil disimpan!" />
    <x-alert type="danger"  message="Terjadi kesalahan." />
    <x-alert type="warning" message="Perhatikan langkah ini." />
    <x-alert type="info"    message="Ini hanya informasi." />
--}}

@php
    $icons = [
        'success' => '✅',
        'danger'  => '❌',
        'warning' => '⚠️',
        'info'    => '💡',
    ];
    $icon = $icons[$type] ?? '💡';
@endphp

<div class="alert alert-{{ $type }} alert-dismissible fade show d-flex align-items-start gap-2 mb-3"
     role="alert">
    <span>{{ $icon }}</span>
    <span>{{ $message }}</span>
    <button type="button" class="btn-close ms-auto"
            data-bs-dismiss="alert" aria-label="Tutup"></button>
</div>
