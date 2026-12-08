<?php
/**
 * Title: Блог — плашка «От чтения к своему проекту»
 * Slug: bambika/blog-cta
 * Categories: bambika-blog
 * Description: Призыв прототипа под списком статей: заголовок, пояснение и кнопки на франшизу и поддержку. Ставится в содержимое страницы «Блог» — шаблон выводит его под карточками.
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","className":"blog-cta","layout":{"type":"default"}} -->
<section class="wp-block-group blog-cta"><!-- wp:heading -->
<h2 class="wp-block-heading">Хотите перейти от&nbsp;чтения к&nbsp;своему проекту?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Посмотрите условия франшизы и&nbsp;состав поддержки.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-gold is-large"} -->
<div class="wp-block-button is-style-gold is-large"><a class="wp-block-button__link wp-element-button" href="<?php echo bambika_url( '/franchise/' ); ?>">Изучить франшизу</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-arrow"} -->
<div class="wp-block-button is-style-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo bambika_url( '/franchise/support/' ); ?>">Что получает партнер</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->
