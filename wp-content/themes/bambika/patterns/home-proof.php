<?php
/**
 * Title: Главная — карточки доверия
 * Slug: bambika/home-proof
 * Categories: bambika-home
 * Description: Три белые карточки-ссылки, наезжающие на первый экран: цифры сети и команда.
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","className":"proof"} -->
<section class="wp-block-group proof"><!-- wp:group {"className":"wrap"} -->
<div class="wp-block-group wrap"><!-- wp:group {"className":"proof__list"} -->
<div class="wp-block-group proof__list"><!-- wp:group {"className":"proof-card"} -->
<div class="wp-block-group proof-card"><!-- wp:paragraph {"className":"proof-card__figure"} -->
<p class="proof-card__figure">220+</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"proof-card__text"} -->
<p class="proof-card__text">садов в&nbsp;66&nbsp;городах</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"proof-card__link"} -->
<p class="proof-card__link"><a href="<?php echo bambika_url( '/about/geography/' ); ?>">Посмотреть географию сети</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"proof-card"} -->
<div class="wp-block-group proof-card"><!-- wp:paragraph {"className":"proof-card__figure"} -->
<p class="proof-card__figure">200+</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"proof-card__text"} -->
<p class="proof-card__text">партнеров уже открыли сад</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"proof-card__link"} -->
<p class="proof-card__link"><a href="<?php echo bambika_url( '/about/cases/' ); ?>">Прочитать истории открытия</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"proof-card proof-card--team"} -->
<div class="wp-block-group proof-card proof-card--team"><?php echo bambika_image_block( 'osnovatel.jpg', '', 'proof-card__photo' ); ?>

<!-- wp:paragraph {"className":"proof-card__text proof-card__text--strong"} -->
<p class="proof-card__text proof-card__text--strong">Люди за брендом</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"proof-card__link"} -->
<p class="proof-card__link"><a href="<?php echo bambika_url( '/about/founder/' ); ?>">Познакомиться с командой</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
