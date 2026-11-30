<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BENGKELACONG — 2W & 4W Diagnostic Garage</title>
    <link rel="icon" type="image/png" sizes="128x128" href="favicon-ti.png?v=6">
    <link rel="stylesheet" href="assets/css/titanium.css?v=3">
    <style>
        .rpm-widget {
            margin-top: 24px;
            background: rgba(11, 12, 14, 0.78);
            border: 1px solid var(--border-specular);
            border-radius: var(--radius-lg);
            padding: 16px 20px;
            position: relative;
            overflow: hidden;
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }
        .rpm-widget.revving {
            border-color: var(--accent-orange);
            box-shadow: 0 0 28px rgba(255, 85, 0, 0.28);
        }
        .rpm-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 10px;
            font-family: var(--font-mono);
        }
        .rpm-title {
            font-size: 11px;
            color: var(--text-secondary);
            letter-spacing: 0.08em;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }
        .shift-led {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #2A2E39;
            transition: all 0.15s ease;
        }
        .rpm-widget.revving .shift-led {
            background: #FF3B00;
            box-shadow: 0 0 12px #FF3B00, 0 0 20px #FF8A00;
        }
        .rpm-readout {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-primary);
            transition: color 0.2s;
        }
        .rpm-widget.revving .rpm-readout {
            color: var(--accent-orange);
        }
        .rpm-bars {
            display: grid;
            grid-template-columns: repeat(24, 1fr);
            gap: 4px;
            height: 22px;
            align-items: end;
        }
        .rpm-seg {
            height: 100%;
            border-radius: 3px;
            background: rgba(255, 255, 255, 0.07);
            transition: background 0.08s ease, transform 0.08s ease, box-shadow 0.08s ease;
        }
        .rpm-seg.active-low {
            background: var(--accent-emerald);
            box-shadow: 0 0 8px rgba(16, 185, 129, 0.45);
        }
        .rpm-seg.active-mid {
            background: var(--accent-amber);
            box-shadow: 0 0 8px rgba(255, 138, 0, 0.5);
        }
        .rpm-seg.active-red {
            background: #FF3B00;
            box-shadow: 0 0 10px rgba(255, 59, 0, 0.75);
            transform: scaleY(1.08);
        }
        .rpm-scale {
            display: flex;
            justify-content: space-between;
            font-family: var(--font-mono);
            font-size: 10px;
            color: var(--text-muted);
            margin-top: 6px;
        }
        .rev-trigger-btn {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid var(--border-specular);
            color: var(--text-secondary);
            font-family: var(--font-mono);
            font-size: 10.5px;
            padding: 3px 9px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .rev-trigger-btn:hover, .rpm-widget.revving .rev-trigger-btn {
            background: rgba(255, 85, 0, 0.2);
            border-color: var(--accent-orange);
            color: #fff;
        }
        .mute-btn {
            background: rgba(16, 185, 129, 0.14);
            border: 1px solid rgba(16, 185, 129, 0.35);
            color: #34D399;
            font-family: var(--font-mono);
            font-size: 10.5px;
            padding: 3px 9px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .mute-btn.muted {
            background: rgba(255, 255, 255, 0.04);
            border-color: var(--border-hairline);
            color: var(--text-muted);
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
                    <a href="booking.php" class="btn-titanium-primary" id="cta-rev">Jadwalkan Servis Sekarang &rarr;</a>
                    <a href="check-status.php" class="btn-titanium-ghost">Cek Status Plat Nomor</a>
                </div>

                <!-- Interactive Digital Tachometer & RPM Gauge + Zero-Lag Engine Synth -->
                <div class="rpm-widget" id="rpm-widget">
                    <div class="rpm-top">
                        <div class="rpm-title">
                            <span class="shift-led"></span>
                            <span id="rpm-state">ECU ENGINE IDLE // READY</span>
                            <button type="button" class="rev-trigger-btn" id="btn-throttle">REV TEST ⚡</button>
                            <button type="button" class="mute-btn" id="btn-mute" title="Toggle Engine Sound">🔊 SFX: ON</button>
                        </div>
                        <div class="rpm-readout"><span id="rpm-num">1,150</span> <small style="font-size:11px; color:var(--text-secondary);">RPM</small></div>
                    </div>
                    <div class="rpm-bars" id="rpm-bars"></div>
                    <div class="rpm-scale">
                        <span>0</span><span>2K</span><span>4K</span><span>6K</span><span>8K</span><span>10K</span><span style="color:#FF3B00; font-weight:700;">12K REDLINE</span>
                    </div>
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

    // Interactive RPM Tachometer + Zero-Lag Web Audio Engine Exhaust Synth
    const barsContainer = document.getElementById('rpm-bars');
    const rpmNum = document.getElementById('rpm-num');
    const rpmState = document.getElementById('rpm-state');
    const rpmWidget = document.getElementById('rpm-widget');
    const ctaRev = document.getElementById('cta-rev');
    const btnThrottle = document.getElementById('btn-throttle');
    const btnMute = document.getElementById('btn-mute');
    const totalBars = 24;

    for (let i = 0; i < totalBars; i++) {
        const seg = document.createElement('div');
        seg.className = 'rpm-seg';
        barsContainer.appendChild(seg);
    }
    const segments = document.querySelectorAll('.rpm-seg');

    let currentRpm = 1150;
    let isRevving = false;
    let isMuted = false;

    // Web Audio API Engine Synth (0 KB asset, hardware-accelerated)
    let audioCtx = null;
    let oscPrimary = null;
    let oscSub = null;
    let exhaustFilter = null;
    let masterGain = null;

    function initEngineAudio() {
        if (audioCtx) {
            if (audioCtx.state === 'suspended') audioCtx.resume();
            return;
        }
        const AudioContext = window.AudioContext || window.webkitAudioContext;
        audioCtx = new AudioContext();

        oscPrimary = audioCtx.createOscillator();
        oscSub = audioCtx.createOscillator();
        exhaustFilter = audioCtx.createBiquadFilter();
        masterGain = audioCtx.createGain();

        oscPrimary.type = 'sawtooth';
        oscSub.type = 'triangle';
        oscPrimary.frequency.value = 38;
        oscSub.frequency.value = 19;

        exhaustFilter.type = 'lowpass';
        exhaustFilter.frequency.value = 160;
        exhaustFilter.Q.value = 4.5;

        masterGain.gain.value = 0.0;

        oscPrimary.connect(exhaustFilter);
        oscSub.connect(exhaustFilter);
        exhaustFilter.connect(masterGain);
        masterGain.connect(audioCtx.destination);

        oscPrimary.start();
        oscSub.start();
    }

    function updateEngineSound(rpm) {
        if (!audioCtx || !masterGain) return;
        const now = audioCtx.currentTime;
        if (isMuted || !isRevving) {
            masterGain.gain.setTargetAtTime(0.0, now, 0.08);
            return;
        }
        // Map 1,000 - 12,000 RPM to realistic 4-cylinder exhaust firing frequency
        const baseFreq = 32 + (rpm / 12000) * 165;
        oscPrimary.frequency.setTargetAtTime(baseFreq, now, 0.04);
        oscSub.frequency.setTargetAtTime(baseFreq * 0.5, now, 0.04);
        exhaustFilter.frequency.setTargetAtTime(180 + (rpm / 12000) * 950, now, 0.05);
        masterGain.gain.setTargetAtTime(0.09, now, 0.05);
    }

    btnMute.addEventListener('click', () => {
        isMuted = !isMuted;
        if (isMuted) {
            btnMute.textContent = '🔇 MUTED';
            btnMute.classList.add('muted');
        } else {
            btnMute.textContent = '🔊 SFX: ON';
            btnMute.classList.remove('muted');
            initEngineAudio();
        }
    });

    function renderRpm(val) {
        rpmNum.textContent = Math.round(val).toLocaleString('en-US');
        const activeCount = Math.min(totalBars, Math.max(1, Math.round((val / 12000) * totalBars)));
        segments.forEach((seg, idx) => {
            seg.className = 'rpm-seg';
            if (idx < activeCount) {
                if (idx >= 18) seg.classList.add('active-red');
                else if (idx >= 11) seg.classList.add('active-mid');
                else seg.classList.add('active-low');
            }
        });
    }

    setInterval(() => {
        const target = isRevving
            ? 11200 + (Math.random() * 650 - 250)
            : 1120 + (Math.random() * 140 - 70);
        currentRpm += (target - currentRpm) * 0.32;
        renderRpm(currentRpm);
        updateEngineSound(currentRpm);
    }, 65);

    function startRev() {
        if (!isMuted) initEngineAudio();
        isRevving = true;
        rpmWidget.classList.add('revving');
        rpmState.textContent = 'DYNO THROTTLE // PEAK POWER';
    }
    function stopRev() {
        isRevving = false;
        rpmWidget.classList.remove('revving');
        rpmState.textContent = 'ECU ENGINE IDLE // READY';
    }

    ctaRev.addEventListener('mouseenter', startRev);
    ctaRev.addEventListener('mouseleave', stopRev);
    btnThrottle.addEventListener('mouseenter', startRev);
    btnThrottle.addEventListener('mouseleave', stopRev);
    btnThrottle.addEventListener('click', () => {
        if (!isMuted) initEngineAudio();
        startRev();
        setTimeout(stopRev, 1600);
    });
</script>
</body>
</html>
