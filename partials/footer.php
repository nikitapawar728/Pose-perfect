<!-- Footer -->
<footer>
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h5 style="color: var(--text-primary); margin-bottom: 20px; font-weight: 700;">PosePerfect</h5>
        <p style="color: var(--text-secondary); margin-bottom: 15px;">Your ultimate guide to photography and posing</p>
        <div style="margin: 25px 0;">
          <a href="index.php" style="margin: 0 15px; color: var(--text-secondary);">Home</a>
          <a href="learn.php" style="margin: 0 15px; color: var(--text-secondary);">Learn</a>
          <a href="poses.php" style="margin: 0 15px; color: var(--text-secondary);">Pose Guides</a>
          <a href="blog.php" style="margin: 0 15px; color: var(--text-secondary);">Blog</a>
          <a href="about.php" style="margin: 0 15px; color: var(--text-secondary);">About</a>
        </div>
        <p style="margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--dark-bg-lighter);">
          © 2025 PosePerfect. All rights reserved.
        </p>
      </div>
    </div>
  </div>
</footer>

<script>
  // Mobile search trigger
  const searchTriggerMobile = document.getElementById('searchTriggerMobile');
  if (searchTriggerMobile) {
    searchTriggerMobile.addEventListener('click', () => {
      const searchTrigger = document.getElementById('searchTrigger');
      if (searchTrigger) {
        searchTrigger.click();
      }
    });
  }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- App JavaScript -->
<script src="app.js"></script>
</body>
</html>
