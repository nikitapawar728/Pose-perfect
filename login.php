<?php
session_start();
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {
        // ✅ Fetch user with role
        $stmt = $conn->prepare("
            SELECT u.id, u.name, u.password, r.role_name 
            FROM users u
            INNER JOIN roles r ON u.role_id = r.id
            WHERE u.email = ?
            LIMIT 1
        ");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            $validLogin = false;

            // ✅ Admin login (plain password)
            if ($row['role_name'] === 'admin' && $password === $row['password']) {
                $validLogin = true;
            }

            // ✅ User login (hashed password)
            if ($row['role_name'] === 'user' && password_verify($password, $row['password'])) {
                $validLogin = true;
            }

            if ($validLogin) {
                // Store session
                $_SESSION['user_id']   = $row['id'];
                $_SESSION['user_name'] = $row['name'];
                $_SESSION['user_role'] = $row['role_name'];

                // Redirect to index.php first
                header("Location: index.php");
                exit();
            } else {
                $message = "<p class='error text-danger'>❌ Invalid password!</p>";
            }
        } else {
            $message = "<p class='error text-danger'>❌ Email not found!</p>";
        }
    } else {
        $message = "<p class='error text-danger'>⚠️ Please fill in all fields!</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - PosePerfect</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background: #f1f3f4; font-family: 'Roboto', sans-serif; }
    .login-card {
      max-width: 400px; margin: 80px auto; padding: 40px;
      border-radius: 10px; background: #fff;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;
    }
    /* ✅ Bigger logo (same as register) */
    .login-card img { height: 80px; margin-bottom: 15px; }
    .login-card h2 { font-size: 22px; font-weight: 500; margin-bottom: 20px; }
    .form-control { height: 45px; font-size: 15px; margin-bottom: 15px; border-radius: 6px; }
    .btn-login { background-color: #1a73e8; color: #fff; font-weight: 500; height: 45px; font-size: 16px; border-radius: 6px; }
    .error { margin-bottom: 15px; }
    .password-wrapper { position: relative; }
    .toggle-password {
      position: absolute; right: 10px; top: 50%;
      transform: translateY(-50%); cursor: pointer; color: #666;
    }
  </style>
</head>
<body>
  <div class="login-card">
    <!-- ✅ Fixed path (logos.svg) -->
    <a href="index.php">
      <img src="assets/icons/logos.svg" alt="PosePerfect Logo">
    </a>
    <h2>Sign in</h2>
    <p style="font-size: 14px; color: #555;">Use your PosePerfect account</p>

    <?= $message; ?>

    <?php if (isset($_GET['registered'])): ?>
      <p class="text-success">✅ Registration successful! Please login.</p>
    <?php endif; ?>
    <?php if (isset($_GET['reset'])): ?>
      <p class="text-success">✅ Password reset successful! Please login.</p>
    <?php endif; ?>

    <form method="POST">
      <input type="email" name="email" class="form-control" placeholder="Email" required>
      <div class="password-wrapper">
        <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
        <i class="bi bi-eye toggle-password" id="togglePassword"></i>
      </div>
      <button type="submit" class="btn btn-login w-100 mt-2">Login</button>
    </form>

    <div class="mt-3" style="font-size: 14px;">
      <a href="forgot-password.php">Forgot password?</a>
    </div>
    <div class="mt-2" style="font-size: 14px;">
      Don’t have an account? <a href="register.php">Create account</a>
    </div>
  </div>

  <script>
    const togglePassword = document.querySelector("#togglePassword");
    const passwordField = document.querySelector("#password");

    togglePassword.addEventListener("click", function () {
      const type = passwordField.getAttribute("type") === "password" ? "text" : "password";
      passwordField.setAttribute("type", type);
      this.classList.toggle("bi-eye");
      this.classList.toggle("bi-eye-slash");
    });
  </script>
</body>
</html>
