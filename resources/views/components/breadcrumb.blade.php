{{-- File: resources/views/components/breadcrumb.blade.php --}}
{{--
    Props:
    - items : array of ['label' => string, 'url' => string|null]
              Jika url = null, item dianggap sebagai halaman aktif (item terakhir).

    Contoh penggunaan:
    <x-breadcrumb :items="[
        ['label' => 'Beranda',    'url' => route('home')],
        ['label' => 'Portofolio', 'url' => null],
    ]" />

    Halaman beranda saja:
    <x-breadcrumb :items="[['label' => 'Beranda', 'url' => null]]" />
--}}

@if (!empty($items))
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        @foreach ($items as $item)
            @if ($item['url'])
                <li class="breadcrumb-item">
                    <a href="{{ $item['url'] }}" class="text-decoration-none text-danger">
                        {{ $item['label'] }}
                    </a>
                </li>
            @else
                <li class="breadcrumb-item active" aria-current="page">
                    {{ $item['label'] }}
                </li>
            @endif
        @endforeach
    </ol>
</nav>
@endif
