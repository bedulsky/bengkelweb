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
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .rpm-widget.revving {
            border-color: var(--accent-orange);
            box-shadow: 0 0 28px rgba(255, 85, 0, 0.3);
        }
        .rpm-widget.limiter-hit {
            border-color: #FF2A00;
            box-shadow: 0 0 38px rgba(255, 42, 0, 0.6);
        }
        .rpm-widget.backfire-flash {
            border-color: #38BDF8;
            box-shadow: 0 0 34px rgba(56, 189, 248, 0.48);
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
            transition: all 0.08s ease;
        }
        .rpm-widget.revving .shift-led {
            background: #FF6B00;
            box-shadow: 0 0 12px #FF6B00;
        }
        .rpm-widget.limiter-hit .shift-led {
            background: #FF1E00;
            box-shadow: 0 0 18px #FF1E00, 0 0 28px #FFFFFF;
            transform: scale(1.35);
        }
        .rpm-widget.backfire-flash .shift-led {
            background: #38BDF8;
            box-shadow: 0 0 16px #38BDF8, 0 0 24px #FFFFFF;
        }
        .rpm-readout {
            font-size: 17px;
            font-weight: 700;
            color: var(--text-primary);
            transition: color 0.15s;
        }
        .rpm-widget.revving .rpm-readout,
        .rpm-widget.limiter-hit .rpm-readout {
            color: #FF3B00;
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
            transition: background 0.06s ease, transform 0.06s ease, box-shadow 0.06s ease;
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
            box-shadow: 0 0 12px rgba(255, 59, 0, 0.85);
            transform: scaleY(1.1);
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

                <!-- Inline-4 Superbike 16,000 RPM Screamer + Titanium Exhaust Backfire -->
                <div class="rpm-widget" id="rpm-widget">
                    <div class="rpm-top">
                        <div class="rpm-title">
                            <span class="shift-led"></span>
                            <span id="rpm-state">INLINE-4 IDLE // TITANIUM EXHAUST</span>
                            <button type="button" class="rev-trigger-btn" id="btn-throttle">16K SCREAMER + BACKFIRE ⚡</button>
                            <button type="button" class="mute-btn" id="btn-mute" title="Mute / Unmute Engine">🔊 AUDIO: ON</button>
                        </div>
                        <div class="rpm-readout">
                            <span id="rpm-num">1,650</span> <small style="font-size:11px; color:var(--text-secondary);">RPM</small>
                        </div>
                    </div>
                    <div class="rpm-bars" id="rpm-bars"></div>
                    <div class="rpm-scale">
                        <span>0</span><span>4K</span><span>8K</span><span>12K</span><span>14K</span><span style="color:#FF3B00; font-weight:700;">16K REDLINE CUT</span>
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

    // Inline-4 Superbike (16,000 RPM) Harmonic Engine + Titanium Exhaust Waveshaper + Backfire Synth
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

    let currentRpm = 1650;
    let isRevving = false;
    let isMuted = false;
    let highRpmReached = false;
    let limiterPhase = false;

    // Web Audio API Multi-Harmonic Inline-4 Engine
    let audioCtx = null;
    let oscCrank = null;
    let oscFiring = null;
    let oscHarmonic = null;
    let camLfo = null;
    let camGain = null;
    let exhaustShaper = null;
    let pipeFilter = null;
    let engineGain = null;
    let masterGain = null;
    let noiseBuffer = null;

    function makeExhaustDistortionCurve(amount) {
        const nSamples = 44100;
        const curve = new Float32Array(nSamples);
        const deg = Math.PI / 180;
        for (let i = 0; i < nSamples; ++i) {
            const x = (i * 2) / nSamples - 1;
            curve[i] = ((3 + amount) * x * 20 * deg) / (Math.PI + amount * Math.abs(x));
        }
        return curve;
    }

    function initInline4Audio() {
        if (audioCtx) {
            if (audioCtx.state === 'suspended') audioCtx.resume();
            return;
        }
        const AudioContext = window.AudioContext || window.webkitAudioContext;
        audioCtx = new AudioContext();

        // 4-cylinder firing harmonics (crank fundamental, 2x firing order, 4x exhaust header scream)
        oscCrank = audioCtx.createOscillator();
        oscFiring = audioCtx.createOscillator();
        oscHarmonic = audioCtx.createOscillator();

        oscCrank.type = 'sawtooth';
        oscFiring.type = 'sawtooth';
        oscHarmonic.type = 'triangle';

        oscCrank.frequency.value = 55;
        oscFiring.frequency.value = 110;
        oscHarmonic.frequency.value = 220;

        // Racing camshaft lope at idle
        camLfo = audioCtx.createOscillator();
        camLfo.type = 'sine';
        camLfo.frequency.value = 11.5;

        camGain = audioCtx.createGain();
        camGain.gain.value = 0.025;

        const g1 = audioCtx.createGain();
        const g2 = audioCtx.createGain();
        const g3 = audioCtx.createGain();
        g1.gain.value = 0.45;
        g2.gain.value = 0.65;
        g3.gain.value = 0.30;

        // Titanium slip-on muffler resonance & rasp
        exhaustShaper = audioCtx.createWaveShaper();
        exhaustShaper.curve = makeExhaustDistortionCurve(45);
        exhaustShaper.oversample = '4x';

        pipeFilter = audioCtx.createBiquadFilter();
        pipeFilter.type = 'bandpass';
        pipeFilter.frequency.value = 320;
        pipeFilter.Q.value = 1.1;

        engineGain = audioCtx.createGain();
        engineGain.gain.value = 0.075;

        masterGain = audioCtx.createGain();
        masterGain.gain.value = isMuted ? 0.0 : 0.9;

        camLfo.connect(camGain);
        camGain.connect(engineGain.gain);

        oscCrank.connect(g1);
        oscFiring.connect(g2);
        oscHarmonic.connect(g3);

        g1.connect(exhaustShaper);
        g2.connect(exhaustShaper);
        g3.connect(exhaustShaper);

        exhaustShaper.connect(pipeFilter);
        pipeFilter.connect(engineGain);
        engineGain.connect(masterGain);
        masterGain.connect(audioCtx.destination);

        const bufferSize = audioCtx.sampleRate * 0.5;
        noiseBuffer = audioCtx.createBuffer(1, bufferSize, audioCtx.sampleRate);
        const data = noiseBuffer.getChannelData(0);
        for (let i = 0; i < bufferSize; i++) {
            data[i] = Math.random() * 2 - 1;
        }

        oscCrank.start();
        oscFiring.start();
        oscHarmonic.start();
        camLfo.start();
    }

    // Sharp exhaust backfire pop (limiter cut & deceleration overrun)
    function triggerExhaustPop(delaySec = 0, power = 1.0, isDecel = false) {
        if (isMuted || !audioCtx || !noiseBuffer) return;
        const st = audioCtx.currentTime + delaySec;

        const noise = audioCtx.createBufferSource();
        noise.buffer = noiseBuffer;

        const popFilter = audioCtx.createBiquadFilter();
        popFilter.type = 'bandpass';
        popFilter.frequency.setValueAtTime(580 + Math.random() * 380, st);
        popFilter.Q.value = 1.3;

        const popGain = audioCtx.createGain();
        popGain.gain.setValueAtTime(0.001, st);
        popGain.gain.exponentialRampToValueAtTime(0.32 * power, st + 0.01);
        popGain.gain.exponentialRampToValueAtTime(0.001, st + (isDecel ? 0.14 : 0.075));

        const subThump = audioCtx.createOscillator();
        subThump.type = 'triangle';
        subThump.frequency.setValueAtTime(145, st);
        subThump.frequency.exponentialRampToValueAtTime(38, st + 0.12);

        const thumpGain = audioCtx.createGain();
        thumpGain.gain.setValueAtTime(0.25 * power, st);
        thumpGain.gain.exponentialRampToValueAtTime(0.001, st + 0.13);

        noise.connect(popFilter);
        popFilter.connect(popGain);
        popGain.connect(masterGain);

        subThump.connect(thumpGain);
        thumpGain.connect(masterGain);

        noise.start(st);
        noise.stop(st + 0.16);
        subThump.start(st);
        subThump.stop(st + 0.14);

        if (isDecel) {
            setTimeout(() => {
                rpmWidget.classList.add('backfire-flash');
                rpmState.textContent = 'OVERRUN BACKFIRE // POP-BANG!';
                setTimeout(() => {
                    rpmWidget.classList.remove('backfire-flash');
                    if (!isRevving) rpmState.textContent = 'INLINE-4 IDLE // TITANIUM EXHAUST';
                }, 110);
            }, delaySec * 1000);
        }
    }

    function updateInline4Sound(rpm, hittingLimiter) {
        if (!audioCtx || !masterGain) return;
        const now = audioCtx.currentTime;
        if (isMuted) {
            masterGain.gain.setTargetAtTime(0.0, now, 0.04);
            return;
        }
        masterGain.gain.setTargetAtTime(0.92, now, 0.04);

        // True 4-cylinder firing frequency: (RPM / 60) * 2 firings per rev
        const crankHz = Math.max(25, rpm / 60);
        const firingHz = crankHz * 2;
        const harmonicHz = crankHz * 4;

        oscCrank.frequency.setTargetAtTime(crankHz, now, 0.02);
        oscFiring.frequency.setTargetAtTime(firingHz, now, 0.02);
        oscHarmonic.frequency.setTargetAtTime(harmonicHz, now, 0.02);

        // Open up exhaust pipe resonance as RPM climbs toward 16,000 RPM scream
        const norm = Math.min(1, Math.max(0, (rpm - 1500) / 14500));
        pipeFilter.frequency.setTargetAtTime(260 + norm * 1650, now, 0.03);

        // Lumpy cam lope only at idle
        camGain.gain.setTargetAtTime(rpm < 2800 ? 0.025 : 0.002, now, 0.05);

        // Hard ignition cut at 16,000 RPM limiter
        if (hittingLimiter) {
            engineGain.gain.setTargetAtTime(limiterPhase ? 0.13 : 0.01, now, 0.008);
        } else {
            engineGain.gain.setTargetAtTime(0.075 + norm * 0.045, now, 0.025);
        }
    }

    ['pointerdown', 'keydown'].forEach(evt => {
        window.addEventListener(evt, () => {
            if (!isMuted) initInline4Audio();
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
            initInline4Audio();
        }
    });

    function renderRpm(val) {
        rpmNum.textContent = Math.round(val).toLocaleString('en-US');
        const activeCount = Math.min(totalBars, Math.max(1, Math.round((val / 16000) * totalBars)));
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
        let hittingLimiter = false;
        if (isRevving) {
            if (currentRpm < 15450) {
                currentRpm += (16200 - currentRpm) * 0.34;
            } else {
                hittingLimiter = true;
                limiterPhase = !limiterPhase;
                currentRpm = limiterPhase ? 16000 : 15380;
                rpmWidget.classList.toggle('limiter-hit', limiterPhase);
                rpmState.textContent = '16K REDLINE // IGNITION CUT!';
                if (limiterPhase) triggerExhaustPop(0, 0.8, false);
            }
        } else {
            rpmWidget.classList.remove('limiter-hit');
            const idleTarget = 1650 + Math.sin(Date.now() / 85) * 90;
            currentRpm += (idleTarget - currentRpm) * 0.25;
        }

        if (currentRpm > 10500) highRpmReached = true;
        renderRpm(currentRpm);
        updateInline4Sound(currentRpm, hittingLimiter);
    }, 45);

    function startRev() {
        if (!isMuted) initInline4Audio();
        isRevving = true;
        rpmWidget.classList.add('revving');
        rpmState.textContent = 'INLINE-4 SCREAM // FULL THROTTLE';
    }

    function stopRev() {
        if (isRevving && highRpmReached) {
            // Sequential overrun backfire pops & bangs upon throttle lift-off!
            triggerExhaustPop(0.05, 1.0, true);
            triggerExhaustPop(0.21, 0.85, true);
            triggerExhaustPop(0.39, 0.65, true);
            highRpmReached = false;
        }
        isRevving = false;
        rpmWidget.classList.remove('revving', 'limiter-hit');
        rpmState.textContent = 'INLINE-4 IDLE // TITANIUM EXHAUST';
    }

    ctaRev.addEventListener('mouseenter', startRev);
    ctaRev.addEventListener('mouseleave', stopRev);
    btnThrottle.addEventListener('mouseenter', startRev);
    btnThrottle.addEventListener('mouseleave', stopRev);
    btnThrottle.addEventListener('click', (e) => {
        e.stopPropagation();
        if (!isMuted) initInline4Audio();
        startRev();
        setTimeout(stopRev, 1550);
    });
</script>
</body>
</html>
