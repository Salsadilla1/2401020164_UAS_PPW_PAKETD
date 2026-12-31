# Laporan Singkat UAS Praktikum Pemrograman Web

**Nama:** Salsadilla Frisca Anjani  
**NIM:** 2401020164  
**Paket:** D — Daftar Ruang Kampus  
**Kelas:** Semester V (Praktikum Selasa)

## Alur MVC dan basis data

Aplikasi menggunakan Laravel. Tabel `gedungs` menjadi tabel induk dan `ruangs` menjadi tabel anak. Satu gedung memiliki banyak ruang (`hasMany`), sedangkan satu ruang memiliki satu gedung (`belongsTo`). Route memanggil `RuangController`, controller membaca model Eloquent, lalu menampilkan view Blade.

Tabel `ruangs` memiliki `kode` unik, `nama`, dan foreign key `gedung_id`. Data awal adalah RG001 Lab Komputer (Gedung Teknik) dan RG002 Ruang Seminar (Gedung Rektorat).

## Hasil pengujian

| Skenario | Hasil |
|---|---|
| Daftar ruang normal | Berhasil |
| Pembaca mencari Seminar | Hanya RG002 tampil |
| Filter Gedung Rektorat | Hanya RG002 tampil |
| Filter gabungan | Hasil sesuai |
| Admin tambah/ubah/hapus RG003 | Berhasil |
| Kode RG001 duplikat | Ditolak validasi |
| Pembaca membuka route tulis | Ditolak server dengan 403 |
| Feature test | 8 tes lulus, 20 assertions |

## Masalah dan perbaikan

Pada pengujian awal, pesan validasi filter tidak terlihat jelas. Perbaikan dilakukan dengan menambahkan blok `@error` pada view daftar, kemudian request invalid diuji ulang.

## Keamanan dan deployment

Login menggunakan session dan password hashing. Route tulis dibatasi middleware server-side. Form menggunakan CSRF dan output Blade menggunakan escaping. Aplikasi didemonstrasikan secara lokal dengan `php artisan serve --port=8002`; hosting publik tidak diwajibkan.
