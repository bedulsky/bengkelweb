# BENGKELACONG — Sistem Informasi Manajemen & Booking Servis Bengkel

Aplikasi web manajemen operasional bengkel kendaraan (motor & mobil) berbasis **PHP 8.2**, **MySQL**, dan **Docker** dengan antarmuka bertema *Neo-Brutalist Motorsport*. Sistem ini dirancang untuk mendigitalisasi proses reservasi jadwal servis pelanggan secara daring, pelacakan status pengerjaan secara *real-time*, serta pengelolaan antrean bengkel oleh administrator.

---

## Fitur Utama

### Portal Pelanggan
- **Beranda & Profil Bengkel (`index.php`)**: Menyajikan informasi operasional bengkel, keunggulan layanan, serta navigasi cepat ke seluruh modul sistem.
- **Katalog Layanan & Tarif (`layanan.php`)**: Menampilkan daftar paket perawatan kendaraan beserta deskripsi teknis, estimasi waktu pengerjaan, dan rincian harga transparan yang diambil langsung dari database.
- **Booking Jadwal Servis (`booking.php`)**: Formulir reservasi slot servis daring yang menyimpan data pelanggan, detail kendaraan, paket layanan, dan tanggal kedatangan ke tabel transaksi.
- **Pelacakan Status Real-Time (`check-status.php`)**: Fitur pencarian status pengerjaan kendaraan (`Proses` / `Selesai`) berdasarkan nomor polisi kendaraan tanpa perlu menghubungi pihak bengkel secara manual.

### Portal Administrator
- **Otentikasi Admin (`admin_login.php`)**: Halaman masuk terproteksi berbasis *PHP Session* dan *Prepared Statement* untuk mencegah akses tidak sah.
- **Control Room / Dashboard Admin (`admin_dashboard.php`)**: Pusat kendali pengelola bengkel untuk memantau daftar pesanan masuk, memperbarui status pengerjaan menjadi `Selesai` (yang otomatis mencatatkan transaksi ke riwayat pengerjaan), serta menghapus data antrean yang telah rampung.

---

## Teknologi yang Digunakan
- **Backend**: PHP 8.2 (Apache Web Server)
- **Database**: MySQL
- **Frontend**: HTML5, CSS3 (Custom Neo-Brutalist Motorsport UI), Vanilla JavaScript
- **Containerization & Environment**: Docker & Docker Compose (dengan runtime Colima pada macOS)

---

## Panduan Lengkap Menjalankan Proyek (Dari Awal Sampai Selesai)

Panduan ini disusun langkah demi langkah untuk menjalankan aplikasi **BENGKELACONG** di komputer lokal menggunakan lingkungan kontainerisasi **Docker** dan **MySQL** (baik di macOS maupun Windows/Linux).

### Tahap 1: Persiapan Perangkat Lunak (Prasyarat)
Sebelum memulai, pastikan komputer Anda sudah memiliki:
1. **Git** — Untuk mengunduh (*clone*) kode sumber dari GitHub.
2. **Docker Engine & Docker Compose**:
   - **Pengguna macOS**: Menggunakan **Colima** + **Docker CLI** (alternatif ringan pengganti Docker Desktop).
   - **Pengguna Windows / macOS (GUI)**: Menggunakan aplikasi **Docker Desktop**.
3. **Web Browser** — Safari, Google Chrome, Mozilla Firefox, atau Microsoft Edge.

### Tahap 2: Membuka Terminal & Mengunduh Proyek dari GitHub
1. **Buka aplikasi Terminal**:
   - **macOS**: Tekan `Cmd + Space`, ketik `Terminal`, lalu tekan `Enter`.
   - **Windows**: Tekan tombol `Windows`, ketik `PowerShell` atau `Command Prompt`, lalu tekan `Enter`.
2. **Arahkan ke folder tempat menyimpan proyek** (misalnya folder `Documents` atau `Desktop`):
   ```bash
   cd ~/Documents

<--no-cache Verified on branch-b -->
