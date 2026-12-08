<?php
/**
 * Title: Главная — заявка на презентацию
 * Slug: bambika/home-lead
 * Categories: bambika-home
 * Description: Кремовая панель заявки: слева текст, справа форма (блок «Форма заявки»). Якорь секции — #lead, на него ведут кнопки «Получить презентацию».
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","className":"lead"} -->
<section class="wp-block-group lead" id="lead"><!-- wp:group {"className":"wrap"} -->
<div class="wp-block-group wrap"><!-- wp:group {"className":"lead__panel"} -->
<div class="wp-block-group lead__panel"><!-- wp:group {"className":"lead__intro"} -->
<div class="wp-block-group lead__intro"><!-- wp:heading {"className":"h2"} -->
<h2 class="wp-block-heading h2"><span class="accent-gold">Получите презентацию</span> франшизы</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"lead__text"} -->
<p class="lead__text">В ней — условия сотрудничества, этапы открытия и состав поддержки. Менеджер свяжется по указанному контакту.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-checks lead__points"} -->
<ul class="wp-block-list is-style-checks lead__points"><!-- wp:list-item -->
<li>Условия и платежи сети</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Этапы открытия сада</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Что входит в поддержку</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph {"className":"lead__small"} -->
<p class="lead__small">Без обязательной подписки на рассылку.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"lead__card"} -->
<div class="wp-block-group lead__card"><!-- wp:bambika/lead-form {"source":"home","successText":"Менеджер свяжется с вами в рабочее время и пришлет презентацию франшизы."} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
