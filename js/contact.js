const cName   = document.getElementById("cName");
const cEmail  = document.getElementById("cEmail");
const cPhone  = document.getElementById("cPhone");
const cReason = document.getElementById("cReason");
const cMsg    = document.getElementById("cMsg");

const errName   = document.getElementById("errName");
const errEmail  = document.getElementById("errEmail");
const errPhone  = document.getElementById("errPhone");
const errReason = document.getElementById("errReason");
const errMsg    = document.getElementById("errMsg");

const formFill = document.getElementById("formFill");
const formPct  = document.getElementById("formPct");
const toast    = document.getElementById("toast");

const clearBtn = document.getElementById("clearBtn");
const sendBtn  = document.getElementById("sendBtn");

function setErr(el, msg){ if (el) el.textContent = msg || ""; }

function isValidEmail(email){
  return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email);
}
function isValidPhone(p){ return /^[0-9]{10}$/.test(p); }

function calcProgress(){
  const required = [cName, cEmail, cPhone, cReason, cMsg];
  let filled = 0;
  required.forEach(i => { if ((i?.value || "").trim()) filled++; });
  const pct = Math.round((filled / required.length) * 100);
  if (formFill) formFill.style.width = pct + "%";
  if (formPct) formPct.textContent = pct + "%";
}

[cName, cEmail, cPhone, cReason, cMsg].forEach(i => {
  i?.addEventListener("input", calcProgress);
});

function validate(){
  let ok = true;

  setErr(errName, "");
  setErr(errEmail, "");
  setErr(errPhone, "");
  setErr(errReason, "");
  setErr(errMsg, "");

  if (!cName.value.trim()){ setErr(errName, "Enter your full name"); ok = false; }

  const email = cEmail.value.trim();
  if (!email || !isValidEmail(email)){ setErr(errEmail, "Enter a valid email"); ok = false; }

  const phone = cPhone.value.trim();
  if (!phone || !isValidPhone(phone)){ setErr(errPhone, "Enter 10-digit phone number"); ok = false; }

  if (!cReason.value.trim()){ setErr(errReason, "Select a reason"); ok = false; }

  const msg = cMsg.value.trim();
  if (!msg || msg.length < 10){ setErr(errMsg, "Message should be at least 10 characters"); ok = false; }

  return ok;
}

const form = document.getElementById("contactForm");

form.addEventListener("submit", function (e) {
  e.preventDefault();

  const formData = new FormData(form);

  fetch("home.php", {     // same page
    method: "POST",
    body: formData
  })
  .then(response => response.text())
  .then(data => {
    if (data.trim() === "success") {
      alert("Message Sent Successfully!");
      form.reset();
    } else {
      alert("Error: " + data);
    }
  })
  .catch(error => {
    console.error(error);
    alert("Server Error");
  });
});

// ✅ Reset: use form reset event (so only one place handles it)
form?.addEventListener("reset", () => {
  // Let browser reset happen first, then update UI
  setTimeout(() => {
    setErr(errName, "");
    setErr(errEmail, "");
    setErr(errPhone, "");
    setErr(errReason, "");
    setErr(errMsg, "");
    toast?.classList.remove("show");
    if (sendBtn){
      sendBtn.disabled = false;
      sendBtn.textContent = "Send Message";
    }
    calcProgress();
  }, 0);
});

calcProgress();