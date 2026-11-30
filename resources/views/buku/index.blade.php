<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Buku</title>
</head>
<body>
    <h1>Daftar Buku</h1>
    <p>Praktikum Pemrograman Web</p>

    <p>Masuk sebagai {{ auth()->user()->name }}</p>
    <p>Role: {{ auth()->user()->role }}</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Keluar</button>
    </form>

    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    @if (auth()->user()->can('admin'))
        <p>
            <a href="{{ route('buku.create') }}">Tambah Buku</a>
        </p>
    @endif

    <table border="1" cellpadding="8">
        <tr>
            <th>Kode</th>
            <th>Judul</th>
            <th>Kategori</th>
            @if (auth()->user()->can('admin'))
                <th>Aksi</th>
            @endif
        </tr>

        @foreach ($bukus as $buku)
            <tr>
                <td>{{ $buku->kode }}</td>
                <td>{{ $buku->judul }}</td>
                <td>{{ $buku->kategori->nama }}</td>

                @if (auth()->user()->can('admin'))
                    <td>
                        <a href="{{ route('buku.edit', $buku) }}">Edit</a>

                        <form action="{{ route('buku.destroy', $buku) }}"
                              method="POST"
                              style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                @endif
            </tr>
        @endforeach
    </table>

    @if ($bukus->isEmpty())
        <p>Belum ada data buku.</p>
    @endif
</body>
</html>