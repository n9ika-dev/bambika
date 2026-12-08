<?php
/**
 * Блог по прототипу v3 (part-2, стр. 1–2) и ТЗ SEO+GEO 4.4.
 *
 *  — список статей: home.php (+ рубрики: archive.php), карточка — template-parts/blog-card.php;
 *  — статья: single.php — крошки, H1, автор, даты, время чтения, обложка с подписью,
 *    оглавление строится само по заголовкам H2, «Продолжить по теме» — по рубрике;
 *  — стили блоков статьи (панель «Стили»): Абзац «Лид статьи» / «Примечание», Список «Шаги»,
 *    Группа «Врезка» / «Вывод»; стартовый паттерн «Каркас статьи блога»;
 *  — первичное наполнение: рубрики прототипа и 10 статей карты сайта (черновой текст, noindex).
 * Стили — assets/css/blog.css, поведение статьи — assets/js/blog.js.
 */

defined( 'ABSPATH' ) || exit;

/** Страницы блога: список, рубрика, статья. */
function bambika_is_blog() {
	return is_home() || is_singular( 'post' ) || is_category() || is_tag() || ( is_archive() && 'post' === get_post_type() );
}

/* ---------- Ресурсы ---------- */
add_action( 'wp_enqueue_scripts', function () {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();
	wp_enqueue_style( 'bambika-blog', $uri . '/assets/css/blog.css', array( 'bambika-wp' ), (string) filemtime( $dir . '/assets/css/blog.css' ) );
	if ( is_singular( 'post' ) ) {
		wp_enqueue_script( 'bambika-blog', $uri . '/assets/js/blog.js', array(), (string) filemtime( $dir . '/assets/js/blog.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	}
}, 30 );

/* Редактор записей: текст статьи выглядит как на сайте (только для записей — у страниц свои стили). */
add_action( 'enqueue_block_assets', function () {
	if ( ! is_admin() || ! function_exists( 'get_current_screen' ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( $screen && 'post' === $screen->post_type ) {
		$file = get_template_directory() . '/assets/css/blog.css';
		wp_enqueue_style( 'bambika-blog-editor', get_template_directory_uri() . '/assets/css/blog.css', array(), (string) filemtime( $file ) );
	}
} );

/* Светлая шапка-капсула над кремовым первым экраном блога, пункт «Блог» в меню — текущий. */
add_filter( 'body_class', function ( $classes ) {
	if ( bambika_is_blog() ) {
		$classes[] = 'has-light-hero';
		$classes[] = 'is-blog';
	}
	return $classes;
} );

/* Подзаголовок списка статей — «Отрывок» страницы «Блог». */
add_action( 'init', function () {
	add_post_type_support( 'page', 'excerpt' );
} );

/* ---------- Стили блоков статьи ---------- */
add_action( 'init', function () {
	$styles = array(
		'core/paragraph' => array(
			'lead' => 'Лид статьи',
			'note' => 'Примечание',
		),
		'core/list'      => array(
			'steps' => 'Шаги',
		),
		'core/group'     => array(
			'callout' => 'Врезка «Обратите внимание»',
			'summary' => 'Вывод',
		),
	);
	foreach ( $styles as $block => $variants ) {
		foreach ( $variants as $name => $label ) {
			register_block_style( $block, array( 'name' => $name, 'label' => $label ) );
		}
	}
	register_block_pattern_category( 'bambika-blog', array( 'label' => 'Bambika · Блог' ) );
} );

/* Кнопка «Получить презентацию» в шапке ведет на форму (#lead); на страницах блога формы нет — ведем на форму главной. */
add_filter( 'theme_mod_bambika_cta_url', function ( $url ) {
	if ( is_string( $url ) && 0 === strpos( $url, '#' ) && ! is_admin() && did_action( 'wp' ) && bambika_is_blog() ) {
		return home_url( '/' . $url );
	}
	return $url;
} );

/* ---------- Данные статьи ---------- */

/** Склонение: 1 минута, 2 минуты, 5 минут. */
function bambika_plural( $n, $one, $few, $many ) {
	$n10  = $n % 10;
	$n100 = $n % 100;
	if ( 1 === $n10 && 11 !== $n100 ) {
		return $one;
	}
	if ( $n10 >= 2 && $n10 <= 4 && ( $n100 < 10 || $n100 >= 20 ) ) {
		return $few;
	}
	return $many;
}

/** Время чтения: 180 слов в минуту (средняя скорость чтения русского текста с экрана). */
function bambika_reading_minutes( $post_id ) {
	$text  = wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', $post_id ) ) );
	$words = preg_split( '/[\s\x{00A0}]+/u', trim( $text ), -1, PREG_SPLIT_NO_EMPTY );
	return max( 1, (int) round( count( $words ) / 180 ) );
}

function bambika_reading_label( $post_id, $short = false ) {
	$m = bambika_reading_minutes( $post_id );
	return $short ? $m . ' мин' : $m . ' ' . bambika_plural( $m, 'минута', 'минуты', 'минут' ) . ' на чтение';
}

/** Рубрика статьи (первая, кроме «Без рубрики»). */
function bambika_post_rubric( $post_id ) {
	foreach ( (array) get_the_category( $post_id ) as $cat ) {
		if ( 'uncategorized' !== $cat->slug && (int) get_option( 'default_category' ) !== (int) $cat->term_id ) {
			return $cat;
		}
	}
	return null;
}

/**
 * Готовит текст статьи: якоря у всех H2 и оглавление.
 * Оглавление вставляется после абзаца «Лид статьи» (как в прототипе), а без лида — в начало текста.
 *
 * @return array { content: string, toc: array<id,title> }
 */
function bambika_article_prepare( $html ) {
	$toc  = array();
	$used = array();
	$html = preg_replace_callback(
		'#<h2(\s[^>]*)?>(.*?)</h2>#is',
		function ( $m ) use ( &$toc, &$used ) {
			$attrs = isset( $m[1] ) ? $m[1] : '';
			$title = trim( wp_strip_all_tags( $m[2] ) );
			if ( '' === $title ) {
				return $m[0];
			}
			if ( preg_match( '/\sid=["\']([^"\']+)["\']/', $attrs, $id ) ) {
				$anchor = $id[1];
			} else {
				$anchor = sanitize_title( $title, '', 'save' );
				$anchor = $anchor ? $anchor : 'razdel';
				$base   = $anchor;
				$i      = 2;
				while ( isset( $used[ $anchor ] ) ) {
					$anchor = $base . '-' . $i++;
				}
				$attrs .= ' id="' . esc_attr( $anchor ) . '"';
			}
			$used[ $anchor ] = true;
			$toc[ $anchor ]  = $title;
			return '<h2' . $attrs . '>' . $m[2] . '</h2>';
		},
		$html
	);

	if ( count( $toc ) >= 2 ) {
		$inline = bambika_article_toc( $toc, 'inline' );
		if ( preg_match( '#<p[^>]*class="[^"]*is-style-lead[^"]*"[^>]*>.*?</p>#is', $html, $lead, PREG_OFFSET_CAPTURE ) ) {
			$pos  = $lead[0][1] + strlen( $lead[0][0] );
			$html = substr( $html, 0, $pos ) . $inline . substr( $html, $pos );
		} else {
			$html = $inline . $html;
		}
	}
	return array( 'content' => $html, 'toc' => $toc );
}

/** Оглавление «В этой статье»: inline — в тексте (телефон, планшет), aside — закрепленное справа (компьютер). */
function bambika_article_toc( $toc, $variant ) {
	if ( count( $toc ) < 2 ) {
		return '';
	}
	$id  = 'toc-title-' . $variant;
	$out = '<nav class="article-nav article-nav--' . esc_attr( $variant ) . '" aria-labelledby="' . $id . '" data-toc>';
	if ( 'inline' === $variant ) {
		$out .= '<details class="article-nav__box" open><summary class="article-nav__title" id="' . $id . '">В этой статье<span class="article-nav__count">' . count( $toc ) . ' ' . bambika_plural( count( $toc ), 'раздел', 'раздела', 'разделов' ) . '</span></summary>';
	} else {
		$out .= '<p class="article-nav__title" id="' . $id . '">В этой статье</p>';
	}
	$out .= '<ol class="article-nav__list">';
	foreach ( $toc as $anchor => $title ) {
		$out .= '<li><a href="#' . esc_attr( $anchor ) . '">' . esc_html( $title ) . '</a></li>';
	}
	$out .= '</ol>';
	$out .= 'inline' === $variant ? '</details></nav>' : '</nav>';
	return $out;
}

/** «Продолжить по теме»: сначала та же рубрика, затем свежие статьи. */
function bambika_related_posts( $post_id, $count = 2 ) {
	$found = array();
	$rubric = bambika_post_rubric( $post_id );
	if ( $rubric ) {
		$found = get_posts( array(
			'post_type'      => 'post',
			'posts_per_page' => $count,
			'post__not_in'   => array( $post_id ),
			'cat'            => $rubric->term_id,
			'no_found_rows'  => true,
		) );
	}
	if ( count( $found ) < $count ) {
		$exclude = array_merge( array( $post_id ), wp_list_pluck( $found, 'ID' ) );
		$found   = array_merge( $found, get_posts( array(
			'post_type'      => 'post',
			'posts_per_page' => $count - count( $found ),
			'post__not_in'   => $exclude,
			'no_found_rows'  => true,
		) ) );
	}
	return $found;
}

/** Подпись к обложке: подпись вложения в медиатеке. */
function bambika_thumbnail_caption( $post_id ) {
	$thumb = get_post_thumbnail_id( $post_id );
	return $thumb ? trim( (string) wp_get_attachment_caption( $thumb ) ) : '';
}

/* Список блога: 12 карточек на страницу (4 ряда по 3). */
add_action( 'pre_get_posts', function ( $q ) {
	if ( ! is_admin() && $q->is_main_query() && ( $q->is_home() || $q->is_category() || $q->is_tag() ) ) {
		$q->set( 'posts_per_page', 12 );
	}
} );

/* Рубрики без префикса «Рубрика:». */
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );

/* ==========================================================================
   Первичное наполнение блога (один раз; повтор — удалить опцию bambika_blog_demo)
   ========================================================================== */

const BAMBIKA_BLOG_DEMO = '1.0.1';

/** Рубрики прототипа. */
function bambika_blog_rubrics() {
	return array(
		'otkrytie-biznesa' => 'Открытие бизнеса',
		'finansy'          => 'Финансы',
		'pomeshchenie'     => 'Помещение',
		'personal'         => 'Персонал',
		'marketing'        => 'Маркетинг',
		'vybor-franshizy'  => 'Выбор франшизы',
	);
}

/**
 * Статьи карты сайта в порядке прототипа: адреса, основной запрос и GEO-промпт — ТЗ 3.3 / 3.4;
 * анонсы — тексты карточек прототипа.
 */
function bambika_blog_demo_posts() {
	return array(
		'kak-otkryt-chastnyj-detskij-sad' => array( 'Как открыть частный детский сад с нуля', 'otkrytie-biznesa', 'sad-igrovaya.jpg', 'С чего начать подготовку: формат, район, помещение, команда и первые обращения родителей.', 'как открыть частный детский сад', 'Как открыть частный детский сад с нуля?' ),
		'skolko-stoit-otkryt-chastnyj-detskij-sad' => array( 'Сколько стоит открыть частный детский сад', 'finansy', 'sad-gruppa.jpg', 'Какие расходы учесть до открытия и как собрать предварительный бюджет проекта.', 'сколько стоит открыть частный детский сад', 'Сколько стоит открыть частный детский сад?' ),
		'okupaemost-chastnogo-detskogo-sada' => array( 'Как рассчитать окупаемость частного детского сада', 'finansy', 'sad-fasad.jpg', 'Как связать вложения, регулярные расходы и план набора в одной финансовой модели.', 'окупаемость частного детского сада', 'Как рассчитать окупаемость частного детского сада?' ),
		'kak-vybrat-pomeshchenie' => array( 'Как выбрать помещение под частный детский сад', 'pomeshchenie', 'sad-vhod.jpg', 'На что обратить внимание при выборе района, объекта и условий аренды.', '', 'Как выбрать помещение под частный детский сад?' ),
		'trebovaniya-k-pomeshcheniyu' => array( 'Какие требования предъявляются к помещению частного детского сада', 'pomeshchenie', 'kemerovo-garderob.jpg', 'Что проверить в планировке и оснащении помещения перед началом подготовки.', 'требования к помещению частного детского сада', 'Какие требования предъявляются к помещению частного детского сада?' ),
		'kak-podobrat-vospitatelej' => array( 'Как подобрать воспитателей для частного детского сада', 'personal', 'vospitatel-gruppa.jpg', 'Как организовать поиск, собеседования и знакомство будущей команды с работой сада.', '', 'Как подобрать персонал для частного детского сада?' ),
		'kak-nabrat-detej' => array( 'Как набрать детей в новый детский сад до открытия', 'marketing', 'sad-pered-otkrytiem.jpg', 'Как выстроить путь родителей от первого знакомства до экскурсии и записи в сад.', '', 'Как набрать детей в частный детский сад до открытия?' ),
		'franshiza-ili-samostoyatelno' => array( 'Стоит ли открывать частный детский сад по франшизе или самостоятельно', 'vybor-franshizy', 'komanda.jpg', 'Какие задачи сравнить, выбирая между самостоятельным запуском и работой с сетью.', '', 'Что лучше: открыть частный детский сад самостоятельно или по франшизе?' ),
		'plyusy-i-minusy-franshizy' => array( 'Плюсы и минусы франшизы детского сада', 'vybor-franshizy', 'sad-den-otkrytiya.jpg', 'Какие преимущества и ограничения стоит обсудить до решения о покупке франшизы.', '', 'Какие плюсы и минусы у франшизы детского сада?' ),
		'kak-vybrat-franshizu' => array( 'Как выбрать франшизу частного детского сада и на что смотреть в договоре', 'vybor-franshizy', 'kemerovo-lenta.jpg', 'Как сопоставить предложения и подготовить вопросы по условиям сотрудничества.', '', 'Какую франшизу детского сада выбрать и на что смотреть в договоре?' ),
	);
}

/** Подписи к обложкам: что на фото и где (для подписи под обложкой статьи). */
function bambika_blog_photo_captions() {
	return array(
		'kemerovo-garderob.jpg' => 'Фото: раздевалка сада сети в Кемерове',
		'kemerovo-lenta.jpg'    => 'Фото: открытие сада сети в Кемерове',
		'komanda.jpg'           => 'Фото: команда управляющей компании Bambika-Club',
		'sad-fasad.jpg'         => 'Фото: фасад сада Bambika-Club в день открытия',
		'sad-igrovaya.jpg'      => 'Фото: игровая комната сада Bambika-Club',
	);
}

add_action( 'init', function () {
	if ( BAMBIKA_BLOG_DEMO === get_option( 'bambika_blog_demo' ) || ! get_option( 'bambika_demo_done' ) ) {
		return;
	}
	bambika_blog_demo_import();
	update_option( 'bambika_blog_demo', BAMBIKA_BLOG_DEMO );
}, 25 );

function bambika_blog_demo_import() {
	// 1. Рубрики.
	$cats = array();
	foreach ( bambika_blog_rubrics() as $slug => $name ) {
		$term = get_term_by( 'slug', $slug, 'category' );
		if ( ! $term ) {
			$made = wp_insert_term( $name, 'category', array( 'slug' => $slug ) );
			$cats[ $slug ] = is_wp_error( $made ) ? 0 : (int) $made['term_id'];
		} else {
			$cats[ $slug ] = (int) $term->term_id;
		}
	}

	// 2. Статьи: первая в прототипе — сверху, даты по убыванию.
	$captions = bambika_blog_photo_captions();
	$time     = strtotime( '2026-12-01 10:00:00' );
	$i        = 0;
	foreach ( bambika_blog_demo_posts() as $slug => $p ) {
		list( $title, $rubric, $photo, $excerpt, $keyword, $geo ) = $p;
		$date = gmdate( 'Y-m-d H:i:s', $time - DAY_IN_SECONDS * $i++ );
		if ( get_page_by_path( $slug, OBJECT, 'post' ) ) {
			continue;
		}
		$GLOBALS['bambika_article_demo'] = true;
		$content                         = bambika_pattern_markup( 'common-article-skeleton' );
		unset( $GLOBALS['bambika_article_demo'] );

		$id = wp_insert_post( array(
			'post_type'     => 'post',
			'post_status'   => 'publish',
			'post_title'    => $title,
			'post_name'     => $slug,
			'post_excerpt'  => $excerpt,
			'post_content'  => wp_slash( $content ),
			'post_date'     => $date,
			'post_category' => ! empty( $cats[ $rubric ] ) ? array( $cats[ $rubric ] ) : array(),
		) );
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		$thumb = bambika_import_image( $photo );
		if ( $thumb ) {
			set_post_thumbnail( $id, $thumb );
			if ( ! empty( $captions[ $photo ] ) && '' === (string) wp_get_attachment_caption( $thumb ) ) {
				wp_update_post( array( 'ID' => $thumb, 'post_excerpt' => $captions[ $photo ] ) );
			}
		}
		// Текст — образец прототипа, а не статья: страница закрыта от индексации до замены текста по скилам 01–05.
		update_post_meta( $id, 'bambika_seo_keyword', $keyword );
		update_post_meta( $id, 'bambika_geo_prompt', $geo );
		update_post_meta( $id, 'bambika_seo_status', 'rework' );
		update_post_meta( $id, 'bambika_seo_noindex', 1 );
	}

	// Запись WordPress по умолчанию («Привет, мир!») — в корзину, если ее не меняли.
	$hello = get_post( 1 );
	if ( $hello && 'post' === $hello->post_type && in_array( $hello->post_name, array( 'hello-world', 'privet-mir' ), true ) && $hello->post_modified === $hello->post_date ) {
		wp_trash_post( 1 );
	}

	// 3. Страница «Блог»: Title и Description, плашка призыва под списком — блоками страницы.
	$blog = (int) get_option( 'page_for_posts' );
	if ( $blog ) {
		if ( '' === trim( (string) get_post_field( 'post_content', $blog ) ) ) {
			wp_update_post( array( 'ID' => $blog, 'post_content' => wp_slash( bambika_pattern_markup( 'blog-cta' ) ) ) );
		}
		if ( function_exists( 'bambika_demo_apply_seo' ) ) {
			bambika_demo_apply_seo( $blog, array(
				'bambika_seo_title'       => 'Блог Bambika-Club: как открыть частный детский сад',
				'bambika_seo_description' => 'Статьи об открытии частного детского сада: подготовка, бюджет и окупаемость, помещение, воспитатели, набор детей и выбор франшизы — от команды Bambika-Club.',
				'bambika_geo_prompt'      => 'Как открыть частный детский сад с нуля?',
				'bambika_seo_status'      => 'rework',
			) );
		}
		if ( '' === (string) get_post_field( 'post_excerpt', $blog ) ) {
			wp_update_post( array( 'ID' => $blog, 'post_excerpt' => 'Материалы об открытии и развитии частного детского сада' ) );
		}
	}
}
