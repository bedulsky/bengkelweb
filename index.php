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
        .rpm-widget.backfire-flash {
            border-color: #38BDF8;
            box-shadow: 0 0 34px rgba(56, 189, 248, 0.45);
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
            background: var(--accent-emerald);
            box-shadow: 0 0 8px rgba(16, 185, 129, 0.6);
            transition: all 0.12s ease;
        }
        .rpm-widget.revving .shift-led {
            background: #FF3B00;
            box-shadow: 0 0 12px #FF3B00, 0 0 20px #FF8A00;
        }
        .rpm-widget.backfire-flash .shift-led {
            background: #38BDF8;
            box-shadow: 0 0 16px #38BDF8, 0 0 26px #FFFFFF;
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

                <!-- Interactive Rotary Tachometer + Backfire Synth -->
                <div class="rpm-widget" id="rpm-widget">
                    <div class="rpm-top">
                        <div class="rpm-title">
                            <span class="shift-led"></span>
                            <span id="rpm-state">ROTARY IDLE // BRAP-BRAP</span>
                            <button type="button" class="rev-trigger-btn" id="btn-throttle">REV + BACKFIRE ⚡</button>
                            <button type="button" class="mute-btn" id="btn-mute" title="Mute / Unmute Engine">🔊 AUDIO: ON</button>
                        </div>
                        <div class="rpm-readout"><span id="rpm-num">1,250</span> <small style="font-size:11px; color:var(--text-secondary);">RPM</small></div>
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

    // Interactive Rotary Tachometer + Bridgeport Idle + Backfire Pops & Bangs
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

    let currentRpm = 1250;
    let isRevving = false;
    let isMuted = false;
    let peakReached = false;

    // Web Audio API Rotary & Backfire Engine
    let audioCtx = null;
    let oscRotor1 = null;
    let oscRotor2 = null;
    let brapLfo = null;
    let brapGain = null;
    let exhaustFilter = null;
    let masterGain = null;
    let noiseBuffer = null;

    function initRotaryAudio() {
        if (audioCtx) {
            if (audioCtx.state === 'suspended') audioCtx.resume();
            return;
        }
        const AudioContext = window.AudioContext || window.webkitAudioContext;
        audioCtx = new AudioContext();

        // Twin-rotor sawtooth oscillators
        oscRotor1 = audioCtx.createOscillator();
        oscRotor2 = audioCtx.createOscillator();
        oscRotor1.type = 'sawtooth';
        oscRotor2.type = 'sawtooth';
        oscRotor1.frequency.value = 42;
        oscRotor2.frequency.value = 42.8;

        // Bridgeport "brap-brap-brap" LFO modulation
        brapLfo = audioCtx.createOscillator();
        brapLfo.type = 'sine';
        brapLfo.frequency.value = 6.8; // Characteristic rotary lumpiness

        brapGain = audioCtx.createGain();
        brapGain.gain.value = 0.045;

        const engineBaseGain = audioCtx.createGain();
        engineBaseGain.gain.value = 0.06;

        exhaustFilter = audioCtx.createBiquadFilter();
        exhaustFilter.type = 'lowpass';
        exhaustFilter.frequency.value = 210;
        exhaustFilter.Q.value = 5.2;

        masterGain = audioCtx.createGain();
        masterGain.gain.value = isMuted ? 0.0 : 0.85;

        // Connect LFO to modulate engine amplitude for rotary brap-brap idle
        brapLfo.connect(brapGain);
        brapGain.connect(engineBaseGain.gain);

        oscRotor1.connect(exhaustFilter);
        oscRotor2.connect(exhaustFilter);
        exhaustFilter.connect(engineBaseGain);
        engineBaseGain.connect(masterGain);
        masterGain.connect(audioCtx.destination);

        // Pre-generate white noise buffer for exhaust backfire pops
        const bufferSize = audioCtx.sampleRate * 0.4;
        noiseBuffer = audioCtx.createBuffer(1, bufferSize, audioCtx.sampleRate);
        const data = noiseBuffer.getChannelData(0);
        for (let i = 0; i < bufferSize; i++) {
            data[i] = Math.random() * 2 - 1;
        }

        oscRotor1.start();
        oscRotor2.start();
        brapLfo.start();
    }

    // Trigger realistic exhaust backfire pop + blue flame flash
    function triggerBackfirePop(delaySec = 0, intensity = 1.0) {
        if (isMuted || !audioCtx || !noiseBuffer) return;
        const startTime = audioCtx.currentTime + delaySec;

        // Noise crackle burst
        const noise = audioCtx.createBufferSource();
        noise.buffer = noiseBuffer;

        const popFilter = audioCtx.createBiquadFilter();
        popFilter.type = 'bandpass';
        popFilter.frequency.setValueAtTime(520 + Math.random() * 320, startTime);
        popFilter.Q.value = 1.4;

        const popGain = audioCtx.createGain();
        popGain.gain.setValueAtTime(0.001, startTime);
        popGain.gain.exponentialRampToValueAtTime(0.32 * intensity, startTime + 0.012);
        popGain.gain.exponentialRampToValueAtTime(0.001, startTime + 0.16);

        // Low-end exhaust thump
        const thumpOsc = audioCtx.createOscillator();
        thumpOsc.type = 'triangle';
        thumpOsc.frequency.setValueAtTime(125, startTime);
        thumpOsc.frequency.exponentialRampToValueAtTime(34, startTime + 0.14);

        const thumpGain = audioCtx.createGain();
        thumpGain.gain.setValueAtTime(0.28 * intensity, startTime);
        thumpGain.gain.exponentialRampToValueAtTime(0.001, startTime + 0.15);

        noise.connect(popFilter);
        popFilter.connect(popGain);
        popGain.connect(masterGain);

        thumpOsc.connect(thumpGain);
        thumpGain.connect(masterGain);

        noise.start(startTime);
        noise.stop(startTime + 0.18);
        thumpOsc.start(startTime);
        thumpOsc.stop(startTime + 0.16);

        // Visual flash on RPM widget synced with backfire
        setTimeout(() => {
            rpmWidget.classList.add('backfire-flash');
            rpmState.textContent = 'EXHAUST BACKFIRE // POP!';
            setTimeout(() => {
                rpmWidget.classList.remove('backfire-flash');
                if (!isRevving) rpmState.textContent = 'ROTARY IDLE // BRAP-BRAP';
            }, 130);
        }, delaySec * 1000);
    }

    function updateRotarySound(rpm) {
        if (!audioCtx || !masterGain) return;
        const now = audioCtx.currentTime;
        if (isMuted) {
            masterGain.gain.setTargetAtTime(0.0, now, 0.05);
            return;
        }
        masterGain.gain.setTargetAtTime(0.9, now, 0.05);

        // Rotary pitch scales cleanly from lumpy idle to screaming 12K redline
        const baseFreq = 36 + (rpm / 12000) * 210;
        oscRotor1.frequency.setTargetAtTime(baseFreq, now, 0.035);
        oscRotor2.frequency.setTargetAtTime(baseFreq * 1.018, now, 0.035);
        exhaustFilter.frequency.setTargetAtTime(200 + (rpm / 12000) * 1450, now, 0.04);

        // Strong "brap-brap" pulse at idle, smooth scream at high RPM
        const lfoDepth = rpm < 2400 ? 0.048 : 0.006;
        const lfoSpeed = rpm < 2400 ? 6.8 + (Math.random() * 0.6 - 0.3) : 24;
        brapGain.gain.setTargetAtTime(lfoDepth, now, 0.06);
        brapLfo.frequency.setTargetAtTime(lfoSpeed, now, 0.06);
    }

    // Auto-start rotary idle on first user interaction anywhere on the page
    ['pointerdown', 'keydown'].forEach(evt => {
        window.addEventListener(evt, () => {
            if (!isMuted) initRotaryAudio();
        }, { once: true });
    });

    btnMute.addEventListener('click', (e) => {
        e.stopPropagation();
        isMuted = !isMuted;
        if (isMuted) {
            btnMute.textContent = '🔇 MUTED';
            btnMute.classList.add('muted');
        } else {
            btnMute.textContent = '🔊 AUDIO: ON';
            btnMute.classList.remove('muted');
            initRotaryAudio();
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
        // Idle lopes rhythmically between 1,100 and 1,450 RPM like a ported rotary
        const idlePulse = 1260 + Math.sin(Date.now() / 110) * 170;
        const target = isRevving
            ? 11400 + (Math.random() * 600 - 200)
            : idlePulse;
        currentRpm += (target - currentRpm) * 0.34;
        if (currentRpm > 7500) peakReached = true;
        renderRpm(currentRpm);
        updateRotarySound(currentRpm);
    }, 60);

    function startRev() {
        if (!isMuted) initRotaryAudio();
        isRevving = true;
        rpmWidget.classList.add('revving');
        rpmState.textContent = 'ROTARY SCREAM // 11.5K RPM';
    }

    function stopRev() {
        if (isRevving && peakReached) {
            // Fire sequential exhaust backfire pops on throttle lift-off!
            triggerBackfirePop(0.06, 1.0);
            triggerBackfirePop(0.24, 0.85);
            if (Math.random() > 0.35) triggerBackfirePop(0.44, 0.65);
            peakReached = false;
        }
        isRevving = false;
        rpmWidget.classList.remove('revving');
        rpmState.textContent = 'ROTARY IDLE // BRAP-BRAP';
    }

    ctaRev.addEventListener('mouseenter', startRev);
    ctaRev.addEventListener('mouseleave', stopRev);
    btnThrottle.addEventListener('mouseenter', startRev);
    btnThrottle.addEventListener('mouseleave', stopRev);
    btnThrottle.addEventListener('click', (e) => {
        e.stopPropagation();
        if (!isMuted) initRotaryAudio();
        startRev();
        setTimeout(stopRev, 1300);
    });
</script>
</body>
</html>
