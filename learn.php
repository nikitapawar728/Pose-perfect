<?php include 'partials/header.php'; ?>

<div class="learn-container">
  <h1 class="learn-title">📽️ Learn Photography & Poses</h1>
  <p class="learn-subtitle">Search and watch tutorials directly from YouTube</p>

  <!-- 🔎 Search Bar -->
  <form onsubmit="searchYouTube(event)" class="search-bar">
    <input type="text" id="searchQuery" placeholder="Search tutorials (e.g. wedding photography)">
    <button type="submit">Search</button>
  </form>

  <!-- 📺 Video Results -->
  <div id="videoResults" class="video-grid"></div>

  <!-- Loader -->
  <div id="loading" style="text-align:center; display:none; margin:20px;">
    <p>⏳ Loading more videos...</p>
  </div>
</div>

<!-- Inline CSS -->
<style>
.learn-container {
  max-width: 1200px;
  margin: auto;
  padding: 60px 20px;
  text-align: center;
  background: var(--dark-bg);
}

.learn-title {
  font-family: 'Poppins', sans-serif;
  font-size: clamp(2rem, 4vw, 3rem);
  margin-bottom: 15px;
  font-weight: 800;
  background: var(--gradient-primary);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.learn-subtitle {
  margin-bottom: 40px;
  color: var(--text-secondary);
  font-size: 1.2rem;
}

.search-bar {
  display: flex;
  justify-content: center;
  gap: 10px;
  margin-bottom: 30px;
}

.search-bar input {
  padding: 16px 24px;
  width: 100%;
  max-width: 500px;
  border: 2px solid var(--dark-bg-lighter);
  border-radius: 12px;
  font-size: 1rem;
  background: var(--dark-bg-light);
  color: var(--text-primary);
  transition: all 0.3s ease;
  outline: none;
}

.search-bar input:focus {
  border-color: var(--primary-color);
  box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
}

.search-bar input::placeholder {
  color: var(--text-muted);
}

.search-bar button {
  padding: 16px 32px;
  border: none;
  background: var(--gradient-primary);
  color: white;
  border-radius: 12px;
  cursor: pointer;
  font-weight: 600;
  transition: all 0.3s ease;
  box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
}

.search-bar button:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(99, 102, 241, 0.6);
}

.video-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
  gap: 20px;
}

.video-card {
  background: var(--dark-bg-light);
  border-radius: 16px;
  box-shadow: var(--shadow-lg);
  padding: 20px;
  text-align: center;
  transition: all 0.3s ease;
  border: 1px solid var(--dark-bg-lighter);
}

.video-card:hover {
  transform: translateY(-8px);
  box-shadow: var(--shadow-xl);
  border-color: var(--primary-color);
}

.video-card iframe {
  width: 100%;
  height: 220px;
  border-radius: 12px;
  margin-bottom: 15px;
}

.video-card h3 {
  font-size: 1rem;
  color: var(--text-primary);
  font-weight: 600;
  line-height: 1.4;
  margin: 0;
}
</style>

<!-- JS -->
<script>
const API_KEY = "AIzaSyC5UlmyR9RSdVBdsmql9hT50Iuu2zufiJE"; // ✅ your API key
let nextPageToken = null;
let currentQuery = "";
let isLoading = false;

function searchYouTube(event) {
  if (event) event.preventDefault();

  const query = document.getElementById("searchQuery").value;
  if (!query) return;

  currentQuery = query;
  nextPageToken = null; // reset pagination
  document.getElementById("videoResults").innerHTML = ""; // clear old results
  fetchVideos(query);
}

function fetchVideos(query, append = false) {
  if (isLoading) return;
  isLoading = true;
  document.getElementById("loading").style.display = "block";

  let url = `https://www.googleapis.com/youtube/v3/search?part=snippet&q=${encodeURIComponent(query)}&type=video&maxResults=6&key=${API_KEY}`;
  if (nextPageToken) {
    url += `&pageToken=${nextPageToken}`;
  }

  fetch(url)
    .then(response => response.json())
    .then(data => {
      const resultsDiv = document.getElementById("videoResults");
      if (!append) resultsDiv.innerHTML = "";

      if (data.items && data.items.length > 0) {
        data.items.forEach(item => {
          const videoId = item.id.videoId;
          const title = item.snippet.title;

          const videoBox = document.createElement("div");
          videoBox.className = "video-card";
          videoBox.innerHTML = `
            <iframe src="https://www.youtube.com/embed/${videoId}" frameborder="0" allowfullscreen></iframe>
            <h3>${title}</h3>
          `;
          resultsDiv.appendChild(videoBox);
        });

        nextPageToken = data.nextPageToken || null;
      }

      isLoading = false;
      document.getElementById("loading").style.display = "none";
    })
    .catch(err => {
      console.error("❌ Error fetching YouTube videos:", err);
      isLoading = false;
      document.getElementById("loading").style.display = "none";
    });
}

// Infinite scroll
window.addEventListener("scroll", () => {
  if (window.innerHeight + window.scrollY >= document.body.offsetHeight - 100) {
    if (currentQuery && nextPageToken) {
      fetchVideos(currentQuery, true);
    }
  }
});
</script>

<?php include 'partials/footer.php'; ?>
