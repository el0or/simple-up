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
    document.querySelectorAll(".menu__item.submenu-open").forEach((el) => el.classList.remove("submenu-open"));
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

  // Мобильное меню: первый клик — раскрыть подменю, второй — переход по ссылке
  const mobileMenuList = document.querySelector(".header__menu.menu:has(.menu__header) .menu__list");
  if (mobileMenuList) {
    mobileMenuList.addEventListener("click", (e) => {
      const link = e.target.closest("a");
      if (!link) return;

      const parentLi = link.closest(".menu__item.menu-item-has-children");
      if (!parentLi) {
        // Обычная ссылка или пункт второго уровня — закрываем меню
        close();
        return;
      }

      // Пункт первого уровня с подменю
      const submenu = parentLi.querySelector(":scope > .sub-menu");
      if (!submenu) return;

      e.preventDefault();
      const isOpen = parentLi.classList.contains("submenu-open");

      if (isOpen) {
        // Второй клик — переход по ссылке
        parentLi.classList.remove("submenu-open");
        window.location.href = link.getAttribute("href") || "#";
      } else {
        // Первый клик — раскрыть подменю
        document.querySelectorAll(".menu__item.submenu-open").forEach((el) => {
          if (el !== parentLi) el.classList.remove("submenu-open");
        });
        parentLi.classList.add("submenu-open");
      }
    });
  }

  menuLinks.forEach(link => {
    link.addEventListener("click", () => {
      // Первый клик по родителю с подменю — не закрывать (раскрытие подменю)
      const parentLi = link.closest(".menu__item.menu-item-has-children");
      if (parentLi && link.parentElement === parentLi && !parentLi.classList.contains("submenu-open")) {
        return;
      }
      close();
    });
  });

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && header.classList.contains("is-open")) {
      close();
    }
  });

  // Mobile: hide header on scroll down, show on scroll up
  const MOBILE_BREAKPOINT = 768;
  let lastScrollY = window.scrollY;
  let ticking = false;

  const updateHeaderVisibility = () => {
    if (window.innerWidth > MOBILE_BREAKPOINT) return;
    if (header.classList.contains("is-open")) return;

    const scrollY = window.scrollY;
    if (scrollY > lastScrollY && scrollY > 50) {
      header.classList.add("header--hidden");
    } else {
      header.classList.remove("header--hidden");
    }
    lastScrollY = scrollY;
    ticking = false;
  };

  window.addEventListener("scroll", () => {
    if (!ticking) {
      requestAnimationFrame(updateHeaderVisibility);
      ticking = true;
    }
  }, { passive: true });
});