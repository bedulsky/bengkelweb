# BENGKELACONG — Sistem Informasi Manajemen & Booking Servis Bengkel

Aplikasi web manajemen operasional bengkel kendaraan (motor & mobil) berbasis **PHP 8.2**, **MySQL**, dan **Docker** dengan antarmuka bertema *Neo-Brutalist Motorsport*. Sistem ini memudahkan pelanggan melakukan reservasi jadwal servis secara daring serta memantau progres pengerjaan secara *real-time*.

## Fitur Utama

### Portal Pelanggan
- **Beranda & Profil Bengkel (`index.php`)**: Informasi layanan bengkel dengan tampilan interaktif dan status operasional.
- **Katalog Layanan & Tarif (`layanan.php`)**: Daftar paket perawatan kendaraan lengkap dengan estimasi waktu pengerjaan dan harga transparan.
- **Booking Jadwal Servis (`booking.php`)**: Formulir reservasi slot servis daring tanpa perlu mengantre di lokasi.
- **Pelacakan Status Real-Time (`check-status.php`)**: Pemantauan status pengerjaan kendaraan (`Proses` / `Selesai`) berdasarkan nomor polisi kendaraan.

### Portal Administrator
- **Otentikasi Admin (`admin_login.php`)**: Halaman login terproteksi berbasis sesi untuk pengelola bengkel.
- **Control Room / Dashboard Admin (`admin_dashboard.php`)**: Manajemen antrean pesanan masuk, pembaruan status pengerjaan, pencatatan riwayat transaksi selesai, dan penghapusan data antrean.

## Teknologi yang Digunakan
- **Backend**: PHP 8.2 (Apache)
- **Database**: MySQL
- **Frontend**: HTML5, CSS3 (Custom Neo-Brutalist Motorsport UI), JavaScript
- **Containerization**: Docker & Docker Compose (Colima pada macOS)

## Cara Menjalankan Proyek (Docker)

1. **Clone repositori ini:**
   ```bash
   git clone [https://github.com/bedulsky/bengkelweb.git](https://github.com/bedulsky/bengkelweb.git)
   cd bengkelweb
