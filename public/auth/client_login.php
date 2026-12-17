<?php
session_start();
include '../../includes/config.php';  // ← UBAH DARI ../includes

$error_msg = "";
$success_msg = "";

// Proses login customer/pelanggan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = htmlspecialchars($_POST['username'] ?? '');
    $password = htmlspecialchars($_POST['password'] ?? '');
    
    if (empty($username) || empty($password)) {
        $error_msg = "Username dan password harus diisi!";
    } else {
        // Cari pelanggan berdasarkan nama
        $query = "SELECT * FROM PELANGGAN WHERE NAMA_PELANGGAN = ? LIMIT 1";
        $stmt = $conn->prepare($query);
        
        if ($stmt) {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                // Password = ID_PELANGGAN (untuk demo)
                if ($password === $row['ID_PELANGGAN']) {
                    $_SESSION['logged_in'] = true;
                    $_SESSION['user_type'] = 'client';
                    $_SESSION['id_pelanggan'] = $row['ID_PELANGGAN'];
                    $_SESSION['nama_pelanggan'] = $row['NAMA_PELANGGAN'];
                    $_SESSION['no_hp_pelanggan'] = $row['NO_HP_PELANGGAN'];
                    $_SESSION['alamat_pelanggan'] = $row['ALAMAT_PELANGGAN'];
                    $success_msg = "Login berhasil! Redirecting...";
                    header("refresh:1;url=../customer/client_dashboard.php");
                } else {
                    $error_msg = "Username atau password salah!";
                }
            } else {
                $error_msg = "Username atau password salah!";
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Login - Ibiza Barbershop</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <i class="fas fa-user"></i>
            <h1>Customer Login</h1>
            <p>Tracking Pemesanan</p>
            <span class="badge"><i class="fas fa-user-check"></i> Customer</span>
        </div>
        
        <?php if (!empty($error_msg)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error_msg; ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($success_msg)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success_msg; ?>
            </div>
        <?php endif; ?>
        
        <div class="demo-creds">
            <p><strong>📝 Demo Credentials:</strong></p>
            <p>Username: <strong>Andi Wijaya</strong></p>
            <p>Password: <strong>PL001</strong></p>
            <p style="margin-top: 8px; border-top: 1px solid #ddd; padding-top: 8px;">
                atau gunakan nama pelanggan lain dari database (password = ID pelanggan)
            </p>
        </div>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="username"><i class="fas fa-user"></i> Username (Nama Lengkap)</label>
                <input type="text" id="username" name="username" placeholder="Contoh: Andi Wijaya" required>
            </div>
            
            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> Password (ID Pelanggan)</label>
                <input type="password" id="password" name="password" placeholder="Contoh: PL001" required>
            </div>
            
            <button type="submit" class="btn-login">
                <i class="fas fa-sign-in-alt"></i> Login Customer
            </button>
        </form>
        
        <div class="login-footer">
            <a href="login.php"><i class="fas fa-arrow-left"></i> Kembali ke Pilihan Login</a> | 
            <a href="register.php"><i class="fas fa-user-plus"></i> Daftar Akun Baru</a>
        </div>
    </div>
</body>
</html>
