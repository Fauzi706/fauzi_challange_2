# Challenge Bab 2 — Blade Component Library

Dokumentasi lengkap penggunaan 5 Blade Component yang tersedia di proyek ini.

---

## 1. `<x-alert>`

Komponen notifikasi untuk menampilkan pesan kepada pengguna.

### Props

| Prop      | Tipe   | Default | Deskripsi                                           |
|-----------|--------|---------|-----------------------------------------------------|
| `type`    | string | `info`  | Tipe alert: `success`, `danger`, `warning`, `info`  |
| `message` | string | `''`    | Teks pesan yang ditampilkan                         |

### Contoh Penggunaan

```blade
<x-alert type="success" message="Data berhasil disimpan!" />
<x-alert type="danger"  message="Terjadi kesalahan sistem." />
<x-alert type="warning" message="Perhatikan langkah ini sebelum melanjutkan." />
<x-alert type="info"    message="Form ini hanya tampilan, belum berfungsi." />
```

---

## 2. `<x-card>`

Komponen card Bootstrap yang mendukung slot title, body, dan footer.

### Slot

| Slot     | Wajib | Deskripsi                       |
|----------|-------|---------------------------------|
| `title`  | Tidak | Judul card di bagian header     |
| `$slot`  | Ya    | Konten utama card               |
| `footer` | Tidak | Konten footer card              |

### Contoh Penggunaan

```blade
{{-- Card lengkap dengan title dan footer --}}
<x-card>
    <x-slot name="title">Judul Card</x-slot>
    Ini adalah isi konten card yang bisa diisi teks atau HTML apapun.
    <x-slot name="footer">
        <small class="text-muted">Terakhir diperbarui: hari ini</small>
    </x-slot>
</x-card>

{{-- Card tanpa title dan footer --}}
<x-card>Konten singkat tanpa judul.</x-card>
```

---

## 3. `<x-badge>`

Komponen badge/label kecil dengan warna yang dapat dikustomisasi.

### Props

| Prop    | Tipe   | Default       | Deskripsi                      |
|---------|--------|---------------|--------------------------------|
| `color` | string | `secondary`   | Warna Bootstrap untuk badge    |

### Warna yang Tersedia

`primary` · `secondary` · `success` · `danger` · `warning` · `info` · `dark` · `light`

### Contoh Penggunaan

```blade
<x-badge color="danger">Laravel</x-badge>
<x-badge color="success">Selesai</x-badge>
<x-badge color="warning">Dalam Pengerjaan</x-badge>
<x-badge color="info">Tutorial</x-badge>
<x-badge>Default</x-badge>
```

---

## 4. `<x-button>`

Komponen tombol yang dapat dirender sebagai `<button>` atau `<a>` secara otomatis.

### Props

| Prop      | Tipe        | Default    | Deskripsi                                              |
|-----------|-------------|------------|--------------------------------------------------------|
| `variant` | string      | `primary`  | Varian warna Bootstrap                                 |
| `href`    | string/null | `null`     | Jika diisi, render sebagai tag `<a>`                   |
| `type`    | string      | `button`   | Tipe HTML button (`button`, `submit`, `reset`)         |

### Contoh Penggunaan

```blade
{{-- Sebagai link --}}
<x-button href="{{ route('home') }}" variant="primary">Ke Beranda</x-button>

{{-- Sebagai tombol biasa --}}
<x-button variant="outline-danger">Hapus</x-button>

{{-- Sebagai tombol submit form --}}
<x-button type="submit" variant="success">Simpan Data</x-button>

{{-- Varian outline --}}
<x-button variant="outline-primary">Outline Primary</x-button>
<x-button variant="outline-light">Outline Light</x-button>
```

---

## 5. `<x-breadcrumb>`

Komponen navigasi breadcrumb untuk menunjukkan posisi halaman saat ini.

### Props

| Prop    | Tipe  | Default | Deskripsi                                                    |
|---------|-------|---------|--------------------------------------------------------------|
| `items` | array | `[]`    | Array of `['label' => string, 'url' => string atau null]`    |

> Item terakhir dengan `url => null` akan ditampilkan sebagai halaman aktif.

### Contoh Penggunaan

```blade
{{-- Halaman beranda (satu level) --}}
<x-breadcrumb :items="[
    ['label' => 'Beranda', 'url' => null]
]" />

{{-- Halaman dua level --}}
<x-breadcrumb :items="[
    ['label' => 'Beranda',    'url' => route('home')],
    ['label' => 'Portofolio', 'url' => null],
]" />

{{-- Halaman tiga level --}}
<x-breadcrumb :items="[
    ['label' => 'Beranda', 'url' => route('home')],
    ['label' => 'Blog',    'url' => route('blog')],
    ['label' => 'Detail Artikel', 'url' => null],
]" />
```
