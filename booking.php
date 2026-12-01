<?php
$selected_layanan = isset($_GET['id_layanan']) ? (int)$_GET['id_layanan'] : 0;
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
include 'koneksi.php';

$success = '';
$error_msg = '';

if (isset($_POST['submit_booking'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $id_layanan = mysqli_real_escape_string($conn, $_POST['id_layanan']);
    $merek_kendaraan = mysqli_real_escape_string($conn, $_POST['merek_kendaraan']);
    $plat_nomor = mysqli_real_escape_string($conn, $_POST['plat_nomor']);
    $tanggal_booking = mysqli_real_escape_string($conn, $_POST['tanggal_booking']);

    $query = "INSERT INTO transaksi (nama_pelanggan, telepon, id_layanan, plat_nomor, merek_kendaraan, tanggal_booking, status) 
              VALUES ('$nama', '$telepon', '$id_layanan', '$plat_nomor', '$merek_kendaraan', '$tanggal_booking', 'Proses')";
    
    if (mysqli_query($conn, $query)) {
        $success = "BOOKING TERKONFIRMASI! Slot servis unit Anda telah terdaftar di sistem antrean.";
    } else {
        $error_msg = "Gagal menyimpan database: " . mysqli_error($conn);
    }
}

$layanan_result = mysqli_query($conn, "SELECT * FROM layanan");
if (!$layanan_result) {
    $error_msg = "Gagal mengambil data layanan: " . mysqli_error($conn);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Slot — BENGKELACONG</title>
    <link rel="icon" type="image/png" sizes="128x128" href="favicon-ti.png?v=6">
    <link rel="stylesheet" href="assets/css/titanium.css?v=4">
</head>
<body>
<header class="ti-header">
    <a href="index.php" class="ti-logo">
        <span class="ti-logo-mark"><svg width="20" height="20" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14 44 A 20 20 0 1 1 50 44" stroke="#FFFFFF" stroke-width="5.5" stroke-linecap="round"/><rect x="23" y="20" width="18" height="12" rx="2.5" fill="#FFFFFF"/><path d="M32 32 L32 46" stroke="#FFFFFF" stroke-width="5" stroke-linecap="round"/><circle cx="32" cy="47" r="4.5" fill="#0B0C0E" stroke="#FFFFFF" stroke-width="2.5"/></svg></span>
        <span>BENGKELACONG</span>
        <span class="ti-logo-sub">TI-GARAGE</span>
    </a>
    <div class="menu-toggle" id="mobile-menu"><span></span><span></span><span></span></div>
    <nav class="ti-nav" id="nav-menu">
        <a href="index.php">Beranda</a>
        <a href="layanan.php">Katalog Servis</a>
        <a href="check-status.php">Lacak Unit</a>
        <a href="booking.php" class="nav-cta">Booking Slot &rarr;</a>
    </nav>
</header>

<main class="ti-container" style="max-width: 780px;">
    <div class="bento-card">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; padding-bottom: 18px; margin-bottom: 24px; border-bottom: 1px solid var(--border-hairline);">
            <div>
                <h2 style="font-size: 28px; font-weight: 800;">RESERVASI <span style="color: var(--accent-orange);">SLOT SERVIS</span></h2>
                <p style="color: var(--text-secondary); font-size: 13.5px; margin-top: 2px;">Isi data pemilik dan unit kendaraan (motor / mobil) untuk mengamankan jadwal.</p>
            </div>
            <span class="mono-tag">WORK-ORDER // NEW</span>
        </div>

        <?php if($success): ?>
            <div class="ti-alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if($error_msg): ?>
            <div class="ti-alert-error"><?php echo $error_msg; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="ti-form-grid">
                <div class="ti-group">
                    <label class="ti-label">Nama Lengkap Pemilik</label>
                    <input class="ti-input" type="text" name="nama" required placeholder="Contoh: Budi Santoso">
                </div>
                <div class="ti-group">
                    <label class="ti-label">Nomor WhatsApp / HP</label>
                    <input class="ti-input" type="text" name="telepon" required placeholder="08xxxxxxxxxx">
                </div>
                <div class="ti-group full">
                    <label class="ti-label">Alamat Email</label>
                    <input class="ti-input" type="email" name="email" required placeholder="nama@email.com">
                </div>
                <div class="ti-group full">
                    <label class="ti-label">Pilih Paket Layanan</label>
                    <select class="ti-select" name="id_layanan" required>
                        <option value="">-- PILIH JENIS PERAWATAN --</option>
                        <?php if ($layanan_result && mysqli_num_rows($layanan_result) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($layanan_result)): ?>
                                <option value="<?php echo $row['id_layanan']; ?>" <?php if ($selected_layanan === (int)$row['id_layanan']) echo 'selected'; ?>>
                                    <?php echo htmlspecialchars($row['nama_layanan']); ?> — Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?>
                                </option>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="ti-group">
                    <label class="ti-label">Merek &amp; Tipe Unit (Motor/Mobil)</label>
                    <input class="ti-input" type="text" name="merek_kendaraan" required placeholder="Yamaha Aerox / Honda Civic">
                </div>
                <div class="ti-group">
                    <label class="ti-label">Nomor Polisi (Plat Nomor)</label>
                    <input class="ti-input" type="text" name="plat_nomor" required placeholder="B 1234 ACN" style="font-family: var(--font-mono); text-transform: uppercase;">
                </div>
                <div class="ti-group full">
                    <label class="ti-label">Tanggal Rencana Kedatangan</label>
                    <input class="ti-input" type="date" name="tanggal_booking" required>
                </div>
            </div>
            <button type="submit" name="submit_booking" class="btn-titanium-primary" style="width: 100%; margin-top: 8px;">Konfirmasi Jadwal Servis &rarr;</button>
        </form>
    </div>
</main>

<footer class="ti-footer">
    <div>&copy; 2026 BENGKELACONG // MACHINED TITANIUM GARAGE</div>
    <div><a href="admin_login.php" class="admin-chip">ADMIN_PORTAL &nearr;</a></div>
</footer>

<script>
    const mobileMenu = document.getElementById('mobile-menu');
    const navMenu = document.getElementById('nav-menu');
    mobileMenu.addEventListener('click', () => { navMenu.classList.toggle('active'); });
</script>
<script>
document.querySelectorAll('.bento-card').forEach(card => {
    card.addEventListener('mousemove', e => {
        const rect = card.getBoundingClientRect();
        card.style.setProperty('--mouse-x', `${e.clientX - rect.left}px`);
        card.style.setProperty('--mouse-y', `${e.clientY - rect.top}px`);
    });
});
</script>
</body>
</html>
<--no-cache Modul Katalog 2W/4W & Booking Terverifikasi -->
<--no-cache Verified 2W/4W Booking Flow -->
