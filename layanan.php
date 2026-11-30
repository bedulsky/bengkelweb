<?php
include 'koneksi.php';
$result = mysqli_query($conn, "SELECT * FROM layanan");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Servis — BENGKELACONG</title>
    <link rel="icon" type="image/png" sizes="128x128" href="favicon-ti.png?v=6">
    <link rel="stylesheet" href="assets/css/titanium.css?v=4">
    <style>
        .catalog-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }
        .catalog-header h1 {
            font-size: clamp(28px, 3.4vw, 40px);
            font-weight: 800;
            letter-spacing: -0.02em;
        }
        .catalog-header h1 span { color: var(--accent-orange); }
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(330px, 1fr));
            gap: 20px;
        }
        .service-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .service-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-family: var(--font-mono);
            font-size: 11px;
            color: var(--text-secondary);
            padding-bottom: 14px;
            margin-bottom: 16px;
            border-bottom: 1px solid var(--border-hairline);
        }
        .service-card h3 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .service-card p {
            color: var(--text-secondary);
            font-size: 14px;
            margin-bottom: 24px;
        }
        .service-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 16px;
            border-top: 1px dashed var(--border-specular);
        }
        .service-price {
            font-family: var(--font-mono);
            font-size: 20px;
            font-weight: 700;
            color: var(--accent-amber);
        }
        .service-est {
            font-family: var(--font-mono);
            font-size: 11.5px;
            color: var(--text-primary);
            background: var(--bg-void);
            border: 1px solid var(--border-specular);
            padding: 5px 10px;
            border-radius: 8px;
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
        <a href="layanan.php" class="active">Katalog Servis</a>
        <a href="check-status.php">Lacak Unit</a>
        <a href="booking.php" class="nav-cta">Booking Slot &rarr;</a>
    </nav>
</header>

<main class="ti-container">
    <div class="bento-card catalog-header">
        <div>
            <h1>KATALOG <span>LAYANAN &amp; TARIF</span></h1>
            <p style="color: var(--text-secondary); font-size: 14.5px; margin-top: 4px;">Standar paket perawatan motor &amp; mobil dengan estimasi waktu dan rincian biaya transparan.</p>
        </div>
        <span class="mono-tag">OEM CERTIFIED // 2W &amp; 4W</span>
    </div>

    <div class="services-grid">
        <?php $i = 1; while($row = mysqli_fetch_assoc($result)): ?>
        <div class="bento-card service-card">
            <div>
                <div class="service-top">
                    <span>SRV-CODE // 0<?php echo $i++; ?></span>
                    <span style="color: var(--accent-emerald);">● GARANSI SERVIS</span>
                </div>
                <h3><?php echo htmlspecialchars($row['nama_layanan']); ?></h3>
                <p><?php echo htmlspecialchars($row['deskripsi']); ?></p>
            </div>
            <div>
                <div class="service-footer">
                    <div class="service-price">Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></div>
                    <div class="service-est">EST: <?php echo htmlspecialchars($row['estimasi_waktu']); ?></div>
                </div>
                <a href="booking.php" class="btn-titanium-ghost" style="width: 100%; margin-top: 14px; padding: 11px;">Pilih Paket Ini &rarr;</a>
            </div>
        </div>
        <?php endwhile; ?>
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
