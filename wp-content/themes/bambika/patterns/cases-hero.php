<?php
/**
 * Title: Кейсы — первый экран «Коллаж»
 * Slug: bambika/cases-hero
 * Categories: bambika-about
 * Description: Вариант «Коллаж»: H1 «Кейсы партнеров Bambika-Club: опыт открытия садов», подзаголовок прототипа «Сравните свой проект с опытом партнеров», кнопки «Обсудить похожий проект» (#lead) и «Посмотреть экономику». Три фото открытия сада сети в Кемерове (октябрь 2023, фотоархив заказчика) и подпись.
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","className":"page-hero page-hero--collage"} -->
<section class="wp-block-group page-hero page-hero--collage"><!-- wp:group {"className":"wrap hero__grid page-hero__grid"} -->
<div class="wp-block-group wrap hero__grid page-hero__grid"><!-- wp:group {"className":"hero__text"} -->
<div class="wp-block-group hero__text"><!-- wp:bambika/breadcrumbs /-->

<!-- wp:heading {"level":1,"className":"page-hero__title page-hero__title--long"} -->
<h1 class="wp-block-heading page-hero__title page-hero__title--long">Кейсы партнеров <span class="nowrap">Bambika-Club:</span> <mark class="hl">опыт открытия садов</mark></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"page-hero__lead"} -->
<p class="page-hero__lead">Сравните свой проект с&nbsp;опытом партнеров. У&nbsp;каждого запуска свои исходные условия: посмотрите, с&nbsp;чем пришел владелец, что сделали вместе с&nbsp;сетью и&nbsp;какой результат получили.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"hero__actions"} -->
<div class="wp-block-buttons hero__actions"><!-- wp:button {"className":"is-style-purple is-large"} -->
<div class="wp-block-button is-style-purple is-large"><a class="wp-block-button__link wp-element-button" href="#lead">Обсудить похожий проект</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-arrow"} -->
<div class="wp-block-button is-style-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo bambika_url( '/franchise/investments/' ); ?>">Посмотреть экономику</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"hero__media page-hero__collage"} -->
<div class="wp-block-group hero__media page-hero__collage"><?php echo bambika_image_block( 'kemerovo-otkrytie.jpg', 'Две участницы открытия сада Bambika-Club в Кемерове у синтезатора и воздушных шаров', 'page-hero__shot page-hero__shot--main' ); ?>

<?php echo bambika_image_block( 'kemerovo-garderob.jpg', 'Раздевалка сада сети в Кемерове: шкафчики и логотип Bambika-Club на стене', 'page-hero__shot page-hero__shot--round cases-hero__round' ); ?>

<?php echo bambika_image_block( 'kemerovo-lenta.jpg', 'Перерезание ленты у входа в сад сети в Кемерове под аркой из шаров', 'page-hero__shot page-hero__shot--side' ); ?>

<!-- wp:paragraph {"className":"page-hero__note"} -->
<p class="page-hero__note">Открытие сада сети в&nbsp;Кемерове, октябрь 2023&nbsp;года</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
