<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_user']) && !isset($_SESSION['nama']) && !isset($_SESSION['role'])) {
    header("Location: admin_login.php");
    exit;
}

// Proses Update Status & Simpan ke riwayat_pengerjaan
if (isset($_POST['update_status'])) {
    $id_transaksi = (int) $_POST['id_transaksi'];
    $status_baru  = mysqli_real_escape_string($conn, $_POST['status']);

    mysqli_query($conn, "UPDATE transaksi SET status = '$status_baru' WHERE id_transaksi = $id_transaksi");

    if (strtolower($status_baru) === 'selesai') {
        $cek = mysqli_query($conn, "SELECT id_riwayat FROM riwayat_pengerjaan WHERE id_transaksi = $id_transaksi LIMIT 1");
        if ($cek && mysqli_num_rows($cek) === 0) {
            $q_detail = mysqli_query($conn, "
                SELECT t.*, l.nama_layanan, l.harga 
                FROM transaksi t 
                LEFT JOIN layanan l ON t.id_layanan = l.id_layanan 
                WHERE t.id_transaksi = $id_transaksi LIMIT 1
            ");
            if ($q_detail && $d = mysqli_fetch_assoc($q_detail)) {
                $nama   = mysqli_real_escape_string($conn, $d['nama_pelanggan'] ?? $d['nama'] ?? 'Pelanggan');
                $telp   = mysqli_real_escape_string($conn, $d['telepon'] ?? $d['no_hp'] ?? '-');
                $merek  = mysqli_real_escape_string($conn, $d['merek_kendaraan'] ?? $d['kendaraan'] ?? '-');
                $plat   = mysqli_real_escape_string($conn, $d['plat_nomor'] ?? '-');
                $lay    = mysqli_real_escape_string($conn, $d['nama_layanan'] ?? 'Servis Umum');
                $harga  = (float) ($d['harga'] ?? 0);
                $total  = (float) ($d['total_biaya'] ?? $harga);
                $tgl    = !empty($d['tanggal_booking']) ? "'" . mysqli_real_escape_string($conn, $d['tanggal_booking']) . "'" : "NULL";

                mysqli_query($conn, "
                    INSERT INTO riwayat_pengerjaan 
                    (id_transaksi, nama_pelanggan, telepon, merek_kendaraan, plat_nomor, nama_layanan, harga, total_biaya, tanggal_booking)
                    VALUES ($id_transaksi, '$nama', '$telp', '$merek', '$plat', '$lay', $harga, $total, $tgl)
                ");
            }
        }
    }
    header("Location: admin_dashboard.php?updated=1");
    exit;
}

// Hapus Transaksi
if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM transaksi WHERE id_transaksi = $id_hapus");
    header("Location: admin_dashboard.php?deleted=1");
    exit;
}

// Ambil seluruh data transaksi
$transaksi_list = [];
$q_all = mysqli_query($conn, "
    SELECT t.*, l.nama_layanan, l.harga 
    FROM transaksi t 
    LEFT JOIN layanan l ON t.id_layanan = l.id_layanan 
    ORDER BY t.id_transaksi DESC
");
if ($q_all) {
    while ($r = mysqli_fetch_assoc($q_all)) {
        $transaksi_list[] = $r;
    }
}

// Hitung Statistik KPI & Unit di Bay
$cnt_menunggu = 0;
$cnt_proses   = 0;
$cnt_selesai  = 0;
$total_omzet  = 0;
$bay_units    = [];

foreach ($transaksi_list as $item) {
    $st = strtolower(trim($item['status'] ?? 'menunggu'));
    $biaya = (float) ($item['total_biaya'] ?? $item['harga'] ?? 0);
    if ($st === 'selesai') {
        $cnt_selesai++;
        $total_omzet += $biaya;
    } elseif ($st === 'dikerjakan' || $st === 'proses') {
        $cnt_proses++;
        if (count($bay_units) < 3) {
            $bay_units[] = $item;
        }
    } else {
        $cnt_menunggu++;
    }
}

// Ambil Riwayat Pengerjaan dari tabel riwayat_pengerjaan
$riwayat_list = [];
$q_riw = mysqli_query($conn, "SELECT * FROM riwayat_pengerjaan ORDER BY id_riwayat DESC");
if ($q_riw) {
    while ($rw = mysqli_fetch_assoc($q_riw)) {
        $riwayat_list[] = $rw;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CONTROL ROOM // BENGKELACONG</title>
    <link rel="icon" type="image/png" sizes="128x128" href="favicon-ti.png?v=6">
    <link rel="stylesheet" href="assets/css/titanium.css?v=4">
    <style>
        .cr-header-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 22px;
        }
        .cr-header-row h1 {
            font-size: 28px;
            margin: 6px 0 0;
            letter-spacing: -0.02em;
        }
        .cr-header-row h1 span {
            color: var(--accent-orange);
        }
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 22px;
        }
        .kpi-card {
            padding: 20px;
            position: relative;
            overflow: hidden;
        }
        .kpi-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-family: var(--font-mono);
            font-size: 11px;
            color: var(--text-secondary);
            margin-bottom: 10px;
        }
        .kpi-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }
        .kpi-number {
            font-family: var(--font-mono);
            font-size: 26px;
            font-weight: 800;
            color: var(--text-primary);
            letter-spacing: -0.02em;
        }
        .kpi-sub {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        /* Live Bay Telemetry Grid */
        .bay-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }
        .bay-card {
            background: linear-gradient(155deg, rgba(22, 25, 32, 0.92), rgba(12, 14, 18, 0.96));
            border: 1px solid var(--border-specular);
            border-radius: var(--radius-lg);
            padding: 16px 18px;
            position: relative;
        }
        .bay-card.occupied {
            border-color: rgba(255, 85, 0, 0.5);
            box-shadow: inset 0 0 24px rgba(255, 85, 0, 0.08);
        }
        .bay-card-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-family: var(--font-mono);
            font-size: 11px;
            margin-bottom: 8px;
        }
        .bay-pill-occ {
            background: rgba(255, 85, 0, 0.16);
            color: #FF7A33;
            border: 1px solid rgba(255, 85, 0, 0.4);
            padding: 2px 8px;
            border-radius: 99px;
            font-weight: 700;
        }
        .bay-pill-free {
            background: rgba(16, 185, 129, 0.14);
            color: #34D399;
            border: 1px solid rgba(16, 185, 129, 0.35);
            padding: 2px 8px;
            border-radius: 99px;
            font-weight: 700;
        }

        /* Control Bar: Tabs + Search + Filter */
        .control-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 16px;
        }
        .tab-group {
            display: flex;
            gap: 8px;
            background: rgba(11, 12, 14, 0.8);
            padding: 5px;
            border-radius: 12px;
            border: 1px solid var(--border-hairline);
        }
        .cr-tab {
            background: transparent;
            border: none;
            color: var(--text-secondary);
            font-family: var(--font-mono);
            font-size: 12px;
            font-weight: 700;
            padding: 8px 14px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .cr-tab.active {
            background: var(--accent-orange);
            color: #FFFFFF;
            box-shadow: 0 4px 14px rgba(255, 85, 0, 0.35);
        }
        .filter-tools {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
        }
        .cr-search {
            background: rgba(11, 12, 14, 0.9);
            border: 1px solid var(--border-specular);
            color: var(--text-primary);
            padding: 8px 14px;
            border-radius: 10px;
            font-size: 13px;
            min-width: 220px;
        }
        .cr-search:focus {
            outline: none;
            border-color: var(--accent-orange);
        }
        .filter-chip {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--border-hairline);
            color: var(--text-secondary);
            font-family: var(--font-mono);
            font-size: 11px;
            padding: 7px 11px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .filter-chip.active, .filter-chip:hover {
            border-color: var(--accent-orange);
            color: #FFFFFF;
            background: rgba(255, 85, 0, 0.15);
        }

        /* Table & Action Controls */
        .table-wrap {
            overflow-x: auto;
        }
        .ti-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }
        .ti-table th {
            text-align: left;
            font-family: var(--font-mono);
            font-size: 11px;
            color: var(--text-secondary);
            padding: 12px 14px;
            border-bottom: 1px solid var(--border-specular);
            letter-spacing: 0.05em;
        }
        .ti-table td {
            padding: 14px;
            border-bottom: 1px solid var(--border-hairline);
            vertical-align: middle;
        }
        .ti-table tr:hover td {
            background: rgba(255, 255, 255, 0.02);
        }
        .plat-badge {
            display: inline-block;
            font-family: var(--font-mono);
            font-weight: 800;
            font-size: 12px;
            background: #14171F;
            border: 1px solid var(--border-specular);
            color: #FFFFFF;
            padding: 4px 9px;
            border-radius: 6px;
            letter-spacing: 0.06em;
        }
        .st-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 99px;
        }
        .st-menunggu { background: rgba(245, 158, 11, 0.14); color: #FBBF24; border: 1px solid rgba(245, 158, 11, 0.35); }
        .st-dikerjakan { background: rgba(255, 85, 0, 0.16); color: #FF7A33; border: 1px solid rgba(255, 85, 0, 0.4); }
        .st-selesai { background: rgba(16, 185, 129, 0.15); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.4); }

        .action-form {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }
        .ti-select-sm {
            background: #12151C;
            border: 1px solid var(--border-specular);
            color: #FFFFFF;
            padding: 6px 10px;
            border-radius: 8px;
            font-size: 12px;
        }
        .btn-save-sm {
            background: var(--accent-orange);
            color: #FFFFFF;
            border: none;
            padding: 6px 12px;
            border-radius: 8px;
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }
        .btn-wa-sm {
            background: rgba(16, 185, 129, 0.14);
            border: 1px solid rgba(16, 185, 129, 0.35);
            color: #34D399;
            padding: 5px 10px;
            border-radius: 8px;
            font-family: var(--font-mono);
            font-size: 11px;
            text-decoration: none;
            font-weight: 700;
        }
        .btn-del-sm {
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #F87171;
            padding: 5px 9px;
            border-radius: 8px;
            font-family: var(--font-mono);
            font-size: 11px;
            text-decoration: none;
        }
        .toast-banner {
            background: rgba(16, 185, 129, 0.14);
            border: 1px solid rgba(16, 185, 129, 0.4);
            color: #34D399;
            padding: 12px 16px;
            border-radius: 12px;
            font-family: var(--font-mono);
            font-size: 12px;
            margin-bottom: 18px;
        }

        .ereceipt-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(5, 7, 10, 0.82);
            backdrop-filter: blur(8px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 20px;
        }
        .ereceipt-modal {
            width: 100%;
            max-width: 460px;
            background: linear-gradient(160deg, #161922 0%, #0C0E12 100%);
            border: 1px solid rgba(16, 185, 129, 0.55);
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.75), 0 0 40px rgba(16, 185, 129, 0.2);
            border-radius: 18px;
            padding: 28px;
            position: relative;
            animation: popIn 0.25s ease-out;
        }
        @keyframes popIn {
            from { opacity: 0; transform: scale(0.94) translateY(8px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        .ereceipt-total-box {
            background: rgba(16, 185, 129, 0.1);
            border: 1px dashed rgba(16, 185, 129, 0.45);
            border-radius: 12px;
            padding: 16px;
            text-align: center;
            margin: 18px 0;
        }
        .ereceipt-row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            padding: 7px 0;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }
        @media (max-width: 960px) {
            .kpi-grid { grid-template-columns: repeat(2, 1fr); }
            .bay-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="telemetry-bar">
    <span class="telemetry-live"><span class="pulse-dot"></span> ADMIN CONTROL ROOM // AUTHENTICATED SESSION</span>
    <span>WORKSHOP TELEMETRY &amp; WORK-ORDER DISPATCH</span>
</div>

<header class="ti-header">
    <a href="index.php" class="ti-logo">
        <span class="ti-logo-mark"><svg width="20" height="20" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14 44 A 20 20 0 1 1 50 44" stroke="#FFFFFF" stroke-width="5.5" stroke-linecap="round"/><rect x="23" y="20" width="18" height="12" rx="2.5" fill="#FFFFFF"/><path d="M32 32 L32 46" stroke="#FFFFFF" stroke-width="5" stroke-linecap="round"/><circle cx="32" cy="47" r="4.5" fill="#0B0C0E" stroke="#FFFFFF" stroke-width="2.5"/></svg></span>
        <span>BENGKELACONG</span>
        <span class="ti-logo-sub">CONTROL ROOM</span>
    </a>
    <nav class="ti-nav">
        <a href="logout.php" class="nav-cta" style="background:rgba(239,68,68,0.18); border:1px solid rgba(239,68,68,0.4); color:#FCA5A5;">Logout &rarr;</a>
    </nav>
</header>

<main class="ti-container">
    <div class="cr-header-row">
        <div>
            <span class="mono-tag">WORKSHOP DISPATCH &amp; REVENUE TELEMETRY</span>
            <h1>GARAGE <span>CONTROL ROOM.</span></h1>
        </div>
        <div style="font-family:var(--font-mono); font-size:12px; color:var(--text-secondary);">
            OPERATOR: <strong style="color:#fff;"><?php echo htmlspecialchars(($_SESSION['id_user'] ?? $_SESSION['nama'] ?? $_SESSION['role'] ?? 'Admin')); ?></strong> &bull; <?php echo date('d M Y'); ?>
        </div>
    </div>

    <?php if (isset($_GET['updated'])): ?>
        <div class="toast-banner">✓ STATUS WORK-ORDER BERHASIL DIPERBARUI &amp; DISINKRONKAN KE DATABASE.</div>
    <?php elseif (isset($_GET['deleted'])): ?>
        <div class="toast-banner" style="border-color:rgba(248,113,113,0.4); color:#FCA5A5; background:rgba(239,68,68,0.12);">✓ DATA TRANSAKSI BERHASIL DIHAPUS DARI ANTREAN.</div>
    <?php endif; ?>

    <!-- 4 KPI Telemetry Cards -->
    <section class="kpi-grid">
        <div class="bento-card kpi-card">
            <div class="kpi-top">
                <span>ESTIMASI PENDAPATAN</span>
                <span class="kpi-dot" style="background:#10B981; box-shadow:0 0 10px #10B981;"></span>
            </div>
            <div class="kpi-number" style="color:#34D399;">Rp <span class="count-up" data-target="<?php echo (int)$total_omzet; ?>">0</span></div>
            <div class="kpi-sub">Akumulasi dari <?php echo $cnt_selesai; ?> unit selesai</div>
        </div>
        <div class="bento-card kpi-card">
            <div class="kpi-top">
                <span>ANTREAN MENUNGGU</span>
                <span class="kpi-dot" style="background:#F59E0B; box-shadow:0 0 10px #F59E0B;"></span>
            </div>
            <div class="kpi-number"><span class="count-up" data-target="<?php echo $cnt_menunggu; ?>">0</span> <small style="font-size:13px; color:var(--text-secondary);">UNIT</small></div>
            <div class="kpi-sub">Menunggu masuk pit bay</div>
        </div>
        <div class="bento-card kpi-card">
            <div class="kpi-top">
                <span>SEDANG DIKERJAKAN</span>
                <span class="kpi-dot" style="background:#FF5500; box-shadow:0 0 10px #FF5500;"></span>
            </div>
            <div class="kpi-number" style="color:var(--accent-orange);"><span class="count-up" data-target="<?php echo $cnt_proses; ?>">0</span> <small style="font-size:13px; color:var(--text-secondary);">BAY AKTIF</small></div>
            <div class="kpi-sub">Dalam penanganan mekanik</div>
        </div>
        <div class="bento-card kpi-card">
            <div class="kpi-top">
                <span>UNIT SELESAI</span>
                <span class="kpi-dot" style="background:#38BDF8; box-shadow:0 0 10px #38BDF8;"></span>
            </div>
            <div class="kpi-number"><span class="count-up" data-target="<?php echo $cnt_selesai; ?>">0</span> <small style="font-size:13px; color:var(--text-secondary);">SELESAI</small></div>
            <div class="kpi-sub">Tercatat di riwayat pengerjaan</div>
        </div>
    </section>

    <!-- Live Pit Bay Allocation Monitor -->
    <section class="bay-grid">
        <?php
        $bay_names = [
            ['code' => 'BAY 01 // 2W TUNE-UP & CVT', 'spec' => '2-Wheels Precision Lift'],
            ['code' => 'BAY 02 // 4W ENGINE & BRAKE', 'spec' => '4-Wheels Hydraulic Bay'],
            ['code' => 'BAY 03 // FAST OIL & SCANNER', 'spec' => 'ECU & Express Service']
        ];
        for ($i = 0; $i < 3; $i++):
            $u = $bay_units[$i] ?? null;
        ?>
        <div class="bay-card <?php echo $u ? 'occupied' : ''; ?>">
            <div class="bay-card-head">
                <span style="color:var(--text-secondary); font-weight:700;"><?php echo $bay_names[$i]['code']; ?></span>
                <?php if ($u): ?>
                    <span class="bay-pill-occ">● IN SERVICE</span>
                <?php else: ?>
                    <span class="bay-pill-free">● AVAILABLE</span>
                <?php endif; ?>
            </div>
            <?php if ($u): ?>
                <div style="font-weight:700; font-size:15px; color:#fff; margin-bottom:2px;">
                    <?php echo htmlspecialchars($u['merek_kendaraan'] ?? $u['kendaraan'] ?? 'Unit Kendaraan'); ?>
                    <span class="plat-badge" style="margin-left:6px; font-size:11px;"><?php echo htmlspecialchars($u['plat_nomor'] ?? '-'); ?></span>
                </div>
                <div style="font-size:12px; color:var(--text-secondary);">
                    Paket: <?php echo htmlspecialchars($u['nama_layanan'] ?? 'Servis Berkala'); ?> &bull; <?php echo htmlspecialchars($u['nama_pelanggan'] ?? $u['nama'] ?? '-'); ?>
                </div>
            <?php else: ?>
                <div style="font-weight:700; font-size:14px; color:var(--text-primary); margin-bottom:2px;">Pit Bay Kosong &amp; Siap</div>
                <div style="font-size:12px; color:var(--text-muted);"><?php echo $bay_names[$i]['spec']; ?></div>
            <?php endif; ?>
        </div>
        <?php endfor; ?>
    </section>

    <!-- Main Work-Order & History Panel -->
    <section class="bento-card" style="padding: 24px;">
        <div class="control-toolbar">
            <div class="tab-group">
                <button type="button" class="cr-tab active" data-tab="tab-antrean">WORK-ORDER AKTIF (<?php echo count($transaksi_list); ?>)</button>
                <button type="button" class="cr-tab" data-tab="tab-riwayat">RIWAYAT PENGERJAAN (<?php echo count($riwayat_list); ?>)</button>
            </div>

            <div class="filter-tools" id="antrean-filters">
                <input type="text" id="cr-search" class="cr-search" placeholder="Cari plat nomor / nama...">
                <button type="button" class="filter-chip active" data-filter="all">SEMUA</button>
                <button type="button" class="filter-chip" data-filter="menunggu">MENUNGGU</button>
                <button type="button" class="filter-chip" data-filter="dikerjakan">DIKERJAKAN</button>
                <button type="button" class="filter-chip" data-filter="selesai">SELESAI</button>
            </div>
        </div>

        <!-- TAB 1: WORK-ORDER AKTIF -->
        <div id="tab-antrean" class="table-wrap">
            <table class="ti-table" id="orders-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>PELANGGAN</th>
                        <th>KENDARAAN &amp; PLAT</th>
                        <th>PAKET LAYANAN</th>
                        <th>JADWAL</th>
                        <th>STATUS</th>
                        <th>AKSI &amp; DISPATCH</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($transaksi_list)): ?>
                    <tr><td colspan="7" style="text-align:center; color:var(--text-muted); padding:28px;">Belum ada data booking masuk.</td></tr>
                <?php else: ?>
                    <?php foreach ($transaksi_list as $row):
                        $st_raw   = trim($row['status'] ?? 'Menunggu');
                        $st_low   = strtolower($st_raw);
                        $st_class = ($st_low === 'selesai') ? 'st-selesai' : (($st_low === 'dikerjakan' || $st_low === 'proses') ? 'st-dikerjakan' : 'st-menunggu');
                        $nama_p   = $row['nama_pelanggan'] ?? $row['nama'] ?? '-';
                        $hp_p     = preg_replace('/[^0-9]/', '', $row['telepon'] ?? $row['no_hp'] ?? '');
                        if (strpos($hp_p, '0') === 0) { $hp_p = '62' . substr($hp_p, 1); }
                        $kend_p   = $row['merek_kendaraan'] ?? $row['kendaraan'] ?? '-';
                        $plat_p   = $row['plat_nomor'] ?? '-';
                        $lay_p    = $row['nama_layanan'] ?? 'Servis Umum';
                        $biaya_p  = (float) ($row['total_biaya'] ?? $row['harga'] ?? 0);
                        $biaya_fmt = number_format($biaya_p, 0, ',', '.');
                        $tgl_p     = $row['tanggal_booking'] ?? '-';
                        $wo_code   = 'WO-' . str_pad($row['id_transaksi'], 4, '0', STR_PAD_LEFT);
                        if ($st_low === 'selesai') {
                            $wa_body = "🏁 *BENGKELACONG // TI-GARAGE DISPATCH* 🏁\n"
                                     . "━━━━━━━━━━━━━━━━━━━━\n"
                                     . "✅ *UNIT READY FOR ROLLOUT*\n"
                                     . "Kode Work-Order: *#{$wo_code}*\n\n"
                                     . "Halo Kak *{$nama_p}*, kalibrasi & pengerjaan unit kesayangan Anda telah *SELESAI* dan lulus inspeksi _Quality Control_ mekanik kami.\n\n"
                                     . "📋 *TELEMETRY & E-RECEIPT:*\n"
                                     . "• *Unit:* {$kend_p} (*{$plat_p}*)\n"
                                     . "• *Layanan:* {$lay_p}\n"
                                     . "• *Garansi:* 30 Hari Pit-Care\n"
                                     . "━━━━━━━━━━━━━━━━━━━━\n"
                                     . "💳 *TOTAL TAGIHAN: Rp {$biaya_fmt}*\n"
                                     . "━━━━━━━━━━━━━━━━━━━━\n\n"
                                     . "Unit sudah siap meluncur dengan performa maksimal! Silakan datang ke bengkel untuk pengambilan unit & penyelesaian administrasi. Terima kasih telah mempercayakan performa mesin Anda kepada *BENGKELACONG*! ⚡";
                        } elseif ($st_low === 'dikerjakan' || $st_low === 'proses') {
                            $wa_body = "⚙️ *BENGKELACONG // LIVE PIT TELEMETRY* ⚙️\n"
                                     . "━━━━━━━━━━━━━━━━━━━━\n"
                                     . "🔥 *UNIT IN PIT BAY (ON PROGRESS)*\n"
                                     . "Kode Work-Order: *#{$wo_code}*\n\n"
                                     . "Halo Kak *{$nama_p}*, unit Anda saat ini sudah naik ke Pit Bay dan *SEDANG DITANGANI* langsung oleh teknisi spesialis kami:\n\n"
                                     . "• *Unit:* {$kend_p} (*{$plat_p}*)\n"
                                     . "• *Paket Servis:* {$lay_p}\n"
                                     . "• *Estimasi Biaya:* Rp {$biaya_fmt}\n"
                                     . "• *Status:* *SEDANG DIKERJAKAN*\n\n"
                                     . "Pantau progres unit Anda secara _real-time_ kapan saja lewat menu *Lacak Unit* di website kami. Kami akan kabari segera setelah tahap _Quality Check_ selesai! 🔧";
                        } else {
                            $wa_body = "📋 *BENGKELACONG // SLOT RESERVATION* 📋\n"
                                     . "━━━━━━━━━━━━━━━━━━━━\n"
                                     . "🕒 *BOOKING CONFIRMED (QUEUED)*\n"
                                     . "Kode Work-Order: *#{$wo_code}*\n\n"
                                     . "Halo Kak *{$nama_p}*, slot servis kendaraan Anda telah terkunci di jadwal Pit Bay kami:\n\n"
                                     . "• *Unit:* {$kend_p} (*{$plat_p}*)\n"
                                     . "• *Paket Servis:* {$lay_p}\n"
                                     . "• *Jadwal Slot:* {$tgl_p}\n"
                                     . "• *Estimasi Biaya:* Rp {$biaya_fmt}\n\n"
                                     . "Mohon hadir tepat waktu sesuai jadwal agar unit langsung masuk Pit Bay tanpa antre lama. Sampai jumpa di garasi! 🚀";
                        }
                        $wa_msg   = rawurlencode($wa_body);
                    ?>
                    <tr class="order-row" data-status="<?php echo htmlspecialchars($st_low); ?>" data-search="<?php echo htmlspecialchars(strtolower($nama_p . ' ' . $plat_p . ' ' . $kend_p . ' ' . $lay_p)); ?>">
                        <td style="font-family:var(--font-mono); color:var(--text-secondary);">#<?php echo $row['id_transaksi']; ?></td>
                        <td>
                            <strong style="color:#fff;"><?php echo htmlspecialchars($nama_p); ?></strong><br>
                            <span style="font-family:var(--font-mono); font-size:11.5px; color:var(--text-secondary);"><?php echo htmlspecialchars($row['telepon'] ?? $row['no_hp'] ?? '-'); ?></span>
                        </td>
                        <td>
                            <div style="margin-bottom:4px; color:var(--text-primary);"><?php echo htmlspecialchars($kend_p); ?></div>
                            <span class="plat-badge"><?php echo htmlspecialchars($plat_p); ?></span>
                        </td>
                        <td>
                            <div style="font-weight:600; color:#fff;"><?php echo htmlspecialchars($lay_p); ?></div>
                            <div style="font-family:var(--font-mono); font-size:12px; color:var(--accent-amber);">Rp <?php echo number_format($biaya_p, 0, ',', '.'); ?></div>
                        </td>
                        <td style="font-family:var(--font-mono); font-size:12px; color:var(--text-secondary);">
                            <?php echo htmlspecialchars($row['tanggal_booking'] ?? '-'); ?>
                        </td>
                        <td>
                            <span class="st-badge <?php echo $st_class; ?>">● <?php echo strtoupper(htmlspecialchars($st_raw)); ?></span>
                        </td>
                        <td>
                            <form method="POST" class="action-form">
                                <input type="hidden" name="id_transaksi" value="<?php echo $row['id_transaksi']; ?>">
                                <select name="status" class="ti-select-sm">
                                    <option value="Menunggu" <?php if ($st_low === 'menunggu') echo 'selected'; ?>>Menunggu</option>
                                    <option value="Dikerjakan" <?php if ($st_low === 'dikerjakan' || $st_low === 'proses') echo 'selected'; ?>>Dikerjakan</option>
                                    <option value="Selesai" <?php if ($st_low === 'selesai') echo 'selected'; ?>>Selesai</option>
                                </select>
                                <button type="submit" name="update_status" class="btn-save-sm">Simpan</button>
                                <?php if (!empty($hp_p)): ?>
                                    <a href="https://wa.me/<?php echo $hp_p; ?>?text=<?php echo $wa_msg; ?>" target="_blank" class="btn-wa-sm" title="Kirim Update WhatsApp">WA &nearr;</a>
                                <?php endif; ?>
                                <a href="admin_dashboard.php?hapus=<?php echo $row['id_transaksi']; ?>" onclick="return confirm('Hapus work-order ini?')" class="btn-del-sm" title="Hapus">✕</a>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- TAB 2: ARSIP RIWAYAT PENGERJAAN -->
        <div id="tab-riwayat" class="table-wrap" style="display:none;">
            <table class="ti-table">
                <thead>
                    <tr>
                        <th>ID RIWAYAT</th>
                        <th>PELANGGAN</th>
                        <th>UNIT &amp; PLAT NOMOR</th>
                        <th>LAYANAN SELESAI</th>
                        <th>TOTAL BIAYA</th>
                        <th>WAKTU SELESAI</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($riwayat_list)): ?>
                    <tr><td colspan="6" style="text-align:center; color:var(--text-muted); padding:28px;">Belum ada unit yang tersimpan di riwayat pengerjaan.</td></tr>
                <?php else: ?>
                    <?php foreach ($riwayat_list as $rw): ?>
                    <tr>
                        <td style="font-family:var(--font-mono); color:var(--accent-emerald);">#RW-<?php echo $rw['id_riwayat']; ?></td>
                        <td>
                            <strong style="color:#fff;"><?php echo htmlspecialchars($rw['nama_pelanggan'] ?? '-'); ?></strong><br>
                            <span style="font-family:var(--font-mono); font-size:11.5px; color:var(--text-secondary);"><?php echo htmlspecialchars($rw['telepon'] ?? '-'); ?></span>
                        </td>
                        <td>
                            <div style="margin-bottom:4px;"><?php echo htmlspecialchars($rw['merek_kendaraan'] ?? '-'); ?></div>
                            <span class="plat-badge"><?php echo htmlspecialchars($rw['plat_nomor'] ?? '-'); ?></span>
                        </td>
                        <td style="font-weight:600; color:#fff;"><?php echo htmlspecialchars($rw['nama_layanan'] ?? '-'); ?></td>
                        <td style="font-family:var(--font-mono); font-weight:700; color:#34D399;">Rp <?php echo number_format((float)($rw['total_biaya'] ?? $rw['harga'] ?? 0), 0, ',', '.'); ?></td>
                        <td style="font-family:var(--font-mono); font-size:12px; color:var(--text-secondary);"><?php echo htmlspecialchars($rw['created_at'] ?? $rw['tanggal_booking'] ?? '-'); ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<footer class="ti-footer">
    <div>&copy; 2026 BENGKELACONG // CONTROL ROOM TELEMETRY</div>
    <div><a href="index.php" class="admin-chip">PUBLIC_PORTAL &nearr;</a></div>
</footer>

<script>
    // Titanium Cursor Spotlight
    document.querySelectorAll('.bento-card').forEach(card => {
        card.addEventListener('mousemove', e => {
            const rect = card.getBoundingClientRect();
            card.style.setProperty('--mouse-x', `${e.clientX - rect.left}px`);
            card.style.setProperty('--mouse-y', `${e.clientY - rect.top}px`);
        });
    });

    // Smooth Count-Up KPI Numbers
    document.querySelectorAll('.count-up').forEach(el => {
        const target = parseInt(el.dataset.target, 10) || 0;
        const duration = 950;
        const startTime = performance.now();
        function step(now) {
            const progress = Math.min((now - startTime) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = Math.floor(eased * target).toLocaleString('id-ID');
            if (progress < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    });

    // Tab Switcher (Work-Order Aktif vs Riwayat Pengerjaan)
    const tabs = document.querySelectorAll('.cr-tab');
    const tabAntrean = document.getElementById('tab-antrean');
    const tabRiwayat = document.getElementById('tab-riwayat');
    const antreanFilters = document.getElementById('antrean-filters');

    tabs.forEach(btn => {
        btn.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            btn.classList.add('active');
            if (btn.dataset.tab === 'tab-antrean') {
                tabAntrean.style.display = 'block';
                tabRiwayat.style.display = 'none';
                antreanFilters.style.display = 'flex';
            } else {
                tabAntrean.style.display = 'none';
                tabRiwayat.style.display = 'block';
                antreanFilters.style.display = 'none';
            }
        });
    });

    // Live Search & Status Chip Filter
    const searchInput = document.getElementById('cr-search');
    const filterChips = document.querySelectorAll('.filter-chip');
    const orderRows = document.querySelectorAll('.order-row');
    let activeStatusFilter = 'all';

    function applyFilters() {
        const query = searchInput.value.toLowerCase().trim();
        orderRows.forEach(row => {
            const rowSt = row.dataset.status;
            const rowText = row.dataset.search;
            const matchStatus = (activeStatusFilter === 'all') || (rowSt === activeStatusFilter) || (activeStatusFilter === 'dikerjakan' && rowSt === 'proses');
            const matchText = !query || rowText.includes(query);
            row.style.display = (matchStatus && matchText) ? '' : 'none';
        });
    }

    searchInput.addEventListener('input', applyFilters);
    filterChips.forEach(chip => {
        chip.addEventListener('click', () => {
            filterChips.forEach(c => c.classList.remove('active'));
            chip.classList.add('active');
            activeStatusFilter = chip.dataset.filter;
            applyFilters();
        });
    });
</script>
</body>
</html>
<--no-cache Modul Control Room & E-Receipt Terverifikasi -->
<--no-cache Verified Admin Control Room -->
