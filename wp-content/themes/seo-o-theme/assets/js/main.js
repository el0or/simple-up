//solution

document.querySelectorAll('.card-plus').forEach(btn => {
  btn.addEventListener('click', () => {
    const currentCard = btn.closest('.solution-card-inner');
    const currentContent = currentCard.querySelector('.solution-card-content');

    document.querySelectorAll('.solution-card-content.open').forEach(openContent => {
      if (openContent !== currentContent) {
        openContent.classList.remove('open');
        const otherCard = openContent.closest('.solution-card-inner');
        otherCard.classList.remove('opened');
        otherCard.querySelector('.card-plus').classList.remove('active');
      }
    });

    currentContent.classList.toggle('open');
    btn.classList.toggle('active');
    currentCard.classList.toggle('opened');
  });
});
