<?php
/**
 * Страница. Все содержимое — блоки Gutenberg (секции-паттерны темы).
 * Используется и для главной, если она назначена статической страницей.
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>
</main>
<?php
get_footer();
