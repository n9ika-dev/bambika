<?php
/**
 * Изображения темы.
 * При первичном наполнении фото из assets/img копируются в медиатеку, чтобы в редакторе их можно
 * было заменить обычным способом. Паттерны выводят блок «Изображение» с ID вложения,
 * а если фото еще не импортировано — с адресом файла темы.
 */

defined( 'ABSPATH' ) || exit;

const BAMBIKA_MEDIA_OPTION = 'bambika_media_map';

/** Скопировать изображение темы в медиатеку (один раз). Возвращает ID вложения или 0. */
function bambika_import_image( $file, $alt = '' ) {
	$map = get_option( BAMBIKA_MEDIA_OPTION, array() );
	if ( ! empty( $map[ $file ] ) && get_post( $map[ $file ] ) ) {
		return (int) $map[ $file ];
	}

	$path = get_template_directory() . '/assets/img/' . $file;
	if ( ! file_exists( $path ) ) {
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';

	$upload = wp_upload_bits( $file, null, file_get_contents( $path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}

	$type = wp_check_filetype( $upload['file'] );
	$id   = wp_insert_attachment( array(
		'post_mime_type' => $type['type'],
		'post_title'     => $alt ? $alt : pathinfo( $file, PATHINFO_FILENAME ),
		'post_status'    => 'inherit',
	), $upload['file'] );

	if ( is_wp_error( $id ) || ! $id ) {
		return 0;
	}

	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	if ( $alt ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	}

	$map[ $file ] = $id;
	update_option( BAMBIKA_MEDIA_OPTION, $map, false );

	return (int) $id;
}

/**
 * Разметка блока core/image для паттерна.
 *
 * @param string $file    Файл в assets/img.
 * @param string $alt     Альтернативный текст.
 * @param string $class   Дополнительные классы блока.
 * @param string $caption Подпись (HTML разрешен).
 */
function bambika_image_block( $file, $alt, $class = '', $caption = '' ) {
	$map = get_option( BAMBIKA_MEDIA_OPTION, array() );
	$id  = ! empty( $map[ $file ] ) ? (int) $map[ $file ] : 0;
	$url = $id ? wp_get_attachment_url( $id ) : '';
	if ( ! $url ) {
		$id  = 0;
		$url = get_template_directory_uri() . '/assets/img/' . $file;
	}

	$attrs = array();
	if ( $id ) {
		$attrs['id'] = $id;
	}
	$attrs['sizeSlug']        = 'full';
	$attrs['linkDestination'] = 'none';
	if ( $class ) {
		$attrs['className'] = $class;
	}

	$img = '<img src="' . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . '"' . ( $id ? ' class="wp-image-' . $id . '"' : '' ) . '/>';
	$cap = $caption ? '<figcaption class="wp-element-caption">' . $caption . '</figcaption>' : '';

	return '<!-- wp:image ' . wp_json_encode( $attrs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . ' -->' . "\n"
		. '<figure class="wp-block-image size-full' . ( $class ? ' ' . esc_attr( $class ) : '' ) . '">' . $img . $cap . '</figure>' . "\n"
		. '<!-- /wp:image -->';
}
