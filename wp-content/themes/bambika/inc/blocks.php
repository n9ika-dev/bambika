<?php
/**
 * Собственные блоки темы (без сборки: block.json + render.php + editor.js).
 *  bambika/lead-form   — форма заявки, настройки в боковой панели редактора
 *  bambika/breadcrumbs — хлебные крошки по иерархии страниц
 *  bambika/model-calc  — калькулятор вводных модели (страница «Инвестиции и окупаемость»)
 *  bambika/contact     — телефон, мессенджер, почта, часы или адрес из «Настроить → Контакты Bambika»
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_block_type( get_template_directory() . '/blocks/lead-form' );
	register_block_type( get_template_directory() . '/blocks/breadcrumbs' );
	register_block_type( get_template_directory() . '/blocks/model-calc' );
	register_block_type( get_template_directory() . '/blocks/contact' );
} );

/**
 * Цепочка крошек: Главная → родители → текущая страница;
 * для записей блога: Главная → Блог → запись.
 * Микроразметка BreadcrumbList — в inc/seo.php.
 */
function bambika_breadcrumb_items( $post_id ) {
	$items = array(
		array( 'title' => 'Главная', 'url' => home_url( '/' ) ),
	);
	$post_id = (int) $post_id;
	if ( ! $post_id || (int) get_option( 'page_on_front' ) === $post_id ) {
		return $items;
	}
	if ( 'post' === get_post_type( $post_id ) ) {
		$blog = (int) get_option( 'page_for_posts' );
		if ( $blog ) {
			$items[] = array( 'title' => get_the_title( $blog ), 'url' => get_permalink( $blog ) );
		}
	}
	foreach ( array_reverse( get_post_ancestors( $post_id ) ) as $ancestor ) {
		$items[] = array( 'title' => get_the_title( $ancestor ), 'url' => get_permalink( $ancestor ) );
	}
	$items[] = array( 'title' => get_the_title( $post_id ), 'url' => '' );
	return $items;
}
