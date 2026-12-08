<?php
/**
 * Title: Помещение — первый экран «Лента фото»
 * Slug: bambika/pomeshchenie-hero
 * Categories: bambika-franchise
 * Description: Вариант «Лента»: заголовок по центру (H1 с предметом страницы, ТЗ SEO+GEO 4.2), подзаголовок прототипа, кнопки и наклонная лента фото помещений сети с золотой карточкой «Подбор объекта». Для тематических страниц.
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","className":"page-hero page-hero--strip"} -->
<section class="wp-block-group page-hero page-hero--strip"><!-- wp:group {"className":"wrap hero__text page-hero__center"} -->
<div class="wp-block-group wrap hero__text page-hero__center"><!-- wp:bambika/breadcrumbs /-->

<!-- wp:heading {"level":1,"className":"page-hero__title page-hero__title--long"} -->
<h1 class="wp-block-heading page-hero__title page-hero__title--long">Помещение под частный детский сад <mark class="hl">по&nbsp;франшизе</mark></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"page-hero__lead"} -->
<p class="page-hero__lead">Оцените помещение до&nbsp;затрат на&nbsp;ремонт. Есть объект или только начинаете поиск? Поможем сформировать критерии и&nbsp;обсудить ограничения под выбранный формат.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"hero__actions"} -->
<div class="wp-block-buttons hero__actions"><!-- wp:button {"className":"is-style-purple is-large"} -->
<div class="wp-block-button is-style-purple is-large"><a class="wp-block-button__link wp-element-button" href="#lead">Обсудить мое помещение</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-arrow"} -->
<div class="wp-block-button is-style-arrow"><a class="wp-block-button__link wp-element-button" href="#criteria">Посмотреть критерии оценки</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"page-hero__strip"} -->
<div class="wp-block-group page-hero__strip"><?php echo bambika_image_block( 'sad-vhod.jpg', 'Входная зона сада Bambika-Club: стеклянные двери с улицы, банкетка и фиолетовая дверь в группы', 'page-hero__shot' ); ?>

<?php echo bambika_image_block( 'sad-igrovaya.jpg', 'Игровая комната сада', 'page-hero__shot' ); ?>

<!-- wp:paragraph {"className":"page-hero__chip"} -->
<p class="page-hero__chip">Подбор объекта: находим в&nbsp;100% проектов</p>
<!-- /wp:paragraph -->

<?php echo bambika_image_block( 'sad-pered-otkrytiem.jpg', 'Групповая комната сада Bambika-Club перед открытием: кровати-домики, столы для занятий, разноцветный ковер и воздушные шары', 'page-hero__shot' ); ?>

<?php echo bambika_image_block( 'sad-den-otkrytiya.jpg', 'Светлая групповая комната с круглыми столами и деревянными стульчиками, накрытыми к празднику', 'page-hero__shot' ); ?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
