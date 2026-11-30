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
            box-shadow: 0 0 28px rgba(255, 85, 0, 0.28);
        }
        .rpm-widget.limiter-hit {
            border-color: #FF2A00;
            box-shadow: 0 0 38px rgba(255, 42, 0, 0.55);
        }
        .rpm-widget.flutter-flash {
            border-color: #38BDF8;
            box-shadow: 0 0 32px rgba(56, 189, 248, 0.42);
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
        .rpm-widget.flutter-flash .shift-led {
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

                <!-- Interactive Diesel Hard-Cut Rev Limiter + Turbo Stututu Synth -->
                <div class="rpm-widget" id="rpm-widget">
                    <div class="rpm-top">
                        <div class="rpm-title">
                            <span class="shift-led"></span>
                            <span id="rpm-state">DIESEL IDLE // 0.2 BAR</span>
                            <button type="button" class="rev-trigger-btn" id="btn-throttle">GAS MENTOK LIMITER ⚡</button>
                            <button type="button" class="mute-btn" id="btn-mute" title="Mute / Unmute Engine">🔊 AUDIO: ON</button>
                        </div>
                        <div class="rpm-readout">
                            <span id="rpm-num">850</span> <small style="font-size:11px; color:var(--text-secondary);">RPM</small>
                            <span style="color:var(--border-specular); margin:0 4px;">|</span>
                            <span id="boost-num" style="color:var(--accent-amber);">0.2</span> <small style="font-size:11px; color:var(--text-secondary);">BAR</small>
                        </div>
                    </div>
                    <div class="rpm-bars" id="rpm-bars"></div>
                    <div class="rpm-scale">
                        <span>0</span><span>1K</span><span>2K</span><span>3K</span><span>4K</span><span style="color:#FF3B00; font-weight:700;">4.8K HARD LIMITER</span>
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

    // Hard-Cut Rev Limiter (4,800 RPM Mentok) + Diesel Turbo + Stututu Synth
    const barsContainer = document.getElementById('rpm-bars');
    const rpmNum = document.getElementById('rpm-num');
    const boostNum = document.getElementById('boost-num');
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

    let currentRpm = 850;
    let currentBoost = 0.2;
    let isRevving = false;
    let isMuted = false;
    let spoolCharged = false;
    let limiterPhase = false;

    // Web Audio API Nodes
    let audioCtx = null;
    let oscDiesel = null;
    let oscSub = null;
    let clatterLfo = null;
    let clatterGain = null;
    let dieselFilter = null;
    let engineBaseGain = null;
    let turboOsc = null;
    let turboGain = null;
    let masterGain = null;
    let noiseBuffer = null;

    function initDieselAudio() {
        if (audioCtx) {
            if (audioCtx.state === 'suspended') audioCtx.resume();
            return;
        }
        const AudioContext = window.AudioContext || window.webkitAudioContext;
        audioCtx = new AudioContext();

        oscDiesel = audioCtx.createOscillator();
        oscSub = audioCtx.createOscillator();
        oscDiesel.type = 'sawtooth';
        oscSub.type = 'square';
        oscDiesel.frequency.value = 28;
        oscSub.frequency.value = 14;

        clatterLfo = audioCtx.createOscillator();
        clatterLfo.type = 'sawtooth';
        clatterLfo.frequency.value = 14.5;

        clatterGain = audioCtx.createGain();
        clatterGain.gain.value = 0.035;

        engineBaseGain = audioCtx.createGain();
        engineBaseGain.gain.value = 0.08;

        dieselFilter = audioCtx.createBiquadFilter();
        dieselFilter.type = 'lowpass';
        dieselFilter.frequency.value = 185;
        dieselFilter.Q.value = 4.0;

        turboOsc = audioCtx.createOscillator();
        turboOsc.type = 'sine';
        turboOsc.frequency.value = 1400;

        turboGain = audioCtx.createGain();
        turboGain.gain.value = 0.004;

        masterGain = audioCtx.createGain();
        masterGain.gain.value = isMuted ? 0.0 : 0.92;

        clatterLfo.connect(clatterGain);
        clatterGain.connect(engineBaseGain.gain);

        oscDiesel.connect(dieselFilter);
        oscSub.connect(dieselFilter);
        dieselFilter.connect(engineBaseGain);
        engineBaseGain.connect(masterGain);

        turboOsc.connect(turboGain);
        turboGain.connect(masterGain);

        masterGain.connect(audioCtx.destination);

        const bufferSize = audioCtx.sampleRate * 0.6;
        noiseBuffer = audioCtx.createBuffer(1, bufferSize, audioCtx.sampleRate);
        const data = noiseBuffer.getChannelData(0);
        for (let i = 0; i < bufferSize; i++) {
            data[i] = Math.random() * 2 - 1;
        }

        oscDiesel.start();
        oscSub.start();
        clatterLfo.start();
        turboOsc.start();
    }

    // Single sharp exhaust pop on each hard-cut limiter bounce
    function triggerLimiterBang() {
        if (isMuted || !audioCtx || !noiseBuffer) return;
        const now = audioCtx.currentTime;

        const noise = audioCtx.createBufferSource();
        noise.buffer = noiseBuffer;

        const filter = audioCtx.createBiquadFilter();
        filter.type = 'bandpass';
        filter.frequency.setValueAtTime(420 + Math.random() * 250, now);
        filter.Q.value = 1.6;

        const gain = audioCtx.createGain();
        gain.gain.setValueAtTime(0.001, now);
        gain.gain.exponentialRampToValueAtTime(0.24, now + 0.008);
        gain.gain.exponentialRampToValueAtTime(0.001, now + 0.065);

        noise.connect(filter);
        filter.connect(gain);
        gain.connect(masterGain);

        noise.start(now);
        noise.stop(now + 0.07);
    }

    // Turbo Compressor Surge ("STU-TU-TU-TU") when releasing throttle
    function triggerTurboStututu() {
        if (isMuted || !audioCtx || !noiseBuffer) return;
        const now = audioCtx.currentTime;
        const pulses = [
            { t: 0.03, dur: 0.085, freq: 3150, amp: 0.17 },
            { t: 0.13, dur: 0.085, freq: 2780, amp: 0.14 },
            { t: 0.23, dur: 0.090, freq: 2420, amp: 0.11 },
            { t: 0.34, dur: 0.095, freq: 2050, amp: 0.08 },
            { t: 0.46, dur: 0.105, freq: 1750, amp: 0.05 }
        ];

        pulses.forEach((p, index) => {
            const st = now + p.t;
            const chopOsc = audioCtx.createOscillator();
            chopOsc.type = 'triangle';
            chopOsc.frequency.setValueAtTime(p.freq, st);
            chopOsc.frequency.exponentialRampToValueAtTime(p.freq * 0.72, st + p.dur);

            const chopGain = audioCtx.createGain();
            chopGain.gain.setValueAtTime(0.001, st);
            chopGain.gain.exponentialRampToValueAtTime(p.amp, st + 0.015);
            chopGain.gain.exponentialRampToValueAtTime(0.001, st + p.dur);

            const airNoise = audioCtx.createBufferSource();
            airNoise.buffer = noiseBuffer;

            const airFilter = audioCtx.createBiquadFilter();
            airFilter.type = 'bandpass';
            airFilter.frequency.setValueAtTime(p.freq * 0.9, st);
            airFilter.Q.value = 3.2;

            const airGain = audioCtx.createGain();
            airGain.gain.setValueAtTime(0.001, st);
            airGain.gain.exponentialRampToValueAtTime(p.amp * 0.85, st + 0.015);
            airGain.gain.exponentialRampToValueAtTime(0.001, st + p.dur);

            chopOsc.connect(chopGain);
            chopGain.connect(masterGain);
            airNoise.connect(airFilter);
            airFilter.connect(airGain);
            airGain.connect(masterGain);

            chopOsc.start(st);
            chopOsc.stop(st + p.dur + 0.01);
            airNoise.start(st);
            airNoise.stop(st + p.dur + 0.01);

            setTimeout(() => {
                rpmWidget.classList.add('flutter-flash');
                rpmState.textContent = 'TURBO FLUTTER // STU-TU-TU!';
                setTimeout(() => {
                    rpmWidget.classList.remove('flutter-flash');
                    if (index === pulses.length - 1 && !isRevving) {
                        rpmState.textContent = 'DIESEL IDLE // 0.2 BAR';
                    }
                }, 70);
            }, p.t * 1000);
        });
    }

    function updateDieselSound(rpm, boost, hittingLimiter) {
        if (!audioCtx || !masterGain) return;
        const now = audioCtx.currentTime;
        if (isMuted) {
            masterGain.gain.setTargetAtTime(0.0, now, 0.04);
            return;
        }
        masterGain.gain.setTargetAtTime(0.92, now, 0.04);

        const norm = Math.min(1, Math.max(0, (rpm - 800) / 4000));
        const baseFreq = 26 + norm * 84;
        oscDiesel.frequency.setTargetAtTime(baseFreq, now, 0.025);
        oscSub.frequency.setTargetAtTime(baseFreq * 0.5, now, 0.025);
        dieselFilter.frequency.setTargetAtTime(175 + norm * 680, now, 0.03);
        clatterLfo.frequency.setTargetAtTime(14 + norm * 44, now, 0.03);

        // Hard-cut fuel-cut stutter when pinned against the 4,800 RPM limiter
        if (hittingLimiter) {
            engineBaseGain.gain.setTargetAtTime(limiterPhase ? 0.14 : 0.012, now, 0.01);
        } else {
            engineBaseGain.gain.setTargetAtTime(0.08, now, 0.03);
        }

        const whistleFreq = 1350 + (boost / 2.6) * 3000;
        const whistleVol = isRevving ? (0.014 + (boost / 2.6) * 0.068) : 0.003;
        turboOsc.frequency.setTargetAtTime(whistleFreq, now, 0.04);
        turboGain.gain.setTargetAtTime(whistleVol, now, 0.05);
    }

    ['pointerdown', 'keydown'].forEach(evt => {
        window.addEventListener(evt, () => {
            if (!isMuted) initDieselAudio();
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
            initDieselAudio();
        }
    });

    function renderGauges(rpmVal, boostVal) {
        rpmNum.textContent = Math.round(rpmVal).toLocaleString('en-US');
        boostNum.textContent = boostVal.toFixed(1);
        const activeCount = Math.min(totalBars, Math.max(1, Math.round((rpmVal / 4800) * totalBars)));
        segments.forEach((seg, idx) => {
            seg.className = 'rpm-seg';
            if (idx < activeCount) {
                if (idx >= 18) seg.classList.add('active-red');
                else if (idx >= 11) seg.classList.add('active-mid');
                else seg.classList.add('active-low');
            }
        });
    }

    // Fast 45ms loop so hard-cut limiter bounces crisply like a real ECU rev limiter
    setInterval(() => {
        let hittingLimiter = false;
        if (isRevving) {
            if (currentRpm < 4580) {
                // Fast climb up to redline
                currentRpm += (4850 - currentRpm) * 0.36;
            } else {
                // Hard-cut bounce between 4,620 and 4,800 RPM!
                hittingLimiter = true;
                limiterPhase = !limiterPhase;
                currentRpm = limiterPhase ? 4800 : 4610;
                rpmWidget.classList.toggle('limiter-hit', limiterPhase);
                rpmState.textContent = 'ECU REV LIMITER // 4,800 CUT!';
                if (limiterPhase) triggerLimiterBang();
            }
        } else {
            rpmWidget.classList.remove('limiter-hit');
            const idleTarget = 850 + (Math.random() * 50 - 25);
            currentRpm += (idleTarget - currentRpm) * 0.24;
        }

        const targetBoost = isRevving ? 2.6 : 0.2;
        currentBoost += (targetBoost - currentBoost) * 0.25;
        if (currentBoost > 1.5) spoolCharged = true;

        renderGauges(currentRpm, currentBoost);
        updateDieselSound(currentRpm, currentBoost, hittingLimiter);
    }, 45);

    function startRev() {
        if (!isMuted) initDieselAudio();
        isRevving = true;
        rpmWidget.classList.add('revving');
        rpmState.textContent = 'FULL THROTTLE // SPOOLING...';
    }

    function stopRev() {
        if (isRevving && spoolCharged) {
            triggerTurboStututu();
            spoolCharged = false;
        }
        isRevving = false;
        rpmWidget.classList.remove('revving', 'limiter-hit');
        rpmState.textContent = 'DIESEL IDLE // 0.2 BAR';
    }

    ctaRev.addEventListener('mouseenter', startRev);
    ctaRev.addEventListener('mouseleave', stopRev);
    btnThrottle.addEventListener('mouseenter', startRev);
    btnThrottle.addEventListener('mouseleave', stopRev);
    btnThrottle.addEventListener('click', (e) => {
        e.stopPropagation();
        if (!isMuted) initDieselAudio();
        startRev();
        // Hold against the hard limiter for ~1.6s, then lift off for stututu!
        setTimeout(stopRev, 1650);
    });
</script>
</body>
</html>
