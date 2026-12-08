/* Bambika-Club — статья блога: прогресс чтения, текущий раздел в оглавлении, «Скопировать ссылку». Без зависимостей. */
(() => {
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  const body = $('.article-body');
  if (!body) return;

  /* ---------- Прогресс чтения: доля прочитанного текста статьи ---------- */
  const bar = $('.read-progress');
  if (bar) {
    let ticking = false;
    const update = () => {
      const rect = body.getBoundingClientRect();
      const total = rect.height - window.innerHeight * 0.6;
      const done = Math.min(1, Math.max(0, -rect.top / Math.max(total, 1)));
      bar.style.setProperty('--progress', done.toFixed(4));
      ticking = false;
    };
    window.addEventListener('scroll', () => {
      if (!ticking) { ticking = true; requestAnimationFrame(update); }
    }, { passive: true });
    window.addEventListener('resize', update, { passive: true });
    update();
  }

  /* ---------- Оглавление: подсветка раздела, который сейчас читают ---------- */
  const links = $$('[data-toc] a[href^="#"]');
  const headings = [...new Set(links.map((a) => decodeURIComponent(a.hash.slice(1))))]
    .map((id) => document.getElementById(id))
    .filter(Boolean);
  if (headings.length && 'IntersectionObserver' in window) {
    const setCurrent = (id) => links.forEach((a) => {
      if (decodeURIComponent(a.hash.slice(1)) === id) a.setAttribute('aria-current', 'true');
      else a.removeAttribute('aria-current');
    });
    const visible = new Map();
    const io = new IntersectionObserver((entries) => {
      entries.forEach((e) => visible.set(e.target.id, e.isIntersecting));
      // Текущий раздел — последний заголовок выше середины экрана.
      let current = headings[0].id;
      headings.forEach((h) => { if (h.getBoundingClientRect().top < window.innerHeight * 0.45) current = h.id; });
      setCurrent(current);
    }, { rootMargin: '0px 0px -55% 0px', threshold: [0, 1] });
    headings.forEach((h) => io.observe(h));
    window.addEventListener('scroll', () => {
      let current = headings[0].id;
      headings.forEach((h) => { if (h.getBoundingClientRect().top < window.innerHeight * 0.45) current = h.id; });
      if (visible.size) setCurrent(current);
    }, { passive: true });
  }

  /* ---------- Скопировать ссылку ---------- */
  const copy = $('[data-copy-link]');
  const status = $('[data-copy-status]');
  if (copy) {
    const label = $('[data-copy-label]', copy);
    const initial = label ? label.textContent : '';
    copy.addEventListener('click', async () => {
      const url = copy.getAttribute('data-copy-link');
      let ok = false;
      try {
        await navigator.clipboard.writeText(url);
        ok = true;
      } catch (err) {
        const field = document.createElement('textarea');
        field.value = url;
        field.setAttribute('readonly', '');
        field.style.position = 'fixed';
        field.style.opacity = '0';
        document.body.appendChild(field);
        field.select();
        try { ok = document.execCommand('copy'); } catch (e) { ok = false; }
        field.remove();
      }
      if (label) label.textContent = ok ? 'Ссылка скопирована' : 'Не удалось скопировать';
      if (status) status.textContent = ok ? 'Ссылка на статью скопирована' : 'Не удалось скопировать ссылку';
      copy.classList.toggle('is-copied', ok);
      setTimeout(() => {
        if (label) label.textContent = initial;
        copy.classList.remove('is-copied');
      }, 2400);
    });
  }
})();
