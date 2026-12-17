<?php
session_start();
// Pastikan path config benar
include '../../includes/config.php';

// Cek apakah user sudah login sebagai client
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['user_type'] !== 'client') {
    header("Location: ../auth/login.php");
    exit;
}

$id_pelanggan = $_SESSION['id_pelanggan'];

// 1. GET DATA PEMESANAN (Disertai Nama Layanan dari tabel Junction PEMESANAN_LAYANAN)
// Kita menggunakan subquery GROUP_CONCAT untuk menggabungkan nama layanan jika memesan lebih dari satu
$pemesanan_query = "SELECT p.KODE_PEMESANAN, p.TANGGAL_KEDATANGAN, 
                           pg.NAMA_PEGAWAI, c.NAMA_CABANG,
                           (SELECT GROUP_CONCAT(l.NAMA_LAYANAN SEPARATOR ', ') 
                            FROM PEMESANAN_LAYANAN pl
                            JOIN LAYANAN l ON pl.ID_LAYANAN = l.ID_LAYANAN
                            WHERE pl.KODE_PEMESANAN = p.KODE_PEMESANAN) as LIST_LAYANAN
                    FROM PEMESANAN p
                    LEFT JOIN PEGAWAI pg ON p.ID_PEGAWAI = pg.ID_PEGAWAI
                    LEFT JOIN CABANG c ON p.ID_CABANG = c.ID_CABANG
                    WHERE p.ID_PELANGGAN = ?
                    ORDER BY p.TANGGAL_KEDATANGAN DESC";

$stmt = $conn->prepare($pemesanan_query);
$stmt->bind_param("s", $id_pelanggan);
$stmt->execute();
$pemesanan_result = $stmt->get_result();

// 2. GET DATA TRANSAKSI (JOIN langsung agar efisien)
$transaksi_query = "SELECT t.ID_TRANSAKSI, t.TANGGAL_TRANSAKSI, t.TOTAL_PEMBAYARAN,
                           pg.NAMA_PEGAWAI, c.NAMA_CABANG
                    FROM TRANSAKSI t
                    LEFT JOIN PEGAWAI pg ON t.ID_PEGAWAI = pg.ID_PEGAWAI
                    LEFT JOIN CABANG c ON t.ID_CABANG = c.ID_CABANG
                    WHERE t.ID_PELANGGAN = ?
                    ORDER BY t.TANGGAL_TRANSAKSI DESC";

$stmt_transaksi = $conn->prepare($transaksi_query);
$stmt_transaksi->bind_param("s", $id_pelanggan);
$stmt_transaksi->execute();
$transaksi_result = $stmt_transaksi->get_result();

// 3. HITUNG STATISTIK (Disesuaikan nama tabel & kolom)
// Hitung Pemesanan Aktif (Hari ini atau masa depan)
$q_active = "SELECT COUNT(*) as total FROM PEMESANAN WHERE ID_PELANGGAN = '$id_pelanggan' AND TANGGAL_KEDATANGAN >= CURDATE()";
$active_count = $conn->query($q_active)->fetch_assoc();

// Hitung Total Kunjungan (Semua pemesanan)
$q_total = "SELECT COUNT(*) as total FROM PEMESANAN WHERE ID_PELANGGAN = '$id_pelanggan'";
$total_count = $conn->query($q_total)->fetch_assoc();

// Hitung Total Uang Dikeluarkan (Dari tabel Transaksi)
$q_spent = "SELECT SUM(TOTAL_PEMBAYARAN) as total FROM TRANSAKSI WHERE ID_PELANGGAN = '$id_pelanggan'";
$total_transaksi = $conn->query($q_spent)->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Ibiza Barbershop</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* === THEME CONFIGURATION (PREMIUM DARK - SAME AS PRICELIST) === */
        :root {
            --gold: #d4af37;
            --gold-hover: #b5952f;
            --bg-dark: #070707;
            --card-bg: #111;
            --border-color: #222;
            --text-main: #ffffff;
            --text-muted: #aaaaaa;
            --accent-green: #2ecc71;
            --accent-blue: #3498db;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background-color: var(--bg-dark);
            color: var(--text-main);
            font-family: 'Poppins', sans-serif;
            padding-top: 80px; /* Space for fixed navbar */
        }

        /* === NAVBAR === */
        nav {
            background: rgba(7, 7, 7, 0.95);
            backdrop-filter: blur(10px);
            position: fixed; top: 0; left: 0; width: 100%; height: 80px;
            z-index: 1000; border-bottom: 1px solid var(--border-color);
            padding: 0 40px; display: flex; justify-content: space-between; align-items: center;
        }

        .nav-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            color: var(--gold);
            letter-spacing: 2px;
            font-weight: bold;
            display: flex; align-items: center; gap: 10px;
            text-decoration: none;
        }

        .nav-user { display: flex; align-items: center; gap: 20px; }

        .user-badge {
            background: rgba(212, 175, 55, 0.15);
            color: var(--gold);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            border: 1px solid rgba(212, 175, 55, 0.3);
            display: flex; align-items: center; gap: 8px;
        }

        .btn-logout {
            border: 1px solid var(--gold);
            color: var(--gold);
            background: transparent;
            padding: 8px 20px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 0.85rem;
            transition: 0.3s;
        }
        .btn-logout:hover { background: var(--gold); color: #000; }

        /* === CONTAINER === */
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* === WELCOME HERO === */
        .welcome-hero {
            background: linear-gradient(135deg, #1a1a1a 0%, #0d0d0d 100%);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 40px;
            position: relative;
            overflow: hidden;
            margin-bottom: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        .welcome-hero::after {
            content: ''; position: absolute; top: 0; right: 0; width: 150px; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(212, 175, 55, 0.05));
            transform: skewX(-20deg);
        }
        .welcome-hero h2 { font-family: 'Playfair Display', serif; font-size: 2rem; color: var(--gold); margin-bottom: 10px; }
        .welcome-hero p { color: var(--text-muted); max-width: 600px; margin-bottom: 25px; line-height: 1.6; }
        
        .btn-primary {
            display: inline-flex; align-items: center; gap: 10px;
            background: var(--gold); color: #000;
            padding: 12px 25px; border-radius: 6px;
            text-decoration: none; font-weight: 600;
            transition: 0.3s; border: none;
        }
        .btn-primary:hover { background: var(--gold-hover); transform: translateY(-2px); }

        /* === STATS GRID === */
        .stats-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px; margin-bottom: 50px;
        }
        .stat-card {
            background: var(--card-bg); border: 1px solid var(--border-color);
            padding: 25px; border-radius: 12px;
            display: flex; flex-direction: column; transition: 0.3s;
        }
        .stat-card:hover { border-color: var(--gold); transform: translateY(-5px); }
        .stat-icon {
            font-size: 1.5rem; color: var(--gold); margin-bottom: 15px;
            width: 50px; height: 50px; background: rgba(212, 175, 55, 0.1);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
        }
        .stat-label { color: var(--text-muted); font-size: 0.9rem; margin-bottom: 5px; }
        .stat-value { font-size: 1.8rem; font-weight: 700; color: #fff; font-family: 'Playfair Display', serif; }

        /* === TABLE STYLES === */
        .section-header {
            display: flex; justify-content: space-between; align-items: flex-end;
            margin-bottom: 20px; border-bottom: 1px solid var(--border-color);
            padding-bottom: 15px;
        }
        .section-header h3 { font-family: 'Playfair Display', serif; font-size: 1.5rem; color: #fff; }
        .section-header span { color: var(--gold); font-size: 0.9rem; letter-spacing: 1px; text-transform: uppercase; }

        .table-container {
            background: var(--card-bg); border-radius: 12px;
            border: 1px solid var(--border-color); overflow: hidden; margin-bottom: 50px;
        }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #1a1a1a; }
        th {
            text-align: left; padding: 18px 25px; color: var(--gold);
            font-size: 0.85rem; letter-spacing: 1px; text-transform: uppercase; font-weight: 600;
        }
        td {
            padding: 20px 25px; border-bottom: 1px solid var(--border-color);
            color: #ddd; font-size: 0.95rem; vertical-align: middle;
        }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: rgba(255,255,255,0.02); }

        /* Badges */
        .status-badge { padding: 6px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; display: inline-block; }
        .status-completed { background: rgba(46, 204, 113, 0.15); color: var(--accent-green); border: 1px solid rgba(46, 204, 113, 0.3); }
        .status-pending { background: rgba(230, 126, 34, 0.15); color: #e67e22; border: 1px solid rgba(230, 126, 34, 0.3); }

        .btn-detail {
            color: var(--gold); text-decoration: none; font-size: 0.85rem; font-weight: 500;
            border: 1px solid var(--border-color); padding: 6px 12px; border-radius: 4px; transition: 0.3s;
        }
        .btn-detail:hover { border-color: var(--gold); background: rgba(212, 175, 55, 0.1); }

        .empty-state { text-align: center; padding: 60px 20px; color: var(--text-muted); }
        .empty-state i { font-size: 3rem; margin-bottom: 20px; color: #333; }
        .empty-state h4 { font-size: 1.2rem; margin-bottom: 10px; color: #fff; }

        @media (max-width: 768px) {
            nav { padding: 0 20px; }
            .nav-brand span { display: none; }
            .table-container { overflow-x: auto; }
            td, th { white-space: nowrap; }
            .welcome-hero { padding: 30px 20px; }
        }
    </style>
</head>
<body>

    <nav>
        <a href="../index.php" class="nav-brand">
            <i class="fas fa-cut"></i> <span>IBIZA BARBERSHOP</span>
        </a>
        <div class="nav-user">
            <a href="../customer/price_list.php" style="color:#aaa; text-decoration:none; margin-right:10px; font-size:0.9rem;">Book Now</a>
            <span class="user-badge">
                <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['nama_pelanggan'] ?? 'Client'); ?>
            </span>
            <a href="../auth/logout.php" class="btn-logout">Logout</a>
        </div>
    </nav>

    <div class="container">
        
        <div class="welcome-hero">
            <h2>Welcome Back, <?php echo htmlspecialchars($_SESSION['nama_pelanggan'] ?? 'Client'); ?></h2>
            <p>Terima kasih telah mempercayakan penampilan Anda kepada Ibiza Barbershop. Kelola jadwal cukur dan pantau riwayat transaksi Anda dengan mudah di sini.</p>
            <a href="../customer/price_list.php" class="btn-primary">
                <i class="fas fa-plus-circle"></i> Booking Baru
            </a>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
                <div class="stat-label">Pemesanan Aktif</div>
                <div class="stat-value"><?php echo $active_count['total'] ?? 0; ?></div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-history"></i></div>
                <div class="stat-label">Total Kunjungan</div>
                <div class="stat-value"><?php echo $total_count['total'] ?? 0; ?></div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-wallet"></i></div>
                <div class="stat-label">Total Pengeluaran</div>
                <div class="stat-value" style="font-size: 1.5rem;">
                    <?php 
                    $amount = $total_transaksi['total'] ?? 0;
                    echo 'Rp ' . number_format($amount, 0, ',', '.');
                    ?>
                </div>
            </div>
        </div>

        <div class="section-header">
            <h3>Riwayat Pemesanan</h3>
            <span>Recent Activity</span>
        </div>
        
        <div class="table-container">
            <?php if ($pemesanan_result->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Kode Booking</th>
                            <th>Layanan & Cabang</th>
                            <th>Barber</th>
                            <th>Jadwal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $pemesanan_result->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <strong style="color:var(--gold); font-family:monospace;"><?php echo $row['KODE_PEMESANAN']; ?></strong>
                                </td>
                                <td>
                                    <div style="font-weight:600; color:#fff;">
                                        <?php echo !empty($row['LIST_LAYANAN']) ? $row['LIST_LAYANAN'] : 'Layanan belum dipilih'; ?>
                                    </div>
                                    <small style="color:#666;"><i class="fas fa-map-marker-alt"></i> <?php echo $row['NAMA_CABANG'] ?? 'Pusat'; ?></small>
                                </td>
                                <td>
                                    <?php echo $row['NAMA_PEGAWAI'] ?? '-'; ?>
                                </td>
                                <td>
                                    <i class="far fa-calendar"></i> <?php echo date('d M Y', strtotime($row['TANGGAL_KEDATANGAN'])); ?>
                                </td>
                                <td>
                                    <?php 
                                    // Logika Status berdasarkan Tanggal (Karena tidak ada kolom status di DB)
                                    $tgl_booking = strtotime($row['TANGGAL_KEDATANGAN']);
                                    $today = strtotime(date('Y-m-d'));
                                    
                                    if ($tgl_booking < $today) {
                                        echo '<span class="status-badge status-completed">Selesai</span>';
                                    } else {
                                        echo '<span class="status-badge status-pending">Upcoming</span>';
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <i class="far fa-calendar-times"></i>
                    <h4>Belum Ada Pemesanan</h4>
                    <p>Mulai reservasi sekarang untuk mendapatkan penampilan terbaik.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="section-header" style="margin-top: 60px;">
            <h3>Riwayat Pembayaran</h3>
            <span>Transaction History</span>
        </div>

        <div class="table-container">
            <?php if ($transaksi_result->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID Transaksi</th>
                            <th>Tanggal</th>
                            <th>Detail Lokasi</th>
                            <th style="text-align: right;">Total Bayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $transaksi_result->fetch_assoc()): ?>
                            <tr>
                                <td><span style="font-family:monospace; color:#888;">#<?php echo $row['ID_TRANSAKSI']; ?></span></td>
                                <td><?php echo date('d F Y', strtotime($row['TANGGAL_TRANSAKSI'])); ?></td>
                                <td>
                                    <div><?php echo $row['NAMA_CABANG'] ?? '-'; ?></div>
                                    <small style="color:#666;">Dilayani oleh: <?php echo $row['NAMA_PEGAWAI'] ?? '-'; ?></small>
                                </td>
                                <td style="text-align: right;">
                                    <strong style="color: var(--gold);"><?php echo number_format($row['TOTAL_PEMBAYARAN'], 0, ',', '.'); ?></strong>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-receipt"></i>
                    <h4>Belum Ada Transaksi</h4>
                    <p>Riwayat pembayaran Anda akan muncul di sini setelah transaksi selesai.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>

    <div style="text-align:center; padding: 40px; color: #444; font-size: 0.8rem;">
        &copy; 2024 Ibiza Barbershop. All Rights Reserved.
    </div>

</body>
</html>