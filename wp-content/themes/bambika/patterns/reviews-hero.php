<?php
/**
 * Title: Отзывы — первый экран «Короткий ответ» с видео-отзывом
 * Slug: bambika/reviews-hero
 * Categories: bambika-about
 * Description: Вариант «Короткий ответ» (эскиз 6) с модификатором reviews-hero: сиреневый экран, крошки, H1 с основным запросом, подзаголовок прототипа, капсулы-переходы; справа белая карточка с кадром видео-отзыва из Москвы (кнопка воспроизведения — CSS), метка, название ролика, дата и ссылка на Rutube.
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","className":"page-hero page-hero--answer reviews-hero"} -->
<section class="wp-block-group page-hero page-hero--answer reviews-hero"><!-- wp:group {"className":"wrap hero__grid page-hero__grid"} -->
<div class="wp-block-group wrap hero__grid page-hero__grid"><!-- wp:group {"className":"hero__text"} -->
<div class="wp-block-group hero__text"><!-- wp:bambika/breadcrumbs /-->

<!-- wp:heading {"level":1,"className":"page-hero__title page-hero__title--long"} -->
<h1 class="wp-block-heading page-hero__title page-hero__title--long">Отзывы о&nbsp;<span class="nowrap">Bambika-Club</span>: <mark class="hl">партнеры о&nbsp;работе с&nbsp;сетью</mark></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"page-hero__lead"} -->
<p class="page-hero__lead">Что партнеры говорят о&nbsp;работе с&nbsp;сетью: видео-отзывы владельцев садов Bambika-Club. Посмотрите, о&nbsp;каком этапе рассказывает владелец&nbsp;— открытии сада, работе после запуска или сопровождении.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"page-hero__chips"} -->
<ul class="wp-block-list page-hero__chips"><!-- wp:list-item -->
<li><a href="#stages">Смотреть опыт запуска</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#list">Все видео-отзывы</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo bambika_url( '/about/cases/' ); ?>">Сопоставить с&nbsp;кейсами</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#lead">Обсудить сотрудничество</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"hero__media page-hero__answer"} -->
<div class="wp-block-group hero__media page-hero__answer"><?php echo bambika_image_block( 'otzyv-moskva.jpg', 'Кадр видео-отзыва: партнер сети Bambika-Club из Москвы рассказывает об открытии сада за столом в офисе', 'page-hero__answer-photo reviews-hero__frame' ); ?>

<!-- wp:group {"className":"page-hero__answer-body"} -->
<div class="wp-block-group page-hero__answer-body"><!-- wp:paragraph {"className":"page-hero__answer-tag"} -->
<p class="page-hero__answer-tag">Видео-отзыв · Rutube</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>«Отзыв франшиза Bambika-Club. Открытие в&nbsp;Москве»&nbsp;— партнер рассказывает о&nbsp;запуске своего сада. Опубликован 15.06.2026, 3:55.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-arrow-link"} -->
<p class="is-style-arrow-link"><a href="https://rutube.ru/video/9e1f126c4142651886d5f319d4ac9e6b/" target="_blank" rel="noreferrer noopener">Смотреть на&nbsp;Rutube<span class="visually-hidden"> (откроется в&nbsp;новой вкладке)</span></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
