<?php
/**
 * Title: Франшиза — первый экран «Фото во весь экран»
 * Slug: bambika/franshiza-hero
 * Categories: bambika-franchise
 * Description: Вариант «Обложка» (эскиз 1): фото сада во весь экран, слева снизу кремовая карточка с крошками, H1, лидом и кнопками, справа снизу белая подпись к фото. Для главных разделов.
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","className":"page-hero page-hero--cover"} -->
<section class="wp-block-group page-hero page-hero--cover"><?php echo bambika_image_block( 'sad-den-otkrytiya.jpg', 'Светлая групповая комната с круглыми столами и деревянными стульчиками, накрытыми к празднику', 'page-hero__cover' ); ?>

<!-- wp:group {"className":"wrap page-hero__inner"} -->
<div class="wp-block-group wrap page-hero__inner"><!-- wp:group {"className":"hero__text page-hero__card"} -->
<div class="wp-block-group hero__text page-hero__card"><!-- wp:bambika/breadcrumbs /-->

<!-- wp:heading {"level":1,"className":"page-hero__title"} -->
<h1 class="wp-block-heading page-hero__title">Франшиза детского сада Bambika-Club: <mark class="hl">условия, инвестиции, поддержка</mark></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"page-hero__lead"} -->
<p class="page-hero__lead">Прежде чем купить франшизу детского сада, проверьте, подходит ли&nbsp;она вам: сопоставьте бюджет, задачи владельца и&nbsp;поддержку команды. Условия можно изучить до&nbsp;обращения.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"hero__actions"} -->
<div class="wp-block-buttons hero__actions"><!-- wp:button {"className":"is-style-purple is-large"} -->
<div class="wp-block-button is-style-purple is-large"><a class="wp-block-button__link wp-element-button" href="#lead">Получить презентацию</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-arrow"} -->
<div class="wp-block-button is-style-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo bambika_url( '/franchise/investments/' ); ?>">Сначала посмотреть экономику</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"page-hero__photo-tag"} -->
<p class="page-hero__photo-tag">Сад сети в&nbsp;день открытия</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
