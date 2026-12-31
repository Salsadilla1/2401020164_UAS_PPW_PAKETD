<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $ruang->exists ? 'Ubah' : 'Tambah' }} Ruang</title></head>
<body>
    <h1>{{ $ruang->exists ? 'Ubah' : 'Tambah' }} Ruang</h1>
    @if ($errors->any())<ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
    <form method="POST" action="{{ $ruang->exists ? route('ruang.update', $ruang) : route('ruang.store') }}">
        @csrf
        @if ($ruang->exists) @method('PUT') @endif
        <p><label>Kode<br><input name="kode" value="{{ old('kode', $ruang->kode) }}" required></label></p>
        <p><label>Nama Ruang<br><input name="nama" value="{{ old('nama', $ruang->nama) }}" required></label></p>
        <p><label>Gedung<br><select name="gedung_id" required>
            <option value="">Pilih gedung</option>
            @foreach ($gedungs as $gedung)
                <option value="{{ $gedung->id }}" @selected((string) old('gedung_id', $ruang->gedung_id) === (string) $gedung->id)>{{ $gedung->nama }}</option>
            @endforeach
        </select></label></p>
        <button type="submit">Simpan</button>
        <a href="{{ route('ruang.index') }}">Kembali</a>
    </form>
</body>
</html>
