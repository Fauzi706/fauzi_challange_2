{{-- File: resources/views/components/card.blade.php --}}
{{--
    Slot yang tersedia:
    - title  (opsional) : judul card
    - $slot             : konten utama card
    - footer (opsional) : isi bagian footer card

    Contoh penggunaan:

    <x-card>
        <x-slot name="title">Judul Card</x-slot>
        Ini adalah isi konten card.
        <x-slot name="footer">
            <small class="text-muted">Footer di sini</small>
        </x-slot>
    </x-card>

    Tanpa title dan footer:
    <x-card>Konten singkat.</x-card>
--}}

<div class="card border-0 shadow-sm h-100">

    @isset($title)
    <div class="card-header bg-transparent border-bottom fw-semibold">
        {{ $title }}
    </div>
    @endisset

    <div class="card-body">
        {{ $slot }}
    </div>

    @isset($footer)
    <div class="card-footer bg-transparent border-top text-muted small">
        {{ $footer }}
    </div>
    @endisset

</div>
