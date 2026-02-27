//solution — при клике открывается только та карточка, на которую нажали

document.querySelectorAll('.solutions .card-plus').forEach(btn => {
  btn.addEventListener('click', (e) => {
    e.stopPropagation();
    e.preventDefault();

    const solutionsGrid = btn.closest('.solutions__grid');
    const currentWrap = btn.closest('.solution-card-wrap');
    const currentCard = btn.closest('.solution-card-inner');
    const currentContent = currentCard?.querySelector('.solution-card-content');

    if (!currentContent) return;

    // Закрыть все остальные карточки в этой секции
    solutionsGrid?.querySelectorAll('.solution-card-content.open').forEach(openContent => {
      if (openContent !== currentContent) {
        openContent.classList.remove('open');
        const otherCard = openContent.closest('.solution-card-inner');
        if (otherCard) {
          otherCard.classList.remove('opened');
          const otherBtn = otherCard.querySelector('.card-plus');
          if (otherBtn) otherBtn.classList.remove('active');
        }
      }
    });

    // Переключить только текущую карточку
    currentContent.classList.toggle('open');
    btn.classList.toggle('active');
    currentCard.classList.toggle('opened');
  });
});
