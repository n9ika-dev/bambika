<?php
/**
 * Title: О бренде — жизнь сети
 * Slug: bambika/about-life
 * Categories: bambika-about
 * Description: Лента из четырех фото с подписями-капсулами (слет партнеров, команда, открытие сада, жизнь садов со ссылкой на Telegram-канал). 4 в ряд, на планшете и телефоне — 2×2.
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","className":"section"} -->
<section class="wp-block-group section"><!-- wp:group {"className":"wrap"} -->
<div class="wp-block-group wrap"><!-- wp:group {"className":"section-head about-life__head"} -->
<div class="wp-block-group section-head about-life__head"><!-- wp:heading {"className":"h2"} -->
<h2 class="wp-block-heading h2">Как живет сеть?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Партнеры встречаются на&nbsp;слетах сети, команда приезжает на&nbsp;открытия новых садов. Новости садов и&nbsp;свежие цифры сеть публикует в&nbsp;Telegram-канале.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gallery gallery--four"} -->
<div class="wp-block-group gallery gallery--four"><?php echo bambika_image_block( 'zhizn-slet.jpg', 'Партнеры сети Bambika-Club с дипломами на слете в зале с панорамными окнами', 'gallery__item', 'Слет партнеров сети' ); ?>

<?php echo bambika_image_block( 'zhizn-komanda.jpg', 'Команда сети Bambika-Club в шуточных костюмах с игрушками', 'gallery__item', 'Команда сети' ); ?>

<?php echo bambika_image_block( 'zhizn-kemerovo.jpg', 'Две женщины на открытии сада Bambika-Club в Кемерове на фоне воздушных шаров', 'gallery__item', 'Открытие сада в&nbsp;Кемерове' ); ?>

<?php echo bambika_image_block( 'hero-zanyatie.jpg', 'Воспитатель и дети на занятии в саду Bambika-Club', 'gallery__item', 'Жизнь садов — в&nbsp;<a href="https://t.me/bambiniclub_life" target="_blank" rel="noopener">Telegram-канале</a>' ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
