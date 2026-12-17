<?php
// Konfigurasi Database untuk Laragon MySQL
$host = "localhost";
$user = "root";
$password = ""; // Default Laragon tidak ada password
$database = "db_barbershop";
$port = 3306; // Port default MySQL

// Buat koneksi
$conn = new mysqli($host, $user, $password, $database, $port);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Set charset UTF-8
$conn->set_charset("utf8");

// Variabel global untuk digunakan di semua file
$mysqli = $conn;
?>
