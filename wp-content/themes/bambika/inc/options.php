<?php
/**
 * Контакты, реквизиты и получатель заявок.
 * Внешний вид → Настроить → «Контакты Bambika».
 */

defined( 'ABSPATH' ) || exit;

function bambika_option_defaults() {
	$defaults = array(
		'phone'         => '8 800 234 22 03',
		'whatsapp'      => 'https://wa.me/78002342203',
		'telegram'      => 'https://t.me/bambiniclub_life',
		'cta_text'      => 'Получить презентацию',
		'cta_url'       => '#lead',
		'tagline'       => 'Франшиза частного детского сада',
		'legal'         => "© Bambika-Club\nИП Сергеева Дарья Сергеевна\nИНН 540310205039\nОГРНИП 320547600007440",
		// Юридические страницы темы (карта сайта, «Юридические»); можно заменить ссылкой на другой документ.
		'privacy_url'   => home_url( '/privacy-policy/' ),
		'consent_url'   => home_url( '/personal-data-consent/' ),
		'lead_email'    => '',
		// Страница «Контакты» (ТЗ 4.5: совпадают с Яндекс Картами, 2ГИС и каталогами франшиз). Пусто — на странице «Нет данных».
		'email'         => '',
		'pd_email'      => 'urist40@gmail.com',
		'hours'         => '',
		'address'       => '',
	);
	return apply_filters( 'bambika_option_defaults', $defaults );
}

/** Значение настройки темы с фирменным значением по умолчанию. */
function bambika_opt( $key ) {
	$defaults = bambika_option_defaults();
	return get_theme_mod( 'bambika_' . $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

/** Номер для ссылки tel: — +7 и 10 цифр. */
function bambika_phone_href() {
	$digits = preg_replace( '/\D+/', '', bambika_opt( 'phone' ) );
	if ( 11 === strlen( $digits ) && '8' === $digits[0] ) {
		$digits = '7' . substr( $digits, 1 );
	}
	return 'tel:+' . $digits;
}

add_action( 'customize_register', function ( WP_Customize_Manager $wp_customize ) {
	$wp_customize->add_section( 'bambika_contacts', array(
		'title'    => 'Контакты Bambika',
		'priority' => 30,
	) );

	$fields = array(
		'phone'       => array( 'Телефон (как показывать)', 'text', 'sanitize_text_field' ),
		'whatsapp'    => array( 'Ссылка WhatsApp', 'url', 'esc_url_raw' ),
		'telegram'    => array( 'Ссылка Telegram', 'url', 'esc_url_raw' ),
		'cta_text'    => array( 'Кнопка в шапке: текст', 'text', 'sanitize_text_field' ),
		'cta_url'     => array( 'Кнопка в шапке: ссылка', 'text', 'sanitize_text_field' ),
		'tagline'     => array( 'Подпись под логотипом в подвале', 'text', 'sanitize_text_field' ),
		'legal'       => array( 'Реквизиты в подвале (каждая строка — отдельный элемент)', 'textarea', 'sanitize_textarea_field' ),
		'privacy_url' => array( 'Ссылка на политику обработки персональных данных (в форме)', 'url', 'esc_url_raw' ),
		'consent_url' => array( 'Ссылка на согласие на обработку персональных данных (в форме)', 'url', 'esc_url_raw' ),
		'lead_email'  => array( 'Куда отправлять заявки (пусто — e-mail администратора)', 'email', 'sanitize_email' ),
		'email'       => array( 'Почта для обращений (страница «Контакты», разметка)', 'email', 'sanitize_email' ),
		'pd_email'    => array( 'Почта по персональным данным', 'email', 'sanitize_email' ),
		'hours'       => array( 'Часы работы с часовым поясом, например «Пн–Пт 9:00–18:00 (Новосибирск, МСК+4)»', 'text', 'sanitize_text_field' ),
		'address'     => array( 'Адрес офиса для встреч (как в Яндекс Картах и 2ГИС)', 'text', 'sanitize_text_field' ),
	);
	$defaults = bambika_option_defaults();

	foreach ( $fields as $key => $field ) {
		$wp_customize->add_setting( 'bambika_' . $key, array(
			'default'           => $defaults[ $key ],
			'sanitize_callback' => $field[2],
		) );
		$wp_customize->add_control( 'bambika_' . $key, array(
			'label'   => $field[0],
			'section' => 'bambika_contacts',
			'type'    => $field[1],
		) );
	}
} );

/** Логотип: «Свой логотип» из Настроить → Свойства сайта, иначе исходный SVG из темы. */
function bambika_logo( $lazy = false ) {
	$id  = get_theme_mod( 'custom_logo' );
	$src = $id ? wp_get_attachment_image_url( $id, 'full' ) : '';
	if ( ! $src ) {
		$src = get_template_directory_uri() . '/assets/img/logo.svg';
	}
	printf(
		'<img class="logo__img" src="%s" width="143" height="108" alt="%s"%s>',
		esc_url( $src ),
		esc_attr( get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Bambika-Club' ),
		$lazy ? ' loading="lazy"' : ''
	);
}

/** Адрес внутри сайта для паттернов: bambika_url( '/franchise/' ). */
function bambika_url( $path = '/' ) {
	return esc_url( home_url( $path ) );
}
