<?php
session_start();
include '../../includes/config.php';

// Proteksi halaman
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['user_type'] !== 'client') {
    header("Location: ../auth/login.php");
    exit;
}

// Cek data session
if (empty($_SESSION['selected_services']) && empty($_SESSION['selected_products'])) {
    header("Location: price_list.php");
    exit;
}

// ==============================================================================
// 🧹 FITUR AUTO-CLEAN: PISAHKAN PRODUK & LAYANAN AGAR TIDAK ERROR
// ==============================================================================
$clean_services = [];
$clean_products = isset($_SESSION['selected_products']) ? $_SESSION['selected_products'] : [];

if (!empty($_SESSION['selected_services'])) {
    foreach ($_SESSION['selected_services'] as $item) {
        // Cek apakah item ini sebenarnya adalah PRODUK (dari price_list.php)
        if (isset($item['type']) && $item['type'] === 'product') {
            // Pindahkan ke array produk
            $found = false;
            foreach ($clean_products as &$cp) {
                if ($cp['id'] === $item['id']) {
                    $cp['qty'] += 1;
                    $cp['total'] += $item['harga'];
                    $found = true; break;
                }
            }
            if (!$found) {
                $clean_products[] = [
                    'id' => $item['id'],
                    'nama' => $item['nama'],
                    'harga' => $item['harga'],
                    'qty' => 1,
                    'total' => $item['harga']
                ];
            }
        } else {
            // Jika type 'service' atau tidak ada type, anggap Layanan
            $clean_services[] = $item;
        }
    }
}

// Simpan kembali data yang sudah rapi ke Session
$_SESSION['selected_services'] = $clean_services;
$_SESSION['selected_products'] = $clean_products;

// ==============================================================================
// 🛡️ VALIDASI DATA (SEKARANG AMAN KARENA SUDAH DIPISAH)
// ==============================================================================
$valid_layanan = [];
$q_lay = $conn->query("SELECT ID_LAYANAN FROM LAYANAN");
while ($r = $q_lay->fetch_assoc()) { $valid_layanan[] = $r['ID_LAYANAN']; }

foreach ($_SESSION['selected_services'] as $srv) {
    if (!in_array($srv['id'], $valid_layanan)) {
        // Hanya reset jika benar-benar ID ngawur (bukan produk)
        unset($_SESSION['selected_services']);
        echo "<script>
            alert('⚠️ Ada perubahan data layanan. Mohon pilih layanan kembali.');
            window.location.href = 'price_list.php';
        </script>";
        exit;
    }
}
// ==============================================================================

$selected_services = $_SESSION['selected_services'];
$selected_products = $_SESSION['selected_products'];
$selected_cabang = isset($_SESSION['selected_cabang']) ? $_SESSION['selected_cabang'] : '';

// Jika cabang belum dipilih (misal user bypass url), kembalikan ke location
if(empty($selected_cabang)) {
    header("Location: location.php");
    exit;
}

// Hitung Total
$total_services = 0;
foreach ($selected_services as $service) {
    $total_services += (float)$service['harga'];
}

$total_products = 0;
foreach ($selected_products as $product) {
    $total_products += (float)$product['total'];
}

$grand_total = $total_services + $total_products;

// Ambil Data Pegawai sesuai Cabang
$pegawai_stmt = $conn->prepare("SELECT ID_PEGAWAI, NAMA_PEGAWAI FROM PEGAWAI WHERE STATUS_PEGAWAI = 'Aktif' AND ID_CABANG = ? ORDER BY NAMA_PEGAWAI ASC");
$pegawai_stmt->bind_param("s", $selected_cabang);
$pegawai_stmt->execute();
$pegawai_result = $pegawai_stmt->get_result();

$pegawai_list = [];
while ($row = $pegawai_result->fetch_assoc()) {
    $pegawai_list[] = $row;
}

// Ambil Info Cabang
$cabang_stmt = $conn->prepare("SELECT ID_CABANG, NAMA_CABANG, ALAMAT_CABANG FROM CABANG WHERE ID_CABANG = ?");
$cabang_stmt->bind_param("s", $selected_cabang);
$cabang_stmt->execute();
$cabang_info = $cabang_stmt->get_result()->fetch_assoc();

// --- HANDLE PROCESS TRANSACTION ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'process') {
    $id_pegawai = $_POST['id_pegawai'] ?? '';
    $tanggal_kedatangan = $_POST['tanggal_kedatangan'] ?? '';
    
    if (empty($id_pegawai) || empty($tanggal_kedatangan)) {
        $error = '❌ Harap lengkapi semua data (Barber & Tanggal)!';
    } else {
        $conn->begin_transaction();
        try {
            // 1. Generate ID Pemesanan
            $stmt = $conn->prepare("SELECT MAX(CAST(SUBSTRING(KODE_PEMESANAN, 4) AS UNSIGNED)) as max_id FROM PEMESANAN");
            $stmt->execute();
            $next_id = ($stmt->get_result()->fetch_assoc()['max_id'] ?? 0) + 1;
            $kode_pemesanan = 'PEM' . str_pad($next_id, 3, '0', STR_PAD_LEFT);
            
            // 2. Insert PEMESANAN
            $tgl_pesan = date('Y-m-d');
            $ins_pemesanan = $conn->prepare("INSERT INTO PEMESANAN (KODE_PEMESANAN, ID_PEGAWAI, ID_PELANGGAN, ID_CABANG, TANGGAL_PESAN, TANGGAL_KEDATANGAN, STATUS_PEMESANAN) VALUES (?, ?, ?, ?, ?, ?, 'Pending')");
            $ins_pemesanan->bind_param("ssssss", $kode_pemesanan, $id_pegawai, $_SESSION['id_pelanggan'], $selected_cabang, $tgl_pesan, $tanggal_kedatangan);
            $ins_pemesanan->execute();
            
            // 3. Insert PEMESANAN_LAYANAN
            if (!empty($selected_services)) {
                $ins_layanan = $conn->prepare("INSERT INTO PEMESANAN_LAYANAN (ID_LAYANAN, KODE_PEMESANAN) VALUES (?, ?)");
                foreach ($selected_services as $srv) {
                    $ins_layanan->bind_param("ss", $srv['id'], $kode_pemesanan);
                    $ins_layanan->execute();
                }
            }
            
            // 4. Insert PELANGGAN_MEMBELI (Produk)
            if (!empty($selected_products)) {
                $ins_produk = $conn->prepare("INSERT INTO PELANGGAN_MEMBELI (ID_PELANGGAN, ID_PRODUK) VALUES (?, ?)");
                foreach ($selected_products as $prod) {
                    // Cek duplikasi
                    $cek = $conn->query("SELECT * FROM PELANGGAN_MEMBELI WHERE ID_PELANGGAN = '{$_SESSION['id_pelanggan']}' AND ID_PRODUK = '{$prod['id']}'");
                    if ($cek->num_rows == 0) {
                        $ins_produk->bind_param("ss", $_SESSION['id_pelanggan'], $prod['id']);
                        $ins_produk->execute();
                    }
                    // Update Stok
                    $conn->query("UPDATE PRODUK SET STOK_PRODUK = STOK_PRODUK - {$prod['qty']} WHERE ID_PRODUK = '{$prod['id']}'");
                }
            }
            
            // 5. Generate ID Transaksi
            $stmt_trx = $conn->prepare("SELECT MAX(CAST(SUBSTRING(ID_TRANSAKSI, 4) AS UNSIGNED)) as max_id FROM TRANSAKSI");
            $stmt_trx->execute();
            $next_trx = ($stmt_trx->get_result()->fetch_assoc()['max_id'] ?? 0) + 1;
            $id_transaksi = 'TRX' . str_pad($next_trx, 3, '0', STR_PAD_LEFT);
            
            // 6. Insert TRANSAKSI
            $tgl_transaksi = date('Y-m-d');
            $ins_transaksi = $conn->prepare("INSERT INTO TRANSAKSI (ID_TRANSAKSI, ID_PELANGGAN, ID_PEGAWAI, ID_CABANG, TANGGAL_TRANSAKSI, TOTAL_PEMBAYARAN) VALUES (?, ?, ?, ?, ?, ?)");
            $ins_transaksi->bind_param("sssssd", $id_transaksi, $_SESSION['id_pelanggan'], $id_pegawai, $selected_cabang, $tgl_transaksi, $grand_total);
            $ins_transaksi->execute();
            
            $conn->commit();
            
            // Bersihkan Cart
            unset($_SESSION['selected_services']);
            unset($_SESSION['selected_cabang']);
            unset($_SESSION['selected_products']);
            
            header("Location: ../index.php?show_receipt=true");
            exit;
            
        } catch (Exception $e) {
            $conn->rollback();
            $error = '❌ Gagal memproses transaksi: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi - IBIZA Barbershop</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../public/style.css">
    
    <style>
        :root { --gold: #d4af37; --bg-dark: #070707; --card-bg: #151515; --border-color: #222; }
        body { background-color: var(--bg-dark); color: #fff; font-family: 'Poppins', sans-serif; padding-top: 80px; }

        nav {
            background: rgba(7, 7, 7, 0.95); backdrop-filter: blur(10px);
            position: fixed; top: 0; left: 0; right: 0; height: 80px;
            z-index: 1000; border-bottom: 1px solid var(--border-color);
            padding: 0 40px; display: flex; justify-content: space-between; align-items: center;
        }
        .nav-brand { font-family: 'Playfair Display', serif; font-size: 1.5rem; color: var(--gold); letter-spacing: 2px; font-weight: bold; text-decoration: none; }
        .nav-center a { color: #fff; text-decoration: none; margin: 0 15px; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px; transition: 0.3s; }
        .nav-center a:hover { color: var(--gold); }
        .btn-logout { border: 1px solid var(--gold); color: var(--gold); padding: 6px 15px; border-radius: 4px; text-decoration: none; font-size: 0.85rem; transition: 0.3s; }
        .btn-logout:hover { background: var(--gold); color: #000; }

        .checkout-wrapper {
            max-width: 1200px; margin: 40px auto; padding: 0 20px;
            display: grid; grid-template-columns: 1fr 400px; gap: 40px; align-items: start;
        }

        .checkout-form h1 { font-family: 'Playfair Display', serif; font-size: 2.5rem; margin-bottom: 30px; color: #fff; }

        .form-section { background: var(--card-bg); border: 1px solid var(--border-color); padding: 30px; border-radius: 10px; margin-bottom: 30px; }
        .section-title { font-size: 1.2rem; color: var(--gold); margin-bottom: 20px; border-bottom: 1px solid #333; padding-bottom: 10px; display: flex; align-items: center; gap: 10px; }

        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: #ccc; font-size: 0.9rem; }
        .form-control { width: 100%; padding: 12px; background: #000; border: 1px solid #333; color: #fff; border-radius: 5px; font-family: 'Poppins', sans-serif; transition: 0.3s; }
        .form-control:focus { outline: none; border-color: var(--gold); }

        .payment-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 15px; }
        .payment-option { background: #000; border: 1px solid #333; padding: 15px; border-radius: 8px; cursor: pointer; text-align: center; transition: 0.3s; position: relative; }
        .payment-option:hover { border-color: #666; }
        .payment-option input { position: absolute; opacity: 0; }
        .payment-option.active { border-color: var(--gold); background: rgba(212, 175, 55, 0.1); }
        .payment-option.active::after { content: '\f00c'; font-family: 'Font Awesome 5 Free'; font-weight: 900; position: absolute; top: -10px; right: -10px; background: var(--gold); color: #000; width: 25px; height: 25px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; }
        .pay-icon { font-size: 1.5rem; margin-bottom: 5px; color: #aaa; }
        .payment-option.active .pay-icon { color: var(--gold); }

        .sidebar-summary { background: #111; border: 1px solid var(--gold); border-radius: 10px; padding: 25px; position: sticky; top: 100px; box-shadow: 0 0 20px rgba(0,0,0,0.5); }
        .summary-header { text-align: center; margin-bottom: 20px; border-bottom: 1px dashed #444; padding-bottom: 15px; }
        .summary-header h3 { font-family: 'Playfair Display', serif; color: #fff; }
        
        .order-details { margin-bottom: 20px; }
        .detail-row { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 0.9rem; color: #ccc; }
        .detail-row.bold { font-weight: bold; color: #fff; margin-top: 15px; font-size: 1.1rem; }

        .location-info { background: #1a1a1a; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 0.85rem; color: #ccc; border-left: 3px solid var(--gold); }
        .customer-info-box { margin-top: 20px; padding-top: 20px; border-top: 1px dashed #444; font-size: 0.85rem; color: #777; }

        .btn-pay { width: 100%; background: var(--gold); color: #000; padding: 15px; border: none; border-radius: 5px; font-weight: bold; font-size: 1rem; cursor: pointer; transition: 0.3s; margin-top: 20px; text-transform: uppercase; }
        .btn-pay:hover { background: #fff; transform: translateY(-2px); }

        .alert-error { background: rgba(255, 0, 0, 0.2); border: 1px solid red; color: #ffcccc; padding: 15px; border-radius: 5px; margin-bottom: 20px; }

        @media (max-width: 900px) {
            .checkout-wrapper { grid-template-columns: 1fr; }
            .sidebar-summary { position: static; }
            .nav-center { display: none; }
        }
    </style>
</head>
<body>

    <nav>
        <a href="../index.php" class="nav-brand">IBIZA</a>
        <div class="nav-center">
            <a href="../index.php">Home</a>
            <a href="client_dashboard.php">Dashboard</a>
            <a href="../contact.php">Contact</a>
        </div>
        <a href="../auth/logout.php" class="btn-logout">Logout</a>
    </nav>

    <div class="checkout-wrapper">
        <div class="checkout-form">
            <h1>Checkout</h1>
            <?php if (!empty($error)): ?>
                <div class="alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="" id="trxForm">
                <input type="hidden" name="action" value="process">

                <div class="form-section">
                    <div class="section-title"><i class="fas fa-calendar-alt"></i> Jadwal & Barber</div>
                    <div class="form-group">
                        <label for="id_pegawai">Pilih Barber / Staff (di <?php echo $cabang_info['NAMA_CABANG']; ?>)</label>
                        <select name="id_pegawai" id="id_pegawai" class="form-control" required>
                            <option value="">-- Pilih Barber --</option>
                            <?php if(!empty($pegawai_list)): ?>
                                <?php foreach ($pegawai_list as $pgw): ?>
                                    <option value="<?php echo $pgw['ID_PEGAWAI']; ?>"><?php echo $pgw['NAMA_PEGAWAI']; ?></option>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="" disabled>Belum ada barber di cabang ini</option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="tanggal_kedatangan">Tanggal Kedatangan</label>
                        <input type="date" name="tanggal_kedatangan" id="tanggal_kedatangan" class="form-control" min="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                </div>

                <div class="form-section">
                    <div class="section-title"><i class="fas fa-wallet"></i> Metode Pembayaran</div>
                    <div class="payment-grid">
                        <label class="payment-option active" onclick="selectPayment(this)">
                            <input type="radio" name="metode_pembayaran" value="Tunai" checked>
                            <div class="pay-icon"><i class="fas fa-money-bill-wave"></i></div>
                            <span>Tunai</span>
                        </label>
                        <label class="payment-option" onclick="selectPayment(this)">
                            <input type="radio" name="metode_pembayaran" value="QRIS">
                            <div class="pay-icon"><i class="fas fa-qrcode"></i></div>
                            <span>QRIS</span>
                        </label>
                        <label class="payment-option" onclick="selectPayment(this)">
                            <input type="radio" name="metode_pembayaran" value="Debit">
                            <div class="pay-icon"><i class="far fa-credit-card"></i></div>
                            <span>Debit</span>
                        </label>
                        <label class="payment-option" onclick="selectPayment(this)">
                            <input type="radio" name="metode_pembayaran" value="Transfer">
                            <div class="pay-icon"><i class="fas fa-university"></i></div>
                            <span>Transfer</span>
                        </label>
                    </div>
                </div>
            </form>
        </div>

        <div class="sidebar-summary">
            <div class="summary-header"><h3>Order Summary</h3></div>
            <div class="location-info">
                <strong><i class="fas fa-map-marker-alt"></i> <?php echo $cabang_info['NAMA_CABANG']; ?></strong><br>
                <?php echo $cabang_info['ALAMAT_CABANG']; ?>
            </div>
            <div class="order-details">
                <?php foreach ($selected_services as $srv): ?>
                <div class="detail-row">
                    <span><?php echo $srv['nama']; ?></span>
                    <span>Rp <?php echo number_format($srv['harga'], 0, ',', '.'); ?></span>
                </div>
                <?php endforeach; ?>
                <?php if (!empty($selected_products)): ?>
                    <div style="border-top:1px dashed #333; margin:10px 0;"></div>
                    <?php foreach ($selected_products as $prd): ?>
                    <div class="detail-row">
                        <span><?php echo $prd['nama']; ?> (x<?php echo $prd['qty']; ?>)</span>
                        <span>Rp <?php echo number_format($prd['total'], 0, ',', '.'); ?></span>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                <div style="border-top:1px solid #444; margin-top:15px;"></div>
                <div class="detail-row bold">
                    <span>TOTAL BAYAR</span>
                    <span style="color:var(--gold);">Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></span>
                </div>
            </div>
            <div class="customer-info-box">
                <i class="fas fa-user"></i> Pelanggan:<br>
                <strong><?php echo $_SESSION['nama_pelanggan']; ?></strong><br>
                <small><?php echo $_SESSION['no_hp_pelanggan']; ?></small>
            </div>
            <button type="submit" form="trxForm" class="btn-pay">Konfirmasi Booking <i class="fas fa-check-circle"></i></button>
            <div style="text-align:center; margin-top:15px;"><a href="location.php" style="color:#666; font-size:0.8rem; text-decoration:none;">&laquo; Kembali ubah lokasi</a></div>
        </div>
    </div>

    <script>
        function selectPayment(element) {
            document.querySelectorAll('.payment-option').forEach(el => el.classList.remove('active'));
            element.classList.add('active');
            element.querySelector('input').checked = true;
        }
    </script>
</body>
</html>