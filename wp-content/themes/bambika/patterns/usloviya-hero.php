<?php
/**
 * Title: Условия — первый экран «Цифры»
 * Slug: bambika/usloviya-hero
 * Categories: bambika-franchise
 * Description: Вариант «Цифры»: фиолетовый экран, справа две карточки с цифрами и фото на всю ширину под ними (эскиз 2), золотой лепесток слева снизу. Для главных разделов.
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","className":"page-hero page-hero--dark"} -->
<section class="wp-block-group page-hero page-hero--dark"><!-- wp:group {"className":"wrap hero__grid page-hero__grid"} -->
<div class="wp-block-group wrap hero__grid page-hero__grid"><!-- wp:group {"className":"hero__text"} -->
<div class="wp-block-group hero__text"><!-- wp:bambika/breadcrumbs /-->

<!-- wp:heading {"level":1,"className":"page-hero__title"} -->
<h1 class="wp-block-heading page-hero__title">Условия <mark class="hl">франшизы Bambika-Club</mark></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"page-hero__lead"} -->
<p class="page-hero__lead">Сравните условия до&nbsp;принятия решения: сколько стоит франшиза детского сада, какие работы включены в&nbsp;пакет и&nbsp;какая роль в&nbsp;запуске остается за&nbsp;вами.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"hero__actions"} -->
<div class="wp-block-buttons hero__actions"><!-- wp:button {"className":"is-style-gold is-large"} -->
<div class="wp-block-button is-style-gold is-large"><a class="wp-block-button__link wp-element-button" href="#lead">Помочь выбрать пакет</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-arrow"} -->
<div class="wp-block-button is-style-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo bambika_url( '/franchise/investments/' ); ?>">Посмотреть состав вложений</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"hero__media page-hero__facts"} -->
<div class="wp-block-group hero__media page-hero__facts"><!-- wp:group {"className":"page-hero__fact"} -->
<div class="wp-block-group page-hero__fact"><!-- wp:paragraph {"className":"page-hero__fact-num"} -->
<p class="page-hero__fact-num">2&nbsp;пакета</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Platinum и&nbsp;Diamond, сравниваются по&nbsp;одним критериям</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"page-hero__fact"} -->
<div class="wp-block-group page-hero__fact"><!-- wp:paragraph {"className":"page-hero__fact-num"} -->
<p class="page-hero__fact-num">2&nbsp;платежа</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>разовый взнос за&nbsp;вход в&nbsp;сеть и&nbsp;регулярное роялти</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<?php echo bambika_image_block( 'sad-igrovaya.jpg', 'Игровая комната сада', 'page-hero__fact-photo' ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
