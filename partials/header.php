<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Default brand link
$brandLink = "index.php";

if (isset($_SESSION['user_id']) && isset($_SESSION['user_role'])) {
    if ($_SESSION['user_role'] === 'admin') {
        $brandLink = "dashboard.php";       // Admin dashboard
    } elseif ($_SESSION['user_role'] === 'user') {
        $brandLink = "user-dashboard.php";  // User dashboard
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PosePerfect - Master the Art of Posing</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">

    <!-- PWA Manifest -->
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#6366f1">
    <link rel="apple-touch-icon" href="assets/icons/icon-192x192.png">
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container">
    <!-- Brand -->
    <?php if (isset($_SESSION['user_id'])): ?>
      <div class="dropdown">
        <a class="navbar-brand dropdown-toggle" href="#" id="brandDropdown"
           role="button" data-bs-toggle="dropdown" aria-expanded="false">
          <img src="assets/icons/logo.svg" alt="PosePerfect Logo" height="40">
        </a>
        <ul class="dropdown-menu" aria-labelledby="brandDropdown">
          
          <!-- Common for all logged-in users -->
          <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person-circle"></i> Profile</a></li>

          <!-- Admin only -->
          <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
            <li><a class="dropdown-item" href="dashboard.php"><i class="bi bi-speedometer2"></i> Admin Dashboard</a></li>
          <?php endif; ?>

          <!-- User only -->
          <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'user'): ?>
            <li><a class="dropdown-item" href="user-dashboard.php"><i class="bi bi-speedometer"></i> User Dashboard</a></li>
          <?php endif; ?>

          <!-- Divider + Logout -->
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
        </ul>
      </div>
    <?php else: ?>
      <!-- Guest sees only brand -->
      <a class="navbar-brand" href="<?= $brandLink ?>">
        <img src="assets/icons/logo.svg" alt="PosePerfect Logo" height="40">
      </a>
    <?php endif; ?>

    <!-- Mobile Toggle -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
            data-bs-target="#navbarNav" aria-controls="navbarNav" 
            aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu -->
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-house-door"></i> <span class="nav-text">Home</span></a></li>
        <li class="nav-item"><a class="nav-link" href="learn.php"><i class="bi bi-play-circle"></i> <span class="nav-text">Learn</span></a></li>
        <li class="nav-item"><a class="nav-link" href="poses.php"><i class="bi bi-images"></i> <span class="nav-text">Poses</span></a></li>
        <li class="nav-item"><a class="nav-link" href="camera.php"><i class="bi bi-camera-fill"></i> <span class="nav-text">Camera</span></a></li>
        <li class="nav-item"><a class="nav-link" href="blog.php"><i class="bi bi-journal-text"></i> <span class="nav-text">Blog</span></a></li>
        
        <!-- Search Icon -->
        <li class="nav-item">
          <button class="nav-link search-trigger" id="searchTrigger" type="button">
            <i class="bi bi-search"></i>
            <span class="nav-text">Search</span>
          </button>
        </li>

        <!-- Show Login only for guests -->
        <?php if (!isset($_SESSION['user_id'])): ?>
          <li class="nav-item"><a class="nav-link" href="login.php"><i class="bi bi-box-arrow-in-right"></i> <span class="nav-text">Login</span></a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Search Modal -->
<div id="searchModal" class="search-modal">
  <div class="search-modal-content">
    <div class="search-modal-header">
      <h3><i class="bi bi-search"></i> Search Poses & Tutorials</h3>
      <button class="search-close" id="closeSearchModal">
        <i class="bi bi-x-lg"></i>
      </button>
    </div>
    <div class="search-modal-body">
      <div class="search-input-wrapper">
        <i class="bi bi-search search-input-icon"></i>
        <input type="text" id="navbarSearchInput" 
               placeholder="Search for poses, tutorials, photography tips..." 
               class="search-modal-input"
               autocomplete="off">
        <button class="search-submit-btn" id="navbarSearchBtn">
          <i class="bi bi-arrow-right"></i>
        </button>
      </div>
      
      <!-- Quick Search Categories -->
      <div class="quick-search-categories">
        <p class="quick-search-label">Quick Search:</p>
        <div class="category-tags">
          <button class="category-tag" data-search="men poses">Men Poses</button>
          <button class="category-tag" data-search="women poses">Women Poses</button>
          <button class="category-tag" data-search="couples poses">Couples</button>
          <button class="category-tag" data-search="group poses">Groups</button>
          <button class="category-tag" data-search="fashion photography">Fashion</button>
          <button class="category-tag" data-search="portrait photography">Portrait</button>
          <button class="category-tag" data-search="wedding photography">Wedding</button>
          <button class="category-tag" data-search="lighting tips">Lighting</button>
        </div>
      </div>

      <!-- Search Results -->
      <div id="navbarSearchResults" class="search-results-container"></div>
      <div id="navbarSearchLoading" class="search-loading-indicator" style="display: none;">
        <div class="loading-spinner-small"></div>
        <span>Searching...</span>
      </div>
    </div>
  </div>
</div>

<style>
/* Navbar Search Styles */
.search-trigger {
  background: transparent !important;
  border: none !important;
  cursor: pointer;
  padding: 0.5rem 1rem !important;
}

.search-trigger:hover {
  color: var(--primary-color) !important;
}

.nav-text {
  margin-left: 5px;
}

@media (max-width: 991px) {
  .nav-text {
    margin-left: 10px;
  }
}

/* Search Modal */
.search-modal {
  display: none;
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.95);
  z-index: 10000;
  animation: fadeIn 0.3s ease;
  overflow-y: auto;
}

.search-modal.active {
  display: flex;
  align-items: flex-start;
  justify-content: center;
  padding: 20px;
  padding-top: 60px;
}

.search-modal-content {
  width: 100%;
  max-width: 800px;
  background: var(--dark-bg-light);
  border-radius: 20px;
  box-shadow: var(--shadow-xl);
  overflow: hidden;
  animation: slideDown 0.3s ease;
}

@keyframes slideDown {
  from {
    opacity: 0;
    transform: translateY(-30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.search-modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 25px 30px;
  border-bottom: 1px solid var(--dark-bg-lighter);
}

.search-modal-header h3 {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  font-weight: 700;
  color: var(--text-primary);
  display: flex;
  align-items: center;
  gap: 12px;
}

.search-close {
  background: transparent;
  border: none;
  color: var(--text-secondary);
  font-size: 1.5rem;
  cursor: pointer;
  padding: 8px;
  border-radius: 50%;
  transition: all 0.3s ease;
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.search-close:hover {
  background: var(--dark-bg-lighter);
  color: var(--text-primary);
}

.search-modal-body {
  padding: 30px;
}

.search-input-wrapper {
  position: relative;
  display: flex;
  align-items: center;
  margin-bottom: 30px;
}

.search-input-icon {
  position: absolute;
  left: 20px;
  color: var(--text-muted);
  font-size: 1.2rem;
  z-index: 1;
}

.search-modal-input {
  flex: 1;
  padding: 18px 60px 18px 55px;
  background: var(--dark-bg);
  border: 2px solid var(--dark-bg-lighter);
  border-radius: 50px;
  color: var(--text-primary);
  font-size: 1rem;
  transition: all 0.3s ease;
  outline: none;
}

.search-modal-input:focus {
  border-color: var(--primary-color);
  box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
}

.search-submit-btn {
  position: absolute;
  right: 5px;
  width: 50px;
  height: 50px;
  background: var(--gradient-primary);
  border: none;
  border-radius: 50%;
  color: white;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.3s ease;
  font-size: 1.2rem;
}

.search-submit-btn:hover {
  transform: scale(1.1);
  box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
}

/* Quick Search Categories */
.quick-search-categories {
  margin-bottom: 30px;
}

.quick-search-label {
  color: var(--text-secondary);
  font-size: 0.9rem;
  margin-bottom: 15px;
  font-weight: 500;
}

.category-tags {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
}

.category-tag {
  padding: 10px 20px;
  background: var(--dark-bg);
  border: 1px solid var(--dark-bg-lighter);
  border-radius: 25px;
  color: var(--text-secondary);
  font-size: 0.9rem;
  cursor: pointer;
  transition: all 0.3s ease;
  white-space: nowrap;
}

.category-tag:hover {
  background: var(--gradient-primary);
  border-color: var(--primary-color);
  color: white;
  transform: translateY(-2px);
}

/* Search Results Container */
.search-results-container {
  min-height: 200px;
  max-height: 500px;
  overflow-y: auto;
}

.search-results-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 20px;
}

.search-result-item {
  background: var(--dark-bg);
  border-radius: 12px;
  overflow: hidden;
  border: 1px solid var(--dark-bg-lighter);
  transition: all 0.3s ease;
  cursor: pointer;
}

.search-result-item:hover {
  transform: translateY(-5px);
  border-color: var(--primary-color);
  box-shadow: var(--shadow-lg);
}

.search-result-item img {
  width: 100%;
  height: 150px;
  object-fit: cover;
  display: block;
}

.search-result-item-info {
  padding: 15px;
}

.search-result-item-info h4 {
  font-size: 0.95rem;
  color: var(--text-primary);
  margin: 0 0 5px 0;
  font-weight: 600;
}

.search-result-item-info p {
  font-size: 0.85rem;
  color: var(--text-muted);
  margin: 0;
}

.search-loading-indicator {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 15px;
  padding: 40px;
  color: var(--text-secondary);
}

.loading-spinner-small {
  width: 30px;
  height: 30px;
  border: 3px solid var(--dark-bg-lighter);
  border-top: 3px solid var(--primary-color);
  border-radius: 50%;
  animation: spin 1s linear infinite;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

/* Mobile Responsive */
@media (max-width: 768px) {
  .search-modal.active {
    padding: 10px;
    padding-top: 20px;
  }

  .search-modal-content {
    border-radius: 16px;
  }

  .search-modal-header {
    padding: 20px;
  }

  .search-modal-body {
    padding: 20px;
  }

  .search-results-grid {
    grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    gap: 15px;
  }

  .category-tags {
    gap: 8px;
  }

  .category-tag {
    padding: 8px 16px;
    font-size: 0.85rem;
  }
}
</style>

<script>
// Search Modal Functionality
const searchTrigger = document.getElementById('searchTrigger');
const searchModal = document.getElementById('searchModal');
const closeSearchModal = document.getElementById('closeSearchModal');
const navbarSearchInput = document.getElementById('navbarSearchInput');
const navbarSearchBtn = document.getElementById('navbarSearchBtn');
const navbarSearchResults = document.getElementById('navbarSearchResults');
const navbarSearchLoading = document.getElementById('navbarSearchLoading');
const categoryTags = document.querySelectorAll('.category-tag');

// Open search modal
searchTrigger.addEventListener('click', () => {
  searchModal.classList.add('active');
  navbarSearchInput.focus();
  document.body.style.overflow = 'hidden';
});

// Close search modal
closeSearchModal.addEventListener('click', () => {
  searchModal.classList.remove('active');
  document.body.style.overflow = '';
  navbarSearchResults.innerHTML = '';
});

// Close on escape key
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape' && searchModal.classList.contains('active')) {
    closeSearchModal.click();
  }
});

// Close on outside click
searchModal.addEventListener('click', (e) => {
  if (e.target === searchModal) {
    closeSearchModal.click();
  }
});

// Search function
function performNavbarSearch(query) {
  if (!query.trim()) return;

  navbarSearchLoading.style.display = 'flex';
  navbarSearchResults.innerHTML = '';

  // Use the same search API as index page
  const apiKey = "AIzaSyA6m-y5H1u1iRg3W1GgRVJbprdApTCw1E4";
  const searchEngineId = "f3cefe73a21d947d7";
  const url = `https://www.googleapis.com/customsearch/v1?key=${apiKey}&cx=${searchEngineId}&q=${encodeURIComponent(query)}&searchType=image&start=1&num=12`;

  fetch(url)
    .then(response => response.json())
    .then(data => {
      navbarSearchLoading.style.display = 'none';

      if (data.items && data.items.length > 0) {
        const grid = document.createElement('div');
        grid.className = 'search-results-grid';

        data.items.forEach(item => {
          const resultItem = document.createElement('div');
          resultItem.className = 'search-result-item';
          
          const img = document.createElement('img');
          img.src = item.link;
          img.alt = item.title || 'Pose';
          img.loading = 'lazy';

          const info = document.createElement('div');
          info.className = 'search-result-item-info';
          
          const title = document.createElement('h4');
          title.textContent = (item.title || 'Pose').substring(0, 50);
          
          const desc = document.createElement('p');
          desc.textContent = (item.snippet || '').substring(0, 60) + '...';

          info.appendChild(title);
          info.appendChild(desc);
          resultItem.appendChild(img);
          resultItem.appendChild(info);
          
          // Click to view full size
          resultItem.addEventListener('click', () => {
            window.open(item.link, '_blank');
          });

          grid.appendChild(resultItem);
        });

        navbarSearchResults.appendChild(grid);
      } else {
        navbarSearchResults.innerHTML = `
          <div style="text-align: center; padding: 40px; color: var(--text-secondary);">
            <i class="bi bi-search" style="font-size: 3rem; margin-bottom: 15px; display: block;"></i>
            <p>No results found. Try different keywords.</p>
          </div>
        `;
      }
    })
    .catch(err => {
      navbarSearchLoading.style.display = 'none';
      navbarSearchResults.innerHTML = `
        <div style="text-align: center; padding: 40px; color: var(--text-secondary);">
          <i class="bi bi-exclamation-triangle" style="font-size: 3rem; margin-bottom: 15px; display: block;"></i>
          <p>Search error. Please try again.</p>
        </div>
      `;
      console.error('Search error:', err);
    });
}

// Search on button click
navbarSearchBtn.addEventListener('click', () => {
  performNavbarSearch(navbarSearchInput.value);
});

// Search on Enter key
navbarSearchInput.addEventListener('keypress', (e) => {
  if (e.key === 'Enter') {
    performNavbarSearch(navbarSearchInput.value);
  }
});

// Category tag clicks
categoryTags.forEach(tag => {
  tag.addEventListener('click', () => {
    const query = tag.getAttribute('data-search');
    navbarSearchInput.value = query;
    performNavbarSearch(query);
  });
});
</script>