<?php
session_start();
include 'db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Redirect admin to admin dashboard
if ($_SESSION['user_role'] === 'admin') {
    header("Location: dashboard.php");
    exit();
}

$user_name = $_SESSION['user_name'];

// ✅ Fetch blogs (read-only for users)
$stmt = $conn->prepare("SELECT * FROM blog_posts ORDER BY created_at DESC");
$stmt->execute();
$result = $stmt->get_result();
?>

<?php include 'user-dashboard-header.php'; ?>

<div class="content flex-grow-1">
  <h2><i class="bi bi-journal-text"></i> Blogs</h2>
  <p>Browse the latest photography tips & articles.</p>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Content</th>
        <th>Image</th>
        <th>Date</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($blog = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $blog['id']; ?></td>
          <td><?= htmlspecialchars($blog['title']); ?></td>
          <td><?= substr(htmlspecialchars($blog['content']), 0, 100) . '...'; ?></td>
          <td>
            <?php if (!empty($blog['image'])): ?>
              <img src="uploads/<?= htmlspecialchars($blog['image']); ?>" alt="Blog Image" width="80">
            <?php else: ?>
              <em>No Image</em>
            <?php endif; ?>
          </td>
          <td><?= $blog['created_at']; ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<?php include 'user-dashboard-footer.php'; ?>
