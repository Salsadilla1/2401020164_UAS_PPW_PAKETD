# UAS Praktikum Pemrograman Web — Paket D

Nama : Salsadilla Frisca Anjani
NIM  : 2401020164
PAKET: D (Daftar Ruang Kampus)

Aplikasi Daftar Ruang Kampus berbasis Laravel.

## Fitur

- Login dan logout berbasis session.
- Role admin dan pembaca.
- Relasi Gedung–Ruang.
- CRUD ruang untuk admin.
- Pencarian nama ruang dan filter gedung melalui GET.
- Pencarian dan filter dapat digunakan bersama.
- Validasi kode ruang unik, nama wajib, dan gedung wajib ada.
- CSRF pada form mutasi data.
- Middleware server-side `can:kelola-ruang`.
- Escaping output Blade.
- Feature test akses, CRUD, edit, dan validasi duplikat.

## Data awal

```text
RG001 | Lab Komputer | Gedung Teknik
RG002 | Ruang Seminar | Gedung Rektorat
```

Data uji CRUD:

```text
RG003 | Ruang Rapat
```

## Menjalankan lokal

```bash
composer install
copy .env.example .env
php artisan key:generate
```

Atur database pada `.env`, lalu tambahkan password lokal yang tidak disimpan ke repository:

```env
UAS_ADMIN_PASSWORD=isi-password-lokal
UAS_READER_PASSWORD=isi-password-lokal
```

Jalankan pada basis data lokal yang terisolasi:

```bash
php artisan migrate --seed
php artisan serve --port=8002
```

Jangan menjalankan perintah yang menghapus basis data bersama.

Buka `http://127.0.0.1:8002/login`.

