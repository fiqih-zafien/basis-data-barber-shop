<?php
session_start();
include '../../includes/config.php';  // ← UBAH DARI ../includes

// Jika sudah login, redirect ke dashboard masing-masing
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    if ($_SESSION['user_type'] === 'admin') {
        header("Location: ../admin/admin_dashboard.php");
    } else {
        header("Location: ../customer/client_dashboard.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Ibiza Barbershop</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="container">
        <div class="login-header">
            <i class="fas fa-cut"></i>
            <h1>IBIZA</h1>
            <p>Barbershop Management System</p>
        </div>
        
        <div class="login-options">
            <!-- ADMIN LOGIN -->
            <div class="login-option">
                <i class="fas fa-user-tie"></i>
                <h2>Admin / Staff</h2>
                <p>Login sebagai barber, resepsionis, atau manager untuk akses dashboard penuh</p>
                <a href="admin_login.php">
                    <i class="fas fa-sign-in-alt"></i> Login Admin
                </a>
            </div>
            
            <!-- CLIENT LOGIN -->
            <div class="login-option">
                <i class="fas fa-user"></i>
                <h2>Customer</h2>
                <p>Login sebagai pelanggan untuk tracking pemesanan dan riwayat transaksi</p>
                <a href="client_login.php">
                    <i class="fas fa-sign-in-alt"></i> Login Customer
                </a>
            </div>
        </div>
        
        <div class="divider">
            <span>atau</span>
        </div>
        
        <div class="back-to-home">
            <a href="../public/index.php"><i class="fas fa-home"></i> Kembali ke Home</a> | 
            <a href="register.php"><i class="fas fa-user-plus"></i> Daftar Akun Baru</a>
        </div>
    </div>
</body>
</html>
