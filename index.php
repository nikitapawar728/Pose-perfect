<?php include 'partials/header.php'; ?>

<!-- Hero Section -->
<section class="hero">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-8 mx-auto text-center hero-text">
        <h1 class="hero-title">
          Master the Art of <span class="gradient-text">Posing</span>
        </h1>
        <p class="hero-subtitle">
          Your personal AI-powered photography assistant
        </p>
        <p class="hero-description">
          Discover thousands of professional poses, learn from tutorials, and capture perfect shots with our AI camera.
        </p>

        <div class="hero-actions">
          <a href="camera.php" class="btn btn-camera">
            <i class="bi bi-camera-fill"></i> Open AI Camera
          </a>
          <button id="quickCameraBtn" class="btn btn-camera-quick">
            <i class="bi bi-lightning-fill"></i> Quick Snap
          </button>
        </div>

        <div class="hero-secondary-actions">
          <a href="poses.php" class="btn btn-secondary-outline">
            <i class="bi bi-grid-fill"></i> Browse Poses
          </a>
          <a href="learn.php" class="btn btn-secondary-outline">
            <i class="bi bi-play-circle-fill"></i> Watch Tutorials
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Scroll Indicator -->
  <div class="scroll-indicator">
    <div class="mouse">
      <div class="wheel"></div>
    </div>
  </div>
</section>

<!-- Quick Camera Modal -->
<div id="quickCameraModal" class="quick-camera-modal" style="display: none;">
  <div class="quick-camera-content">
    <div class="quick-camera-header">
      <h3><i class="bi bi-camera"></i> Quick Capture</h3>
      <button id="closeQuickCamera" class="close-camera">
        <i class="bi bi-x-lg"></i>
      </button>
    </div>
    <div class="quick-camera-preview">
      <video id="quickVideo" autoplay playsinline></video>
      <canvas id="quickCanvas" style="display: none;"></canvas>

      <div id="quickPreview" class="quick-preview" style="display: none;">
        <img id="quickPreviewImg" src="" alt="Captured">
        <div class="quick-preview-actions">
          <button id="quickDownload" class="btn btn-primary">
            <i class="bi bi-download"></i> Save
          </button>
          <button id="quickRetake" class="btn btn-secondary-outline">
            <i class="bi bi-arrow-counterclockwise"></i> Retake
          </button>
        </div>
      </div>

      <div class="quick-camera-controls">
        <button id="quickCaptureBtn" class="btn-capture-ring">
          <div class="capture-inner"></div>
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Stats Section -->
<section class="stats-section">
  <div class="container">
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon">
          <i class="bi bi-camera-fill"></i>
        </div>
        <div class="stat-content">
          <h3 class="stat-number" data-target="1000">0</h3>
          <p class="stat-label">Poses Available</p>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">
          <i class="bi bi-play-circle-fill"></i>
        </div>
        <div class="stat-content">
          <h3 class="stat-number" data-target="500">0</h3>
          <p class="stat-label">Video Tutorials</p>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">
          <i class="bi bi-people-fill"></i>
        </div>
        <div class="stat-content">
          <h3 class="stat-number" data-target="5000">0</h3>
          <p class="stat-label">Active Users</p>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">
          <i class="bi bi-star-fill"></i>
        </div>
        <div class="stat-content">
          <h3 class="stat-number" data-target="4.8">0</h3>
          <p class="stat-label">App Rating</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Features Section -->
<section class="features-section">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">Everything You Need</h2>
      <p class="section-subtitle">Master photography with our comprehensive tools and resources</p>
    </div>
    
    <div class="features-grid">
      <div class="feature-card">
        <div class="feature-icon-wrapper">
          <div class="feature-icon">
            <i class="bi bi-camera-video-fill"></i>
          </div>
          <div class="feature-badge">New</div>
        </div>
        <h3>AI Camera</h3>
        <p>Smart auto-capture with face detection. Take perfect photos automatically.</p>
        <a href="camera.php" class="feature-link">
          Try It Now <i class="bi bi-arrow-right"></i>
        </a>
      </div>

      <div class="feature-card">
        <div class="feature-icon-wrapper">
          <div class="feature-icon">
            <i class="bi bi-images"></i>
          </div>
        </div>
        <h3>Pose Guides</h3>
        <p>Hundreds of professional poses for individuals, couples, and groups.</p>
        <a href="poses.php" class="feature-link">
          Explore <i class="bi bi-arrow-right"></i>
        </a>
      </div>

      <div class="feature-card">
        <div class="feature-icon-wrapper">
          <div class="feature-icon">
            <i class="bi bi-play-circle-fill"></i>
          </div>
        </div>
        <h3>Video Tutorials</h3>
        <p>Learn from YouTube tutorials on photography, lighting, and editing.</p>
        <a href="learn.php" class="feature-link">
          Watch <i class="bi bi-arrow-right"></i>
        </a>
      </div>

      <div class="feature-card">
        <div class="feature-icon-wrapper">
          <div class="feature-icon">
            <i class="bi bi-book-fill"></i>
          </div>
        </div>
        <h3>Photography Basics</h3>
        <p>Step-by-step guides to cameras, lighting, composition, and editing.</p>
        <a href="basics.php" class="feature-link">
          Learn <i class="bi bi-arrow-right"></i>
        </a>
      </div>

      <div class="feature-card">
        <div class="feature-icon-wrapper">
          <div class="feature-icon">
            <i class="bi bi-journal-text"></i>
          </div>
        </div>
        <h3>Blog & Tips</h3>
        <p>Latest articles, gear reviews, and creative photography ideas.</p>
        <a href="blog.php" class="feature-link">
          Read More <i class="bi bi-arrow-right"></i>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Search Section -->
<section id="search-area" class="search-section">
  <div class="container">
    <div class="search-header">
      <h2>🔍 Find New Poses & Tutorials</h2>
      <p>Search through thousands of photography resources</p>
    </div>
    <div class="search-wrapper">
      <div class="search-input-group">
        <i class="bi bi-search search-icon"></i>
        <input type="text" id="searchBox" placeholder="Search poses, tutorials, or photography tips..." 
               class="search-input">
        <button onclick="startSearch()" class="btn btn-search">
          <i class="bi bi-search"></i> Search
        </button>
      </div>
    </div>

    <!-- Results -->
    <div id="results" class="search-results"></div>
    <div id="loading" class="search-loading" style="display:none;">
      <div class="loading-spinner"></div>
      <p>Searching...</p>
    </div>

    <!-- Load More Button -->
    <button id="loadMoreBtn" onclick="loadMore()" 
            class="btn btn-load-more" style="display:none;">
      <i class="bi bi-arrow-down-circle"></i> Load More
    </button>
  </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
  <div class="container">
    <div class="cta-content">
      <h2>Ready to Improve Your Photography?</h2>
      <p>Join thousands of photographers using PosePerfect to master their craft</p>
      <div class="cta-buttons">
        <a href="camera.php" class="btn btn-cta-primary">
          <i class="bi bi-camera-fill"></i> Start Shooting
        </a>
        <a href="register.php" class="btn btn-cta-secondary">
          <i class="bi bi-person-plus"></i> Create Account
        </a>
      </div>
    </div>
  </div>
</section>

<style>
/* Stats Section */
.stats-section {
  padding: 100px 20px;
  background: var(--dark-bg);
  background-image:
    radial-gradient(circle at 30% 50%, rgba(6, 182, 212, 0.08) 0%, transparent 50%),
    radial-gradient(circle at 70% 50%, rgba(99, 102, 241, 0.08) 0%, transparent 50%);
  position: relative;
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 30px;
  max-width: 1200px;
  margin: 0 auto;
}

.stat-card {
  background: var(--dark-bg-card);
  border-radius: var(--radius-xl);
  padding: 45px 35px;
  text-align: center;
  border: 1px solid rgba(6, 182, 212, 0.2);
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  backdrop-filter: blur(10px);
  box-shadow: var(--shadow-md);
  position: relative;
  overflow: hidden;
}

.stat-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: var(--gradient-primary);
  transform: scaleX(0);
  transition: transform 0.4s ease;
}

.stat-card:hover::before {
  transform: scaleX(1);
}

.stat-card:hover {
  transform: translateY(-8px) scale(1.03);
  border-color: var(--primary-color);
  box-shadow: var(--shadow-xl), var(--shadow-glow);
  background: var(--dark-bg-light);
}

.stat-icon {
  width: 90px;
  height: 90px;
  margin: 0 auto 25px;
  background: var(--gradient-primary);
  border-radius: var(--radius-xl);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 2.2rem;
  color: white;
  box-shadow: var(--shadow-lg);
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.stat-card:hover .stat-icon {
  transform: scale(1.15) rotate(5deg);
  box-shadow: var(--shadow-glow);
}

.stat-number {
  font-family: 'Poppins', sans-serif;
  font-size: 3.5rem;
  font-weight: 800;
  background: var(--gradient-primary);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  margin-bottom: 12px;
  text-shadow: 0 0 40px rgba(6, 182, 212, 0.3);
  line-height: 1.2;
}

.stat-label {
  color: var(--text-secondary);
  font-size: 1.05rem;
  font-weight: 500;
  letter-spacing: 0.5px;
}
/* Hero Section */
.hero {
  position: relative;
  padding: 180px 20px 100px;
  overflow: hidden;
  background: var(--dark-bg);
  min-height: 80vh;
  display: flex;
  align-items: center;
}

.hero::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-image:
    radial-gradient(circle at 20% 30%, rgba(6, 182, 212, 0.15) 0%, transparent 50%),
    radial-gradient(circle at 80% 70%, rgba(99, 102, 241, 0.15) 0%, transparent 50%);
  animation: pulse 8s ease-in-out infinite;
}

.hero-text {
  position: relative;
  z-index: 2;
}

.hero-title {
  font-family: 'Poppins', sans-serif;
  font-size: clamp(3rem, 8vw, 6rem);
  font-weight: 800;
  margin-bottom: 1.5rem;
  line-height: 1.1;
  animation: fadeInUp 1s ease-out;
  color: var(--text-primary);
}

.gradient-text {
  background: var(--gradient-primary);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  display: inline-block;
}

.hero-subtitle {
  font-size: clamp(1.3rem, 3vw, 2rem);
  color: var(--text-secondary);
  margin-bottom: 1rem;
  animation: fadeInUp 1s ease-out 0.2s backwards;
}

.hero-description {
  font-size: clamp(1rem, 1.5vw, 1.2rem);
  color: var(--text-muted);
  margin-bottom: 2.5rem;
  animation: fadeInUp 1s ease-out 0.4s backwards;
}

.hero-actions {
  display: flex;
  gap: 20px;
  justify-content: center;
  flex-wrap: wrap;
  margin-bottom: 2rem;
  animation: fadeInUp 1s ease-out 0.6s backwards;
}

.btn-camera {
  background: var(--gradient-primary) !important;
  color: white !important;
  padding: 20px 45px;
  font-size: 1.2rem;
  font-weight: 700;
  border-radius: var(--radius-full);
  box-shadow: var(--shadow-lg), 0 0 30px rgba(6, 182, 212, 0.5);
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  display: inline-flex;
  align-items: center;
  gap: 12px;
  letter-spacing: 0.5px;
  position: relative;
  overflow: hidden;
}

.btn-camera::before {
  content: '';
  position: absolute;
  top: 50%;
  left: 50%;
  width: 0;
  height: 0;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.2);
  transform: translate(-50%, -50%);
  transition: width 0.6s, height 0.6s;
}

.btn-camera:hover::before {
  width: 400px;
  height: 400px;
}

.btn-camera:hover {
  transform: translateY(-4px) scale(1.05);
  box-shadow: var(--shadow-xl), 0 0 40px rgba(6, 182, 212, 0.7);
  color: white !important;
}

.btn-camera:active {
  transform: translateY(-2px) scale(1.02);
}

.btn-camera-quick {
  background: rgba(255, 255, 255, 0.08) !important;
  backdrop-filter: blur(15px);
  color: white !important;
  border: 2px solid rgba(255, 255, 255, 0.25);
  padding: 20px 45px;
  font-size: 1.2rem;
  font-weight: 700;
  border-radius: var(--radius-full);
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  display: inline-flex;
  align-items: center;
  gap: 12px;
  letter-spacing: 0.5px;
}

.btn-camera-quick:hover {
  background: rgba(255, 255, 255, 0.15) !important;
  border-color: rgba(255, 255, 255, 0.4);
  transform: translateY(-4px) scale(1.05);
  box-shadow: var(--shadow-lg);
  color: white !important;
}

.btn-camera-quick:active {
  transform: translateY(-2px) scale(1.02);
}

.hero-secondary-actions {
  display: flex;
  gap: 15px;
  justify-content: center;
  flex-wrap: wrap;
  animation: fadeInUp 1s ease-out 0.8s backwards;
}

.btn-secondary-outline {
  padding: 14px 32px;
  border: 2px solid rgba(255, 255, 255, 0.25);
  border-radius: var(--radius-full);
  color: white;
  font-weight: 600;
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  display: inline-flex;
  align-items: center;
  gap: 10px;
  backdrop-filter: blur(10px);
  background: rgba(255, 255, 255, 0.05);
  letter-spacing: 0.5px;
}

.btn-secondary-outline:hover {
  background: rgba(255, 255, 255, 0.12);
  border-color: rgba(255, 255, 255, 0.4);
  transform: translateY(-3px) scale(1.05);
  box-shadow: var(--shadow-md);
  color: white;
}

.btn-secondary-outline:active {
  transform: translateY(-1px) scale(1.02);
}

/* Quick Camera Modal */
.quick-camera-modal {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.95);
  z-index: 10000;
  display: flex;
  align-items: center;
  justify-content: center;
  animation: fadeIn 0.3s ease;
}

.quick-camera-content {
  width: 100%;
  max-width: 600px;
  background: var(--dark-bg-light);
  border-radius: 20px;
  overflow: hidden;
  box-shadow: var(--shadow-xl);
  position: relative;
}

.quick-camera-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 20px 30px;
  border-bottom: 1px solid var(--dark-bg-lighter);
}

.quick-camera-header h3 {
  margin: 0;
  color: var(--text-primary);
  font-family: 'Poppins', sans-serif;
  display: flex;
  align-items: center;
  gap: 10px;
}

.close-camera {
  background: transparent;
  border: none;
  color: var(--text-secondary);
  font-size: 1.5rem;
  cursor: pointer;
  padding: 5px;
  border-radius: 50%;
  transition: all 0.3s ease;
}

.close-camera:hover {
  background: var(--dark-bg-lighter);
  color: var(--text-primary);
}

.quick-camera-preview {
  position: relative;
  padding: 30px;
  text-align: center;
}

#quickVideo {
  width: 100%;
  max-width: 540px;
  border-radius: 16px;
  background: #000;
}

.quick-camera-controls {
  margin-top: 30px;
}

.btn-capture-ring {
  width: 80px;
  height: 80px;
  border-radius: 50%;
  border: 4px solid white;
  background: transparent;
  cursor: pointer;
  position: relative;
  transition: all 0.3s ease;
}

.btn-capture-ring:active {
  transform: scale(0.9);
}

.capture-inner {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 60px;
  height: 60px;
  background: white;
  border-radius: 50%;
}

.quick-preview {
  padding: 30px;
  text-align: center;
}

#quickPreviewImg {
  max-width: 100%;
  border-radius: 16px;
  margin-bottom: 20px;
}

.quick-preview-actions {
  display: flex;
  gap: 15px;
  justify-content: center;
}

/* Scroll Indicator */
.scroll-indicator {
  position: absolute;
  bottom: 30px;
  left: 50%;
  transform: translateX(-50%);
  z-index: 2;
  animation: bounce 2s infinite;
}

.mouse {
  width: 25px;
  height: 40px;
  border: 2px solid rgba(255, 255, 255, 0.5);
  border-radius: 15px;
  position: relative;
  margin: 0 auto 10px;
}

.wheel {
  width: 4px;
  height: 8px;
  background: rgba(255, 255, 255, 0.5);
  border-radius: 2px;
  position: absolute;
  top: 8px;
  left: 50%;
  transform: translateX(-50%);
  animation: scroll 2s infinite;
}

@keyframes scroll {
  0% { top: 8px; opacity: 1; }
  100% { top: 20px; opacity: 0; }
}

@keyframes bounce {
  0%, 100% { transform: translateX(-50%) translateY(0); }
  50% { transform: translateX(-50%) translateY(-10px); }
}

/* Features Section */
.features-section {
  padding: 100px 20px;
  background: var(--dark-bg);
  background-image: 
    radial-gradient(circle at 20% 30%, rgba(6, 182, 212, 0.05) 0%, transparent 50%),
    radial-gradient(circle at 80% 70%, rgba(99, 102, 241, 0.05) 0%, transparent 50%);
  position: relative;
}

.section-header {
  text-align: center;
  margin-bottom: 60px;
}

.section-title {
  font-family: 'Poppins', sans-serif;
  font-size: clamp(2rem, 5vw, 3.5rem);
  font-weight: 800;
  margin-bottom: 20px;
  background: var(--gradient-primary);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.section-subtitle {
  font-size: 1.2rem;
  color: var(--text-secondary);
  max-width: 600px;
  margin: 0 auto;
}

.features-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
  gap: 30px;
  max-width: 1200px;
  margin: 0 auto;
}

.feature-card {
  background: var(--dark-bg-light);
  border-radius: 20px;
  padding: 40px;
  border: 1px solid var(--dark-bg-lighter);
  transition: all 0.4s ease;
  position: relative;
  overflow: hidden;
}

.feature-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: var(--gradient-primary);
  opacity: 0.05;
  transition: left 0.5s ease;
}

.feature-card:hover::before {
  left: 0;
}

.feature-card:hover {
  transform: translateY(-10px);
  border-color: var(--primary-color);
  box-shadow: var(--shadow-xl);
}

.feature-icon-wrapper {
  position: relative;
  margin-bottom: 25px;
}

.feature-icon {
  width: 80px;
  height: 80px;
  background: var(--gradient-primary);
  border-radius: var(--radius-lg);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 2.2rem;
  color: white;
  margin-bottom: 25px;
  box-shadow: var(--shadow-lg);
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.feature-card:hover .feature-icon {
  transform: scale(1.1) rotate(5deg);
  box-shadow: var(--shadow-glow);
}

.feature-badge {
  position: absolute;
  top: -10px;
  right: -10px;
  background: var(--gradient-secondary);
  color: white;
  padding: 5px 12px;
  border-radius: 20px;
  font-size: 0.75rem;
  font-weight: 700;
}

.feature-card h3 {
  font-family: 'Poppins', sans-serif;
  font-size: 1.6rem;
  font-weight: 700;
  margin-bottom: 18px;
  color: var(--text-primary);
  background: linear-gradient(135deg, var(--text-primary) 0%, var(--text-secondary) 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.feature-card p {
  color: var(--text-secondary);
  line-height: 1.8;
  margin-bottom: 20px;
}

.feature-link {
  color: var(--primary-color);
  font-weight: 600;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  transition: all 0.3s ease;
}

.feature-link:hover {
  gap: 12px;
  color: var(--accent-color);
}

/* Search Section */
.search-section {
  padding: 100px 20px;
  background: var(--dark-bg-light);
  background-image: 
    radial-gradient(circle at 50% 50%, rgba(6, 182, 212, 0.06) 0%, transparent 70%);
  position: relative;
}

.search-header {
  text-align: center;
  margin-bottom: 50px;
}

.search-header h2 {
  font-family: 'Poppins', sans-serif;
  font-size: clamp(2rem, 4vw, 3rem);
  font-weight: 800;
  margin-bottom: 15px;
  background: var(--gradient-primary);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.search-header p {
  color: var(--text-secondary);
  font-size: 1.1rem;
}

.search-wrapper {
  max-width: 700px;
  margin: 0 auto 40px;
}

.search-input-group {
  position: relative;
  display: flex;
  gap: 15px;
  align-items: center;
}

.search-icon {
  position: absolute;
  left: 20px;
  color: var(--text-muted);
  font-size: 1.2rem;
  z-index: 1;
}

.search-input {
  flex: 1;
  padding: 18px 20px 18px 55px;
  background: var(--dark-bg);
  border: 2px solid var(--dark-bg-lighter);
  border-radius: 50px;
  color: var(--text-primary);
  font-size: 1rem;
  transition: all 0.3s ease;
}

.search-input:focus {
  outline: none;
  border-color: var(--primary-color);
  box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
}

.btn-search {
  padding: 18px 35px;
  background: var(--gradient-primary);
  color: white;
  border: none;
  border-radius: var(--radius-full);
  font-weight: 600;
  cursor: pointer;
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  white-space: nowrap;
  box-shadow: var(--shadow-md), 0 0 20px rgba(6, 182, 212, 0.3);
  letter-spacing: 0.5px;
}

.btn-search:hover {
  transform: translateY(-3px) scale(1.05);
  box-shadow: var(--shadow-lg), 0 0 30px rgba(6, 182, 212, 0.5);
}

.search-results {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
  gap: 20px;
  max-width: 1200px;
  margin: 0 auto;
}

.search-loading {
  text-align: center;
  padding: 40px;
  color: var(--text-secondary);
}

.loading-spinner {
  width: 40px;
  height: 40px;
  border: 4px solid var(--dark-bg-lighter);
  border-top: 4px solid var(--primary-color);
  border-radius: 50%;
  animation: spin 1s linear infinite;
  margin: 0 auto 15px;
}

.btn-load-more {
  display: block;
  margin: 40px auto 0;
  padding: 15px 40px;
  background: var(--gradient-primary);
  color: white;
  border: none;
  border-radius: 50px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
}

.btn-load-more:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(99, 102, 241, 0.4);
}

/* CTA Section */
.cta-section {
  padding: 120px 20px;
  background: 
    linear-gradient(135deg, rgba(6, 182, 212, 0.15) 0%, rgba(99, 102, 241, 0.15) 100%),
    radial-gradient(circle at 30% 50%, rgba(6, 182, 212, 0.1) 0%, transparent 50%),
    radial-gradient(circle at 70% 50%, rgba(99, 102, 241, 0.1) 0%, transparent 50%);
  text-align: center;
  position: relative;
  overflow: hidden;
}

.cta-section::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: 
    radial-gradient(circle at 20% 30%, rgba(6, 182, 212, 0.1) 0%, transparent 40%),
    radial-gradient(circle at 80% 70%, rgba(99, 102, 241, 0.1) 0%, transparent 40%);
  animation: pulse 8s ease-in-out infinite;
  z-index: 0;
}

.cta-content {
  position: relative;
  z-index: 1;
}

.cta-content h2 {
  font-family: 'Poppins', sans-serif;
  font-size: clamp(2rem, 4vw, 3rem);
  font-weight: 800;
  margin-bottom: 20px;
  background: var(--gradient-primary);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.cta-content p {
  font-size: 1.2rem;
  color: var(--text-secondary);
  margin-bottom: 40px;
  max-width: 600px;
  margin-left: auto;
  margin-right: auto;
}

.cta-buttons {
  display: flex;
  gap: 20px;
  justify-content: center;
  flex-wrap: wrap;
}

.btn-cta-primary {
  padding: 20px 45px;
  background: var(--gradient-primary);
  color: white;
  border-radius: var(--radius-full);
  font-weight: 700;
  font-size: 1.15rem;
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  display: inline-flex;
  align-items: center;
  gap: 12px;
  box-shadow: var(--shadow-lg), 0 0 30px rgba(6, 182, 212, 0.5);
  letter-spacing: 0.5px;
}

.btn-cta-primary:hover {
  transform: translateY(-4px) scale(1.05);
  box-shadow: var(--shadow-xl), 0 0 40px rgba(6, 182, 212, 0.7);
  color: white;
}

.btn-cta-secondary {
  padding: 20px 45px;
  background: rgba(255, 255, 255, 0.08);
  backdrop-filter: blur(15px);
  color: white;
  border: 2px solid rgba(255, 255, 255, 0.25);
  border-radius: var(--radius-full);
  font-weight: 700;
  font-size: 1.15rem;
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  display: inline-flex;
  align-items: center;
  gap: 12px;
  letter-spacing: 0.5px;
}

.btn-cta-secondary:hover {
  background: rgba(255, 255, 255, 0.15);
  border-color: rgba(255, 255, 255, 0.4);
  transform: translateY(-4px) scale(1.05);
  box-shadow: var(--shadow-lg);
  color: white;
}

/* Animations */
@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Responsive */
@media (max-width: 768px) {
  .hero-actions {
    flex-direction: column;
    width: 100%;
  }

  .btn-camera, .btn-camera-quick {
    width: 100%;
    justify-content: center;
  }

  .hero-secondary-actions {
    flex-direction: column;
    width: 100%;
  }

  .btn-secondary-outline {
    width: 100%;
    justify-content: center;
  }

  .stats-grid {
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
  }

  .features-grid {
    grid-template-columns: 1fr;
  }

  .search-input-group {
    flex-direction: column;
  }

  .search-input {
    width: 100%;
  }

  .btn-search {
    width: 100%;
  }

  .cta-buttons {
    flex-direction: column;
  }

  .btn-cta-primary, .btn-cta-secondary {
    width: 100%;
    justify-content: center;
  }
}
</style>

<!-- Scripts -->
<script>
// Quick Camera Functionality
let quickStream = null;
let quickCapturedImage = null;

const quickCameraBtn = document.getElementById('quickCameraBtn');
const quickCameraModal = document.getElementById('quickCameraModal');
const closeQuickCamera = document.getElementById('closeQuickCamera');
const quickVideo = document.getElementById('quickVideo');
const quickCanvas = document.getElementById('quickCanvas');
const quickCaptureBtn = document.getElementById('quickCaptureBtn');
const quickPreview = document.getElementById('quickPreview');
const quickPreviewImg = document.getElementById('quickPreviewImg');
const quickDownload = document.getElementById('quickDownload');
const quickRetake = document.getElementById('quickRetake');

// Get User Media with compatibility fallback
function getQuickUserMedia(constraints) {
  // Check if navigator.mediaDevices exists
  if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
    return navigator.mediaDevices.getUserMedia(constraints);
  }
  
  // Fallback for older browsers
  const getUserMedia = navigator.getUserMedia || 
                       navigator.webkitGetUserMedia || 
                       navigator.mozGetUserMedia || 
                       navigator.msGetUserMedia;
  
  if (!getUserMedia) {
    throw new Error('getUserMedia is not supported in this browser');
  }
  
  // Wrap the old API in a Promise
  return new Promise((resolve, reject) => {
    getUserMedia.call(navigator, constraints, resolve, reject);
  });
}

quickCameraBtn.addEventListener('click', async () => {
  try {
    // Check if getUserMedia is available
    if (!navigator.mediaDevices && !navigator.getUserMedia && 
        !navigator.webkitGetUserMedia && !navigator.mozGetUserMedia) {
      alert('Camera access is not supported in this browser. Please use a modern browser like Chrome, Firefox, or Safari.');
      return;
    }

    const constraints = { video: { facingMode: 'user' } };
    
    // For mobile, use simpler constraints
    if (/Android|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
      constraints.video = { facingMode: { ideal: 'user' } };
    }

    quickStream = await getQuickUserMedia(constraints);
    
    if (!quickStream) {
      throw new Error('No video stream received');
    }
    
    quickVideo.srcObject = quickStream;
    await quickVideo.play();
    quickCameraModal.style.display = 'flex';
  } catch (err) {
    let errorMessage = 'Failed to access camera: ';
    
    if (err.name === 'NotAllowedError' || err.name === 'PermissionDeniedError') {
      errorMessage = 'Camera permission denied. Please allow camera access in your browser settings.';
    } else if (err.name === 'NotFoundError' || err.name === 'DevicesNotFoundError') {
      errorMessage = 'No camera found. Please connect a camera and try again.';
    } else if (err.name === 'NotReadableError' || err.name === 'TrackStartError') {
      errorMessage = 'Camera is already in use by another application.';
    } else if (err.message && err.message.includes('getUserMedia')) {
      errorMessage = 'Camera access is not available. Please use HTTPS or localhost.';
    } else {
      errorMessage += err.message || 'Unknown error occurred';
    }
    
    alert(errorMessage);
    console.error('Quick camera error:', err);
  }
});

closeQuickCamera.addEventListener('click', () => {
  stopQuickCamera();
});

quickCaptureBtn.addEventListener('click', () => {
  quickCanvas.width = quickVideo.videoWidth;
  quickCanvas.height = quickVideo.videoHeight;
  const ctx = quickCanvas.getContext('2d');
  ctx.translate(quickCanvas.width, 0);
  ctx.scale(-1, 1);
  ctx.drawImage(quickVideo, 0, 0);
  
  quickCapturedImage = quickCanvas.toDataURL('image/png');
  quickPreviewImg.src = quickCapturedImage;
  quickPreview.style.display = 'block';
  quickVideo.style.display = 'none';
  quickCaptureBtn.style.display = 'none';
});

quickDownload.addEventListener('click', () => {
  if (quickCapturedImage) {
    const link = document.createElement('a');
    link.download = `poseperfect-${Date.now()}.png`;
    link.href = quickCapturedImage;
    link.click();
  }
});

quickRetake.addEventListener('click', () => {
  quickPreview.style.display = 'none';
  quickVideo.style.display = 'block';
  quickCaptureBtn.style.display = 'block';
  quickCapturedImage = null;
});

function stopQuickCamera() {
  if (quickStream) {
    quickStream.getTracks().forEach(track => track.stop());
    quickStream = null;
  }
  quickCameraModal.style.display = 'none';
  quickPreview.style.display = 'none';
  quickVideo.style.display = 'block';
  quickCaptureBtn.style.display = 'block';
  quickVideo.srcObject = null;
}

// Stats Counter Animation
function animateStats() {
  const stats = document.querySelectorAll('.stat-number');
  stats.forEach(stat => {
    const target = parseFloat(stat.getAttribute('data-target'));
    const duration = 2000;
    const increment = target / (duration / 16);
    let current = 0;
    
    const updateStat = () => {
      current += increment;
      if (current < target) {
        stat.textContent = Math.floor(current);
        requestAnimationFrame(updateStat);
      } else {
        stat.textContent = target.toFixed(1);
      }
    };
    
    updateStat();
  });
}

// Intersection Observer for animations
const observerOptions = {
  threshold: 0.1,
  rootMargin: '0px 0px -100px 0px'
};

const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      if (entry.target.classList.contains('stats-section')) {
        animateStats();
      }
      entry.target.style.opacity = '1';
      entry.target.style.transform = 'translateY(0)';
    }
  });
}, observerOptions);

// Observe sections
document.addEventListener('DOMContentLoaded', () => {
  const sections = document.querySelectorAll('.stats-section, .features-section, .search-section, .cta-section');
  sections.forEach(section => {
    section.style.opacity = '0';
    section.style.transform = 'translateY(30px)';
    section.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    observer.observe(section);
  });
});

// Google Custom Search Script
const apiKey = "AIzaSyA6m-y5H1u1iRg3W1GgRVJbprdApTCw1E4";
const searchEngineId = "f3cefe73a21d947d7";

let nextPageStart = 1;
let currentQuery = "";
let isLoading = false;

function startSearch() {
  const query = document.getElementById("searchBox").value;
  if (!query) return;

  currentQuery = query;
  nextPageStart = 1;
  document.getElementById("results").innerHTML = "";
  fetchImages(query);
}

function loadMore() {
  if (currentQuery) {
    fetchImages(currentQuery, true);
  }
}

function fetchImages(query, append = false) {
  if (isLoading) return;
  isLoading = true;
  document.getElementById("loading").style.display = "block";

  const url = `https://www.googleapis.com/customsearch/v1?key=${apiKey}&cx=${searchEngineId}&q=${encodeURIComponent(query)}&searchType=image&start=${nextPageStart}`;

  fetch(url)
    .then(response => response.json())
    .then(data => {
      const resultsDiv = document.getElementById("results");
      if (!append) resultsDiv.innerHTML = "";

      if (data.items && data.items.length > 0) {
        data.items.forEach(item => {
          const card = document.createElement("div");
          card.className = "feature-card";
          card.style.cssText = "padding: 0; overflow: hidden;";

          const img = document.createElement("img");
          img.src = item.link;
          img.alt = item.title || "Pose";
          img.style.cssText = "width: 100%; height: 200px; object-fit: cover; display: block;";

          const body = document.createElement("div");
          body.className = "card-body";
          body.style.cssText = "padding: 15px;";

          const title = document.createElement("p");
          title.textContent = item.title || "Pose";
          title.style.cssText = "color: var(--text-secondary); font-size: 0.9rem; margin: 0;";

          body.appendChild(title);
          card.appendChild(img);
          card.appendChild(body);
          resultsDiv.appendChild(card);
        });

        nextPageStart += data.items.length;
        document.getElementById("loadMoreBtn").style.display = "block";
      } else {
        if (!append) resultsDiv.innerHTML = "<p style='text-align: center; color: var(--text-secondary);'>No results found. Try another search.</p>";
        document.getElementById("loadMoreBtn").style.display = "none";
      }

      isLoading = false;
      document.getElementById("loading").style.display = "none";
    })
    .catch(err => {
      console.error("Search Error:", err);
      isLoading = false;
      document.getElementById("loading").style.display = "none";
    });
}

// Enter key search
document.addEventListener('DOMContentLoaded', () => {
  const searchBox = document.getElementById('searchBox');
  if (searchBox) {
    searchBox.addEventListener('keypress', (e) => {
      if (e.key === 'Enter') {
        startSearch();
      }
    });
  }
});
</script>

<?php include 'partials/footer.php'; ?>