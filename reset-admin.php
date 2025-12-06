<?php
include 'db.php';

$admin_email = "nikitapawar986@gmail.com";
$admin_name  = "Nikita Pawar";
$plain_pass  = "nikita@986";
$hash = password_hash($plain_pass, PASSWORD_DEFAULT);

echo "<pre>Generated Hash: $hash</pre>";

$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $admin_email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $update = $conn->prepare("UPDATE users SET name=?, password=?, role='admin' WHERE email=?");
    $update->bind_param("sss", $admin_name, $hash, $admin_email);
    $update->execute();
    echo "✅ Admin reset successful!";
} else {
    $insert = $conn->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,'admin')");
    $insert->bind_param("sss", $admin_name, $admin_email, $hash);
    $insert->execute();
    echo "✅ Admin created!";
}
?>
