<?php
/**
 * Title: Контакты — перед обращением
 * Slug: bambika/contacts-before
 * Categories: bambika-contacts
 * Description: Блок прототипа «Перед обращением»: часы работы, личная встреча (адрес офиса) и почта — блок «Контакт из настроек», пустое значение показывается как «Нет данных». Справа — что подготовить к первому разговору (список «Галочки») и ссылка на подбор помещения.
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","className":"section contacts-before"} -->
<section class="wp-block-group section contacts-before"><!-- wp:group {"className":"wrap contacts-before__grid"} -->
<div class="wp-block-group wrap contacts-before__grid"><!-- wp:group {"className":"contacts-before__info"} -->
<div class="wp-block-group contacts-before__info"><!-- wp:heading {"className":"h2"} -->
<h2 class="wp-block-heading h2">Когда и&nbsp;где можно <mark class="hl">встретиться</mark>?</h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"contact-info"} -->
<div class="wp-block-group contact-info"><!-- wp:group {"className":"contact-info__row"} -->
<div class="wp-block-group contact-info__row"><!-- wp:paragraph {"className":"contact-info__label"} -->
<p class="contact-info__label">Рабочее время</p>
<!-- /wp:paragraph -->

<!-- wp:bambika/contact {"kind":"hours"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"contact-info__row"} -->
<div class="wp-block-group contact-info__row"><!-- wp:paragraph {"className":"contact-info__label"} -->
<p class="contact-info__label">Личная встреча</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"contact-info__value"} -->
<div class="wp-block-group contact-info__value"><!-- wp:bambika/contact {"kind":"address"} /-->

<!-- wp:paragraph {"className":"contact-info__hint"} -->
<p class="contact-info__hint">По&nbsp;предварительной договоренности с&nbsp;менеджером</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"contact-info__row"} -->
<div class="wp-block-group contact-info__row"><!-- wp:paragraph {"className":"contact-info__label"} -->
<p class="contact-info__label">Электронная почта</p>
<!-- /wp:paragraph -->

<!-- wp:bambika/contact {"kind":"email"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"contacts-before__prep"} -->
<div class="wp-block-group contacts-before__prep"><!-- wp:heading {"level":3,"className":"h3"} -->
<h3 class="wp-block-heading h3">Что подготовить к&nbsp;первому разговору</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Не&nbsp;обязательно, но&nbsp;так менеджер ответит предметно.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-checks"} -->
<ul class="wp-block-list is-style-checks"><!-- wp:list-item -->
<li>Город и&nbsp;район, где хотите открыть сад</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Есть&nbsp;ли помещение: адрес, площадь, план</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Бюджет, на&nbsp;который вы ориентируетесь</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Опыт в&nbsp;бизнесе или образовании, если есть</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph {"className":"is-style-arrow-link"} -->
<p class="is-style-arrow-link"><a href="<?php echo bambika_url( '/franchise/premises/' ); ?>">Как сеть помогает с&nbsp;помещением</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
