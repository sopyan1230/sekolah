<?php
require_once 'includes/header.php';
requireLogin();

// Proses update profil
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $nama = cleanInput($_POST['nama']);
    $username = cleanInput($_POST['username']);
    $jenis_kelamin = cleanInput($_POST['jenis_kelamin']);
    $userId = $_SESSION['user_id'];
    
    // Validasi
    if (empty($nama) || empty($username) || empty($jenis_kelamin)) {
        showMessage('error', 'Semua field harus diisi!');
    } else {
        // Cek username sudah ada atau belum (kecuali username sendiri)
        $checkQuery = "SELECT * FROM users WHERE username = '$username' AND id != $userId";
        $checkResult = mysqli_query($conn, $checkQuery);
        
        if (mysqli_num_rows($checkResult) > 0) {
            showMessage('error', 'Username sudah digunakan!');
        } else {
            // Update data user
            $updateQuery = "UPDATE users SET nama = '$nama', username = '$username', jenis_kelamin = '$jenis_kelamin' WHERE id = $userId";
            
            if (mysqli_query($conn, $updateQuery)) {
                $_SESSION['user_name'] = $nama;
                
                // Update data ke tabel guru atau siswa
                $userRole = getUserRole();
                if ($userRole === 'guru') {
                    $nip = cleanInput($_POST['nip']);
                    $mapel = cleanInput($_POST['mapel']);
                    
                    $guruQuery = "UPDATE guru SET nip = '$nip', mapel = '$mapel' WHERE user_id = $userId";
                    mysqli_query($conn, $guruQuery);
                } else if ($userRole === 'siswa') {
                    $nis = cleanInput($_POST['nis']);
                    $kelas = cleanInput($_POST['kelas']);
                    
                    $siswaQuery = "UPDATE siswa SET nis = '$nis', kelas = '$kelas' WHERE user_id = $userId";
                    mysqli_query($conn, $siswaQuery);
                }
                
                showMessage('success', 'Profil berhasil diperbarui!');
            } else {
                showMessage('error', 'Gagal memperbarui profil: ' . mysqli_error($conn));
            }
        }
    }
}

// Proses hapus akun
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_account'])) {
    $userId = $_SESSION['user_id'];
    $userRole = getUserRole();
    
    // Hapus data dari tabel guru atau siswa
    if ($userRole === 'guru') {
        $deleteGuruQuery = "DELETE FROM guru WHERE user_id = $userId";
        mysqli_query($conn, $deleteGuruQuery);
    } else if ($userRole === 'siswa') {
        $deleteSiswaQuery = "DELETE FROM siswa WHERE user_id = $userId";
        mysqli_query($conn, $deleteSiswaQuery);
    }
    
    // Hapus data dari tabel users
    $deleteUserQuery = "DELETE FROM users WHERE id = $userId";
    if (mysqli_query($conn, $deleteUserQuery)) {
        session_destroy();
        showMessage('success', 'Akun Anda telah berhasil dihapus!');
        header("Location: index.php?page=login");
        exit;
    } else {
        showMessage('error', 'Gagal menghapus akun: ' . mysqli_error($conn));
    }
}

// Ambil data user
 $userId = $_SESSION['user_id'];
 $user = getUserById($conn, $userId);
 $additionalData = null;

if ($user['role'] === 'guru') {
    $additionalData = getGuruByUserId($conn, $userId);
} else if ($user['role'] === 'siswa') {
    $additionalData = getSiswaByUserId($conn, $userId);
}
?>

<div class="dashboard">
    <div class="dashboard-header">
        <h1>Profil Saya</h1>
        <div class="user-info">
            <img src="assets/images/user-avatar.png" alt="User Avatar">
            <span><?php echo $_SESSION['user_name']; ?></span>
        </div>
    </div>
    
    <div class="auth-form-wrapper" style="max-width: 800px; margin: 0 auto;">
        <div class="auth-form">
            <div class="auth-header">
                <div class="auth-logo-container">
                    <img src="assets/images/logosmkn5.png" alt="Logo Sekolah" class="auth-logo">
                    <div class="auth-logo-text">SMKN 5</div>
                </div>
                <h2>Profil Saya</h2>
                <p>Kelola informasi profil Anda</p>
            </div>
            
            <form action="index.php?page=profile" method="post" id="profileForm">
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <div class="input-group">
                        <span class="input-icon">👤</span>
                        <input type="text" id="nama" name="nama" required
                               value="<?php echo $user['nama']; ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-group">
                        <span class="input-icon">📝</span>
                        <input type="text" id="username" name="username" required
                               value="<?php echo $user['username']; ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="jenis_kelamin">Jenis Kelamin</label>
                    <div class="input-group">
                        <span class="input-icon">👨‍👩‍👧‍👦</span>
                        <select id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="L" <?php echo $user['jenis_kelamin'] === 'L' ? 'selected' : ''; ?>>Laki-laki</option>
                            <option value="P" <?php echo $user['jenis_kelamin'] === 'P' ? 'selected' : ''; ?>>Perempuan</option>
                        </select>
                    </div>
                </div>
                
                <?php if ($user['role'] === 'guru' && $additionalData): ?>
                    <div class="form-group">
                        <label for="nip">NIP</label>
                        <div class="input-group">
                            <span class="input-icon">🆔</span>
                            <input type="text" id="nip" name="nip" required
                                   value="<?php echo $additionalData['nip']; ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="mapel">Mata Pelajaran</label>
                        <div class="input-group">
                            <span class="input-icon">📚</span>
                            <input type="text" id="mapel" name="mapel" required
                                   value="<?php echo $additionalData['mapel']; ?>">
                        </div>
                    </div>
                <?php endif; ?>
                
                <?php if ($user['role'] === 'siswa' && $additionalData): ?>
                    <div class="form-group">
                        <label for="nis">NIS</label>
                        <div class="input-group">
                            <span class="input-icon">🆔</span>
                            <input type="text" id="nis" name="nis" required
                                   value="<?php echo $additionalData['nis']; ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="kelas">Kelas</label>
                        <div class="input-group">
                            <span class="input-icon">🏫</span>
                            <input type="text" id="kelas" name="kelas" required
                                   value="<?php echo $additionalData['kelas']; ?>">
                        </div>
                    </div>
                <?php endif; ?>
                
                <button type="submit" name="update_profile" class="btn" id="updateBtn">Perbarui Profil</button>
            </form>
            
            <div class="auth-divider">
                <span>Area Berbahaya</span>
            </div>
            
            <form action="index.php?page=profile" method="post" id="deleteForm" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun Anda? Tindakan ini tidak dapat dibatalkan!')">
                <button type="submit" name="delete_account" class="btn" style="background: linear-gradient(90deg, #f093fb, #f5576c);">Hapus Akun Saya</button>
            </form>
            
            <div class="auth-footer">
                <p><a href="index.php?page=dashboard">Kembali ke Dashboard</a></p>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('profileForm').addEventListener('submit', function(e) {
    const nama = document.getElementById('nama').value.trim();
    const username = document.getElementById('username').value.trim();
    const jenis_kelamin = document.getElementById('jenis_kelamin').value;
    
    if (nama === '' || username === '' || jenis_kelamin === '') {
        showErrorAnimation('Semua field harus diisi');
        e.preventDefault();
        return false;
    }
    
    // Show loading state
    const updateBtn = document.getElementById('updateBtn');
    const originalText = updateBtn.innerHTML;
    updateBtn.innerHTML = '<span class="loading"></span> Memperbarui...';
    updateBtn.disabled = true;
    
    // Simulate processing
    setTimeout(() => {
        updateBtn.innerHTML = originalText;
        updateBtn.disabled = false;
        showSuccessPopup();
    }, 2000);
});
</script>

<?php require_once 'includes/footer.php'; ?>