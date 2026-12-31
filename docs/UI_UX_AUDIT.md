# LUMA — Audit UI/UX & Kesiapan Halaman

Tanggal: 30 Desember 2026

## 1. Halaman yang Sudah Ada

| Area | Route | Status | Keterangan |
| --- | --- | --- | --- |
| Beranda | `/` | Ada (redirect) | Tamu diarahkan ke `/masuk`; belum ada landing page |
| Masuk / Daftar | `/masuk`, `/daftar` | Ada | Fungsional, memakai `layouts.guest` |
| Dasbor pengguna | `/dasbor` | Ada | Statistik nyata, progres topik, mata kuliah terbaru, topik aktif, tugas mendatang |
| Mata kuliah | `/mata-kuliah` | Ada | Daftar + tambah/ubah/hapus; belum ada pencarian |
| Detail mata kuliah | `/mata-kuliah/{subject}` | Ada | Topik, materi, tugas dalam satu halaman |
| Profil & keamanan | `/profil` | Ada | Ubah profil dan kata sandi |
| Dasbor admin | `/admin/dasbor` | Ada | Ringkasan akun dan akun terbaru |
| Kelola pengguna | `/admin/pengguna` | Ada | Pencarian, filter peran/status, ubah status |
| Galat 403 | — | Ada | Halaman akses ditolak |

## 2. Fitur Backend yang Sudah Beres

- Phase 1A: autentikasi, peran, status akun, middleware, profil, admin pengguna.
- Phase 1B: mata kuliah, topik, status topik, progres topik, dasbor.
- Phase 1C: materi (unggah, unduh, ubah, hapus) dengan penyimpanan privat.
- Phase 1D: tugas (CRUD, deadline, status, penanda terlambat).

## 3. Yang Belum Ada

| Kebutuhan | Status |
| --- | --- |
| Landing page publik | Belum ada |
| Sidebar + header melayang, pencarian, tema | Belum ada |
| Halaman Materi (pustaka + cari + filter mata kuliah) | Belum ada; materi hanya tampil di detail mata kuliah |
| Halaman Tugas (ringkasan + cari + filter) | Belum ada; tugas hanya tampil di detail mata kuliah |
| Halaman Progres akademik | Belum ada; progres hanya di dasbor |
| Study Planner (Phase 1F) | Belum ada |
| Identitas visual Muted Romantic Glass, tipografi editorial, latar fotografi | Belum ada |
| Pencarian mata kuliah | Belum ada |

## 4. Batasan yang Dipertahankan

- Semua route, controller, model, relasi, validasi, policy, dan otorisasi yang ada tetap dipakai.
- Progres akademik dihitung dari topik selesai, bukan jumlah berkas.
- Administrator tetap tidak dapat membuka modul akademik pengguna.
- Pendaftaran publik tetap membuat akun pengguna biasa.
- Tidak ada reset atau penghapusan database. Migrasi baru hanya menambah tabel.
- Semua teks uji yang dipakai tes lama dipertahankan (mis. "Belum ada mata kuliah",
  "Unggah materi", "Tambah tugas", "Kelola Pengguna", "Masuk ke LUMA").
