const container = document.getElementById("container");

// ✅ Read mode from HTML attribute (set by PHP)
const mode = container?.getAttribute("data-mode") || "login";

// ✅ Show correct panel after submit (error stays there)
if (mode === "signup") {
  container.classList.add("signup-active");
} else {
  container.classList.remove("signup-active");
}

// Buttons switch
document.getElementById("showSignup")?.addEventListener("click", () => {
  container.classList.add("signup-active");
});

document.getElementById("showLogin")?.addEventListener("click", () => {
  container.classList.remove("signup-active");
});

// Auto hide message
const msg = document.querySelector(".msg");
if (msg) {
  setTimeout(() => {
    msg.style.opacity = "0";
    msg.style.transition = "0.5s";
  }, 3000);
}