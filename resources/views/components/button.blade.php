{{-- File: resources/views/components/button.blade.php --}}
{{--
    Props:
    - variant : varian Bootstrap (default: 'primary')
                Contoh: primary, secondary, success, danger, warning, info,
                        outline-primary, outline-danger, outline-light, light, dark
    - href    : jika diisi, render sebagai tag <a>; jika kosong, render sebagai <button>
    - type    : tipe button HTML (default: 'button')

    Contoh penggunaan:
    <x-button variant="primary" href="/halaman">Klik Saya</x-button>
    <x-button variant="outline-danger">Hapus</x-button>
    <x-button variant="secondary" type="submit">Simpan</x-button>
--}}

@if ($href)
    <a href="{{ $href }}" class="btn btn-{{ $variant }} px-4">
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" class="btn btn-{{ $variant }} px-4">
        {{ $slot }}
    </button>
@endif
