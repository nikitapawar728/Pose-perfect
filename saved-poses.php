<?php
session_start();
include 'db.php';

// ✅ Redirect if not logged in or not a user
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

// ✅ Handle Delete Request
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['pose_id'])) {
    $pose_id = intval($_POST['pose_id']);
    $del = $conn->prepare("DELETE FROM saved_poses WHERE id = ? AND user_id = ?");
    $del->bind_param("ii", $pose_id, $user_id);

    if ($del->execute()) {
        $message = "<div class='alert alert-success'>✅ Pose removed successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>❌ Failed to remove pose.</div>";
    }
}

// ✅ Fetch Saved Poses
$stmt = $conn->prepare("SELECT id, image_url, filename, title, created_at 
                        FROM saved_poses 
                        WHERE user_id = ? 
                        ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Saved Poses - PosePerfect</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
<?php include 'partials/header.php'; ?>

<div class="container my-5">
  <h2 class="mb-4">📸 Your Saved Poses</h2>
  <?= $message; ?>

  <?php if ($result->num_rows > 0): ?>
    <div class="row">
      <?php while ($row = $result->fetch_assoc()): ?>
        <?php 
          $localFile = "uploads/" . htmlspecialchars($row['filename']);
          $imgSrc = file_exists($localFile) ? $localFile : htmlspecialchars($row['image_url']);
        ?>
        <div class="col-md-4 mb-4">
          <div class="card shadow-sm border-0">
            <img src="<?= $imgSrc; ?>" 
                 class="card-img-top" 
                 alt="<?= htmlspecialchars($row['title']); ?>" 
                 style="height: 220px; object-fit: cover; border-radius: 8px;">
            
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($row['title']); ?></h5>
              <p class="card-text">
                <small class="text-muted">Saved on <?= $row['created_at']; ?></small>
              </p>

              <!-- Links -->
              <p>
                🌐 <a href="<?= htmlspecialchars($row['image_url']); ?>" target="_blank">View Original</a><br>
                💾 <a href="<?= $localFile; ?>" download>Download File</a>
              </p>

              <!-- Delete Button -->
              <form method="POST" action="" 
                    onsubmit="return confirm('Are you sure you want to delete this pose?');">
                <input type="hidden" name="pose_id" value="<?= $row['id']; ?>">
                <button type="submit" class="btn btn-danger btn-sm w-100">
                  <i class="bi bi-trash"></i> Delete
                </button>
              </form>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <div class="alert alert-info">
      You haven’t saved any poses yet. Start exploring and save your favorites!
    </div>
  <?php endif; ?>
</div>

<?php include 'partials/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
