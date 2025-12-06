<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

// ✅ Handle profile update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;

    if ($password) {
        $stmt = $conn->prepare("UPDATE users SET name = ?, password = ? WHERE id = ?");
        $stmt->bind_param("ssi", $name, $password, $user_id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET name = ? WHERE id = ?");
        $stmt->bind_param("si", $name, $user_id);
    }

    if ($stmt->execute()) {
        $_SESSION['user_name'] = $name; // ✅ Update session
        $message = "<div class='alert alert-success'>✅ Profile updated successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>❌ Error: " . $stmt->error . "</div>";
    }
}

// ✅ Fetch user info (join roles)
$stmt = $conn->prepare("
    SELECT u.name, u.email, r.role_name 
    FROM users u
    INNER JOIN roles r ON u.role_id = r.id
    WHERE u.id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile - PosePerfect</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow p-4">
      <h2>👤 My Profile</h2>
      <?= $message; ?>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Full Name</label>
          <input type="text" name="name" value="<?= htmlspecialchars($user['name']); ?>" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email (readonly)</label>
          <input type="email" value="<?= htmlspecialchars($user['email']); ?>" class="form-control" readonly>
        </div>
        <div class="mb-3">
          <label class="form-label">New Password (leave blank to keep current)</label>
          <input type="password" name="password" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary w-100">💾 Save Changes</button>
      </form>
      <hr>
      <p><strong>Role:</strong> <?= ucfirst($user['role_name']); ?></p>
      <a href="logout.php" class="btn btn-danger w-100 mt-2">🚪 Logout</a>
    </div>
  </div>
</body>
</html>
