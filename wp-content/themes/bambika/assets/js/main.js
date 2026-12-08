/* Bambika-Club — поведение сайта на WordPress. Без зависимостей.
   Работает с разметкой блоков Gutenberg: классы секций задаются в паттернах темы. */
(() => {
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- Шапка: тень после прокрутки ---------- */
  const header = $('[data-header]');
  if (header) {
    const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 8);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* ---------- Выпадающие меню ---------- */
  const dropdowns = $$('[data-dropdown]');
  const setOpen = (item, open) => {
    item.classList.toggle('is-open', open);
    $('.main-nav__toggle', item).setAttribute('aria-expanded', String(open));
  };
  const closeAll = (except) => dropdowns.forEach((d) => d !== except && setOpen(d, false));
  const canHover = window.matchMedia('(hover: hover) and (pointer: fine)');

  dropdowns.forEach((item) => {
    const toggle = $('.main-nav__toggle', item);
    let leaveTimer;
    toggle.addEventListener('click', () => {
      const open = !item.classList.contains('is-open');
      closeAll(item);
      setOpen(item, open);
    });
    item.addEventListener('mouseenter', () => {
      if (!canHover.matches) return;
      clearTimeout(leaveTimer);
      closeAll(item);
      setOpen(item, true);
    });
    item.addEventListener('mouseleave', () => {
      if (!canHover.matches) return;
      leaveTimer = setTimeout(() => setOpen(item, false), 160);
    });
    item.addEventListener('focusout', (e) => {
      if (!item.contains(e.relatedTarget)) setOpen(item, false);
    });
    item.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && item.classList.contains('is-open')) {
        setOpen(item, false);
        toggle.focus();
      }
    });
  });
  document.addEventListener('click', (e) => {
    if (!e.target.closest('[data-dropdown]')) closeAll();
  });

  /* ---------- Мобильное меню ---------- */
  const burger = $('[data-burger]');
  const menu = $('[data-mobile-menu]');
  if (burger && menu) {
    const burgerLabel = $('.visually-hidden', burger);
    const setMenu = (open) => {
      burger.setAttribute('aria-expanded', String(open));
      burgerLabel.textContent = open ? 'Закрыть меню' : 'Открыть меню';
      menu.hidden = !open;
      document.body.classList.toggle('menu-open', open);
      ['#main', '.site-footer'].forEach((s) => { const el = $(s); if (el) el.inert = open; });
    };
    burger.addEventListener('click', () => setMenu(burger.getAttribute('aria-expanded') !== 'true'));
    menu.addEventListener('click', (e) => {
      if (e.target.closest('a')) setMenu(false);
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !menu.hidden) {
        setMenu(false);
        burger.focus();
      }
    });
    window.matchMedia('(min-width: 1100px)').addEventListener('change', (e) => e.matches && setMenu(false));
  }

  /* ---------- Таблицы: подписи столбцов для мобильных карточек ---------- */
  $$('.wp-block-table.is-style-roles table, .wp-block-table.is-style-compare table, .wp-block-table.is-style-scenarios table, .wp-block-table.stages table').forEach((table) => {
    const heads = $$('thead th', table).map((th) => th.textContent.trim());
    $$('tbody tr', table).forEach((tr) => {
      Array.from(tr.children).forEach((cell, i) => {
        if (cell.tagName === 'TD' && heads[i]) cell.setAttribute('data-label', heads[i]);
      });
    });
  });

  /* ---------- Появление блоков (коротко, один раз) ---------- */
  const reveals = $$('#main > .section > .wrap > *, #main > .section > .wrap.faq > *')
    .filter((el) => !el.closest('.answer'));
  reveals.forEach((el) => el.setAttribute('data-reveal', ''));
  if (!reduceMotion && 'IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-in');
          io.unobserve(entry.target);
        }
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    reveals.forEach((el) => io.observe(el));
  } else {
    reveals.forEach((el) => el.classList.add('is-in'));
  }

  /* ---------- Цели Яндекс Метрики: звонок и мессенджеры (ТЗ SEO+GEO, раздел 9) ---------- */
  const goal = (name, params) => {
    if (typeof window.ym === 'function' && window.BAMBIKA_YM_ID) window.ym(window.BAMBIKA_YM_ID, 'reachGoal', name, params);
  };
  document.addEventListener('click', (e) => {
    const link = e.target.closest && e.target.closest('a[href]');
    if (!link) return;
    const href = link.getAttribute('href');
    if (href.startsWith('tel:')) goal('call');
    else if (/wa\.me|whatsapp|t\.me\//i.test(href)) goal('messenger');
  });

  /* ---------- Форма заявки (блок «Форма заявки») ---------- */
  const formatPhone = (value) => {
    let d = value.replace(/\D/g, '');
    if (d.startsWith('8')) d = '7' + d.slice(1);
    if (!d.startsWith('7')) d = '7' + d;
    d = d.slice(0, 11);
    const p = d.slice(1);
    let out = '+7';
    if (p.length) out += ' (' + p.slice(0, 3);
    if (p.length >= 3) out += ')';
    if (p.length > 3) out += ' ' + p.slice(3, 6);
    if (p.length > 6) out += '-' + p.slice(6, 8);
    if (p.length > 8) out += '-' + p.slice(8, 10);
    return out;
  };
  const messages = {
    city: 'Укажите город, где планируете открыть сад',
    phone: 'Введите номер полностью: +7 и 10 цифр',
    consent: 'Без согласия мы не сможем отправить презентацию',
  };

  $$('[data-lead-form]').forEach((form) => {
    const wrap = form.parentElement;
    const city = form.elements.city;
    const phone = form.elements.phone;
    const consent = form.elements.consent;
    const hint = $('[data-phone-hint]', form);
    const success = $('[data-form-success]', wrap);
    const failure = $('[data-form-error]', form);
    const submit = $('button[type="submit"]', form);

    phone.addEventListener('input', () => {
      phone.value = phone.value.trim() ? formatPhone(phone.value) : '';
      if (phone.getAttribute('aria-invalid') === 'true') validate(phone);
    });
    phone.addEventListener('focus', () => { if (!phone.value) phone.value = '+7 ('; });
    phone.addEventListener('blur', () => { if (phone.value.replace(/\D/g, '').length <= 1) phone.value = ''; });

    $$('input[name="contact"]', form).forEach((r) => r.addEventListener('change', () => {
      hint.textContent = r.value === 'telegram' && r.checked
        ? 'Напишем в Telegram, привязанный к этому номеру'
        : 'Для связи менеджера по вашему запросу';
    }));

    const showError = (input, msg) => {
      const err = $('[data-error-for="' + input.name + '"]', form);
      input.setAttribute('aria-invalid', msg ? 'true' : 'false');
      err.textContent = msg || '';
      err.hidden = !msg;
    };
    const validate = (input) => {
      let msg = '';
      if (input === city && city.value.trim().length < 2) msg = messages.city;
      if (input === phone && phone.value.replace(/\D/g, '').length !== 11) msg = messages.phone;
      if (input === consent && !consent.checked) msg = messages.consent;
      showError(input, msg);
      return !msg;
    };
    [city, consent].forEach((el) => el.addEventListener(el === consent ? 'change' : 'input', () => {
      if (el.getAttribute('aria-invalid') === 'true') validate(el);
    }));

    const resetSubmit = () => {
      submit.removeAttribute('aria-busy');
      submit.textContent = submit.dataset.label || 'Получить презентацию';
    };

    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const fields = [city, phone, consent];
      const results = fields.map(validate);
      const firstInvalid = fields[results.indexOf(false)];
      if (firstInvalid) {
        firstInvalid.focus();
        return;
      }
      submit.setAttribute('aria-busy', 'true');
      submit.textContent = 'Отправляем…';
      failure.hidden = true;

      const data = new FormData(form);
      data.append('page', window.location.href.split('#')[0]);

      fetch(form.action, { method: 'POST', body: data, credentials: 'same-origin' })
        .then((res) => res.json().catch(() => ({})).then((json) => ({ res, json })))
        .then(({ res, json }) => {
          if (res.ok && json.ok) {
            const params = { source: (form.elements.source && form.elements.source.value) || '' };
            // Страница «Спасибо за заявку»: сначала цель Метрики, потом переход (не дольше 800 мс)
            if (json.redirect && new URL(json.redirect, window.location.href).origin === window.location.origin) {
              let gone = false;
              const go = () => { if (!gone) { gone = true; window.location.assign(json.redirect); } };
              if (typeof window.ym === 'function' && window.BAMBIKA_YM_ID) {
                window.ym(window.BAMBIKA_YM_ID, 'reachGoal', 'lead', params, go);
              }
              setTimeout(go, 800);
              return;
            }
            form.hidden = true;
            success.hidden = false;
            success.focus();
            goal('lead', params);
            return;
          }
          if (json.errors) {
            const inputs = { city, phone, consent };
            Object.keys(json.errors).forEach((k) => inputs[k] && showError(inputs[k], json.errors[k]));
            resetSubmit();
            return;
          }
          throw new Error(String(res.status));
        })
        .catch(() => {
          failure.hidden = false;
          resetSubmit();
        });
    });
  });

  /* ---------- Калькулятор вводных (/franshiza/investicii/) ----------
     Считает только введенные посетителем значения: поступления = места × оплата,
     денежный поток = поступления − выплаты. Своих цифр не подставляет. */
  const calc = $('[data-calc]');
  if (calc) {
    const calcForm = $('form', calc);
    const money = new Intl.NumberFormat('ru-RU', { maximumFractionDigits: 0 });
    const inputs = {
      capacity: $('[name="capacity"]', calc),
      paid: $('[name="paid"]', calc),
      price: $('[name="price"]', calc),
      costs: $('[name="costs"]', calc),
    };
    const out = (key) => $(`[data-calc-out="${key}"]`, calc);
    const empty = {
      revenue: out('revenue').innerHTML,
      costs: out('costs').innerHTML,
      flow: out('flow').innerHTML,
    };
    const read = (el) => {
      const digits = el.value.replace(/\D/g, '');
      return digits ? Number(digits) : null;
    };
    const setError = (el, msg) => {
      const err = document.getElementById(`${el.id}-err`);
      el.setAttribute('aria-invalid', msg ? 'true' : 'false');
      err.textContent = msg || '';
      err.hidden = !msg;
    };
    const show = (key, value, note) => {
      const el = out(key);
      if (value === null) { el.innerHTML = empty[key]; return; }
      const sign = value < 0 ? '−' : '';
      el.textContent = `${sign}${money.format(Math.abs(value))} руб.`;
      if (note) {
        const n = document.createElement('span');
        n.className = 'calc__sign';
        n.textContent = note;
        el.append(n);
      }
    };
    const update = () => {
      const v = Object.fromEntries(Object.entries(inputs).map(([k, el]) => [k, read(el)]));
      const tooMany = v.capacity !== null && v.paid !== null && v.paid > v.capacity;
      setError(inputs.paid, tooMany ? `Мест больше, чем вмещает сад (${money.format(v.capacity)}). Уменьшите число или вместимость.` : '');
      const revenue = !tooMany && v.paid !== null && v.price !== null ? v.paid * v.price : null;
      show('revenue', revenue);
      show('costs', v.costs);
      const flow = revenue !== null && v.costs !== null ? revenue - v.costs : null;
      show('flow', flow, flow !== null && flow < 0 ? 'Выплаты больше поступлений' : '');
    };
    Object.values(inputs).forEach((el) => {
      el.addEventListener('input', () => {
        const n = read(el);
        const formatted = n === null ? '' : money.format(n);
        if (el.value !== formatted) el.value = formatted;
        update();
      });
    });
    calcForm.addEventListener('submit', (e) => e.preventDefault());
  }

  /* ---------- Первый экран с видео ---------- */
  const heroVideoSection = $('.hero--video');
  if (heroVideoSection) {
    const video = $('video', heroVideoSection);
    const ui = $('[data-video-ui]', heroVideoSection);
    const bar = $('[data-video-progress]', heroVideoSection);
    const toggle = $('[data-video-toggle]', heroVideoSection);
    const saveData = navigator.connection && navigator.connection.saveData;
    const wide = window.matchMedia('(min-width: 768px)');
    let userPaused = false;
    let autoplayAllowed = false;

    const start = () => {
      const p = video.play();
      if (p) p.catch(() => {});
    };
    const setPaused = (paused) => {
      toggle.classList.toggle('is-paused', paused);
      toggle.setAttribute('aria-label', paused ? 'Включить фоновое видео' : 'Остановить фоновое видео');
    };

    // Фон только на широких экранах, без «уменьшить движение» и экономии трафика; иначе виден постер
    if (video && ui && !reduceMotion && !saveData && wide.matches) {
      autoplayAllowed = true;
      video.muted = true;
      video.addEventListener('playing', () => { ui.hidden = false; setPaused(false); });
      video.addEventListener('pause', () => setPaused(true));
      video.addEventListener('timeupdate', () => {
        if (video.duration && bar) bar.style.transform = 'scaleX(' + (video.currentTime / video.duration) + ')';
      });
      toggle.addEventListener('click', () => {
        userPaused = !video.paused;
        if (video.paused) start(); else video.pause();
      });
      // Не тратить ресурсы, когда первый экран ушел из вида
      if ('IntersectionObserver' in window) {
        new IntersectionObserver(([e]) => {
          if (e.isIntersecting && !userPaused) start();
          else if (!e.isIntersecting && !video.paused) video.pause();
        }, { threshold: 0.15 }).observe(heroVideoSection);
      } else {
        start();
      }
    }

    // Ролик со звуком в окне; без поддержки <dialog> ссылка просто откроет VK Видео
    const dialog = $('[data-video-dialog]', heroVideoSection);
    const openLink = $('a[href*="vkvideo.ru"]', heroVideoSection);
    if (dialog && openLink && typeof dialog.showModal === 'function') {
      const frame = $('[data-video-frame]', dialog);
      openLink.setAttribute('aria-haspopup', 'dialog');
      openLink.addEventListener('click', (e) => {
        e.preventDefault();
        frame.innerHTML = '<iframe src="https://vkvideo.ru/video_ext.php?oid=-197327735&id=456239272&hd=2&autoplay=1" title="Видео о сети Bambika-Club" allow="autoplay; encrypted-media; fullscreen; picture-in-picture; screen-wake-lock" allowfullscreen></iframe>';
        if (video && !video.paused) video.pause();
        dialog.showModal();
      });
      $('[data-video-close]', dialog).addEventListener('click', () => dialog.close());
      dialog.addEventListener('click', (e) => { if (e.target === dialog) dialog.close(); });
      dialog.addEventListener('close', () => {
        frame.innerHTML = '';
        if (autoplayAllowed && !userPaused) start();
        openLink.focus();
      });
    }
  }

  /* ---------- География сети: поиск по городу в таблице .geo-table (без JS видна вся таблица) ---------- */
  $$('.geo-table').forEach((wrap, n) => {
    const rows = $$('tbody tr', wrap);
    if (!rows.length) return;
    const id = 'geo-search-' + n;
    const box = document.createElement('div');
    box.className = 'geo-search';
    box.setAttribute('role', 'search');
    box.innerHTML = '<label class="geo-search__label" for="' + id + '">Поиск по городу</label>'
      + '<input class="geo-search__input" id="' + id + '" type="search" placeholder="Начните вводить название" autocomplete="off">'
      + '<p class="geo-search__count" aria-live="polite"></p>';
    wrap.parentNode.insertBefore(box, wrap);
    const empty = document.createElement('p');
    empty.className = 'geo-empty';
    empty.hidden = true;
    empty.textContent = 'Такого города пока нет в списке.';
    wrap.parentNode.insertBefore(empty, wrap.nextSibling);
    const input = $('input', box);
    const count = $('.geo-search__count', box);
    const norm = (s) => s.toLowerCase().replace(/ё/g, 'е').replace(/[\s -]+/g, ' ').trim();
    const texts = rows.map((tr) => norm(tr.textContent));
    input.addEventListener('input', () => {
      const q = norm(input.value);
      let shown = 0;
      rows.forEach((tr, i) => {
        const hit = !q || texts[i].includes(q);
        tr.hidden = !hit;
        if (hit) shown += 1;
      });
      wrap.hidden = shown === 0;
      empty.hidden = shown !== 0;
      count.textContent = q && shown ? 'Найдено строк: ' + shown : '';
    });
  });

  /* ---------- Мобильная кнопка заявки ---------- */
  const sticky = $('[data-sticky-cta]');
  const hero = $('.hero, .page-hero');
  const lead = $('#lead');
  if (sticky && hero && lead && 'IntersectionObserver' in window) {
    const state = { heroVisible: true, leadVisible: false };
    const link = $('a', sticky);
    const update = () => {
      const show = !state.heroVisible && !state.leadVisible;
      sticky.classList.toggle('is-visible', show);
      sticky.setAttribute('aria-hidden', String(!show));
      link.tabIndex = show ? 0 : -1;
    };
    new IntersectionObserver(([e]) => { state.heroVisible = e.isIntersecting; update(); }).observe(hero);
    new IntersectionObserver(([e]) => { state.leadVisible = e.isIntersecting; update(); }).observe(lead);
  }
  /* Юридические страницы: текущий документ в списке «Документы сайта». */
  document.querySelectorAll('.legal-docs__list a').forEach((a) => {
    if (a.pathname.replace(/\/+$/, '') === location.pathname.replace(/\/+$/, '')) a.setAttribute('aria-current', 'page');
  });
})();
