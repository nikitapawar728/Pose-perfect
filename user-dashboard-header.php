<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'user') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Dashboard - PosePerfect</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { font-family: Arial, sans-serif; }
    .sidebar {
      width: 250px;
      height: 100vh;
      background: #343a40;
      color: #fff;
      position: fixed;
      left: 0;
      top: 0;
      padding: 20px 0;
    }
    .sidebar a {
      display: block;
      color: #ddd;
      padding: 12px 20px;
      text-decoration: none;
    }
    .sidebar a:hover {
      background: #495057;
      color: #fff;
    }
    .content {
      margin-left: 250px;
      padding: 20px;
    }
  </style>
</head>
<body>
  <div class="sidebar">
    <h4 class="text-center">📸 PosePerfect</h4>
    <a href="user-dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="user-dashboard-tutorials.php"><i class="bi bi-camera-reels"></i> Tutorials</a>
    <a href="user-dashboard-blogs.php"><i class="bi bi-journal-text"></i> Blogs</a>
    <a href="profile.php"><i class="bi bi-person-circle"></i> Profile</a>
    <a href="logout.php" class="text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
  </div>

  <div class="content">
