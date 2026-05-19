document.addEventListener('DOMContentLoaded', function () {

  const overlay = document.getElementById('popup-overlay');
  const closeBtn = document.getElementById('popup-close');

  // Все кнопки которые открывают попап
  const openBtns = [
    document.getElementById('callback-btn'),
    document.getElementById('callback-btn-mobile'),
    document.getElementById('consult-btn'),
  ];

  // Открыть попап
  openBtns.forEach(function (btn) {
    if (btn) {
      btn.addEventListener('click', function () {
        overlay.classList.add('active');
      });
    }
  });

  // Закрыть по кнопке ✕
  if (closeBtn) {
    closeBtn.addEventListener('click', function () {
      overlay.classList.remove('active');
    });
  }

  // Закрыть по клику на фон
  if (overlay) {
    overlay.addEventListener('click', function (e) {
      if (e.target === overlay) {
        overlay.classList.remove('active');
      }
    });
  }

  // Закрыть по Escape
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      overlay.classList.remove('active');
    }
  });

  // Отправка формы попапа
  const form = document.getElementById('popup-form');
  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      // Здесь можно добавить отправку через fetch/AJAX
      alert('Спасибо! Мы перезвоним вам в ближайшее время.');
      overlay.classList.remove('active');
      form.reset();
    });
  }

});
