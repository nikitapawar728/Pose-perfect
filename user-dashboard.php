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
?>

<?php include 'user-dashboard-header.php'; ?>

<div class="content flex-grow-1">
  <h2>👋 Welcome to PosePerfect Dashboard</h2>
  <p>This is your personal dashboard. From here you can:</p>

  <ul>
    <li><i class="bi bi-heart-fill text-danger"></i> <strong>Manage Saved Poses</strong> – view and organize your saved photography poses.</li>
    <li><i class="bi bi-camera-reels text-primary"></i> <strong>View Tutorials</strong> – learn photography & posing tips.</li>
    <li><i class="bi bi-journal-text text-success"></i> <strong>Read Blogs</strong> – stay updated with the latest articles.</li>
    <li><i class="bi bi-person-circle text-info"></i> <strong>Update Profile</strong> – change your personal details & password.</li>
  </ul>

  <div class="alert alert-info mt-3">
    💡 Tip: Use the sidebar on the left to navigate between sections.
  </div>
</div>

<?php include 'user-dashboard-footer.php'; ?>
