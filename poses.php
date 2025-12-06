<?php include 'partials/header.php'; ?>

<style>
  body {
    background: var(--dark-bg); /* dark background */
    scroll-behavior: smooth; /* smooth scroll for anchors */
  }

  .page-header {
    text-align: center;
    margin: 3rem 0;
  }

  .page-header h1 {
    font-size: clamp(2rem, 4vw, 3rem);
    margin-bottom: 15px;
    font-family: 'Poppins', sans-serif;
    font-weight: 800;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }

  .page-header p {
    font-size: 1.2rem;
    color: var(--text-secondary);
  }

  .pose-wrapper {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
    position: relative;
  }

  .pose-row {
    display: flex;
    justify-content: center;
    gap: 80px;
    margin: 4rem 0;
  }

  .pose-item {
    text-align: center;
    flex: 1;
  }

  .pose-item img {
    width: 260px;
    height: 340px;
    object-fit: cover;
    border-radius: 16px;
    box-shadow: var(--shadow-lg);
    transition: all 0.4s ease;
    border: 2px solid var(--dark-bg-lighter);
  }

  .pose-item img:hover {
    transform: scale(1.05) translateY(-5px);
    box-shadow: var(--shadow-xl);
    border-color: var(--primary-color);
  }

  .pose-caption {
    margin-top: 15px;
    font-size: 1.3rem;
    font-weight: 700;
    font-family: 'Poppins', sans-serif;
  }

  .pose-caption a {
    text-decoration: none;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    transition: all 0.3s ease;
  }

  .pose-caption a:hover {
    background: var(--gradient-secondary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }

  .pose-description {
    font-size: 1rem;
    color: var(--text-secondary);
    margin-top: 8px;
  }

  /* Women centerpiece */
  .pose-centerpiece {
    text-align: center;
    margin: -2rem auto 4rem;
  }

  .pose-centerpiece img {
    width: 340px;
    height: 440px;
    object-fit: cover;
    border-radius: 16px;
    box-shadow: var(--shadow-xl);
    border: 2px solid var(--dark-bg-lighter);
    transition: all 0.4s ease;
  }

  .pose-centerpiece img:hover {
    transform: scale(1.03) translateY(-5px);
    border-color: var(--primary-color);
  }

  /* Responsive */
  @media (max-width: 1024px) {
    .pose-row {
      gap: 40px;
    }
    .pose-item img {
      width: 200px;
      height: 280px;
    }
    .pose-centerpiece img {
      width: 280px;
      height: 360px;
    }
  }

  @media (max-width: 768px) {
    .pose-row {
      flex-direction: column;
      gap: 30px;
    }
    .pose-centerpiece {
      margin: 2rem auto;
    }
    .pose-item img,
    .pose-centerpiece img {
      width: 90%;
      height: auto;
    }
  }
</style>

<div class="page-header">
  <h1>Pose Guides</h1>
  <p>Browse poses for every occasion – from solo portraits to group shots.</p>
</div>

<div class="pose-wrapper">
  <!-- Top Row -->
  <div class="pose-row">
    <div class="pose-item" id="men">
      <img src="assets/img/poses-men.jpg" alt="Men Poses">
      <div class="pose-caption"><a href="#men">Men</a></div>
      <div class="pose-description">Casual, confident, professional looks.</div>
    </div>
    <div class="pose-item" id="couples">
      <img src="assets/img/couples.jpg" alt="Couples Poses">
      <div class="pose-caption"><a href="#couples">Couples</a></div>
      <div class="pose-description">Romantic, candid, playful interactions.</div>
    </div>
  </div>

  <!-- Women Centerpiece -->
  <div class="pose-centerpiece" id="women">
    <img src="assets/img/poses-women.jpg" alt="Women Poses">
    <div class="pose-caption"><a href="#women">Women</a></div>
    <div class="pose-description">Standing, sitting, candid, and expressive poses.</div>
  </div>

  <!-- Bottom Row -->
  <div class="pose-row">
    <div class="pose-item" id="groups">
      <img src="assets/img/groups.jpg" alt="Groups Poses">
      <div class="pose-caption"><a href="#groups">Groups</a></div>
      <div class="pose-description">Friends, family, and creative compositions.</div>
    </div>
    <div class="pose-item" id="fashion">
      <img src="assets/img/fashion.jpg" alt="Fashion Poses">
      <div class="pose-caption"><a href="#fashion">Fashion / Media</a></div>
      <div class="pose-description">Editorial, runway, and action poses.</div>
    </div>
  </div>
</div>

<!--floating add blog button-->
<a href="add.blog.php" class="add-blog-btn" title="Add New Blog Post">+</a>

<?php include 'partials/footer.php'; ?>