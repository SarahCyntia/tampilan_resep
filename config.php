<?php
// Konfigurasi Database
$servername = "localhost";    // Alamat server database
$username = "root";           // Username database (default XAMPP/WAMP)
$password = "";               // Password database (kosong untuk default XAMPP/WAMP)
$dbname = "contoh";          // Nama database yang sudah dibuat di SQLyog

// Membuat koneksi ke database MySQL
$conn = new mysqli($servername, $username, $password, $dbname);

// Set charset ke UTF-8 untuk mendukung karakter Indonesia
$conn->set_charset("utf8");

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

// Opsi: Tampilkan pesan sukses koneksi (bisa dihapus di production)
// echo "Koneksi database berhasil";
?>