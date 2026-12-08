<?php
/**
 * Карточка статьи: фото, рубрика и время чтения, заголовок, анонс, «Читать статью».
 * Вся карточка кликабельна через растянутую ссылку заголовка — одна точка фокуса.
 *
 * @var array $args { heading: 'h2'|'h3', variant: 'grid'|'row', eager: bool }
 */

defined( 'ABSPATH' ) || exit;

$bambika_h       = isset( $args['heading'] ) && 'h3' === $args['heading'] ? 'h3' : 'h2';
$bambika_variant = isset( $args['variant'] ) ? $args['variant'] : 'grid';
$bambika_rubric  = bambika_post_rubric( get_the_ID() );
?>
<article <?php post_class( 'post-card post-card--' . $bambika_variant ); ?>>
	<div class="post-card__media">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php
			the_post_thumbnail( 'large', array(
				'alt'      => '',
				'sizes'    => 'row' === $bambika_variant ? '(min-width: 960px) 260px, 100vw' : '(min-width: 1160px) 370px, (min-width: 768px) 46vw, 100vw',
				'loading'  => empty( $args['eager'] ) ? 'lazy' : 'eager',
				'decoding' => 'async',
			) );
			?>
		<?php else : ?>
			<span class="post-card__placeholder" aria-hidden="true"></span>
		<?php endif; ?>
	</div>
	<div class="post-card__body">
		<p class="post-card__meta">
			<?php if ( $bambika_rubric ) : ?>
				<span class="post-card__rubric"><?php echo esc_html( $bambika_rubric->name ); ?></span>
			<?php endif; ?>
			<span class="post-card__time"><?php echo esc_html( bambika_reading_label( get_the_ID(), true ) ); ?></span>
		</p>
		<<?php echo $bambika_h; // phpcs:ignore ?> class="post-card__title"><a class="post-card__link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></<?php echo $bambika_h; // phpcs:ignore ?>>
		<?php if ( 'grid' === $bambika_variant && has_excerpt() ) : ?>
			<p class="post-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php endif; ?>
		<span class="post-card__cta" aria-hidden="true">Читать статью<?php echo bambika_icon( 'arrow', 'icon icon--sm' ); // phpcs:ignore ?></span>
	</div>
</article>
