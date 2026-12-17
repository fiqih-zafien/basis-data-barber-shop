<?php
session_start();
include '../../includes/config.php';

// Cek apakah user sudah login
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$kode_pemesanan = $_GET['kode'] ?? '';

if (empty($kode_pemesanan)) {
    header("Location: dashboard.php");
    exit;
}

// Get detail pemesanan
$query = "SELECT p.*, pl.NAMA_PELANGGAN, pl.NO_HP_PELANGGAN, pl.ALAMAT_PELANGGAN, 
          pg.NAMA_PEGAWAI, pg.NO_HP_PEGAWAI, pg.POSISI_PEGAWAI,
          c.NAMA_CABANG, c.ALAMAT_CABANG, c.JAM_OPRASIONAL
          FROM PEMESANAN p
          LEFT JOIN PELANGGAN pl ON p.ID_PELANGGAN = pl.ID_PELANGGAN
          LEFT JOIN PEGAWAI pg ON p.ID_PEGAWAI = pg.ID_PEGAWAI
          LEFT JOIN CABANG c ON p.ID_CABANG = c.ID_CABANG
          WHERE p.KODE_PEMESANAN = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("s", $kode_pemesanan);
$stmt->execute();
$result = $stmt->get_result();
$pemesanan = $result->fetch_assoc();

if (!$pemesanan) {
    header("Location: dashboard.php");
    exit;
}

// Get layanan yang dipesan
$layanan_query = "SELECT l.* FROM LAYANAN l
                  INNER JOIN PEMESANAN_LAYANAN pl ON l.ID_LAYANAN = pl.ID_LAYANAN
                  WHERE pl.KODE_PEMESANAN = ?";
$stmt = $conn->prepare($layanan_query);
$stmt->bind_param("s", $kode_pemesanan);
$stmt->execute();
$layanan_result = $stmt->get_result();

// Hitung total harga
$total_harga = 0;
while ($row = $layanan_result->fetch_assoc()) {
    $total_harga += $row['HARGA_LAYANAN'];
}
$layanan_result->data_seek(0); // Reset pointer
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pemesanan - Ibiza Barbershop</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <nav class="navbar">
        <h1><i class="fas fa-cut"></i> IBIZA Barbershop</h1>
        <a href="dashboard.php"><i class="fas fa-arrow-left"></i> Kembali ke Dashboard</a>
    </nav>
    
    <div class="container">
        <div class="section">
            <div class="report-header">
                <h1>IBIZA BARBERSHOP</h1>
                <p>Laporan Detail Pemesanan</p>
                <p style="color: #999; font-size: 0.85rem; margin-top: 10px;">Tanggal Cetak: <?php echo date('d/m/Y H:i:s'); ?></p>
            </div>
            
            <!-- INFO PEMESANAN -->
            <h2><i class="fas fa-ticket-alt"></i> Informasi Pemesanan</h2>
            <div class="info-grid">
                <div class="info-item">
                    <label>Kode Pemesanan</label>
                    <div class="value"><?php echo $pemesanan['KODE_PEMESANAN']; ?></div>
                </div>
                <div class="info-item">
                    <label>Tanggal Pesan</label>
                    <div class="value"><?php echo date('d/m/Y', strtotime($pemesanan['TANGGAL_PESAN'])); ?></div>
                </div>
                <div class="info-item">
                    <label>Tanggal Kedatangan</label>
                    <div class="value"><?php echo date('d/m/Y', strtotime($pemesanan['TANGGAL_KEDATANGAN'])); ?></div>
                </div>
                <div class="info-item">
                    <label>Cabang</label>
                    <div class="value"><?php echo $pemesanan['NAMA_CABANG'] ?? '-'; ?></div>
                </div>
            </div>
            
            <!-- INFO PELANGGAN -->
            <h3><i class="fas fa-user"></i> Data Pelanggan</h3>
            <div class="info-grid">
                <div class="info-item">
                    <label>Nama Pelanggan</label>
                    <div class="value"><?php echo $pemesanan['NAMA_PELANGGAN'] ?? '-'; ?></div>
                </div>
                <div class="info-item">
                    <label>No. HP</label>
                    <div class="value"><?php echo $pemesanan['NO_HP_PELANGGAN'] ?? '-'; ?></div>
                </div>
                <div class="info-item" style="grid-column: 1 / -1;">
                    <label>Alamat</label>
                    <div class="value"><?php echo $pemesanan['ALAMAT_PELANGGAN'] ?? '-'; ?></div>
                </div>
            </div>
            
            <!-- INFO PEGAWAI -->
            <h3><i class="fas fa-user-tie"></i> Pegawai Penangani</h3>
            <div class="info-grid">
                <div class="info-item">
                    <label>Nama Pegawai</label>
                    <div class="value"><?php echo $pemesanan['NAMA_PEGAWAI'] ?? '-'; ?></div>
                </div>
                <div class="info-item">
                    <label>Posisi</label>
                    <div class="value"><?php echo $pemesanan['POSISI_PEGAWAI'] ?? '-'; ?></div>
                </div>
                <div class="info-item">
                    <label>No. HP</label>
                    <div class="value"><?php echo $pemesanan['NO_HP_PEGAWAI'] ?? '-'; ?></div>
                </div>
            </div>
            
            <!-- INFO CABANG -->
            <h3><i class="fas fa-map-marker-alt"></i> Informasi Cabang</h3>
            <div class="info-grid">
                <div class="info-item">
                    <label>Nama Cabang</label>
                    <div class="value"><?php echo $pemesanan['NAMA_CABANG'] ?? '-'; ?></div>
                </div>
                <div class="info-item">
                    <label>Jam Operasional</label>
                    <div class="value"><?php echo $pemesanan['JAM_OPRASIONAL'] ?? '-'; ?></div>
                </div>
                <div class="info-item" style="grid-column: 1 / -1;">
                    <label>Alamat Cabang</label>
                    <div class="value"><?php echo $pemesanan['ALAMAT_CABANG'] ?? '-'; ?></div>
                </div>
            </div>
            
            <!-- DATA LAYANAN -->
            <h3><i class="fas fa-scissors"></i> Layanan yang Dipesan</h3>
            <?php if ($layanan_result->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID Layanan</th>
                            <th>Nama Layanan</th>
                            <th>Deskripsi</th>
                            <th style="text-align: right;">Harga (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($layanan = $layanan_result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $layanan['ID_LAYANAN']; ?></td>
                                <td><?php echo $layanan['NAMA_LAYANAN']; ?></td>
                                <td><?php echo substr($layanan['DESKRIPSI'], 0, 30) . '...'; ?></td>
                                <td style="text-align: right;"><?php echo number_format($layanan['HARGA_LAYANAN'], 0, ',', '.'); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align: center; color: #999; padding: 20px;">Belum ada layanan yang ditambahkan untuk pemesanan ini</p>
            <?php endif; ?>
            
            <!-- TOTAL HARGA -->
            <div class="total-section">
                <div class="total-item">
                    <span>Total Layanan:</span>
                    <span><?php echo $layanan_result->num_rows; ?></span>
                </div>
                <div class="total-item grand-total">
                    <span>Total Harga:</span>
                    <span>Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></span>
                </div>
            </div>
            
            <!-- ACTION BUTTONS -->
            <div class="action-buttons">
                <button onclick="window.print()" class="btn btn-print">
                    <i class="fas fa-print"></i> Cetak Laporan
                </button>
                <a href="dashboard.php" class="btn btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</body>
</html>
