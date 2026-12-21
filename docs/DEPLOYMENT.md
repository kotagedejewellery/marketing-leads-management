# Panduan Deployment KGJ Leads

Dokumen ini ditujukan untuk pengelola teknis. Penggunaan aplikasi sehari-hari dijelaskan di [README.md](../README.md).

## Production VPS 1

- Lokasi aplikasi: `/opt/apps/sistem-management-leads`
- Domain: `https://leadcontrol.kotagedejewellery.tech`
- Reverse proxy: Traefik existing melalui network Docker eksternal `proxy`
- Database: PostgreSQL khusus aplikasi, tidak dipublikasikan ke host

Sebelum deploy pertama, arahkan DNS domain ke VPS 1, clone repository ke lokasi di atas, lalu salin `.env.production.example` menjadi `.env.production`. Isi `APP_KEY` dan `DB_PASSWORD` yang unik; file tersebut tidak boleh masuk Git.

## Auto deploy

Setiap push ke branch `main` menjalankan pemeriksaan CI kemudian deployment melalui GitHub Actions. Konfigurasikan secrets berikut:

- `VPS_HOST`
- `VPS_USER` dengan nilai `Kotagede-Jewellery`
- `VPS_SSH_KEY`
- `VPS_SSH_KNOWN_HOSTS`

Workflow hanya memperbarui project `leadcontrol`, lalu memeriksa endpoint `/up` dan menjalankan audit VPS.

## Migrasi dan backup

Migrasi database aplikasi berada di `database/postgres/` dengan nama berurutan, misalnya `007_add_field.sql`. Saat deploy, file baru dijalankan otomatis satu kali dan dicatat dengan checksum. File migrasi yang sudah pernah diterapkan tidak boleh diubah.

Deploy tidak membuat backup otomatis. Backup dilakukan manual ke `/opt/backups/leadcontrol` **sebelum** push ke `main`, karena push langsung memicu deploy dan migrasi:

```bash
mkdir -p /opt/backups/leadcontrol
cd /opt/apps/sistem-management-leads
docker compose --env-file .env.production -f compose.production.yml exec -T db \
  pg_dump -U marketing_leads -Fc marketing_leads \
  > /opt/backups/leadcontrol/leadcontrol-$(date +%Y%m%d-%H%M).dump
ls -lh /opt/backups/leadcontrol
```

Pastikan file `.dump` terbaru berukuran lebih dari 0 byte sebelum deploy. Hapus backup lama secara manual sesuai kapasitas disk.

Runner menolak migrasi yang mengandung `DROP DATABASE`, `DROP SCHEMA`, `DROP TABLE`, `DROP COLUMN`, atau `TRUNCATE`.

### Mengisi perpindahan tahap dari riwayat (sekali jalan)

Perpindahan tahap sebelum pencatatan otomatis aktif dapat dibangun ulang dari riwayat lead. Perintah ini hanya menambah baris bertanda `source = 'history'`, tidak mengubah lead, dan menolak berjalan dua kali. Sudah dijalankan di production pada 21 Desember 2026 (6.426 baris Masuk langsung, 292 perpindahan, 0 lead dilewati); bagian ini disimpan sebagai catatan. Jalankan setelah versi dengan migrasi `029` ter-deploy:

```bash
cd /opt/apps/sistem-management-leads
# 1. Uji coba: menampilkan ringkasan, tidak menulis data
docker compose --env-file .env.production -f compose.production.yml exec -T app php artisan leads:backfill-stage-transitions
# 2. Buat backup seperti di atas, lalu terapkan
docker compose --env-file .env.production -f compose.production.yml exec -T app php artisan leads:backfill-stage-transitions --apply
```

Lead dengan riwayat yang tidak konsisten dilewati dan dicantumkan di ringkasan. Perubahan tahap oleh orang yang sama dalam 5 menit digabung menjadi satu perpindahan, sama seperti pencatatan otomatis.

## Deploy manual

```bash
cd /opt/apps/sistem-management-leads
bash scripts/deploy-production.sh
```

Gunakan `compose.production.yml` untuk production. File `docker-compose.yml` hanya untuk development lokal.

Scheduler dan aplikasi memakai pengguna `www-data` serta cache bersama. Pada instalasi yang sebelumnya menjalankan scheduler sebagai root, lakukan perbaikan kepemilikan cache sebelum menerapkan perubahan:

1. Pastikan service account dapat dibaca pengguna aplikasi: `docker compose --env-file .env.production -f compose.production.yml exec -T -u www-data app test -r /run/secrets/google-service-account.json`. Jika gagal, perbaiki izin file kredensial sebelum melanjutkan.
2. Pastikan sinkronisasi tidak sedang berjalan, lalu hentikan scheduler: `docker compose --env-file .env.production -f compose.production.yml stop scheduler`.
3. Perbaiki kepemilikan cache tanpa menghapus isinya: `docker compose --env-file .env.production -f compose.production.yml exec -T -u 0 app chown -R www-data:www-data /var/www/html/storage/framework/cache`.
4. Deploy versi baru, lalu periksa `docker compose --env-file .env.production -f compose.production.yml exec -T scheduler id`, log scheduler, dan hasil sinkronisasi dari aplikasi.

Untuk menjalankan perintah Artisan yang mengakses cache atau sinkronisasi secara manual, gunakan `exec -u www-data` agar file cache tidak kembali dibuat oleh root.
