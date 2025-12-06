<?php include 'partials/header.php'; ?>

<div class="page-header">
  <h1>About PosePerfect</h1>
  <p>Your ultimate guide to photography and posing</p>
</div>

<div class="container" style="max-width: 900px; padding: 40px 20px;">
  <div style="background: var(--dark-bg-light); padding: 40px; border-radius: 20px; margin-bottom: 40px; border: 1px solid var(--dark-bg-lighter);">
    <h2 style="font-family: 'Poppins', sans-serif; font-weight: 700; margin-bottom: 20px; background: var(--gradient-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Welcome to PosePerfect</h2>
    <p style="color: var(--text-secondary); font-size: 1.1rem; line-height: 1.8; margin-bottom: 20px;">
      PosePerfect is a friendly learning hub for photographers, models, and creators who want to improve their skills and confidence. Whether you're a beginner looking to learn the basics or a professional seeking inspiration, we provide comprehensive guides, tutorials, and resources to help you master the art of photography and posing.
    </p>
    <p style="color: var(--text-secondary); font-size: 1.1rem; line-height: 1.8;">
      From individual portraits to group shots, fashion photography to couples sessions, we cover all aspects of posing and photography techniques to help you create stunning images.
    </p>
  </div>

  <div style="background: var(--dark-bg-light); padding: 40px; border-radius: 20px; border: 1px solid var(--dark-bg-lighter);">
    <h3 style="font-family: 'Poppins', sans-serif; font-weight: 700; margin-bottom: 30px; color: var(--text-primary);">Contact Us</h3>
    <form action="contact.php" method="POST">
      <div class="mb-4">
        <label style="display: block; margin-bottom: 8px; font-weight: 500;">Name</label>
        <input type="text" name="name" class="form-control" required style="width: 100%;">
      </div>
      <div class="mb-4">
        <label style="display: block; margin-bottom: 8px; font-weight: 500;">Email</label>
        <input type="email" name="email" class="form-control" required style="width: 100%;">
      </div>
      <div class="mb-4">
        <label style="display: block; margin-bottom: 8px; font-weight: 500;">Message</label>
        <textarea name="message" class="form-control" required rows="5" style="width: 100%; resize: vertical;"></textarea>
      </div>
      <button type="submit" class="btn btn-primary">Send Message</button>
    </form>
  </div>
</div>

<?php include 'partials/footer.php'; ?>
