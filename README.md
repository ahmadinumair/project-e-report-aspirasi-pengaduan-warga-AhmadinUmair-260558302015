# E-Report Warga

E-Report Warga adalah aplikasi web untuk menyampaikan aspirasi dan pengaduan warga secara online. Warga dapat membuat laporan dan memantau perkembangannya, sementara admin meninjau laporan dan memperbarui status penanganannya.

## Fitur

- Registrasi dan login dengan akses berdasarkan peran pelapor dan admin.
- Pelapor dapat membuat, melihat, dan mengelola laporan miliknya.
- Laporan berisi judul, tanggal, uraian, serta foto opsional.
- Foto yang didukung: JPG, JPEG, PNG, atau WEBP, maksimal 2 MB.
- Admin dapat melihat laporan dan memproses statusnya secara berurutan:
  - `pending` — Menunggu
  - `proses` — Sedang Diproses
  - `selesai` — Selesai

## Teknologi

- PHP 8.3+
- Laravel 13
- Livewire 4
- SQLite (konfigurasi basis data dapat disesuaikan)
- Vite dan Tailwind CSS 4

## Persyaratan

Pastikan PHP 8.3+, Composer, Node.js, dan npm telah terpasang.

## Instalasi lokal

Jalankan perintah berikut di PowerShell:

```powershell
git clone https://github.com/ahmadinumair/project-e-report-aspirasi-pengaduan-warga-AhmadinUmair-260558302015.git
Set-Location project-e-report-aspirasi-pengaduan-warga-AhmadinUmair-260558302015

composer install
Copy-Item .env.example .env
php artisan key:generate
if (-not (Test-Path database\database.sqlite)) {
    New-Item -ItemType File -Path database\database.sqlite
}
```

SQLite digunakan secara default. Tambahkan konfigurasi berikut ke `.env` untuk akun admin utama, lalu ganti nilainya dengan email dan password kuat milik Anda:

```dotenv
ADMIN_EMAIL=admin@contoh.test
ADMIN_PASSWORD="GantiDenganPasswordKuat123!"
```

Password admin utama harus memiliki minimal 12 karakter, huruf besar dan kecil, angka, serta simbol. Jangan bagikan atau commit file `.env`.

Siapkan database dan aset frontend:

```powershell
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
```

Seeder membuat akun admin utama dari nilai `ADMIN_EMAIL` dan `ADMIN_PASSWORD`. Di lingkungan `local`, seeder juga menambahkan akun demo berikut beserta tiga contoh laporan dengan status berbeda:

| Peran | Email | Password |
| --- | --- | --- |
| Admin demo | `admin.demo@ereport.test` | `AdminDemo123!` |
| Warga demo | `warga.demo@ereport.test` | `WargaDemo123!` |

Akun dan data demo hanya dibuat di lingkungan `local` atau `testing`. Seeder tidak menimpa akun demo yang sudah ada. Kredensial di atas hanya untuk demonstrasi lokal; jangan gunakan di server produksi.

## Menjalankan aplikasi

```powershell
php artisan serve
```

Buka `http://127.0.0.1:8000` di browser. Login dengan salah satu akun demo di atas untuk mencoba dashboard admin atau warga.

Untuk mengompilasi ulang aset saat pengembangan frontend, jalankan `npm run dev` di terminal terpisah.

## Pengujian

Jalankan pengujian dengan:

```powershell
php artisan test
```
