document.addEventListener("DOMContentLoaded", () => {
  const mobileHeader = document.querySelector(".header .xs-show");
  const burger = document.querySelector(".header .xs-show .header__burger");
  const mobileMenu = document.querySelector(".header .xs-show .menu__list");

  if (!mobileHeader || !burger || !mobileMenu) return;

  const toggle = () => {
    mobileHeader.classList.toggle("is-open");
    document.body.classList.toggle("menu-lock");
  };

  const close = () => {
    mobileHeader.classList.remove("is-open");
    document.body.classList.remove("menu-lock");
  };

  burger.addEventListener("click", toggle);
  mobileMenu.addEventListener("click", (e) => e.target.closest("a") && close());
  document.addEventListener("keydown", (e) => e.key === "Escape" && close());
});