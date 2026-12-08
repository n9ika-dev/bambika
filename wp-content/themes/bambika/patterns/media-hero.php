<?php
/**
 * Title: СМИ — первый экран «Коллаж»
 * Slug: bambika/media-hero
 * Categories: bambika-about
 * Description: Вариант «Коллаж» (соседние «Отзывы» — «Короткий ответ»): H1 прототипа «Интервью и публикации о Bambika-Club», подзаголовок прототипа, кнопки «Изучить франшизу» и «Познакомиться с основателем». Портрет Дарьи Сергеевой (фотоархив заказчика, съемка команды), вход в сад и команда сети; на карточке — короткая цитата основательницы из интервью «Делового квартала» (15.05.2019).
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","className":"page-hero page-hero--collage media-hero"} -->
<section class="wp-block-group page-hero page-hero--collage media-hero"><!-- wp:group {"className":"wrap hero__grid page-hero__grid"} -->
<div class="wp-block-group wrap hero__grid page-hero__grid"><!-- wp:group {"className":"hero__text"} -->
<div class="wp-block-group hero__text"><!-- wp:bambika/breadcrumbs /-->

<!-- wp:heading {"level":1,"className":"page-hero__title page-hero__title--long"} -->
<h1 class="wp-block-heading page-hero__title page-hero__title--long"><mark class="hl">Интервью и&nbsp;публикации</mark> о&nbsp;<span class="nowrap">Bambika-Club</span></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"page-hero__lead"} -->
<p class="page-hero__lead">Откройте оригинальные материалы о&nbsp;бренде, основателе и&nbsp;работе сети. У&nbsp;каждого материала&nbsp;— издание, дата, заголовок и&nbsp;ссылка на&nbsp;первоисточник, чтобы вы проверили, что пишут СМИ о&nbsp;франшизе детских садов, без пересказа.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"hero__actions"} -->
<div class="wp-block-buttons hero__actions"><!-- wp:button {"className":"is-style-purple is-large"} -->
<div class="wp-block-button is-style-purple is-large"><a class="wp-block-button__link wp-element-button" href="<?php echo bambika_url( '/franchise/' ); ?>">Изучить франшизу</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-arrow"} -->
<div class="wp-block-button is-style-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo bambika_url( '/about/founder/' ); ?>">Познакомиться с&nbsp;основателем</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"hero__media page-hero__collage"} -->
<div class="wp-block-group hero__media page-hero__collage"><?php echo bambika_image_block( 'smi-darya.jpg', 'Основательница сети Bambika-Club Дарья Сергеева в черном костюме со скрещенными руками', 'page-hero__shot page-hero__shot--main media-hero__portrait' ); ?>

<?php echo bambika_image_block( 'sad-vhod.jpg', 'Входная зона сада Bambika-Club: стеклянные двери с улицы, банкетка и фиолетовая дверь в группы', 'page-hero__shot page-hero__shot--round' ); ?>

<?php echo bambika_image_block( 'komanda.jpg', 'Команда управляющей компании Bambika-Club', 'page-hero__shot page-hero__shot--side' ); ?>

<!-- wp:paragraph {"className":"page-hero__note media-hero__quote"} -->
<p class="page-hero__note media-hero__quote">Мой первый детский сад&nbsp;— это жилое арендованное помещение в&nbsp;140&nbsp;кв.&nbsp;м <span class="media-hero__who">Дарья Сергеева, «Деловой квартал», 15.05.2019</span></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
