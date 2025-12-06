<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>PosePerfect Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      display: flex;
      background: #f8f9fa;
    }

    /* Sidebar */
    .sidebar {
      width: 220px;
      height: 100vh;
      background: #212529;
      color: #fff;
      padding: 20px 10px;
      position: fixed;
      top: 0;
      left: 0;
    }
    .sidebar h2 {
      font-size: 1.4rem;
      margin-bottom: 1.5rem;
      text-align: center;
    }
    .sidebar a {
      display: block;
      color: #adb5bd;
      padding: 10px 15px;
      text-decoration: none;
      border-radius: 6px;
      margin: 4px 0;
      font-weight: 500;
    }
    .sidebar a:hover,
    .sidebar a.active {
      background: #495057;
      color: #fff;
    }

    /* Content */
    .content {
      margin-left: 240px;
      padding: 20px;
      width: 100%;
    }
  </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <h2><i class="bi bi-camera"></i> PosePerfect</h2>
  <a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':''; ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
  <a href="dashboard-blogs.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='dashboard-blogs.php'?'active':''; ?>"><i class="bi bi-journal-text"></i> Blogs</a>
  <a href="dashboard-pose-guides.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='dashboard-pose-guides.php'?'active':''; ?>"><i class="bi bi-person-standing"></i> Pose Guides</a>
  <a href="dashboard-tutorials.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='dashboard-tutorials.php'?'active':''; ?>"><i class="bi bi-camera-reels"></i> Tutorials</a>
  <a href="dashboard-users.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='dashboard-users.php'?'active':''; ?>"><i class="bi bi-people"></i> Users</a>
  <a href="dashboard-messages.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='dashboard-messages.php'?'active':''; ?>"><i class="bi bi-envelope"></i> Messages</a>
</div>

<!-- Start Content -->
<div class="content">
