<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';
$message = "";

// ✅ Reset Password Mode (when token is present in URL)
if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // Check if token exists in DB
    $stmt = $conn->prepare("SELECT email, expires_at FROM password_resets WHERE token = ? LIMIT 1");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (strtotime($row['expires_at']) < time()) {
            die("❌ Reset link expired. Please request again.");
        }

        $email = $row['email'];

        // Handle new password submission
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['password'])) {
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

            $update = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
            $update->bind_param("ss", $password, $email);

            if ($update->execute()) {
                // Delete used token
                $del = $conn->prepare("DELETE FROM password_resets WHERE token = ?");
                $del->bind_param("s", $token);
                $del->execute();

                header("Location: login.php?reset=1");
                exit();
            } else {
                $message = "<p class='error'>❌ Failed to reset password.</p>";
            }
        }

        // ✅ Reset Password Form
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
          <meta charset="UTF-8">
          <meta name="viewport" content="width=device-width, initial-scale=1.0">
          <title>Reset Password - PosePerfect</title>
          <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
          <style>
            body { background: #f1f3f4; font-family: 'Roboto', sans-serif; }
            .reset-card {
              max-width: 400px; margin: 80px auto; padding: 40px;
              border-radius: 10px; background: #fff;
              box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;
            }
            .reset-card img { width: 60px; margin-bottom: 10px; }
            .reset-card h2 { font-size: 22px; font-weight: 500; margin-bottom: 20px; }
            .form-control { height: 45px; font-size: 15px; margin-bottom: 15px; border-radius: 6px; }
            .btn-google { background-color: #1a73e8; color: #fff; font-weight: 500; height: 45px; font-size: 16px; border-radius: 6px; }
            .error { color: red; margin-bottom: 15px; }
          </style>
        </head>
        <body>
          <div class="reset-card">
            <img src="assets/img/logo.png" alt="PosePerfect">
            <h2>Reset Your Password</h2>
            <p style="font-size: 14px; color: #555;">Enter a new password for your account.</p>
            <?= $message; ?>
            <form method="POST">
              <input type="password" name="password" class="form-control" placeholder="New Password" required>
              <button type="submit" class="btn btn-google w-100 mt-2">Update Password</button>
            </form>
          </div>
        </body>
        </html>
        <?php
        exit();
    } else {
        die("❌ Invalid reset token.");
    }
}

// ✅ Forgot Password Mode (request reset link)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email'])) {
    $email = trim($_POST['email']);

    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $token = bin2hex(random_bytes(50));
        $expires = date("Y-m-d H:i:s", strtotime("+1 hour"));

        // Delete old tokens
        $conn->query("DELETE FROM password_resets WHERE email = '$email'");

        // Insert new token
        $insert = $conn->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)");
        $insert->bind_param("sss", $email, $token, $expires);
        $insert->execute();

        $reset_link = "http://localhost/forgot-password.php?token=" . $token;
        $message = "<p class='success'>✅ Reset link generated: <a href='$reset_link'>$reset_link</a></p>";
    } else {
        $message = "<p class='error'>❌ Email not found!</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Forgot Password - PosePerfect</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f1f3f4; font-family: 'Roboto', sans-serif; }
    .forgot-card {
      max-width: 400px; margin: 80px auto; padding: 40px;
      border-radius: 10px; background: #fff;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;
    }
    .forgot-card img { width: 60px; margin-bottom: 10px; }
    .forgot-card h2 { font-size: 22px; font-weight: 500; margin-bottom: 20px; }
    .form-control { height: 45px; font-size: 15px; margin-bottom: 15px; border-radius: 6px; }
    .btn-google { background-color: #1a73e8; color: #fff; font-weight: 500; height: 45px; font-size: 16px; border-radius: 6px; }
    .error { color: red; margin-bottom: 15px; }
    .success { color: green; margin-bottom: 15px; word-break: break-all; }
  </style>
</head>
<body>
  <div class="forgot-card">
    <img src="assets/img/logo.png" alt="PosePerfect">
    <h2>Forgot Password?</h2>
    <p style="font-size: 14px; color: #555;">Enter your email and we’ll send you a reset link.</p>
    <?= $message; ?>
    <form method="POST">
      <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
      <button type="submit" class="btn btn-google w-100 mt-2">Send Reset Link</button>
    </form>
    <div class="mt-3" style="font-size: 14px;">
      <a href="login.php">Back to Login</a>
    </div>
  </div>
</body>
</html>
