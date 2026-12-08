<?php
/**
 * Title: Каркас новой страницы (SEO + GEO)
 * Slug: bambika/common-page-skeleton
 * Categories: bambika-common
 * Block Types: core/post-content
 * Post Types: page
 * Description: Стартовый шаблон любой индексируемой страницы по ТЗ SEO+GEO (4.1): H1 с предметом и основным запросом → подзаголовок → прямой ответ → факты → H2-вопросы с таблицей → доказательства → FAQ → следующий шаг. Перед заполнением — паспорт страницы (скил bambika-02-passport). Title, Description и основной запрос — в панели «SEO и GEO».
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","className":"page-hero page-hero--plain"} -->
<section class="wp-block-group page-hero page-hero--plain"><!-- wp:group {"className":"wrap"} -->
<div class="wp-block-group wrap"><!-- wp:bambika/breadcrumbs /-->

<!-- wp:heading {"level":1,"className":"page-hero__title"} -->
<h1 class="wp-block-heading page-hero__title">[Предмет страницы и основной запрос] <mark class="hl">Bambika-Club</mark></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"page-hero__lead"} -->
<p class="page-hero__lead">[Подзаголовок: эмоциональная фраза и польза страницы — одно предложение]</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"hero__actions"} -->
<div class="wp-block-buttons hero__actions"><!-- wp:button {"className":"is-style-purple is-large"} -->
<div class="wp-block-button is-style-purple is-large"><a class="wp-block-button__link wp-element-button" href="#lead">[CTA по теме страницы]</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"section answer"} -->
<section class="wp-block-group section answer"><!-- wp:group {"className":"wrap"} -->
<div class="wp-block-group wrap"><!-- wp:group {"className":"answer__body"} -->
<div class="wp-block-group answer__body"><!-- wp:heading {"className":"h2"} -->
<h2 class="wp-block-heading h2">[GEO-промпт страницы в форме вопроса?]</h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"answer__text"} -->
<div class="wp-block-group answer__text"><!-- wp:paragraph -->
<p>[Прямой ответ на вопрос в первом предложении, с основным запросом. 1–2 абзаца, до 5 строк каждый, без вступлений.]</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-checks"} -->
<ul class="wp-block-list is-style-checks"><!-- wp:list-item -->
<li>[Факт 1: число, единица, период, источник] <span class="tbd">[ЗАПРОСИТЬ]</span></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>[Факт 2: число, единица, период, источник] <span class="tbd">[ЗАПРОСИТЬ]</span></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>[Факт 3: число, единица, период, источник] <span class="tbd">[ЗАПРОСИТЬ]</span></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"section"} -->
<section class="wp-block-group section"><!-- wp:group {"className":"wrap entry"} -->
<div class="wp-block-group wrap entry"><!-- wp:heading {"className":"h2"} -->
<h2 class="wp-block-heading h2">[H2 — вопрос по логике читателя: что это → сколько стоит → что делать?]</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>[Блок понятен сам по себе. Дополнительные запросы — по 1–2 раза в естественной форме.]</p>
<!-- /wp:paragraph -->

<!-- wp:table {"className":"is-style-compare"} -->
<figure class="wp-block-table is-style-compare"><table><thead><tr><th scope="col">[Критерий]</th><th scope="col">[Вариант 1]</th><th scope="col">[Вариант 2]</th></tr></thead><tbody><tr><th scope="row">[Строка]</th><td>[Значение]</td><td>[Значение]</td></tr></tbody></table><figcaption class="wp-element-caption">[Подпись: источник и дата данных]</figcaption></figure>
<!-- /wp:table -->

<!-- wp:heading {"level":3,"className":"h3"} -->
<h3 class="wp-block-heading h3">[H3 — уточнение]</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>[Текст. Ссылка на соседний раздел — обычной ссылкой с анкором, описывающим страницу назначения.]</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"h2"} -->
<h2 class="wp-block-heading h2">[Доказательства: кейс, отзыв, фото реального сада, первоисточник?]</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><span class="tbd">[ЗАПРОСИТЬ: кейс или отзыв с разрешением на публикацию]</span></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"section section--tight-top"} -->
<section class="wp-block-group section section--tight-top"><!-- wp:group {"className":"wrap faq"} -->
<div class="wp-block-group wrap faq"><!-- wp:group {"className":"faq__intro"} -->
<div class="wp-block-group faq__intro"><!-- wp:heading {"className":"h2"} -->
<h2 class="wp-block-heading h2">[Вопросы о теме страницы]</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"faq__list"} -->
<div class="wp-block-group faq__list"><!-- wp:details {"className":"is-style-faq","showContent":true} -->
<details class="wp-block-details is-style-faq" open><summary>[Вопрос 1, не раскрытый выше?]</summary><!-- wp:paragraph -->
<p>[Ответ в первом предложении. Ссылка — на свой раздел, а не на главную.]</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"is-style-faq"} -->
<details class="wp-block-details is-style-faq"><summary>[Вопрос 2?]</summary><!-- wp:paragraph -->
<p>[Ответ в первом предложении.]</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"is-style-faq"} -->
<details class="wp-block-details is-style-faq"><summary>[Вопрос 3?]</summary><!-- wp:paragraph -->
<p>[Ответ в первом предложении.]</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"lead"} -->
<section class="wp-block-group lead" id="lead"><!-- wp:group {"className":"wrap"} -->
<div class="wp-block-group wrap"><!-- wp:group {"className":"lead__panel"} -->
<div class="wp-block-group lead__panel"><!-- wp:group {"className":"lead__intro"} -->
<div class="wp-block-group lead__intro"><!-- wp:heading {"className":"h2"} -->
<h2 class="wp-block-heading h2"><span class="accent-gold">[Следующий шаг]</span> по теме страницы</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"lead__text"} -->
<p class="lead__text">[Что человек получит после заявки: финмодель, оценка помещения, выбор пакета.]</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"lead__card"} -->
<div class="wp-block-group lead__card"><!-- wp:bambika/lead-form {"source":"[metka-stranicy]"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
