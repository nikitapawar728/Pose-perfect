// Simple JS for interactivity

// Scroll to top button
// --- your existing code ---
// scroll button + form alert (already in your photo)

// =========================
document.addEventListener("DOMContentLoaded", () => {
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


