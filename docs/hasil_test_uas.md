# Hasil Pengujian UAS Paket D

Perintah:

```bash
php artisan test --filter=AksesRuangTest
```

Skenario yang diuji:

1. Tamu diarahkan ke halaman login.
2. Pembaca dapat membuka daftar ruang.
3. Pembaca ditolak ketika membuka form tulis.
4. Admin dapat menyimpan RG003.
5. Form edit memakai update/PUT dan mengubah data yang sama.
6. Kode ruang duplikat RG001 ditolak.

Hasil pengujian terakhir:

```text
8 tests passed
20 assertions
```
