<?php
/**
 * Title: Поддержка — первый экран «Короткий ответ»
 * Slug: bambika/podderzhka-hero
 * Categories: bambika-franchise
 * Description: Вариант «Короткий ответ» (эскиз 6): сиреневый экран, крошки, H1, подзаголовок, капсулы с этапами поддержки; справа крупное фото команды сети целиком, без текста (текст дублировал подзаголовок — правка заказчика). Для страниц с вопросами.
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","className":"page-hero page-hero--answer"} -->
<section class="wp-block-group page-hero page-hero--answer"><!-- wp:group {"className":"wrap hero__grid page-hero__grid"} -->
<div class="wp-block-group wrap hero__grid page-hero__grid"><!-- wp:group {"className":"hero__text"} -->
<div class="wp-block-group hero__text"><!-- wp:bambika/breadcrumbs /-->

<!-- wp:heading {"level":1,"className":"page-hero__title page-hero__title--long"} -->
<h1 class="wp-block-heading page-hero__title page-hero__title--long">Поддержка партнеров <mark class="hl">франшизы Bambika-Club</mark></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"page-hero__lead"} -->
<p class="page-hero__lead">Помощь в&nbsp;открытии детского сада от&nbsp;выбора объекта до&nbsp;ежедневной работы: понимайте, какую задачу закрывает каждый инструмент.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"page-hero__chips"} -->
<ul class="wp-block-list page-hero__chips"><!-- wp:list-item -->
<li>Подбор помещения</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Подготовка к&nbsp;открытию</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Поиск сотрудников</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Набор детей</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Работа после запуска</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#lead">Обсудить поддержку</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"hero__media page-hero__photo-only"} -->
<div class="wp-block-group hero__media page-hero__photo-only"><?php echo bambika_image_block( 'komanda.jpg', 'Команда управляющей компании Bambika-Club', 'page-hero__team-photo' ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
