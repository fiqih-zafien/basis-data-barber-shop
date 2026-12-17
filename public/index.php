<?php
session_start();
include '../includes/config.php';

// === 1. LOGIC BATALKAN PESANAN ===
if (isset($_POST['cancel_booking']) && isset($_SESSION['logged_in'])) {
    $kode_batal = $_POST['kode_booking'];
    $id_pelanggan = $_SESSION['id_pelanggan'];
    
    // Update status menjadi 'Batal'
    $stmt_cancel = $conn->prepare("UPDATE PEMESANAN SET STATUS_PEMESANAN = 'Batal' WHERE KODE_PEMESANAN = ? AND ID_PELANGGAN = ?");
    $stmt_cancel->bind_param("ss", $kode_batal, $id_pelanggan);
    
    if ($stmt_cancel->execute()) {
        // Refresh halaman agar overlay hilang dan bisa pesan lagi
        header("Location: index.php");
        exit;
    }
}

// === 2. LOGIC CEK PESANAN PENDING (RECEIPT OVERLAY) ===
$show_receipt = false;
$receipt_data = null;

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true && $_SESSION['user_type'] === 'client') {
    $id_pelanggan = $_SESSION['id_pelanggan'];
    
    // Cek pesanan status PENDING
    // Kita ambil detail lengkapnya sekalian untuk ditampilkan di struk
    $query_pending = "
        SELECT 
            p.KODE_PEMESANAN, p.TANGGAL_PESAN, p.TANGGAL_KEDATANGAN, p.STATUS_PEMESANAN,
            pg.NAMA_PEGAWAI,
            c.NAMA_CABANG, c.ALAMAT_CABANG,
            plg.NAMA_PELANGGAN,
            t.TOTAL_PEMBAYARAN,
            (SELECT GROUP_CONCAT(l.NAMA_LAYANAN SEPARATOR ', ') 
             FROM PEMESANAN_LAYANAN pl_rel 
             JOIN LAYANAN l ON pl_rel.ID_LAYANAN = l.ID_LAYANAN 
             WHERE pl_rel.KODE_PEMESANAN = p.KODE_PEMESANAN) as LAYANAN_LIST
        FROM PEMESANAN p
        JOIN PEGAWAI pg ON p.ID_PEGAWAI = pg.ID_PEGAWAI
        JOIN CABANG c ON p.ID_CABANG = c.ID_CABANG
        JOIN PELANGGAN plg ON p.ID_PELANGGAN = plg.ID_PELANGGAN
        LEFT JOIN TRANSAKSI t ON t.ID_PELANGGAN = p.ID_PELANGGAN 
             AND DATE(t.TANGGAL_TRANSAKSI) = p.TANGGAL_PESAN
        WHERE p.ID_PELANGGAN = ? AND p.STATUS_PEMESANAN = 'Pending'
        ORDER BY p.TANGGAL_PESAN DESC LIMIT 1
    ";
    
    $stmt = $conn->prepare($query_pending);
    $stmt->bind_param("s", $id_pelanggan);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $show_receipt = true; // Trigger overlay jika ada pesanan pending
        $receipt_data = $result->fetch_assoc();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ibiza Barbershop</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    
    <style>
        /* === RECEIPT OVERLAY STYLE === */
        .receipt-overlay {
            display: <?php echo $show_receipt ? 'flex' : 'none'; ?>;
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.85); z-index: 9999;
            justify-content: center; align-items: center; backdrop-filter: blur(5px);
        }
        .receipt-card {
            background: #fff; color: #1a1a1a; width: 90%; max-width: 400px;
            padding: 30px; border-radius: 8px; box-shadow: 0 0 50px rgba(212, 175, 55, 0.4);
            position: relative; background-image: radial-gradient(#eee 1px, transparent 1px);
            background-size: 20px 20px; max-height: 90vh; overflow-y: auto;
        }
        .receipt-card::after {
            content: ""; position: absolute; left: 0; bottom: -10px; width: 100%; height: 10px;
            background: radial-gradient(circle, transparent, transparent 50%, #fff 50%, #fff 100%) -7px -8px / 16px 16px repeat-x;
        }
        .receipt-header { text-align: center; border-bottom: 2px dashed #ccc; padding-bottom: 20px; margin-bottom: 20px; }
        .receipt-header h1 { font-family: 'Playfair Display', serif; font-size: 2rem; margin: 0; letter-spacing: 2px; }
        .receipt-header p { font-size: 0.8rem; color: #666; margin: 5px 0 0; }
        .status-badge {
            background: #fff3cd; color: #856404; border: 1px solid #ffeeba;
            padding: 5px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: bold;
            display: inline-block; margin-top: 10px;
        }
        .info-row { display: flex; justify-content: space-between; font-size: 0.85rem; margin-bottom: 8px; color: #333; }
        .info-label { color: #666; }
        .info-value { font-weight: 600; text-align: right; }
        .receipt-divider { border-top: 1px dashed #ccc; margin: 15px 0; }
        .total-row { display: flex; justify-content: space-between; font-size: 1.2rem; font-weight: bold; margin-top: 10px; color: #000; border-top: 2px solid #000; padding-top: 10px; }
        .receipt-footer { text-align: center; margin-top: 30px; font-size: 0.8rem; color: #777; line-height: 1.5; }
        
        .btn-close-receipt {
            background: #1a1a1a; color: #d4af37; border: none; width: 100%; padding: 12px;
            margin-top: 10px; font-weight: bold; cursor: pointer; border-radius: 4px; transition: 0.3s;
        }
        .btn-close-receipt:hover { background: #000; }

        .btn-cancel-order {
            background: transparent; color: #ff4d4d; border: 1px solid #ff4d4d; width: 100%; padding: 10px;
            margin-top: 15px; font-weight: bold; cursor: pointer; border-radius: 4px; transition: 0.3s;
        }
        .btn-cancel-order:hover { background: #ff4d4d; color: #fff; }
    </style>
</head>
<body>

    <?php if ($show_receipt && $receipt_data): ?>
    <div class="receipt-overlay" id="receiptModal">
        <div class="receipt-card">
            <div class="receipt-header">
                <h1>IBIZA</h1>
                <p><?php echo $receipt_data['NAMA_CABANG']; ?></p>
                <div class="status-badge"><i class="fas fa-clock"></i> MENUNGGU KONFIRMASI</div>
            </div>
            <div class="info-row">
                <span class="info-label">Kode Booking:</span>
                <span class="info-value" style="font-family:monospace;"><?php echo $receipt_data['KODE_PEMESANAN']; ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Tanggal:</span>
                <span class="info-value"><?php echo date('d/m/Y', strtotime($receipt_data['TANGGAL_PESAN'])); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Pelanggan:</span>
                <span class="info-value"><?php echo $receipt_data['NAMA_PELANGGAN']; ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Barber:</span>
                <span class="info-value"><?php echo $receipt_data['NAMA_PEGAWAI']; ?></span>
            </div>
            <div class="receipt-divider"></div>
            <div style="font-size:0.85rem; font-weight:bold; margin-bottom:5px;">Layanan:</div>
            <div style="font-size:0.85rem; color:#444; margin-bottom:10px;"><?php echo $receipt_data['LAYANAN_LIST']; ?></div>
            <div class="total-row">
                <span>TOTAL</span>
                <span>Rp <?php echo number_format($receipt_data['TOTAL_PEMBAYARAN'], 0, ',', '.'); ?></span>
            </div>
            <div class="receipt-footer">
                <p><strong>Pesanan Anda sedang diproses.</strong><br>
                Mohon tunggu konfirmasi admin.<br>
                Anda tidak bisa memesan lagi sebelum pesanan ini selesai atau dibatalkan.</p>
            </div>

            <button class="btn-close-receipt" onclick="document.getElementById('receiptModal').style.display='none'">Tutup</button>
            
            <form method="POST" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?');">
                <input type="hidden" name="kode_booking" value="<?php echo $receipt_data['KODE_PEMESANAN']; ?>">
                <button type="submit" name="cancel_booking" class="btn-cancel-order">Batalkan Pesanan</button>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <div class="main-container">
        
        <section id="hero">
            <nav>
                <div class="menu-icon"><i class="fas fa-bars text-gold"></i></div>
                <div class="nav-links">
                    <a href="index.php">Home</a>
                    <a href="contact.php">Contact Us</a>
                    <a href="review.php">Review</a>
                    
                </div>
                
                <div class="auth-buttons">
                    <?php if(isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
                        
                        <?php if($show_receipt): ?>
                            <button onclick="document.getElementById('receiptModal').style.display='flex'" class="btn" style="cursor:pointer;">Lihat Pesanan</button>
                        <?php else: ?>
                            <a href="customer/price_list.php" class="btn">Book Now</a>
                        <?php endif; ?>

                        <a href="auth/logout.php" class="btn" style="border-color:#ff4d4d; color:#ff4d4d;">Logout</a>
                    <?php else: ?>
                        <a href="auth/login.php" class="btn">Admin / Customer Login</a>
                    <?php endif; ?>
                </div>
            </nav>

            <div class="hero-logo">
                <div class="logo-decoration text-gold"><i class="fas fa-crown"></i></div>
                <h1 class="serif-font">IBIZA</h1>
                <div class="icon-center text-gold" style="font-size: 3rem; margin: 10px 0;"><i class="fas fa-cut"></i></div>
                <span class="serif-font">BARBERSHOP</span>
            </div>
        </section>

        <section id="features">
            <div class="features-grid">
                <div class="feature-box"><h3>Barber Profesional</h3><p>Berpengalaman dan terlatih.</p></div>
                <div class="feature-box"><h3>Harga Transparan</h3><p>Tidak ada biaya tersembunyi.</p></div>
                <div class="feature-box"><h3>Walk-in Available</h3><p>Bisa langsung datang.</p></div>
                <div class="feature-box"><h3>Higienis</h3><p>Alat steril dan bersih.</p></div>
            </div>
        </section>

        <section id="contact">
            <h2>CONTACT US</h2>
            <div class="contact-info">
                <div class="contact-item"><i class="fas fa-map-marker-alt"></i><h5>ADDRESS</h5><p>Surabaya, Jawa Timur.</p></div>
                <div class="contact-item"><i class="fas fa-envelope"></i><h5>EMAIL</h5><p>ibizabarbershop@gmail.com</p></div>
                <div class="contact-item"><i class="fas fa-phone-alt"></i><h5>PHONE</h5><p>0896-6800-8800</p></div>
            </div>
            <footer>&copy; Copyright Ibiza Barbershop 2024</footer>
        </section>

    </div>
</body>
</html>