/* Bambika-Club — панель «SEO и GEO» в редакторе страниц и записей.
   Поля мета-тегов + самопроверка по ТЗ «SEO + GEO-требования к страницам и контенту bambika-fr.ru»
   (разделы 3.2, 5.1–5.4, 6) и скилам bambika-04-editing / bambika-05-markup. Без сборки. */
(function (wp) {
  if (!wp || !wp.plugins || !wp.editor) return;
  var el = wp.element.createElement;
  var Fragment = wp.element.Fragment;
  var useSelect = wp.data.useSelect;
  var useDispatch = wp.data.useDispatch;
  var C = wp.components;
  var Panel = wp.editor.PluginDocumentSettingPanel;
  var cfg = window.BAMBIKA_SEO || { stopWords: [], brand: 'Bambika-Club' };

  var STATUSES = [
    { label: '— не задан —', value: '' },
    { label: 'Готово', value: 'ready' },
    { label: 'На доработке', value: 'rework' },
    { label: 'Заблокировано (нет данных клиента)', value: 'blocked' },
  ];

  function strip(html) {
    // DOMParser не выполняет обработчики (onerror и т. п.), в отличие от innerHTML у созданного элемента.
    var d = new DOMParser().parseFromString(html || '', 'text/html');
    return ((d.body && d.body.textContent) || '').replace(/\s+/g, ' ').trim();
  }

  /* Все блоки рекурсивно. */
  function flat(blocks, out) {
    out = out || [];
    (blocks || []).forEach(function (b) {
      out.push(b);
      flat(b.innerBlocks, out);
    });
    return out;
  }

  /* Слова запроса (от 4 букв) по основе из первых 5 букв — запрос в естественной словоформе. */
  function hasQuery(text, query) {
    if (!query) return null;
    var t = (text || '').toLowerCase().replace(/ё/g, 'е');
    var words = query.toLowerCase().replace(/ё/g, 'е').split(/[^a-zа-я0-9-]+/i).filter(function (w) { return w.length >= 4; });
    if (!words.length) return null;
    return words.every(function (w) { return t.indexOf(w.slice(0, 5)) !== -1; });
  }

  function Check(props) {
    var color = props.ok === true ? '#1e7b34' : props.ok === false ? '#b32d2e' : '#8a6d00';
    var mark = props.ok === true ? '✓' : props.ok === false ? '✕' : '!';
    return el('li', { style: { display: 'flex', gap: '8px', margin: '0 0 6px', lineHeight: 1.4 } },
      el('span', { style: { color: color, fontWeight: 700, width: '12px', flex: 'none' } }, mark),
      el('span', null, props.children)
    );
  }

  function SeoPanel() {
    var data = useSelect(function (select) {
      var ed = select('core/editor');
      var blocks = select('core/block-editor').getBlocks();
      return {
        type: ed.getCurrentPostType(),
        meta: ed.getEditedPostAttribute('meta') || {},
        title: ed.getEditedPostAttribute('title') || '',
        slug: ed.getEditedPostAttribute('slug') || '',
        link: ed.getPermalink ? ed.getPermalink() : '',
        blocks: flat(blocks),
        html: wp.blocks.serialize(blocks),
      };
    }, []);
    var editPost = useDispatch('core/editor').editPost;
    if (!data.type || ['page', 'post'].indexOf(data.type) === -1) return null;

    var meta = data.meta;
    var set = function (key) {
      return function (value) {
        var m = {};
        m[key] = value;
        editPost({ meta: m });
      };
    };

    var siteName = cfg.brand;
    var title = meta.bambika_seo_title || '';
    var effectiveTitle = title || (data.title + ' | ' + siteName);
    var desc = meta.bambika_seo_description || '';
    var query = meta.bambika_seo_keyword || '';
    var text = strip(data.html);
    var lower = text.toLowerCase();

    var h1 = data.blocks.filter(function (b) { return b.name === 'core/heading' && b.attributes.level === 1; });
    if (data.type === 'post') h1 = [{ attributes: { content: data.title } }]; // H1 записи выводит шаблон
    var h1Text = h1.length ? strip(h1[0].attributes.content) : '';
    var h2 = data.blocks.filter(function (b) { return b.name === 'core/heading' && (b.attributes.level || 2) === 2; });
    var h2Questions = h2.filter(function (b) { return /\?\s*$/.test(strip(b.attributes.content)); }).length;
    var faq = data.blocks.filter(function (b) { return b.name === 'core/details' && /is-style-faq/.test(b.attributes.className || ''); }).length;
    var tables = data.blocks.filter(function (b) { return b.name === 'core/table' || b.name === 'core/list'; }).length;
    var firstPara = data.blocks.filter(function (b) { return b.name === 'core/paragraph' && strip(b.attributes.content).length > 60; })[0];
    var firstText = firstPara ? strip(firstPara.attributes.content) : '';
    var images = data.blocks.filter(function (b) { return b.name === 'core/image'; });
    var noAlt = images.filter(function (b) { return !b.attributes.alt && !/is-decor/.test(b.attributes.className || ''); }).length;
    var stop = (cfg.stopWords || []).filter(function (w) { return lower.indexOf(w) !== -1; });
    var gaps = (text.match(/\[ЗАПРОСИТЬ[^\]]*\]/g) || []).length + (text.match(/\[(Сумма|Значение|Диапазон|Ставка[^\]]*|Взнос[^\]]*)\]/g) || []).length;
    var yo = /ё/i.test(text + effectiveTitle + desc);
    var brandWrong = /bambika(?!-club)|BAMBIKA-CLUB|Bambika Club/.test(text.replace(/Bambika-Club/g, ''));
    var latinSlug = /^[a-z0-9-]*$/.test(data.slug);

    return el(Panel, { name: 'bambika-seo', title: 'SEO и GEO', className: 'bambika-seo-panel', initialOpen: true },
      el(C.TextControl, {
        label: 'Title (' + effectiveTitle.length + ' / 50–65 знаков)',
        help: title ? 'Основной запрос ближе к началу, бренд в конце.' : 'Пусто — «' + effectiveTitle + '».',
        value: title,
        onChange: set('bambika_seo_title'),
        __nextHasNoMarginBottom: true,
      }),
      el('div', { style: { height: '12px' } }),
      el(C.TextareaControl, {
        label: 'Description (' + desc.length + ' / 120–170 знаков)',
        help: 'Польза и конкретика страницы, без неподтвержденных цифр.',
        value: desc,
        rows: 4,
        onChange: set('bambika_seo_description'),
        __nextHasNoMarginBottom: true,
      }),
      el('div', { style: { height: '12px' } }),
      el(C.TextControl, {
        label: 'Основной запрос (из семантического ядра)',
        value: query,
        onChange: set('bambika_seo_keyword'),
        __nextHasNoMarginBottom: true,
      }),
      el('div', { style: { height: '12px' } }),
      el(C.TextareaControl, {
        label: 'GEO-промпт страницы',
        help: 'Вопрос, на который первый абзац и FAQ должны отвечать прямо.',
        value: meta.bambika_geo_prompt || '',
        rows: 2,
        onChange: set('bambika_geo_prompt'),
        __nextHasNoMarginBottom: true,
      }),
      el('div', { style: { height: '12px' } }),
      el(C.SelectControl, {
        label: 'Статус страницы',
        value: meta.bambika_seo_status || '',
        options: STATUSES,
        onChange: set('bambika_seo_status'),
        __nextHasNoMarginBottom: true,
      }),
      el('div', { style: { height: '12px' } }),
      el(C.ToggleControl, {
        label: 'Закрыть от индексации (noindex, не в sitemap)',
        checked: !!meta.bambika_seo_noindex,
        onChange: set('bambika_seo_noindex'),
        __nextHasNoMarginBottom: true,
      }),
      el('div', { style: { height: '12px' } }),
      el(C.TextControl, {
        label: 'Canonical (пусто — адрес самой страницы)',
        value: meta.bambika_seo_canonical || '',
        onChange: set('bambika_seo_canonical'),
        __nextHasNoMarginBottom: true,
      }),
      el('div', { style: { height: '12px' } }),
      el(C.TextControl, {
        label: 'ID изображения для соцсетей (пусто — миниатюра или первое фото)',
        type: 'number',
        value: meta.bambika_og_image || '',
        onChange: function (v) { set('bambika_og_image')(parseInt(v, 10) || 0); },
        __nextHasNoMarginBottom: true,
      }),

      el('p', { style: { margin: '20px 0 8px', fontWeight: 600 } }, 'Самопроверка по ТЗ'),
      el('ul', { style: { margin: 0, padding: 0, listStyle: 'none', fontSize: '12px' } },
        el(Check, { ok: effectiveTitle.length >= 50 && effectiveTitle.length <= 65 ? true : null }, 'Title 50–65 знаков'),
        el(Check, { ok: desc.length >= 120 && desc.length <= 170 ? true : desc ? null : false }, 'Description 120–170 знаков'),
        el(Check, { ok: data.type === 'post' || h1.length === 1 }, 'Один H1 на странице' + (data.type === 'page' ? ' (сейчас: ' + h1.length + ')' : '')),
        el(Check, { ok: !h1Text || h1Text.toLowerCase() !== effectiveTitle.toLowerCase() }, 'H1 не совпадает дословно с Title'),
        query ? el(Check, { ok: hasQuery(effectiveTitle, query) }, 'Основной запрос в Title') : null,
        query ? el(Check, { ok: hasQuery(h1Text, query) }, 'Основной запрос в H1') : null,
        query ? el(Check, { ok: hasQuery(firstText, query) }, 'Основной запрос в первом абзаце') : el(Check, { ok: null }, 'Укажите основной запрос для проверки'),
        el(Check, { ok: !h2.length ? null : h2Questions >= Math.ceil(h2.length / 2) }, 'H2 сформулированы вопросами (' + h2Questions + ' из ' + h2.length + ')'),
        // Страница «FAQ по франшизе» (ТЗ 4.2): 10–15 вопросов в группах; остальные страницы (ТЗ 4.1): 3–5.
        (function () {
          var faqPage = /\/franchise\/faq\/?$/.test(data.link || '');
          var min = faqPage ? 10 : 3, max = faqPage ? 15 : 5;
          return el(Check, { ok: faq >= min && faq <= max ? true : faq ? null : false }, 'FAQ ' + min + '–' + max + ' вопросов (сейчас: ' + faq + ') — разметка FAQPage автоматически');
        })(),
        el(Check, { ok: tables > 0 ? true : null }, 'Есть таблица или список'),
        el(Check, { ok: !yo }, 'Нет буквы «ё»'),
        el(Check, { ok: !brandWrong }, 'Бренд везде «' + cfg.brand + '»'),
        el(Check, { ok: !stop.length }, stop.length ? 'Стоп-слова: ' + stop.join(', ') : 'Нет стоп-слов и шаблонных фраз'),
        el(Check, { ok: !noAlt }, noAlt ? 'Изображения без alt: ' + noAlt : 'У изображений есть alt'),
        el(Check, { ok: gaps ? false : true }, gaps ? 'Пробелы данных: ' + gaps + ' — страница со скобками не публикуется' : 'Нет незаполненных данных'),
        el(Check, { ok: latinSlug }, 'URL латиницей'),
        el(Check, { ok: null }, 'Text.ru: не проверено (заспамленность ≤ 60%, водность ≤ 15%, уникальность ≥ 90%)')
      )
    );
  }

  wp.plugins.registerPlugin('bambika-seo', { render: SeoPanel, icon: 'search' });
})(window.wp);
