<?php
/**
 * Title: О бренде — первый экран «Цифры»
 * Slug: bambika/about-hero
 * Categories: bambika-about
 * Description: Вариант «Цифры» для раздела первого уровня: фиолетовый экран, H1 с брендом, две карточки с цифрами сети (220+ садов, 66 городов) и фото команды под ними.
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","className":"page-hero page-hero--dark"} -->
<section class="wp-block-group page-hero page-hero--dark"><!-- wp:group {"className":"wrap hero__grid page-hero__grid"} -->
<div class="wp-block-group wrap hero__grid page-hero__grid"><!-- wp:group {"className":"hero__text"} -->
<div class="wp-block-group hero__text"><!-- wp:bambika/breadcrumbs /-->

<!-- wp:heading {"level":1,"className":"page-hero__title"} -->
<h1 class="wp-block-heading page-hero__title">Bambika-Club&nbsp;— <mark class="hl">сеть частных детских садов</mark></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"page-hero__lead"} -->
<p class="page-hero__lead">Познакомьтесь с&nbsp;людьми и&nbsp;садами Bambika-Club. История бренда, основатель и&nbsp;опыт партнеров помогут понять, кто будет рядом с&nbsp;вами после покупки франшизы.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"hero__actions"} -->
<div class="wp-block-buttons hero__actions"><!-- wp:button {"className":"is-style-gold is-large"} -->
<div class="wp-block-button is-style-gold is-large"><a class="wp-block-button__link wp-element-button" href="<?php echo bambika_url( '/about/cases/' ); ?>">Посмотреть истории партнеров</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-arrow"} -->
<div class="wp-block-button is-style-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo bambika_url( '/franchise/' ); ?>">Изучить франшизу</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"hero__media page-hero__facts"} -->
<div class="wp-block-group hero__media page-hero__facts"><!-- wp:group {"className":"page-hero__fact"} -->
<div class="wp-block-group page-hero__fact"><!-- wp:paragraph {"className":"page-hero__fact-num"} -->
<p class="page-hero__fact-num">220+ садов</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>в&nbsp;сети по&nbsp;данным на&nbsp;ноябрь 2026&nbsp;года</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"page-hero__fact"} -->
<div class="wp-block-group page-hero__fact"><!-- wp:paragraph {"className":"page-hero__fact-num"} -->
<p class="page-hero__fact-num">66 городов</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>где работают сады партнеров сети</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<?php echo bambika_image_block( 'komanda.jpg', 'Команда управляющей компании Bambika-Club', 'page-hero__fact-photo about-team-photo' ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
