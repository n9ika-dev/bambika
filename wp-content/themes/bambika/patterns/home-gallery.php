<?php
/**
 * Title: Главная — за что родители выбирают сад
 * Slug: bambika/home-gallery
 * Categories: bambika-home
 * Description: Галерея из трех фото с подписями-капсулами: одно крупное и два меньших.
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","className":"section section--tight-top"} -->
<section class="wp-block-group section section--tight-top"><!-- wp:group {"className":"wrap"} -->
<div class="wp-block-group wrap"><!-- wp:heading {"className":"h2"} -->
<h2 class="wp-block-heading h2">За что родители выбирают такой сад</h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"gallery"} -->
<div class="wp-block-group gallery"><?php echo bambika_image_block( 'sad-zanyatiya.jpg', 'Дети рисуют за общим столом на занятии', 'gallery__item gallery__item--main', 'Английский, логопед, творчество — в&nbsp;абонементе' ); ?>

<?php echo bambika_image_block( 'sad-igrovaya.jpg', 'Светлая игровая комната с рисунками на стенах и детскими столами', 'gallery__item', 'Игровая: зоны для развития и&nbsp;игр' ); ?>

<?php echo bambika_image_block( 'sad-gruppa.jpg', 'Групповая комната с кроватками и шкафчиками', 'gallery__item', 'Группа: занятия, сон и&nbsp;отдых' ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
