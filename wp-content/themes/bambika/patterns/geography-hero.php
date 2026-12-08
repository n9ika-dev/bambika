<?php
/**
 * Title: География — первый экран «Лента»
 * Slug: bambika/geography-hero
 * Categories: bambika-about
 * Description: Вариант «Лента»: H1 по центру (предмет страницы, ТЗ SEO+GEO 4.2), подзаголовок прототипа «Посмотрите сады в городах, близких к вашему», кнопки и лента фото сети (фасад, открытие сада в Кемерове, групповая, слет партнеров) с золотой карточкой «66 городов, более 220 садов». Фото садов по городам — заменить, когда будут выбраны снимки из фотоархива.
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","className":"page-hero page-hero--strip geo-hero"} -->
<section class="wp-block-group page-hero page-hero--strip geo-hero"><!-- wp:group {"className":"wrap hero__text page-hero__center"} -->
<div class="wp-block-group wrap hero__text page-hero__center"><!-- wp:bambika/breadcrumbs /-->

<!-- wp:heading {"level":1,"className":"page-hero__title page-hero__title--long"} -->
<h1 class="wp-block-heading page-hero__title page-hero__title--long">География сети <span class="nowrap">Bambika-Club</span>: <mark class="hl">города и&nbsp;сады</mark></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"page-hero__lead"} -->
<p class="page-hero__lead">Посмотрите сады в&nbsp;городах, близких к&nbsp;вашему: так проще найти похожий опыт. Возможность открытия в&nbsp;вашем городе команда проверяет отдельно.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"hero__actions"} -->
<div class="wp-block-buttons hero__actions"><!-- wp:button {"className":"is-style-purple is-large"} -->
<div class="wp-block-button is-style-purple is-large"><a class="wp-block-button__link wp-element-button" href="#lead">Обсудить мой город</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-arrow"} -->
<div class="wp-block-button is-style-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo bambika_url( '/about/cases/' ); ?>">Посмотреть кейсы</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"page-hero__strip"} -->
<div class="wp-block-group page-hero__strip"><?php echo bambika_image_block( 'sad-fasad.jpg', 'Фасад детского сада Bambika-Club с вывеской и воздушными шарами в день открытия', 'page-hero__shot' ); ?>

<?php echo bambika_image_block( 'zhizn-kemerovo.jpg', 'Две женщины на открытии сада Bambika-Club в Кемерове на фоне воздушных шаров', 'page-hero__shot', 'Кемерово' ); ?>

<!-- wp:paragraph {"className":"page-hero__chip"} -->
<p class="page-hero__chip">66 городов, более 220 садов</p>
<!-- /wp:paragraph -->

<?php echo bambika_image_block( 'sad-den-otkrytiya.jpg', 'Светлая групповая комната с круглыми столами и деревянными стульчиками, накрытыми к празднику', 'page-hero__shot' ); ?>

<?php echo bambika_image_block( 'zhizn-slet.jpg', 'Партнеры сети Bambika-Club с дипломами на слете в зале с панорамными окнами', 'page-hero__shot', 'Слет партнеров' ); ?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
