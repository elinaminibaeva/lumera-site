
(() => {
  const burger = document.getElementById('burger');
  const nav = document.getElementById('nav');
  if (burger && nav) {
    burger.addEventListener('click', () => {
      const isOpen = nav.classList.toggle('is-open');
      burger.setAttribute('aria-expanded', String(isOpen));
      burger.setAttribute('aria-label', isOpen ? 'Закрыть меню' : 'Открыть меню');
    });
    nav.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
      nav.classList.remove('is-open');
      burger.setAttribute('aria-expanded', 'false');
      burger.setAttribute('aria-label', 'Открыть меню');
    }));
    document.addEventListener('click', event => {
      if (nav.classList.contains('is-open') && !nav.contains(event.target) && !burger.contains(event.target)) {
        nav.classList.remove('is-open');
        burger.setAttribute('aria-expanded', 'false');
      }
    });
  }

  const heroSlider = document.querySelector('[data-hero-slider]');
  if (heroSlider) {
    const slides = [...heroSlider.querySelectorAll('[data-hero-slide]')];
    const dots = [...heroSlider.querySelectorAll('[data-slide-to]')];
    const current = heroSlider.querySelector('[data-slide-current]');
    let active = 0;
    const showSlide = index => {
      active = (index + slides.length) % slides.length;
      slides.forEach((slide, i) => {
        const selected = i === active;
        slide.classList.toggle('is-active', selected);
        slide.setAttribute('aria-hidden', String(!selected));
        slide.tabIndex = selected ? 0 : -1;
      });
      dots.forEach((dot, i) => {
        const selected = i === active;
        dot.classList.toggle('is-active', selected);
        dot.setAttribute('aria-pressed', String(selected));
      });
      if (current) current.textContent = String(active + 1).padStart(2, '0');
    };
    heroSlider.querySelector('[data-slide-prev]')?.addEventListener('click', () => showSlide(active - 1));
    heroSlider.querySelector('[data-slide-next]')?.addEventListener('click', () => showSlide(active + 1));
    dots.forEach((dot, i) => dot.addEventListener('click', () => showSlide(i)));
  }

  const chips = [...document.querySelectorAll('.chip')];
  const destinationCards = [...document.querySelectorAll('.dcard')];
  chips.forEach(chip => chip.addEventListener('click', () => {
    const filter = chip.dataset.filter || 'all';
    chips.forEach(item => {
      const active = item === chip;
      item.classList.toggle('is-active', active);
      item.setAttribute('aria-pressed', String(active));
    });
    destinationCards.forEach(card => {
      card.hidden = filter !== 'all' && card.dataset.region !== filter;
    });
  }));
  chips.forEach(chip => chip.setAttribute('aria-pressed', String(chip.classList.contains('is-active'))));


  const dialog = document.getElementById('tour-dialog');
  const dialogTitle = document.getElementById('dialog-title');
  const dialogMeta = document.getElementById('dialog-meta');
  const tourSelect = document.getElementById('tour-select');
  const closeDialog = dialog?.querySelector('.tour-dialog__close');
  const chooseLink = document.getElementById('dialog-choose');
  document.querySelectorAll('[data-tour]').forEach(card => {
    card.addEventListener('click', event => {
      if (!dialog || typeof dialog.showModal !== 'function') return;
      event.preventDefault();
      const title = card.dataset.tour || 'Путешествие LUMERA';
      dialogTitle.textContent = title;
      dialogMeta.textContent = card.dataset.meta || 'Расскажите нам о своих пожеланиях — подберём детали поездки.';
      if (tourSelect) {
        let option = [...tourSelect.options].find(item => item.value === title);
        if (!option) { option = new Option(title, title, true, true); tourSelect.add(option); }
        tourSelect.value = title;
      }
      dialog.showModal();
    });
  });
  closeDialog?.addEventListener('click', () => dialog.close());
  dialog?.addEventListener('click', event => {
    if (event.target === dialog) dialog.close();
  });
  chooseLink?.addEventListener('click', () => dialog?.close());

  const navLinks = [...document.querySelectorAll('.nav__link')];
  const sections = ['top', 'directions', 'tours', 'about', 'contacts']
    .map(id => document.getElementById(id)).filter(Boolean);
  if ('IntersectionObserver' in window && sections.length) {
    const observer = new IntersectionObserver(entries => {
      const visible = entries.filter(entry => entry.isIntersecting)
        .sort((a, b) => b.intersectionRatio - a.intersectionRatio)[0];
      if (!visible) return;
      navLinks.forEach(link => link.classList.toggle('is-active', link.getAttribute('href') === '#' + visible.target.id));
    }, { rootMargin: '-20% 0px -65% 0px', threshold: [0, .15, .4] });
    sections.forEach(section => observer.observe(section));
  }
})();
if (window.jQuery) { jQuery(function ($) { const $input=$('[data-live-search]'), $target=$('[data-live-results]'); let timer=null; if(!$input.length||!$target.length)return; $input.on('input',function(){ clearTimeout(timer); const query=this.value; timer=setTimeout(function(){ $.getJSON('api/search.php',{q:query}).done(function(items){ $target.empty(); if(!Array.isArray(items)||!items.length){$target.text('Ничего не найдено');return;} items.forEach(function(t){ const $a=$('<a>').attr('href','tour.php?id='+encodeURIComponent(t.id)).text(t.name+' — от '+Number(t.price).toLocaleString('ru-RU')+' ₽'); $target.append($a,$('<br>')); }); }).fail(function(){ $target.text('Не удалось выполнить поиск. Попробуйте ещё раз.'); }); },220); }); }); }
