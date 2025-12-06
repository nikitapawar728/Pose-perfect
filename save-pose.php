<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "❌ Please login first!"]);
    exit();
}

if ($_SESSION['user_role'] !== 'user') {
    echo json_encode(["status" => "error", "message" => "❌ Only normal users can save poses!"]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id  = $_SESSION['user_id'];
    $title    = trim($_POST['title']);
    $imageUrl = trim($_POST['image_url']);
    $filename = trim($_POST['filename']); // ✅ New: filename for local copy

    // Prevent duplicates
    $check = $conn->prepare("SELECT id FROM saved_poses WHERE user_id = ? AND image_url = ?");
    $check->bind_param("is", $user_id, $imageUrl);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo json_encode(["status" => "warning", "message" => "⚠️ Already saved!"]);
    } else {
        // Save DB record
        $stmt = $conn->prepare("INSERT INTO saved_poses (user_id, title, image_url, filename) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $user_id, $title, $imageUrl, $filename);

        if ($stmt->execute()) {
            // Download image into uploads/ folder
            $uploadDir = __DIR__ . "/uploads/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $imageData = @file_get_contents($imageUrl);
            if ($imageData !== false) {
                file_put_contents($uploadDir . $filename, $imageData);
            }

            echo json_encode(["status" => "success", "message" => "✅ Pose saved successfully!"]);
        } else {
            echo json_encode(["status" => "error", "message" => "❌ Error saving pose."]);
        }
    }
}
?>
