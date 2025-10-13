<?php
session_start();
require_once 'koneksi.php';

// Halaman ini khusus admin, jadi wajib login
if(!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

$username = $_SESSION['username'];
$sql = "SELECT id, title, genre FROM novels ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Novel - Admin Novely</title>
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
            <span class="user-info">👤 Admin: <?php echo htmlspecialchars($username); ?></span>
            <a href="logout.php" class="btn-logout">Logout</a>
            <button class="theme-toggle" id="themeToggle">🌙</button>
        </div>
    </nav>

    <div class="container">
        <div class="section">
            <div class="section-header">
                <h2 class="section-title">Manajemen Novel</h2>
                <a href="tambah_novel.php" class="btn-add">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                    Tambah Novel Baru
                </a>
            </div>
            <div class="novel-management-container">
                <table class="novel-table">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Genre</th>
                            <th style="width: 15%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <div class="novel-title"><?php echo htmlspecialchars($row['title']); ?></div>
                                    <small class="novel-genre">ID: <?php echo $row['id']; ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($row['genre']); ?></td>
                                <td class="action-buttons">
                                    <a href="edit_novel.php?id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                                    <a href="hapus_novel.php?id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Anda yakin ingin menghapus novel ini?');">Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" style="text-align: center; padding: 2rem;">
                                    Belum ada novel. Klik "Tambah Novel Baru" untuk memulai.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2025 Novely - Admin Panel</p>
    </footer>
    <script src="./styling/script.js"></script>
</body>
</html>
<?php $conn->close(); ?>