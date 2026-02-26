document.addEventListener("DOMContentLoaded", () => {
  const header = document.querySelector(".header");
  const burger = document.querySelector(".header__burger");
  const mobileMenu = document.querySelector(".header .header__menu.menu");
  const menuClose = document.querySelector(".header .menu__close");
  const menuLinks = document.querySelectorAll(".header .menu__list a");

  if (!header) {
    console.error("Header not found");
    return;
  }

  if (!burger) {
    console.error("Burger button not found");
    return;
  }

  if (!mobileMenu) {
    console.error("Mobile menu not found");
    return;
  }

  const open = () => {
    header.classList.add("is-open");
    document.body.classList.add("menu-lock");
  };

  const close = () => {
    header.classList.remove("is-open");
    document.body.classList.remove("menu-lock");
  };

  const toggle = () => {
    if (header.classList.contains("is-open")) {
      close();
    } else {
      open();
    }
  };

  burger.addEventListener("click", (e) => {
    e.preventDefault();
    e.stopPropagation();
    toggle();
  });
  
  if (menuClose) {
    menuClose.addEventListener("click", (e) => {
      e.preventDefault();
      e.stopPropagation();
      close();
    });
  }

  menuLinks.forEach(link => {
    link.addEventListener("click", () => {
      close();
    });
  });

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && header.classList.contains("is-open")) {
      close();
    }
  });
});