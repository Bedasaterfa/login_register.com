const authModal = document.querySelector(".auth-modal");
const loginLink = document.querySelector(".login-link");
const registerLink = document.querySelector(".register-link");
const loginBtnModal = document.querySelector(".login-btn-modal");
const closeBtnModal = document.querySelector(".close-btn-modal");
const profileBox = document.querySelector(".profile-box");
const avatarCircle = document.querySelector(".avatar-circle");
const alertBox = document.querySelector(".alert-box");
const toggle = document.querySelector(".menu-toggle");
const nav = document.querySelector("nav");

/* ================= AUTH MODAL ================= */

if (registerLink) {
  registerLink.addEventListener("click", (e) => {
    e.preventDefault();
    authModal.classList.add("slide");
  });
}

if (loginLink) {
  loginLink.addEventListener("click", (e) => {
    e.preventDefault();
    authModal.classList.remove("slide");
  });
}

if (loginBtnModal) {
  loginBtnModal.addEventListener("click", () => {
    authModal.classList.add("show");
  });
}

if (closeBtnModal) {
  closeBtnModal.addEventListener("click", () => {
    authModal.classList.remove("show", "slide");
  });
}

/* ================= PROFILE DROPDOWN ================= */

if (avatarCircle && profileBox) {
  avatarCircle.addEventListener("click", (e) => {
    e.stopPropagation();
    profileBox.classList.toggle("show");
  });

  // Close when clicking outside
  document.addEventListener("click", () => {
    profileBox.classList.remove("show");
  });
}

/* ================= ALERT AUTO HIDE ================= */

if (alertBox) {
  setTimeout(() => alertBox.classList.add("show"), 50);

  setTimeout(() => {
    alertBox.classList.remove("show");
    setTimeout(() => alertBox.remove(), 500);
  }, 5000);
}

/* ================= MOBILE MENU ================= */

if (toggle && nav) {
  toggle.addEventListener("click", () => {
    nav.classList.toggle("active");
  });
}
