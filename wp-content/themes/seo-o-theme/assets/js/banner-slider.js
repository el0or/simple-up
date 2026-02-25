document.addEventListener('DOMContentLoaded', () => {
  const sliders = document.querySelectorAll('.cases-cards-swiper');

  sliders.forEach((el) => {
    let swiperInstance = null;

    const enableSwiper = () => {
      swiperInstance = new Swiper(el, {
        loop: false,
        spaceBetween: 16,
        slidesPerView: 1.1,

        navigation: {
          nextEl: el.querySelector('.cases-cards-next'),
          prevEl: el.querySelector('.cases-cards-prev'),
        },

        pagination: {
          el: el.querySelector('.cases-cards-pagination'),
          clickable: true,
        },
      });
    };

    const disableSwiper = () => {
      if (swiperInstance) {
        swiperInstance.destroy(true, true);
        swiperInstance = null;
      }
    };

    const checkScreen = () => {
      if (window.innerWidth < 768) {
        if (!swiperInstance) {
          enableSwiper();
        }
      } else {
        disableSwiper();
      }
    };

    checkScreen();

    window.addEventListener('resize', checkScreen);
  });
});