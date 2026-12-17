<?php
session_start();
include '../../includes/config.php';

// Cek Admin
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$message = "";

// === HANDLE AKSI DATABASE ===
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'] ?? '';
    $kode = $_POST['kode_pemesanan'] ?? '';

    if (!empty($kode)) {
        if ($action == 'terima_pesanan') {
            // Pending (Kiri) -> Konfirmasi (Kanan)
            $conn->query("UPDATE PEMESANAN SET STATUS_PEMESANAN = 'Konfirmasi' WHERE KODE_PEMESANAN = '$kode'");
            $message = "✅ Pesanan $kode DITERIMA (Masuk Proses Kanan).";
        } 
        elseif ($action == 'selesaikan_pesanan') {
            // Konfirmasi (Kanan) -> Selesai (Tengah/History)
            $conn->query("UPDATE PEMESANAN SET STATUS_PEMESANAN = 'Selesai' WHERE KODE_PEMESANAN = '$kode'");
            $message = "✅ Pesanan $kode SELESAI.";
        } 
        elseif ($action == 'tolak_pesanan') {
            // Pending -> Batal
            $conn->query("UPDATE PEMESANAN SET STATUS_PEMESANAN = 'Batal' WHERE KODE_PEMESANAN = '$kode'");
            $message = "🚫 Pesanan $kode DITOLAK.";
        }
    }
}

// === QUERY DATA DATABASE ===

// 1. Pesanan Masuk / Pending (Untuk Overlay KIRI)
$query_pending = "
    SELECT p.*, pl.NAMA_PELANGGAN, pg.NAMA_PEGAWAI, c.NAMA_CABANG, t.TOTAL_PEMBAYARAN,
    (SELECT GROUP_CONCAT(l.NAMA_LAYANAN SEPARATOR ', ') FROM PEMESANAN_LAYANAN pl_rel JOIN LAYANAN l ON pl_rel.ID_LAYANAN = l.ID_LAYANAN WHERE pl_rel.KODE_PEMESANAN = p.KODE_PEMESANAN) as LIST_LAYANAN
    FROM PEMESANAN p 
    JOIN PELANGGAN pl ON p.ID_PELANGGAN = pl.ID_PELANGGAN
    LEFT JOIN PEGAWAI pg ON p.ID_PEGAWAI = pg.ID_PEGAWAI
    JOIN CABANG c ON p.ID_CABANG = c.ID_CABANG
    LEFT JOIN TRANSAKSI t ON t.ID_PELANGGAN = p.ID_PELANGGAN AND DATE(t.TANGGAL_TRANSAKSI) = p.TANGGAL_PESAN
    WHERE p.STATUS_PEMESANAN = 'Pending'
    ORDER BY p.TANGGAL_PESAN ASC";
$res_pending = $conn->query($query_pending);

// 2. Pesanan Sedang Diproses / Konfirmasi (Untuk Overlay KANAN)
$query_process = "
    SELECT p.*, pl.NAMA_PELANGGAN, pg.NAMA_PEGAWAI
    FROM PEMESANAN p 
    JOIN PELANGGAN pl ON p.ID_PELANGGAN = pl.ID_PELANGGAN
    LEFT JOIN PEGAWAI pg ON p.ID_PEGAWAI = pg.ID_PEGAWAI
    WHERE p.STATUS_PEMESANAN = 'Konfirmasi'
    ORDER BY p.TANGGAL_PESAN ASC";
$res_process = $conn->query($query_process);

// 3. History Selesai/Batal (Tabel TENGAH)
$query_history = "
    SELECT p.*, pl.NAMA_PELANGGAN, pg.NAMA_PEGAWAI, c.NAMA_CABANG 
    FROM PEMESANAN p 
    JOIN PELANGGAN pl ON p.ID_PELANGGAN = pl.ID_PELANGGAN
    LEFT JOIN PEGAWAI pg ON p.ID_PEGAWAI = pg.ID_PEGAWAI
    LEFT JOIN CABANG c ON p.ID_CABANG = c.ID_CABANG
    WHERE p.STATUS_PEMESANAN IN ('Selesai', 'Batal')
    ORDER BY p.TANGGAL_PESAN DESC LIMIT 50";
$res_history = $conn->query($query_history);

// Hitung Badge Notifikasi
$count_pending = $res_pending->num_rows;
$count_process = $res_process->num_rows;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Ibiza</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
    <style>
        /* === STYLE KHUSUS DASHBOARD === */
        body { overflow-x: hidden; background-color: #0f0f0f; }
        
        .navbar {
            position: fixed; top: 0; width: 100%; z-index: 1000;
            display: flex; justify-content: space-between; padding: 15px 40px;
            background: #000; border-bottom: 1px solid #333; align-items: center;
        }

        /* TOMBOL TOGGLE (KIRI & KANAN) */
        .toggle-btn {
            background: #1a1a1a; color: var(--gold); border: 1px solid var(--gold);
            padding: 8px 15px; cursor: pointer; border-radius: 4px; font-weight: bold;
            display: flex; align-items: center; gap: 10px; transition: 0.3s;
        }
        .toggle-btn:hover { background: var(--gold); color: #000; }
        .badge-count {
            background: red; color: white; padding: 2px 6px; border-radius: 50%; font-size: 0.7rem;
        }

        /* DRAWER (SIDEBAR OVERLAY) */
        .drawer {
            position: fixed; top: 80px; bottom: 0; width: 350px;
            background: #111; border-right: 1px solid #333; border-left: 1px solid #333;
            transition: transform 0.3s ease-in-out; z-index: 900;
            overflow-y: auto; padding: 20px;
            box-shadow: 0 0 20px rgba(0,0,0,0.5);
        }

        /* KIRI: Pesanan Masuk (Pending) */
        .drawer-left { left: 0; transform: translateX(0); /* Default Muncul */ }
        .drawer-left.closed { transform: translateX(-100%); }

        /* KANAN: Proses Pengerjaan (Konfirmasi) */
        .drawer-right { right: 0; transform: translateX(0); /* Default Muncul */ }
        .drawer-right.closed { transform: translateX(100%); }

        .drawer-header {
            border-bottom: 1px solid #333; padding-bottom: 10px; margin-bottom: 20px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .drawer-header h3 { color: var(--gold); margin: 0; font-family: 'Playfair Display', serif; font-size: 1.2rem; }

        /* KARTU PESANAN */
        .order-card {
            background: #1a1a1a; border: 1px solid #333; padding: 15px;
            border-radius: 8px; margin-bottom: 15px; position: relative;
        }
        .order-card h4 { color: #fff; margin: 0 0 5px 0; }
        .order-card p { color: #aaa; font-size: 0.85rem; margin: 3px 0; }
        .order-card .price { color: var(--gold); font-weight: bold; font-size: 1rem; margin: 10px 0; }
        
        .btn-group { display: flex; gap: 5px; margin-top: 10px; }
        .btn-acc { background: #28a745; color: #fff; border: none; padding: 8px; width: 100%; border-radius: 4px; cursor: pointer; transition:0.3s; }
        .btn-reject { background: #dc3545; color: #fff; border: none; padding: 8px; width: 100%; border-radius: 4px; cursor: pointer; transition:0.3s; }
        .btn-finish { background: var(--gold); color: #000; border: none; padding: 10px; width: 100%; border-radius: 4px; cursor: pointer; font-weight: bold; transition:0.3s; }
        
        .btn-acc:hover { background: #218838; }
        .btn-reject:hover { background: #c82333; }
        .btn-finish:hover { background: #fff; }

        /* KONTEN TENGAH */
        .main-wrapper {
            margin-top: 100px; padding: 20px;
            /* Memberi ruang agar tidak tertutup sidebar kiri/kanan jika terbuka */
            margin-left: 360px; margin-right: 360px; 
            transition: margin 0.3s;
        }
        
        /* Respon layout jika sidebar ditutup (JS nanti atur ini) */
        .main-wrapper.full-width { margin-left: 20px; margin-right: 20px; }

        /* TABEL HISTORY */
        .data-table { width: 100%; border-collapse: collapse; color: #fff; }
        .data-table th { background: #1a1a1a; padding: 12px; text-align: left; border-bottom: 2px solid #333; color: var(--gold); }
        .data-table td { padding: 12px; border-bottom: 1px solid #333; }
        
        .status-badge { padding: 5px 10px; border-radius: 15px; font-size: 0.75rem; font-weight: bold; }
        .status-selesai { background: rgba(40, 167, 69, 0.2); color: #28a745; border: 1px solid #28a745; }
        .status-batal { background: rgba(220, 53, 69, 0.2); color: #dc3545; border: 1px solid #dc3545; }

        @media (max-width: 1200px) {
            .drawer { width: 300px; }
            .main-wrapper { margin-left: 310px; margin-right: 310px; }
        }
        @media (max-width: 992px) {
            /* Mode Mobile/Tablet: Sidebar melayang di atas konten */
            .drawer { z-index: 1100; transform: translateX(-100%); } /* Default hide left */
            .drawer-right { transform: translateX(100%); } /* Default hide right */
            .drawer.active { transform: translateX(0); }
            .main-wrapper { margin: 100px 20px; } /* Full width */
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <button class="toggle-btn" onclick="toggleLeft()">
            <i class="fas fa-inbox"></i> Pesanan Masuk
            <?php if($count_pending > 0): ?><span class="badge-count"><?php echo $count_pending; ?></span><?php endif; ?>
        </button>

        <div style="text-align:center; color:var(--gold); font-family:'Playfair Display'; font-size:1.5rem;">
            IBIZA DASHBOARD
        </div>

        <div style="display: flex; gap: 15px; align-items: center;">
            <button class="toggle-btn" onclick="toggleRight()">
                Proses Pengerjaan <i class="fas fa-tasks"></i>
                <?php if($count_process > 0): ?><span class="badge-count"><?php echo $count_process; ?></span><?php endif; ?>
            </button>

            <a href="../auth/logout.php" class="toggle-btn" style="text-decoration: none; border-color: #d4af37; color: #d4af37;" title="Logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </nav>

    <div class="drawer drawer-left" id="drawerLeft">
        <div class="drawer-header">
            <h3><i class="fas fa-bell"></i> Menunggu Konfirmasi</h3>
            <button onclick="toggleLeft()" style="background:none; border:none; color:#fff; cursor:pointer;"><i class="fas fa-chevron-left"></i></button>
        </div>
        
        <?php if ($res_pending->num_rows > 0): ?>
            <?php while ($row = $res_pending->fetch_assoc()): ?>
                <div class="order-card" style="border-left: 3px solid #ffc107;">
                    <div style="display:flex; justify-content:space-between;">
                        <h4><?php echo $row['NAMA_PELANGGAN']; ?></h4>
                        <small style="color:#777"><?php echo date('H:i', strtotime($row['TANGGAL_PESAN'])); ?></small>
                    </div>
                    <p style="font-family:monospace;"><?php echo $row['KODE_PEMESANAN']; ?></p>
                    <div style="margin:5px 0; border-top:1px dashed #333; border-bottom:1px dashed #333; padding:5px 0; font-size:0.8rem; color:#ccc;">
                        <?php echo $row['LIST_LAYANAN']; ?>
                    </div>
                    <p>Barber: <strong><?php echo $row['NAMA_PEGAWAI']; ?></strong></p>
                    <div class="price">Rp <?php echo number_format($row['TOTAL_PEMBAYARAN'], 0, ',', '.'); ?></div>
                    
                    <form method="POST" class="btn-group">
                        <input type="hidden" name="kode_pemesanan" value="<?php echo $row['KODE_PEMESANAN']; ?>">
                        
                        <button type="submit" name="action" value="terima_pesanan" class="btn-acc" title="Terima & Pindahkan ke Kanan">
                            <i class="fas fa-check"></i> Terima
                        </button>
                        <button type="submit" name="action" value="tolak_pesanan" class="btn-reject" title="Tolak Pesanan" onclick="return confirm('Tolak pesanan ini?')">
                            <i class="fas fa-times"></i> Tolak
                        </button>
                    </form>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="color:#777; text-align:center; margin-top:50px;">
                <i class="fas fa-check-circle" style="font-size:2rem; margin-bottom:10px;"></i><br>
                Tidak ada pesanan baru.
            </p>
        <?php endif; ?>
    </div>

    <div class="drawer drawer-right" id="drawerRight">
        <div class="drawer-header">
            <h3><i class="fas fa-cut"></i> Sedang Dikerjakan</h3>
            <button onclick="toggleRight()" style="background:none; border:none; color:#fff; cursor:pointer;"><i class="fas fa-chevron-right"></i></button>
        </div>

        <?php if ($res_process->num_rows > 0): ?>
            <?php while ($row = $res_process->fetch_assoc()): ?>
                <div class="order-card" style="border-left: 3px solid #2fa0ff;">
                    <h4><?php echo $row['NAMA_PELANGGAN']; ?></h4>
                    <p><small style="font-family:monospace;"><?php echo $row['KODE_PEMESANAN']; ?></small></p>
                    <p>Barber: <strong><?php echo $row['NAMA_PEGAWAI']; ?></strong></p>
                    <p>Datang: <?php echo date('d M - H:i', strtotime($row['TANGGAL_KEDATANGAN'])); ?></p>
                    
                    <form method="POST" style="margin-top:10px;">
                        <input type="hidden" name="kode_pemesanan" value="<?php echo $row['KODE_PEMESANAN']; ?>">
                        <input type="hidden" name="action" value="selesaikan_pesanan">
                        <button type="submit" class="btn-finish" onclick="return confirm('Pesanan selesai?')">
                            <i class="fas fa-check-double"></i> SELESAI
                        </button>
                    </form>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="color:#777; text-align:center; margin-top:50px;">
                <i class="fas fa-coffee" style="font-size:2rem; margin-bottom:10px;"></i><br>
                Tidak ada antrean diproses.
            </p>
        <?php endif; ?>
    </div>

    <div class="main-wrapper" id="mainWrapper">
        <?php if ($message): ?>
            <div style="background: rgba(40,167,69,0.2); border: 1px solid green; color: #fff; padding: 15px; margin-bottom: 20px; border-radius: 5px; display:flex; align-items:center; gap:10px;">
                <i class="fas fa-info-circle"></i> <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="stats-grid" style="margin-bottom: 40px;">
            <div class="stat-card">
                <h3>Total Selesai</h3>
                <div class="value"><?php echo $conn->query("SELECT COUNT(*) FROM PEMESANAN WHERE STATUS_PEMESANAN='Selesai'")->fetch_row()[0]; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Batal</h3>
                <div class="value"><?php echo $conn->query("SELECT COUNT(*) FROM PEMESANAN WHERE STATUS_PEMESANAN='Batal'")->fetch_row()[0]; ?></div>
            </div>
            <div class="stat-card">
                <h3>Pendapatan Real (Confirmed)</h3>
                <div class="value" style="font-size:1.5rem; color:var(--gold);">
                    <?php 
                    $inc = $conn->query("SELECT SUM(TOTAL_PEMBAYARAN) FROM TRANSAKSI WHERE ID_TRANSAKSI IN (SELECT ID_TRANSAKSI FROM TRANSAKSI t JOIN PEMESANAN p ON t.ID_PELANGGAN=p.ID_PELANGGAN WHERE p.STATUS_PEMESANAN='Selesai')")->fetch_row()[0];
                    echo "Rp " . number_format($inc ?? 0, 0, ',', '.');
                    ?>
                </div>
            </div>
        </div>

        <h2 style="color: #fff; margin-bottom: 20px; border-bottom: 1px solid #333; padding-bottom: 10px;">
            <i class="fas fa-history"></i> Riwayat Pesanan
        </h2>
        
        <?php if ($res_history->num_rows > 0): ?>
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Pelanggan</th>
                            <th>Barber</th>
                            <th>Cabang</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $res_history->fetch_assoc()): ?>
                            <tr>
                                <td style="font-family:monospace;"><?php echo $row['KODE_PEMESANAN']; ?></td>
                                <td><?php echo $row['NAMA_PELANGGAN']; ?></td>
                                <td><?php echo $row['NAMA_PEGAWAI']; ?></td>
                                <td><?php echo $row['NAMA_CABANG']; ?></td>
                                <td><?php echo date('d/m/Y', strtotime($row['TANGGAL_PESAN'])); ?></td>
                                <td>
                                    <?php if ($row['STATUS_PEMESANAN'] == 'Selesai'): ?>
                                        <span class="status-badge status-selesai">Selesai</span>
                                    <?php else: ?>
                                        <span class="status-badge status-batal">Batal</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p style="text-align: center; color: #777; padding:20px; border:1px dashed #333; border-radius:5px;">Belum ada riwayat pesanan selesai/batal.</p>
        <?php endif; ?>
    </div>

    <script>
        // Logic Toggle Drawer (Membuat Layout Responsif)
        function toggleLeft() {
            const drawer = document.getElementById('drawerLeft');
            // Toggle class 'closed' untuk menyembunyikan/menampilkan
            drawer.classList.toggle('closed');
            adjustMainWrapper();
        }

        function toggleRight() {
            const drawer = document.getElementById('drawerRight');
            drawer.classList.toggle('closed');
            adjustMainWrapper();
        }

        function adjustMainWrapper() {
            const main = document.getElementById('mainWrapper');
            const leftClosed = document.getElementById('drawerLeft').classList.contains('closed');
            const rightClosed = document.getElementById('drawerRight').classList.contains('closed');
            
            // Atur margin konten tengah berdasarkan status sidebar
            let marginLeft = leftClosed ? 20 : 370;
            let marginRight = rightClosed ? 20 : 370;

            // Jika di mobile, margin tidak perlu diubah karena sidebar overlay
            if(window.innerWidth > 992) {
                main.style.marginLeft = marginLeft + 'px';
                main.style.marginRight = marginRight + 'px';
            }
        }
    </script>

</body>
</html>