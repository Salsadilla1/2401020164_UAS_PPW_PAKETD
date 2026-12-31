# Catatan Issue dan Perbaikan UAS Paket D

## Temuan
Pada pengujian awal proses ubah data, validasi `unique` pada kolom `kode` berisiko menolak data yang kodenya tidak diubah. Selain itu, binding parameter pada `Route::resource('ruang', ...)` perlu dibuat eksplisit agar halaman ubah dan permintaan PUT mengarah ke record yang tepat. Pesan validasi pada filter GET juga belum ditampilkan di halaman daftar.

## Perbaikan
- Menambahkan `Rule::unique('ruangs', 'kode')->ignore($ruang->id)` pada `RuangController::update()`.
- Menetapkan `->parameters(['ruang' => 'ruang'])` dan `->except(['index', 'show'])` pada `routes/web.php`.
- Menambahkan blok `@error('cari')` dan `@error('gedung_id')` pada `resources/views/ruang/index.blade.php`.

## Verifikasi
Uji ulang: mengubah nama RG003 tanpa mengganti kodenya berhasil; mengirim kode RG001 duplikat ditolak; pencarian "Seminar" dan filter "Gedung Rektorat" tetap menghasilkan RG002. `php artisan test` menghasilkan 8 tests passed dan 20 assertions.
