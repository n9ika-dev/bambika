<?php
/**
 * Title: Контакты — первый экран
 * Slug: bambika/contacts-hero
 * Categories: bambika-contacts
 * Description: Вариант «Короткий ответ» (сиреневый): H1 «Контакты Bambika-Club: команда франшизы детских садов», подзаголовок прототипа «Свяжитесь с командой удобным способом», кнопки «Получить презентацию» и «Все способы связи». Справа белая карточка «На связи»: фото команды сети, телефон и WhatsApp из «Настроить → Контакты Bambika» (блок «Контакт из настроек»).
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","className":"page-hero page-hero--answer contacts-hero"} -->
<section class="wp-block-group page-hero page-hero--answer contacts-hero"><!-- wp:group {"className":"wrap hero__grid page-hero__grid"} -->
<div class="wp-block-group wrap hero__grid page-hero__grid"><!-- wp:group {"className":"hero__text"} -->
<div class="wp-block-group hero__text"><!-- wp:bambika/breadcrumbs /-->

<!-- wp:heading {"level":1,"className":"page-hero__title page-hero__title--long"} -->
<h1 class="wp-block-heading page-hero__title page-hero__title--long"><mark class="hl">Контакты</mark> <span class="nowrap">Bambika-Club</span>: команда франшизы детских садов</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"page-hero__lead"} -->
<p class="page-hero__lead">Свяжитесь с&nbsp;командой удобным способом. Уточните условия франшизы, задайте вопрос или обсудите открытие сада в&nbsp;своем городе&nbsp;— по&nbsp;телефону, в&nbsp;мессенджере или через форму.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"hero__actions"} -->
<div class="wp-block-buttons hero__actions"><!-- wp:button {"className":"is-style-purple is-large"} -->
<div class="wp-block-button is-style-purple is-large"><a class="wp-block-button__link wp-element-button" href="#lead">Получить презентацию</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-arrow"} -->
<div class="wp-block-button is-style-arrow"><a class="wp-block-button__link wp-element-button" href="#ways">Все способы связи</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"hero__media page-hero__answer contacts-hero__card"} -->
<div class="wp-block-group hero__media page-hero__answer contacts-hero__card"><?php echo bambika_image_block( 'komanda.jpg', 'Команда управляющей компании Bambika-Club', 'page-hero__answer-photo contacts-hero__photo' ); ?>

<!-- wp:group {"className":"page-hero__answer-body"} -->
<div class="wp-block-group page-hero__answer-body"><!-- wp:paragraph {"className":"page-hero__answer-tag"} -->
<p class="page-hero__answer-tag">На связи</p>
<!-- /wp:paragraph -->

<!-- wp:bambika/contact {"kind":"phone","className":"contacts-hero__phone"} /-->

<!-- wp:paragraph {"className":"contacts-hero__note"} -->
<p class="contacts-hero__note">Звонок по&nbsp;России бесплатный</p>
<!-- /wp:paragraph -->

<!-- wp:bambika/contact {"kind":"whatsapp","text":"Написать в WhatsApp","className":"is-style-arrow-link contacts-hero__msg"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
