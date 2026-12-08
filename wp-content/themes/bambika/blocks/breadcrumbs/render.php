<?php
/**
 * Хлебные крошки.
 *
 * @var array    $attributes
 * @var WP_Block $block
 */

defined( 'ABSPATH' ) || exit;

$post_id = isset( $block->context['postId'] ) ? (int) $block->context['postId'] : 0;
if ( ! $post_id && defined( 'REST_REQUEST' ) && REST_REQUEST && isset( $_GET['post_id'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- предпросмотр в редакторе
	$post_id = absint( $_GET['post_id'] );
}
if ( ! $post_id ) {
	$post_id = is_home() ? get_queried_object_id() : get_the_ID();
}
$items   = bambika_breadcrumb_items( $post_id );

if ( count( $items ) < 2 ) {
	return;
}
?>
<nav <?php echo get_block_wrapper_attributes( array( 'class' => 'breadcrumbs', 'aria-label' => 'Хлебные крошки' ) ); ?>>
	<ol>
		<?php foreach ( $items as $item ) : ?>
			<li>
				<?php if ( $item['url'] ) : ?>
					<a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a>
				<?php else : ?>
					<span aria-current="page"><?php echo esc_html( $item['title'] ); ?></span>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</nav>
