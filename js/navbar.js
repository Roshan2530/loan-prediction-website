const menuToggle = document.getElementById("menuToggle");
const navLinks = document.getElementById("navLinks");
const logoutBtn = document.getElementById("logoutBtn");

// Mobile menu
menuToggle?.addEventListener("click", () => {
  menuToggle.classList.toggle("open");
  navLinks.classList.toggle("open");
});

// Close menu when clicking a link (mobile)
navLinks?.addEventListener("click", (e) => {
  if (e.target.tagName !== "A") return;
  if (window.matchMedia("(max-width: 900px)").matches) {
    menuToggle.classList.remove("open");
    navLinks.classList.remove("open");
  }
});

// Active page highlight
(() => {
  const current = window.location.pathname.split("/").pop() || "home.php";
  document.querySelectorAll("#navLinks a[data-page]").forEach(a => {
    if (a.dataset.page === current) a.classList.add("active");
  });
})();

// Logout confirm
logoutBtn?.addEventListener("click", (e) => {
  e.preventDefault();
  if (confirm("Are you sure you want to logout?")) {
    window.location.href = "logout.php";
  }
});
// smooth scroll for navbar links

document.querySelectorAll('.nav-item').forEach(link => {
  link.addEventListener('click', (e) => {
    const href = link.getAttribute('href');

    // If it's a page link like profile.php, contact.php -> normal navigation
    if (!href || !href.startsWith('#')) return;

    e.preventDefault();

    const target = document.querySelector(href);
    if (!target) return;

    target.scrollIntoView({ behavior: 'smooth', block: 'start' });

    // close mobile menu after click
    menuToggle?.classList.remove("open");
    navLinks?.classList.remove("open");
  });
});

