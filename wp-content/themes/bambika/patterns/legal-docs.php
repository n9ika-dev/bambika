<?php
/**
 * Title: Документы сайта — ссылки на все юридические страницы
 * Slug: bambika/legal-docs
 * Categories: bambika-legal
 * Description: Нижний блок юридических страниц: три документа сайта одним списком (одно название у каждого документа, ТЗ 4.5) и ссылка на реквизиты в «Контактах».
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","className":"section section--tight-top legal-docs"} -->
<section class="wp-block-group section section--tight-top legal-docs"><!-- wp:group {"className":"wrap"} -->
<div class="wp-block-group wrap"><!-- wp:group {"className":"legal-docs__panel"} -->
<div class="wp-block-group legal-docs__panel"><!-- wp:heading {"className":"h3"} -->
<h2 class="wp-block-heading h3">Документы сайта</h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"legal-docs__list"} -->
<ul class="wp-block-list legal-docs__list"><!-- wp:list-item -->
<li><a href="<?php echo bambika_url( '/privacy-policy/' ); ?>">Политика в&nbsp;области обработки персональных данных</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo bambika_url( '/personal-data-consent/' ); ?>">Согласие на&nbsp;обработку персональных данных</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo bambika_url( '/advertising-consent/' ); ?>">Согласие на&nbsp;получение рекламной рассылки</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph {"className":"legal-docs__note"} -->
<p class="legal-docs__note">Реквизиты оператора сайта&nbsp;— на&nbsp;странице <a href="<?php echo bambika_url( '/contacts/#requisites' ); ?>">«Контакты»</a>.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
