# LUMA — Progress Checkpoint (Arsip Phase 1A)

> **Catatan pembaruan 30 Desember 2026:** Dokumen ini adalah arsip kondisi
> setelah Phase 1A. Perkembangan terbaru ada di
> [`DEVELOPMENT_PROGRESS.md`](DEVELOPMENT_PROGRESS.md) dan hasil audit di
> [`PROJECT_AUDIT.md`](PROJECT_AUDIT.md). Phase 1B (mata kuliah, topik, dasbor
> akademik) sudah selesai.

> **Berkas ini adalah sumber kebenaran untuk melanjutkan pekerjaan.**
> Dibuat: 16 November 2026
> Diperbarui: 16 November 2026 — pemulihan setelah host/shell restart.
> Status: **Pekerjaan dijeda oleh pemilik proyek. Phase 1A selesai. Phase 1B belum dimulai.**

---

## 1. Identitas Proyek

| Item | Keterangan |
| --- | --- |
| Nama | **LUMA** |
| Tujuan | Aplikasi produktivitas akademik pribadi: mata kuliah & topik, catatan, materi, tugas, Flowboard, diari, dan progres belajar dalam satu ruang kerja. |
| Lokasi proyek | `D:\LUMA` |
| Bahasa antarmuka | Indonesia |
| Zona waktu | `Asia/Jakarta` |
| URL lokal | `http://localhost:8000` |
| Repositori Git | **Belum ada** (sesuai instruksi; tidak ada init/commit/push) |
| Deployment | **Belum ada** (menunggu persetujuan) |

---

## 2. Status Setiap Fase

| Fase | Status | Catatan |
| --- | --- | --- |
| Phase 0 — Inspeksi & perencanaan | ✅ Selesai | Laporan disetujui pemilik; keputusan memakai MySQL. |
| **Phase 1A — Fondasi, basis data, otentikasi** | ✅ **Selesai & terverifikasi** | 48 tes lulus; smoke test HTTP lulus; dokumentasi tersimpan. |
| Phase 1B — Sistem desain LUMA | ⏸️ **Belum dimulai** | Menunggu persetujuan pemilik. Jangan mulai tanpa izin. |
| Phase 2+ — Modul akademik | ⏸️ Belum dimulai | Mata kuliah, catatan, materi, tugas, Flowboard, diari, progres. |

**Penting:** Phase 1A **tidak boleh diulang**. Fondasi, migrasi, otentikasi, dan tes sudah selesai.

---

## 3. Fitur Phase 1A yang Sudah Selesai

### Fondasi & lingkungan
- Laravel 13.42.0 terpasang di `D:\LUMA` (skeleton `laravel/laravel` v13.0.0).
- PHP 8.5.0 (Herd Lite), Composer 2.11.2, Node.js v25.9.0, npm 11.12.1.
- Batas PHP dinaikkan: `upload_max_filesize=25M`, `post_max_size=32M`, `memory_limit=512M`, `max_execution_time=120`.
- `APP_NAME=LUMA`, `APP_URL=http://localhost:8000`, `APP_LOCALE=id`, `APP_FAKER_LOCALE=id_ID`, `APP_TIMEZONE=Asia/Jakarta`.
- `config/app.php` membaca zona waktu dari `APP_TIMEZONE`.
- Skeleton SQLite (`database/database.sqlite`) dihapus; seluruh migrasi memakai MySQL.
- Migrasi berjalan di basis data `luma` (users, cache, jobs).

### Basis data
- Server lokal: **MariaDB 10.4.32 (XAMPP)** — kompatibel MySQL, memakai driver `mysql`.
- Basis data `luma` (pengembangan) dan `luma_testing` (pengujian), charset `utf8mb4`.
- User aplikasi `luma_app` dengan hak hanya pada kedua basis data tersebut.
- Kata sandi basis data hanya tersimpan di `.env` dan `.env.testing` (keduanya diabaikan Git). Berkas secret sementara sudah dihapus.

### Otentikasi & akun
- Halaman masuk tunggal `/masuk` untuk admin dan pengguna; **tidak ada** pemilih peran atau input peran.
- Peran dibaca dari basis data dan redirect ditentukan server:
  - `admin` → `/admin/dasbor`
  - `user` → `/dasbor`
- Pendaftaran publik `/daftar` selalu membuat `role=user`, `status=active`; `role`/`status` dari request diabaikan.
- Mass assignment dibatasi: hanya `name`, `email`, `password`.
- Status akun: `active`, `suspended`, `deactivated`.
  - Akun nonaktif tidak dapat masuk.
  - Middleware `active` memeriksa status pada setiap permintaan dan memutus sesi bila berubah.
  - Menangguhkan akun menghapus sesi database milik akun tersebut.
- Rate limit: login maksimal 5 kegagalan per email+IP; pendaftaran 5 percobaan/menit per IP.
- Aturan kata sandi: minimal 10 karakter, memuat huruf dan angka, konfirmasi harus cocok.
- Email dinormalkan (trim + huruf kecil).
- "Ingat saya" tersedia; `last_login_at` dicatat saat berhasil masuk.

### Otorisasi
- Middleware alias:
  - `active` → `EnsureAccountIsActive`
  - `admin` → `EnsureUserIsAdmin`
  - `role.user` → `EnsureUserHasUserRole`
- Pengguna biasa tidak dapat membuka area admin; administrator tidak dapat membuka dasbor pengguna.
- Administrator **tidak memiliki rute** ke konten akademik privat.

### Profil & keamanan
- Satu halaman `/profil` menggabungkan profil dan keamanan.
- Ubah nama & email (email unik).
- Ubah kata sandi dengan verifikasi kata sandi saat ini.
- Peran/status hanya ditampilkan, tidak dapat diubah dari formulir.

### Administrasi akun (admin)
- `/admin/dasbor`: ringkasan jumlah pengguna/admin/status dan akun terbaru.
- `/admin/pengguna`: daftar akun, pencarian nama/email, filter peran & status, paginasi.
- Ubah status akun; administrator tidak dapat mengubah status akunnya sendiri.
- Administrator tidak mengakses data akademik pengguna.

### Perintah administrator
- `php artisan luma:create-admin`
  - Nama & email ditanyakan (atau lewat `--name` / `--email`).
  - Kata sandi **tersembunyi** + konfirmasi; tidak pernah ditampilkan.
  - Langsung di-hash (bcrypt) melalui cast `hashed`.
  - Minimal 10, maksimal 72 karakter, harus huruf + angka.
  - Menolak email duplikat dan email tidak valid.
  - Tidak ada kredensial bawaan.
  - Mode non-interaktif tanpa opsi yang diperlukan gagal dengan aman.

### Tampilan
- Halaman fungsional berbahasa Indonesia: masuk, daftar, dasbor pengguna, dasbor admin, kelola pengguna, profil, dan 403.
- Tema gelap sederhana memakai CSS inline pada `resources/views/components/ui-styles.blade.php`.
- **Sengaja belum memakai Vite/Tailwind** agar fondasi dapat diuji tanpa build. Phase 1B akan menggantinya.
- Menghormati `prefers-reduced-motion`.

### Dokumentasi
- `docs/01a-fondasi-otentikasi.md` — dokumentasi lengkap Phase 1A.
- `README.md` — ringkasan proyek, cara menjalankan, dan tautan dokumentasi.
- `docs/PROGRESS-CHECKPOINT.md` — berkas ini.

---

## 4. Hasil Pengujian Terakhir

Perintah: `php artisan test`

```
Tests:    48 passed (176 assertions)
Duration: 5.71s
```

Cakupan: autentikasi, pendaftaran, otorisasi peran, status akun, rate limit,
profil & kata sandi, administrasi akun, perintah `luma:create-admin`,
enum, dan redirect beranda.

> Tes **tidak dijalankan ulang** saat pembuatan checkpoint ini, sesuai instruksi.
> Angka di atas adalah hasil verifikasi terakhir sebelum jeda.

---

## 5. Hasil HTTP Smoke Test

Diuji terhadap server lokal (`php artisan serve`) sebelum jeda:

| Rute | Hasil |
| --- | --- |
| `/masuk` | `200` |
| `/daftar` | `200` |
| `/` | `302` → `/masuk` (tamu) |
| `/dasbor` | `302` → `/masuk` (tamu) |
| `/admin/dasbor` | `302` → `/masuk` (tamu) |

Halaman masuk memuat judul "Masuk ke LUMA" dan tautan "Daftar sebagai pengguna".
Halaman beranda juga mengarahkan ke halaman masuk dengan status akhir 200.

---

## 6. Konfigurasi Pengaman Testing

- `phpunit.xml` memakai MySQL: `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`,
  `DB_PORT=3306`, `DB_DATABASE=luma_testing`.
- `.env.testing` terpisah, memakai basis data `luma_testing`, `SESSION_DRIVER=array`,
  `CACHE_STORE=array`, `QUEUE_CONNECTION=sync`, `MAIL_MAILER=array`, `BCRYPT_ROUNDS=4`.
- `.env.testing` masuk `.gitignore`.
- **Pengaman wajib:** `tests/TestCase.php` menolak menjalankan tes jika
  `DB_DATABASE` bukan `luma_testing`. `RefreshDatabase` tidak boleh menyentuh `luma`.

---

## 7. Teknologi & Konfigurasi Penting

| Komponen | Nilai |
| --- | --- |
| Framework | Laravel 13.42.0 (PHP ^8.3) |
| PHP | 8.5.0 — Herd Lite (`C:\Users\Hype AMD\.config\herd-lite\bin\php.ini`) |
| Basis data | MariaDB 10.4.32 (XAMPP), port 3306 |
| DB pengembangan | `luma` |
| DB pengujian | `luma_testing` |
| DB user | `luma_app` @ `127.0.0.1` |
| Session/Cache/Queue | driver `database` (pengembangan) |
| Frontend | Blade + CSS inline (Phase 1A); Vite 7 + Tailwind 4 tersedia untuk Phase 1B |
| Auth | Ditulis tangan (tanpa Breeze) |
| Timezone | `Asia/Jakarta` |
| Locale | `id` (fallback `id`) |

### Keputusan arsitektur
1. **MySQL sebagai sumber kebenaran**; tidak ada SQLite.
2. **Satu pintu masuk**; peran tidak pernah dipilih pengguna.
3. **Peran/status di luar mass assignment**; diisi eksplisit di server.
4. **Admin hanya lewat CLI**; tidak ada rute/formulir pembuatan admin.
5. **Pemisahan area admin/pengguna** lewat middleware, bukan sekadar menu.
6. **Tanpa verifikasi email wajib / reset kata sandi email** pada MVP.
7. **Satu halaman Profil & Keamanan** (bukan dua halaman terpisah).
8. **Tanpa data demo/seed** di workspace nyata; factory hanya untuk tes.
9. **Tanpa Study Sessions / AI / API / Sanctum** pada MVP.
10. **Tes memakai basis data terpisah** dengan pengaman keras.
11. **Tampilan Phase 1A minimal**; desain final menyusul di Phase 1B.
12. **MariaDB 10.4 hanya untuk lokal**; produksi harus memakai versi lebih baru.

---

## 8. Masalah / Pekerjaan yang Belum Selesai

- **Phase 1B belum dikerjakan:** sistem desain LUMA (dark glassmorphism,
  Floating Pill nav, Glassy Sidebar V5, command palette Ctrl+K, bottom tab bar,
  micro-interaction, skeleton shimmer, state loading/empty/error, aksesibilitas).
- **Modul akademik belum ada:** mata kuliah/topik, catatan, materi, tugas,
  Flowboard, diari, progres.
- **Belum ada akun administrator nyata.** Basis data `luma` masih berisi
  0 pengguna. Pemilik perlu menjalankan `php artisan luma:create-admin`.
- Verifikasi email dan reset kata sandi lewat email belum diaktifkan (di luar MVP awal).
- Paginasi masih memakai markup bawaan Laravel tanpa gaya khusus (akan dibenahi di Phase 1B).
- Belum ada Git, commit, push, atau deployment.
- MariaDB 10.4.32 perlu ditingkatkan untuk produksi.

Tidak ada pekerjaan setengah jadi yang tertinggal: seluruh perubahan Phase 1A
sudah tersimpan di `D:\LUMA` dan telah diverifikasi.

---

## 9. Langkah Pertama Saat Melanjutkan

1. **Baca checkpoint ini** dan `docs/01a-fondasi-otentikasi.md` sebelum menyentuh kode.
2. **Jangan ulangi Phase 1A.** Jangan menghapus migrasi, menjalankan
   `migrate:fresh` pada `luma`, atau menulis ulang otentikasi.
3. Periksa apakah MariaDB masih berjalan di port 3306.
   - Jika sudah berjalan, **jangan hentikan atau ubah konfigurasinya**.
   - Jika berhenti, minta izin pemilik sebelum menyalakannya kembali.
4. Jika perlu memastikan baseline, jalankan `php artisan test` (opsional;
   checkpoint mencatat 48 tes lulus). Jangan arahkan tes ke `luma`.
5. Minta pemilik membuat akun admin dengan `php artisan luma:create-admin`
   (interaktif, kata sandi tersembunyi).
6. **Tunggu persetujuan eksplisit** sebelum memulai Phase 1B.
7. Setelah disetujui, mulai Phase 1B dari sistem desain; jangan menambah modul
   akademik sebelum desain disetujui.

---

## 10. Instruksi untuk Sesi Berikutnya

- **Phase 1A dinyatakan selesai.** Jangan mengulang, mereset, atau membangun
  ulang fondasi yang sudah ada.
- **Jangan memulai Phase 1B tanpa persetujuan pemilik.**
- Setelah pemilik menyetujui, **langsung lanjut ke Phase 1B**:
  token warna/tipografi, komponen kaca, Floating Pill nav, Glassy Sidebar V5,
  command palette Ctrl+K, bottom tab bar, micro-interaction, skeleton shimmer,
  state loading/empty/error terpisah, responsif, aksesibilitas, dan reduced motion.
- Pertahankan riwayat sesi/percapakan OpenCode. Jangan menghapus atau mereset sesi.
- Jangan melakukan Git init, commit, push, deployment, instalasi dependency,
  perubahan basis data, atau perubahan konfigurasi tanpa izin pemilik.
- Jangan menghentikan MariaDB atau service lain tanpa izin.
- Dokumentasikan setiap fase berikutnya dalam Bahasa Indonesia di `docs/`.
- Jangan mengklaim tes lulus tanpa benar-benar menjalankannya.

---

## 11. Catatan Operasional Saat Jeda

- MariaDB sempat berhenti karena **host/shell restart**, bukan karena
  dihentikan manual. MariaDB kemudian dinyalakan kembali sebagai proses
  latar belakang (proses `mysqld` PID 4444, port 3306) dan koneksi basis data `luma`
  diverifikasi dengan `php artisan migrate:status`: ketiga migrasi
  berstatus **Ran**. **Jangan hentikan** tanpa izin pemilik.
- Tiga server uji `php -S` (port 8123–8125) ikut berhenti saat host restart.
  Tidak ada server uji yang dibiarkan berjalan.
- Tidak ada build, watcher, atau server pengembangan milik proyek yang
  dijalankan sebagai bagian dari pekerjaan fitur.
- Tidak ada fitur yang sedang dikerjakan saat checkpoint ini diperbarui.
- Kata sandi basis data tidak dicetak di dokumentasi maupun checkpoint.
- Berkas secret sementara di folder Temp sudah dihapus; kredensial hanya ada di `.env`.

---

## 12. Berkas Kunci

```
docs/01a-fondasi-otentikasi.md
docs/PROGRESS-CHECKPOINT.md
README.md

app/Enums/Role.php
app/Enums/AccountStatus.php
app/Models/User.php
app/Http/Middleware/{EnsureAccountIsActive,EnsureUserIsAdmin,EnsureUserHasUserRole}.php
app/Http/Requests/Auth/{LoginRequest,RegisterRequest}.php
app/Http/Requests/{ProfileUpdateRequest,PasswordUpdateRequest}.php
app/Http/Requests/Admin/UpdateUserStatusRequest.php
app/Http/Controllers/Auth/{AuthenticatedSessionController,RegisteredUserController}.php
app/Http/Controllers/{ProfileController,DashboardController}.php
app/Http/Controllers/Admin/{DashboardController,UserController}.php
app/Console/Commands/CreateAdminCommand.php
app/Providers/AppServiceProvider.php
bootstrap/app.php
routes/web.php
database/migrations/0001_01_01_000000_create_users_table.php
database/factories/UserFactory.php
lang/id/{validation,auth,passwords}.php
resources/views/**
tests/TestCase.php
tests/Feature/**
tests/Unit/EnumsTest.php
phpunit.xml
```

---

**Checkpoint dibuat tanpa menjalankan ulang tes dan tanpa mengubah basis data.
Setelah host/shell restart, MariaDB dinyalakan kembali agar sesuai keadaan
dokumentasi; tidak ada perubahan skema maupun data. Pekerjaan fitur tetap
dihentikan sampai pemilik kembali.**
