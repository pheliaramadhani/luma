# LUMA — Audit Proyek

Tanggal audit: 30 Desember 2026
Lokasi: `D:\LUMA`

Dokumen ini mencatat kondisi aktual proyek sebelum dan sesudah pekerjaan Phase 1B.
Sumber kebenaran adalah kode dan basis data, bukan catatan lama.

---

## 1. Ringkasan Kondisi Awal

| Area | Temuan |
| --- | --- |
| Framework | Laravel 13 (`laravel/framework ^13.0`), PHP 8.5.0 |
| Frontend | Blade + CSS inline (`components/ui-styles.blade.php`), Vite/Tailwind belum dipakai |
| Basis data | MySQL/MariaDB 10.4.32 (XAMPP), driver `mysql`, database `luma` dan `luma_testing` |
| Migrasi awal | `users`, `cache`, `jobs`, `sessions`, `password_reset_tokens` sudah `Ran` di `luma` |
| Data `luma` | 0 pengguna, tanpa data contoh |
| Phase 1A | Selesai: login tunggal, registrasi publik role user, peran/status dari server, middleware `active`/`admin`/`role.user`, `luma:create-admin`, profil & keamanan, admin user management, 48 tes |
| Modul akademik | **Belum ada** (tidak ada migration, model, controller, route, atau view akademik) |
| Dokumentasi | `README.md`, `docs/01a-fondasi-otentikasi.md`, `docs/PROGRESS-CHECKPOINT.md` |
| Duplikasi | Tidak ditemukan implementasi ganda untuk fitur yang sama |

## 2. Masalah Lingkungan yang Ditemukan

- Koneksi `luma_app` ke `luma` dan `luma_testing` ditolak (`Access denied`, error 1044).
  Basis data dan tabelnya utuh; hak akses pengguna `luma_app` hanya `USAGE`.
- Perbaikan: hak akses `ALL PRIVILEGES` untuk `luma_app` pada `luma` dan `luma_testing`
  dipulihkan lewat akun `root` lokal. Tidak ada data yang dihapus atau diubah.
- Setelah pemulihan, `php artisan test` baseline: **48 passed (176 assertions)**.
- Database `glowin_db` dan database lain di server lokal tidak disentuh.

## 3. Kondisi Setelah Pekerjaan

Phase 1B — Core Academic Foundation telah diimplementasikan:

- Tabel `subjects` dan `topics` (migrasi tambahan, aman, tidak destruktif).
- Model `Subject` dan `Topic` dengan relasi ke `User` dan relasi `Subject` ↔ `Topic`.
- Enum `TopicStatus`: `not_started`, `in_progress`, `completed`.
- CRUD mata kuliah dan CRUD/status topik dengan validasi dan otorisasi server.
- Policy `SubjectPolicy` dan `TopicPolicy` untuk isolasi data antarpengguna.
- Dasbor pengguna menampilkan statistik nyata dari database.
- Tes otomatis baru untuk mata kuliah, topik, isolasi data, dan dasbor.
- Total tes: **69 passed (262 assertions)**.

## 4. Keputusan Teknis

1. Progres akademik dihitung dari **topik selesai / total topik**, bukan dari jumlah file.
2. Setiap mata kuliah dimiliki `user_id`; topik dimiliki melalui `subject_id`.
   Penghapusan mata kuliah menghapus topiknya (`cascadeOnDelete`).
3. Nama mata kuliah unik per pengguna; judul topik unik per mata kuliah.
4. Administrator tidak memiliki akses ke modul akademik pengguna (middleware `role.user`).
5. Desain tetap memakai komponen CSS yang sudah ada; palet diarahkan ke biru
   (Midnight Monochrome — Blue Edition) tanpa menambah dependency frontend.
6. Tidak ada operasi Git, reset database, atau perubahan stack.

## 5. Kondisi Setelah Phase 1C — Manajemen Materi

Phase 1C telah diimplementasikan:

- Tabel `materials` (migration tambahan, aman, tidak destruktif).
- Model `Material` dengan relasi ke `Subject` dan pembersihan berkas fisik saat dihapus.
- Unggah, unduh, ubah, dan hapus materi dengan validasi tipe/ukuran maksimal 20 MB.
- Berkas disimpan di `storage/app/private/materials/{user_id}` dengan nama acak dan
  hanya dapat diunduh lewat controller yang memeriksa policy kepemilikan.
- Policy `MaterialPolicy` untuk isolasi data antarpengguna.
- Halaman mata kuliah menampilkan bagian Materi.
- Tes `MaterialManagementTest` ditambahkan.
- Total tes: **81 passed (318 assertions)**.

## 6. Kondisi Setelah Phase 1D — Manajemen Tugas

Phase 1D telah diimplementasikan:

- Tabel `assignments` (migration tambahan, aman, tidak destruktif).
- Model `Assignment`, enum `AssignmentStatus`, policy `AssignmentPolicy`.
- CRUD tugas dengan deadline dan status, validasi, serta isolasi data antarpengguna.
- Halaman mata kuliah menampilkan bagian Tugas dengan penanda terlambat.
- Dasbor menampilkan tugas mendatang dan jumlah tugas terlambat.
- Tes `AssignmentManagementTest` ditambahkan.
- Total tes: **92 passed (372 assertions)**.

## 7. Kondisi Setelah Phase 1E — Progres Akademik

- Halaman `GET /progres` (`progress.index`) dengan ring progres keseluruhan,
  statistik topik, daftar per mata kuliah, dan topik aktif.
- Progres tetap dihitung dari topik selesai, bukan jumlah berkas.

## 8. Kondisi Setelah Phase 1F — Study Planner

- Tabel `study_plans` (migration tambahan, aman, tidak destruktif).
- Model `StudyPlan`, enum `PlannerStatus`, policy, request, controller, factory.
- Halaman `GET /planner` dengan kalender bulanan, CRUD rencana belajar, status,
  dan tampilan deadline tugas.

## 9. Kondisi Setelah Phase 4 — UI/UX Redesign

- Identitas visual Muted Romantic Glass diterapkan (token warna, tipografi
  Newsreader + Manrope, glassmorphism, tema terang/gelap, responsif).
- Layout baru: sidebar melayang, header melayang, navigasi mobile.
- Landing page publik di `/`.
- Halaman materi, tugas, progres, dan planner ditambahkan.
- Pencarian/filter pada mata kuliah, materi, dan tugas.
- Total tes: **103 passed (455 assertions)**.

## 10. Pekerjaan Berikutnya

1. **Phase 2** — Admin panel sudah memiliki dasar (dasbor, kelola pengguna);
   dilanjutkan bila ada kebutuhan operasional tambahan.
2. ~~Penambahan aset fotografi lokal untuk latar~~ — selesai: `public/images/landing-hero.png`
   dan `public/images/workspace-bg.png` kini tersedia dan dimuat oleh landing, guest,
   dan layout aplikasi.
3. Penyempurnaan visual lanjutan (animasi halus, empty state, dan polish) bila
   dibutuhkan.
4. Phase 3 — Study Session masih belum diimplementasikan (fitur tahap lanjut; ditunda sesuai pedoman master prompt).

## 11. Pekerjaan Terbaru — Penguatan Privasi dan Aset

- Penguatan otorisasi server (defense-in-depth) ditambahkan pada controller
  `TopicController`, `AssignmentController`, dan `PlannerController` (pemanggilan
  `Gate::authorize` di method store/update/updateStatus).
- File uji baru `tests/Feature/WorkspacePrivacyTest.php` menambah 9 pengujian
  isolasi ruang kerja antarpengguna (mata kuliah, topik, materi, unduhan berkas,
  tugas, planner, progres, pencarian, filter, dan statistik dasbor).
- Aset fotografi lokal ditambahkan untuk latar landing dan ruang kerja.
- Total pengujian: **112 passed (513 assertions)**.
