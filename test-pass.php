<?php
// Paste a hash from your database to test
$hash = '$2y$10$PasteHashFromDatabaseHere';

// Test with plain password
if (password_verify("nikita@986", $hash)) {
    echo "✅ Password matches!";
} else {
    echo "❌ Password does NOT match!";
}
?>
