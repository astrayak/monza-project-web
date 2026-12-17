# Laporan Pengujian & Keamanan — Monza Project

Tanggal: 17 Desember 2026
Lingkungan uji: lokal Windows (Laragon, PHP 8.3.36, Laravel 12.77) dengan database Supabase Singapura.

---

## 1. Status data

Semua data contoh sudah dihapus. Isi database saat ini:

| Tabel | Jumlah |
|---|---|
| services, service_media, projects, testimonials, steps, stats, footer_links | 0 |
| activity_logs, visits | 0 |
| admins | 1 (akun login kamu) |
| settings | 146 (nilai bawaan; kontak contoh sudah dikosongkan) |

Situs publik sekarang menampilkan bagian kosong yang rapi (pesan "Layanan sedang disiapkan", "Portofolio segera hadir", dan seterusnya). Semua konten bisa ditambahkan sendiri dari panel admin.

---

## 2. Deploy ke Vercel dan data Supabase

**Ya, data yang kamu tambahkan di localhost akan ikut tampil di Vercel**, karena datanya tidak disimpan di komputer dan tidak disimpan di Vercel, melainkan di database Supabase. Syaratnya:

1. Saat deploy, isi Environment Variables di Vercel dengan kredensial Supabase yang sama dengan `.env` lokal:
   `DB_CONNECTION=pgsql`, `DB_HOST=aws-1-ap-southeast-1.pooler.supabase.com`, `DB_PORT=6543`, `DB_DATABASE=postgres`, `DB_USERNAME=postgres.nkugqitvsdwelwegzlsw`, `DB_PASSWORD=...`, `DB_SSLMODE=require`, `APP_KEY=...`.
2. Set juga: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://domain-kamu.vercel.app`, `ADMIN_PATH=...` (boleh diganti), `SESSION_DRIVER=database`, `CACHE_STORE=database`, `SESSION_SECURE_COOKIE=true`, `ADMIN_IDLE_MINUTES=30`. (Di lokal `SESSION_DRIVER` dan `CACHE_STORE` memakai `file` agar cepat; di Vercel pakai `database` karena file tidak permanen.)
3. Jangan menjalankan seed di produksi.

**Yang tidak ikut otomatis:** file yang diunggah lewat panel admin (foto layanan, proyek, testimoni, logo) disimpan di folder `public/uploads` di server lokal. Vercel tidak menyimpan file secara permanen, jadi foto unggahan tidak akan ikut ke Vercel dan bisa hilang. Solusi: pindahkan penyimpanan unggahan ke **Supabase Storage** (perlu dibuat bucket + integrasi). Sebelum itu, foto bisa ditaruh di `public/images/` lalu dipilih lewat pengaturan, atau pakai URL gambar.

Catatan lain: Supabase Free membekukan project setelah 7 hari tanpa aktivitas. Buka sesekali atau cek dashboard Supabase.

---

## 3. Keamanan — yang ditingkatkan

| Perlindungan | Status |
|---|---|
| Header keamanan di semua respons: `Content-Security-Policy`, `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`, `Cross-Origin-Opener-Policy`, `X-Permitted-Cross-Domain-Policies` | Aktif, terverifikasi lewat HTTP |
| Halaman admin tidak di-cache dan dilarang diindeks (`Cache-Control: no-store`, `X-Robots-Tag: noindex, nofollow`) | Aktif, terverifikasi |
| HSTS (hanya saat HTTPS/produksi) | Aktif |
| Sesi dienkripsi (`SESSION_ENCRYPT=true`), cookie `HttpOnly`, `SameSite=Lax` | Aktif |
| `APP_ENV=production`, `APP_DEBUG=false` (pesan error tidak bocor ke pengunjung) | Aktif di `.env` |
| Login admin: batas 5 percobaan per menit per IP + batas 5 kali per email+IP, sesi diganti setelah login, tanpa halaman daftar | Aktif |
| Semua form admin memakai token CSRF dan validasi server | Aktif |
| Panel admin di path rahasia, `noindex`, diblokir di `robots.txt`, tidak ada tautan dari situs publik | Aktif |
| Unggahan: hanya JPG/PNG/WebP, nama acak, folder `public/uploads` diberi `.htaccess` yang mematikan eksekusi skrip | Aktif |
| Password admin minimal 8 karakter dan harus dikonfirmasi | Aktif |
| Sesi admin berakhir otomatis setelah 30 menit tidak aktif | Aktif |

### Temuan / sisa risiko

1. **Password admin masih bawaan** (`MonzaProject#2026`). Segera ganti di menu **Akun Saya** sebelum online.
2. **`ADMIN_PATH` masih `_superadmin`.** Ganti di `.env` (misalnya `panel-rahasia-anda`) dan sesuaikan `Disallow` di `public/robots.txt`.
3. **CSP masih mengizinkan `'unsafe-inline'`** untuk skrip dan gaya karena tampilan memakai gaya inline (warna dari admin) dan skrip inline kecil. Ini menurunkan kekuatan CSP. Bisa diperketat nanti dengan memindahkan skrip/gaya inline ke file.
4. **Belum ada autentikasi dua langkah (2FA)** untuk admin. Untuk tahap ini cukup dengan password kuat dan path rahasia.
5. **Unggahan lokal belum permanen di Vercel** (lihat bagian 2).
6. Saat online, pastikan `SESSION_SECURE_COOKIE=true` dan situs diakses lewat HTTPS.
7. Password database pernah tertulis di chat — pertimbangkan mengganti password database di Supabase lalu perbarui `.env`.

---

## 4. Kenyamanan & performa

- Cache pengaturan, konten beranda, menu footer, dan jumlah navigasi admin. Cache dibersihkan otomatis setiap admin menyimpan atau menghapus konten, jadi perubahan langsung tampil.
- `CACHE_STORE=file` dan `SESSION_DRIVER=file` di lokal: beranda hangat (cache aktif) sekitar **0,95–1,0 detik** (sebelumnya 2,4–2,8 detik). Kunjungan pertama setelah cache dibersihkan sekitar 1,8–2,6 detik karena mengambil data dari Supabase Singapura.
- Bagian bawah halaman memakai `content-visibility: auto` (culling), canvas Light Lab berhenti saat tidak terlihat, slider berhenti saat di luar layar.
- Gambar memakai `loading="lazy"` dan `decoding="async"`; CSS/JS tanpa build tool; font memakai `display=swap`.
- Animasi pembuka bisa dilewati (klik/tap di mana saja, tombol **Lewati**, atau Esc/Enter/Spasi), dengan pengaman bila tab tidak aktif.
- Pencatatan kunjungan berjalan setelah respons dikirim agar tidak memperlambat halaman.

---

## 5. Tampilan HP

- Tombol hero, tombol layanan, kontrol Light Lab, footer, dan modal contoh layanan menyesuaikan layar kecil.
- Modal contoh layanan berubah menjadi satu kolom di layar ≤ 860px; thumbnail dapat digeser.
- Kartu kunjungan admin menjadi 2 kolom di layar kecil; baris video di form layanan menjadi satu kolom.
- Teks preloader dan judul bagian mengecil proporsional; tombol WhatsApp mengambang menampilkan ikon saja di layar sangat kecil.
- Sidebar admin dapat digulir tanpa menampilkan scrollbar.

Belum diverifikasi di perangkat HP fisik; disarankan cek sekali di browser HP.

---

## 6. Animasi hiu

- Bentuk hiu digambar ulang: gradien tubuh dan rahang, rahang bawah terpisah yang membuka/menutup, gigi atas-bawah, mata dengan petir lime, gelembung, garis gerak, ekor bergoyang.
- Saat hiu menggigit huruf: rahang menutup cepat, huruf lenyap, muncul remah, dan terdengar suara "krik" yang dibuat langsung di browser (tanpa file audio). Suara hanya berasal dari gigitan hiu.
- Suara otomatis dicoba menyala sejak awal. Browser melarang suara tanpa interaksi pengunjung, jadi bila belum berbunyi, suara langsung aktif setelah sentuhan/gerakan pertama. Ada tombol **Suara: ON/OFF**.
- Tombol **Lewati** dan klik/tap di mana saja menutup animasi.

---

## 7. Hasil pengujian

| Uji | Hasil |
|---|---|
| `php artisan test` | 4 tes lulus, 15 assertion (beranda 200 + header keamanan, admin wajib login, ganti bahasa hanya ID/EN) |
| Migrasi & seed database | Berhasil |
| Cek sintaks PHP (`php -l`) & JS (`node --check`) | Lulus |
| `lang/en.json` valid | Lulus |
| Beranda (ID & EN) | 200, teks EN tampil, bagian kosong tampil benar |
| Login admin → dashboard, pengaturan, layanan | 302 → 200, header admin `no-store`, `noindex` |
| Header CSP & header keamanan | Ada di respons beranda dan admin |
| Simpan layanan + tambah video contoh lewat admin | Tersimpan (lalu dihapus lagi untuk membersihkan data) |
| Log error Laravel | Tidak ada error baru; error terakhir dari uji lama 08:19 |

**Belum diuji:** suara hiu (butuh interaksi pengguna dan perangkat bersuara), modal contoh layanan dengan data asli, dan pengujian beban/multi-pengguna.

---

## 8. Pembaruan: sakelar bagian situs & perbaikan HP

### Sakelar tampil/sembunyi (baru)
Di panel admin → **Tampilan & Konten** → tab **Tampil / Sembunyi** ada 11 sakelar:
- Animasi pembuka hiu
- Teks berjalan (marquee)
- Tentang + Statistik
- Layanan
- Proyek & Galeri
- Cara Kerja
- **Testimoni** (bagian dan menu Testimoni ikut hilang)
- Kontak
- Banner ajakan (CTA)
- Tombol WhatsApp mengambang
- Penghitung kunjungan di footer

Jika sebuah bagian dimatikan, bagian itu tidak dirender dan tautan menunya (menu atas, menu HP, dan footer) ikut hilang. Datanya tetap tersimpan, jadi tinggal dinyalakan lagi.

Diuji lewat HTTP: sakelar Testimoni dimatikan lewat form pengaturan → bagian dan semua tautan `#testimoni` hilang dari beranda; dinyalakan lagi → muncul kembali.

### Perbaikan lain
- Menu HP dipindah keluar dari header dan diberi lapisan sendiri, sehingga logo tidak lagi menimpa tulisan menu (sesuai screenshot yang dilaporkan).
- Menu HP kini bisa digulir, aman untuk layar pendek/miring, dan tombol menunya tidak mepet.
- Tidak ada lagi geser horizontal di HP, tablet, maupun desktop (diuji di lebar 360, 390, 768, 1440 px: selisih lebar = 0).
- Tombol, kartu, filter proyek, modal contoh layanan, footer, dan panel admin menyesuaikan layar kecil.
- Diperbaiki: pengaturan sebelumnya tidak bisa disimpan jika nomor WhatsApp kosong. Sekarang nomor WhatsApp boleh dikosongkan.
- Tampilan HP, tablet, dan desktop sudah dicek dengan browser headless (tangkapan layar): menu HP tidak tumpang-tindih, tombol Lewati preloader bekerja.
