<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_user']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: admin_login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $id_transaksi = mysqli_real_escape_string($conn, $_POST['id_transaksi']);
    $status_baru = mysqli_real_escape_string($conn, $_POST['status']);
    
    mysqli_query($conn, "UPDATE transaksi SET status = '$status_baru' WHERE id_transaksi = '$id_transaksi'");

    if (strtolower($status_baru) === 'selesai') {
        $cek_riwayat = mysqli_query($conn, "SELECT id_transaksi FROM riwayat_pengerjaan WHERE id_transaksi = '$id_transaksi'");
        
        if (mysqli_num_rows($cek_riwayat) == 0) {
            $q_cek = mysqli_query($conn, "SELECT t.*, l.nama_layanan, l.harga 
                                          FROM transaksi t 
                                          LEFT JOIN layanan l ON t.id_layanan = l.id_layanan 
                                          WHERE t.id_transaksi = '$id_transaksi'");
            if ($q_cek && $data = mysqli_fetch_assoc($q_cek)) {
                $nama = mysqli_real_escape_string($conn, $data['nama_pelanggan'] ?? 'Pelanggan');
                $telepon = mysqli_real_escape_string($conn, $data['telepon'] ?? '-');
                $kendaraan = mysqli_real_escape_string($conn, $data['merek_kendaraan'] ?? '-');
                $plat = mysqli_real_escape_string($conn, $data['plat_nomor'] ?? '-');
                $layanan = mysqli_real_escape_string($conn, $data['nama_layanan'] ?? '-');
                $harga = $data['harga'] ?? 0;
                $tanggal = mysqli_real_escape_string($conn, $data['tanggal_booking'] ?? '');

                @mysqli_query($conn, "INSERT INTO riwayat_pengerjaan (id_transaksi, nama_pelanggan, telepon, merek_kendaraan, plat_nomor, nama_layanan, harga, total_biaya, tanggal_booking) 
                                      VALUES ('$id_transaksi', '$nama', '$telepon', '$kendaraan', '$plat', '$layanan', '$harga', '$harga', '$tanggal')");
            }
        }
    }

    header("Location: admin_dashboard.php");
    exit();
}

$query_transaksi = "SELECT t.*, l.nama_layanan, l.harga 
                    FROM transaksi t 
                    LEFT JOIN layanan l ON t.id_layanan = l.id_layanan 
                    ORDER BY t.created_at DESC";
$result_transaksi = mysqli_query($conn, $query_transaksi);

$rows = [];
$total_antrean = 0;
$total_proses = 0;
$total_selesai = 0;
if ($result_transaksi) {
    while ($r = mysqli_fetch_assoc($result_transaksi)) {
        $rows[] = $r;
        $total_antrean++;
        if (strtolower(trim($r['status'] ?? 'proses')) === 'selesai') {
            $total_selesai++;
        } else {
            $total_proses++;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control Room — BENGKELACONG</title>
    <link rel="icon" type="image/png" sizes="128x128" href="favicon-ti.png?v=6">
    <link rel="stylesheet" href="assets/css/titanium.css?v=4">
    <style>
        .dash-layout {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }
        .ti-sidebar {
            width: 260px;
            background: rgba(19, 21, 26, 0.95);
            border-right: 1px solid var(--border-hairline);
            padding: 28px 20px;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .side-nav { margin-top: 28px; display: flex; flex-direction: column; gap: 8px; }
        .side-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 14px;
            border-radius: var(--radius-md);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--text-primary);
            background: rgba(255, 85, 0, 0.14);
            border: 1px solid rgba(255, 85, 0, 0.35);
        }
        .btn-logout {
            display: block;
            text-align: center;
            padding: 12px;
            border-radius: var(--radius-md);
            background: rgba(239, 68, 68, 0.14);
            border: 1px solid rgba(239, 68, 68, 0.35);
            color: #FCA5A5;
            text-decoration: none;
            font-family: var(--font-mono);
            font-size: 12px;
            font-weight: 700;
            transition: 0.2s;
        }
        .btn-logout:hover { background: var(--accent-red); color: #fff; }

        .dash-main {
            margin-left: 260px;
            flex: 1;
            padding: 32px 36px;
        }
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }
        .kpi-box {
            background: linear-gradient(165deg, rgba(33, 37, 47, 0.72), rgba(21, 24, 31, 0.92));
            border: 1px solid var(--border-hairline);
            border-radius: var(--radius-lg);
            padding: 20px 22px;
        }
        .kpi-label {
            font-family: var(--font-mono);
            font-size: 11px;
            color: var(--text-secondary);
            text-transform: uppercase;
        }
        .kpi-val {
            font-family: var(--font-mono);
            font-size: 28px;
            font-weight: 700;
            margin-top: 6px;
        }

        .ti-table-wrap { overflow-x: auto; }
        table.ti-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }
        table.ti-table th {
            font-family: var(--font-mono);
            font-size: 11px;
            color: var(--text-secondary);
            text-transform: uppercase;
            padding: 14px 12px;
            border-bottom: 1px solid var(--border-specular);
        }
        table.ti-table td {
            padding: 15px 12px;
            border-bottom: 1px solid var(--border-hairline);
            font-size: 13.5px;
            vertical-align: middle;
        }
        table.ti-table tr:hover td { background: rgba(255, 255, 255, 0.025); }

        .plate-badge {
            display: inline-block;
            font-family: var(--font-mono);
            font-size: 11.5px;
            font-weight: 700;
            background: var(--bg-void);
            border: 1px solid var(--border-specular);
            padding: 2px 8px;
            border-radius: 6px;
            margin-top: 4px;
            color: var(--accent-amber);
        }
        .btn-save-sm {
            background: var(--accent-orange);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 7px 12px;
            font-family: var(--font-mono);
            font-size: 11.5px;
            font-weight: 700;
            cursor: pointer;
        }
        .btn-del-sm {
            background: rgba(239, 68, 68, 0.14);
            border: 1px solid rgba(239, 68, 68, 0.35);
            color: #FCA5A5;
            border-radius: 8px;
            padding: 6px 10px;
            font-family: var(--font-mono);
            font-size: 11.5px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
        }
        .btn-del-sm:hover { background: var(--accent-red); color: #fff; }

        @media (max-width: 960px) {
            .dash-layout { flex-direction: column; }
            .ti-sidebar { position: relative; width: 100%; height: auto; gap: 16px; }
            .dash-main { margin-left: 0; padding: 24px 18px; }
            .kpi-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="dash-layout">
    <aside class="ti-sidebar">
        <div>
            <a href="index.php" class="ti-logo">
                <span class="ti-logo-mark"><svg width="20" height="20" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14 44 A 20 20 0 1 1 50 44" stroke="#FFFFFF" stroke-width="5.5" stroke-linecap="round"/><rect x="23" y="20" width="18" height="12" rx="2.5" fill="#FFFFFF"/><path d="M32 32 L32 46" stroke="#FFFFFF" stroke-width="5" stroke-linecap="round"/><circle cx="32" cy="47" r="4.5" fill="#0B0C0E" stroke="#FFFFFF" stroke-width="2.5"/></svg></span>
                <span>BENGKELACONG</span>
            </a>
            <div style="font-family: var(--font-mono); font-size: 10.5px; color: var(--accent-amber); margin-top: 8px;">// PIT_CONTROL_ROOM</div>
            <div class="side-nav">
                <a href="admin_dashboard.php" class="side-link">● Antrean Servis Live</a>
                <a href="index.php" class="side-link" style="background: transparent; border-color: var(--border-hairline); color: var(--text-secondary);">↗ Lihat Web Publik</a>
            </div>
        </div>
        <a href="logout.php" class="btn-logout">&larr; Keluar Sistem</a>
    </aside>

    <main class="dash-main">
        <div class="bento-card" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 20px; padding: 22px 26px;">
            <div>
                <h1 style="font-size: 26px; font-weight: 800;">CONTROL ROOM <span style="color: var(--accent-orange);">ANTREAN SERVIS</span></h1>
                <p style="color: var(--text-secondary); font-size: 13.5px;">Kelola status pengerjaan unit motor &amp; mobil secara real-time.</p>
            </div>
            <span class="telemetry-live"><span class="pulse-dot"></span> DB_SYNC: ACTIVE</span>
        </div>

        <div class="kpi-grid">
            <div class="kpi-box">
                <div class="kpi-label">Total Work-Order</div>
                <div class="kpi-val"><?= $total_antrean; ?></div>
            </div>
            <div class="kpi-box">
                <div class="kpi-label">Sedang Dikerjakan (Proses)</div>
                <div class="kpi-val" style="color: var(--accent-yellow);"><?= $total_proses; ?></div>
            </div>
            <div class="kpi-box">
                <div class="kpi-label">Unit Selesai</div>
                <div class="kpi-val" style="color: var(--accent-emerald);"><?= $total_selesai; ?></div>
            </div>
        </div>

        <div class="bento-card ti-table-wrap">
            <table class="ti-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th>Unit &amp; Plat</th>
                        <th>Paket Layanan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Kontrol Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($rows) > 0): ?>
                        <?php foreach ($rows as $row): ?>
                        <?php $status_clean = strtolower(trim($row['status'] ?? 'proses')); ?>
                        <tr>
                            <td style="font-family: var(--font-mono); font-weight: 700;">#<?= $row['id_transaksi']; ?></td>
                            <td>
                                <strong><?= htmlspecialchars($row['nama_pelanggan'] ?? 'Pelanggan'); ?></strong><br>
                                <small style="font-family: var(--font-mono); color: var(--text-secondary);"><?= htmlspecialchars($row['telepon'] ?? '-'); ?></small>
                            </td>
                            <td>
                                <?= htmlspecialchars($row['merek_kendaraan'] ?? '-'); ?><br>
                                <span class="plate-badge"><?= htmlspecialchars($row['plat_nomor'] ?? '-'); ?></span>
                            </td>
                            <td>
                                <?= htmlspecialchars($row['nama_layanan'] ?? '-'); ?><br>
                                <small style="font-family: var(--font-mono); color: var(--accent-emerald);">Rp <?= number_format($row['harga'] ?? 0, 0, ',', '.'); ?></small>
                            </td>
                            <td style="font-family: var(--font-mono); font-size: 12.5px;"><?= htmlspecialchars($row['tanggal_booking'] ?? '-'); ?></td>
                            <td>
                                <span class="status-pill <?= $status_clean === 'selesai' ? 'status-done' : 'status-proc'; ?>">
                                    ● <?= strtoupper(htmlspecialchars($row['status'] ?? 'Proses')); ?>
                                </span>
                            </td>
                            <td>
                                <div style="display: flex; gap: 6px; align-items: center; flex-wrap: wrap;">
                                    <form action="" method="POST" style="display:inline-flex; gap:6px; align-items:center;">
                                        <input type="hidden" name="id_transaksi" value="<?= $row['id_transaksi']; ?>">
                                        <select name="status" class="ti-select" style="padding: 6px 10px; font-family: var(--font-mono); font-size: 12px; width: auto;">
                                            <option value="Proses" <?= $status_clean === 'proses' ? 'selected' : ''; ?>>Proses</option>
                                            <option value="Selesai" <?= $status_clean === 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                                        </select>
                                        <button type="submit" name="update_status" class="btn-save-sm">Simpan</button>
                                    </form>
                                    <?php if ($status_clean === 'selesai'): ?>
                                        <a href="delete-booking.php?id=<?= $row['id_transaksi']; ?>" class="btn-del-sm" onclick="return confirm('Hapus data transaksi ini?');">Hapus</a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center; font-family: var(--font-mono); color: var(--text-secondary); padding: 32px;">BELUM ADA DATA ANTREAN SERVIS.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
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
