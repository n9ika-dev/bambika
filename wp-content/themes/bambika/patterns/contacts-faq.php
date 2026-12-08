<?php
/**
 * Title: Контакты — FAQ
 * Slug: bambika/contacts-faq
 * Categories: bambika-contacts
 * Description: Четыре вопроса об обращении в сеть, не раскрытых выше (каркас ТЗ 4.1); блоки «Детали» со стилем «Вопрос FAQ» — разметка FAQPage. Обращение без помещения, знакомство с садом сети, срок ответа, персональные данные.
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","className":"section"} -->
<section class="wp-block-group section"><!-- wp:group {"className":"wrap faq"} -->
<div class="wp-block-group wrap faq"><!-- wp:group {"className":"faq__intro"} -->
<div class="wp-block-group faq__intro"><!-- wp:heading {"className":"h2"} -->
<h2 class="wp-block-heading h2">Вопросы перед обращением</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Что обычно спрашивают до&nbsp;первого звонка.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"faq__list"} -->
<div class="wp-block-group faq__list">
<!-- wp:details {"className":"is-style-faq","showContent":true} -->
<details class="wp-block-details is-style-faq" open><summary>Можно&nbsp;ли обратиться, если помещения еще нет?</summary><!-- wp:paragraph -->
<p>Да, помещение для первого разговора не&nbsp;нужно. Подбор помещения входит в&nbsp;поддержку партнера: команда сети помогает найти объект и&nbsp;оценить его до&nbsp;ремонта. Как это устроено, описано на&nbsp;странице <a href="<?php echo bambika_url( '/franchise/premises/' ); ?>">подбор помещения</a>.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details {"className":"is-style-faq"} -->
<details class="wp-block-details is-style-faq"><summary>Можно&nbsp;ли посмотреть действующий сад сети?</summary><!-- wp:paragraph -->
<p>Спросите менеджера при первом разговоре: он подскажет, есть&nbsp;ли сад сети в&nbsp;вашем городе и&nbsp;в&nbsp;каком формате с&nbsp;ним можно познакомиться. До&nbsp;встречи посмотрите видеоэкскурсии по&nbsp;садам: <a href="https://rutube.ru/video/68bf4a3b39f1e90ae75c56ff3e843066/" target="_blank" rel="noreferrer noopener">в&nbsp;Солнечногорске<span class="visually-hidden"> (откроется в&nbsp;новой вкладке)</span></a> и&nbsp;<a href="https://rutube.ru/video/4f7f4bc59ff3274a715b25c96b1a9fbe/" target="_blank" rel="noreferrer noopener">в&nbsp;Новосибирске<span class="visually-hidden"> (откроется в&nbsp;новой вкладке)</span></a>.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details {"className":"is-style-faq"} -->
<details class="wp-block-details is-style-faq"><summary>Когда менеджер ответит на&nbsp;заявку?</summary><!-- wp:paragraph -->
<p>Менеджер связывается в&nbsp;рабочее время тем способом, который вы выбрали в&nbsp;форме: звонком или в&nbsp;Telegram. Срок ответа&nbsp;— <span class="tbd">[ЗАПРОСИТЬ: срок ответа на&nbsp;заявку и&nbsp;часовой пояс]</span>. Если вопрос срочный, позвоните&nbsp;— номер в&nbsp;шапке каждой страницы.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details {"className":"is-style-faq"} -->
<details class="wp-block-details is-style-faq"><summary>Куда писать по&nbsp;вопросам персональных данных?</summary><!-- wp:paragraph -->
<p>На&nbsp;адрес <a href="mailto:<?php echo esc_attr( bambika_opt( 'pd_email' ) ); ?>"><?php echo esc_html( bambika_opt( 'pd_email' ) ); ?></a>&nbsp;— это контакт оператора сайта, ИП Сергеевой Д.&nbsp;С. Так можно отозвать согласие или уточнить, какие данные хранятся. Порядок обработки описан в&nbsp;<a href="<?php echo bambika_url( '/privacy-policy/' ); ?>">Политике в&nbsp;области обработки персональных данных</a>.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
</div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
