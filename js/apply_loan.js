const form = document.getElementById("loanForm");

form.addEventListener("submit", async (e) => {
  e.preventDefault(); // ✅ stops going to api/api.php

  const fd = new FormData(form);

  const res = await fetch(form.action, {
    method: "POST",
    body: fd
  });

  const data = await res.json();

  if (!data.ok) {
    alert(data.error || "Something went wrong");
    return;
  }

  const percent = Math.round((data.approval_probability || 0) * 100);

  document.getElementById("probText").innerText = percent + "%";
  document.getElementById("probFill").style.width = percent + "%";
  document.getElementById("labelText").innerText = data.label;

  // If you added result card:
  const box = document.getElementById("predResult");
  if (box) box.style.display = "block";

  const appIdEl = document.getElementById("appIdText");
  if (appIdEl) appIdEl.innerText = data.application_id;

  const probPretty = document.getElementById("probPretty");
  if (probPretty) probPretty.innerText = percent + "%";
});
