# LUMA

Ruang produktivitas akademik: mata kuliah, catatan, materi, tugas, Flowboard,
diari, dan progres dalam satu aplikasi.

Dokumen ini adalah ringkasan proyek. Dokumentasi per fase berada di folder
[`docs/`](docs/).

## Status

**Phase 1C selesai** — fondasi otentikasi (Phase 1A), pengelolaan mata kuliah,
topik, dan dasbor akademik (Phase 1B), serta manajemen materi dengan penyimpanan
berkas privat (Phase 1C). Total 81 tes otomatis lulus.

Modul tugas, planner, dan fitur lanjutan menyusul pada fase berikutnya.

## Stack

- PHP 8.3+ (dikembangkan dengan PHP 8.5 / Herd Lite)
- Laravel 13
- MySQL / MariaDB (lokal: MariaDB 10.4 dari XAMPP)
- Blade + CSS (Tailwind direncanakan pada Phase 1B)
- Vite 7 + Tailwind 4 (belum dipakai di Phase 1A)

## Menjalankan

1. Pastikan MySQL/MariaDB berjalan di port 3306.
2. Siapkan `.env` (salin dari `.env.example`), isi kredensial basis data.
3. Jalankan migrasi dan server:

```powershell
php artisan migrate
php artisan serve
```

Buka `http://localhost:8000`.

## Membuat administrator

Administrator tidak dibuat dari halaman pendaftaran. Jalankan:

```powershell
php artisan luma:create-admin
```

Kata sandi diminta secara tersembunyi dan langsung di-hash. Tidak ada
kredensial bawaan.

## Pengujian

Tes memakai basis data terpisah `luma_testing` (MySQL). Ada pengaman yang
menolak menjalankan tes terhadap basis data pengembangan.

```powershell
php artisan test
```

## Dokumentasi

- [Audit Proyek](docs/PROJECT_AUDIT.md)
- [Development Progress](docs/DEVELOPMENT_PROGRESS.md)
- [Phase 1A — Fondasi, Basis Data, dan Otentikasi](docs/01a-fondasi-otentikasi.md)

## Lisensi

Proyek privat. Hak cipta pemilik LUMA.
