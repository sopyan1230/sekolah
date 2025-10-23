<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sistem Informasi Sekolah</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/responsive.css">
<link rel="icon" href="assets/images/favicon.ico" type="image/x-icon">
</head>
<body>
<header>
<div class="container">
<div class="logo">Sistem Informasi Sekolah</div>
<button class="mobile-menu-toggle">☰</button>
<nav>
<ul>
<?php if (isLoggedIn()): ?>
<li><a href="index.php?page=dashboard">Dashboard</a></li>
<?php if (getUserRole() === 'admin'): ?>
<li><a href="index.php?page=guru">Data Guru</a></li>
<li><a href="index.php?page=siswa">Data Siswa</a></li>
<?php endif; ?>
<li><a href="index.php?page=logout">Logout</a></li>
<?php else: ?>
<li><a href="index.php?page=login">Login</a></li>
<li><a href="index.php?page=register">Register</a></li>
<?php endif; ?>
</ul>
</nav>
</div>
</header>
<main>
<div class="container">
<?php displayMessage(); ?>