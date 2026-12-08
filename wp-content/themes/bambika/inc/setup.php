<?php
/**
 * Поддержка возможностей, ресурсы, стили блоков.
 */

defined( 'ABSPATH' ) || exit;

const BAMBIKA_FONTS_URL = 'https://fonts.googleapis.com/css2?family=Montserrat+Alternates:wght@600;700&family=Montserrat:wght@400;500;600;700;800&display=swap';

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'bambika', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'custom-logo', array( 'height' => 108, 'width' => 143, 'flex-height' => true, 'flex-width' => true ) );

	// Редактор выглядит как сайт: те же шрифты, токены и стили компонентов.
	add_theme_support( 'editor-styles' );
	add_editor_style( array( BAMBIKA_FONTS_URL, 'assets/css/main.css', 'assets/css/wp.css', 'assets/css/editor.css' ) );

	// Паттерны собираются из блоков темы, а не из каталога WordPress.org.
	remove_theme_support( 'core-block-patterns' );

	register_nav_menus( array(
		'primary'   => 'Шапка: основное меню',
		'footer'    => 'Подвал: разделы',
		'documents' => 'Подвал: документы',
		'social'    => 'Подвал: соцсети',
	) );
} );

/* ---------- Стили и скрипты сайта ---------- */
add_action( 'wp_enqueue_scripts', function () {
	$uri = get_template_directory_uri();
	$ver = BAMBIKA_VERSION;

	wp_enqueue_style( 'bambika-fonts', BAMBIKA_FONTS_URL, array(), null );
	wp_enqueue_style( 'bambika-main', $uri . '/assets/css/main.css', array( 'bambika-fonts' ), $ver );
	wp_enqueue_style( 'bambika-wp', $uri . '/assets/css/wp.css', array( 'bambika-main' ), $ver );

	wp_enqueue_script( 'bambika-main', $uri . '/assets/js/main.js', array(), $ver, array( 'strategy' => 'defer', 'in_footer' => false ) );

	// Классическим темам WordPress добавляет свои стили кнопок — у темы они свои.
	wp_dequeue_style( 'classic-theme-styles' );
}, 20 );

/* Класс .js до отрисовки — для анимаций появления без мигания. */
add_action( 'wp_head', function () {
	echo "<script>document.documentElement.classList.add('js')</script>\n";
}, 1 );

add_action( 'wp_head', function () {
	echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
	echo '<meta name="theme-color" content="#703090">' . "\n";
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" href="' . esc_url( get_template_directory_uri() . '/assets/img/logo.svg' ) . '" type="image/svg+xml">' . "\n";
	}
}, 2 );

/* ---------- Редактор ---------- */
add_action( 'enqueue_block_editor_assets', function () {
	wp_enqueue_script(
		'bambika-formats',
		get_template_directory_uri() . '/assets/js/editor-formats.js',
		array( 'wp-rich-text', 'wp-element', 'wp-block-editor', 'wp-components' ),
		BAMBIKA_VERSION,
		true
	);
} );

/* ---------- Стили блоков: выбираются в панели «Стили» у блока ---------- */
add_action( 'init', function () {
	$styles = array(
		'core/button'    => array(
			'gold'   => 'Золотая',
			'purple' => 'Фиолетовая',
			'arrow'  => 'Ссылка со стрелкой',
			'glass'  => 'Прозрачная (на видео)',
		),
		'core/paragraph' => array(
			'arrow-link' => 'Ссылка со стрелкой',
		),
		'core/table'     => array(
			'roles'   => 'Роли сторон',
			'compare'   => 'Сравнение пакетов',
			'scenarios' => 'Сценарии модели',
		),
		'core/details'   => array(
			'faq' => 'Вопрос FAQ',
		),
		'core/list'      => array(
			'checks' => 'Галочки',
		),
	);
	foreach ( $styles as $block => $variants ) {
		foreach ( $variants as $name => $label ) {
			register_block_style( $block, array( 'name' => $name, 'label' => $label ) );
		}
	}

	register_block_pattern_category( 'bambika-home', array( 'label' => 'Bambika · Главная' ) );
	register_block_pattern_category( 'bambika-franchise', array( 'label' => 'Bambika · Франшиза' ) );
	register_block_pattern_category( 'bambika-about', array( 'label' => 'Bambika · О бренде' ) );
	register_block_pattern_category( 'bambika-common', array( 'label' => 'Bambika · Общие секции' ) );
	register_block_pattern_category( 'bambika-contacts', array( 'label' => 'Bambika · Контакты' ) );
	register_block_pattern_category( 'bambika-legal', array( 'label' => 'Bambika · Документы' ) );
} );

/* Убрать префикс «Рубрика:»/«Архивы:» не нужно — архивов пока нет. Без комментариев на страницах. */
add_filter( 'comments_open', function ( $open, $post_id ) {
	return 'page' === get_post_type( $post_id ) ? false : $open;
}, 10, 2 );

/**
 * Светлая шапка-капсула на страницах со светлым первым экраном (эскизы первых экранов, тема 1.3):
 * класс has-light-hero, если первый экран — вариант page-hero--*, кроме фиолетового page-hero--dark.
 */
add_filter( 'body_class', function ( $classes ) {
	if ( is_singular() ) {
		$content = (string) get_post_field( 'post_content', get_queried_object_id() );
		// Редактор может сохранить «--» в атрибутах блока как \u002d\u002d — учитываем обе записи.
		if ( preg_match( '/className":"page-hero page-hero(?:--|\\\\u002d\\\\u002d)([a-z]+)/', $content, $m ) && 'dark' !== $m[1] ) {
			$classes[] = 'has-light-hero';
		}
		// «Спасибо за заявку»: формы на странице нет — кнопка «Получить презентацию» (#lead) в шапке и внизу экрана скрыта.
		if ( is_page() && 'contacts/thanks' === get_page_uri( get_queried_object_id() ) ) {
			$classes[] = 'is-thanks-page';
		}
	}
	return $classes;
} );
