<?php
/**
 * Title: Контакты — карта сети с цифрами
 * Slug: bambika/contacts-network
 * Categories: bambika-contacts
 * Description: Карта сети как на действующем сайте bambika-fr.ru: зеленый силуэт России с метками-сердечками Bambika (крупное — Новосибирск) и цифры сети в «каплях». Цифры — текстом (видны поисковикам и нейросетям): 220+ садов в 66 городах (Telegram-канал, 11.2026), 5 стран и 10+ лет (сайт франшизы). Список садов — только на /about/geography/ (ТЗ, правка 10.1).
 * Viewport Width: 1400
 */
$bambika_map = get_template_directory_uri() . '/assets/img/network-map.svg';
?>
<!-- wp:group {"tagName":"section","className":"section section--tight-top contacts-network"} -->
<section class="wp-block-group section section--tight-top contacts-network"><!-- wp:group {"className":"wrap"} -->
<div class="wp-block-group wrap"><!-- wp:group {"className":"section-head contacts-network__head"} -->
<div class="wp-block-group section-head contacts-network__head"><!-- wp:heading {"className":"h2"} -->
<h2 class="wp-block-heading h2">Где посмотреть <mark class="hl">сады сети</mark>?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Сады Bambika-Club работают от&nbsp;Санкт-Петербурга и&nbsp;Москвы до&nbsp;Хабаровска, а&nbsp;также в&nbsp;Казахстане и&nbsp;Кыргызстане. Спросите менеджера, есть&nbsp;ли сад сети в&nbsp;вашем городе или рядом и&nbsp;как с&nbsp;ним познакомиться.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-arrow-link"} -->
<p class="is-style-arrow-link"><a href="<?php echo bambika_url( '/about/geography/' ); ?>">Все города и&nbsp;сады сети</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"network-map"} -->
<div class="wp-block-group network-map"><!-- wp:image {"className":"network-map__img"} -->
<figure class="wp-block-image network-map__img"><img src="<?php echo esc_url( $bambika_map ); ?>" alt="Карта сети Bambika-Club: метки садов в городах России, крупная метка — Новосибирск"/></figure>
<!-- /wp:image -->

<!-- wp:list {"className":"network-map__stats"} -->
<ul class="wp-block-list network-map__stats"><!-- wp:list-item {"className":"network-stat network-stat--years"} -->
<li class="network-stat network-stat--years"><strong>10+</strong> лет на&nbsp;рынке</li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"network-stat network-stat--countries"} -->
<li class="network-stat network-stat--countries"><strong>5</strong> стран</li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"network-stat network-stat--gardens"} -->
<li class="network-stat network-stat--gardens">более <strong>220</strong> садов</li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"network-stat network-stat--cities"} -->
<li class="network-stat network-stat--cities">в&nbsp;<strong>66</strong> городах</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"network-map__note"} -->
<p class="network-map__note">Схема без масштаба. Сады и&nbsp;города&nbsp;— по&nbsp;данным Telegram-канала сети на&nbsp;ноябрь 2026&nbsp;года; страны и&nbsp;годы работы&nbsp;— по&nbsp;сайту франшизы.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
