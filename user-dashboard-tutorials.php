<?php
session_start();
include 'db.php';

// ✅ Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// ✅ Redirect admin to their dashboard
if ($_SESSION['user_role'] === 'admin') {
    header("Location: dashboard.php");
    exit();
}

$user_name = $_SESSION['user_name'];

// ✅ Fetch tutorials (read-only)
$stmt = $conn->prepare("SELECT * FROM tutorials ORDER BY created_at DESC");
$stmt->execute();
$result = $stmt->get_result();
?>

<?php include 'user-dashboard-header.php'; ?>

<div class="content flex-grow-1">
  <h2><i class="bi bi-camera-reels"></i> Tutorials</h2>
  <p>Browse available tutorials and learn more about photography & posing.</p>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Category</th>
        <th>Watch</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($tutorial = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $tutorial['id']; ?></td>
          <td><?= htmlspecialchars($tutorial['title']); ?></td>
          <td><?= htmlspecialchars($tutorial['category']); ?></td>
          <td>
            <a href="<?= htmlspecialchars($tutorial['youtube_url']); ?>" target="_blank" class="btn btn-sm btn-primary">
              <i class="bi bi-play-circle"></i> View
            </a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<?php include 'user-dashboard-footer.php'; ?>
