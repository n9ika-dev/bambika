<?php
/**
 * Базовая защита сайта на уровне темы (проверка 02.12.2026).
 *  — не раскрывать логины пользователей: REST /wp/v2/users и архивы ?author=N для гостей;
 *  — не показывать версию WordPress;
 *  — XML-RPC выключен (сайт его не использует; закрывает перебор паролей через system.multicall);
 *  — заголовки безопасности для страниц сайта.
 * Что делается на хостинге, а не в теме: HTTPS и HSTS, запрет доступа к readme.html, license.txt
 * и wp-config.php, обновления WordPress, двухфакторный вход и сложный пароль администратора.
 */

defined( 'ABSPATH' ) || exit;

/* Логины пользователей: REST-эндпоинты пользователей только для вошедших. */
add_filter( 'rest_endpoints', function ( $endpoints ) {
	if ( is_user_logged_in() ) {
		return $endpoints;
	}
	foreach ( array_keys( $endpoints ) as $route ) {
		if ( 0 === strpos( $route, '/wp/v2/users' ) ) {
			unset( $endpoints[ $route ] );
		}
	}
	return $endpoints;
} );

/* Логины пользователей: архивы авторов (?author=1 → /blog/author/admin/) — 404.
 * Автор статей на сайте — страница основателя /about/founder/ (ТЗ 4.4), архивы авторов не нужны. */
add_action( 'template_redirect', function () {
	if ( is_author() || ( isset( $_GET['author'] ) && ! is_admin() ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
}, -1 );
add_filter( 'author_link', function () {
	return home_url( '/about/founder/' );
} );
/* В oEmbed-данных страниц не отдавать имя и ссылку автора. */
add_filter( 'oembed_response_data', function ( $data ) {
	unset( $data['author_name'], $data['author_url'] );
	return $data;
} );

/* Версия WordPress. */
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

/* XML-RPC и ссылки на него. */
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'xmlrpc_methods', '__return_empty_array' );
remove_action( 'wp_head', 'rsd_link' );
add_filter( 'wp_headers', function ( $headers ) {
	unset( $headers['X-Pingback'] );
	return $headers;
} );

/* Заголовки безопасности. CSP не задается: Яндекс Метрика и встроенные скрипты WordPress —
 * политику стоит настраивать на хостинге вместе с подключенными сервисами. */
add_action( 'send_headers', function () {
	if ( is_admin() ) {
		return;
	}
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()' );
} );
