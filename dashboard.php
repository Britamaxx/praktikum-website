<?php
session_start();

// Jika user belum login, redirect ke halaman login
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
    <!-- Ganti path CSS sesuai struktur folder Anda -->
    <link rel="stylesheet" href="./styling/dashboard.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <img src="logo1.png" alt="Novely Logo" class="logo-image">
            Novely
        </div>
        <div class="nav-links">
            <a href="index.php">Beranda</a>
            <a href="dashboard.php" class="active">Dashboard</a>
            <span class="user-info">👤 <?php echo htmlspecialchars($username); ?></span>
            <a href="logout.php" class="btn-logout">Logout</a>
            <button class="theme-toggle" id="themeToggle">🌙</button>
        </div>
    </nav>

    <div class="container">
        <div class="welcome-section">
            <h1>Selamat Datang, <?php echo htmlspecialchars($username); ?>! 👋</h1>
            <p class="login-info">Login terakhir: <?php echo htmlspecialchars($loginTime); ?></p>
        </div>

        <div class="dashboard-grid">
            <div class="dashboard-card">
                <div class="card-icon">📚</div>
                <h3>Reading List</h3>
                <p class="card-number">12</p>
                <p class="card-desc">Novel dalam daftar baca</p>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">⭐</div>
                <h3>Favorites</h3>
                <p class="card-number">8</p>
                <p class="card-desc">Novel favorit</p>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">📖</div>
                <h3>Reading Progress</h3>
                <p class="card-number">5</p>
                <p class="card-desc">Novel sedang dibaca</p>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">✅</div>
                <h3>Completed</h3>
                <p class="card-number">23</p>
                <p class="card-desc">Novel selesai dibaca</p>
            </div>
        </div>

        <div class="section">
            <h2 class="section-title">Riwayat Bacaan Terakhir</h2>
            <div class="reading-history">
                <div class="history-item">
                    <img src="https://picsum.photos/80/120?random=1" alt="Novel Cover" class="history-cover">
                    <div class="history-info">
                        <h3>I Was Just Bluffing... Now They're All Emperors?!</h3>
                        <p class="history-chapter">Chapter 156 - The Final Battle</p>
                        <p class="history-time">Dibaca 2 jam yang lalu</p>
                        <div class="history-progress">
                            <div class="progress-bar" style="width: 75%;"></div>
                        </div>
                        <p class="progress-text">75% selesai</p>
                    </div>
                    <a href="#" class="btn-continue">Lanjut Baca</a>
                </div>

                <div class="history-item">
                    <img src="https://picsum.photos/80/120?random=2" alt="Novel Cover" class="history-cover">
                    <div class="history-info">
                        <h3>The Legendary Mechanic</h3>
                        <p class="history-chapter">Chapter 89 - New Discovery</p>
                        <p class="history-time">Dibaca 1 hari yang lalu</p>
                        <div class="history-progress">
                            <div class="progress-bar" style="width: 45%;"></div>
                        </div>
                        <p class="progress-text">45% selesai</p>
                    </div>
                    <a href="#" class="btn-continue">Lanjut Baca</a>
                </div>

                <div class="history-item">
                    <img src="https://picsum.photos/80/120?random=3" alt="Novel Cover" class="history-cover">
                    <div class="history-info">
                        <h3>Tales of Demons and Gods</h3>
                        <p class="history-chapter">Chapter 234 - Awakening Power</p>
                        <p class="history-time">Dibaca 3 hari yang lalu</p>
                        <div class="history-progress">
                            <div class="progress-bar" style="width: 92%;"></div>
                        </div>
                        <p class="progress-text">92% selesai</p>
                    </div>
                    <a href="#" class="btn-continue">Lanjut Baca</a>
                </div>
            </div>
        </div>

        <div class="section">
            <h2 class="section-title">Rekomendasi Untukmu</h2>
            <div class="novel-grid">
                <div class="novel-card">
                    <img class="novel-image" src="https://picsum.photos/200/280?random=10" alt="Novel Cover">
                    <div class="novel-info">
                        <div class="novel-title">Shadow Monarch's Path</div>
                        <div class="novel-genre">Action, Fantasy</div>
                    </div>
                </div>
                <div class="novel-card">
                    <img class="novel-image" src="https://picsum.photos/200/280?random=11" alt="Novel Cover">
                    <div class="novel-info">
                        <div class="novel-title">Immortal Cultivation Journey</div>
                        <div class="novel-genre">Martial Arts, Adventure</div>
                    </div>
                </div>
                <div class="novel-card">
                    <img class="novel-image" src="https://picsum.photos/200/280?random=12" alt="Novel Cover">
                    <div class="novel-info">
                        <div class="novel-title">The Regressor's Tale</div>
                        <div class="novel-genre">Fantasy, Romance</div>
                    </div>
                </div>
                <div class="novel-card">
                    <img class="novel-image" src="https://picsum.photos/200/280?random=13" alt="Novel Cover">
                    <div class="novel-info">
                        <div class="novel-title">Dimensional Merchant</div>
                        <div class="novel-genre">Sci-Fi, Adventure</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2025 Novely. Hak Cipta Dilindungi.</p>
    </footer>

    <script src="./styling/script.js"></script>
</body>
</html>