<?php
session_start();

// Fungsi untuk memeriksa apakah user sudah login
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Fungsi untuk memeriksa role user
function getUserRole() {
    if (isLoggedIn()) {
        return $_SESSION['user_role'];
    }
    return null;
}

// Fungsi untuk redirect ke halaman login jika belum login
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: index.php?page=login");
        exit;
    }
}

// Fungsi untuk redirect jika role tidak sesuai
function requireRole($role) {
    requireLogin();
    if (getUserRole() !== $role) {
        header("Location: index.php?page=dashboard");
        exit;
    }
}

// Fungsi untuk membersihkan input
function cleanInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Fungsi untuk menampilkan pesan
function showMessage($type, $message) {
    $_SESSION['message'] = [
        'type' => $type,
        'text' => $message
    ];
}

// Fungsi untuk menampilkan pesan yang ada di session
function displayMessage() {
    if (isset($_SESSION['message'])) {
        $type = $_SESSION['message']['type'];
        $text = $_SESSION['message']['text'];
        
        echo "<div class='alert alert-{$type}'>{$text}</div>";
        
        unset($_SESSION['message']);
    }
}

// Fungsi untuk mengambil data user berdasarkan ID
function getUserById($conn, $userId) {
    $userId = mysqli_real_escape_string($conn, $userId);
    $query = "SELECT * FROM users WHERE id = $userId";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    
    return null;
}

// Fungsi untuk mengambil data guru berdasarkan user ID
function getGuruByUserId($conn, $userId) {
    $userId = mysqli_real_escape_string($conn, $userId);
    $query = "SELECT g.* FROM guru g JOIN users u ON g.user_id = u.id WHERE u.id = $userId";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    
    return null;
}

// Fungsi untuk mengambil data siswa berdasarkan user ID
function getSiswaByUserId($conn, $userId) {
    $userId = mysqli_real_escape_string($conn, $userId);
    $query = "SELECT s.* FROM siswa s JOIN users u ON s.user_id = u.id WHERE u.id = $userId";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    
    return null;
}

// Fungsi untuk mengambil semua data guru
function getAllGuru($conn) {
    $query = "SELECT u.*, g.nip, g.mapel FROM users u JOIN guru g ON u.id = g.user_id WHERE u.role = 'guru'";
    $result = mysqli_query($conn, $query);
    
    $guru = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $guru[] = $row;
    }
    
    return $guru;
}

// Fungsi untuk mengambil semua data siswa
function getAllSiswa($conn) {
    $query = "SELECT u.*, s.nis, s.kelas FROM users u JOIN siswa s ON u.id = s.user_id WHERE u.role = 'siswa'";
    $result = mysqli_query($conn, $query);
    
    $siswa = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $siswa[] = $row;
    }
    
    return $siswa;
}

// Fungsi untuk menghitung total data
function countData($conn, $table, $condition = "") {
    $query = "SELECT COUNT(*) as total FROM $table";
    if (!empty($condition)) {
        $query .= " WHERE $condition";
    }
    
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    
    return $row['total'];
}
?>