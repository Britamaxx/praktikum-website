<?php
session_start();
// Halaman ini khusus admin, jadi wajib login
if(!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

$error = '';
// Proses form jika metode request adalah POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require 'koneksi.php';
    $title = trim($_POST['title']);
    $genre = trim($_POST['genre']);
    $description = trim($_POST['description']);
    $cover_image = trim($_POST['cover_image']);

    // Validasi sederhana
    if (empty($title) || empty($genre)) {
        $error = 'Judul dan Genre tidak boleh kosong!';
    } else {
        // Gunakan prepared statement untuk keamanan
        $stmt = $conn->prepare("INSERT INTO novels (title, genre, description, cover_image) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $title, $genre, $description, $cover_image);
        if ($stmt->execute()) {
            // Jika berhasil, kembali ke halaman manajemen novel
            header("Location: manage_novels.php");
            exit();
        } else {
            $error = "Gagal menambahkan novel: " . $stmt->error;
        }
        $stmt->close();
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Novel - Admin Novely</title>
    <link rel="stylesheet" href="./styling/dashboard.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <img src="logo1.png" alt="Novely Logo" class="logo-image"> Novely
        </div>
        <div class="nav-links">
            <a href="index.php">Lihat Situs</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="manage_novels.php" class="active">Kelola Novel</a>
            <span class="user-info">👤 Admin: <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a href="logout.php" class="btn-logout">Logout</a>
            <button class="theme-toggle" id="themeToggle">🌙</button>
        </div>
    </nav>

    <div class="form-container">
        <div class="form-box">
            <h2>Tambah Novel Baru</h2>
            <?php if($error): ?>
                <div style="background-color: var(--danger); color: #fff; padding: 1rem; border-radius: 5px; margin-bottom: 1.5rem; text-align: center;">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            <form method="POST" action="tambah_novel.php">
                <div class="form-group">
                    <label for="title">Judul Novel</label>
                    <input type="text" id="title" name="title" placeholder="Contoh: The Legendary Mechanic" required>
                </div>
                <div class="form-group">
                    <label for="genre">Genre</label>
                    <input type="text" id="genre" name="genre" placeholder="Contoh: Sci-Fi, Adventure" required>
                </div>
                <div class="form-group">
                    <label for="cover_image">URL Gambar Cover</label>
                    <input type="text" id="cover_image" name="cover_image" placeholder="https://.../gambar.jpg">
                </div>
                <div class="form-group">
                    <label for="description">Deskripsi Singkat</label>
                    <textarea id="description" name="description" rows="4"></textarea>
                </div>
                <div class="form-actions">
                    <a href="manage_novels.php" class="btn-back">Batal</a>
                    <button type="submit" class="btn-submit">Simpan Novel</button>
                </div>
            </form>
        </div>
    </div>

    <footer>
        <p>© 2025 Novely - Admin Panel</p>
    </footer>
    <script src="./styling/script.js"></script>
</body>
</html>