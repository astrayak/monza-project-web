# Monza Project

Website company profile dan panel admin Monza Project. Dibangun dengan **Laravel 12 (PHP 8.2+)** dan database **MySQL / PostgreSQL (Supabase)**, tanpa build tool frontend (CSS & JS murni).

Referensi arah visual: Moddest Lab (studio teknologi gelap, tipografi tegas, kartu bento) dan CrowdGlow (pengalaman cahaya interaktif, kontras tinggi). Identitas mengikuti logo: navy gelap, lime, dan krem.

## Fitur

**Situs publik**
- Animasi pembuka: hiu memakan tulisan **MONZA PROJECT** saat halaman pertama dibuka.
- Tombol bahasa **ID / EN** di header dan menu mobile. Semua teks antarmuka dan konten contoh tersedia dalam dua bahasa. Teks Inggris bisa diubah admin.
- Hero dengan panel cahaya interaktif **Monza Light Lab** (gelombang, denyut, acak, mati).
- Marquee layanan, bagian tentang + statistik berjalan, layanan, galeri proyek dengan filter kategori dan lightbox, alur kerja, rail testimoni, kartu kontak WhatsApp/Instagram/TikTok, banner CTA.
- Tombol WhatsApp mengambang, navigasi mobile, animasi muncul saat scroll, dukungan `prefers-reduced-motion`.
- Slider testimoni dengan tombol panah, titik navigasi, geser, dan putar otomatis.
- Kolom **Terhubung** di footer diambil dari menu yang dikelola admin (bisa WhatsApp, Instagram, TikTok, YouTube, email, dan tautan lain).
- Footer: `© 2026 Monza Project. Dibuat oleh Monza Project`.

**Panel admin** (terpisah, tanpa tautan dari situs publik)
- Login khusus admin dengan pembatasan percobaan (5 kali per menit), tanpa fitur daftar.
- **Mode terang / gelap** (tombol matahari/bulan di topbar, tersimpan di browser).
- Tombol bahasa **ID / EN** di topbar.
- **Data Admin**: tambah, ubah, dan hapus akun superadmin. Akun yang sedang dipakai dan akun terakhir tidak bisa dihapus.
- **Log Aktivitas**: mencatat kapan admin masuk, keluar, dan sesi berakhir karena tidak aktif (default 30 menit, atur lewat `ADMIN_IDLE_MINUTES`). Dashboard menampilkan 10 log terakhir sebagai kartu kecil (5 kolom × 2 baris), dan halaman Log Aktivitas menampilkan daftar lengkap.
- **Menu Footer**: admin menambah tautan dan media sosial yang tampil di kolom "Terhubung".
- Kolom bahasa Inggris untuk semua teks konten (layanan, proyek, testimoni, langkah, statistik) di setiap form admin.
- Dashboard ringkasan + akses cepat.
- CRUD Layanan, Proyek & Galeri (unggah foto), Testimoni (unggah avatar), Langkah Kerja, Statistik.
- Halaman **Tampilan & Konten** untuk mengubah seluruh teks, judul bagian, warna aksen, warna dasar, logo, nomor WhatsApp, pesan otomatis WA, Instagram, TikTok, email, lokasi, dan jam operasional.
- Ganti nama/email/password admin.

## Menjalankan (Laragon / lokal)

1. Aktifkan **MySQL** di Laragon (database `monza_project` sudah dibuat oleh proses setup).
2. Pastikan `.env` sudah berisi kredensial database. Jika belum:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Jika database baru/kosong:
   ```bash
   php artisan migrate --seed
   ```
4. Jalankan server:
   ```bash
   php artisan serve
   ```
   Situs: <http://127.0.0.1:8000>
   Admin: <http://127.0.0.1:8000/_superadmin>

Alternatif Laragon: arahkan virtual host ke folder proyek (`http://monza-project.test`), lalu buka `/_superadmin`. Jika memakai Apache/Nginx Laragon, alamat panel mengikuti domain tersebut.

## Akun admin awal

| | |
|---|---|
| Email | `admin@monzaproject.id` |
| Password | `MonzaProject#2026` |
| Alamat panel | `/_superadmin` → diarahkan ke `/_superadmin/login` |

**Segera ganti password** lewat menu **Akun Saya** setelah login pertama. Alamat panel bisa diganti lewat `ADMIN_PATH` di `.env` (lalu sesuaikan `Disallow` di `public/robots.txt`).

## Konten contoh

Data awal (layanan, proyek, testimoni, langkah, statistik, nomor WhatsApp `6281234567890`, akun Instagram/TikTok `monzaproject.id`, email) adalah **contoh**. Ganti dengan data asli Monza Project melalui panel admin sebelum dipublikasikan. Foto demo dibuat dengan AI dan tersimpan di `public/images/demo`.

## Struktur penting

- `config/site.php` — skema semua field yang bisa diubah admin beserta default-nya.
- `app/Http/Controllers/Admin/` — controller panel admin.
- `app/Models/` — `Admin`, `Setting`, `Service`, `Project`, `Testimonial`, `Step`, `Stat`.
- `resources/views/partials/` — bagian-bagian halaman depan.
- `resources/views/admin/` — tampilan panel admin.
- `public/css/site.css`, `public/js/site.js` — tampilan & interaksi situs publik.
- `public/css/admin.css`, `public/js/admin.js` — tampilan & interaksi panel admin.
- `public/images/brand/` — logo terang, logo gelap, dan favicon hasil olahan logo asli.
- `database/seeders/DatabaseSeeder.php` — akun admin, pengaturan awal, dan konten contoh.

## Keamanan

- Hanya ada guard `admin` dengan tabel `admins`; tidak ada tabel/route login atau pendaftaran untuk pengguna publik.
- Semua route admin memakai middleware `auth:admin`; tamu dialihkan ke halaman login.
- Form memakai CSRF, validasi server, dan escape output Blade.
- Unggahan hanya JPG/PNG/WebP dengan nama acak; file disimpan di `public/uploads/`.
- Halaman admin memakai `noindex, nofollow` dan diblokir di `robots.txt`.

Untuk produksi: set `APP_DEBUG=false`, gunakan HTTPS, ganti password admin, dan batasi akses ke folder proyek.

## Bahasa (ID / EN)

- Tombol `ID` / `EN` ada di header situs dan topbar admin. Pilihan disimpan di sesi dan cookie.
- Teks antarmuka situs memakai file `lang/en.json` (kunci = teks Indonesia).
- Teks default bahasa Inggris untuk pengaturan situs ada di `config/site_en.php`. Nilai yang diubah admin disimpan sebagai `{key}_en`.
- Kolom `*_en` pada tabel konten diisi lewat form admin (bagian "English version"). Jika kosong, situs memakai teks Indonesia.
- Admin memakai terjemahan otomatis untuk teks panel; teks isian form dan nama konten tidak diubah.

## Menghubungkan Supabase (PostgreSQL)

1. Buat project gratis di <https://supabase.com/dashboard/projects> (region Singapore).
2. Buka **Connect** → **Connection string**. Salin:
   - **Session pooler** (port `5432`, user `postgres.[REF]`) untuk migrasi sekali jalan.
   - **Transaction pooler** (port `6543`, user `postgres.[REF]`) untuk aplikasi.
3. Isi `.env` sementara dengan koneksi 5432, lalu jalankan migrasi + data awal:
   ```bash
   # DB_CONNECTION=pgsql
   # DB_HOST=aws-0-xxx-xxx.pooler.supabase.com
   # DB_PORT=5432
   # DB_DATABASE=postgres
   # DB_USERNAME=postgres.[REF]
   # DB_PASSWORD=password-database
   # DB_SSLMODE=require
   php artisan migrate --force
   php artisan db:seed --force
   ```
4. Ganti `DB_PORT=6543` untuk aplikasi. `config/database.php` sudah mematikan prepared statements agar cocok dengan transaction pooler.
5. Pastikan ekstensi PHP `pdo_pgsql` aktif (`php -m`).

Catatan: password database dengan karakter khusus harus ditulis sesuai aslinya (Laravel tidak perlu encode bila memakai variabel terpisah). Supabase Free pause setelah 7 hari tanpa aktivitas dan tidak punya backup otomatis. Unggahan foto panel admin disimpan di Supabase Storage (bucket privat `monza-media`) bila `SUPABASE_URL` dan `SUPABASE_SERVICE_ROLE_KEY` (Secret key `sb_secret_...`) diisi; foto tampil lewat URL bertanda tangan yang berlaku 7 hari. Bila env kosong, unggahan disimpan di `public/uploads`.

## Deploy ke Vercel

File `vercel.json`, `api/index.php`, dan `.vercelignore` sudah disiapkan. Ikuti langkah lengkap di [DEPLOY-VERCEL.md](DEPLOY-VERCEL.md).
