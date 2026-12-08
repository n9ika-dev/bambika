<?php
/**
 * Title: Сотрудники — первый экран «Коллаж»
 * Slug: bambika/personal-hero
 * Categories: bambika-franchise
 * Description: Вариант «Коллаж» (эскиз 3): розовый экран, H1 «Подбор и обучение сотрудников частного детского сада» (ТЗ SEO+GEO 4.2), подзаголовок прототипа, кнопки и коллаж из трех фото занятий с карточкой об обучении сотрудников. Для тематических страниц.
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","className":"page-hero page-hero--collage"} -->
<section class="wp-block-group page-hero page-hero--collage"><!-- wp:group {"className":"wrap hero__grid page-hero__grid"} -->
<div class="wp-block-group wrap hero__grid page-hero__grid"><!-- wp:group {"className":"hero__text"} -->
<div class="wp-block-group hero__text"><!-- wp:bambika/breadcrumbs /-->

<!-- wp:heading {"level":1,"className":"page-hero__title page-hero__title--long"} -->
<h1 class="wp-block-heading page-hero__title page-hero__title--long">Подбор и&nbsp;обучение сотрудников <mark class="hl">частного детского сада</mark></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"page-hero__lead"} -->
<p class="page-hero__lead">Соберите команду, которая готова к&nbsp;работе с&nbsp;детьми. Поиск сотрудника&nbsp;— только начало. Важны отбор, обучение и&nbsp;понятный ввод в&nbsp;ежедневные процессы сада.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"hero__actions"} -->
<div class="wp-block-buttons hero__actions"><!-- wp:button {"className":"is-style-purple is-large"} -->
<div class="wp-block-button is-style-purple is-large"><a class="wp-block-button__link wp-element-button" href="#lead">Обсудить команду сада</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-arrow"} -->
<div class="wp-block-button is-style-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo bambika_url( '/franchise/support/' ); ?>">Изучить всю поддержку</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"hero__media page-hero__collage"} -->
<div class="wp-block-group hero__media page-hero__collage"><?php echo bambika_image_block( 'vospitatel-gruppa.jpg', 'Воспитатель сада Bambika-Club на занятии с группой: дети раскладывают карточки и краски за общим столом', 'page-hero__shot page-hero__shot--main' ); ?>

<?php echo bambika_image_block( 'sad-zanyatiya.jpg', 'Дети рисуют за общим столом на занятии', 'page-hero__shot page-hero__shot--round' ); ?>

<?php echo bambika_image_block( 'hero-zanyatie.jpg', 'Воспитатель и дети на занятии в саду Bambika-Club', 'page-hero__shot page-hero__shot--side' ); ?>

<!-- wp:paragraph {"className":"page-hero__note"} -->
<p class="page-hero__note">Сотрудники учатся на&nbsp;обучающей платформе сети до&nbsp;открытия сада</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
