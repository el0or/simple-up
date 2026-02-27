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

  const sliders = document.querySelectorAll(".cases-cards-swiper");

  sliders.forEach((el) => {
    new Swiper(el, {
      ...swiperDefaults,
      loop: true,
      speed: 550,
      slidesPerView: 1,
      autoplay: {
        delay: 4000,
        disableOnInteraction: false,
      },
      spaceBetween: 14,
      breakpoints: {
        480: {
          slidesPerView: 1,
          spaceBetween: 16,
        },
        768: {
          slidesPerView: 2,
          spaceBetween: 18,
        },
        1024: {
          slidesPerView: 3,
          spaceBetween: 20,
        },
        1366: {
          slidesPerView: 3,
          spaceBetween: 24,
        },
      },
    });
  });
});
