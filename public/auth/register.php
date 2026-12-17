<?php
session_start();
include '../../includes/config.php';  // ← UBAH DARI ../includes

// Jika sudah login, redirect ke client_dashboard
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true && $_SESSION['user_type'] === 'client') {
    header("Location: ../customer/client_dashboard.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $no_hp = trim($_POST['no_hp'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    
    // Validasi input
    if (empty($nama) || empty($no_hp) || empty($alamat)) {
        $error = '❌ Semua field harus diisi!';
    } elseif (strlen($no_hp) < 10 || strlen($no_hp) > 15) {
        $error = '❌ Nomor HP tidak valid (10-15 digit)!';
    } else {
        // Generate ID_PELANGGAN (format: PL + auto increment)
        $stmt = $conn->prepare("SELECT MAX(CAST(SUBSTRING(ID_PELANGGAN, 3) AS UNSIGNED)) as max_id FROM PELANGGAN");
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $next_id = ($row['max_id'] ?? 0) + 1;
        $id_pelanggan = 'PL' . str_pad($next_id, 3, '0', STR_PAD_LEFT);
        
        // Check jika nama sudah terdaftar
        $check_stmt = $conn->prepare("SELECT ID_PELANGGAN FROM PELANGGAN WHERE NAMA_PELANGGAN = ?");
        $check_stmt->bind_param("s", $nama);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            $error = '❌ Nama sudah terdaftar! Silakan gunakan nama lain.';
        } else {
            // Insert ke database
            $tanggal_potong = date('Y-m-d'); // Set ke hari ini
            $insert_stmt = $conn->prepare("
                INSERT INTO PELANGGAN (ID_PELANGGAN, NAMA_PELANGGAN, NO_HP_PELANGGAN, ALAMAT_PELANGGAN, TANGGAL_POTONG)
                VALUES (?, ?, ?, ?, ?)
            ");
            $insert_stmt->bind_param("sssss", $id_pelanggan, $nama, $no_hp, $alamat, $tanggal_potong);
            
            if ($insert_stmt->execute()) {
                $success = '✅ Daftar berhasil! ID Pelanggan Anda: <strong>' . $id_pelanggan . '</strong><br>';
                $success .= 'Gunakan nama Anda sebagai username dan ID Pelanggan Anda sebagai password untuk login.';
            } else {
                $error = '❌ Error registrasi: ' . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - IBIZA Barbershop</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
   
        <div class="register-header">
            <h1><i class="fas fa-cut"></i> IBIZA</h1>
            <p>Daftar Akun Baru</p>
        </div>
        
        <div class="register-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <?php echo $success; ?>
                    <div style="margin-top: 15px;">
                        <a href="login.php" style="color: #3c3; text-decoration: none; font-weight: 600;">← Kembali ke Login</a>
                    </div>
                </div>
            <?php else: ?>
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="nama"><i class="fas fa-user"></i> Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap Anda" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="no_hp"><i class="fas fa-phone"></i> Nomor HP</label>
                        <input type="tel" id="no_hp" name="no_hp" placeholder="Contoh: 081234567890" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="alamat"><i class="fas fa-map-marker-alt"></i> Alamat</label>
                        <textarea id="alamat" name="alamat" placeholder="Masukkan alamat lengkap Anda" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn-register">
                        <i class="fas fa-user-plus"></i> DAFTAR SEKARANG
                    </button>
                </form>
                
                <div class="login-link">
                    <p>Sudah punya akun? <a href="login.php">Masuk di sini</a></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
