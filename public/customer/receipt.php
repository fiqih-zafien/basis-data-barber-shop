<?php
session_start();
// Mundur 2 langkah untuk keluar dari public/customer ke root
include '../../includes/config.php';

// Proteksi halaman login
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['user_type'] !== 'client') {
    header("Location: ../auth/login.php");
    exit;
}

// === LOGIKA BLOKIR PESANAN ===
$id_pelanggan = $_SESSION['id_pelanggan'];
// Cek status pending
$check_pending = $conn->query("SELECT KODE_PEMESANAN FROM PEMESANAN WHERE ID_PELANGGAN = '$id_pelanggan' AND STATUS_PEMESANAN = 'Pending'");

if ($check_pending->num_rows > 0) {
    echo "<script>
        alert('Anda memiliki pesanan yang belum dikonfirmasi. Mohon tunggu.');
        window.location.href = '../index.php';
    </script>";
    exit;
}
// === END LOGIKA BLOKIR ===

// === 1. CONFIG GAMBAR ===
$image_map = [
    'L001' => 'https://images.unsplash.com/photo-1621605815971-fbc98d665033?w=200&h=200&fit=crop',
    'L002' => 'https://images.unsplash.com/photo-1560869713-7d0a29430803?w=200&h=200&fit=crop',
    'L003' => 'https://images.unsplash.com/photo-1503951914875-452162b0f3f1?w=200&h=200&fit=crop',
    'L004' => 'https://images.unsplash.com/photo-1562004760-aceed7bb0fe3?w=200&h=200&fit=crop',
    'L005' => 'https://images.unsplash.com/photo-1620916297397-a4a5402a3c6c?w=200&h=200&fit=crop',
    'L006' => 'https://images.unsplash.com/photo-1522337660859-02fbefca4702?w=200&h=200&fit=crop',
    'P001' => 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=200&h=200&fit=crop',
    'P002' => 'https://images.unsplash.com/photo-1629198728522-8324546eb82e?w=200&h=200&fit=crop',
    'P003' => 'https://images.unsplash.com/photo-1594913785237-47b2ae601d29?w=200&h=200&fit=crop',
    'P004' => 'https://images.unsplash.com/photo-1595995400612-92e62055ca96?w=200&h=200&fit=crop',
];
$default_img = 'https://images.unsplash.com/photo-1585747860715-2ba37e788b70?w=200&h=200&fit=crop';

// 2. AMBIL DATA DARI DB
$layanan_list = [];
$layanan_result = $conn->query("SELECT ID_LAYANAN, NAMA_LAYANAN, HARGA_LAYANAN FROM LAYANAN ORDER BY NAMA_LAYANAN ASC");
if ($layanan_result) {
    while ($row = $layanan_result->fetch_assoc()) {
        $row['IMG'] = isset($image_map[$row['ID_LAYANAN']]) ? $image_map[$row['ID_LAYANAN']] : $default_img;
        $layanan_list[] = $row;
    }
}

$produk_list = [];
$produk_result = $conn->query("SELECT ID_PRODUK, NAMA_PRODUK, HARGA_PRODUK, STOK_PRODUK FROM PRODUK WHERE STOK_PRODUK > 0 ORDER BY NAMA_PRODUK ASC");
if ($produk_result) {
    while ($row = $produk_result->fetch_assoc()) {
        $row['IMG'] = isset($image_map[$row['ID_PRODUK']]) ? $image_map[$row['ID_PRODUK']] : $default_img;
        $produk_list[] = $row;
    }
}

// 3. HITUNG CART
$selected_services = isset($_SESSION['selected_services']) ? $_SESSION['selected_services'] : [];
$total_harga = 0;
foreach ($selected_services as $service) {
    $total_harga += (float)$service['harga'];
}
$cart_count = count($selected_services);

// 4. HANDLE AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    if (!isset($_SESSION['selected_services'])) $_SESSION['selected_services'] = [];
    
    $action = $_POST['action'];
    $id = $_POST['id_item'] ?? '';      
    $nama = $_POST['nama_item'] ?? '';
    $harga = $_POST['harga_item'] ?? 0;
    $type = $_POST['type_item'] ?? 'service'; 
    
    if ($action === 'add') {
        $found = false;
        foreach ($_SESSION['selected_services'] as $s) {
            if ($s['id'] === $id) { $found = true; break; }
        }
        if (!$found) {
            $_SESSION['selected_services'][] = [
                'id' => $id, 
                'nama' => $nama, 
                'harga' => (float)$harga,
                'type' => $type
            ];
        }
    } elseif ($action === 'remove') {
        $_SESSION['selected_services'] = array_filter($_SESSION['selected_services'], function($s) use ($id) {
            return $s['id'] !== $id;
        });
        $_SESSION['selected_services'] = array_values($_SESSION['selected_services']);
    }
    
    $total = 0;
    foreach ($_SESSION['selected_services'] as $s) $total += (float)$s['harga'];
    
    echo json_encode([
        'success' => true, 
        'total' => $total, 
        'count' => count($_SESSION['selected_services'])
    ]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pricelist & Booking - Ibiza Barbershop</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../public/style.css">
    
    <style>
        :root { --gold: #d4af37; --bg-dark: #070707; --accent: #2fa0ff; --text-muted: #aaa; --card-bg: #151515; }
        * { box-sizing: border-box; }
        body { background-color: var(--bg-dark); color: #fff; font-family: 'Poppins', sans-serif; margin: 0; padding-top: 80px; overflow-x: hidden; }

        nav {
            background: rgba(7, 7, 7, 0.95); backdrop-filter: blur(10px);
            position: fixed; top: 0; left: 0; width: 100%; height: 80px;
            z-index: 1000; border-bottom: 1px solid #222;
            padding: 0 40px; display: flex; justify-content: space-between; align-items: center;
        }
        .nav-brand { font-family: 'Playfair Display', serif; font-size: 1.5rem; color: var(--gold); letter-spacing: 2px; font-weight: bold; text-decoration: none; }
        .nav-center { display: flex; gap: 30px; }
        .nav-center a { color: #fff; text-decoration: none; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px; transition: 0.3s; }
        .nav-center a:hover { color: var(--gold); }
        .nav-right { display: flex; align-items: center; gap: 20px; }
        
        .cart-toggle-btn { position: relative; cursor: pointer; font-size: 1.2rem; color: var(--gold); padding: 10px; transition: 0.3s; }
        .cart-toggle-btn:hover { color: #fff; transform: scale(1.1); }
        .cart-badge { position: absolute; top: 0; right: 0; background: #ff4d4d; color: white; font-size: 0.7rem; width: 18px; height: 18px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; }
        .btn-logout { border: 1px solid var(--gold); color: var(--gold); padding: 6px 15px; border-radius: 4px; text-decoration: none; font-size: 0.85rem; transition: 0.3s; }
        .btn-logout:hover { background: var(--gold); color: #000; }

        .main-container { max-width: 1200px; margin: 0 auto; padding: 40px 20px; }
        .section-header { text-align: left; margin: 50px 0 30px; border-bottom: 1px solid #333; padding-bottom: 15px; }
        .section-header h3 { color: var(--gold); font-size: 0.9rem; letter-spacing: 3px; text-transform: uppercase; margin: 0 0 5px; }
        .section-header h2 { font-family: 'Playfair Display', serif; font-size: 2rem; color: #fff; margin: 0; }
        .blue-dashed-box { border: 2px dashed rgba(47,160,255,0.2); border-radius: 12px; padding: 30px; background: rgba(255, 255, 255, 0.02); margin-bottom: 50px; }
        .price-item { display: flex; align-items: center; padding: 20px 0; border-bottom: 1px dotted rgba(255,255,255,0.1); }
        .price-item:last-child { border-bottom: none; }
        .item-thumb { width: 70px; height: 70px; border-radius: 10px; object-fit: cover; margin-right: 20px; border: 1px solid #333; }
        .item-content { flex: 1; display: flex; justify-content: space-between; align-items: center; }
        .item-info h4 { margin: 0 0 5px 0; font-family: 'Playfair Display', serif; font-size: 1.2rem; color: #fff; }
        .item-info span { font-size: 0.85rem; color: var(--text-muted); }
        .item-action { text-align: right; min-width: 120px; }
        .price-tag { display: block; color: var(--gold); font-weight: bold; font-size: 1.1rem; margin-bottom: 5px; }
        .btn-select { background: transparent; border: 1px solid var(--accent); color: var(--accent); padding: 5px 15px; border-radius: 20px; font-size: 0.8rem; cursor: pointer; transition: 0.3s; }
        .btn-select:hover { background: var(--accent); color: #fff; }
        .promo-box { background: linear-gradient(90deg, #ffc107 0%, #ffdb6e 100%); border-radius: 12px; overflow: hidden; display: flex; margin: 60px 0; color: #000; }
        .promo-content { padding: 50px; flex: 1; display: flex; flex-direction: column; justify-content: center; text-align: left; }
        .promo-image { width: 40%; background: url('https://images.unsplash.com/photo-1620916566398-39f1143ab7be?q=80&w=1000') center/cover; }
        .cart-sidebar { position: fixed; top: 0; right: 0; width: 400px; height: 100vh; background: #111; border-left: 1px solid #333; box-shadow: -10px 0 30px rgba(0,0,0,0.8); transform: translateX(100%); transition: transform 0.3s ease-in-out; z-index: 2000; display: flex; flex-direction: column; }
        .cart-sidebar.open { transform: translateX(0); }
        .cart-header-bar { padding: 20px; background: #000; border-bottom: 1px solid #333; display: flex; justify-content: space-between; align-items: center; }
        .close-cart-btn { background: none; border: none; color: #fff; font-size: 1.5rem; cursor: pointer; }
        .cart-body { flex: 1; overflow-y: auto; padding: 20px; }
        .cart-footer { padding: 20px; background: #000; border-top: 1px solid #333; }
        .cart-item { background: #1a1a1a; padding: 15px; border-radius: 8px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center; border: 1px solid #333; }
        .btn-remove { color: #ff4d4d; background: none; border: none; cursor: pointer; }
        .btn-checkout { width: 100%; background: var(--gold); color: #000; padding: 15px; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; }
        .btn-checkout:disabled { background: #333; color: #777; cursor: not-allowed; }
        .overlay-bg { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 1500; opacity: 0; visibility: hidden; transition: 0.3s; }
        .overlay-bg.active { opacity: 1; visibility: visible; }
        .footer { border-top: 1px solid #222; padding-top: 40px; margin-top: 60px; display: flex; justify-content: space-between; flex-wrap: wrap; }
        .footer h2 { font-family: 'Playfair Display', serif; }
        .contact-list p { color: #aaa; margin: 10px 0; }
        .contact-list i { color: var(--gold); width: 20px; }

        @media (max-width: 768px) {
            .cart-sidebar { width: 100%; }
            .promo-box { flex-direction: column; }
            .promo-image { height: 200px; width: 100%; }
            .footer { flex-direction: column; gap: 30px; }
            .nav-center { display: none; }
        }
    </style>
</head>
<body>

    <div class="overlay-bg" onclick="toggleCart()"></div>

    <nav>
        <a href="../index.php" class="nav-brand">IBIZA</a>
        <div class="nav-center">
            <a href="../index.php">Home</a>
            <a href="client_dashboard.php">Dashboard</a>
            <a href="../contact.php">Contact</a>
        </div>
        <div class="nav-right">
            <div class="cart-toggle-btn" onclick="toggleCart()">
                <i class="fas fa-shopping-cart"></i>
                <span class="cart-badge" id="cart-count"><?php echo $cart_count; ?></span>
            </div>
            <a href="../auth/logout.php" class="btn-logout">Logout</a>
        </div>
    </nav>

    <div class="cart-sidebar" id="cartSidebar">
        <div class="cart-header-bar">
            <h2 style="color:var(--gold);">Booking Cart</h2>
            <button class="close-cart-btn" onclick="toggleCart()">&times;</button>
        </div>
        <div class="cart-body" id="summaryList">
            <?php if (empty($selected_services)): ?>
                <div id="emptyState" style="text-align:center; color:#777; margin-top:50px;">
                    <i class="fas fa-shopping-basket" style="font-size:3rem; margin-bottom:10px;"></i><br>Keranjang kosong.
                </div>
            <?php else: ?>
                <?php foreach ($selected_services as $s): ?>
                    <div class="cart-item" data-id="<?php echo $s['id']; ?>">
                        <div>
                            <div style="font-weight:bold;"><?php echo $s['nama']; ?></div>
                            <div style="color:var(--gold);">Rp <?php echo number_format((float)$s['harga'],0,',','.'); ?></div>
                            <small style="color:#555;"><?php echo isset($s['type']) ? ucfirst($s['type']) : 'Service'; ?></small>
                        </div>
                        <button class="btn-remove" data-id="<?php echo $s['id']; ?>"><i class="fas fa-trash"></i></button>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="cart-footer">
            <div style="display:flex; justify-content:space-between; font-size:1.2rem; font-weight:bold; margin-bottom:20px;">
                <span>Total</span>
                <span id="totalPrice">Rp <?php echo number_format($total_harga,0,',','.'); ?></span>
            </div>
            <button class="btn-checkout" id="btnContinue" <?php echo empty($selected_services) ? 'disabled' : ''; ?>>
                LANJUT KE LOKASI <i class="fas fa-arrow-right"></i>
            </button>
        </div>
    </div>

    <div class="main-container">

        <div class="section-header">
            <h3>SERVICES</h3>
            <h2>Pricelist</h2>
        </div>
        <div class="blue-dashed-box">
            <?php if (!empty($layanan_list)): ?>
                <?php foreach ($layanan_list as $layanan): ?>
                <div class="price-item">
                    <img src="<?php echo $layanan['IMG']; ?>" alt="<?php echo htmlspecialchars($layanan['NAMA_LAYANAN']); ?>" class="item-thumb">
                    
                    <div class="item-content">
                        <div class="item-info">
                            <h4><?php echo htmlspecialchars($layanan['NAMA_LAYANAN']); ?></h4>
                            <span>Service terbaik profesional.</span>
                        </div>
                        <div class="item-action">
                            <span class="price-tag">Rp <?php echo number_format((float)$layanan['HARGA_LAYANAN'], 0, ',', '.'); ?></span>
                            <button class="btn-select" 
                                data-id="<?php echo $layanan['ID_LAYANAN']; ?>" 
                                data-nama="<?php echo htmlspecialchars($layanan['NAMA_LAYANAN']); ?>" 
                                data-harga="<?php echo $layanan['HARGA_LAYANAN']; ?>"
                                data-type="service">Select</button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align:center; color:#777;">Belum ada data layanan di database.</p>
            <?php endif; ?>
        </div>

        <div class="section-header">
            <h3>FOR YOU</h3>
            <h2>Products</h2>
        </div>
        <div class="blue-dashed-box">
            <?php if (!empty($produk_list)): ?>
                <?php foreach ($produk_list as $produk): ?>
                <div class="price-item">
                    <img src="<?php echo $produk['IMG']; ?>" alt="<?php echo htmlspecialchars($produk['NAMA_PRODUK']); ?>" class="item-thumb">

                    <div class="item-content">
                        <div class="item-info">
                            <h4><?php echo htmlspecialchars($produk['NAMA_PRODUK']); ?></h4>
                            <span>Stok: <?php echo $produk['STOK_PRODUK']; ?></span>
                        </div>
                        <div class="item-action">
                            <span class="price-tag">Rp <?php echo number_format((float)$produk['HARGA_PRODUK'], 0, ',', '.'); ?></span>
                            <button class="btn-select" 
                                data-id="<?php echo $produk['ID_PRODUK']; ?>" 
                                data-nama="<?php echo htmlspecialchars($produk['NAMA_PRODUK']); ?>" 
                                data-harga="<?php echo $produk['HARGA_PRODUK']; ?>"
                                data-type="product">Select</button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align:center; color:#777;">Belum ada data produk di database.</p>
            <?php endif; ?>
        </div>

        <div class="promo-box">
            <div class="promo-content">
                <h5 style="letter-spacing:2px;font-weight:bold;margin-bottom:10px;">SPECIAL OFFER</h5>
                <h2 style="font-family:'Playfair Display',serif;font-size:3rem;margin:0 0 20px;">25% OFF</h2>
                <p>Dapatkan diskon spesial untuk bundling Hair Tonic & Pomade minggu ini.</p>
            </div>
            <div class="promo-image"></div>
        </div>

        <div class="footer">
            <div class="footer-left">
                <h2>CONTACT US</h2>
                <div class="contact-list">
                    <p><i class="fas fa-map-marker-alt"></i> Jl. Kb. Agung No.15, Surabaya</p>
                    <p><i class="fas fa-phone"></i> 0896-6800-8800</p>
                </div>
            </div>
            <div class="footer-right">
                <p style="color:#555; margin-top:30px;">&copy; 2024 Ibiza Barbershop.</p>
            </div>
        </div>

    </div>

    <script>
        function toggleCart() {
            document.getElementById('cartSidebar').classList.toggle('open');
            document.querySelector('.overlay-bg').classList.toggle('active');
        }

        document.addEventListener('DOMContentLoaded', function(){
            const summaryList = document.getElementById('summaryList');
            const totalPriceEl = document.getElementById('totalPrice');
            const btnContinue = document.getElementById('btnContinue');
            const cartCountEl = document.getElementById('cart-count');
            
            function formatIDR(n){ return 'Rp ' + new Intl.NumberFormat('id-ID').format(n); }
            
            function updateUI(data){
                totalPriceEl.textContent = formatIDR(data.total);
                cartCountEl.textContent = data.count;
                btnContinue.disabled = data.count === 0;
                
                if(data.count===0) {
                    summaryList.innerHTML = '<div id="emptyState" style="text-align:center;color:#777;margin-top:50px;"><i class="fas fa-shopping-basket" style="font-size:3rem;margin-bottom:10px;"></i><br>Keranjang kosong.</div>';
                }
            }
            
            function sendReq(action, id, nama='', harga=0, type='service'){
                const d = new URLSearchParams(); 
                d.append('action',action); d.append('id_item',id); 
                d.append('nama_item',nama); d.append('harga_item',harga);
                d.append('type_item', type);
                fetch(window.location.pathname, {method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:d.toString()}).then(r=>r.json()).then(updateUI);
            }

            document.body.addEventListener('click', e => {
                const add = e.target.closest('.btn-select');
                if(add){
                    const id=add.dataset.id, nama=add.dataset.nama, harga=add.dataset.harga, type=add.dataset.type;
                    if(document.getElementById('emptyState')) document.getElementById('emptyState').remove();
                    
                    if(!summaryList.querySelector(`.cart-item[data-id="${id}"]`)){
                        summaryList.insertAdjacentHTML('beforeend', `
                            <div class="cart-item" data-id="${id}">
                                <div><div style="font-weight:bold;">${nama}</div><div style="color:var(--gold);">${formatIDR(harga)}</div><small style="color:#555;">${type}</small></div>
                                <button class="btn-remove" data-id="${id}"><i class="fas fa-trash"></i></button>
                            </div>
                        `);
                    }
                    sendReq('add', id, nama, harga, type);
                    if(!document.getElementById('cartSidebar').classList.contains('open')){ toggleCart(); }
                }
                const rem = e.target.closest('.btn-remove');
                if(rem){
                    const id=rem.dataset.id;
                    const el=summaryList.querySelector(`.cart-item[data-id="${id}"]`);
                    if(el) el.remove();
                    sendReq('remove', id);
                }
                if(e.target.closest('#btnContinue')) window.location.href='location.php';
            });
        });
    </script>
</body>
</html>