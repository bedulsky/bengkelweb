<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BENGKELACONG — 2W & 4W Diagnostic Garage</title>
    <link rel="icon" type="image/png" sizes="128x128" href="favicon-ti.png?v=6">
    <link rel="stylesheet" href="assets/css/titanium.css?v=4">
</head>
<body>

<div class="telemetry-bar">
    <span class="telemetry-live"><span class="pulse-dot"></span> DIAGNOSTIC TELEMETRY: ONLINE</span>
    <span>2-WHEELS &amp; 4-WHEELS PRECISION WORKSHOP // EST. 2026</span>
</div>

<header class="ti-header">
    <a href="index.php" class="ti-logo">
        <span class="ti-logo-mark"><svg width="20" height="20" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14 44 A 20 20 0 1 1 50 44" stroke="#FFFFFF" stroke-width="5.5" stroke-linecap="round"/><rect x="23" y="20" width="18" height="12" rx="2.5" fill="#FFFFFF"/><path d="M32 32 L32 46" stroke="#FFFFFF" stroke-width="5" stroke-linecap="round"/><circle cx="32" cy="47" r="4.5" fill="#0B0C0E" stroke="#FFFFFF" stroke-width="2.5"/></svg></span>
        <span>BENGKELACONG</span>
        <span class="ti-logo-sub">TI-GARAGE</span>
    </a>
    <div class="menu-toggle" id="mobile-menu"><span></span><span></span><span></span></div>
    <nav class="ti-nav" id="nav-menu">
        <a href="index.php" class="active">Beranda</a>
        <a href="layanan.php">Katalog Servis</a>
        <a href="check-status.php">Lacak Unit</a>
        <a href="booking.php" class="nav-cta">Booking Slot &rarr;</a>
    </nav>
</header>

<main class="ti-container">
    <div class="hero-bento">
        <section class="bento-card hero-main">
            <div>
                <span class="mono-tag">ECU &bull; ENGINE &bull; CHASSIS CARE</span>
                <h1>PRESISI MEKANIK UNTUK <span>MOTOR &amp; MOBIL.</span></h1>
                <p>Perawatan harian hingga tuning performa dengan standar diagnostik modern. Reservasi jadwal servis tanpa antre di lokasi dan pantau progres unit secara real-time.</p>
                <div class="hero-actions">
                    <a href="booking.php" class="btn-titanium-primary">Jadwalkan Servis Sekarang &rarr;</a>
                    <a href="check-status.php" class="btn-titanium-ghost">Cek Status Plat Nomor</a>
                </div>
            </div>

            <div class="vehicle-pills">
                <div class="v-pill">
                    <div class="v-pill-head">DIVISION // 2-WHEELS</div>
                    <strong>Motor Matic, Sport &amp; Big Bike</strong>
                    <span>Tune-up injeksi, CVT, ganti oli, pengereman &amp; kelistrikan.</span>
                </div>
                <div class="v-pill">
                    <div class="v-pill-head">DIVISION // 4-WHEELS</div>
                    <strong>City Car, MPV &amp; SUV</strong>
                    <span>Servis berkala, engine scan, kaki-kaki, AC &amp; transmisi.</span>
                </div>
            </div>
        </section>

        <section class="bento-card hero-visual">
            <div class="hero-visual-bg"></div>
            <div class="bay-overlay">
                <div class="bay-status-box">
                    <div style="font-family: var(--font-mono); font-size: 11px; color: var(--text-secondary); margin-bottom: 8px; font-weight: 700;">LIVE GARAGE BAY TELEMETRY</div>
                    <div class="bay-row">
                        <span>BAY 01 // 2W TUNE-UP &amp; CVT</span>
                        <span class="badge-ready">● AVAILABLE</span>
                    </div>
                    <div class="bay-row">
                        <span>BAY 02 // 4W ENGINE &amp; BRAKE</span>
                        <span class="badge-ready">● AVAILABLE</span>
                    </div>
                    <div class="bay-row">
                        <span>BAY 03 // FAST OIL &amp; SCANNER</span>
                        <span class="badge-ready">● READY</span>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Pit-Board Telemetry Metrics Strip -->
    <section class="metrics-strip">
        <div class="metric-box bento-card">
            <div class="metric-val"><span class="count-up" data-target="2480">0</span>+</div>
            <div class="metric-label">UNIT 2W &amp; 4W TERTANGANI</div>
        </div>
        <div class="metric-box bento-card">
            <div class="metric-val"><span class="count-up" data-target="99">0</span>.4%</div>
            <div class="metric-label">AKURASI DIAGNOSTIK ECU</div>
        </div>
        <div class="metric-box bento-card">
            <div class="metric-val"><span class="count-up" data-target="30">0</span> HARI</div>
            <div class="metric-label">GARANSI PENGERJAAN</div>
        </div>
        <div class="metric-box bento-card">
            <div class="metric-val"><span class="count-up" data-target="100">0</span>%</div>
            <div class="metric-label">SUKU CADANG OEM &amp; RACING</div>
        </div>
    </section>

    <div class="bento-specs">
        <div class="bento-card">
            <div class="spec-card-num">MODULE // 01</div>
            <h3>Diagnosa Akurat</h3>
            <p>Pemeriksaan menyeluruh oleh teknisi spesialis roda dua dan roda empat agar performa mesin kembali optimal.</p>
        </div>
        <div class="bento-card">
            <div class="spec-card-num">MODULE // 02</div>
            <h3>Suku Cadang Terjamin</h3>
            <p>Pelumas dan komponen OEM dengan estimasi harga transparan sebelum pengerjaan dimulai.</p>
        </div>
        <div class="bento-card">
            <div class="spec-card-num">MODULE // 03</div>
            <h3>Live Work-Order Tracking</h3>
            <p>Cek status pengerjaan kendaraan langsung dari ponsel cukup dengan memasukkan nomor polisi.</p>
        </div>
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

    // Cursor-tracking Titanium Spotlight & Subtle 3D Tilt
    document.querySelectorAll('.bento-card').forEach(card => {
        card.addEventListener('mousemove', e => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            card.style.setProperty('--mouse-x', `${x}px`);
            card.style.setProperty('--mouse-y', `${y}px`);

            const rotateX = ((y / rect.height) - 0.5) * -3.2;
            const rotateY = ((x / rect.width) - 0.5) * 3.2;
            card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-2px)`;
        });
        card.addEventListener('mouseleave', () => {
            card.style.transform = '';
        });
    });

    // Smooth Count-Up Animation for Pit-Board Metrics
    document.querySelectorAll('.count-up').forEach(el => {
        const target = parseInt(el.dataset.target, 10);
        const duration = 1200;
        const startTime = performance.now();
        function step(now) {
            const progress = Math.min((now - startTime) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = Math.floor(eased * target).toLocaleString('en-US');
            if (progress < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    });
</script>
</body>
</html>
