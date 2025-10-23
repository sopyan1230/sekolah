<?php
require_once 'includes/header.php';

// Proses login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = cleanInput($_POST['username']);
    $password = cleanInput($_POST['password']);
    $remember = isset($_POST['remember']) ? true : false;
    
    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        if ($password === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_name'] = $user['nama'];
            
            // Set remember me cookie if checked
            if ($remember) {
                setcookie('remember_username', $username, time() + (86400 * 30), "/"); // 30 days
            }
            
            showMessage('success', 'Login berhasil! Selamat datang, ' . $user['nama']);
            header("Location: index.php?page=dashboard");
            exit;
        } else {
            showMessage('error', 'Password salah!');
        }
    } else {
        showMessage('error', 'Username tidak ditemukan!');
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
                <h2>Selamat Datang</h2>
                <p>Silakan masuk ke akun Anda untuk melanjutkan</p>
            </div>
            
            <form action="index.php?page=login" method="post" id="loginForm">
                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-group">
                        <span class="input-icon">👤</span>
                        <input type="text" id="username" name="username" required 
                               value="<?php echo isset($_COOKIE['remember_username']) ? $_COOKIE['remember_username'] : ''; ?>"
                               placeholder="Masukkan username Anda">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-group">
                        <span class="input-icon">🔒</span>
                        <input type="password" id="password" name="password" required
                               placeholder="Masukkan password Anda">
                        <span class="password-toggle" onclick="togglePassword()">👁️</span>
                    </div>
                </div>
                
                <div class="form-options">
                    <div class="remember-me">
                        <input type="checkbox" id="remember" name="remember" 
                               <?php echo isset($_COOKIE['remember_username']) ? 'checked' : ''; ?>>
                        <label for="remember">Ingat saya</label>
                    </div>
                </div>
                
                <button type="submit" class="btn" id="loginBtn">Masuk</button>
            </form>
            
            <div class="auth-divider">
                <span>atau masuk dengan</span>
            </div>
            
            <div class="social-login">
                <button class="social-btn google-btn">
                    <span class="social-icon">🔍</span> Google
                </button>
                <button class="social-btn microsoft-btn">
                    <span class="social-icon">🪟</span> Microsoft
                </button>
            </div>
            
            <div class="auth-footer">
                <p>Belum punya akun? <a href="index.php?page=register">Daftar sekarang</a></p>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', function(e) {
    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value.trim();
    
    if (username === '') {
        showErrorAnimation('Username harus diisi');
        e.preventDefault();
        return false;
    }
    
    if (password === '') {
        showErrorAnimation('Password harus diisi');
        e.preventDefault();
        return false;
    }
    
    // Show loading state
    const loginBtn = document.getElementById('loginBtn');
    const originalText = loginBtn.innerHTML;
    loginBtn.innerHTML = '<span class="loading"></span> Memproses...';
    loginBtn.disabled = true;
    
    // Simulate processing (in real app, this would be handled by AJAX)
    setTimeout(() => {
        loginBtn.innerHTML = originalText;
        loginBtn.disabled = false;
    }, 2000);
});

// Social login handlers
document.querySelector('.google-btn').addEventListener('click', function() {
    showInfoAnimation('Fitur login dengan Google akan segera tersedia');
});

document.querySelector('.microsoft-btn').addEventListener('click', function() {
    showInfoAnimation('Fitur login dengan Microsoft akan segera tersedia');
});
</script>

<?php require_once 'includes/footer.php'; ?>