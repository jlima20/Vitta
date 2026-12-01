const toggleBtEl = document.querySelector(".botao");
const bodyEl = document.body;
const darkIconEl = document.querySelector(".botao-dark");
const lightIconEl = document.querySelector(".botao-light");

if (localStorage.getItem("theme") === "dark") {
  bodyEl.classList.add("dark-mode");
  darkIconEl.classList.add("hidden");
  lightIconEl.classList.remove("hidden");
}

toggleBtEl.addEventListener("click", () => {
  const isDark = bodyEl.classList.toggle("dark-mode");

  darkIconEl.classList.toggle("hidden");
  lightIconEl.classList.toggle("hidden");

  localStorage.setItem("theme", isDark ? "dark" : "light");
});
