<?php
/**
 * Title: История — первый экран «Коллаж»
 * Slug: bambika/history-hero
 * Categories: bambika-about
 * Description: Вариант «Коллаж» для тематической страницы: розовый экран, H1 «Bambini-Club → Bambika-Club: история франшизы» (основной запрос «bambini club франшиза»), подзаголовок прототипа, кнопки и три фото: день открытия, сад в Новосибирске, слет партнеров.
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","className":"page-hero page-hero--collage"} -->
<section class="wp-block-group page-hero page-hero--collage"><!-- wp:group {"className":"wrap hero__grid page-hero__grid"} -->
<div class="wp-block-group wrap hero__grid page-hero__grid"><!-- wp:group {"className":"hero__text"} -->
<div class="wp-block-group hero__text"><!-- wp:bambika/breadcrumbs /-->

<!-- wp:heading {"level":1,"className":"page-hero__title page-hero__title--long"} -->
<h1 class="wp-block-heading page-hero__title page-hero__title--long"><span class="nowrap">Bambini-Club</span> → <span class="nowrap">Bambika-Club:</span> <mark class="hl">история франшизы</mark></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"page-hero__lead"} -->
<p class="page-hero__lead">Как менялся бренд и&nbsp;что осталось в&nbsp;основе работы сети. Если вы встречали франшизу Bambini-Club в&nbsp;каталогах или отзывах, здесь&nbsp;— как она связана с&nbsp;Bambika-Club.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"hero__actions"} -->
<div class="wp-block-buttons hero__actions"><!-- wp:button {"className":"is-style-purple is-large"} -->
<div class="wp-block-button is-style-purple is-large"><a class="wp-block-button__link wp-element-button" href="<?php echo bambika_url( '/about/cases/' ); ?>">Узнать истории партнеров</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-arrow"} -->
<div class="wp-block-button is-style-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo bambika_url( '/franchise/conditions/' ); ?>">Открыть условия</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"hero__media page-hero__collage"} -->
<div class="wp-block-group hero__media page-hero__collage"><?php echo bambika_image_block( 'sad-den-otkrytiya.jpg', 'Сад сети в день открытия', 'page-hero__shot page-hero__shot--main' ); ?>

<?php echo bambika_image_block( 'case-novosibirsk.jpg', 'Сад сети в Новосибирске', 'page-hero__shot page-hero__shot--round' ); ?>

<?php echo bambika_image_block( 'zhizn-slet.jpg', 'Партнеры сети Bambika-Club с дипломами на слете в зале с панорамными окнами', 'page-hero__shot page-hero__shot--side' ); ?>

<!-- wp:paragraph {"className":"page-hero__note"} -->
<p class="page-hero__note">Новосибирск&nbsp;— родной город сети, здесь открылись первые сады</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
