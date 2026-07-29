# Inventory Barang

Aplikasi inventory berbasis Laravel dengan database PostgreSQL Neon, Docker Compose, dan Traefik.

Compose menjalankan aplikasi sebagai modular monolith:

- `traefik`: reverse proxy dan dashboard.
- `app`: satu container Laravel untuk modul pencatatan, laporan, notifikasi, login Google, dan integrasi eksternal.

## Menjalankan

1. Salin `.env.example` menjadi `.env`.
2. Isi `DATABASE_URL` dengan connection string Neon PostgreSQL dan pastikan ada `sslmode=require`.
3. Atur akun admin awal melalui `ADMIN_EMAIL` dan `ADMIN_PASSWORD`. Jika dikosongkan, seeder membuat `admin@inventory.local` dengan password `password`.
4. Jika ingin login Google, isi `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, dan `GOOGLE_REDIRECT_URI`. Nama lama `GOOGLE_REDIRECT_URL` juga tetap didukung. Callback default untuk Traefik lokal adalah `http://localhost/auth/google/callback`.
5. Jika memakai Cloudinary, isi `CLOUDINARY_URL` atau pasangan `CLOUDINARY_CLOUD_NAME`, `CLOUDINARY_API_KEY`, dan `CLOUDINARY_API_SECRET`.
6. Jalankan:

```bash
docker compose up -d --build --remove-orphans
```

7. Buka aplikasi:

- `http://localhost/`
- `http://localhost/pencatatan`
- `http://localhost/laporan`
- `http://localhost/notifikasi`
- Dashboard Traefik: `http://localhost:8080`

Migration dan seeder otomatis dijalankan saat container aplikasi start.

## Catatan Neon

Gunakan format seperti berikut:

```text
postgresql://USER:PASSWORD@HOST/neondb?sslmode=require
```

Laravel membaca `DATABASE_URL` langsung untuk koneksi PostgreSQL.
