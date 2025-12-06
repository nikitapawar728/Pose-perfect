<?php
if (isset($_GET['q'])) {
    $query = urlencode($_GET['q']);
    $apiKey = "AIzaSyA6m-y5H1u1iRg3W1GgRVJbprdApTCw1E4"; // Replace with your actual API key
    $searchEngineId = "f3cefe73a21d947d7"; // Replace with your actual Search Engine ID

    $url = "https://www.googleapis.com/customsearch/v1?q=$query&cx=$searchEngineId&searchType=image&key=$apiKey";

    $response = file_get_contents($url);
    $results = json_decode($response, true);
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Google Image Search - PosePerfect</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
  <div class="container">
    <h2 class="mb-4">🔍 Google Image Search (Poses)</h2>
    <form method="GET" class="mb-3">
      <input type="text" name="q" placeholder="Search poses..." class="form-control" required>
      <button type="submit" class="btn btn-primary mt-2">Search</button>
    </form>

    <div class="row">
      <?php if (!empty($results['items'])): ?>
        <?php foreach ($results['items'] as $item): ?>
          <div class="col-md-3 mb-3">
            <img src="<?= $item['link']; ?>" class="img-fluid rounded shadow">
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
