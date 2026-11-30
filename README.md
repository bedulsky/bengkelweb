# BENGKELACONG — Sistem Informasi Manajemen & Booking Servis Bengkel

Aplikasi web manajemen operasional bengkel kendaraan (motor & mobil) berbasis **PHP 8.2**, **MySQL**, dan **Docker** dengan antarmuka bertema *Neo-Brutalist Motorsport*. Sistem ini dirancang untuk mendigitalisasi proses reservasi jadwal servis pelanggan, pelacakan status pengerjaan secara *real-time*, serta pengelolaan antrean bengkel oleh administrator.

## Fitur Utama

### Portal Pelanggan
- **Beranda & Profil Bengkel (`index.php`)**: Menyajikan informasi operasional bengkel, keunggulan layanan, serta navigasi cepat ke seluruh modul sistem.
- **Katalog Layanan & Tarif (`layanan.php`)**: Menampilkan daftar paket perawatan kendaraan beserta deskripsi teknis, estimasi waktu pengerjaan, dan rincian harga transparan yang diambil langsung dari database.
- **Booking Jadwal Servis (`booking.php`)**: Formulir reservasi slot servis daring yang menyimpan data pelanggan, detail kendaraan, paket layanan, dan tanggal kedatangan ke tabel transaksi.
- **Pelacakan Status Real-Time (`check-status.php`)**: Fitur pencarian status pengerjaan kendaraan (`Proses` / `Selesai`) berdasarkan nomor polisi kendaraan tanpa perlu menghubungi pihak bengkel secara manual.

### Portal Administrator
- **Otentikasi Admin (`admin_login.php`)**: Halaman masuk terproteksi berbasis *PHP Session* dan *Prepared Statement* untuk mencegah akses tidak sah.
- **Control Room / Dashboard Admin (`admin_dashboard.php`)**: Pusat kendali pengelola bengkel untuk memantau daftar pesanan masuk, memperbarui status pengerjaan menjadi `Selesai` (yang otomatis mencatatkan transaksi ke riwayat pengerjaan), serta menghapus data antrean yang telah rampung.

## Teknologi yang Digunakan
- **Backend**: PHP 8.2 (Apache Web Server)
- **Database**: MySQL
- **Frontend**: HTML5, CSS3 (Custom Neo-Brutalist Motorsport UI), Vanilla JavaScript
- **Containerization & Environment**: Docker & Docker Compose (dengan runtime Colima pada macOS)

---

## Panduan Lengkap Menjalankan Proyek (Step-by-Step)

### A. Prasyarat Sistem (*Prerequisites*)
Sebelum menjalankan aplikasi, pastikan perangkat lunak berikut sudah terpasang pada komputer Anda:
1. **Git**: Digunakan untuk mengunduh (*clone*) kode sumber dari repositori GitHub.
2. **Docker & Docker Compose**:
   - **Pengguna macOS**: Menggunakan **Colima** dan **Docker CLI** sebagai *container runtime* ringan pengganti Docker Desktop.
   - **Pengguna Windows / Linux / macOS (GUI)**: Menggunakan **Docker Desktop**.
3. **Browser Modern**: Safari, Google Chrome, Firefox, atau Microsoft Edge.

---

### B. Langkah-Langkah Instalasi & Eksekusi

#### 1. Mengunduh Repositori (*Clone*)
Buka aplikasi **Terminal** (macOS/Linux) atau **Command Prompt / PowerShell** (Windows), lalu jalankan perintah berikut untuk menyalin seluruh kode proyek ke komputer lokal dan masuk ke direktori proyek:
```bash
git clone [https://github.com/bedulsky/bengkelweb.git](https://github.com/bedulsky/bengkelweb.git)
cd bengkelweb
