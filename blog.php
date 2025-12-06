<?php include 'partials/header.php'; ?>

<div class="container blog-container">
  <h1 class="blog-title">📝 Photography & Posing Blog</h1>
  <p style="text-align:center; color:var(--text-secondary); font-size:1.1rem;">Latest articles from top photography websites and our own blog</p>

  <div class="blog-grid">
    <?php
    // List of RSS feeds
    $feeds = [
      "PetaPixel" => "https://petapixel.com/feed/",
      "Photography Life" => "https://photographylife.com/feed",
      "DIY Photography" => "https://www.diyphotography.net/feed/",
      "Digital Photography School" => "https://digital-photography-school.com/feed/"
    ];

    // ✅ Only keep photography / posing blogs
    $keywords = ['photography', 'photo', 'pose', 'posing', 'camera', 'portrait', 'shoot', 'model'];

    foreach ($feeds as $source => $url) {
      $rss = @simplexml_load_file($url, null, LIBXML_NOCDATA);
      if ($rss) {
        $count = 0;
        foreach ($rss->channel->item as $item) {
          if ($count >= 3) break; // show up to 3 posts per feed

          $title = (string) $item->title;
          $link = (string) $item->link;
          $desc = (string) $item->description;
          $date = date('M d, Y', strtotime((string) $item->pubDate));

          // ✅ Check relevance
          $contentCheck = strtolower($title . ' ' . $desc);
          $isRelevant = false;
          foreach ($keywords as $word) {
            if (strpos($contentCheck, $word) !== false) {
              $isRelevant = true;
              break;
            }
          }
          if (!$isRelevant) continue;

          // ✅ Extract image
          $img = "";
          $namespaces = $item->getNameSpaces(true);

          if (isset($namespaces['media'])) {
            $media = $item->children($namespaces['media']);
            if (isset($media->content)) {
              $img = (string) $media->content->attributes()->url;
            }
          }

          if (!$img && isset($item->enclosure)) {
            $img = (string) $item->enclosure['url'];
          }

          if (!$img && preg_match('/<img.+src=[\'"](?P<src>.+?)[\'"]/', $desc, $match)) {
            $img = $match['src'];
          }

          if (!$img) {
            $img = "assets/img/blog-fallback.jpg"; // fallback
          }

          echo "
          <div class='blog-card'>
            <img src='{$img}' alt='Blog Image'>
            <div class='blog-card-content'>
              <h3><a href='{$link}' target='_blank'>{$title}</a></h3>
              <p>".substr(strip_tags($desc), 0, 120)."...</p>
              <small>{$source} • {$date}</small><br>
              <a href='{$link}' target='_blank' class='btn-read'>Read More</a>
            </div>
          </div>";
          $count++;
        }
      } else {
        echo "<p>⚠️ Could not load feed: {$source}</p>";
      }
    }
    ?>
  </div>
</div>

<!-- Add Blog Button -->
<div style="max-width:1100px; margin:40px auto; text-align:right; padding:10px;">
  <a href="add-blog.php" class="btn-add">➕ Add Blog</a>
</div>

<?php include 'partials/footer.php'; ?>
