<?php
/**
 * Статья блога по прототипу v3 (part-2, стр. 2) и шаблону статьи ТЗ SEO+GEO 4.4:
 * крошки → H1 → автор (основатель, ссылка на страницу автора), рубрика, даты публикации и обновления, время чтения →
 * обложка с подписью → текст (лид, оглавление «В этой статье» строится по H2, разделы, FAQ, источники) →
 * «Поделиться» и карточка автора → «Продолжить по теме» (та же рубрика).
 * На компьютере оглавление и призыв закреплены справа, на телефоне оглавление — раскрывающийся блок после лида.
 * Разметка BlogPosting, Person, FAQPage, BreadcrumbList — inc/seo.php.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$bambika_founder = get_page_by_path( trim( bambika_seo_paths()['founder'], '/' ) );
$bambika_founder = $bambika_founder && 'publish' === $bambika_founder->post_status ? $bambika_founder : null;
$bambika_media   = get_option( BAMBIKA_MEDIA_OPTION, array() );
$bambika_avatar  = ! empty( $bambika_media['osnovatel.jpg'] ) ? wp_get_attachment_image_url( $bambika_media['osnovatel.jpg'], 'thumbnail' ) : '';
$bambika_avatar  = $bambika_avatar ? $bambika_avatar : get_template_directory_uri() . '/assets/img/osnovatel.jpg';
$bambika_name    = bambika_opt( 'founder_name' );
$bambika_job     = bambika_opt( 'founder_job' );
?>
<main id="main">
	<?php while ( have_posts() ) : the_post(); ?>
	<?php
	$bambika_rubric  = bambika_post_rubric( get_the_ID() );
	$bambika_article = bambika_article_prepare( apply_filters( 'the_content', get_the_content() ) );
	$bambika_caption = bambika_thumbnail_caption( get_the_ID() );
	$bambika_url     = get_permalink();
	?>
	<article <?php post_class( 'article' ); ?>>
		<header class="page-hero article-hero<?php echo has_post_thumbnail() ? ' article-hero--cover' : ''; ?>">
			<div class="wrap article-hero__wrap">
				<?php echo do_blocks( '<!-- wp:bambika/breadcrumbs /-->' ); // phpcs:ignore ?>
				<h1 class="page-hero__title article-hero__title"><?php the_title(); ?></h1>
				<div class="article-meta">
					<?php if ( $bambika_name ) : ?>
						<p class="article-meta__author">
							<img src="<?php echo esc_url( $bambika_avatar ); ?>" alt="" width="48" height="48">
							<span>
								<span class="article-meta__label">Автор</span>
								<?php if ( $bambika_founder ) : ?>
									<a href="<?php echo esc_url( get_permalink( $bambika_founder ) ); ?>" rel="author"><?php echo esc_html( $bambika_name ); ?></a>
								<?php else : ?>
									<strong><?php echo esc_html( $bambika_name ); ?></strong>
								<?php endif; ?>
							</span>
						</p>
					<?php endif; ?>
					<ul class="article-meta__facts">
						<?php if ( $bambika_rubric ) : ?>
							<li class="article-meta__rubric"><span class="visually-hidden">Рубрика: </span><?php echo esc_html( $bambika_rubric->name ); ?></li>
						<?php endif; ?>
						<li>Опубликовано <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'd.m.Y' ) ); ?></time></li>
						<?php if ( get_the_modified_date( 'Y-m-d' ) !== get_the_date( 'Y-m-d' ) ) : ?>
							<li>Обновлено <time datetime="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>"><?php echo esc_html( get_the_modified_date( 'd.m.Y' ) ); ?></time></li>
						<?php endif; ?>
						<li><?php echo esc_html( bambika_reading_label( get_the_ID() ) ); ?></li>
					</ul>
				</div>
			</div>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="wrap article-cover">
				<?php
				the_post_thumbnail( 'full', array(
					'class'         => 'article-cover__img',
					'sizes'         => '(min-width: 1240px) 1160px, calc(100vw - 2 * var(--gutter))',
					'loading'       => 'eager',
					'fetchpriority' => 'high',
				) );
				?>
				<?php if ( $bambika_caption ) : ?>
					<figcaption class="article-cover__caption"><?php echo esc_html( $bambika_caption ); ?></figcaption>
				<?php endif; ?>
			</figure>
		<?php endif; ?>

		<div class="wrap article-layout">
			<div class="article-body">
				<?php echo $bambika_article['content']; // phpcs:ignore -- текст записи после the_content ?>
			</div>

			<aside class="article-aside" aria-label="Навигация по статье">
				<div class="article-aside__sticky">
					<?php echo bambika_article_toc( $bambika_article['toc'], 'aside' ); // phpcs:ignore ?>
					<?php if ( bambika_opt( 'cta_text' ) ) : ?>
						<div class="article-offer">
							<p class="article-offer__title">Думаете открыть свой сад?</p>
							<p class="article-offer__text">В&nbsp;презентации франшизы Bambika-Club&nbsp;— условия, поддержка сети и&nbsp;опыт партнеров.</p>
							<a class="btn btn--gold btn--block" href="<?php echo esc_url( bambika_opt( 'cta_url' ) ); ?>"><?php echo esc_html( bambika_opt( 'cta_text' ) ); ?></a>
							<a class="article-offer__link" href="<?php echo esc_url( home_url( bambika_seo_paths()['franchise'] ) ); ?>">Изучить франшизу</a>
						</div>
					<?php endif; ?>
				</div>
			</aside>
		</div>

		<footer class="wrap article-end">
			<div class="article-end__inner">
				<div class="article-share">
					<p class="article-share__title">Поделиться статьей</p>
					<ul class="article-share__list">
						<li><a class="article-share__btn" href="<?php echo esc_url( 'https://t.me/share/url?url=' . rawurlencode( $bambika_url ) . '&text=' . rawurlencode( get_the_title() ) ); ?>" target="_blank" rel="noopener"><?php echo bambika_icon( 'telegram' ); // phpcs:ignore ?><span>Telegram</span><span class="visually-hidden"> (откроется в новой вкладке)</span></a></li>
						<li><a class="article-share__btn" href="<?php echo esc_url( 'https://vk.com/share.php?url=' . rawurlencode( $bambika_url ) ); ?>" target="_blank" rel="noopener"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12.8 17.5C6.9 17.5 3.5 13.5 3.4 6.8h3c.1 4.9 2.3 7 4 7.4V6.8h2.8v4.2c1.7-.2 3.5-2.1 4.1-4.2h2.8c-.5 2.6-2.4 4.5-3.8 5.3 1.4.6 3.6 2.3 4.4 5.4h-3.1c-.6-2-2.3-3.6-4.4-3.8v3.8z"/></svg><span>ВКонтакте</span><span class="visually-hidden"> (откроется в новой вкладке)</span></a></li>
						<li><button class="article-share__btn" type="button" data-copy-link="<?php echo esc_url( $bambika_url ); ?>"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M10 14a4.5 4.5 0 0 0 6.4 0l3-3a4.5 4.5 0 0 0-6.4-6.4l-1 1M14 10a4.5 4.5 0 0 0-6.4 0l-3 3a4.5 4.5 0 0 0 6.4 6.4l1-1"/></svg><span data-copy-label>Скопировать ссылку</span></button></li>
					</ul>
					<p class="visually-hidden" role="status" data-copy-status></p>
				</div>

				<?php if ( $bambika_name ) : ?>
					<div class="author-card">
						<img class="author-card__photo" src="<?php echo esc_url( $bambika_avatar ); ?>" alt="" width="88" height="88" loading="lazy">
						<div class="author-card__text">
							<p class="author-card__label">Автор статьи</p>
							<p class="author-card__name"><?php echo esc_html( $bambika_name ); ?></p>
							<?php if ( $bambika_job ) : ?>
								<p class="author-card__job"><?php echo esc_html( $bambika_job ); ?></p>
							<?php endif; ?>
							<?php if ( $bambika_founder ) : ?>
								<p class="is-style-arrow-link author-card__link"><a href="<?php echo esc_url( get_permalink( $bambika_founder ) ); ?>" rel="author">Об авторе</a></p>
							<?php endif; ?>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</footer>
	</article>

	<?php
	$bambika_related = bambika_related_posts( get_the_ID(), 2 );
	if ( $bambika_related ) :
		?>
		<section class="section article-related" aria-labelledby="related-title">
			<div class="wrap">
				<h2 class="article-related__title" id="related-title">Продолжить по&nbsp;теме</h2>
				<div class="post-grid post-grid--two">
					<?php
					global $post;
					foreach ( $bambika_related as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride
						setup_postdata( $post );
						get_template_part( 'template-parts/blog-card', null, array( 'heading' => 'h3', 'variant' => 'row' ) );
					endforeach;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>
	<?php endwhile; ?>
</main>
<div class="read-progress" aria-hidden="true"><span></span></div>
<?php
get_footer();
