// Toggle Theme Function
function toggleTheme() {
    const body = document.body;
    const themeToggle = document.querySelector('.theme-toggle');
    
    body.classList.toggle('light-theme');
    
    // Simpan preferensi tema ke localStorage
    if (body.classList.contains('light-theme')) {
        themeToggle.textContent = '☀️';
        localStorage.setItem('theme', 'light');
    } else {
        themeToggle.textContent = '🌙';
        localStorage.setItem('theme', 'dark');
    }
}

// Load saved theme on page load
function loadTheme() {
    const savedTheme = localStorage.getItem('theme');
    const body = document.body;
    const themeToggle = document.querySelector('.theme-toggle');
    
    if (savedTheme === 'light') {
        body.classList.add('light-theme');
        if (themeToggle) {
            themeToggle.textContent = '☀️';
        }
    } else {
        if (themeToggle) {
            themeToggle.textContent = '🌙';
        }
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    // Load saved theme
    loadTheme();
    
    // Add theme toggle event listener
    const themeToggle = document.querySelector('.theme-toggle');
    if (themeToggle) {
        themeToggle.addEventListener('click', toggleTheme);
    }
    
    // Add click animations to novel cards
    const novelCards = document.querySelectorAll('.novel-card');
    
    novelCards.forEach(card => {
        card.addEventListener('click', function() {
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = '';
            }, 100);
            
            // Prompt untuk login (hanya jika belum login)
            setTimeout(() => {
                // Cek apakah user sudah login dengan melihat ada tidaknya elemen .user-info
                const isLoggedIn = document.querySelector('.user-info');
                if (!isLoggedIn) {
                    alert('Login terlebih dahulu untuk membaca novel ini!');
                } else {
                    alert('Fitur baca novel sedang dalam pengembangan!');
                }
            }, 150);
        });
    });
    
    // Release item click handlers
    const releaseItems = document.querySelectorAll('.release-item');
    
    releaseItems.forEach(item => {
        item.addEventListener('click', function() {
            const title = this.querySelector('.release-title').textContent;
            const chapter = this.querySelector('.release-chapter').textContent;
            
            // Cek apakah user sudah login
            const isLoggedIn = document.querySelector('.user-info');
            if (!isLoggedIn) {
                alert(`Login terlebih dahulu untuk membaca ${title} - ${chapter}!`);
            } else {
                alert(`Membuka ${title} - ${chapter}...`);
            }
        });
    });
    
    // Continue reading button handlers
    const continueButtons = document.querySelectorAll('.btn-continue');
    
    continueButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const historyItem = this.closest('.history-item');
            const title = historyItem.querySelector('h3').textContent;
            const chapter = historyItem.querySelector('.history-chapter').textContent;
            
            alert(`Melanjutkan membaca:\n${title}\n${chapter}`);
        });
    });
    
    // Search functionality
    const searchButton = document.getElementById('searchButton');
    const searchInput = document.getElementById('searchInput');
    
    if (searchButton && searchInput) {
        searchButton.addEventListener('click', function() {
            const query = searchInput.value.trim();
            if (query) {
                alert(`Mencari novel: "${query}"\nFitur pencarian sedang dalam pengembangan!`);
            } else {
                alert('Masukkan kata kunci pencarian!');
            }
        });
        
        // Search on Enter key
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchButton.click();
            }
        });
    }
    
    // Genre button handlers
    const genreButtons = document.querySelectorAll('.genre-btn');
    
    genreButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            // Biarkan link berfungsi normal, hanya tambahkan efek visual
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = '';
            }, 100);
        });
    });
});

// Smooth scroll untuk navigasi
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});