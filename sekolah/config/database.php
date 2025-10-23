<?php
 $host = "localhost";
 $port = "3307"; // Tambahkan port yang Anda gunakan
 $user = "root";
 $password = "";
 $dbname = "sekolah";

// Buat koneksi dengan port yang ditentukan
 $conn = mysqli_connect($host, $user, $password, $dbname, $port);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set charset to utf8mb4 for better support
mysqli_set_charset($conn, "utf8mb4");
?>