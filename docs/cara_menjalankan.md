# Cara Menjalankan UAS Paket D

1. Masuk ke folder proyek.
2. Jalankan `composer install`.
3. Salin `.env.example` menjadi `.env`.
4. Jalankan `php artisan key:generate`.
5. Atur database lokal.
6. Tambahkan `UAS_ADMIN_PASSWORD` dan `UAS_READER_PASSWORD` pada `.env`.
7. Jalankan `php artisan migrate --seed` hanya pada basis data lokal terisolasi (jangan menghapus basis data bersama).
8. Jalankan `php artisan serve --port=8002`.
9. Buka `/login`.
10. Jalankan `php artisan test` sebelum merekam.

Aplikasi Paket D menggunakan URL utama `/ruang`.
