// Simple JS for interactivity

// Scroll to top button
// --- your existing code ---
// scroll button + form alert (already in your photo)

// =========================
// Google Custom Search API
// =========================
// NOTE: Do not commit real API keys to source control — replace the placeholders below with your keys.
const apiKey = "AIzaSyA6m-y5H1u1iRg3W1GgRVJbprdApTCw1E4";   // paste your API key here
const searchEngineId = "f3cefe73a21d947d7"; // paste your search engine ID here

function searchGoogle(query) {
  if (!query) return Promise.resolve();
  const q = encodeURIComponent(query);
  const url = `https://www.googleapis.com/customsearch/v1?key=${apiKey}&cx=${searchEngineId}&q=${q}&searchType=image`;
  return fetch(url)
    .then(response => {
      if (!response.ok) throw new Error("Network response was not ok: " + response.status);
      return response.json();
    })
    .then(data => {
      const resultsDiv = document.getElementById("results");
      if (!resultsDiv) return;
      resultsDiv.innerHTML = ""; // clear old results
      const items = Array.isArray(data.items) ? data.items : [];
      items.forEach(item => {
        const img = document.createElement("img");
        img.src = item.link || "";
        img.alt = item.title || "search result";
        img.style.width = "200px";
        img.style.margin = "10px";
        resultsDiv.appendChild(img);
      });
    })
    .catch(err => {
      console.error("Search Error:", err);
      const resultsDiv = document.getElementById("results");
      if (resultsDiv) {
        resultsDiv.innerHTML = "<p style='color:red'>Search failed. Check console for details.</p>";
      }
    });
}

// Example usage to avoid unused variable warnings
document.addEventListener("DOMContentLoaded", () => {
  // Create results div if not present
  if (!document.getElementById("results")) {
    const resultsDiv = document.createElement("div");
    resultsDiv.id = "results";
    document.body.appendChild(resultsDiv);
  }

  // Example search to use the function and variables (will fail gracefully if keys are not set)
  searchGoogle("group pose");

  const scrollBtn = document.createElement("button");
  scrollBtn.innerText = "⬆️";
  scrollBtn.id = "scrollTopBtn";
  scrollBtn.style.position = "fixed";
  scrollBtn.style.bottom = "20px";
  scrollBtn.style.right = "20px";
  scrollBtn.style.display = "none";
  scrollBtn.style.padding = "10px";
  document.body.appendChild(scrollBtn);

  window.addEventListener("scroll", () => {
    const scTop = document.documentElement.scrollTop || document.body.scrollTop || 0;
    if (scTop > 200) {
      scrollBtn.style.display = "block";
    } else {
      scrollBtn.style.display = "none";
    }
  });

  scrollBtn.addEventListener("click", () => {
    window.scrollTo({ top: 0, behavior: "smooth" });
  });

  // Example: alert on contact form submit (prevent default to avoid navigation)
  const form = document.querySelector("form");
  if (form) {
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      alert("📩 Your message has been sent!");
      // optionally: form.reset();
    });
  }
});


