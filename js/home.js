const slides = Array.from(document.querySelectorAll("#heroSlider .slide"));
const dotsWrap = document.getElementById("heroDots");
const slider = document.getElementById("heroSlider");

let index = 0;
let timer = null;
const delay = 3000; // 3 sec

function renderDots() {
  dotsWrap.innerHTML = "";
  slides.forEach((_, i) => {
    const d = document.createElement("span");
    d.className = "dot" + (i === index ? " active" : "");
    d.addEventListener("click", () => {
      goTo(i);
      restart();
    });
    dotsWrap.appendChild(d);
  });
}

function goTo(i) {
  slides[index].classList.remove("active");
  index = i;
  slides[index].classList.add("active");

  // update dots
  dotsWrap.querySelectorAll(".dot").forEach((d, di) => {
    d.classList.toggle("active", di === index);
  });
}

function next() {
  const i = (index + 1) % slides.length;
  goTo(i);
}

function start() {
  timer = setInterval(next, delay);
}

function stop() {
  if (timer) clearInterval(timer);
  timer = null;
}

function restart() {
  stop();
  start();
}

// pause on hover
slider?.addEventListener("mouseenter", stop);
slider?.addEventListener("mouseleave", start);

// init
if (slides.length) {
  slides.forEach(s => s.classList.remove("active"));
  slides[0].classList.add("active");
  renderDots();
  start();
}
