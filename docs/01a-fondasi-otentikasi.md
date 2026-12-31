# LUMA — Phase 1A: Fondasi, Basis Data, dan Otentikasi

Dokumen ini merangkum pekerjaan **Phase 1A** pada aplikasi LUMA: fondasi Laravel 13,
koneksi MySQL/MariaDB, sistem akun dengan satu pintu masuk, peran dan status akun,
perintah pembuatan administrator, serta pengujian otomatis.

Status: **selesai dan terverifikasi** pada 16 November 2026.

---

## 1. Ringkasan

Phase 1A membangun fondasi yang aman sebelum modul akademik dibuat. Fokusnya:

- Laravel 13 berjalan di `D:\LUMA` dengan PHP 8.5 (Herd Lite).
- Basis data **MySQL** (server lokal: MariaDB 10.4.32 dari XAMPP) sebagai sumber kebenaran.
- Satu halaman masuk untuk administrator dan pengguna; peran dibaca dari basis data.
- Pendaftaran publik selalu membuat akun `user` berstatus `active`.
- Peran dan status **tidak pernah** diterima dari formulir atau permintaan pengguna.
- Administrator dibuat hanya lewat perintah terminal yang aman.
- Tidak ada data contoh/demo di basis data pengembangan.
- Pengujian otomatis berjalan di basis data terpisah `luma_testing`.

---

## 2. Prasyarat Lingkungan

| Komponen | Versi/ketentuan |
| --- | --- |
| PHP | 8.3+ (dipakai: 8.5.0 dari Herd Lite) |
| Laravel | 13.42.0 |
| Composer | 2.11.2 |
| Basis data | MySQL/MariaDB; lokal memakai MariaDB 10.4.32 (XAMPP) |
| Node.js | v25.9.0 dan npm 11.12.1 (dipakai pada Phase 1B) |
| Zona waktu | `Asia/Jakarta` |
| Bahasa | Indonesia |

> Catatan: XAMPP membawa **MariaDB**, bukan Oracle MySQL. Laravel memakai driver
> `mysql` dan MariaDB 10.4 kompatibel untuk pengembangan lokal. Untuk produksi,
> gunakan MySQL 8+ atau MariaDB versi LTS yang lebih baru.

---

## 3. Konfigurasi Lingkungan

### 3.1 Berkas lingkungan

| Berkas | Fungsi | Status Git |
| --- | --- | --- |
| `.env` | Konfigurasi lokal pengembangan (`luma`) | diabaikan |
| `.env.testing` | Konfigurasi pengujian (`luma_testing`) | diabaikan |
| `.env.example` | Templat tanpa kredensial asli | dilacak |

Nilai penting pada `.env`:

```dotenv
APP_NAME=LUMA
APP_URL=http://localhost:8000
APP_LOCALE=id
APP_FALLBACK_LOCALE=id
APP_FAKER_LOCALE=id_ID
APP_TIMEZONE=Asia/Jakarta

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=luma
DB_USERNAME=luma_app
DB_PASSWORD=<kata-sandi-kuat-lokal>
```

`config/app.php` kini membaca zona waktu dari `APP_TIMEZONE` (bukan `UTC` tetap).

### 3.2 Basis data lokal

Dua basis data dibuat:

- `luma` — data pengembangan nyata (saat ini kosong, tanpa data contoh).
- `luma_testing` — khusus pengujian; dihapus dan dimigrasi ulang setiap tes.

Pengguna basis data aplikasi: `luma_app` (hak penuh hanya pada kedua basis data
tersebut). Pengguna `root` XAMPP tanpa kata sandi **tidak** dipakai oleh aplikasi.

Contoh pembuatan ulang (jalankan sebagai root, ganti kata sandi):

```sql
CREATE DATABASE IF NOT EXISTS `luma` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE IF NOT EXISTS `luma_testing` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'luma_app'@'127.0.0.1' IDENTIFIED BY '<kata-sandi-kuat-lokal>';
GRANT ALL PRIVILEGES ON `luma`.* TO 'luma_app'@'127.0.0.1';
GRANT ALL PRIVILEGES ON `luma_testing`.* TO 'luma_app'@'127.0.0.1';
FLUSH PRIVILEGES;
```

### 3.3 Pengaman basis data pengujian

`tests/TestCase.php` menolak menjalankan tes jika `DB_DATABASE` bukan
`luma_testing`. Dengan begitu, `RefreshDatabase` tidak mungkin menghapus data
pengembangan di `luma`.

`phpunit.xml` juga diarahkan ke MySQL:

```xml
<env name="DB_CONNECTION" value="mysql"/>
<env name="DB_HOST" value="127.0.0.1"/>
<env name="DB_PORT" value="3306"/>
<env name="DB_DATABASE" value="luma_testing"/>
```

---

## 4. Struktur Data Pengguna

Tabel `users` setelah migrasi:

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | bigint unsigned | Kunci utama |
| `name` | varchar(255) | Nama tampilan |
| `email` | varchar(255) unik | Dinormalkan menjadi huruf kecil |
| `email_verified_at` | timestamp nullable | Belum dipakai untuk verifikasi wajib |
| `password` | varchar(255) | Hash bcrypt |
| `role` | enum(`admin`, `user`) | Default `user` |
| `status` | enum(`active`, `suspended`, `deactivated`) | Default `active` |
| `last_login_at` | timestamp nullable | Diperbarui saat masuk berhasil |
| `remember_token` | varchar(100) nullable | Fitur "ingat saya" |
| `created_at`, `updated_at` | timestamp | Standar Eloquent |

Nilai enum dipetakan ke kelas PHP:

- `App\Enums\Role` — `Admin`, `User`, lengkap dengan label dan nama route dasbor.
- `App\Enums\AccountStatus` — `Active`, `Suspended`, `Deactivated`.

`App\Models\User` memakai cast enum dan menyediakan helper `isAdmin()`,
`isUser()`, `isActive()`, `dashboardRoute()`, serta `markLoggedIn()`.

Kolom yang boleh diisi massal tetap hanya `name`, `email`, `password`
(atribut `#[Fillable]`). Peran dan status diisi secara eksplisit di server.

---

## 5. Alur Otentikasi dan Otorisasi

### 5.1 Satu pintu masuk

- Halaman masuk: `/masuk` (`login`).
- Tidak ada pemilih peran dan tidak ada masukan peran pada formulir.
- Setelah kredensial valid, server membaca `role` dari basis data:
  - `admin` → `/admin/dasbor`
  - `user` → `/dasbor`
- Email dinormalkan (trim + huruf kecil) sebelum autentikasi.

### 5.2 Pendaftaran publik

- Halaman `/daftar` (`register`).
- Pengguna baru selalu mendapat `role = user` dan `status = active`.
- Jika permintaan menyertakan `role` atau `status`, nilainya diabaikan karena
  tidak termasuk data tervalidasi dan tidak fillable.
- Aturan kata sandi: minimal 10 karakter, harus memuat huruf dan angka,
  serta konfirmasi harus cocok.
- Pendaftaran dibatasi 5 percobaan per menit per alamat IP.

### 5.3 Pembatasan percobaan masuk

- Maksimal 5 kegagalan per kombinasi email + IP sebelum dikunci sementara.
- Pesan kunci menggunakan bahasa Indonesia dan menyebut sisa waktu.
- Kunci dibersihkan setelah masuk berhasil.

### 5.4 Status akun

- Akun `suspended` atau `deactivated` tidak dapat masuk.
- Middleware `active` memeriksa status pada **setiap** permintaan; jika status
  berubah saat sesi berjalan, pengguna langsung dikeluarkan.
- Saat administrator menangguhkan akun, seluruh sesi basis data milik akun itu
  dihapus agar berlaku seketika.

### 5.5 Middleware

| Alias | Kelas | Perilaku |
| --- | --- | --- |
| `active` | `EnsureAccountIsActive` | Keluar + arahkan ke login jika akun tidak aktif |
| `admin` | `EnsureUserIsAdmin` | Pengguna biasa diarahkan ke dasbornya |
| `role.user` | `EnsureUserHasUserRole` | Administrator diarahkan ke dasbor admin |

Kelompok rute:

- `['auth', 'active']` — profil dan keamanan (kedua peran).
- `['auth', 'active', 'role.user']` — dasbor pengguna dan modul akademik nanti.
- `['auth', 'active', 'admin']` — area administrator.

Administrator **tidak** memiliki rute ke konten akademik privat pengguna.

---

## 6. Membuat Administrator

Administrator tidak dibuat lewat pendaftaran publik. Gunakan perintah:

```powershell
php artisan luma:create-admin
```

Perilaku:

- Menanyakan nama, email, kata sandi, dan ulangan kata sandi.
- Kata sandi **tersembunyi** saat diketik dan tidak pernah ditampilkan.
- Kata sandi di-hash oleh cast `hashed` (bcrypt).
- Minimal 10 karakter, maksimal 72 karakter, harus memuat huruf dan angka.
- Email harus valid dan belum terdaftar.
- Akun dibuat dengan `role = admin`, `status = active`, dan `email_verified_at` terisi.
- Tidak ada kredensial bawaan.
- Mode non-interaktif tanpa `--name`/`--email` akan gagal dengan aman, karena
  kata sandi wajib dimasukkan secara tersembunyi.

Opsi yang tersedia (kata sandi tetap ditanyakan secara tersembunyi):

```powershell
php artisan luma:create-admin --name="Nama Admin" --email="admin@luma.local"
```

Jika email sudah terdaftar, perintah menolak dan tidak mengubah akun yang ada.

---

## 7. Rute

| Metode | URI | Nama | Akses |
| --- | --- | --- | --- |
| GET | `/` | `home` | Publik (mengarahkan sesuai peran) |
| GET | `/masuk` | `login` | Tamu |
| POST | `/masuk` | — | Tamu |
| GET | `/daftar` | `register` | Tamu |
| POST | `/daftar` | — | Tamu |
| POST | `/keluar` | `logout` | Terautentikasi |
| GET | `/profil` | `profile.edit` | Terautentikasi + aktif |
| PATCH | `/profil` | `profile.update` | Terautentikasi + aktif |
| PUT | `/profil/kata-sandi` | `profile.password` | Terautentikasi + aktif |
| GET | `/dasbor` | `dashboard` | Pengguna aktif |
| GET | `/admin/dasbor` | `admin.dashboard` | Administrator aktif |
| GET | `/admin/pengguna` | `admin.users.index` | Administrator aktif |
| PATCH | `/admin/pengguna/{user}/status` | `admin.users.status` | Administrator aktif |

Halaman tamu yang diakses akun yang sudah masuk akan diarahkan otomatis ke
dasbor sesuai peran.

---

## 8. Profil dan Keamanan

Satu halaman `/profil` menggabungkan informasi akun dan keamanan:

- Ubah nama dan email (email harus unik).
- Peran dan status ditampilkan sebagai informasi, bukan input.
- Ubah kata sandi dengan verifikasi kata sandi saat ini.
- Kata sandi baru mengikuti aturan yang sama (min. 10 karakter, huruf + angka).

Pengiriman `role` atau `status` pada formulir profil tidak berpengaruh.

---

## 9. Tampilan Phase 1A

Tampilan saat ini sengaja **minimal dan fungsional**:

- Tema gelap sederhana dengan CSS inline pada komponen `ui-styles`.
- Tanpa ketergantungan pada build Vite/Tailwind agar fondasi dapat diuji lebih dulu.
- Halaman: masuk, daftar, dasbor pengguna, dasbor admin, kelola pengguna, profil,
  dan halaman 403.
- Bahasa antarmuka: Indonesia.
- Menghormati `prefers-reduced-motion`.

**Phase 1B** akan mengganti lapisan ini dengan sistem desain LUMA lengkap:
dark glassmorphism, Floating Pill nav, Glassy Sidebar V5, command palette Ctrl+K,
bottom tab bar seluler, micro-interaction, skeleton shimmer, serta state
loading/empty/error yang terpisah.

---

## 10. Pengujian

Perintah:

```powershell
php artisan test
```

Hasil terakhir (16 November 2026):

```
Tests:    48 passed (176 assertions)
Duration: 6.59s
```

Cakupan pengujian:

- **Autentikasi** — halaman masuk, login pengguna/admin, redirect sesuai peran,
  kata sandi salah, akun ditangguhkan/nonaktif, rate limit, logout, pemeriksaan
  status pada setiap permintaan.
- **Pendaftaran** — akun baru selalu `user`/`active`, injeksi `role`/`status`
  diabaikan, email unik, kata sandi lemah ditolak, konfirmasi wajib cocok,
  normalisasi email.
- **Otorisasi** — tamu diarahkan ke login, pengguna tidak dapat membuka area
  admin, administrator tidak dapat membuka dasbor pengguna.
- **Profil** — ubah nama/email, email unik, eskalasi peran/status ditolak,
  ganti kata sandi, verifikasi kata sandi saat ini.
- **Administrasi akun** — daftar, pencarian, tangguhkan/aktifkan, larangan
  mengubah status sendiri, validasi status.
- **Perintah admin** — pembuatan admin, hash kata sandi, konfirmasi tidak cocok,
  email duplikat, mode non-interaktif, email tidak valid.
- **Enum dan redirect beranda**.

Uji asap HTTP manual juga dilakukan:

```
/masuk        -> 200
/daftar       -> 200
/             -> 302 ke /masuk
/dasbor       -> 302 ke /masuk
/admin/dasbor -> 302 ke /masuk
```

Basis data pengembangan `luma` berisi **0 pengguna** — tidak ada data contoh.

---

## 11. Keputusan Keamanan Penting

1. **Peran/status di luar mass assignment.** `$fillable` hanya nama, email, kata sandi.
2. **Pendaftaran tidak menerima peran.** Nilai selalu dipaksa di controller.
3. **Admin hanya lewat CLI.** Tidak ada rute atau formulir untuk membuat admin.
4. **Kata sandi tersembunyi dan ter-hash.** Tidak ada kredensial bawaan.
5. **Rate limit login dan pendaftaran.**
6. **Sesi diputus saat akun dinonaktifkan/ditangguhkan.**
7. **Pemisahan area admin dan pengguna** lewat middleware, bukan hanya menu.
8. **Basis data uji terpisah** dengan pengaman di `TestCase`.
9. **Tidak ada data demo** di workspace nyata.

---

## 12. Batasan Phase 1A

- Tampilan belum memakai desain final LUMA (menunggu Phase 1B).
- Verifikasi email dan reset kata sandi lewat email belum diaktifkan.
- Modul akademik belum ada; dasbor hanya menampilkan state kosong.
- MariaDB 10.4 hanya untuk lokal; produksi perlu versi yang lebih baru.
- Belum ada repository Git, commit, atau deployment (menunggu persetujuan).

---

## 13. Pemecahan Masalah

**MariaDB tidak berjalan**

```powershell
C:\xampp\mysql\bin\mysqld.exe --defaults-file=C:\xampp\mysql\bin\my.ini --console
```

**Access denied untuk `luma_app`**

Periksa `DB_USERNAME`, `DB_PASSWORD`, dan host (`127.0.0.1` vs `localhost`) di `.env`.
Pastikan pengguna dibuat untuk host yang dipakai.

**Perubahan `.env` tidak terbaca**

```powershell
php artisan config:clear
```

**Tes menolak berjalan**

Pesan "DB_DATABASE harus luma_testing" berarti pengaman bekerja. Periksa
`phpunit.xml` dan `.env.testing`; jangan mengarahkan tes ke `luma`.

---

## 14. Berkas Penting

```
app/Enums/Role.php
app/Enums/AccountStatus.php
app/Models/User.php
app/Http/Middleware/EnsureAccountIsActive.php
app/Http/Middleware/EnsureUserIsAdmin.php
app/Http/Middleware/EnsureUserHasUserRole.php
app/Http/Requests/Auth/LoginRequest.php
app/Http/Requests/Auth/RegisterRequest.php
app/Http/Requests/ProfileUpdateRequest.php
app/Http/Requests/PasswordUpdateRequest.php
app/Http/Requests/Admin/UpdateUserStatusRequest.php
app/Http/Controllers/Auth/AuthenticatedSessionController.php
app/Http/Controllers/Auth/RegisteredUserController.php
app/Http/Controllers/ProfileController.php
app/Http/Controllers/DashboardController.php
app/Http/Controllers/Admin/DashboardController.php
app/Http/Controllers/Admin/UserController.php
app/Console/Commands/CreateAdminCommand.php
app/Providers/AppServiceProvider.php
bootstrap/app.php
routes/web.php
database/migrations/0001_01_01_000000_create_users_table.php
database/factories/UserFactory.php
lang/id/validation.php
lang/id/auth.php
lang/id/passwords.php
resources/views/layouts/{app,guest}.blade.php
resources/views/components/{ui-styles,flash}.blade.php
resources/views/auth/{login,register}.blade.php
resources/views/dashboard.blade.php
resources/views/admin/dashboard.blade.php
resources/views/admin/users/index.blade.php
resources/views/profile/edit.blade.php
tests/TestCase.php
tests/Feature/Auth/*
tests/Feature/Admin/UserManagementTest.php
tests/Feature/ProfileTest.php
tests/Feature/HomeRedirectTest.php
tests/Feature/Console/CreateAdminCommandTest.php
tests/Unit/EnumsTest.php
phpunit.xml
```

---

## 15. Langkah Berikutnya

1. **Phase 1B** — sistem desain LUMA: token warna/tipografi, komponen kaca,
   navigasi pil mengambang, sidebar, command palette, bottom tab bar, state
   loading/empty/error, aksesibilitas, dan reduced motion.
2. Setelah disetujui, modul akademik dibangun bertahap: mata kuliah/topik,
   catatan, materi, tugas, Flowboard, diari, dan progres.
