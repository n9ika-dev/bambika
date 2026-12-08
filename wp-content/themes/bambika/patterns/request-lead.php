<?php
/**
 * Title: Оставить заявку — форма «Получите материалы по франшизе»
 * Slug: bambika/request-lead
 * Categories: bambika-contacts
 * Description: Форма прототипа «Получите материалы по франшизе» (якорь #lead): город, способ связи, телефон, согласие; кнопка «Получить презентацию». Метка источника — request. После отправки форма переводит на «Спасибо за заявку».
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","className":"lead request-lead"} -->
<section class="wp-block-group lead request-lead" id="lead"><!-- wp:group {"className":"wrap"} -->
<div class="wp-block-group wrap"><!-- wp:group {"className":"lead__panel"} -->
<div class="wp-block-group lead__panel"><!-- wp:group {"className":"lead__intro"} -->
<div class="wp-block-group lead__intro"><!-- wp:heading {"className":"h2"} -->
<h2 class="wp-block-heading h2"><span class="accent-gold">Получите материалы</span> по&nbsp;франшизе</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"lead__text"} -->
<p class="lead__text">Укажите город и&nbsp;контакт. Менеджер направит презентацию и&nbsp;уточнит, что вы хотите обсудить: помещение, бюджет, команду или набор детей.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-arrow-link"} -->
<p class="is-style-arrow-link"><a href="<?php echo bambika_url( '/franchise/conditions/' ); ?>">Посмотреть условия франшизы</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lead__small"} -->
<p class="lead__small">Без обязательной подписки на&nbsp;рассылку.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"lead__card"} -->
<div class="wp-block-group lead__card"><!-- wp:bambika/lead-form {"source":"request","buttonText":"Получить презентацию","successText":"Менеджер свяжется с вами в рабочее время выбранным способом и пришлет презентацию франшизы."} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
