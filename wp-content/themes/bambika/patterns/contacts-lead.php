<?php
/**
 * Title: Контакты — форма «Оставьте контакт»
 * Slug: bambika/contacts-lead
 * Categories: bambika-contacts
 * Description: Призыв прототипа «Оставьте контакт, если сейчас неудобно звонить» со ссылкой на условия и форма заявки (якорь #lead), кнопка «Связаться со мной». Метка источника — contacts.
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","className":"lead"} -->
<section class="wp-block-group lead" id="lead"><!-- wp:group {"className":"wrap"} -->
<div class="wp-block-group wrap"><!-- wp:group {"className":"lead__panel"} -->
<div class="wp-block-group lead__panel"><!-- wp:group {"className":"lead__intro"} -->
<div class="wp-block-group lead__intro"><!-- wp:heading {"className":"h2"} -->
<h2 class="wp-block-heading h2"><span class="accent-gold">Оставьте контакт,</span> если сейчас неудобно звонить</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"lead__text"} -->
<p class="lead__text">Менеджер свяжется, уточнит ваш вопрос и&nbsp;пришлет презентацию франшизы. Пока ждете ответа, сравните пакеты и&nbsp;обязательства сторон.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-arrow-link"} -->
<p class="is-style-arrow-link"><a href="<?php echo bambika_url( '/franchise/conditions/' ); ?>">Посмотреть условия франшизы</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lead__small"} -->
<p class="lead__small">Без обязательной подписки на&nbsp;рассылку.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"lead__card"} -->
<div class="wp-block-group lead__card"><!-- wp:bambika/lead-form {"source":"contacts","buttonText":"Связаться со мной","successText":"Менеджер свяжется с вами в рабочее время выбранным способом и уточнит ваш вопрос."} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
