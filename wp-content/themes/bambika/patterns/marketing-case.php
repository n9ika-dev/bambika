<?php
/**
 * Title: Маркетинг — кейс сада сети
 * Slug: bambika/marketing-case
 * Categories: bambika-franchise
 * Description: Кремовая плашка: фото сада партнера слева, H2, факт кейса и пробел данных о наборе справа. Якорь секции — #case, на него ведет ссылка первого экрана «Посмотреть кейсы запусков».
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","className":"section section--tight-top","anchor":"case"} -->
<section class="wp-block-group section section--tight-top" id="case"><!-- wp:group {"className":"wrap"} -->
<div class="wp-block-group wrap"><!-- wp:group {"className":"recruit-case"} -->
<div class="wp-block-group recruit-case"><?php echo bambika_image_block( 'case-groznyj.jpg', 'Двухэтажный коттедж с балконами, в котором работает сад сети в Грозном', 'recruit-case__media' ); ?>

<!-- wp:group {"className":"recruit-case__text"} -->
<div class="wp-block-group recruit-case__text"><!-- wp:heading {"className":"h2"} -->
<h2 class="wp-block-heading h2">Как это выглядит в&nbsp;саду сети?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Сад партнера в&nbsp;Грозном работает в&nbsp;собственном коттедже 600&nbsp;м², сейчас его посещают 75&nbsp;детей.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><span class="tbd">[ЗАПРОСИТЬ: дата данных, срок набора и&nbsp;каналы, которые привели семьи]</span></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-arrow-link"} -->
<p class="is-style-arrow-link"><a href="<?php echo bambika_url( '/about/cases/' ); ?>">Все кейсы партнеров</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
