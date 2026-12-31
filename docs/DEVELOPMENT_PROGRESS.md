# LUMA — Development Progress

Diperbarui: 30 Desember 2026

## Status Fase

| Fase | Status | Keterangan |
| --- | --- | --- |
| Phase 0 — Audit | ✅ Selesai | Audit 30 Des 2026; lihat `docs/PROJECT_AUDIT.md` |
| Phase 1A — Fondasi & Otentikasi | ✅ Selesai | Dipertahankan, tidak diulang; 48 tes awal lulus |
| Phase 1B — Core Academic Foundation | ✅ Selesai | Mata kuliah, topik, relasi, dasbor akademik |
| Phase 1C — Academic Materials | ✅ Selesai | Materi dan penyimpanan file privat |
| Phase 1D — Assignment Management | ✅ Selesai | Tugas, deadline, status, tampilan dasbor |
| Phase 1E — Academic Progress | ✅ Selesai | Progres keseluruhan dan per mata kuliah |
| Phase 1F — Study Planner | ✅ Selesai | Kalender belajar, rencana, status |
| Phase 4 — UI/UX Redesign | ✅ Selesai | Muted Romantic Glass, sidebar/header, landing page |
| Phase 2 — Admin Panel | 🟡 Dasar selesai | Dasbor admin dan kelola pengguna dari Phase 1A |
| Halaman Pengaturan | ✅ Selesai | `GET /pengaturan` — preferensi tema dan ringkasan akun |
| Phase 3 — Study Session | ⏳ Belum | Fitur tahap lanjut, belum diimplementasikan |

## Phase 1B — Yang Dikerjakan

### Database
- Migration `2026_12_30_000001_create_subjects_table.php`
  - `subjects`: `id`, `user_id` (FK ke `users`, cascade), `name`, `code`, `description`,
    `credits`, `semester`, timestamps. Unik `(user_id, name)`.
- Migration `2026_12_30_000002_create_topics_table.php`
  - `topics`: `id`, `subject_id` (FK ke `subjects`, cascade), `title`, `description`,
    `status` enum (`not_started`, `in_progress`, `completed`), timestamps.
    Unik `(subject_id, title)`, indeks `(subject_id, status)`.
- Dijalankan dengan `php artisan migrate` pada `luma`. Tidak ada reset atau penghapusan data.

### Backend
- Enum `App\Enums\TopicStatus` (label, badge, helper).
- Model `App\Models\Subject`: relasi `user()`, `topics()`, `progressPercent()`,
  `completedTopicsCount()`.
- Model `App\Models\Topic`: relasi `subject()`, cast status ke enum.
- `App\Models\User`: tambah relasi `subjects()`.
- Policy `SubjectPolicy`, `TopicPolicy`: hanya pemilik data yang boleh melihat/mengubah.
- Request: `SubjectRequest`, `TopicRequest`, `UpdateTopicStatusRequest`.
- Controller: `SubjectController` (index, create, store, show, edit, update, destroy),
  `TopicController` (store, update, updateStatus, destroy).
- `DashboardController`: statistik nyata (jumlah mata kuliah, total topik, topik selesai,
  sedang dipelajari, persentase progres, mata kuliah terbaru, topik aktif).

### Route (grup `auth`, `active`, `role.user`)
| Metode | URI | Nama |
| --- | --- | --- |
| GET | `/mata-kuliah` | `subjects.index` |
| GET | `/mata-kuliah/buat` | `subjects.create` |
| POST | `/mata-kuliah` | `subjects.store` |
| GET | `/mata-kuliah/{subject}` | `subjects.show` |
| GET | `/mata-kuliah/{subject}/ubah` | `subjects.edit` |
| PATCH | `/mata-kuliah/{subject}` | `subjects.update` |
| DELETE | `/mata-kuliah/{subject}` | `subjects.destroy` |
| POST | `/mata-kuliah/{subject}/topik` | `topics.store` |
| PATCH | `/topik/{topic}` | `topics.update` |
| PATCH | `/topik/{topic}/status` | `topics.status` |
| DELETE | `/topik/{topic}` | `topics.destroy` |

### Tampilan
- `resources/views/subjects/{index,create,edit,show,_form}.blade.php`.
- `resources/views/dashboard.blade.php` diperbarui dengan data nyata dan empty state.
- Navigasi pengguna menambah tautan **Mata Kuliah**.
- `components/ui-styles.blade.php`: palet aksen diarahkan ke biru, tambah komponen
  progress bar, tombol bahaya, textarea, layout topik responsif.

### Pengujian
- `tests/Feature/SubjectManagementTest.php` — CRUD, validasi, keunikan per pengguna,
  isolasi data, pembatasan tamu/admin, progres.
- `tests/Feature/TopicManagementTest.php` — CRUD topik, status, validasi, isolasi data.
- `tests/Feature/DashboardTest.php` — empty state, statistik nyata, isolasi data.
- `tests/Feature/Auth/AuthenticationTest.php` — satu teks empty state dasbor disesuaikan.
- Hasil: **69 passed (262 assertions)**.
- `tests/Feature/Admin/UserManagementTest.php` dan Phase 1A lainnya tetap lulus.

## Phase 1C — Manajemen Materi

### Database
- Migration `2026_12_30_000003_create_materials_table.php`
  - `materials`: `id`, `subject_id` (FK ke `subjects`, cascade), `title`, `description`,
    `original_name`, `file_path`, `mime_type`, `file_size`, timestamps.
    Indeks `(subject_id, created_at)`.
- Dijalankan dengan `php artisan migrate` pada `luma`. Tidak ada reset atau penghapusan data.

### Backend
- Model `App\Models\Material`: relasi `subject()`, `humanSize()`, `extension()`.
  Event `deleting` menghapus berkas fisik di disk `local`.
- `Subject`: relasi `materials()`; event `deleting` menghapus seluruh berkas materi
  (karena cascade database tidak memicu event model).
- Policy `MaterialPolicy`: hanya pemilik mata kuliah yang boleh mengunduh/mengubah/menghapus.
- Request `MaterialRequest`: validasi judul, deskripsi, berkas (wajib saat unggah,
  opsional saat ubah), maksimal 20 MB, tipe: PDF, DOC/DOCX, PPT/PPTX, XLS/XLSX,
  TXT, MD, JPG/JPEG, PNG, WEBP.
- Controller `MaterialController`: `store`, `update`, `download`, `destroy`.
- File disimpan di disk `local` (`storage/app/private/materials/{user_id}/{uuid}.{ext}`),
  nama acak, tidak dapat diakses langsung dari web. Unduhan lewat controller dengan
  pemeriksaan policy dan `Content-Disposition: attachment`.

### Route (grup `auth`, `active`, `role.user`)
| Metode | URI | Nama |
| --- | --- | --- |
| POST | `/mata-kuliah/{subject}/materi` | `materials.store` |
| PATCH | `/materi/{material}` | `materials.update` |
| GET | `/materi/{material}/unduh` | `materials.download` |
| DELETE | `/materi/{material}` | `materials.destroy` |

### Tampilan
- `resources/views/subjects/show.blade.php`: bagian Materi — daftar materi, tombol
  Unduh, ubah detail/ganti berkas, hapus, dan formulir unggah materi.
- `components/ui-styles.blade.php`: input berkas mengikuti gaya kolom formulir.

### Pengujian
- `tests/Feature/MaterialManagementTest.php` — unggah, validasi tipe/ukuran, ubah
  metadata, ganti/hapus berkas, unduh, berkas hilang, hapus materi/mata kuliah,
  isolasi data, tamu/admin, tampilan daftar materi.
- Hasil: **81 passed (318 assertions)** — termasuk seluruh tes Phase 1A dan 1B.

## Phase 1D — Manajemen Tugas

### Database
- Migration `2026_12_30_000004_create_assignments_table.php`
  - `assignments`: `id`, `subject_id` (FK ke `subjects`, cascade), `title`, `description`
    (nullable), `deadline` (datetime), `status` enum (`not_started`, `in_progress`,
    `completed`, default `not_started`), timestamps. Unik `(subject_id, title)`,
    indeks `(subject_id, deadline)` dan `(subject_id, status)`.
- Dijalankan dengan `php artisan migrate` pada `luma`. Tidak ada reset atau penghapusan data.

### Backend
- Enum `App\Enums\AssignmentStatus` (label, badge, helper).
- Model `App\Models\Assignment`: relasi `subject()`, cast `deadline` ke datetime dan
  `status` ke enum, helper `isOverdue()`.
- `Subject`: tambah relasi `assignments()`.
- Policy `AssignmentPolicy`: hanya pemilik mata kuliah yang boleh mengubah/menghapus.
- Request `AssignmentRequest` (judul unik per mata kuliah, deadline wajib, status),
  `UpdateAssignmentStatusRequest`.
- Controller `AssignmentController`: `store`, `update`, `updateStatus`, `destroy`.
- `SubjectController::show`: memuat daftar tugas urut deadline.
- `DashboardController`: memuat `upcomingAssignments` (tugas belum selesai dengan
  deadline mendatang, maksimal 5) dan `overdueAssignments` (jumlah tugas terlambat).

### Route (grup `auth`, `active`, `role.user`)
| Metode | URI | Nama |
| --- | --- | --- |
| POST | `/mata-kuliah/{subject}/tugas` | `assignments.store` |
| PATCH | `/tugas/{assignment}` | `assignments.update` |
| PATCH | `/tugas/{assignment}/status` | `assignments.status` |
| DELETE | `/tugas/{assignment}` | `assignments.destroy` |

### Tampilan
- `resources/views/subjects/show.blade.php`: bagian Tugas — daftar tugas dengan badge
  status, deadline, penanda Terlambat, ubah status, ubah detail, hapus, dan formulir
  tambah tugas.
- `resources/views/dashboard.blade.php`: kartu **Tugas mendatang** dan jumlah tugas terlambat.
- `components/ui-styles.blade.php`: input `datetime-local` mengikuti gaya kolom formulir.

### Pengujian
- `tests/Feature/AssignmentManagementTest.php` — CRUD tugas, validasi, keunikan judul,
  ubah status, hapus tugas saat mata kuliah dihapus, isolasi data, tamu/admin, tampilan
  halaman mata kuliah, dan tugas mendatang di dasbor.
- Hasil: **92 passed (372 assertions)** — termasuk seluruh tes Phase 1A sampai 1C.

## Phase 1E — Progres Akademik

### Backend
- Controller `ProgressController`: progres keseluruhan dan per mata kuliah, daftar
topik sedang dipelajari. Progres tetap dihitung dari topik selesai.
- Route `GET /progres` (`progress.index`).

### Tampilan
- `resources/views/progress/index.blade.php`: ring progres keseluruhan, statistik
  topik, daftar per mata kuliah dengan progress bar, dan daftar topik aktif.

## Phase 1F — Study Planner

### Database
- Migration `2026_12_30_000005_create_study_plans_table.php` (id, subject_id FK
  cascade, title, notes, start_at, end_at, status enum planned/completed,
  timestamps; indeks subject_id + start_at/status).

### Backend
- Enum `PlannerStatus`, model `StudyPlan`, policy `StudyPlanPolicy`,
  request `StudyPlanRequest` dan `UpdatePlannerStatusRequest`, controller
  `PlannerController` (kalender bulanan, CRUD, status), factory `StudyPlanFactory`.
- `Subject`: relasi `studyPlans()`.
- Route `planner.index/store/update/status/destroy`.

### Tampilan
- `resources/views/planner/index.blade.php`: kalender bulanan dengan navigasi bulan,
  rencana belajar dan deadline tugas, formulir tambah rencana, daftar rencana bulan
  ini, dan rencana mendatang.

## Phase 4 — UI/UX Redesign (Muted Romantic Glass)

### Fondasi
- `components/ui-styles.blade.php`: token warna baru (plum, charcoal, dusty rose,
  mauve, blush, ivory, lavender, sage), tipografi Newsreader + Manrope via Google
  Fonts, glassmorphism, tema terang/gelap (`data-theme` + localStorage),
  komponen landing, calendar, ring, dan responsif.
- `layouts/app.blade.php`: sidebar melayang, header melayang dengan pencarian,
  tombol tema, notifikasi, menu akun, dan navigasi mobile.
- `layouts/guest.blade.php`: latar fotografi (opsional lokal) + kartu kaca.

### Halaman
- `landing.blade.php`: landing page publik dengan hero, preview dasbor, fitur,
  cara kerja, dan ajakan daftar.
- `dashboard.blade.php`, `subjects/index.blade.php`, `materials/index.blade.php`,
  `assignments/index.blade.php`, `progress/index.blade.php`, `planner/index.blade.php`
  disesuaikan dengan identitas baru.
- Pencarian/filter pada mata kuliah, materi, dan tugas.
- View composer di `AppServiceProvider` menghitung jumlah tugas terlambat untuk
  badge sidebar dan notifikasi.

### Aset
- Latar fotografi belum dibuat otomatis (generator sibuk). Sistem siap membaca
  `public/images/landing-hero.jpg` dan `public/images/workspace-bg.jpg` bila
  tersedia. Sebelum itu, latar memakai gradasi CSS.

### Pengujian
- Total: **103 passed (455 assertions)** — termasuk tes baru `LibraryPagesTest`
  dan `PlannerTest`.

## Pekerjaan Terbaru — Penguatan Privasi dan Aset (30 Desember 2026)

- Penguatan otorisasi server pada `TopicController`, `AssignmentController`, dan
  `PlannerController`.
- File uji `WorkspacePrivacyTest` (9 tes, 58 assertion) untuk isolasi ruang kerja.
- Aset fotografi lokal: `public/images/landing-hero.png` dan `public/images/workspace-bg.png`.
- Total pengujian: **112 passed (513 assertions)**.

## Catatan
- Database pengembangan `luma` berisi 0 pengguna; tidak ada data contoh.
- Hak akses `luma_app` pada `luma` dan `luma_testing` dipulihkan pada audit.
- Tidak ada perubahan Git atau deployment.
