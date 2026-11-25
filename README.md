# Pengelola Event

Aplikasi Laravel untuk mengelola event, pendaftaran peserta, tiket QR, absensi panitia, survei, dan sertifikat.

## Fitur

- Login admin dan CRUD event.
- CRUD akun admin tambahan dari dashboard admin.
- CRUD testimoni peserta yang ditautkan ke event dan ditampilkan pada landing page.
- Admin dapat menghapus pendaftaran peserta dari daftar peserta di dashboard.
- Pendaftaran peserta dengan tiket QR dan email.
- Link scanner panitia unik per event, bisa diganti/dicabut oleh admin.
- Absensi masuk dan pulang melalui kamera QR atau input token manual.
- Setelah peserta absen pulang, satu email berisi link Google Form survei dan e-sertifikat PDF sebagai lampiran dikirim ke peserta.
- Sertifikat juga dapat diunduh dan diverifikasi publik setelah check-out.
- Testimoni dikelola dari dashboard admin; kutipan yang disimpan langsung tampil dalam dua rail animasi pada landing page.
- `php artisan db:seed` menambahkan dua testimoni demo berlabel "Contoh" untuk setiap event yang ada. Admin dapat mengedit atau menghapusnya.
- Arsip event tanpa menghapus data pendaftaran dan absensi.

Menghapus peserta dari dashboard menghapus permanen pendaftaran, tiket, absensi, dan surveinya. Tindakan ini tidak dapat dibatalkan.

## Persiapan

Perlu PHP 8.3+, Composer, Node.js, dan npm. Dari folder project:

```powershell
Copy-Item .env.example .env
if (-not (Test-Path database\database.sqlite)) { New-Item -ItemType File database\database.sqlite | Out-Null }
composer install
npm install
php artisan key:generate
```

Jalankan migrasi, lalu buat akun admin pertama melalui command interaktif:

```powershell
php artisan migrate
php artisan admin:bootstrap
```

Command meminta nama, email, password, dan konfirmasi password. Password dimasukkan langsung di terminal, disembunyikan saat diketik, dan harus minimal 12 karakter. Email default yang ditawarkan adalah `admin@example.test`. Command hanya dapat membuat akun pertama jika belum ada admin. Setelah itu login melalui `/login`; admin dapat mengelola akun admin lain dari dashboard.

Seeder opsional membuat event contoh dan/atau memperbarui akun admin dari `.env`:

```powershell
php artisan db:seed
```

Untuk menjalankan seeder, atur `ADMIN_NAME`, `ADMIN_EMAIL`, dan `ADMIN_PASSWORD` minimal 12 karakter di `.env`. Seeder memperbarui password admin jika email tersebut sudah ada; jalankan hanya jika perubahan itu memang diinginkan.

## Pengiriman email

Mode default `.env.example` menggunakan `MAIL_MAILER=log`; email tidak terkirim ke kotak masuk dan hanya ditulis ke log Laravel. Untuk pengiriman sungguhan, atur `MAIL_MAILER=smtp`, host, port, kredensial, skema enkripsi, dan alamat pengirim dari penyedia SMTP Anda. Setelah mengubah konfigurasi, jalankan `php artisan config:clear`.

Jika pengiriman email tiket, survei, atau sertifikat gagal, absensi dan pendaftaran tetap tersimpan. Halaman tiket menampilkan status kegagalan dan opsi mengirim ulang link Google Form beserta sertifikat. Setelah SMTP diperbaiki, peserta dapat mengirim ulang dari halaman tiket.

## Menjalankan aplikasi

Di terminal pertama:

```powershell
php artisan serve
```

Di terminal kedua:

```powershell
npm run dev
```

Buka `http://localhost:8000`, lalu login admin di `/login`. Kamera scanner memerlukan HTTPS; `localhost` diperbolehkan untuk pengembangan. Panitia membuka link scanner dari dashboard admin dan memilih jenis absensi sebelum memindai.

## Validasi

```powershell
php artisan test
npm run build
```

Tes Laravel memakai SQLite in-memory sesuai konfigurasi PHPUnit dan tidak memigrasikan database lokal.
