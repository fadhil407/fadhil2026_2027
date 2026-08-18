# Sistem CRUD Data Siswa (All-in-One, Tanpa Database)

Satu file `index.php` berisi: register, login, logout, dan CRUD data siswa.
Penyimpanan pakai **session PHP** — bukan database. Artinya data hilang saat
session berakhir, browser ditutup total, atau server di-restart.

## Cara jalan

```
php -S localhost:8000
```

Buka `http://localhost:8000/index.php?action=register` untuk mulai.

## Kenapa data bisa hilang

Session PHP itu sifatnya sementara per-user, tersimpan di memori/file temp
server, dan akan dibersihkan otomatis (default PHP: setelah ~24 menit tidak
aktif, tergantung `session.gc_maxlifetime`). Ini bukan bug — ini konsekuensi
langsung dari "tanpa database".

## Kalau nanti butuh data permanen tanpa setup MySQL

Opsi paling ringan: simpan ke file JSON (`file_put_contents` /
`file_get_contents`) alih-alih session. Data akan bertahan antar-restart
server, tapi tetap tidak seaman/scalable database asli. Bilang saja kalau
kamu mau versi itu.

## Keamanan yang tetap dijaga meski tanpa DB

- Password di-hash pakai `password_hash()` / `password_verify()`
- Semua output di-escape pakai `htmlspecialchars()` (anti XSS)
- Halaman CRUD tetap diproteksi cek session login
