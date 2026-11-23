<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $buku->exists ? 'Edit Buku' : 'Tambah Buku' }}</title>
</head>
<body>
    <h1>{{ $buku->exists ? 'Edit Buku' : 'Tambah Buku' }}</h1>

    <form method="POST"
        action="{{ $buku->exists ? route('buku.update', $buku) : route('buku.store') }}">

        @csrf

        @if ($buku->exists)
            @method('PUT')
        @endif

        <p>
            Kode Buku<br>
            <input type="text" name="kode"
                value="{{ old('kode', $buku->kode) }}">
            @error('kode')
                <br><small>{{ $message }}</small>
            @enderror
        </p>

        <p>
            Judul Buku<br>
            <input type="text" name="judul"
                value="{{ old('judul', $buku->judul) }}">
            @error('judul')
                <br><small>{{ $message }}</small>
            @enderror
        </p>

        <p>
            Kategori<br>
            <select name="kategori_id">
                <option value="">-- Pilih Kategori --</option>

                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}"
                        @selected(old('kategori_id', $buku->kategori_id) == $kategori->id)>
                        {{ $kategori->nama }}
                    </option>
                @endforeach
            </select>

            @error('kategori_id')
                <br><small>{{ $message }}</small>
            @enderror
        </p>

        <button type="submit">Simpan</button>
        <a href="{{ route('buku.index') }}">Kembali</a>
    </form>
</body>
</html>
