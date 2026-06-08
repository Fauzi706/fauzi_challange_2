{{-- File: resources/views/components/badge.blade.php --}}
{{--
    Props:
    - color : warna Bootstrap (default: 'secondary')
              Pilihan: primary, secondary, success, danger, warning, info, dark, light

    Contoh penggunaan:
    <x-badge color="danger">Laravel</x-badge>
    <x-badge color="success">Selesai</x-badge>
    <x-badge color="warning">Proses</x-badge>
    <x-badge>Default</x-badge>
--}}

<span class="badge bg-{{ $color }} tag-badge">
    {{ $slot }}
</span>
