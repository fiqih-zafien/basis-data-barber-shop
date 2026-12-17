<?php
session_start();
include '../../includes/config.php'; // UBAH DARI ../includes

$error_msg = "";
$success_msg = "";

// Proses login admin/staff
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = htmlspecialchars($_POST['username'] ?? '');
    $password = htmlspecialchars($_POST['password'] ?? '');
    
    if (empty($username) || empty($password)) {
        $error_msg = "Username dan password harus diisi!";
    } else {
        // Cari pegawai berdasarkan nama
        $query = "SELECT * FROM PEGAWAI WHERE NAMA_PEGAWAI = ? AND STATUS_PEGAWAI = 'Aktif' LIMIT 1";
        $stmt = $conn->prepare($query);
        
        if ($stmt) {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                // Password = ID_PEGAWAI (untuk demo)
                if ($password === $row['ID_PEGAWAI']) {
                    $_SESSION['logged_in'] = true;
                    $_SESSION['user_type'] = 'admin';
                    $_SESSION['id_pegawai'] = $row['ID_PEGAWAI'];
                    $_SESSION['nama_pegawai'] = $row['NAMA_PEGAWAI'];
                    $_SESSION['posisi'] = $row['POSISI_PEGAWAI'];
                    $_SESSION['id_cabang'] = $row['ID_CABANG'];
                    $success_msg = "Login berhasil! Redirecting...";
                    header("refresh:1;url=../admin/admin_dashboard.php");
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
    <title>Admin Login - Ibiza Barbershop</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <i class="fas fa-user-tie"></i>
            <h1>Admin Login</h1>
            <p>Dashboard Management</p>
            <span class="badge"><i class="fas fa-lock"></i> Staff Only</span>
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
            <p>Username: <strong>Budi</strong></p>
            <p>Password: <strong>P001</strong></p>
            <p style="margin-top: 8px; border-top: 1px solid #ddd; padding-top: 8px;">
                atau gunakan nama pegawai lain dari database (password = ID pegawai)
            </p>
        </div>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="username"><i class="fas fa-user"></i> Username (Nama Pegawai)</label>
                <input type="text" id="username" name="username" placeholder="Contoh: Budi" required>
            </div>
            
            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> Password (ID Pegawai)</label>
                <input type="password" id="password" name="password" placeholder="Contoh: P001" required>
            </div>
            
            <button type="submit" class="btn-login">
                <i class="fas fa-sign-in-alt"></i> Login Admin
            </button>
        </form>
        
        <div class="login-footer">
            <a href="login.php"><i class="fas fa-arrow-left"></i> Kembali ke Pilihan Login</a>
        </div>
    </div>
</body>
</html>
