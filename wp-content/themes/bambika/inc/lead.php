<?php
/**
 * Заявки на презентацию.
 * Форма (блок «Форма заявки») отправляет данные в REST: POST /wp-json/bambika/v1/lead.
 * Каждая заявка сохраняется в админке (раздел «Заявки») и уходит письмом менеджеру —
 * так заявка не теряется, даже если почта на хостинге не настроена.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'bambika_lead', array(
		'labels'          => array(
			'name'          => 'Заявки',
			'singular_name' => 'Заявка',
			'menu_name'     => 'Заявки',
			'all_items'     => 'Все заявки',
			'edit_item'     => 'Заявка',
			'search_items'  => 'Найти заявку',
			'not_found'     => 'Заявок пока нет',
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'show_in_rest'    => false,
		'menu_icon'       => 'dashicons-email-alt',
		'menu_position'   => 25,
		'supports'        => array( 'title', 'editor' ),
		'capability_type' => 'post',
		// Заявки — персональные данные: видят только редакторы и администраторы, авторам и участникам раздел не показывается.
		'capabilities'    => array(
			'create_posts' => 'do_not_allow',
			'edit_posts'   => 'edit_others_posts',
			'delete_posts' => 'delete_others_posts',
		),
		'map_meta_cap'    => true,
	) );
} );

/* Колонки списка заявок. */
add_filter( 'manage_bambika_lead_posts_columns', function () {
	return array(
		'cb'      => '<input type="checkbox" />',
		'title'   => 'Заявка',
		'city'    => 'Город',
		'phone'   => 'Телефон',
		'contact' => 'Связь',
		'source'  => 'Страница',
		'date'    => 'Дата',
	);
} );
add_action( 'manage_bambika_lead_posts_custom_column', function ( $column, $post_id ) {
	$value = get_post_meta( $post_id, '_bambika_' . $column, true );
	if ( 'contact' === $column ) {
		$value = 'telegram' === $value ? 'Telegram' : 'Звонок';
	}
	if ( 'phone' === $column && $value ) {
		echo '<a href="tel:+' . esc_attr( preg_replace( '/\D+/', '', $value ) ) . '">' . esc_html( $value ) . '</a>';
		return;
	}
	echo esc_html( $value );
}, 10, 2 );

add_action( 'rest_api_init', function () {
	register_rest_route( 'bambika/v1', '/lead', array(
		'methods'             => 'POST',
		'permission_callback' => '__return_true',
		'callback'            => 'bambika_handle_lead',
	) );
} );

function bambika_handle_lead( WP_REST_Request $request ) {
	// Ловушка для ботов: скрытое поле должно остаться пустым.
	if ( '' !== trim( (string) $request->get_param( 'website' ) ) ) {
		return new WP_REST_Response( array( 'ok' => true ), 200 );
	}

	// Не больше 5 заявок за 10 минут с одного адреса.
	$ip_key = 'bambika_lead_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' );
	$count  = (int) get_transient( $ip_key );
	if ( $count >= 5 ) {
		return new WP_REST_Response( array( 'ok' => false, 'message' => 'Слишком много заявок. Попробуйте позже или позвоните нам.' ), 429 );
	}

	// Длина полей ограничена: заявка не должна превращаться в хранилище чужого текста.
	$text    = function ( $key, $max ) use ( $request ) {
		$value = $request->get_param( $key );
		return is_scalar( $value ) ? mb_substr( sanitize_text_field( (string) $value ), 0, $max ) : '';
	};
	$city    = $text( 'city', 80 );
	$phone   = $text( 'phone', 30 );
	$contact = 'telegram' === $request->get_param( 'contact' ) ? 'telegram' : 'call';
	$consent = (bool) $request->get_param( 'consent' );
	$source  = sanitize_key( $text( 'source', 60 ) );
	$page    = esc_url_raw( $text( 'page', 300 ) );
	// Адрес страницы — только этого сайта.
	if ( $page && wp_parse_url( $page, PHP_URL_HOST ) !== wp_parse_url( home_url(), PHP_URL_HOST ) ) {
		$page = '';
	}

	$errors = array();
	if ( mb_strlen( trim( $city ) ) < 2 ) {
		$errors['city'] = 'Укажите город, где планируете открыть сад';
	}
	if ( 11 !== strlen( preg_replace( '/\D+/', '', $phone ) ) ) {
		$errors['phone'] = 'Введите номер полностью: +7 и 10 цифр';
	}
	if ( ! $consent ) {
		$errors['consent'] = 'Без согласия мы не сможем отправить презентацию';
	}
	if ( $errors ) {
		return new WP_REST_Response( array( 'ok' => false, 'errors' => $errors ), 422 );
	}

	set_transient( $ip_key, $count + 1, 10 * MINUTE_IN_SECONDS );

	$contact_label = 'telegram' === $contact ? 'Telegram' : 'Звонок';
	$lines         = array(
		'Город: ' . $city,
		'Телефон: ' . $phone,
		'Как связаться: ' . $contact_label,
		'Страница: ' . ( $page ? $page : $source ),
		'Согласие на обработку данных: да',
	);

	$post_id = wp_insert_post( array(
		'post_type'    => 'bambika_lead',
		'post_status'  => 'private',
		'post_title'   => $city . ' — ' . $phone,
		'post_content' => implode( "\n", $lines ),
	) );

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		return new WP_REST_Response( array( 'ok' => false ), 500 );
	}

	update_post_meta( $post_id, '_bambika_city', $city );
	update_post_meta( $post_id, '_bambika_phone', $phone );
	update_post_meta( $post_id, '_bambika_contact', $contact );
	update_post_meta( $post_id, '_bambika_source', $page ? $page : $source );

	$to = bambika_opt( 'lead_email' );
	if ( ! is_email( $to ) ) {
		$to = get_option( 'admin_email' );
	}
	wp_mail(
		$to,
		'Заявка на презентацию франшизы: ' . $city,
		implode( "\n", $lines ) . "\n\nВсе заявки: " . admin_url( 'edit.php?post_type=bambika_lead' )
	);

	/** Для интеграций (CRM, Telegram-бот): do_action( 'bambika_lead_created', $post_id, $data ). */
	do_action( 'bambika_lead_created', $post_id, compact( 'city', 'phone', 'contact', 'source', 'page' ) );

	// Служебная страница «Спасибо за заявку» (/contacts/thanks/): если опубликована, форма переводит на нее.
	$response = array( 'ok' => true );
	$thanks   = get_page_by_path( 'contacts/thanks' );
	if ( $thanks && 'publish' === $thanks->post_status ) {
		$response['redirect'] = get_permalink( $thanks );
	}
	return new WP_REST_Response( $response, 200 );
}
