<?php
require_once 'includes/header.php';

// Proses registrasi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = cleanInput($_POST['nama']);
    $username = cleanInput($_POST['username']);
    $password = cleanInput($_POST['password']);
    $jenis_kelamin = cleanInput($_POST['jenis_kelamin']);
    $role = cleanInput($_POST['role']);
    
    // Validasi
    if (empty($nama) || empty($username) || empty($password) || empty($jenis_kelamin) || empty($role)) {
        showMessage('error', 'Semua field harus diisi!');
    } else {
        // Cek username sudah ada atau belum
        $checkQuery = "SELECT * FROM users WHERE username = '$username'";
        $checkResult = mysqli_query($conn, $checkQuery);
        
        if (mysqli_num_rows($checkResult) > 0) {
            showMessage('error', 'Username sudah digunakan!');
        } else {
            // Insert data user
            $insertQuery = "INSERT INTO users (nama, username, password, jenis_kelamin, role) VALUES ('$nama', '$username', '$password', '$jenis_kelamin', '$role')";
            
            if (mysqli_query($conn, $insertQuery)) {
                $userId = mysqli_insert_id($conn);
                
                // Insert data ke tabel guru atau siswa
                if ($role === 'guru') {
                    $nip = cleanInput($_POST['nip']);
                    $mapel = cleanInput($_POST['mapel']);
                    
                    $guruQuery = "INSERT INTO guru (user_id, nip, mapel) VALUES ($userId, '$nip', '$mapel')";
                    mysqli_query($conn, $guruQuery);
                } else {
                    $nis = cleanInput($_POST['nis']);
                    $kelas = cleanInput($_POST['kelas']);
                    
                    $siswaQuery = "INSERT INTO siswa (user_id, nis, kelas) VALUES ($userId, '$nis', '$kelas')";
                    mysqli_query($conn, $siswaQuery);
                }
                
                showMessage('success', 'Registrasi berhasil! Silakan login.');
                header("Location: index.php?page=login");
                exit;
            } else {
                showMessage('error', 'Registrasi gagal: ' . mysqli_error($conn));
            }
        }
    }
}
?>

<div class="auth-container">
    <div class="auth-background">
        <div class="auth-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>
    </div>
    
    <div class="auth-form-wrapper">
        <div class="auth-form">
            <div class="auth-header">
                <div class="auth-logo-container">
                    <img src="assets/images/logosmkn5.png" alt="Logo Sekolah" class="auth-logo">
                    <div class="auth-logo-text">SMKN 5</div>
                </div>
                <h2>Daftar Akun</h2>
                <p>Buat akun baru untuk mengakses sistem</p>
            </div>
            
            <form action="index.php?page=register" method="post" id="registerForm">
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <div class="input-group">
                        <span class="input-icon">👤</span>
                        <input type="text" id="nama" name="nama" required
                               placeholder="Masukkan nama lengkap Anda">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-group">
                        <span class="input-icon">📝</span>
                        <input type="text" id="username" name="username" required
                               placeholder="Buat username Anda">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-group">
                        <span class="input-icon">🔒</span>
                        <input type="password" id="password" name="password" required
                               placeholder="Buat password Anda">
                        <span class="password-toggle" onclick="togglePassword('password')">👁️</span>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="jenis_kelamin">Jenis Kelamin</label>
                    <div class="input-group">
                        <span class="input-icon">👨‍👩‍👧‍👦</span>
                        <select id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="role">Role</label>
                    <div class="input-group">
                        <span class="input-icon">🏷️</span>
                        <select id="role" name="role" required onchange="toggleRoleFields()">
                            <option value="">Pilih Role</option>
                            <option value="guru">Guru</option>
                            <option value="siswa">Siswa</option>
                        </select>
                    </div>
                </div>
                
                <!-- Fields for Guru -->
                <div id="guru-fields" style="display: none;">
                    <div class="form-group">
                        <label for="nip">NIP</label>
                        <div class="input-group">
                            <span class="input-icon">🆔</span>
                            <input type="text" id="nip" name="nip" placeholder="Masukkan NIP">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="mapel">Mata Pelajaran</label>
                        <div class="input-group">
                            <span class="input-icon">📚</span>
                            <input type="text" id="mapel" name="mapel" placeholder="Masukkan mata pelajaran">
                        </div>
                    </div>
                </div>
                
                <!-- Fields for Siswa -->
                <div id="siswa-fields" style="display: none;">
                    <div class="form-group">
                        <label for="nis">NIS</label>
                        <div class="input-group">
                            <span class="input-icon">🆔</span>
                            <input type="text" id="nis" name="nis" placeholder="Masukkan NIS">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="kelas">Kelas</label>
                        <div class="input-group">
                            <span class="input-icon">🏫</span>
                            <input type="text" id="kelas" name="kelas" placeholder="Masukkan kelas">
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="btn" id="registerBtn">Daftar</button>
            </form>
            
            <div class="auth-footer">
                <p>Sudah punya akun? <a href="index.php?page=login">Login</a></p>
            </div>
        </div>
    </div>
</div>

<script>
function toggleRoleFields() {
    const role = document.getElementById('role').value;
    const guruFields = document.getElementById('guru-fields');
    const siswaFields = document.getElementById('siswa-fields');
    
    if (role === 'guru') {
        guruFields.style.display = 'block';
        siswaFields.style.display = 'none';
        document.getElementById('nip').required = true;
        document.getElementById('mapel').required = true;
        document.getElementById('nis').required = false;
        document.getElementById('kelas').required = false;
    } else if (role === 'siswa') {
        guruFields.style.display = 'none';
        siswaFields.style.display = 'block';
        document.getElementById('nip').required = false;
        document.getElementById('mapel').required = false;
        document.getElementById('nis').required = true;
        document.getElementById('kelas').required = true;
    } else {
        guruFields.style.display = 'none';
        siswaFields.style.display = 'none';
        document.getElementById('nip').required = false;
        document.getElementById('mapel').required = false;
        document.getElementById('nis').required = false;
        document.getElementById('kelas').required = false;
    }
}

document.getElementById('registerForm').addEventListener('submit', function(e) {
    const nama = document.getElementById('nama').value.trim();
    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value.trim();
    const jenis_kelamin = document.getElementById('jenis_kelamin').value;
    const role = document.getElementById('role').value;
    
    if (nama === '' || username === '' || password === '' || jenis_kelamin === '' || role === '') {
        showErrorAnimation('Semua field harus diisi');
        e.preventDefault();
        return false;
    }
    
    // Show loading state
    const registerBtn = document.getElementById('registerBtn');
    const originalText = registerBtn.innerHTML;
    registerBtn.innerHTML = '<span class="loading"></span> Mendaftar...';
    registerBtn.disabled = true;
    
    // Simulate processing
    setTimeout(() => {
        registerBtn.innerHTML = originalText;
        registerBtn.disabled = false;
        showSuccessPopup();
    }, 2000);
});
</script>

<?php require_once 'includes/footer.php'; ?>