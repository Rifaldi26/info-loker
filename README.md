# Magnolia Request Board

Sistem Lowongan Kerja berbasis web: perusahaan memasang lowongan, pelamar mengirim lamaran beserta CV (PDF), dan perusahaan menyeleksi pelamar lewat status lamaran. Tema tampilan terinspirasi dunia guild pada anime Fairy Tail (Magnolia sebagai kota, Request Board sebagai papan misi).

Projek Akhir Pemrograman Web 2, Judul no. 21: Sistem Lowongan Kerja
Program Studi S1 Teknik Informatika, Universitas Pamulang
Dosen pengampu: Jaka Sutresna, S.Kom., M.Kom.

## Identitas Pengembang

Nama        : Muhamad Rifaldi
NIM         : 231011402027
Kelas       : 07TPLP022
Repositori  : https://github.com/Rifaldi26/info-loker.git

## Teknologi

- PHP 8.2+ dan Laravel 12 (arsitektur MVC)
- MySQL / MariaDB
- Blade, Bootstrap 5.3, Bootstrap Icons
- JavaScript native, SweetAlert2, Chart.js (semua dimuat lewat CDN, jadi perlu koneksi internet saat aplikasi dibuka)
- Git dan GitHub

Tidak memakai template admin siap pakai dan tidak memakai paket autentikasi seperti Breeze; autentikasi dibuat sendiri.

## Fitur

| Role | Fitur |
|---|---|
| Publik (tamu) | Melihat daftar lowongan, pencarian berdasarkan kata kunci, tipe, dan lokasi, serta halaman detail lowongan |
| Pelamar | Registrasi dan login, melamar lowongan dengan unggah CV (PDF, maks 2 MB) dan surat lamaran, memantau status lamaran, membatalkan lamaran yang masih berstatus Dikirim |
| Perusahaan | Registrasi, dashboard statistik, tambah/ubah/hapus lowongan, melihat pelamar per lowongan, mengunduh CV, membaca surat lamaran, mengubah status seleksi beserta catatan |
| Admin | Dashboard statistik dengan grafik, verifikasi atau pencabutan verifikasi perusahaan, menghapus lowongan |

Alur status lamaran:

```
Dikirim -> Diproses -> Wawancara -> Diterima / Ditolak
```

Aturan bisnis penting:
- Lowongan hanya tampil ke publik jika statusnya Dibuka, belum lewat deadline, dan perusahaannya sudah diverifikasi admin.
- Perusahaan yang belum diverifikasi tidak dapat memasang lowongan.
- Satu pelamar hanya dapat melamar satu kali per lowongan.
- Lamaran hanya dapat dibatalkan selama status masih Dikirim.

Fitur interaktif (JavaScript): mode gelap/terang, pencarian otomatis saat mengetik, validasi dan pratinjau berkas CV di sisi klien, penghitung karakter, filter status pelamar tanpa memuat ulang halaman, modal ubah status, konfirmasi aksi dengan SweetAlert2, dan grafik donat Chart.js.

## Keamanan

- Validasi input di sisi server pada semua form
- Proteksi CSRF pada semua form
- Password di-hash (cast `hashed`)
- Session diregenerasi setelah login, dan dibatalkan saat logout
- Pembatasan percobaan login (throttle 10 kali per menit)
- Pembatasan akses per role dengan middleware `role`
- Pengecekan kepemilikan data (perusahaan hanya dapat mengelola lowongan dan pelamar miliknya; mencegah IDOR)
- CV disimpan di disk privat (`storage/app/private/cvs`), tidak dapat diakses lewat URL langsung, dan hanya dapat diunduh perusahaan pemilik lowongan melalui controller
- Batasan unik `vacancy_id` + `user_id` pada tabel lamaran

## Instalasi

Kebutuhan: PHP 8.2 atau lebih baru, Composer, MySQL atau MariaDB (misalnya lewat XAMPP), dan Git.

```bash
# 1. Clone repositori
git clone https://github.com/[USERNAME]/info-loker.git
cd info-loker

# 2. Pasang dependensi
composer install

# 3. Salin file environment dan buat app key
cp .env.example .env          # Windows PowerShell: copy .env.example .env
php artisan key:generate

# 4. Buat database kosong bernama: magnolia_board
#    (lewat phpMyAdmin atau: CREATE DATABASE magnolia_board;)
#    lalu cek pengaturan DB_* di file .env:
#    DB_CONNECTION=mysql
#    DB_HOST=127.0.0.1
#    DB_PORT=3306
#    DB_DATABASE=magnolia_board
#    DB_USERNAME=root
#    DB_PASSWORD=

# 5. Jalankan migration dan seeder (data contoh)
php artisan migrate --seed

# 6. Jalankan aplikasi
php artisan serve
```

Buka http://127.0.0.1:8000

Alternatif tanpa seeder: file migration di `database/migrations` dapat dijalankan dengan `php artisan migrate`, tetapi tanpa akun dan data contoh.

## Akun Login Contoh

Password semua akun: `password`

| Role | Nama | Email |
|---|---|---|
| Admin | Makarov Dreyar (Master Guild) | makarov@magnolia.test |
| Perusahaan (terverifikasi) | PT Fairy Tail Guild Nusantara | hr@fairytail.test |
| Perusahaan (terverifikasi) | CV Blue Pegasus Studio | hr@bluepegasus.test |
| Perusahaan (belum terverifikasi) | PT Phantom Lord Syndicate | hr@phantomlord.test |
| Pelamar | Natsu Dragneel | natsu@magnolia.test |
| Pelamar | Lucy Heartfilia | lucy@magnolia.test |

Skenario uji cepat:
1. Login sebagai pelamar, cari lowongan, lalu kirim lamaran dengan CV PDF.
2. Login sebagai `hr@fairytail.test`, buka Kelola Lowongan, klik Pelamar, lalu ubah status lamaran.
3. Login kembali sebagai pelamar dan lihat status serta catatan di menu Lamaran Saya.
4. Login sebagai admin, verifikasi `hr@phantomlord.test`, lalu cek bahwa perusahaan tersebut kini dapat memasang lowongan.

## Struktur Database

| Tabel | Keterangan |
|---|---|
| `users` | Akun pengguna dengan kolom `role` (admin, company, applicant) dan `phone` |
| `companies` | Profil perusahaan (relasi satu ke satu dengan user ber-role company), kolom `is_verified` |
| `vacancies` | Lowongan milik perusahaan: judul, lokasi, tipe, kisaran gaji, deskripsi, persyaratan, deadline, status |
| `applications` | Lamaran: relasi ke lowongan dan pelamar, path CV, surat lamaran, status, catatan |

Relasi: `users` 1-1 `companies`, `companies` 1-N `vacancies`, `vacancies` 1-N `applications`, `users` 1-N `applications`.

Catatan: tabel lowongan bernama `vacancies`, bukan `jobs`, karena `jobs` sudah dipakai oleh queue bawaan Laravel.

## Peta Halaman (Route)

| URL | Akses | Fungsi |
|---|---|---|
| `/` | Semua | Daftar dan pencarian lowongan |
| `/lowongan/{id}` | Semua | Detail lowongan dan form lamar |
| `/masuk`, `/daftar` | Tamu | Login dan registrasi |
| `/lamaran-saya` | Pelamar | Daftar lamaran milik pelamar |
| `/perusahaan` | Perusahaan | Dashboard perusahaan |
| `/perusahaan/lowongan` | Perusahaan | Kelola lowongan (CRUD) |
| `/perusahaan/lowongan/{id}/pelamar` | Perusahaan | Daftar pelamar dan seleksi |
| `/admin` | Admin | Dashboard admin |
| `/admin/perusahaan` | Admin | Verifikasi perusahaan |
| `/admin/lowongan` | Admin | Moderasi lowongan |

Daftar lengkap dapat dilihat dengan `php artisan route:list`.

## Struktur Folder Penting

```
app/
  Http/
    Controllers/
      Admin/AdminController.php
      Company/ApplicationController.php
      Company/VacancyController.php
      ApplicantController.php
      AuthController.php
      PublicVacancyController.php
    Middleware/RoleMiddleware.php
  Models/ (User, Company, Vacancy, Application)
database/
  migrations/
  seeders/DatabaseSeeder.php
public/
  css/app.css
  js/app.js
resources/views/
  layouts/ admin/ applicant/ auth/ company/ vacancies/
routes/web.php
```

## Penggunaan AI dan Referensi

Kerangka kode aplikasi dan panduan pengerjaan bertahap dibuat dengan bantuan Claude (Anthropic), kemudian dipelajari, diuji, dan disesuaikan oleh pengembang.

Referensi:
- Dokumentasi Laravel 12: https://laravel.com/docs/12.x
- Dokumentasi Bootstrap 5.3: https://getbootstrap.com/docs/5.3
- Bootstrap Icons: https://icons.getbootstrap.com
- SweetAlert2: https://sweetalert2.github.io
- Chart.js: https://www.chartjs.org/docs

## Lisensi

Dibuat untuk keperluan tugas perkuliahan.