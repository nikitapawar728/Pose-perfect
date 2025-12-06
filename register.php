<?php
session_start();
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if (!empty($name) && !empty($email) && !empty($password) && !empty($confirm_password)) {
        if ($password === $confirm_password) {
            // ✅ Check if email already exists
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $message = "<p class='error'>⚠️ Email already registered!</p>";
            } else {
                // ✅ Hash password for security
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // ✅ Always assign role_id = 2 (user)
                $role_id = 2;

                // Insert new user
                $stmt = $conn->prepare("INSERT INTO users (name, email, password, role_id) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("sssi", $name, $email, $hashed_password, $role_id);

                if ($stmt->execute()) {
                    // Redirect to login page with success message
                    header("Location: login.php?registered=1");
                    exit();
                } else {
                    $message = "<p class='error'>❌ Error registering user. Please try again.</p>";
                }
            }
        } else {
            $message = "<p class='error'>❌ Passwords do not match!</p>";
        }
    } else {
        $message = "<p class='error'>⚠️ All fields are required!</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - PosePerfect</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f1f3f4; font-family: 'Roboto', sans-serif; }
    .register-card {
      max-width: 400px; margin: 80px auto; padding: 40px;
      border-radius: 10px; background: #fff;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;
    }
    /* ✅ Bigger Logo */
    .register-card img { height: 80px; margin-bottom: 15px; }
    .register-card h2 { font-size: 22px; font-weight: 500; margin-bottom: 20px; }
    .form-control { height: 45px; font-size: 15px; margin-bottom: 15px; border-radius: 6px; }
    .btn-google { background-color: #34a853; color: #fff; font-weight: 500; height: 45px; font-size: 16px; border-radius: 6px; }
    .error { color: red; margin-bottom: 15px; }
    .success { color: green; margin-bottom: 15px; }
    a { text-decoration: none; }
  </style>
</head>
<body>
  <div class="register-card">
    <!-- ✅ Fixed logo path (logos.svg not logo.svg) -->
    <img src="assets/icons/logos.svg" alt="PosePerfect">
    <h2>Create Account</h2>
    <p style="font-size: 14px; color: #555;">Join PosePerfect today</p>

    <?= $message; ?>

    <form method="POST">
      <input type="text" name="name" class="form-control" placeholder="Full Name" required>
      <input type="email" name="email" class="form-control" placeholder="Email" required>
      <input type="password" name="password" class="form-control" placeholder="Password" required>
      <input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password" required>
      <button type="submit" class="btn btn-google w-100 mt-2">Register</button>
    </form>

    <div class="mt-3" style="font-size: 14px;">
      Already have an account? <a href="login.php">Sign in</a>
    </div>
  </div>
</body>
</html>
