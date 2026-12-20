# Panduan Deploy ke Vercel — Monza Project

File yang sudah disiapkan di proyek:

- `vercel.json` — pengaturan Vercel (runtime PHP 8.3, region Singapura, env khusus serverless).
- `api/index.php` — titik masuk yang meneruskan permintaan ke Laravel.
- `.vercelignore` — file yang tidak perlu diunggah (`.env`, `vendor`, `film`, dll).

Database tetap memakai **Supabase Singapura** yang sama dengan lokal, jadi akun admin, pengaturan, dan konten yang sudah kamu isi ikut tampil di Vercel. Jangan jalankan `db:seed` di produksi.

## 1. Tambahkan Environment Variables di Vercel

Buka Vercel → project → **Settings → Environment Variables**. Isi untuk environment **Production** (boleh juga Preview):

| Nama | Nilai |
|---|---|
| `APP_KEY` | salin persis dari `.env` lokal (`APP_KEY=...`) |
| `APP_URL` | alamat domain aktif, contoh `https://domain-kamu.my.id` (harus sama dengan domain utama di menu **Domains** Vercel) |
| `DB_CONNECTION` | `pgsql` |
| `DB_HOST` | `aws-1-ap-southeast-1.pooler.supabase.com` |
| `DB_PORT` | `6543` |
| `DB_DATABASE` | `postgres` |
| `DB_USERNAME` | `postgres.nkugqitvsdwelwegzlsw` |
| `DB_PASSWORD` | password database dari `.env` lokal |
| `DB_SSLMODE` | `require` |
| `ADMIN_PATH` | alamat panel admin, contoh `_syssuperadmin` |
| `ADMIN_IDLE_MINUTES` | `30` |
| `SUPABASE_URL` | `https://nkugqitvsdwelwegzlsw.supabase.co` |
| `SUPABASE_SERVICE_ROLE_KEY` | Secret key dari Supabase (`sb_secret_...` di bagian **Secret keys**, atau `service_role` versi lama). Rahasia, jangan dibagikan |
| `SUPABASE_STORAGE_BUCKET` | `monza-media` (atau nama bucket yang kamu buat) |

`SUPABASE_SERVICE_ROLE_KEY` boleh kosong saat lokal; selama kosong, unggahan disimpan di `public/uploads`. Setelah diisi, semua unggahan baru masuk ke Supabase Storage. Cara membuat bucket ada di bagian "Penyimpanan foto (Supabase Storage)" di bawah.

Hal lain sudah diatur di `vercel.json`: `APP_ENV=production`, `APP_DEBUG=false`, sesi & cache lewat database, view & cache Laravel ditulis ke `/tmp`, log ke Vercel. Di lokal tetap pakai `file`.

### Domain sendiri (mis. `.my.id`)

1. Vercel → project → **Settings → Domains** → tambahkan domain `.my.id` kamu.
2. Atur domain `.my.id` sebagai **primary domain** (klik titik tiga → *Set as primary*). Domain `*.vercel.app` lama akan diarahkan ke domain baru.
3. Di DNS registrar, arahkan domain ke Vercel sesuai catatan yang muncul di halaman Domains (biasanya record `A` ke `76.76.21.21` untuk domain utama, atau `CNAME` ke `cname.vercel-dns.com` untuk `www`).
4. Ubah `APP_URL` di **Settings → Environment Variables** menjadi `https://domain-kamu.my.id`, lalu **Redeploy**.

Kode juga otomatis memakai domain yang sedang dibuka di production, jadi tautan, canonical, `robots.txt`, dan `sitemap.xml` mengikuti domain aktif.

### Setelah deploy

- Hapus file lokal yang berisi rahasia dan tidak dipakai lagi: `.env.production` dan `.cloud-attachments/vercel-env.txt`. Jangan pernah commit file berisi `APP_KEY`, `DB_PASSWORD`, atau `SUPABASE_SERVICE_ROLE_KEY`.
- Jalankan migrasi database dari lokal bila ada tabel baru: `php artisan migrate --force`.
- Tes `https://domain-kamu.my.id/robots.txt` dan `https://domain-kamu.my.id/sitemap.xml` setelah deploy.

## 2. Deploy

### Cara A — lewat GitHub (disarankan)

1. Buat repository GitHub baru (boleh private), lalu unggah proyek. `.env` tidak ikut karena sudah ada di `.gitignore`.
   ```bash
   git init
   git add .
   git commit -m "Monza Project"
   git branch -M main
   git remote add origin https://github.com/USERNAME/monza-project.git
   git push -u origin main
   ```
2. Buka <https://vercel.com/new>, pilih repository tadi.
3. Framework Preset: **Other**. Biarkan Build Command dan Output Directory mengikuti `vercel.json`.
4. Klik **Deploy**. Setiap `git push` berikutnya otomatis deploy ulang.

### Cara B — lewat terminal (Vercel CLI)

```bash
npm install -g vercel
vercel login
vercel --prod
```

Saat ditanya, pilih pengaturan default. Untuk mengisi env lewat CLI: `vercel env add NAMA` lalu tempel nilainya.

## 3. Setelah deploy

1. Buka `https://domain-kamu.vercel.app` — beranda harus tampil dan data dari Supabase muncul.
2. Buka panel admin di `https://domain-kamu.vercel.app/<ADMIN_PATH>`, login dengan akun yang sama.
3. Jika `APP_URL` belum diisi saat deploy pertama, isi sekarang lalu lakukan **Redeploy** agar tautan/gambar memakai domain benar.
4. Ganti password admin dan `ADMIN_PATH` sebelum situs dibagikan.

## Penyimpanan foto (Supabase Storage)

Semua unggahan baru dari panel admin (foto layanan, contoh layanan, proyek, testimoni, logo, foto profil admin) disimpan di bucket **privat** Supabase Storage. Bucket privat tidak bisa dibuka lewat URL publik. Foto hanya tampil di situs lewat URL bertanda tangan yang dibuat server dan berlaku 7 hari (diperbarui otomatis). Jadi unggahan tetap tersimpan dan tampil di Vercel, tetapi tidak bisa diakses langsung oleh orang lain. Foto lama di `public/uploads` tetap bisa dibaca.

### Membuat bucket

1. Buka <https://supabase.com/dashboard> → pilih project → **Storage** → **New bucket**.
2. Nama bucket: `monza-media`. **Jangan** aktifkan **Public bucket** (biarkan mati agar bucket privat). Klik **Create bucket**.
3. (Opsional) Atur batas ukuran file 4 MB di **Storage → Settings**.
4. Ambil kunci: buka **Settings → API Keys** → bagian **Secret keys** → salin kunci `default` yang berawalan `sb_secret_...` (bukan Publishable key `sb_publishable_...`). Jika masih memakai kunci lama, boleh juga pakai `service_role`.
5. Isi di `.env` lokal (dan di Vercel → Settings → Environment Variables):
   ```
   SUPABASE_URL=https://nkugqitvsdwelwegzlsw.supabase.co
   SUPABASE_SERVICE_ROLE_KEY=isi-secret-key-sb_secret_...
   SUPABASE_STORAGE_BUCKET=monza-media
   ```
6. Di Vercel, **Redeploy** setelah menambah env.

Catatan keamanan: kunci layanan hanya disimpan di server (env), tidak pernah dikirim ke browser. Jangan pernah commit `.env`.

Jika bucket terlanjur dibuat publik, buka **Storage** → pilih bucket `monza-media` → **Settings/Edit bucket** → matikan **Public bucket**.

## Batasan penting di Vercel

- Folder proyek di Vercel hanya bisa dibaca. Karena itu unggahan **wajib** memakai Supabase Storage (lihat bagian di atas); jangan biarkan `SUPABASE_SERVICE_ROLE_KEY` kosong di Vercel.
- Sesi admin disimpan di tabel `sessions` Supabase (sudah ada dari migrasi), cache di tabel `cache`, jadi aman untuk banyak instance Vercel.
- Tidak ada worker antrean/jadwal di Vercel. Situs ini tidak memakainya.
- Supabase Free membekukan project setelah 7 hari tanpa aktivitas. Buka dashboard Supabase secara berkala.
- Jika error muncul, cek **Logs** di dashboard Vercel (aplikasi menulis log ke sana, bukan ke file).

## Jika perlu migrasi baru nanti

Jalankan dari komputer lokal (koneksi port `6543` bisa dipakai untuk migrasi):

```bash
php artisan migrate --force
```
