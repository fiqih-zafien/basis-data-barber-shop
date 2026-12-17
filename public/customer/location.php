<?php
session_start();
include '../../includes/config.php';

// Proteksi halaman
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['user_type'] !== 'client') {
    header("Location: ../auth/login.php");
    exit;
}

// Cek apakah ada layanan/produk yang dipilih dari halaman sebelumnya
if (empty($_SESSION['selected_services'])) {
    header("Location: price_list.php");
    exit;
}

// 1. AMBIL DATA CABANG & PISAHKAN BERDASARKAN KOTA
$cabang_surabaya = [];
$cabang_sidoarjo = [];

$cabang_result = $conn->query("SELECT * FROM CABANG ORDER BY NAMA_CABANG ASC");
while ($row = $cabang_result->fetch_assoc()) {
    // Deteksi kota berdasarkan string alamat
    if (stripos($row['ALAMAT_CABANG'], 'Sidoarjo') !== false) {
        $cabang_sidoarjo[] = $row;
    } else {
        $cabang_surabaya[] = $row;
    }
}

// 2. AMBIL DATA PRODUK (Untuk Upselling di Sidebar)
$produk_list = [];
$produk_res = $conn->query("SELECT * FROM PRODUK WHERE STOK_PRODUK > 0 ORDER BY NAMA_PRODUK ASC");
while ($p = $produk_res->fetch_assoc()) {
    $produk_list[] = $p;
}

// 3. HITUNG TOTAL & CEK CART
$cart_items = isset($_SESSION['selected_services']) ? $_SESSION['selected_services'] : [];
$total_bayar = 0;
foreach ($cart_items as $item) {
    $total_bayar += (float)$item['harga'];
}

// Ambil cabang terpilih dari session
$selected_cabang_id = isset($_SESSION['selected_cabang']) ? $_SESSION['selected_cabang'] : '';

// --- HANDLE AJAX REQUEST ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    $action = $_POST['action'];
    
    // Select Cabang
    if ($action === 'select_cabang') {
        $_SESSION['selected_cabang'] = $_POST['id_cabang'];
        echo json_encode(['success' => true]);
        exit;
    }
    
    // Add Product (Unified Cart)
    if ($action === 'add_item') {
        $id = $_POST['id'];
        $nama = $_POST['nama'];
        $harga = $_POST['harga'];
        
        // Cek duplikasi
        $found = false;
        foreach ($_SESSION['selected_services'] as $s) {
            if ($s['id'] === $id) { $found = true; break; }
        }
        
        if (!$found) {
            $_SESSION['selected_services'][] = [
                'id' => $id, 
                'nama' => $nama, 
                'harga' => (float)$harga, 
                'type' => 'product'
            ];
        }
    }
    
    // Remove Item
    if ($action === 'remove_item') {
        $id = $_POST['id'];
        $_SESSION['selected_services'] = array_filter($_SESSION['selected_services'], function($s) use ($id) {
            return $s['id'] !== $id;
        });
        $_SESSION['selected_services'] = array_values($_SESSION['selected_services']); // Re-index
    }
    
    // Recalculate Total
    $new_total = 0;
    foreach ($_SESSION['selected_services'] as $s) $new_total += (float)$s['harga'];
    
    echo json_encode([
        'success' => true,
        'total' => $new_total,
        'count' => count($_SESSION['selected_services']),
        'items' => $_SESSION['selected_services']
    ]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Location - Ibiza Barbershop</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../public/style.css">
    
    <style>
        /* === STYLE TAMBAHAN KHUSUS HALAMAN LOKASI === */
        :root { --gold: #d4af37; --bg-dark: #070707; --card-bg: #151515; --border-color: #222; }
        
        body { 
            background-color: var(--bg-dark); 
            color: #fff; 
            font-family: 'Poppins', sans-serif; 
            padding-top: 80px; 
        }

        /* PERBAIKAN NAVBAR: Menggunakan left:0 dan right:0 agar tidak tertutup scrollbar */
        nav {
            background: rgba(7, 7, 7, 0.95); backdrop-filter: blur(10px);
            position: fixed; 
            top: 0; 
            left: 0; 
            right: 0; /* Ganti width:100% jadi ini */
            height: 80px;
            z-index: 1000; 
            border-bottom: 1px solid var(--border-color);
            padding: 0 50px; /* Tambah padding kiri-kanan biar lebih lega */
            display: flex; 
            justify-content: space-between; 
            align-items: center;
            box-sizing: border-box; /* Pastikan padding dihitung dalam lebar */
        }
        .nav-brand { font-family: 'Playfair Display', serif; font-size: 1.5rem; color: var(--gold); letter-spacing: 2px; font-weight: bold; text-decoration: none; }
        .nav-center a { color: #fff; text-decoration: none; margin: 0 15px; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px; transition: 0.3s; }
        .nav-center a:hover { color: var(--gold); }
        
        /* Tambah margin kanan sedikit untuk tombol logout agar aman */
        .btn-logout { 
            border: 1px solid var(--gold); 
            color: var(--gold); 
            padding: 6px 20px; 
            border-radius: 4px; 
            text-decoration: none; 
            font-size: 0.85rem; 
            transition: 0.3s;
            margin-right: 5px; 
        }
        .btn-logout:hover { background: var(--gold); color: #000; }

        /* === LAYOUT GRID UTAMA === */
        .content-wrapper-location {
            max-width: 1300px;
            margin: 40px auto;
            display: grid;
            grid-template-columns: 1fr 380px; /* Kiri: Lokasi, Kanan: Sidebar */
            gap: 30px;
            padding: 0 20px;
            align-items: start;
        }

        /* --- BAGIAN KIRI: DAFTAR LOKASI --- */
        .location-section h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            margin-bottom: 10px;
            color: #fff;
        }
        
        .location-section p { color: #aaa; margin-bottom: 40px; }

        .city-divider {
            display: flex; align-items: center; gap: 15px; margin: 40px 0 20px;
        }
        .city-divider::after { content: ''; flex: 1; height: 1px; background: #333; }
        .city-divider span { 
            color: var(--gold); font-weight: bold; letter-spacing: 2px; text-transform: uppercase; 
            border: 1px solid var(--gold); padding: 5px 15px; border-radius: 20px; font-size: 0.8rem;
        }

        .location-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        /* KARTU LOKASI */
        .loc-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 25px;
            cursor: pointer;
            transition: 0.3s;
            position: relative;
            display: flex; flex-direction: column; justify-content: space-between;
            min-height: 180px;
        }

        .loc-card:hover { transform: translateY(-5px); border-color: var(--gold); }
        
        /* State Terpilih */
        .loc-card.selected {
            border: 2px solid var(--gold);
            background: rgba(212, 175, 55, 0.1);
            box-shadow: 0 0 15px rgba(212, 175, 55, 0.2);
        }
        .loc-card.selected::after {
            content: '\f00c'; font-family: 'Font Awesome 5 Free'; font-weight: 900;
            position: absolute; top: 10px; right: 10px;
            background: var(--gold); color: #000;
            width: 25px; height: 25px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center; font-size: 0.8rem;
        }

        .loc-name { font-weight: bold; font-size: 1.1rem; color: #fff; margin-bottom: 5px; }
        .loc-address { font-size: 0.85rem; color: #aaa; line-height: 1.5; margin-bottom: 15px; flex-grow: 1; }
        .loc-hours { font-size: 0.75rem; color: var(--gold); display: flex; align-items: center; gap: 5px; }

        /* --- BAGIAN KANAN: SIDEBAR SUMMARY --- */
        .sidebar-summary {
            background: #111;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 25px;
            position: sticky; top: 100px;
        }

        .summary-header {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem; color: var(--gold);
            border-bottom: 1px solid #333;
            padding-bottom: 15px; margin-bottom: 20px;
        }

        .cart-list { max-height: 300px; overflow-y: auto; margin-bottom: 20px; padding-right: 5px; }
        
        .cart-item {
            display: flex; justify-content: space-between; align-items: center;
            background: #1a1a1a; padding: 10px 15px; border-radius: 5px; margin-bottom: 8px;
            border: 1px solid #333; font-size: 0.9rem;
        }
        
        .item-left strong { display: block; color: #fff; }
        .item-left small { color: #777; font-size: 0.75rem; }
        
        .btn-remove { background: none; border: none; color: #ff4d4d; cursor: pointer; }

        /* Add Product Section */
        .add-product-box {
            background: #1a1a1a; padding: 15px; border-radius: 5px; border: 1px dashed #444; margin-bottom: 20px;
        }
        .add-product-box h5 { margin: 0 0 10px 0; color: #aaa; font-size: 0.85rem; }
        .product-select-group { display: flex; gap: 10px; }
        .product-select-group select {
            flex: 1; background: #000; border: 1px solid #444; color: #fff; padding: 8px; border-radius: 4px; font-size: 0.85rem;
        }
        .btn-add-mini {
            background: var(--gold); border: none; color: #000; padding: 0 15px; border-radius: 4px; cursor: pointer; font-weight: bold;
        }

        /* Totals */
        .summary-total {
            border-top: 1px solid #333; padding-top: 15px; margin-top: 10px;
            display: flex; justify-content: space-between; align-items: center;
            font-size: 1.2rem; font-weight: bold; color: #fff;
        }

        .btn-continue {
            display: block; width: 100%; text-align: center;
            background: var(--gold); color: #000;
            padding: 15px; border-radius: 5px; margin-top: 20px;
            font-weight: bold; text-decoration: none; text-transform: uppercase;
            transition: 0.3s; border: none; cursor: pointer;
        }
        .btn-continue:hover { background: #fff; }
        .btn-continue:disabled { background: #333; color: #666; cursor: not-allowed; }

        /* Responsive */
        @media (max-width: 900px) {
            .content-wrapper-location { grid-template-columns: 1fr; }
            .sidebar-summary { position: static; margin-top: 40px; }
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

    <div class="content-wrapper-location">
        
        <div class="location-section">
            <h2>Pilih Lokasi</h2>
            <p>Silakan pilih cabang terdekat untuk layanan Anda.</p>

            <?php if (!empty($cabang_surabaya)): ?>
            <div class="city-divider"><span>Surabaya</span></div>
            <div class="location-grid">
                <?php foreach ($cabang_surabaya as $cabang): ?>
                <div class="loc-card <?php echo ($selected_cabang_id == $cabang['ID_CABANG']) ? 'selected' : ''; ?>" 
                     onclick="selectCabang('<?php echo $cabang['ID_CABANG']; ?>')"
                     id="card-<?php echo $cabang['ID_CABANG']; ?>">
                    
                    <div class="loc-name"><?php echo $cabang['NAMA_CABANG']; ?></div>
                    <div class="loc-address"><?php echo $cabang['ALAMAT_CABANG']; ?></div>
                    <div class="loc-hours"><i class="far fa-clock"></i> <?php echo $cabang['JAM_OPRASIONAL']; ?></div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <?php if (!empty($cabang_sidoarjo)): ?>
            <div class="city-divider"><span>Sidoarjo</span></div>
            <div class="location-grid">
                <?php foreach ($cabang_sidoarjo as $cabang): ?>
                <div class="loc-card <?php echo ($selected_cabang_id == $cabang['ID_CABANG']) ? 'selected' : ''; ?>" 
                     onclick="selectCabang('<?php echo $cabang['ID_CABANG']; ?>')"
                     id="card-<?php echo $cabang['ID_CABANG']; ?>">
                    
                    <div class="loc-name"><?php echo $cabang['NAMA_CABANG']; ?></div>
                    <div class="loc-address"><?php echo $cabang['ALAMAT_CABANG']; ?></div>
                    <div class="loc-hours"><i class="far fa-clock"></i> <?php echo $cabang['JAM_OPRASIONAL']; ?></div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <aside class="sidebar-summary">
            <div class="summary-header">Ringkasan Pesanan</div>
            
            <div class="cart-list" id="cartList">
                <?php foreach ($cart_items as $item): ?>
                <div class="cart-item">
                    <div class="item-left">
                        <strong><?php echo $item['nama']; ?></strong>
                        <small><?php echo ucfirst($item['type']); ?></small>
                    </div>
                    <div class="item-right">
                        <span style="color:var(--gold); margin-right:10px;">
                            Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?>
                        </span>
                        <button class="btn-remove" onclick="removeItem('<?php echo $item['id']; ?>')"><i class="fas fa-times"></i></button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="add-product-box">
                <h5>Tambah Produk?</h5>
                <div class="product-select-group">
                    <select id="upsellProduct">
                        <option value="">-- Pilih Produk --</option>
                        <?php foreach ($produk_list as $prod): ?>
                        <option value="<?php echo $prod['ID_PRODUK']; ?>" 
                                data-nama="<?php echo $prod['NAMA_PRODUK']; ?>" 
                                data-harga="<?php echo $prod['HARGA_PRODUK']; ?>">
                            <?php echo $prod['NAMA_PRODUK']; ?> (+<?php echo number_format($prod['HARGA_PRODUK']/1000, 0); ?>k)
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <button class="btn-add-mini" onclick="addUpsell()"><i class="fas fa-plus"></i></button>
                </div>
            </div>

            <div class="summary-total">
                <span>Total</span>
                <span id="totalDisplay">Rp <?php echo number_format($total_bayar, 0, ',', '.'); ?></span>
            </div>

            <button id="btnLanjut" class="btn-continue" onclick="goToTransaction()" <?php echo empty($selected_cabang_id) ? 'disabled' : ''; ?>>
                LANJUT PEMBAYARAN <i class="fas fa-arrow-right"></i>
            </button>
        </aside>

    </div>

    <script>
        function formatIDR(num) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(num);
        }

        // 1. Fungsi Pilih Cabang (Visual & Ajax)
        function selectCabang(idCabang) {
            // Hapus kelas selected dari semua kartu
            document.querySelectorAll('.loc-card').forEach(el => el.classList.remove('selected'));
            
            // Tambah kelas selected ke kartu yang diklik
            document.getElementById('card-' + idCabang).classList.add('selected');
            
            // Aktifkan tombol lanjut
            document.getElementById('btnLanjut').disabled = false;

            // Simpan ke session via AJAX
            const formData = new URLSearchParams();
            formData.append('action', 'select_cabang');
            formData.append('id_cabang', idCabang);

            fetch('location.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: formData.toString()
            });
        }

        // 2. Fungsi Hapus Item dari Sidebar
        function removeItem(idItem) {
            const formData = new URLSearchParams();
            formData.append('action', 'remove_item');
            formData.append('id', idItem);

            fetch('location.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: formData.toString()
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    renderCart(data.items, data.total);
                    if(data.count === 0) {
                        alert("Keranjang kosong, kembali ke pricelist?");
                        window.location.href = 'price_list.php';
                    }
                }
            });
        }

        // 3. Fungsi Tambah Produk (Upselling)
        function addUpsell() {
            const select = document.getElementById('upsellProduct');
            const selectedOption = select.options[select.selectedIndex];
            
            if (select.value === "") return;

            const id = select.value;
            const nama = selectedOption.getAttribute('data-nama');
            const harga = selectedOption.getAttribute('data-harga');

            const formData = new URLSearchParams();
            formData.append('action', 'add_item');
            formData.append('id', id);
            formData.append('nama', nama);
            formData.append('harga', harga);

            fetch('location.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: formData.toString()
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    renderCart(data.items, data.total);
                    select.value = ""; // Reset dropdown
                }
            });
        }

        // 4. Render Ulang Cart (Tanpa Refresh)
        function renderCart(items, total) {
            const listContainer = document.getElementById('cartList');
            listContainer.innerHTML = '';

            items.forEach(item => {
                listContainer.innerHTML += `
                <div class="cart-item">
                    <div class="item-left">
                        <strong>${item.nama}</strong>
                        <small>${item.type.charAt(0).toUpperCase() + item.type.slice(1)}</small>
                    </div>
                    <div class="item-right">
                        <span style="color:var(--gold); margin-right:10px;">
                            ${formatIDR(item.harga)}
                        </span>
                        <button class="btn-remove" onclick="removeItem('${item.id}')"><i class="fas fa-times"></i></button>
                    </div>
                </div>`;
            });

            document.getElementById('totalDisplay').innerText = formatIDR(total);
        }

        // 5. Tombol Lanjut
        function goToTransaction() {
            window.location.href = 'transaction.php';
        }
    </script>

</body>
</html>