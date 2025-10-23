<?php
require_once 'includes/header.php';
requireLogin();
?>

<div class="dashboard">
<div class="dashboard-header">
<h1>Dashboard</h1>
<div class="user-info">
<img src="assets/images/user-avatar.png" alt="User Avatar">
<span>Selamat datang, <?php echo $_SESSION['user_name']; ?></span>
</div>
</div>

<div class="school-image-container">
<img src="assets/images/logosmkn5.png" alt="Sekolah" class="school-image">
<div class="school-image-text">SMKN 5</div>
</div>

<div class="dashboard-content">
<div class="card">
<div class="card-header">
<h3 class="card-title">Total Guru</h3>
<div class="card-icon">👨‍🏫</div>
</div>
<div class="card-content">
<?php
$totalGuru = countData($conn, 'users', "role = 'guru'");
echo "<h2>{$totalGuru}</h2>";
echo "<p>Guru aktif</p>";
?>
</div>
</div>

<div class="card">
<div class="card-header">
<h3 class="card-title">Total Siswa</h3>
<div class="card-icon">👨‍🎓</div>
</div>
<div class="card-content">
<?php
$totalSiswa = countData($conn, 'users', "role = 'siswa'");
echo "<h2>{$totalSiswa}</h2>";
echo "<p>Siswa terdaftar</p>";
?>
</div>
</div>

<div class="card">
<div class="card-header">
<h3 class="card-title">Total User</h3>
<div class="card-icon">👥</div>
</div>
<div class="card-content">
<?php
$totalUser = countData($conn, 'users');
echo "<h2>{$totalUser}</h2>";
echo "<p>Pengguna sistem</p>";
?>
</div>
</div>
</div>

<div class="tabs">
<div class="tab active" data-tab="profile-tab">Profil Saya</div>
<?php if (getUserRole() === 'admin'): ?>
<div class="tab" data-tab="guru-tab">Data Guru</div>
<div class="tab" data-tab="siswa-tab">Data Siswa</div>
<?php endif; ?>
</div>

<div id="profile-tab" class="tab-content active">
<div class="card">
<div class="card-header">
<h3 class="card-title">Profil Saya</h3>
</div>
<div class="card-content">
<?php
$userId = $_SESSION['user_id'];
$user = getUserById($conn, $userId);

if ($user) {
echo "<p><strong>Nama:</strong> {$user['nama']}</p>";
echo "<p><strong>Username:</strong> {$user['username']}</p>";
echo "<p><strong>Jenis Kelamin:</strong> " . ($user['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan') . "</p>";
echo "<p><strong>Role:</strong> " . ucfirst($user['role']) . "</p>";

if ($user['role'] === 'guru') {
$guru = getGuruByUserId($conn, $userId);
if ($guru) {
echo "<p><strong>NIP:</strong> {$guru['nip']}</p>";
echo "<p><strong>Mata Pelajaran:</strong> {$guru['mapel']}</p>";
}
} else {
$siswa = getSiswaByUserId($conn, $userId);
if ($siswa) {
echo "<p><strong>NIS:</strong> {$siswa['nis']}</p>";
echo "<p><strong>Kelas:</strong> {$siswa['kelas']}</p>";
}
}
}
?>
</div>
</div>
</div>

<?php if (getUserRole() === 'admin'): ?>
<div id="guru-tab" class="tab-content">
<div class="table-container">
<h3>Data Guru</h3>
<table>
<thead>
<tr>
<th>ID</th>
<th>Nama</th>
<th>Username</th>
<th>NIP</th>
<th>Mata Pelajaran</th>
<th>Jenis Kelamin</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>
<?php
$guruList = getAllGuru($conn);
foreach ($guruList as $guru) {
echo "<tr>";
echo "<td>{$guru['id']}</td>";
echo "<td>{$guru['nama']}</td>";
echo "<td>{$guru['username']}</td>";
echo "<td>{$guru['nip']}</td>";
echo "<td>{$guru['mapel']}</td>";
echo "<td>" . ($guru['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan') . "</td>";
echo "<td>
<button class='btn-action'>Edit</button>
<button class='btn-action btn-danger'>Hapus</button>
</td>";
echo "</tr>";
}
?>
</tbody>
</table>
</div>
</div>

<div id="siswa-tab" class="tab-content">
<div class="table-container">
<h3>Data Siswa</h3>
<table>
<thead>
<tr>
<th>ID</th>
<th>Nama</th>
<th>Username</th>
<th>NIS</th>
<th>Kelas</th>
<th>Jenis Kelamin</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>
<?php
$siswaList = getAllSiswa($conn);
foreach ($siswaList as $siswa) {
echo "<tr>";
echo "<td>{$siswa['id']}</td>";
echo "<td>{$siswa['nama']}</td>";
echo "<td>{$siswa['username']}</td>";
echo "<td>{$siswa['nis']}</td>";
echo "<td>{$siswa['kelas']}</td>";
echo "<td>" . ($siswa['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan') . "</td>";
echo "<td>
<button class='btn-action'>Edit</button>
<button class='btn-action btn-danger'>Hapus</button>
</td>";
echo "</tr>";
}
?>
</tbody>
</table>
</div>
</div>
<?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>