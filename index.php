<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BENGKELACONG — 2W & 4W Diagnostic Garage</title>
    <link rel="icon" type="image/png" sizes="128x128" href="favicon-ti.png?v=6">
    <link rel="stylesheet" href="assets/css/titanium.css?v=4">
    <style>
        /* === HERO ANIMATED BLUEPRINT ROTOR & CALIPER === */
        .hero-visual {
            position: relative;
            min-height: 440px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            overflow: hidden;
            background: radial-gradient(circle at 50% 38%, rgba(255, 85, 0, 0.16), rgba(11, 12, 14, 0.96) 72%);
        }
        .blueprint-stage {
            position: absolute;
            top: 18px;
            left: 50%;
            transform: translateX(-50%);
            width: 310px;
            height: 310px;
            pointer-events: none;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .rotor-spin-slow {
            transform-origin: 150px 150px;
            animation: spinRotor 26s linear infinite;
        }
        .rotor-spin-rev {
            transform-origin: 150px 150px;
            animation: spinRotorRev 18s linear infinite;
        }
        .hero-visual:hover .rotor-spin-slow {
            animation-duration: 7s;
        }
        @keyframes spinRotor {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        @keyframes spinRotorRev {
            from { transform: rotate(360deg); }
            to { transform: rotate(0deg); }
        }
        .blueprint-hud-tag {
            position: absolute;
            top: 18px;
            left: 18px;
            font-family: var(--font-mono);
            font-size: 10.5px;
            color: var(--accent-orange);
            background: rgba(255, 85, 0, 0.1);
            border: 1px solid rgba(255, 85, 0, 0.3);
            padding: 4px 10px;
            border-radius: 99px;
            z-index: 3;
            letter-spacing: 0.08em;
        }

        /* === INTERACTIVE BEFORE / AFTER DIAGNOSTIC SLIDER === */
        .ba-section {
            margin: 24px 0;
        }
        .ba-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 14px;
        }
        .ba-header h2 {
            font-size: 20px;
            margin: 4px 0 0;
            letter-spacing: -0.02em;
        }
        .ba-wrapper {
            position: relative;
            width: 100%;
            height: 290px;
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-specular);
            overflow: hidden;
            user-select: none;
            cursor: ew-resize;
            background: #0B0C0E;
        }
        .ba-layer {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 28px 36px;
        }
        /* AFTER LAYER (Clean Titanium Spec) */
        .ba-after {
            background:
                radial-gradient(circle at 78% 50%, rgba(16, 185, 129, 0.18), transparent 55%),
                linear-gradient(135deg, #10151C 0%, #0D1815 100%);
        }
        /* BEFORE LAYER (Carbon Buildup / Worn Spec) */
        .ba-before {
            background:
                radial-gradient(circle at 24% 50%, rgba(255, 68, 0, 0.22), transparent 55%),
                repeating-linear-gradient(45deg, rgba(255, 85, 0, 0.03) 0px, rgba(255, 85, 0, 0.03) 10px, transparent 10px, transparent 20px),
                linear-gradient(135deg, #18110E 0%, #0E0C0C 100%);
            clip-path: inset(0 50% 0 0);
        }
        .ba-content {
            max-width: 44%;
        }
        .ba-after .ba-content {
            margin-left: auto;
            text-align: right;
        }
        .ba-badge {
            display: inline-block;
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 6px;
            margin-bottom: 10px;
            letter-spacing: 0.06em;
        }
        .ba-badge.worn {
            background: rgba(255, 68, 0, 0.16);
            border: 1px solid rgba(255, 68, 0, 0.45);
            color: #FF6B35;
        }
        .ba-badge.clean {
            background: rgba(16, 185, 129, 0.16);
            border: 1px solid rgba(16, 185, 129, 0.45);
            color: #34D399;
        }
        .ba-title {
            font-size: 21px;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 8px;
        }
        .ba-desc {
            font-size: 13.5px;
            color: var(--text-secondary);
            line-height: 1.55;
            margin-bottom: 14px;
        }
        .ba-stats {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .ba-after .ba-stats {
            justify-content: flex-end;
        }
        .ba-stat-pill {
            font-family: var(--font-mono);
            font-size: 11px;
            padding: 5px 10px;
            border-radius: 6px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-hairline);
            color: var(--text-primary);
        }
        .ba-divider {
            position: absolute;
            top: 0;
            bottom: 0;
            left: 50%;
            width: 2px;
            background: #FF5500;
            box-shadow: 0 0 18px rgba(255, 85, 0, 0.9);
            z-index: 10;
            pointer-events: none;
        }
        .ba-handle {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #14171F;
            border: 2px solid #FF5500;
            box-shadow: 0 0 24px rgba(255, 85, 0, 0.65);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            font-family: var(--font-mono);
            font-size: 13px;
            font-weight: 800;
        }
        @media (max-width: 768px) {
            .ba-wrapper { height: 340px; }
            .ba-content { max-width: 85%; }
            .ba-layer { padding: 20px; }
        }
    </style>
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
            <span class="blueprint-hud-tag">CAD // TI-ROTOR &amp; CALIPER TELEMETRY</span>

            <!-- Animated Blueprint Drilled Brake Rotor & 6-Pot Caliper SVG -->
            <div class="blueprint-stage">
                <svg width="300" height="300" viewBox="0 0 300 300" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <radialGradient id="rotorGlow" cx="50%" cy="50%" r="50%">
                            <stop offset="0%" stop-color="#FF5500" stop-opacity="0.22"/>
                            <stop offset="100%" stop-color="#FF5500" stop-opacity="0"/>
                        </radialGradient>
                    </defs>
                    <circle cx="150" cy="150" r="135" fill="url(#rotorGlow)"/>
                    <!-- Outer Telemetry Ring -->
                    <g class="rotor-spin-rev">
                        <circle cx="150" cy="150" r="132" stroke="rgba(255,255,255,0.16)" stroke-width="1.5" stroke-dasharray="8 6"/>
                        <circle cx="150" cy="150" r="122" stroke="#FF5500" stroke-width="1" stroke-dasharray="40 18 6 18" opacity="0.75"/>
                    </g>
                    <!-- Spinning Drilled Carbon-Titanium Disc Rotor -->
                    <g class="rotor-spin-slow">
                        <circle cx="150" cy="150" r="106" fill="rgba(24,27,34,0.85)" stroke="rgba(255,255,255,0.35)" stroke-width="2.5"/>
                        <circle cx="150" cy="150" r="64" fill="#0D0F13" stroke="#FF5500" stroke-width="2"/>
                        <!-- Ventilated Rotor Slots & Cross-Drilled Holes -->
                        <g stroke="rgba(255,255,255,0.32)" stroke-width="2" stroke-linecap="round">
                            <line x1="150" y1="50" x2="162" y2="76"/>
                            <line x1="220" y1="80" x2="205" y2="102"/>
                            <line x1="250" y1="150" x2="224" y2="162"/>
                            <line x1="220" y1="220" x2="198" y2="205"/>
                            <line x1="150" y1="250" x2="138" y2="224"/>
                            <line x1="80" y1="220" x2="95" y2="198"/>
                            <line x1="50" y1="150" x2="76" y2="138"/>
                            <line x1="80" y1="80" x2="102" y2="95"/>
                        </g>
                        <!-- Center Bell Bobbins -->
                        <circle cx="150" cy="150" r="46" stroke="rgba(255,255,255,0.22)" stroke-width="1.5" stroke-dasharray="4 4"/>
                        <circle cx="150" cy="150" r="24" fill="#161920" stroke="#FF5500" stroke-width="2.5"/>
                    </g>
                    <!-- Fixed 6-Piston Monoblock Racing Caliper -->
                    <path d="M214 58 C248 86, 264 128, 258 172 L226 166 C230 132, 218 100, 192 78 Z" fill="rgba(255, 85, 0, 0.24)" stroke="#FF5500" stroke-width="2.5"/>
                    <circle cx="234" cy="102" r="5" fill="#FF5500"/>
                    <circle cx="242" cy="126" r="5" fill="#FF5500"/>
                    <circle cx="241" cy="150" r="5" fill="#FF5500"/>
                </svg>
            </div>

            <div class="bay-overlay" style="position:relative; z-index:3;">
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

    <!-- Interactive Before / After Diagnostic Comparison Slider -->
    <section class="ba-section">
        <div class="ba-header">
            <div>
                <span class="mono-tag">INTERACTIVE DYNO &amp; ENGINE COMPARISON</span>
                <h2>Geser untuk Lihat Hasil Kalibrasi BENGKELACONG</h2>
            </div>
            <span style="font-family:var(--font-mono); font-size:11.5px; color:var(--text-secondary);">&larr; DRAG SLIDER &rarr;</span>
        </div>

        <div class="ba-wrapper" id="ba-slider">
            <!-- AFTER LAYER -->
            <div class="ba-layer ba-after">
                <div class="ba-content">
                    <span class="ba-badge clean">AFTER // TI-GARAGE CALIBRATED</span>
                    <div class="ba-title">Ruang Bakar Bersih &amp; AFR Presisi</div>
                    <div class="ba-desc">Injector bersih, tekanan kompresi kembali padat, pembakaran sempurna, tarikan ringan dan konsumsi BBM jauh lebih efisien.</div>
                    <div class="ba-stats">
                        <span class="ba-stat-pill" style="border-color:rgba(16,185,129,0.4); color:#34D399;">AFR: 14.7 OPTIMAL</span>
                        <span class="ba-stat-pill">THROTTLE RESPONSE: +24%</span>
                        <span class="ba-stat-pill">ECU ERROR: 0 CODE</span>
                    </div>
                </div>
            </div>

            <!-- BEFORE LAYER -->
            <div class="ba-layer ba-before" id="ba-before-layer">
                <div class="ba-content">
                    <span class="ba-badge worn">BEFORE // CARBON DEPOSIT &amp; WORN</span>
                    <div class="ba-title">Kerak Karbon &amp; Tarikan Berat</div>
                    <div class="ba-desc">Penumpukan kerak di ruang bakar, throttle body kotor, oli jenuh, serta setelan sensor ECU tidak terbaca presisi.</div>
                    <div class="ba-stats">
                        <span class="ba-stat-pill" style="border-color:rgba(255,68,0,0.4); color:#FF6B35;">AFR: RICH / BOROS</span>
                        <span class="ba-stat-pill">VIBRATION: HIGH</span>
                        <span class="ba-stat-pill">TEMP: +14°C OVER</span>
                    </div>
                </div>
            </div>

            <div class="ba-divider" id="ba-divider">
                <div class="ba-handle">&harr;</div>
            </div>
        </div>
    </section>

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

    // Interactive Before / After Slider
    const baSlider = document.getElementById('ba-slider');
    const baBefore = document.getElementById('ba-before-layer');
    const baDivider = document.getElementById('ba-divider');
    let isDraggingBa = false;

    function updateSliderPos(clientX) {
        const rect = baSlider.getBoundingClientRect();
        let pct = ((clientX - rect.left) / rect.width) * 100;
        pct = Math.max(8, Math.min(92, pct));
        baBefore.style.clipPath = `inset(0 ${100 - pct}% 0 0)`;
        baDivider.style.left = `${pct}%`;
    }

    baSlider.addEventListener('mousedown', (e) => { isDraggingBa = true; updateSliderPos(e.clientX); });
    window.addEventListener('mouseup', () => { isDraggingBa = false; });
    window.addEventListener('mousemove', (e) => { if (isDraggingBa) updateSliderPos(e.clientX); });
    baSlider.addEventListener('touchstart', (e) => { isDraggingBa = true; updateSliderPos(e.touches[0].clientX); }, { passive: true });
    window.addEventListener('touchend', () => { isDraggingBa = false; });
    window.addEventListener('touchmove', (e) => { if (isDraggingBa) updateSliderPos(e.touches[0].clientX); }, { passive: true });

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
        card.addEventListener('mouseleave', () => { card.style.transform = ''; });
    });

    // Smooth Count-Up Animation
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
