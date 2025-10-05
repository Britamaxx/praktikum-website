<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novely - Web Baca Novel</title>
    <link rel="stylesheet" href="./styling/index.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <img src="logo1.png" alt="Novely Logo" class="logo-image">
            Novely
        </div>
        <div class="search-bar">
            <input type="text" id="searchInput" placeholder="Cari novel...">
            <button id="searchButton">Cari</button>
        </div>
        <div class="nav-links">
            <a href="index.php">Novel List</a>
            <a href="index.php?genre=all">Genre</a>
            <?php if(isset($_SESSION['username'])): ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
            <?php endif; ?>
            <button class="theme-toggle" id="themeToggle">🌙</button>
        </div>
    </nav>

    <div class="container">
        <div class="main-content">
            <div>
                <?php
                $genre = isset($_GET['genre']) ? $_GET['genre'] : '';
                if($genre):
                ?>
                <section class="section">
                    <h2 class="section-title">Genre: <?php echo htmlspecialchars(ucfirst($genre)); ?></h2>
                    <p class="filter-info">Menampilkan novel dengan genre <?php echo htmlspecialchars($genre); ?></p>
                </section>
                <?php endif; ?>

                <section class="section">
                    <h2 class="section-title">Novel Terpopuler</h2>
                    <div class="novel-grid">
                        <div class="novel-card">
                            <img class="novel-image" src="https://picsum.photos/200/280?random=1" alt="Novel Cover">
                            <div class="novel-info">
                                <div class="novel-title">I Was Just Bluffing... Now They're All Emperors?!</div>
                            </div>
                        </div>
                        <div class="novel-card">
                            <img class="novel-image" src="https://picsum.photos/200/280?random=2" alt="Novel Cover">
                            <div class="novel-info">
                                <div class="novel-title">The Legendary Mechanic</div>
                            </div>
                        </div>
                        <div class="novel-card">
                            <img class="novel-image" src="https://picsum.photos/200/280?random=3" alt="Novel Cover">
                            <div class="novel-info">
                                <div class="novel-title">Pampered by My Three Brothers</div>
                            </div>
                        </div>
                        <div class="novel-card">
                            <img class="novel-image" src="https://picsum.photos/200/280?random=4" alt="Novel Cover">
                            <div class="novel-info">
                                <div class="novel-title">World Defying Dan God</div>
                            </div>
                        </div>
                        <div class="novel-card">
                            <img class="novel-image" src="https://picsum.photos/200/280?random=5" alt="Novel Cover">
                            <div class="novel-info">
                                <div class="novel-title">Martial God Asura</div>
                            </div>
                        </div>
                        <div class="novel-card">
                            <img class="novel-image" src="https://picsum.photos/200/280?random=6" alt="Novel Cover">
                            <div class="novel-info">
                                <div class="novel-title">Against the Gods</div>
                            </div>
                        </div>
                        <div class="novel-card">
                            <img class="novel-image" src="https://picsum.photos/200/280?random=7" alt="Novel Cover">
                            <div class="novel-info">
                                <div class="novel-title">Tales of Demons and Gods</div>
                            </div>
                        </div>
                        <div class="novel-card">
                            <img class="novel-image" src="https://picsum.photos/200/280?random=8" alt="Novel Cover">
                            <div class="novel-info">
                                <div class="novel-title">Versatile Mage</div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="section">
                    <h2 class="section-title">Rilis Terbaru</h2>
                    <div class="latest-releases">
                        <div class="release-item">
                            <div class="release-title">The World Is Mine For The Taking</div>
                            <div class="release-info">
                                <span class="release-chapter">Chapter 887</span>
                                <span>1 min ago</span>
                            </div>
                        </div>
                        <div class="release-item">
                            <div class="release-title">Final Life Online</div>
                            <div class="release-info">
                                <span class="release-chapter">Chapter 102</span>
                                <span>3 min ago</span>
                            </div>
                        </div>
                        <div class="release-item">
                            <div class="release-title">The Greek Villain</div>
                            <div class="release-info">
                                <span class="release-chapter">Chapter 72</span>
                                <span>7 min ago</span>
                            </div>
                        </div>
                        <div class="release-item">
                            <div class="release-title">Supreme Magus</div>
                            <div class="release-info">
                                <span class="release-chapter">Chapter 3451</span>
                                <span>12 min ago</span>
                            </div>
                        </div>
                        <div class="release-item">
                            <div class="release-title">Keyboard Immortal</div>
                            <div class="release-info">
                                <span class="release-chapter">Chapter 2156</span>
                                <span>18 min ago</span>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <aside class="sidebar">
                <div class="genre-section">
                    <h3 class="genre-title">Genre</h3>
                    <div class="genre-grid">
                        <a href="index.php?genre=action" class="genre-btn">Action</a>
                        <a href="index.php?genre=adventure" class="genre-btn">Adventure</a>
                        <a href="index.php?genre=comedy" class="genre-btn">Comedy</a>
                        <a href="index.php?genre=drama" class="genre-btn">Drama</a>
                        <a href="index.php?genre=fantasy" class="genre-btn">Fantasy</a>
                        <a href="index.php?genre=harem" class="genre-btn">Harem</a>
                        <a href="index.php?genre=romance" class="genre-btn">Romance</a>
                        <a href="index.php?genre=isekai" class="genre-btn">Isekai</a>
                        <a href="index.php?genre=historical" class="genre-btn">Historical</a>
                        <a href="index.php?genre=martial-arts" class="genre-btn">Martial Arts</a>
                        <a href="index.php?genre=mystery" class="genre-btn">Mystery</a>
                        <a href="index.php?genre=sci-fi" class="genre-btn">Sci-Fi</a>
                    </div>
                </div>
            </aside>
        </div>
    </div>

    <footer>
        <p>© 2025 Novely. Hak Cipta Dilindungi.</p>
    </footer>

    <script src="./styling/script.js"></script>
</body>
</html>