<?php
/**
 * SEO и GEO по ТЗ «SEO + GEO-требования к страницам и контенту bambika-fr.ru» (версия 1.1, 01.12.2026)
 * и скилу 05 «Верстка и разметка» (.claude/skills/bambika-05-markup).
 *
 *  — поля страницы в редакторе (панель «SEO и GEO»): Title, Description, основной запрос, GEO-промпт,
 *    noindex, canonical, изображение для соцсетей, статус страницы;
 *  — <title>, description, canonical, robots, Open Graph, Twitter, подтверждение Вебмастера и Search Console;
 *  — JSON-LD одним графом: Organization + WebSite (главная), Person (основатель, автор статей),
 *    BlogPosting (записи), FAQPage (видимый FAQ из блоков «Детали» со стилем «Вопрос FAQ»), BreadcrumbList;
 *  — robots.txt: поисковые и ИИ-роботы ответов открыты, роботы обучения — по решению владельца;
 *  — sitemap: только индексируемые URL, lastmod — реальная дата изменения;
 *  — Яндекс Метрика и цели: заявка, звонок, мессенджер;
 *  — 301-редиректы со старых адресов на адреса из ТЗ.
 *
 * Если включен SEO-плагин (Yoast, Rank Math, AIOSEO, SEOPress), мета-теги и общая разметка темы
 * отключаются, чтобы не было дублей; FAQPage и Person тема выводит всегда.
 */

defined( 'ABSPATH' ) || exit;

/* =====================================================================
   Константы проекта
   ===================================================================== */

/** Адреса страниц по ТЗ (раздел 3.3–3.4): ключ → путь. */
function bambika_seo_paths() {
	return array(
		'franchise'   => '/franchise/',
		'conditions'  => '/franchise/conditions/',
		'investments' => '/franchise/investments/',
		'support'     => '/franchise/support/',
		'premises'    => '/franchise/premises/',
		'marketing'   => '/franchise/marketing/',
		'team'        => '/franchise/team/',
		'faq'         => '/franchise/faq/',
		'about'       => '/about/',
		'history'     => '/about/history/',
		'founder'     => '/about/founder/',
		'geography'   => '/about/geography/',
		'cases'       => '/about/cases/',
		'reviews'     => '/about/reviews/',
		'media'       => '/about/media/',
		'blog'        => '/blog/',
		'contacts'    => '/contacts/',
		'request'     => '/contacts/request/',
		'thanks'      => '/contacts/thanks/',
	);
}

/** Карта 301-редиректов: старый адрес → новый (ТЗ, раздел 9). */
function bambika_seo_redirects() {
	return array(
		'/franshiza/'              => '/franchise/',
		'/franshiza/usloviya/'     => '/franchise/conditions/',
		'/franshiza/investicii/'   => '/franchise/investments/',
		'/franshiza/podderzhka/'   => '/franchise/support/',
		'/franshiza/pomeshchenie/' => '/franchise/premises/',
		'/franshiza/marketing/'    => '/franchise/marketing/',
		'/franshiza/personal/'     => '/franchise/team/',
		'/franshiza/faq/'          => '/franchise/faq/',
		'/o-brende/'               => '/about/',
		'/o-brende/istoriya/'      => '/about/history/',
		'/o-brende/osnovatel/'     => '/about/founder/',
		'/o-brende/geografiya/'    => '/about/geography/',
		'/o-brende/kejsy/'         => '/about/cases/',
		'/o-brende/otzyvy/'        => '/about/reviews/',
		'/o-brende/smi/'           => '/about/media/',
		'/kontakty/'               => '/contacts/',
		'/kontakty/spasibo/'       => '/contacts/thanks/',
		'/glavnaya/'               => '/',
	);
}

/** Стоп-слова и шаблонные фразы (ТЗ, раздел 5.3) — для проверки в редакторе. */
function bambika_seo_stop_words() {
	return array( 'широкий спектр', 'лидер рынка', 'под ключ', 'инновационн', 'индивидуальный подход', 'передовые технологии', 'в современном мире', 'играет важную роль', 'важно отметить', 'давайте разберемся', 'уникальн', 'качественн', 'эффективн', 'разнообразный и богатый опыт' );
}

/** Включен ли сторонний SEO-плагин. */
function bambika_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' );
}

/* =====================================================================
   Поля страницы (post meta) — редактируются в панели «SEO и GEO»
   ===================================================================== */

function bambika_seo_meta_fields() {
	return array(
		'bambika_seo_title'       => array( 'string', 'Title' ),
		'bambika_seo_description' => array( 'string', 'Description' ),
		'bambika_seo_keyword'     => array( 'string', 'Основной запрос' ),
		'bambika_geo_prompt'      => array( 'string', 'GEO-промпт' ),
		'bambika_seo_canonical'   => array( 'string', 'Canonical' ),
		'bambika_seo_noindex'     => array( 'boolean', 'noindex' ),
		'bambika_og_image'        => array( 'integer', 'Изображение для соцсетей' ),
		'bambika_seo_status'      => array( 'string', 'Статус страницы' ),
	);
}

add_action( 'init', function () {
	foreach ( array( 'page', 'post' ) as $type ) {
		foreach ( bambika_seo_meta_fields() as $key => $field ) {
			register_post_meta( $type, $key, array(
				'type'              => $field[0],
				'description'       => $field[1],
				'single'            => true,
				'show_in_rest'      => true,
				'default'           => 'boolean' === $field[0] ? false : ( 'integer' === $field[0] ? 0 : '' ),
				'sanitize_callback' => 'boolean' === $field[0] ? 'rest_sanitize_boolean' : ( 'integer' === $field[0] ? 'absint' : 'sanitize_text_field' ),
				'auth_callback'     => function () {
					return current_user_can( 'edit_posts' );
				},
			) );
		}
	}
} );

/* Панель «SEO и GEO» в редакторе: поля + автоматическая самопроверка по ТЗ. */
add_action( 'enqueue_block_editor_assets', function () {
	wp_enqueue_script(
		'bambika-seo-panel',
		get_template_directory_uri() . '/assets/js/editor-seo.js',
		array( 'wp-plugins', 'wp-editor', 'wp-element', 'wp-components', 'wp-data', 'wp-core-data', 'wp-block-editor', 'wp-blocks' ),
		BAMBIKA_VERSION,
		true
	);
	wp_add_inline_script( 'bambika-seo-panel', 'window.BAMBIKA_SEO = ' . wp_json_encode( array(
		'stopWords' => bambika_seo_stop_words(),
		'brand'     => 'Bambika-Club',
	), JSON_UNESCAPED_UNICODE ) . ';', 'before' );
} );

/* =====================================================================
   Данные для мета-тегов
   ===================================================================== */

/** Текущая запись (страница, запись или страница блога). */
function bambika_seo_object_id() {
	if ( is_singular() ) {
		return (int) get_queried_object_id();
	}
	if ( is_home() && get_option( 'page_for_posts' ) ) {
		return (int) get_option( 'page_for_posts' );
	}
	return 0;
}

function bambika_seo_meta( $key, $post_id = 0 ) {
	$post_id = $post_id ? $post_id : bambika_seo_object_id();
	return $post_id ? get_post_meta( $post_id, $key, true ) : '';
}

/** Title страницы: поле «Title» или «Заголовок | Bambika-Club». */
function bambika_seo_title() {
	$custom = trim( (string) bambika_seo_meta( 'bambika_seo_title' ) );
	if ( $custom ) {
		return $custom;
	}
	$id = bambika_seo_object_id();
	if ( $id ) {
		return wp_strip_all_tags( get_the_title( $id ) ) . ' | ' . get_bloginfo( 'name' );
	}
	return wp_get_document_title();
}

/** Description: поле «Description», для записей — отрывок. Пустое поле — тег не выводится. */
function bambika_seo_description() {
	$custom = trim( (string) bambika_seo_meta( 'bambika_seo_description' ) );
	if ( $custom ) {
		return $custom;
	}
	$id = bambika_seo_object_id();
	if ( $id && 'post' === get_post_type( $id ) && has_excerpt( $id ) ) {
		return wp_strip_all_tags( get_the_excerpt( $id ) );
	}
	return '';
}

/** Canonical: свой адрес страницы (self-canonical) или указанный вручную. */
function bambika_seo_canonical() {
	$custom = trim( (string) bambika_seo_meta( 'bambika_seo_canonical' ) );
	if ( $custom ) {
		return $custom;
	}
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	$id = bambika_seo_object_id();
	if ( ! $id ) {
		return '';
	}
	$url   = get_permalink( $id );
	$paged = (int) get_query_var( 'paged' );
	return $paged > 1 ? trailingslashit( $url ) . user_trailingslashit( 'page/' . $paged, 'paged' ) : $url;
}

/** Служебная страница «Спасибо за заявку» и другие noindex-страницы. */
function bambika_seo_is_noindex( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : bambika_seo_object_id();
	if ( ! $post_id ) {
		return false;
	}
	if ( get_post_meta( $post_id, 'bambika_seo_noindex', true ) ) {
		return true;
	}
	$thanks = get_page_by_path( trim( bambika_seo_paths()['thanks'], '/' ) );
	return $thanks && (int) $thanks->ID === (int) $post_id;
}

/** Изображение для соцсетей и разметки: поле → миниатюра → первое изображение в содержимом. */
function bambika_seo_image_id( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : bambika_seo_object_id();
	if ( ! $post_id ) {
		return 0;
	}
	$id = (int) get_post_meta( $post_id, 'bambika_og_image', true );
	if ( ! $id ) {
		$id = (int) get_post_thumbnail_id( $post_id );
	}
	if ( ! $id && preg_match( '/wp-image-(\d+)/', (string) get_post_field( 'post_content', $post_id ), $m ) ) {
		$id = (int) $m[1];
	}
	return $id;
}

/* =====================================================================
   <head>: title, description, robots, canonical, OG
   ===================================================================== */

add_filter( 'document_title_separator', function () {
	return '|';
} );

add_filter( 'pre_get_document_title', function ( $title ) {
	if ( bambika_seo_plugin_active() || ! bambika_seo_object_id() ) {
		return $title;
	}
	return bambika_seo_title();
}, 20 );

add_filter( 'wp_robots', function ( $robots ) {
	if ( bambika_seo_plugin_active() ) {
		return $robots;
	}
	if ( is_search() || is_404() || is_author() || is_date() || bambika_seo_is_noindex() ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
		unset( $robots['max-image-preview'] );
	}
	return $robots;
} );

/* Свой canonical вместо стандартного: для главной, страницы блога и ручного значения. */
add_action( 'wp', function () {
	if ( ! bambika_seo_plugin_active() ) {
		remove_action( 'wp_head', 'rel_canonical' );
	}
} );

add_action( 'wp_head', function () {
	if ( bambika_seo_plugin_active() ) {
		return;
	}
	$out = array();

	$description = bambika_seo_description();
	if ( $description ) {
		$out[] = '<meta name="description" content="' . esc_attr( $description ) . '">';
	}

	$canonical = bambika_seo_noindex_or_404() ? '' : bambika_seo_canonical();
	if ( $canonical ) {
		$out[] = '<link rel="canonical" href="' . esc_url( $canonical ) . '">';
	}

	$verify = array(
		'yandex-verification'      => bambika_opt( 'yandex_verification' ),
		'google-site-verification' => bambika_opt( 'google_verification' ),
	);
	foreach ( $verify as $name => $value ) {
		if ( $value ) {
			$out[] = '<meta name="' . esc_attr( $name ) . '" content="' . esc_attr( $value ) . '">';
		}
	}

	$id = bambika_seo_object_id();
	if ( $id || is_front_page() ) {
		$og = array(
			'og:locale'      => 'ru_RU',
			'og:site_name'   => get_bloginfo( 'name' ),
			'og:type'        => is_singular( 'post' ) ? 'article' : 'website',
			'og:title'       => bambika_seo_title(),
			'og:description' => $description,
			'og:url'         => $canonical ? $canonical : ( $id ? get_permalink( $id ) : home_url( '/' ) ),
		);
		$image_id = bambika_seo_image_id();
		if ( $image_id && ( $img = wp_get_attachment_image_src( $image_id, 'large' ) ) ) {
			$og['og:image']        = $img[0];
			$og['og:image:width']  = $img[1];
			$og['og:image:height'] = $img[2];
			$og['og:image:alt']    = trim( (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true ) );
		}
		if ( is_singular( 'post' ) ) {
			$og['article:published_time'] = get_the_date( 'c', $id );
			$og['article:modified_time']  = get_the_modified_date( 'c', $id );
		}
		foreach ( array_filter( $og, 'strlen' ) as $property => $content ) {
			$out[] = '<meta property="' . esc_attr( $property ) . '" content="' . esc_attr( $content ) . '">';
		}
		$out[] = '<meta name="twitter:card" content="' . ( isset( $og['og:image'] ) ? 'summary_large_image' : 'summary' ) . '">';
	}

	echo implode( "\n", $out ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- экранировано выше
}, 3 );

function bambika_seo_noindex_or_404() {
	return is_404() || is_search() || bambika_seo_is_noindex();
}

/* =====================================================================
   JSON-LD (ТЗ, раздел 7.4): только то, что есть на странице
   ===================================================================== */

function bambika_seo_org_id() {
	return home_url( '/#organization' );
}

function bambika_seo_founder_id() {
	return home_url( bambika_seo_paths()['founder'] . '#person' );
}

/** Ссылки на профили бренда: внешние пункты меню «Подвал: соцсети». */
function bambika_seo_same_as() {
	$links = array();
	foreach ( bambika_menu_tree( 'social' ) as $item ) {
		if ( ! empty( $item['url'] ) && 0 === strpos( $item['url'], 'http' ) && false === strpos( $item['url'], wp_parse_url( home_url(), PHP_URL_HOST ) ) ) {
			$links[] = $item['url'];
		}
	}
	return array_values( array_unique( $links ) );
}

function bambika_seo_logo_url() {
	$id = get_theme_mod( 'custom_logo' );
	$src = $id ? wp_get_attachment_image_url( $id, 'full' ) : '';
	return $src ? $src : get_template_directory_uri() . '/assets/img/logo.svg';
}

function bambika_seo_organization() {
	$org = array(
		'@type' => 'Organization',
		'@id'   => bambika_seo_org_id(),
		'name'  => 'Bambika-Club',
		'url'   => home_url( '/' ),
		'logo'  => array(
			'@type' => 'ImageObject',
			'@id'   => home_url( '/#logo' ),
			'url'   => bambika_seo_logo_url(),
		),
	);
	$same_as = bambika_seo_same_as();
	if ( $same_as ) {
		$org['sameAs'] = $same_as;
	}
	$phone = preg_replace( '/^tel:/', '', bambika_phone_href() );
	if ( strlen( $phone ) > 5 ) {
		$org['contactPoint'] = array(
			'@type'             => 'ContactPoint',
			'telephone'         => $phone,
			'contactType'       => 'sales',
			'areaServed'        => 'RU',
			'availableLanguage' => 'ru',
		);
	}
	$founder = get_page_by_path( trim( bambika_seo_paths()['founder'], '/' ) );
	if ( $founder && 'publish' === $founder->post_status ) {
		$org['founder'] = array( '@id' => bambika_seo_founder_id() );
	}
	return $org;
}

/** Organization для «Контактов»: + почта, адрес офиса, юрлицо и ИНН оператора (из строк «Реквизиты в подвале»). Пустые поля не выводятся. */
function bambika_seo_organization_contacts() {
	$org   = bambika_seo_organization();
	$email = sanitize_email( bambika_opt( 'email' ) );
	if ( $email ) {
		$org['email'] = $email;
		if ( isset( $org['contactPoint'] ) ) {
			$org['contactPoint']['email'] = $email;
		}
	}
	if ( isset( $org['contactPoint'] ) && bambika_opt( 'hours' ) ) {
		$org['contactPoint']['hoursAvailable'] = bambika_opt( 'hours' );
	}
	if ( bambika_opt( 'address' ) ) {
		$org['address'] = array(
			'@type'          => 'PostalAddress',
			'streetAddress'  => bambika_opt( 'address' ),
			'addressCountry' => 'RU',
		);
	}
	foreach ( preg_split( '/\R/u', (string) bambika_opt( 'legal' ) ) as $line ) {
		$line = trim( $line );
		if ( preg_match( '/^(ИП|ООО|АО)\s/u', $line ) ) {
			$org['legalName'] = $line;
		} elseif ( preg_match( '/ИНН\D*(\d{10,12})/u', $line, $m ) ) {
			$org['taxID'] = $m[1];
		}
	}
	return $org;
}

function bambika_seo_person() {
	$person = array(
		'@type'    => 'Person',
		'@id'      => bambika_seo_founder_id(),
		'name'     => bambika_opt( 'founder_name' ),
		'jobTitle' => bambika_opt( 'founder_job' ),
		'worksFor' => array( '@id' => bambika_seo_org_id() ),
	);
	$founder = get_page_by_path( trim( bambika_seo_paths()['founder'], '/' ) );
	if ( $founder && 'publish' === $founder->post_status ) {
		$person['url'] = get_permalink( $founder );
		$image_id      = bambika_seo_image_id( $founder->ID );
		if ( $image_id ) {
			$person['image'] = wp_get_attachment_image_url( $image_id, 'large' );
		}
	}
	if ( bambika_opt( 'founder_award' ) ) {
		$person['award'] = bambika_opt( 'founder_award' );
	}
	$same_as = array_values( array_filter( array_map( 'trim', explode( "\n", (string) bambika_opt( 'founder_same_as' ) ) ) ) );
	if ( $same_as ) {
		$person['sameAs'] = $same_as;
	}
	return array_filter( $person );
}

/** Видимый FAQ: блоки «Детали» со стилем «Вопрос FAQ» → Question / Answer. */
function bambika_seo_faq_items( $blocks ) {
	$items = array();
	foreach ( $blocks as $block ) {
		$class = isset( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';
		if ( 'core/details' === $block['blockName'] && false !== strpos( $class, 'is-style-faq' ) ) {
			$html = render_block( $block );
			if ( preg_match( '#<summary[^>]*>(.*?)</summary>(.*)</details>#s', $html, $m ) ) {
				$question = trim( html_entity_decode( wp_strip_all_tags( $m[1] ), ENT_QUOTES, 'UTF-8' ) );
				$answer   = trim( wp_kses( $m[2], array( 'p' => array(), 'a' => array( 'href' => true ), 'ul' => array(), 'ol' => array(), 'li' => array(), 'strong' => array(), 'b' => array(), 'br' => array() ) ) );
				$answer   = trim( preg_replace( '/\s+/u', ' ', html_entity_decode( $answer, ENT_QUOTES, 'UTF-8' ) ) );
				if ( $question && $answer ) {
					$items[] = array(
						'@type'          => 'Question',
						'name'           => $question,
						'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $answer ),
					);
				}
			}
			continue;
		}
		if ( ! empty( $block['innerBlocks'] ) ) {
			$items = array_merge( $items, bambika_seo_faq_items( $block['innerBlocks'] ) );
		}
	}
	return $items;
}

/** География: названия городов — заголовки строк (th scope="row") таблицы с классом geo-table. */
function bambika_seo_geo_cities( $blocks ) {
	$cities = array();
	foreach ( $blocks as $block ) {
		$class = isset( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';
		if ( 'core/table' === $block['blockName'] && false !== strpos( $class, 'geo-table' ) ) {
			if ( preg_match_all( '#<th[^>]*scope="row"[^>]*>(.*?)</th>#s', $block['innerHTML'], $m ) ) {
				foreach ( $m[1] as $cell ) {
					$name = trim( html_entity_decode( wp_strip_all_tags( $cell ), ENT_QUOTES, 'UTF-8' ) );
					$name = trim( preg_replace( '/[\s\x{00A0}]+/u', ' ', $name ) );
					if ( '' !== $name ) {
						$cities[] = $name;
					}
				}
			}
			continue;
		}
		if ( ! empty( $block['innerBlocks'] ) ) {
			$cities = array_merge( $cities, bambika_seo_geo_cities( $block['innerBlocks'] ) );
		}
	}
	return array_values( array_unique( $cities ) );
}

function bambika_seo_breadcrumb_list() {
	$id = bambika_seo_object_id();
	if ( ! $id || is_front_page() ) {
		return null;
	}
	$items = bambika_breadcrumb_items( $id );
	$list  = array();
	foreach ( $items as $i => $item ) {
		$list[] = array(
			'@type'    => 'ListItem',
			'position' => $i + 1,
			'name'     => wp_strip_all_tags( $item['title'] ),
			'item'     => $item['url'] ? $item['url'] : get_permalink( $id ),
		);
	}
	return array(
		'@type'           => 'BreadcrumbList',
		'@id'             => get_permalink( $id ) . '#breadcrumb',
		'itemListElement' => $list,
	);
}

function bambika_seo_blog_posting( $id ) {
	$post = array(
		'@type'            => 'BlogPosting',
		'@id'              => get_permalink( $id ) . '#article',
		'headline'         => wp_strip_all_tags( get_the_title( $id ) ),
		'description'      => bambika_seo_description(),
		'datePublished'    => get_the_date( 'c', $id ),
		'dateModified'     => get_the_modified_date( 'c', $id ),
		'author'           => array( '@id' => bambika_seo_founder_id() ),
		'publisher'        => array( '@id' => bambika_seo_org_id() ),
		'mainEntityOfPage' => get_permalink( $id ),
		'inLanguage'       => 'ru-RU',
	);
	$image_id = bambika_seo_image_id( $id );
	if ( $image_id ) {
		$post['image'] = wp_get_attachment_image_url( $image_id, 'large' );
	}
	return array_filter( $post );
}

add_action( 'wp_head', function () {
	if ( is_404() || is_search() ) {
		return;
	}
	$plugin = bambika_seo_plugin_active();
	$graph  = array();
	$id     = bambika_seo_object_id();

	if ( ! $plugin ) {
		if ( is_front_page() ) {
			$graph[] = bambika_seo_organization();
			$graph[] = array(
				'@type'      => 'WebSite',
				'@id'        => home_url( '/#website' ),
				'name'       => get_bloginfo( 'name' ),
				'url'        => home_url( '/' ),
				'inLanguage' => 'ru-RU',
				'publisher'  => array( '@id' => bambika_seo_org_id() ),
			);
		}
		if ( is_singular( 'post' ) ) {
			$graph[] = bambika_seo_blog_posting( $id );
			$graph[] = bambika_seo_person();
			$graph[] = array( '@type' => 'Organization', '@id' => bambika_seo_org_id(), 'name' => 'Bambika-Club', 'url' => home_url( '/' ), 'logo' => bambika_seo_logo_url() );
		}
		$crumbs = bambika_seo_breadcrumb_list();
		if ( $crumbs ) {
			$graph[] = $crumbs;
		}
	}

	// Хаб «О бренде» — Organization (ТЗ 4.3: факты о компании, разметка Organization), тот же @id, что на главной.
	if ( ! $plugin && is_page() && $id && trim( bambika_seo_paths()['about'], '/' ) === get_page_uri( $id ) ) {
		$graph[] = bambika_seo_organization();
	}

	// История — Organization с прежним названием (alternateName): связь Bambini-Club и Bambika-Club для поиска и нейросетей (ТЗ 4.3).
	if ( ! $plugin && is_page() && $id && trim( bambika_seo_paths()['history'], '/' ) === get_page_uri( $id ) ) {
		$org                  = bambika_seo_organization();
		$org['alternateName'] = 'Bambini-Club';
		$graph[]              = $org;
	}

	// География — Organization (тот же @id) с areaServed: города из видимой таблицы «geo-table» (ТЗ 4.3: один HTML-список садов).
	if ( ! $plugin && is_page() && $id && trim( bambika_seo_paths()['geography'], '/' ) === get_page_uri( $id ) ) {
		$cities = bambika_seo_geo_cities( parse_blocks( (string) get_post_field( 'post_content', $id ) ) );
		$org    = bambika_seo_organization();
		if ( $cities ) {
			$org['areaServed'] = array_map( function ( $name ) {
				return array( '@type' => 'City', 'name' => $name );
			}, $cities );
		}
		$graph[] = $org;
	}

	// Контакты — ContactPage + Organization (тот же @id) с телефоном, почтой, адресом и реквизитами из «Настроить → Контакты Bambika» (ТЗ 4.5: совпадают с картами и каталогами).
	if ( ! $plugin && is_page() && $id && trim( bambika_seo_paths()['contacts'], '/' ) === get_page_uri( $id ) ) {
		$graph[] = array(
			'@type'      => 'ContactPage',
			'@id'        => get_permalink( $id ) . '#page',
			'url'        => get_permalink( $id ),
			'name'       => wp_strip_all_tags( bambika_seo_title() ),
			'inLanguage' => 'ru-RU',
			'about'      => array( '@id' => bambika_seo_org_id() ),
		);
		$graph[] = bambika_seo_organization_contacts();
	}

	// Страница основателя — ProfilePage + Person (он же автор статей, ТЗ 4.4); описание — из Description страницы.
	if ( is_page() && $id && trim( bambika_seo_paths()['founder'], '/' ) === get_page_uri( $id ) ) {
		$person = bambika_seo_person();
		$desc   = bambika_seo_description();
		if ( $desc ) {
			$person['description'] = $desc;
		}
		$graph[] = array(
			'@type'      => 'ProfilePage',
			'@id'        => get_permalink( $id ) . '#page',
			'url'        => get_permalink( $id ),
			'name'       => wp_strip_all_tags( get_the_title( $id ) ),
			'inLanguage' => 'ru-RU',
			'mainEntity' => array( '@id' => bambika_seo_founder_id() ),
		);
		$graph[] = $person;
	}

	if ( is_singular() && $id ) {
		$faq = bambika_seo_faq_items( parse_blocks( (string) get_post_field( 'post_content', $id ) ) );
		if ( $faq ) {
			$graph[] = array(
				'@type'      => 'FAQPage',
				'@id'        => get_permalink( $id ) . '#faq',
				'mainEntity' => $faq,
			);
		}
	}

	if ( ! $graph ) {
		return;
	}
	echo '<script type="application/ld+json">' . wp_json_encode( array(
		'@context' => 'https://schema.org',
		'@graph'   => array_values( $graph ),
	), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP ) . "</script>\n"; // HEX_TAG: «</script>» в тексте FAQ не закроет тег.
}, 30 );

/* =====================================================================
   robots.txt и sitemap (ТЗ, разделы 7.5 и 9)
   ===================================================================== */

add_filter( 'robots_txt', function ( $output, $public ) {
	if ( ! $public ) {
		return $output;
	}
	// Поисковые роботы и роботы ИИ-ответов открыты: общий блок «User-agent: *» их не ограничивает.
	$lines = array(
		'',
		'# Роботы поиска и ИИ-ответов открыты (ТЗ SEO+GEO, 7.5): YandexBot, Googlebot, OAI-SearchBot,',
		'# ChatGPT-User, PerplexityBot, Perplexity-User, Claude-SearchBot, Claude-User.',
	);
	if ( bambika_opt( 'block_ai_training' ) ) {
		$lines[] = '# Роботы обучения моделей закрыты по решению владельца.';
		foreach ( array( 'GPTBot', 'ClaudeBot', 'Google-Extended' ) as $bot ) {
			$lines[] = 'User-agent: ' . $bot;
		}
		$lines[] = 'Disallow: /';
	}
	return rtrim( $output ) . "\n" . implode( "\n", $lines ) . "\n";
}, 20, 2 );

/* Sitemap: без пользователей, без noindex-страниц, с реальной датой изменения. */
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}, 10, 2 );

add_filter( 'wp_sitemaps_taxonomies', function ( $taxonomies ) {
	unset( $taxonomies['post_tag'], $taxonomies['post_format'] );
	return $taxonomies;
} );

add_filter( 'wp_sitemaps_posts_query_args', function ( $args ) {
	$args['meta_query'] = array(
		'relation' => 'OR',
		array( 'key' => 'bambika_seo_noindex', 'compare' => 'NOT EXISTS' ),
		array( 'key' => 'bambika_seo_noindex', 'value' => '1', 'compare' => '!=' ),
	);
	$thanks = get_page_by_path( trim( bambika_seo_paths()['thanks'], '/' ) );
	if ( $thanks ) {
		$args['post__not_in'] = array_merge( isset( $args['post__not_in'] ) ? (array) $args['post__not_in'] : array(), array( $thanks->ID ) );
	}
	return $args;
} );

add_filter( 'wp_sitemaps_posts_entry', function ( $entry, $post ) {
	$entry['lastmod'] = get_post_modified_time( 'c', true, $post );
	return $entry;
}, 10, 2 );

/* =====================================================================
   Яндекс Метрика и цели (ТЗ, раздел 9: заявка, звонок, финмодель, презентация)
   ===================================================================== */

add_action( 'wp_head', function () {
	$id = preg_replace( '/\D+/', '', (string) bambika_opt( 'metrika_id' ) );
	if ( ! $id || is_user_logged_in() ) {
		return;
	}
	?>
<script>
window.BAMBIKA_YM_ID=<?php echo (int) $id; ?>;
(function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};m[i].l=1*new Date();for(var j=0;j<document.scripts.length;j++){if(document.scripts[j].src===r){return;}}k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})(window,document,'script','https://mc.yandex.ru/metrika/tag.js','ym');
ym(<?php echo (int) $id; ?>,'init',{clickmap:true,trackLinks:true,accurateTrackBounce:true,webvisor:true});
</script>
<noscript><div><img src="https://mc.yandex.ru/watch/<?php echo (int) $id; ?>" style="position:absolute;left:-9999px" alt=""></div></noscript>
	<?php
}, 4 );

/* =====================================================================
   URL латиницей (ТЗ, раздел 6): кириллица в адресе → транслитерация
   ===================================================================== */

add_filter( 'sanitize_title', function ( $title, $raw_title = '', $context = 'display' ) {
	if ( 'save' !== $context || ! preg_match( '/[а-яё]/iu', (string) $raw_title ) ) {
		return $title;
	}
	$map = array(
		'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd', 'е' => 'e', 'ё' => 'e', 'ж' => 'zh', 'з' => 'z', 'и' => 'i',
		'й' => 'j', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n', 'о' => 'o', 'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't',
		'у' => 'u', 'ф' => 'f', 'х' => 'h', 'ц' => 'c', 'ч' => 'ch', 'ш' => 'sh', 'щ' => 'shch', 'ъ' => '', 'ы' => 'y', 'ь' => '',
		'э' => 'e', 'ю' => 'yu', 'я' => 'ya',
	);
	$latin = strtr( mb_strtolower( (string) $raw_title, 'UTF-8' ), $map );
	return sanitize_title_with_dashes( $latin, '', 'save' );
}, 9, 3 );

/* =====================================================================
   301-редиректы со старых адресов
   ===================================================================== */

add_action( 'template_redirect', function () {
	if ( ! is_404() ) {
		return;
	}
	$path = wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	$path = trailingslashit( '/' . trim( rawurldecode( (string) $path ), '/' ) );
	$map  = bambika_seo_redirects();
	if ( isset( $map[ $path ] ) ) {
		wp_safe_redirect( home_url( $map[ $path ] ), 301, 'Bambika SEO' );
		exit;
	}
}, 0 ); // Раньше redirect_canonical(): иначе угадывание адреса для 404 уводит старые URL на главную.

/* =====================================================================
   Настройки: Внешний вид → Настроить → «SEO и аналитика Bambika»
   ===================================================================== */

add_filter( 'bambika_option_defaults', function ( $defaults ) {
	return array_merge( $defaults, array(
		'metrika_id'          => '',
		'yandex_verification' => '',
		'google_verification' => '',
		'block_ai_training'   => false,
		'founder_name'        => 'Дарья Сергеева',
		'founder_job'         => 'Основатель сети детских садов Bambika-Club',
		'founder_same_as'     => '',
		'founder_award'       => 'Человек года 2024 в сфере франчайзинга',
	) );
} );

add_action( 'customize_register', function ( WP_Customize_Manager $wp_customize ) {
	$wp_customize->add_section( 'bambika_seo', array(
		'title'       => 'SEO и аналитика Bambika',
		'priority'    => 31,
		'description' => 'Title и Description каждой страницы — в редакторе страницы, панель «SEO и GEO».',
	) );
	$fields = array(
		'metrika_id'          => array( 'Номер счетчика Яндекс Метрики', 'text', 'sanitize_text_field', 'Цели: lead (заявка), call (звонок), messenger (WhatsApp или Telegram).' ),
		'yandex_verification' => array( 'Код подтверждения Яндекс Вебмастера', 'text', 'sanitize_text_field', 'Значение content из мета-тега yandex-verification.' ),
		'google_verification' => array( 'Код подтверждения Google Search Console', 'text', 'sanitize_text_field', 'Значение content из мета-тега google-site-verification.' ),
		'block_ai_training'   => array( 'Закрыть роботов обучения ИИ (GPTBot, ClaudeBot, Google-Extended)', 'checkbox', 'rest_sanitize_boolean', 'Решение владельца. Роботы поиска и ИИ-ответов остаются открыты.' ),
		'founder_name'        => array( 'Основатель: имя (разметка Person, автор статей)', 'text', 'sanitize_text_field', '' ),
		'founder_job'         => array( 'Основатель: должность', 'text', 'sanitize_text_field', '' ),
		'founder_same_as'     => array( 'Основатель: ссылки на профили и публикации (по одной в строке)', 'textarea', 'sanitize_textarea_field', '' ),
		'founder_award'       => array( 'Основатель: награда (разметка Person)', 'text', 'sanitize_text_field', 'Только подтвержденная награда, как на странице основателя.' ),
	);
	$defaults = bambika_option_defaults();
	foreach ( $fields as $key => $field ) {
		$wp_customize->add_setting( 'bambika_' . $key, array(
			'default'           => $defaults[ $key ],
			'sanitize_callback' => $field[2],
		) );
		$wp_customize->add_control( 'bambika_' . $key, array(
			'label'       => $field[0],
			'description' => $field[3],
			'section'     => 'bambika_seo',
			'type'        => $field[1],
		) );
	}
} );
