<?php
session_start();
if(!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}
$username = $_SESSION['username'];
$loginTime = isset($_SESSION['login_time']) ? $_SESSION['login_time'] : 'Unknown';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Novely</title>
    <link rel="stylesheet" href="./styling/dashboard.css">
    <style>
        .dashboard-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 3rem; }
        .dashboard-card { background-color: var(--bg-card); padding: 2rem; border-radius: 12px; text-align: center; border: 1px solid var(--border); }
        .card-icon { font-size: 3rem; margin-bottom: 1rem; }
        .dashboard-card h3 { color: var(--accent); font-size: 1.3rem; margin-bottom: 0.5rem; }
        .card-number { font-size: 2.5rem; font-weight: bold; margin: 1rem 0; }
        .card-desc { color: var(--text-secondary); font-size: 0.9rem; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <img src="logo1.png" alt="Novely Logo" class="logo-image"> Novely
        </div>
        <div class="nav-links">
            <a href="index.php">Lihat Situs</a>
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="manage_novels.php">Kelola Novel</a>
            <span class="user-info">👤 Admin: <?php echo htmlspecialchars($username); ?></span>
            <a href="logout.php" class="btn-logout">Logout</a>
            <button class="theme-toggle" id="themeToggle">🌙</button>
        </div>
    </nav>

    <div class="container">
        <div class="welcome-section">
            <h1>Selamat Datang, Admin <?php echo htmlspecialchars($username); ?>! 👋</h1>
            <p class="login-info">Login terakhir: <?php echo htmlspecialchars($loginTime); ?></p>
        </div>

        <div class="dashboard-grid">
            <div class="dashboard-card">
                <div class="card-icon">📚</div>
                <h3>Total Novel</h3>
                <p class="card-number">15</p>
                <p class="card-desc">Jumlah novel di database</p>
            </div>
            <div class="dashboard-card">
                <div class="card-icon">👥</div>
                <h3>Total User</h3>
                <p class="card-number">128</p>
                <p class="card-desc">Pengguna terdaftar</p>
            </div>
            <div class="dashboard-card">
                <div class="card-icon">📖</div>
                <h3>Pembaca Aktif</h3>
                <p class="card-number">76</p>
                <p class="card-desc">User yang aktif minggu ini</p>
            </div>
            <div class="dashboard-card">
                <div class="card-icon">⭐</div>
                <h3>Genre Populer</h3>
                <p class="card-number">Fantasy</p>
                <p class="card-desc">Genre paling banyak dibaca</p>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2025 Novely - Admin Panel</p>
    </footer>

    <script src="./styling/script.js"></script>
</body>
</html>