<?php
session_start();
require 'koneksi.php';

// Halaman ini khusus admin, jadi wajib login
if(!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

$error = '';
$novel = null;
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Redirect jika ID tidak valid
if ($id <= 0) {
    header('Location: manage_novels.php');
    exit();
}

// Proses update data jika metode request adalah POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $genre = trim($_POST['genre']);
    $description = trim($_POST['description']);
    $cover_image = trim($_POST['cover_image']);
    
    // Validasi
    if (empty($title) || empty($genre)) {
        $error = 'Judul dan Genre tidak boleh kosong!';
    } else {
        // Update data di database
        $stmt = $conn->prepare("UPDATE novels SET title = ?, genre = ?, description = ?, cover_image = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $title, $genre, $description, $cover_image, $id);
        
        if ($stmt->execute()) {
            // Jika berhasil, kembali ke halaman manajemen novel
            header("Location: manage_novels.php");
            exit();
        } else {
            $error = "Gagal memperbarui novel: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Ambil data novel yang akan diedit (jika bukan request POST atau jika ada error)
if ($novel === null) {
    $stmt = $conn->prepare("SELECT * FROM novels WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $novel = $result->fetch_assoc();
    } else {
        // Jika novel tidak ditemukan, set error
        $error = "Novel dengan ID tersebut tidak ditemukan.";
    }
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Novel - Admin Novely</title>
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
            <h2>Edit Novel</h2>
            
            <?php if($error): ?>
                <div style="background-color: var(--danger); color: #fff; padding: 1rem; border-radius: 5px; margin-bottom: 1.5rem; text-align: center;">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if($novel): ?>
            <form method="POST" action="edit_novel.php?id=<?php echo $id; ?>">
                <div class="form-group">
                    <label for="title">Judul Novel</label>
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($novel['title']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="genre">Genre</label>
                    <input type="text" id="genre" name="genre" value="<?php echo htmlspecialchars($novel['genre']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="cover_image">URL Gambar Cover</label>
                    <input type="text" id="cover_image" name="cover_image" value="<?php echo htmlspecialchars($novel['cover_image']); ?>">
                </div>
                <div class="form-group">
                    <label for="description">Deskripsi Singkat</label>
                    <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($novel['description']); ?></textarea>
                </div>
                <div class="form-actions">
                    <a href="manage_novels.php" class="btn-back">Batal</a>
                    <button type="submit" class="btn-submit">Update Novel</button>
                </div>
            </form>
            <?php else: ?>
                <p style="text-align: center;">Tidak dapat memuat data novel untuk diedit.</p>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <p>© 2025 Novely - Admin Panel</p>
    </footer>
    <script src="./styling/script.js"></script>
</body>
</html>