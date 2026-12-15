# Deploy CampusBites

GitHub hanya menyimpan kode. Untuk menjalankan Laravel sebagai website publik, aplikasi perlu di-deploy ke hosting PHP. Panduan ini memakai:

- **GitHub** — source code dan auto-deploy
- **Render** — hosting Laravel (gratis, Docker)
- **Supabase** — database PostgreSQL

## 1. Siapkan Supabase

1. Buat project di [supabase.com](https://supabase.com).
2. Buka **Project Settings → Database → Connection string**.
3. Pilih **Session pooler** (port `5432`), jangan Transaction pooler (`6543`).
4. Catat:
   - Host, contoh `aws-0-ap-southeast-1.pooler.supabase.com`
   - Username, contoh `postgres.abcdefghijklmnop`
   - Password database
   - Nama database: `postgres`

> Gunakan **Session pooler** karena Laravel/PDO memakai prepared statements.
> Jangan pernah commit password database ke GitHub.

## 2. Generate APP_KEY

Di folder project:

```bash
php artisan key:generate --show
```

Simpan hasilnya (formatnya `base64:...`). Key ini dipakai sebagai `APP_KEY` di Render.

## 3. Deploy ke Render

1. Buka [render.com](https://render.com) dan login dengan GitHub.
2. Pilih **New → Blueprint**.
3. Hubungkan repo `DidiSlothStanca/campus-bites`.
4. Render akan membaca `render.yaml`. Isi environment variable yang diminta:

| Variable | Nilai |
|---|---|
| `APP_KEY` | hasil `php artisan key:generate --show` |
| `APP_URL` | `https://<nama-service>.onrender.com` (bisa diubah setelah service dibuat) |
| `DB_HOST` | host Session pooler Supabase |
| `DB_USERNAME` | username Session pooler, contoh `postgres.abcdefghijklmnop` |
| `DB_PASSWORD` | password database Supabase |
| `RUN_SEEDER` | `true` untuk deploy pertama |

5. Klik **Apply** dan tunggu build selesai.
6. Buka **Logs**. Container akan otomatis:
   - menjalankan migrasi,
   - mengisi data demo jika `RUN_SEEDER=true`.
7. Setelah deploy pertama berhasil, ubah `RUN_SEEDER` menjadi `false` agar seeder tidak dijalankan ulang setiap restart.

Kalau tidak memakai Blueprint, buat **New → Web Service** dengan pengaturan:

- Runtime: **Docker**
- Dockerfile path: `./Dockerfile`
- Health check path: `/up`

lalu isi environment variable yang sama seperti tabel di atas.

## 4. Buka aplikasi

Setelah status **Live**, buka:

```
https://<nama-service>.onrender.com
```

Akun demo:

- Owner: `/owner/login`
  - Username: `kantin-pojok`, `kantin-bu-lilik`, `kantin-family`, `kantin-pakde`
  - Password: `canteen123`
- Student: `/student/login` — isi nama, NIM, dan password.

## 5. Tes koneksi Supabase dari lokal (opsional)

Ubah `.env` lokal:

```env
DB_CONNECTION=pgsql
DB_HOST=aws-0-ap-southeast-1.pooler.supabase.com
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres.abcdefghijklmnop
DB_PASSWORD=password-supabase
DB_SSLMODE=require
```

Lalu:

```bash
php artisan config:clear
php artisan migrate --seed --force
```

## Catatan penting

- **Upload gambar bersifat sementara di Render free tier.** File menu bawaan ada di repo, tetapi bukti pembayaran/foto review yang di-upload akan hilang saat container restart. Untuk penyimpanan permanen, gunakan Render Disk berbayar atau pindahkan upload ke Supabase Storage.
- **Supabase free tier bisa pause** setelah tidak aktif. Buka dashboard Supabase untuk mengaktifkan kembali.
- **Jangan commit `.env`** atau password database. Kalau tidak sengaja ter-commit, segera rotate password di Supabase.
- **`phpunit.xml` masih mengarah ke MySQL** untuk test lokal. Jangan arahkan test ke database produksi.
- Kalau mengubah CSS/JS, jalankan `npm run build` lalu commit folder `public/build`.
