<?php
/**
 * Title: Контакты — реквизиты и документы
 * Slug: bambika/contacts-legal
 * Categories: bambika-contacts
 * Description: Блок прототипа «Реквизиты и документы»: оператор сайта, ИНН, ОГРНИП, контакт по персональным данным и три юридических документа сайта (таблица «Роли сторон», строки — заголовки th). ТЗ 4.5: реквизиты совпадают с Яндекс Картами, 2ГИС и каталогами франшиз.
 * Viewport Width: 1400
 */
$bambika_pd_email = bambika_opt( 'pd_email' );
?>
<!-- wp:group {"tagName":"section","className":"section section--tight-top contacts-legal","anchor":"requisites"} -->
<section class="wp-block-group section section--tight-top contacts-legal" id="requisites"><!-- wp:group {"className":"wrap"} -->
<div class="wp-block-group wrap"><!-- wp:group {"className":"section-head"} -->
<div class="wp-block-group section-head"><!-- wp:heading {"className":"h2"} -->
<h2 class="wp-block-heading h2">Реквизиты и&nbsp;документы</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Кто ведет сайт и&nbsp;обрабатывает заявки.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:table {"className":"is-style-roles contacts-legal__table"} -->
<figure class="wp-block-table is-style-roles contacts-legal__table"><table><tbody><tr><th scope="row">Оператор сайта</th><td>ИП Сергеева Дарья Сергеевна</td></tr><tr><th scope="row">ИНН</th><td>540310205039</td></tr><tr><th scope="row">ОГРНИП</th><td>320547600007440</td></tr><tr><th scope="row">Контакт по&nbsp;персональным данным</th><td><a href="mailto:<?php echo esc_attr( $bambika_pd_email ); ?>"><?php echo esc_html( $bambika_pd_email ); ?></a></td></tr><tr><th scope="row">Документы</th><td><a href="<?php echo bambika_url( '/privacy-policy/' ); ?>">Политика в&nbsp;области обработки персональных данных</a>, <a href="<?php echo bambika_url( '/personal-data-consent/' ); ?>">Согласие на&nbsp;обработку персональных данных</a>, <a href="<?php echo bambika_url( '/advertising-consent/' ); ?>">Согласие на&nbsp;получение рекламной рассылки</a></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
