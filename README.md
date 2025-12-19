# Aplikasi Absensi Pengunjung Baknus Livestream

Aplikasi web untuk mengelola absensi pengunjung acara Baknus Livestream dengan fitur admin panel yang lengkap.

## 🚀 Fitur Utama

### Admin Panel
- **Dashboard** - Statistik pengunjung dengan grafik real-time
- **Input Absen** - Form input data pengunjung dengan camera capture
- **Data Pengunjung** - Manajemen data pengunjung dengan filter dan search
- **Laporan** - Generate laporan berdasarkan periode dengan fitur cetak

### Teknologi
- **Framework:** Laravel 12
- **Frontend:** Bootstrap 5 + Chart.js
- **Database:** MySQL
- **Camera:** WebRTC API untuk capture foto
- **Timezone:** Asia/Jakarta (WIB)

## 🎨 Design
- **Theme Color:** Maroon (#5A0E24) dan Putih
- **Layout:** Professional sidebar dengan responsive design
- **UI/UX:** Clean dan modern interface

## 📋 Fitur Detail

### Dashboard
- Statistik pengunjung hari ini dan total
- Grafik pengunjung per jam
- Chart breakdown berdasarkan instansi
- Info acara dan pengunjung terbaru

### Input Absen
- Form input data lengkap pengunjung
- Camera capture untuk foto selfie
- Validasi real-time
- Quick actions untuk navigasi

### Data Pengunjung
- Tabel data dengan foto pengunjung
- Filter berdasarkan nama, HP, instansi, tanggal
- View foto dalam modal
- Delete data pengunjung

### Laporan
- Filter berdasarkan periode tanggal
- Summary statistik per instansi
- Detail tabel lengkap
- Fitur cetak laporan

## 🛠️ Instalasi

1. Clone repository
```bash
git clone https://github.com/rezdika/absensi-pengunjung.git
cd absensi-pengunjung
```

2. Install dependencies
```bash
composer install
```

3. Setup environment
```bash
cp .env.example .env
php artisan key:generate
```

4. Konfigurasi database di `.env`
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_absen
DB_USERNAME=root
DB_PASSWORD=
```

5. Jalankan migration
```bash
php artisan migrate
```

6. Buat storage link
```bash
php artisan storage:link
```

7. Jalankan aplikasi
```bash
php artisan serve
```

## 📱 Akses Aplikasi

- **URL:** http://localhost:8000
- **Dashboard:** /dashboard
- **Input Absen:** /input-absen
- **Data Pengunjung:** /visitors
- **Laporan:** /reports

## 🗃️ Database Schema

### Tabel `visitors`
- `id` - Primary key
- `name` - Nama pengunjung
- `phone` - Nomor HP
- `email` - Email (nullable)
- `institution_type` - Jenis instansi (Universitas/SMA/SMK/Umum/Lainnya)
- `institution_name` - Nama instansi (nullable)
- `photo_path` - Path foto selfie
- `visit_time` - Waktu kunjungan
- `created_at`, `updated_at` - Timestamps

## 🎯 Target Penggunaan

Aplikasi ini dirancang untuk:
- Event organizer yang membutuhkan sistem absensi digital
- Institusi pendidikan untuk acara besar
- Perusahaan untuk event dan seminar
- Komunitas untuk gathering dan workshop

## 📄 License

Open source project untuk keperluan edukasi dan pengembangan.

---

**Developed with ❤️ for Baknus Livestream Event**