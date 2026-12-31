<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Daftar Ruang</title></head>
<body>
    <h1>Daftar Ruang Kampus</h1>
    <p>Login sebagai: <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->role }})</p>
    <form method="POST" action="{{ route('logout') }}">@csrf <button type="submit">Logout</button></form>

    <h2>Daftar Ruang</h2>
    <form method="GET" action="{{ route('ruang.index') }}">
        <p><label>Cari nama<br><input type="text" name="cari" value="{{ $cari }}" placeholder="Contoh: Seminar"></label></p>
        <p><label>Gedung<br>
            <select name="gedung_id">
                <option value="">Semua gedung</option>
                @foreach ($gedungs as $gedung)
                    <option value="{{ $gedung->id }}" @selected((string) $gedungId === (string) $gedung->id)>{{ $gedung->nama }}</option>
                @endforeach
            </select>
        </label></p>
        <button type="submit">Cari dan Filter</button>
        <a href="{{ route('ruang.index') }}">Reset</a>
    </form>

    @error('cari')<p>{{ $message }}</p>@enderror
    @error('gedung_id')<p>{{ $message }}</p>@enderror
    @if (session('status'))<p>{{ session('status') }}</p>@endif

    @can('kelola-ruang')<p><a href="{{ route('ruang.create') }}">Tambah Ruang</a></p>@endcan

    <table border="1" cellpadding="6">
        <thead><tr><th>Kode</th><th>Nama Ruang</th><th>Gedung</th>@can('kelola-ruang')<th>Aksi</th>@endcan</tr></thead>
        <tbody>
        @forelse ($ruangs as $ruang)
            <tr>
                <td>{{ $ruang->kode }}</td>
                <td>{{ $ruang->nama }}</td>
                <td>{{ $ruang->gedung->nama }}</td>
                @can('kelola-ruang')
                <td>
                    <a href="{{ route('ruang.edit', $ruang) }}">Ubah</a>
                    <form method="POST" action="{{ route('ruang.destroy', $ruang) }}">
                        @csrf @method('DELETE')
                        <button type="submit">Hapus</button>
                    </form>
                </td>
                @endcan
            </tr>
        @empty
            <tr><td colspan="{{ auth()->user()->can('kelola-ruang') ? 4 : 3 }}">Ruang tidak ditemukan.</td></tr>
        @endforelse
        </tbody>
    </table>
</body>
</html>
