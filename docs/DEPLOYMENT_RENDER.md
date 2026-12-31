# Deployment LUMA ke Render (Docker)

## Ringkasan
LUMA adalah aplikasi Laravel 13 dengan Vite 7 + Tailwind CSS 4. Deployment menggunakan Dockerfile di root repository.

## Pengaturan Render
- Service Type: Web Service
- Runtime: Docker
- Branch: main
- Dockerfile Path: ./Dockerfile
- Health Check Path: /up
- Port: Render menetapkan `PORT` (default 10000). Aplikasi membaca `PORT` saat startup.

## Variabel Environment Wajib
APP_NAME=LUMA
APP_ENV=production
APP_DEBUG=false
APP_KEY=<generate dengan php artisan key:generate --show>
APP_URL=https://<nama-service>.onrender.com

DB_CONNECTION=mysql
DB_HOST=<host database eksternal>
DB_PORT=3306
DB_DATABASE=<nama database>
DB_USERNAME=<username database>
DB_PASSWORD=<password database>

## Variabel Tambahan Disarankan
LOG_LEVEL=info
SESSION_SECURE_COOKIE=true
SESSION_DRIVER=database
SESSION_LIFETIME=120

## Catatan Database
- Render tidak menyediakan MySQL managed. Gunakan provider MySQL eksternal.
- Jangan gunakan SQLite untuk produksi.
- Jangan jalankan `migrate:fresh`, `db:wipe`, atau perintah destruktif.
- Container menjalankan `php artisan migrate --force` saat startup. Untuk produksi dengan banyak instance, jalankan migrasi sebagai pre-deploy/release step.

## Penyimpanan File
- Upload material disimpan di disk `local` (private).
- Filesystem Render bersifat ephemeral. File dapat hilang saat redeploy/restart.
- Jika file harus persisten, gunakan persistent disk atau object storage setelah mendapat persetujuan.

## Keamanan
- Jangan commit `.env`.
- `APP_KEY` hanya diisi melalui Render.
- `APP_DEBUG=false` wajib di produksi.
- `SESSION_SECURE_COOKIE=true` wajib untuk HTTPS.
- `LOG_LEVEL=info` atau `warning` disarankan.
- Tidak ada kredensial yang boleh ditulis di Dockerfile atau source code.

## Pemeriksaan Sebelum Deploy
1. Pastikan `npm run build` berhasil.
2. Pastikan `php artisan test` lulus.
3. Pastikan migrasi kompatibel dengan MySQL.
4. Pastikan semua environment variables di Render terisi.

## Langkah Manual di Render
1. Buat Web Service dari repository ini.
2. Pilih Runtime Docker.
3. Set branch `main`.
4. Set Dockerfile path `./Dockerfile`.
5. Set health check path `/up`.
6. Isi semua environment variables di atas.
7. Deploy service.
8. Cek log container dan endpoint `/up`.
