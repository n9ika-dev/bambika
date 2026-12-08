<?php
/**
 * Перенос сайта, наполненного темой 1.0, на требования ТЗ SEO+GEO (тема 1.1):
 *  — адреса страниц: /franshiza/usloviya/ → /franchise/conditions/ и т. д. (старые адреса — 301, inc/seo.php);
 *  — страницы из паттернов с серым «SEO-текстом» пересобираются по новому каркасу (короткий ответ, FAQ);
 *    прежнее содержимое остается в редакциях страницы;
 *  — пустые SEO-поля страниц заполняются, страница блога и адреса записей /blog/slug/;
 *  — ссылки и названия в меню: новые адреса, без буквы «ё», бренд Bambika-Club.
 * Выполняется один раз; повтор — удалить опцию bambika_seo_migrated.
 */

defined( 'ABSPATH' ) || exit;

const BAMBIKA_SEO_MIGRATION = '1.1.1';

add_action( 'init', function () {
	if ( BAMBIKA_SEO_MIGRATION === get_option( 'bambika_seo_migrated' ) || ! get_option( 'bambika_demo_done' ) ) {
		return;
	}
	bambika_seo_migrate();
	update_option( 'bambika_seo_migrated', BAMBIKA_SEO_MIGRATION );
}, 20 );

function bambika_seo_migrate() {
	// 1. Адреса страниц: старый путь → новый слаг.
	$moves = array(
		'franshiza'            => 'franchise',
		'franchise/usloviya'   => 'conditions',
		'franchise/investicii' => 'investments',
		'franchise/podderzhka' => 'support',
		'glavnaya'             => null,
	);
	foreach ( $moves as $old_path => $new_slug ) {
		$page = get_page_by_path( $old_path );
		if ( ! $page || ! $new_slug ) {
			continue;
		}
		$parent_path = $page->post_parent ? get_page_uri( $page->post_parent ) . '/' : '';
		if ( get_page_by_path( $parent_path . $new_slug ) ) {
			continue;
		}
		wp_update_post( array( 'ID' => $page->ID, 'post_name' => $new_slug ) );
	}

	// 2. Содержимое страниц темы: пересобрать по новому каркасу, если в нем остался «SEO-текст».
	$pages = bambika_demo_pages();
	$ids   = array();
	foreach ( $pages as $slug => $data ) {
		$path = ( $data['parent'] ? $data['parent'] . '/' : '' ) . $slug;
		$page = get_page_by_path( $path );
		if ( 'glavnaya' === $slug ) {
			$front = (int) get_option( 'page_on_front' );
			$page  = $front ? get_post( $front ) : $page;
		}
		if ( ! $page ) {
			continue;
		}
		$ids[ $slug ] = $page->ID;
		if ( $data['patterns'] && false !== strpos( $page->post_content, 'seo__body' ) ) {
			wp_save_post_revision( $page->ID );
			wp_update_post( array(
				'ID'           => $page->ID,
				'post_title'   => $data['title'],
				'post_content' => wp_slash( implode( "\n\n", array_map( 'bambika_pattern_markup', $data['patterns'] ) ) ),
			) );
		}
		bambika_demo_apply_seo( $page->ID, $data['seo'] );
	}

	// 3. Страница блога и адреса записей.
	if ( empty( $ids['blog'] ) ) {
		$ids['blog'] = wp_insert_post( array(
			'post_type'   => 'page',
			'post_status' => 'publish',
			'post_title'  => 'Блог',
			'post_name'   => 'blog',
		) );
	}
	if ( $ids['blog'] && ! is_wp_error( $ids['blog'] ) && ! get_option( 'page_for_posts' ) ) {
		update_option( 'page_for_posts', $ids['blog'] );
	}
	if ( 0 !== strpos( (string) get_option( 'permalink_structure' ), '/blog/' ) ) {
		$GLOBALS['wp_rewrite']->set_permalink_structure( '/blog/%postname%/' );
	}

	// 4. Меню: старые адреса → новые, названия без «ё», бренд целиком.
	$redirects = bambika_seo_redirects();
	foreach ( wp_get_nav_menus() as $menu ) {
		foreach ( (array) wp_get_nav_menu_items( $menu->term_id ) as $item ) {
			$url   = (string) $item->url;
			$title = str_replace( array( 'ё', 'Ё', 'Bambini-Club → Bambika' ), array( 'е', 'Е', 'Bambini-Club → Bambika-Club' ), $item->title );
			$title = str_replace( 'Bambika-Club-Club', 'Bambika-Club', $title );
			if ( 'custom' === $item->type ) {
				$path = wp_parse_url( $url, PHP_URL_PATH );
				if ( $path && 0 === strpos( $url, home_url() ) && isset( $redirects[ trailingslashit( $path ) ] ) ) {
					$url = home_url( $redirects[ trailingslashit( $path ) ] );
				}
			}
			if ( $url === $item->url && $title === $item->title ) {
				continue;
			}
			$args = array(
				'menu-item-title'     => $title,
				'menu-item-status'    => 'publish',
				'menu-item-parent-id' => $item->menu_item_parent,
				'menu-item-position'  => $item->menu_order,
				'menu-item-target'    => $item->target,
				'menu-item-type'      => $item->type,
				'menu-item-object'    => $item->object,
				'menu-item-object-id' => $item->object_id,
			);
			if ( 'custom' === $item->type ) {
				$args['menu-item-url'] = $url;
			}
			wp_update_nav_menu_item( $menu->term_id, $item->ID, $args );
		}
	}
	if ( ! empty( $ids['blog'] ) ) {
		bambika_demo_link_menu_pages( $ids );
	}

	flush_rewrite_rules( false );
}

/**
 * Тема 1.2 (02.12.2026): правки раздела «Франшиза» по списку «Правки раздела Франшиза.md» —
 * H2 вопросами, ссылки по ТЗ 8, границы сопровождения и новый FAQ «Поддержки», «до 30 рекламных каналов».
 * Пересобирает из паттернов страницы, чьи паттерны изменились; прежнее содержимое остается в редакциях.
 * Выполняется один раз; повтор — удалить опцию bambika_franchise_fixes.
 */
const BAMBIKA_FRANCHISE_FIXES = '1.2.1'; // 1.2.1 — ссылки на будущие страницы прототипа не скрываются

add_action( 'init', function () {
	if ( BAMBIKA_FRANCHISE_FIXES === get_option( 'bambika_franchise_fixes' ) || ! get_option( 'bambika_demo_done' ) ) {
		return;
	}
	$pages = bambika_demo_pages();
	foreach ( array( 'franchise', 'conditions', 'investments', 'support', 'marketing', 'faq' ) as $slug ) {
		$data = $pages[ $slug ];
		$page = get_page_by_path( ( $data['parent'] ? $data['parent'] . '/' : '' ) . $slug );
		if ( ! $page ) {
			continue;
		}
		wp_save_post_revision( $page->ID );
		wp_update_post( array(
			'ID'           => $page->ID,
			'post_content' => wp_slash( implode( "\n\n", array_map( 'bambika_pattern_markup', $data['patterns'] ) ) ),
		) );
		// Description «Поддержки»: «30 рекламных каналов» → «до 30» (только если поле не меняли вручную).
		if ( 'support' === $slug && false !== strpos( (string) get_post_meta( $page->ID, 'bambika_seo_description', true ), 'сотрудников, 30 рекламных' ) ) {
			update_post_meta( $page->ID, 'bambika_seo_description', $data['seo']['bambika_seo_description'] );
		}
	}
	update_option( 'bambika_franchise_fixes', BAMBIKA_FRANCHISE_FIXES );
}, 21 );

/**
 * Тема 1.3 (02.12.2026): разные первые экраны внутренних страниц вместо одного кремового.
 * Заменяет на странице только первый блок-секцию первого экрана (className "page-hero…")
 * на новый паттерн; остальные блоки не трогает, прежнее содержимое остается в редакциях.
 * Выполняется один раз; повтор — удалить опцию bambika_hero_variants.
 */
const BAMBIKA_HERO_VARIANTS = '1.3.5'; // 1.3.1–1.3.5 — первые экраны доведены до эскизов: заменяет и экраны версии 1.3.0

add_action( 'init', function () {
	if ( BAMBIKA_HERO_VARIANTS === get_option( 'bambika_hero_variants' ) || ! get_option( 'bambika_demo_done' ) ) {
		return;
	}
	$open  = '<!-- wp:group {"tagName":"section","className":"page-hero';
	$close = "</section>\n<!-- /wp:group -->";
	$pages = bambika_demo_pages();
	foreach ( array( 'franchise', 'conditions', 'investments', 'support', 'premises', 'marketing', 'team', 'faq' ) as $slug ) {
		if ( empty( $pages[ $slug ]['patterns'][0] ) ) {
			continue;
		}
		$data = $pages[ $slug ];
		$page = get_page_by_path( ( $data['parent'] ? $data['parent'] . '/' : '' ) . $slug );
		if ( ! $page ) {
			continue;
		}
		$content = $page->post_content;
		$start   = strpos( $content, $open );
		$end     = false === $start ? false : strpos( $content, $close, $start );
		if ( false === $end ) {
			continue; // Первый экран уже новый или изменен вручную — не трогаем.
		}
		$hero = bambika_pattern_markup( $data['patterns'][0] );
		if ( ! $hero ) {
			continue;
		}
		wp_save_post_revision( $page->ID );
		wp_update_post( array(
			'ID'           => $page->ID,
			'post_content' => wp_slash( substr( $content, 0, $start ) . $hero . substr( $content, $end + strlen( $close ) ) ),
		) );
	}
	update_option( 'bambika_hero_variants', BAMBIKA_HERO_VARIANTS );
}, 22 );

/**
 * Тема 1.3.3 (02.12.2026): фото в хорошем качестве из материалов заказчика (Яндекс.Диск).
 * Файлы в assets/img заменены под теми же именами; здесь те же файлы перезаписываются в медиатеке,
 * поэтому адреса картинок на страницах не меняются. Новые фото (sad-fasad, komanda) импортируются.
 * Выполняется один раз; повтор — удалить опцию bambika_photos_hq.
 */
const BAMBIKA_PHOTOS_HQ = '1.3.4'; // 1.3.4 — фасад вместо ошибочного фото

add_action( 'init', function () {
	if ( BAMBIKA_PHOTOS_HQ === get_option( 'bambika_photos_hq' ) || ! get_option( 'bambika_demo_done' ) ) {
		return;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$files = array(
		'sad-vhod.jpg', 'sad-igrovaya.jpg', 'sad-pered-otkrytiem.jpg', 'sad-den-otkrytiya.jpg', 'sad-gruppa.jpg',
		'vospitatel-gruppa.jpg', 'hero-zanyatie.jpg', 'sad-zanyatiya.jpg', 'osnovatel.jpg',
		'case-groznyj.jpg', 'case-krasnodar.jpg', 'case-novosibirsk.jpg', 'sad-fasad.jpg',
	);
	$map = get_option( BAMBIKA_MEDIA_OPTION, array() );
	foreach ( $files as $file ) {
		$id   = empty( $map[ $file ] ) ? 0 : (int) $map[ $file ];
		$dest = $id ? get_attached_file( $id ) : '';
		$src  = get_template_directory() . '/assets/img/' . $file;
		if ( ! $dest || ! file_exists( $src ) ) {
			continue;
		}
		// Старые нарезки удаляются, чтобы WordPress создал их заново из нового файла.
		$meta = wp_get_attachment_metadata( $id );
		if ( ! empty( $meta['sizes'] ) ) {
			foreach ( $meta['sizes'] as $size ) {
				wp_delete_file( path_join( dirname( $dest ), $size['file'] ) );
			}
		}
		copy( $src, $dest );
		wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $dest ) );
	}
	bambika_import_image( 'sad-fasad.jpg', 'Фасад детского сада Bambika-Club с вывеской и воздушными шарами в день открытия' );
	bambika_import_image( 'komanda.jpg', 'Команда управляющей компании Bambika-Club' );
	if ( ! empty( $map['sad-fasad.jpg'] ) ) {
		update_post_meta( (int) $map['sad-fasad.jpg'], '_wp_attachment_image_alt', 'Фасад детского сада Bambika-Club с вывеской и воздушными шарами в день открытия' );
	}
	update_option( 'bambika_photos_hq', BAMBIKA_PHOTOS_HQ );
}, 19 );
