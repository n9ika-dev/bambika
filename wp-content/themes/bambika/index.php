<?php
/**
 * Запасной шаблон: записи и архивы. Оформление блога будет сделано по прототипу отдельно.
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main">
	<section class="page-hero page-hero--plain">
		<div class="wrap">
			<?php if ( is_home() && get_option( 'page_for_posts' ) ) : ?>
				<?php echo do_blocks( '<!-- wp:bambika/breadcrumbs /-->' ); // phpcs:ignore ?>
			<?php endif; ?>
			<h1 class="page-hero__title"><?php echo is_singular() ? esc_html( get_the_title() ) : ( is_home() ? esc_html( single_post_title( '', false ) ? single_post_title( '', false ) : 'Блог' ) : wp_kses_post( get_the_archive_title() ) ); ?></h1>
		</div>
	</section>
	<section class="section">
		<div class="wrap entry">
			<?php if ( have_posts() ) : ?>
				<?php while ( have_posts() ) : the_post(); ?>
					<?php if ( is_singular() ) : ?>
						<?php the_content(); ?>
					<?php else : ?>
						<article class="entry__item">
							<h2 class="h3"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<?php the_excerpt(); ?>
						</article>
					<?php endif; ?>
				<?php endwhile; ?>
				<?php the_posts_pagination(); ?>
			<?php else : ?>
				<p>Здесь пока ничего нет.</p>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
