<?php
/**
 * Title: Главная — опыт партнеров (кейсы)
 * Slug: bambika/home-cases
 * Categories: bambika-home
 * Description: Три карточки кейсов: фото с меткой города, заголовок, результат и ссылка на историю. Позже можно заменить на «Цикл запросов» по типу записи «Кейс».
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","className":"section"} -->
<section class="wp-block-group section"><!-- wp:group {"className":"wrap"} -->
<div class="wp-block-group wrap"><!-- wp:group {"className":"section-head"} -->
<div class="wp-block-group section-head"><!-- wp:heading {"className":"h2"} -->
<h2 class="wp-block-heading h2">Посмотрите <mark class="hl">опыт партнеров</mark></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-arrow-link"} -->
<p class="is-style-arrow-link"><a href="<?php echo bambika_url( '/about/cases/' ); ?>">Все кейсы</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"cases"} -->
<div class="wp-block-group cases">
<!-- wp:group {"className":"case-card"} -->
<div class="wp-block-group case-card"><?php echo bambika_image_block( 'case-novosibirsk.jpg', 'Игровой уголок с полками и игрушками у кирпичной стены', 'case-card__media', 'Сад сети · Новосибирск' ); ?>

<!-- wp:group {"className":"case-card__body"} -->
<div class="wp-block-group case-card__body"><!-- wp:heading {"level":3,"className":"h3"} -->
<h3 class="wp-block-heading h3">Новосибирск · Владимир и&nbsp;Полина</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Крупнейший сад сети в городе, выручка 450&nbsp;000+&nbsp;руб.; в&nbsp;2024 открыли второй сад.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"case-card__more"} -->
<p class="case-card__more"><a href="<?php echo bambika_url( '/about/cases/#novosibirsk' ); ?>">Открыть историю<span class="visually-hidden">: Новосибирск</span></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"case-card"} -->
<div class="wp-block-group case-card"><?php echo bambika_image_block( 'case-groznyj.jpg', 'Двухэтажный коттедж с балконами, в котором работает сад', 'case-card__media', 'Сад сети · Грозный' ); ?>

<!-- wp:group {"className":"case-card__body"} -->
<div class="wp-block-group case-card__body"><!-- wp:heading {"level":3,"className":"h3"} -->
<h3 class="wp-block-heading h3">Грозный · Рахман</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Собственный коттедж 600&nbsp;м², сейчас сад посещают 75&nbsp;детей.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"case-card__more"} -->
<p class="case-card__more"><a href="<?php echo bambika_url( '/about/cases/#groznyj' ); ?>">Открыть историю<span class="visually-hidden">: Грозный</span></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"case-card"} -->
<div class="wp-block-group case-card"><?php echo bambika_image_block( 'case-krasnodar.jpg', 'Игровая комната с росписью космической ракеты на стене', 'case-card__media', 'Сад сети · Краснодар' ); ?>

<!-- wp:group {"className":"case-card__body"} -->
<div class="wp-block-group case-card__body"><!-- wp:heading {"level":3,"className":"h3"} -->
<h3 class="wp-block-heading h3">Краснодар · Ольга</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Открыла 3&nbsp;сада Bambika-Club в&nbsp;собственной сети.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"case-card__more"} -->
<p class="case-card__more"><a href="<?php echo bambika_url( '/about/cases/#krasnodar' ); ?>">Открыть историю<span class="visually-hidden">: Краснодар</span></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
</div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
