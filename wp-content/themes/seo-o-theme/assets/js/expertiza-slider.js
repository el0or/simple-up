document.addEventListener("DOMContentLoaded", () => {
  if (typeof Swiper === "undefined") return;

  const swiperDefaults = {
    speed: 500,
    grabCursor: true,
    touchRatio: 1,
    resistance: true,
    resistanceRatio: 0.85,
    watchOverflow: true,
    observer: true,
    observeParents: true,
    keyboard: { enabled: true },
    a11y: { enabled: true },
  };

  // Expertiza carousel (как отзывы — с расстоянием между слайдами)
  const expertizaEl = document.querySelector("#autoCarousel");
  if (expertizaEl) {
    new Swiper(expertizaEl, {
      ...swiperDefaults,
      speed: 650,
      slidesPerView: 1,
      slidesPerGroup: 1,
      centeredSlides: false,
      spaceBetween: 20,
      loop: true,
      autoplay: {
        delay: 4000,
        disableOnInteraction: false,
      },
      breakpoints: {
        320: { slidesPerView: 1, spaceBetween: 16 },
        480: { slidesPerView: 1, spaceBetween: 20 },
        768: { slidesPerView: 2, spaceBetween: 24 },
        1024: { slidesPerView: 3, spaceBetween: 28 },
        1366: { slidesPerView: 3, spaceBetween: 32 },
      },
      pagination: {
        el: ".expertiza .swiper-pagination",
        clickable: true,
      },
      navigation: {
        nextEl: ".expertiza .swiper-button-next",
        prevEl: ".expertiza .swiper-button-prev",
      },
      mousewheel: {
        forceToAxis: true,
      },
    });
  }

  // Feedback carousel
  const feedbackSwiper = document.querySelector(".feedback-swiper");
  if (feedbackSwiper) {
    new Swiper(feedbackSwiper, {
      ...swiperDefaults,
      slidesPerView: 1,
      spaceBetween: 20,
      loop: true,
      autoplay: {
        delay: 4000,
        disableOnInteraction: false,
      },
      breakpoints: {
        320: {
          slidesPerView: 1,
          spaceBetween: 16,
        },
        480: {
          slidesPerView: 1,
          spaceBetween: 20,
        },
        768: {
          slidesPerView: 2,
          spaceBetween: 24,
        },
        1024: {
          slidesPerView: 3,
          spaceBetween: 28,
        },
        1366: {
          slidesPerView: 3,
          spaceBetween: 32,
        },
      },
    });
  }

  // Experts carousel
  const expertsSwiper = document.querySelector(".experts-swiper");
  if (expertsSwiper) {
    new Swiper(expertsSwiper, {
      ...swiperDefaults,
      slidesPerView: 1,
      spaceBetween: 24,
      loop: true,
      autoplay: {
        delay: 4000,
        disableOnInteraction: false,
      },
      navigation: {
        nextEl: ".team-experts .carousel-btn--next",
        prevEl: ".team-experts .carousel-btn--prev",
      },
      breakpoints: {
        320: {
          slidesPerView: 1,
          spaceBetween: 16,
        },
        480: {
          slidesPerView: 2,
          spaceBetween: 20,
        },
        768: {
          slidesPerView: 3,
          spaceBetween: 28,
        },
        1024: {
          slidesPerView: 4,
          spaceBetween: 32,
        },
        1366: {
          slidesPerView: 5,
          spaceBetween: 36,
        },
      },
    });
  }

  // Problems carousel (grid on desktop, slider on mobile)
  const problemsSwiper = document.querySelector(".problems-swiper");
  let problemsSwiperInstance = null;

  function initProblemsSwiper() {
    if (!problemsSwiper) return;

    const isMobile = window.innerWidth < 768;

    if (isMobile && !problemsSwiperInstance) {
      // Инициализируем слайдер только на мобильных
      problemsSwiperInstance = new Swiper(problemsSwiper, {
        ...swiperDefaults,
        slidesPerView: 1,
        spaceBetween: 16,
        loop: true,
      });
    } else if (!isMobile && problemsSwiperInstance) {
      // Уничтожаем слайдер на десктопе
      problemsSwiperInstance.destroy(true, true);
      problemsSwiperInstance = null;
    }
  }

  // Инициализация при загрузке
  initProblemsSwiper();

  // Переинициализация при изменении размера окна
  let resizeTimer;
  window.addEventListener("resize", () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(() => {
      initProblemsSwiper();
    }, 250);
  });
});
