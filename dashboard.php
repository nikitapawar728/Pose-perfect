<?php include 'dashboard-header.php'; ?>

<div class="d-flex">
  <!-- Sidebar -->
  <aside class="sidebar bg-dark text-white p-3">
    <h3 class="text-center mb-4">📸 PosePerfect</h3>
    <ul class="nav flex-column">
      <li class="nav-item"><a href="dashboard.php" class="nav-link active">📊 Dashboard</a></li>
      <li class="nav-item"><a href="dashboard-blogs.php" class="nav-link">📖 Blogs</a></li>
      <li class="nav-item"><a href="dashboard-pose-guides.php" class="nav-link">🧍 Pose Guides</a></li>
      <li class="nav-item"><a href="dashboard-tutorials.php" class="nav-link">🎥 Tutorials</a></li>
      <li class="nav-item"><a href="dashboard-users.php" class="nav-link">👤 Users</a></li>
      <li class="nav-item"><a href="dashboard-messages.php" class="nav-link">✉️ Messages</a></li>
    </ul>
  </aside>

  <!-- Main Content -->
  <main class="main-content p-4">
    <h2 class="mb-4">📊 Admin Dashboard</h2>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
      <div class="col-md-3">
        <div class="card text-center shadow-sm p-3">
          <h5>📖 Blogs</h5>
          <p class="fs-4 fw-bold">24</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-center shadow-sm p-3">
          <h5>🧍 Pose Guides</h5>
          <p class="fs-4 fw-bold">12</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-center shadow-sm p-3">
          <h5>🎥 Tutorials</h5>
          <p class="fs-4 fw-bold">18</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-center shadow-sm p-3">
          <h5>👤 Users</h5>
          <p class="fs-4 fw-bold">350</p>
        </div>
      </div>
    </div>

    <!-- Charts -->
    <div class="row">
      <div class="col-md-6">
        <div class="card shadow-sm p-3">
          <h5>📈 User Growth</h5>
          <canvas id="userChart"></canvas>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card shadow-sm p-3">
          <h5>📊 Content Distribution</h5>
          <canvas id="contentChart"></canvas>
        </div>
      </div>
    </div>
  </main>
</div>

<!-- Sidebar + Layout Styles -->
<style>
.sidebar {
  width: 220px;
  min-height: 100vh;
  position: fixed;
  top: 0;
  left: 0;
}
.sidebar .nav-link {
  color: #bbb;
  padding: 10px 15px;
  border-radius: 5px;
  margin: 5px 0;
  display: block;
}
.sidebar .nav-link:hover, 
.sidebar .nav-link.active {
  background: #007bff;
  color: #fff;
}
.main-content {
  margin-left: 220px; /* same as sidebar width */
  flex-grow: 1;
}
</style>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // User Growth Chart
  new Chart(document.getElementById('userChart'), {
    type: 'line',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May'],
      datasets: [{
        label: 'Users',
        data: [50, 100, 180, 260, 350],
        borderColor: 'blue',
        backgroundColor: 'rgba(0,123,255,0.2)',
        fill: true,
        tension: 0.3
      }]
    }
  });

  // Content Distribution Chart
  new Chart(document.getElementById('contentChart'), {
    type: 'doughnut',
    data: {
      labels: ['Blogs', 'Pose Guides', 'Tutorials'],
      datasets: [{
        data: [24, 12, 18],
        backgroundColor: ['#007bff', '#ff9800', '#28a745']
      }]
    }
  });
</script>

<?php include 'dashboard-footer.php'; ?>
