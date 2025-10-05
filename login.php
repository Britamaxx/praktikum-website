<?php
session_start();

// Jika user sudah login, redirect ke dashboard
if(isset($_SESSION['username'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

// Proses login
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    
    // Validasi sederhana (dalam praktik nyata, gunakan database dan hash password)
    if($username !== '' && $password !== '') {
        // Simpan username ke session
        $_SESSION['username'] = $username;
        $_SESSION['login_time'] = date('Y-m-d H:i:s');
        
        // Redirect ke dashboard
        header('Location: dashboard.php');
        exit();
    } else {
        $error = 'Username dan password tidak boleh kosong!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Novely</title>
    <link rel="stylesheet" href="./styling/login.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="logo-section">
                <img src="logo1.png" alt="Novely Logo" class="logo-large">
                <h1>Novely</h1>

            </div>
            
            <form method="POST" action="login.php" class="login-form">
                
                <?php if($error): ?>
                <div class="error-message">
                    <?php echo htmlspecialchars($error); ?>
                </div>
                <?php endif; ?>
                
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Masukkan username" required>
                </div>  
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                </div>
                
                <button type="submit" class="btn-login">Login</button>
                
                <div class="form-footer">
                    <p>Belum punya akun? <a href="#">Daftar sekarang</a></p>
                    <p><a href="index.php">Kembali ke beranda</a></p>
                </div>
            </form>
            
            <div class="demo-info">
                <p><strong>Demo:</strong> Gunakan username dan password apapun untuk login</p>
            </div>
        </div>
    </div>
    
    <script src="script.js"></script>
</body>
</html>