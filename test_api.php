<?php
// 🔑 Replace with your actual API key
$apiKey = "YOUR_API_KEY_HERE";
$query = "wedding photography";

$apiURL = "https://www.googleapis.com/youtube/v3/search?part=snippet&q=" . urlencode($query) . "&type=video&maxResults=3&key=$apiKey";

$response = file_get_contents($apiURL);

header("Content-Type: application/json");
echo $response;
