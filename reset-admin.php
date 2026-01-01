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
    // Role ID 1 is for admin
    $role_id = 1;
    $update = $conn->prepare("UPDATE users SET name=?, password=?, role_id=? WHERE email=?");
    $update->bind_param("ssis", $admin_name, $hash, $role_id, $admin_email);
    $update->execute();
    echo "✅ Admin reset successful!";
} else {
    // Role ID 1 is for admin
    $role_id = 1;
    $insert = $conn->prepare("INSERT INTO users (name,email,password,role_id) VALUES (?,?,?,?)");
    $insert->bind_param("sssi", $admin_name, $admin_email, $hash, $role_id);
    $insert->execute();
    echo "✅ Admin created!";
}
?>
