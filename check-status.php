<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include 'koneksi.php';

$hasil_pencarian = null;
$pencarian_dilakukan = false;

if (isset($_POST['lacak']) || isset($_GET['plat'])) {
    $pencarian_dilakukan = true;
    $plat_nomor = mysqli_real_escape_string($conn, $_POST['plat_nomor'] ?? $_GET['plat']);

    $query = "SELECT t.*, l.nama_layanan, l.harga 
              FROM transaksi t 
              LEFT JOIN layanan l ON t.id_layanan = l.id_layanan 
              WHERE t.plat_nomor LIKE '%$plat_nomor%' 
              ORDER BY t.created_at DESC LIMIT 1";
              
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $hasil_pencarian = mysqli_fetch_assoc($result);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lacak Unit — BENGKELACONG</title>
    <link rel="icon" type="image/png" sizes="128x128" href="favicon-ti.png?v=6">
    <link rel="stylesheet" href="assets/css/titanium.css?v=4">
    <style>
        .search-row { display: flex; gap: 12px; margin-top: 20px; }
        .job-sheet {
            margin-top: 26px;
            background: var(--bg-void);
            border: 1px solid var(--border-specular);
            border-radius: var(--radius-lg);
            padding: 22px;
        }
        .job-sheet-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            padding-bottom: 14px;
            margin-bottom: 16px;
            border-bottom: 1px solid var(--border-hairline);
        }
        .job-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        .job-cell {
            background: var(--bg-chassis);
            border: 1px solid var(--border-hairline);
            border-radius: var(--radius-md);
            padding: 13px 15px;
        }
        .job-cell span {
            display: block;
            font-family: var(--font-mono);
            font-size: 10.5px;
            color: var(--text-secondary);
            text-transform: uppercase;
            margin-bottom: 4px;
        }
        .job-cell strong { font-size: 15px; }
        @media (max-width: 680px) {
            .search-row, .job-grid { grid-template-columns: 1fr; flex-direction: column; }
        }
    </style>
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
        <a href="check-status.php" class="active">Lacak Unit</a>
        <a href="booking.php" class="nav-cta">Booking Slot &rarr;</a>
    </nav>
</header>

<main class="ti-container" style="max-width: 800px;">
    <div class="bento-card">
        <span class="mono-tag">LIVE JOB-SHEET TELEMETRY</span>
        <h2 style="font-size: 30px; font-weight: 800; margin-top: 12px;">LACAK STATUS <span style="color: var(--accent-orange);">KENDARAAN</span></h2>
        <p style="color: var(--text-secondary); font-size: 14px; margin-top: 4px;">Masukkan nomor polisi motor atau mobil Anda untuk memantau progres pengerjaan secara real-time.</p>

        <form method="POST" action="">
            <div class="search-row">
                <input class="ti-input" type="text" name="plat_nomor" required placeholder="CONTOH: B 1234 ACN" style="font-family: var(--font-mono); font-weight: 700; text-transform: uppercase;" value="<?php echo htmlspecialchars($_POST['plat_nomor'] ?? ''); ?>">
                <button type="submit" name="lacak" class="btn-titanium-primary" style="white-space: nowrap;">Lacak Unit &rarr;</button>
            </div>
        </form>

        <?php if ($pencarian_dilakukan): ?>
            <?php if ($hasil_pencarian): ?>
                <?php $is_done = strtolower(trim($hasil_pencarian['status'])) === 'selesai'; ?>
                <div class="job-sheet">
                    <div class="job-sheet-top">
                        <div>
                            <div style="font-family: var(--font-mono); font-size: 11px; color: var(--text-secondary);">DIGITAL WORK ORDER</div>
                            <h3 style="font-size: 18px; font-weight: 700;">UNIT DIAGNOSTIC SUMMARY</h3>
                        </div>
                        <span class="status-pill <?php echo $is_done ? 'status-done' : 'status-proc'; ?>">
                            ● <?php echo strtoupper(htmlspecialchars($hasil_pencarian['status'])); ?>
                        </span>
                    </div>

                    <div class="job-grid">
                        <div class="job-cell">
                            <span>Nama Pemilik</span>
                            <strong><?php echo htmlspecialchars($hasil_pencarian['nama_pelanggan'] ?? '-'); ?></strong>
                        </div>
                        <div class="job-cell">
                            <span>Kontak Terdaftar</span>
                            <strong style="font-family: var(--font-mono);"><?php echo htmlspecialchars($hasil_pencarian['telepon'] ?? '-'); ?></strong>
                        </div>
                        <div class="job-cell">
                            <span>Unit &amp; Nomor Polisi</span>
                            <strong><?php echo htmlspecialchars($hasil_pencarian['merek_kendaraan'] ?? '-'); ?> &bull; <span style="font-family: var(--font-mono); color: var(--accent-amber);"><?php echo htmlspecialchars($hasil_pencarian['plat_nomor'] ?? '-'); ?></span></strong>
                        </div>
                        <div class="job-cell">
                            <span>Paket Layanan</span>
                            <strong><?php echo htmlspecialchars($hasil_pencarian['nama_layanan'] ?? '-'); ?></strong>
                        </div>
                        <div class="job-cell">
                            <span>Tanggal Booking</span>
                            <strong style="font-family: var(--font-mono);"><?php echo htmlspecialchars($hasil_pencarian['tanggal_booking'] ?? '-'); ?></strong>
                        </div>
                        <div class="job-cell">
                            <span>Estimasi Biaya</span>
                            <strong style="font-family: var(--font-mono); color: var(--accent-emerald);">Rp <?php echo number_format($hasil_pencarian['harga'] ?? 0, 0, ',', '.'); ?></strong>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="ti-alert-error" style="margin-top: 22px; margin-bottom: 0;">
                    DATA TIDAK DITEMUKAN — Pastikan penulisan plat nomor sesuai atau lakukan reservasi slot terlebih dahulu.
                </div>
            <?php endif; ?>
        <?php endif; ?>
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
