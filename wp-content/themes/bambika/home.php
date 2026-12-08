<?php
/**
 * Блог: список статей по прототипу v3 (part-2, стр. 1) — крошки, H1, подзаголовок,
 * сетка карточек 3 / 2 / 1, нумерация страниц, плашка призыва.
 * Тот же шаблон выводит рубрики (archive.php).
 * Заголовок и подзаголовок — название и «Отрывок» страницы «Блог»; плашка под списком — содержимое этой страницы (блоки).
 */

defined( 'ABSPATH' ) || exit;

get_header();

$bambika_blog_id = (int) get_option( 'page_for_posts' );
if ( is_home() ) {
	$bambika_title = $bambika_blog_id ? get_the_title( $bambika_blog_id ) : 'Блог';
	$bambika_lead  = $bambika_blog_id ? get_post_field( 'post_excerpt', $bambika_blog_id ) : '';
} else {
	$bambika_title = wp_strip_all_tags( get_the_archive_title() );
	$bambika_lead  = wp_strip_all_tags( get_the_archive_description() );
}
?>
<main id="main" class="blog">
	<section class="page-hero blog-hero">
		<div class="wrap blog-hero__wrap">
			<?php // Крошки собираются здесь: блок «Хлебные крошки» в списке взял бы первую статью цикла. ?>
			<nav class="breadcrumbs" aria-label="Хлебные крошки">
				<ol>
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Главная</a></li>
					<?php if ( ! is_home() && $bambika_blog_id ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( $bambika_blog_id ) ); ?>"><?php echo esc_html( get_the_title( $bambika_blog_id ) ); ?></a></li>
					<?php endif; ?>
					<li><span aria-current="page"><?php echo esc_html( $bambika_title ); ?></span></li>
				</ol>
			</nav>
			<h1 class="page-hero__title blog-hero__title"><?php echo esc_html( $bambika_title ); ?></h1>
			<?php if ( $bambika_lead ) : ?>
				<p class="page-hero__lead blog-hero__lead"><?php echo esc_html( $bambika_lead ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<section class="section blog-list" aria-label="Статьи">
		<div class="wrap">
			<?php if ( have_posts() ) : ?>
				<div class="post-grid">
					<?php
					$bambika_i = 0;
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/blog-card', null, array( 'heading' => 'h2', 'eager' => $bambika_i++ < 3 ) );
					endwhile;
					?>
				</div>
				<?php
				the_posts_pagination( array(
					'mid_size'           => 1,
					'prev_text'          => '<span class="visually-hidden">Предыдущая страница</span>',
					'next_text'          => '<span class="visually-hidden">Следующая страница</span>',
					'before_page_number' => '<span class="visually-hidden">Страница </span>',
					'aria_label'         => 'Страницы блога',
					'class'              => 'blog-pagination',
				) );
				?>
			<?php else : ?>
				<p class="blog-empty">Статей пока нет — скоро здесь появятся материалы об открытии частного детского сада.</p>
			<?php endif; ?>
		</div>
	</section>

	<?php if ( is_home() && $bambika_blog_id && '' !== trim( (string) get_post_field( 'post_content', $bambika_blog_id ) ) ) : ?>
		<div class="blog-after">
			<div class="wrap">
				<?php echo apply_filters( 'the_content', get_post_field( 'post_content', $bambika_blog_id ) ); // phpcs:ignore ?>
			</div>
		</div>
	<?php endif; ?>
</main>
<?php
get_footer();
