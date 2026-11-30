<?php
include 'koneksi.php';
$layanan_list = [];
$q = mysqli_query($conn, "SELECT * FROM layanan ORDER BY id_layanan ASC");
if ($q) {
    while ($r = mysqli_fetch_assoc($q)) {
        $layanan_list[] = $r;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Servis 2W &amp; 4W — BENGKELACONG</title>
    <link rel="icon" type="image/png" sizes="128x128" href="favicon-ti.png?v=6">
    <link rel="stylesheet" href="assets/css/titanium.css?v=4">
    <style>
        .cat-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            margin: 22px 0;
        }
        .cat-tabs {
            display: flex;
            gap: 8px;
            background: rgba(11, 12, 14, 0.85);
            padding: 6px;
            border-radius: 12px;
            border: 1px solid var(--border-specular);
        }
        .cat-btn {
            background: transparent;
            border: none;
            color: var(--text-secondary);
            font-family: var(--font-mono);
            font-size: 12px;
            font-weight: 700;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .cat-btn.active {
            background: var(--accent-orange);
            color: #FFFFFF;
            box-shadow: 0 4px 16px rgba(255, 85, 0, 0.35);
        }
        .catalog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
            gap: 18px;
        }
        .srv-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 22px;
        }
        .srv-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }
        .div-tag {
            font-family: var(--font-mono);
            font-size: 10.5px;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 6px;
            letter-spacing: 0.06em;
        }
        .div-2w {
            background: rgba(56, 189, 248, 0.14);
            border: 1px solid rgba(56, 189, 248, 0.35);
            color: #38BDF8;
        }
        .div-4w {
            background: rgba(255, 85, 0, 0.14);
            border: 1px solid rgba(255, 85, 0, 0.38);
            color: #FF7A33;
        }
        .srv-title {
            font-size: 17px;
            font-weight: 800;
            color: var(--text-primary);
            margin: 0 0 8px;
            line-height: 1.35;
        }
        .srv-desc {
            font-size: 13.5px;
            color: var(--text-secondary);
            line-height: 1.55;
            margin-bottom: 18px;
        }
        .srv-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 14px;
            border-top: 1px solid var(--border-hairline);
        }
        .srv-price {
            font-family: var(--font-mono);
            font-size: 18px;
            font-weight: 800;
            color: #34D399;
        }
    </style>
</head>
<body>

<div class="telemetry-bar">
    <span class="telemetry-live"><span class="pulse-dot"></span> SERVICE MENU // 2-WHEELS &amp; 4-WHEELS</span>
    <span>TRANSPARENT MARKET PRICING &bull; OEM &amp; PERFORMANCE SPECS</span>
</div>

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
    <div class="cat-bar">
        <div>
            <span class="mono-tag">SERVICE CATALOG &amp; PRICING</span>
            <h1 style="margin:6px 0 0; font-size:28px;">Paket Perawatan <span style="color:var(--accent-orange);">Motor &amp; Mobil</span></h1>
        </div>
        <div class="cat-tabs">
            <button type="button" class="cat-btn active" data-cat="all">SEMUA (<?php echo count($layanan_list); ?>)</button>
            <button type="button" class="cat-btn" data-cat="2W">MOTOR // 2W</button>
            <button type="button" class="cat-btn" data-cat="4W">MOBIL // 4W</button>
        </div>
    </div>

    <div class="catalog-grid">
        <?php foreach ($layanan_list as $idx => $srv):
            $raw_name = $srv['nama_layanan'] ?? 'Paket Servis';
            $is_4w = (stripos($raw_name, '[4W]') !== false) || (strtoupper($srv['kategori'] ?? '') === '4W') || ((float)$srv['harga'] >= 300000 && stripos($raw_name, '[2W]') === false);
            $cat_code = $is_4w ? '4W' : '2W';
            $clean_name = trim(str_ireplace(['[2W]', '[4W]'], '', $raw_name));
            $desc = !empty($srv['deskripsi']) ? $srv['deskripsi'] : 'Pemeriksaan menyeluruh, pembersihan komponen utama, dan kalibrasi standar pabrikan oleh teknisi spesialis.';
        ?>
        <article class="bento-card srv-card" data-category="<?php echo $cat_code; ?>">
            <div>
                <div class="srv-top">
                    <span class="div-tag <?php echo $is_4w ? 'div-4w' : 'div-2w'; ?>">
                        <?php echo $is_4w ? 'DIVISION // 4-WHEELS (MOBIL)' : 'DIVISION // 2-WHEELS (MOTOR)'; ?>
                    </span>
                    <span style="font-family:var(--font-mono); font-size:11px; color:var(--text-muted);">#0<?php echo $idx + 1; ?></span>
                </div>
                <h3 class="srv-title"><?php echo htmlspecialchars($clean_name); ?></h3>
                <p class="srv-desc"><?php echo htmlspecialchars($desc); ?></p>
            </div>
            <div class="srv-footer">
                <div>
                    <div style="font-family:var(--font-mono); font-size:10px; color:var(--text-secondary);">ESTIMASI BIAYA</div>
                    <div class="srv-price">Rp <?php echo number_format((float)$srv['harga'], 0, ',', '.'); ?></div>
                </div>
                <a href="booking.php?id_layanan=<?php echo $srv['id_layanan']; ?>" class="btn-titanium-primary" style="padding:9px 15px; font-size:12.5px;">Pilih Paket &rarr;</a>
            </div>
        </article>
        <?php endforeach; ?>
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

    const catBtns = document.querySelectorAll('.cat-btn');
    const cards = document.querySelectorAll('.srv-card');
    catBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            catBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const target = btn.dataset.cat;
            cards.forEach(c => {
                c.style.display = (target === 'all' || c.dataset.category === target) ? 'flex' : 'none';
            });
        });
    });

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
