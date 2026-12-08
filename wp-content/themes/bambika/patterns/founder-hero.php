<?php
/**
 * Title: Основатель — первый экран «Фото до края»
 * Slug: bambika/founder-hero
 * Categories: bambika-about
 * Description: Вариант «Фото до края» для страницы основателя: портрет Дарьи Сергеевой справа до края экрана, H1 «Дарья Сергеева, основательница сети детских садов Bambika-Club» (GEO-промпт «Кто основатель сети детских садов Bambika-Club?»), подзаголовок прототипа, кнопки, круг «2024 «Человек года»» и полоса из 4 фактов (модификатор founder-hero — без номеров).
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","className":"page-hero page-hero--edge founder-hero"} -->
<section class="wp-block-group page-hero page-hero--edge founder-hero"><?php echo bambika_image_block( 'osnovatel.jpg', 'Дарья Сергеева, основательница сети детских садов Bambika-Club, в черном костюме и белой рубашке', 'page-hero__edge-photo' ); ?>

<!-- wp:group {"className":"wrap page-hero__inner"} -->
<div class="wp-block-group wrap page-hero__inner"><!-- wp:group {"className":"hero__text"} -->
<div class="wp-block-group hero__text"><!-- wp:bambika/breadcrumbs /-->

<!-- wp:heading {"level":1,"className":"page-hero__title page-hero__title--long"} -->
<h1 class="wp-block-heading page-hero__title page-hero__title--long">Дарья Сергеева, <mark class="hl">основательница сети детских садов</mark> <span class="nowrap">Bambika-Club</span></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"page-hero__lead"} -->
<p class="page-hero__lead">Познакомьтесь с&nbsp;человеком за&nbsp;брендом и&nbsp;ее&nbsp;подходом к&nbsp;работе с&nbsp;владельцами детских садов. Здесь&nbsp;— биография, книга, интервью и&nbsp;фильм об&nbsp;основателе сети.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"hero__actions"} -->
<div class="wp-block-buttons hero__actions"><!-- wp:button {"className":"is-style-purple is-large"} -->
<div class="wp-block-button is-style-purple is-large"><a class="wp-block-button__link wp-element-button" href="<?php echo bambika_url( '/about/cases/' ); ?>">Посмотреть опыт партнеров</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-arrow"} -->
<div class="wp-block-button is-style-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo bambika_url( '/franchise/' ); ?>">Изучить франшизу</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:list {"className":"page-hero__steps"} -->
<ul class="wp-block-list page-hero__steps"><!-- wp:list-item -->
<li><strong><span class="nowrap">Bambika-Club</span></strong> основательница сети</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Franchclub</strong> бренд упаковки франшиз</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Bambika book</strong> книга об&nbsp;открытии сада</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>«Код основателя»</strong> фильм на&nbsp;Rutube</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph {"className":"page-hero__round"} -->
<p class="page-hero__round"><strong>2024</strong> «Человек года» во&nbsp;франчайзинге</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
