// Toggle class active

const navbarNav = document.querySelector(".navbar-nav");

// ketika hamburger menu di klik
document.querySelector("#hamburger-menu").onclick = () => {
  navbarNav.classList.toggle("active");
};

// klik diluar sidebar untuk menghilangkan nav

const hamburger = document.querySelector("#hamburger-menu");
document.addEventListener("click", function (e) {
  if (!hamburger.contains(e.target) && !navbarNav.contains(e.target)) {
    navbarNav.classList.remove("active");
  }
});

// Ambil elemen tombol dan pop-up
const btnLogin = document.querySelector(".login-container button:first-child");
const btnDaftar = document.querySelector(".login-container button:last-child");
const popupLogin = document.getElementById("popup-login");
const popupDaftar = document.getElementById("popup-daftar");

// Tombol close (X)
const closeButtons = document.querySelectorAll(".close");

// Saat klik LOGIN
btnLogin.addEventListener("click", () => {
  popupLogin.style.display = "flex";
});

// Saat klik DAFTAR
btnDaftar.addEventListener("click", () => {
  popupDaftar.style.display = "flex";
});

// Tutup popup saat klik tombol X
closeButtons.forEach((btn) => {
  btn.addEventListener("click", () => {
    const target = btn.getAttribute("data-close");
    document.getElementById(target).style.display = "none";
  });
});

// Tutup popup saat klik area luar
window.addEventListener("click", (e) => {
  if (e.target === popupLogin) {
    popupLogin.style.display = "none";
  }
  if (e.target === popupDaftar) {
    popupDaftar.style.display = "none";
  }
});
