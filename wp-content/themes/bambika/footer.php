<?php
/**
 * Подвал: логотип, три колонки меню («Подвал: разделы», «Подвал: документы», «Подвал: соцсети»),
 * контакты и реквизиты из «Контакты Bambika».
 */

defined( 'ABSPATH' ) || exit;

$bambika_whatsapp = bambika_opt( 'whatsapp' );
$bambika_telegram = bambika_opt( 'telegram' );
$bambika_legal    = array_filter( array_map( 'trim', explode( "\n", (string) bambika_opt( 'legal' ) ) ) );
?>
<footer class="site-footer">
	<div class="wrap">
		<div class="site-footer__grid">
			<div class="site-footer__brand">
				<a class="logo logo--footer" href="<?php echo esc_url( home_url( '/' ) ); ?>" title="На главную">
					<?php bambika_logo( true ); ?>
				</a>
				<p><?php echo esc_html( bambika_opt( 'tagline' ) ); ?></p>
			</div>

			<?php if ( bambika_menu_tree( 'footer' ) ) : ?>
				<nav class="site-footer__col" aria-label="<?php echo esc_attr( bambika_menu_name( 'footer', 'Разделы' ) ); ?>">
					<h2 class="site-footer__title"><?php echo esc_html( bambika_menu_name( 'footer', 'Разделы' ) ); ?></h2>
					<?php bambika_footer_links( 'footer' ); ?>
				</nav>
			<?php endif; ?>

			<?php if ( bambika_menu_tree( 'documents' ) ) : ?>
				<nav class="site-footer__col" aria-label="<?php echo esc_attr( bambika_menu_name( 'documents', 'Документы' ) ); ?>">
					<h2 class="site-footer__title"><?php echo esc_html( bambika_menu_name( 'documents', 'Документы' ) ); ?></h2>
					<?php bambika_footer_links( 'documents' ); ?>
				</nav>
			<?php endif; ?>

			<div class="site-footer__col site-footer__contacts">
				<h2 class="site-footer__title">Связаться</h2>
				<a class="site-footer__phone" href="<?php echo esc_attr( bambika_phone_href() ); ?>"><?php echo esc_html( bambika_opt( 'phone' ) ); ?></a>
				<div class="site-footer__msg">
					<?php if ( $bambika_whatsapp ) : ?>
						<a class="msg-pill" href="<?php echo esc_url( $bambika_whatsapp ); ?>" target="_blank" rel="noopener"><?php echo bambika_icon( 'whatsapp' ); // phpcs:ignore ?>WhatsApp<span class="visually-hidden"> (откроется в новой вкладке)</span></a>
					<?php endif; ?>
					<?php if ( $bambika_telegram ) : ?>
						<a class="msg-pill" href="<?php echo esc_url( $bambika_telegram ); ?>" target="_blank" rel="noopener"><?php echo bambika_icon( 'telegram' ); // phpcs:ignore ?>Telegram<span class="visually-hidden"> (откроется в новой вкладке)</span></a>
					<?php endif; ?>
				</div>
				<?php $bambika_kontakty = get_page_by_path( 'contacts' ); ?>
				<?php if ( $bambika_kontakty ) : ?>
					<ul><li><a href="<?php echo esc_url( get_permalink( $bambika_kontakty ) ); ?>">Контакты и реквизиты</a></li></ul>
				<?php endif; ?>
				<?php if ( bambika_menu_tree( 'social' ) ) : ?>
					<p class="site-footer__social-title"><?php echo esc_html( bambika_menu_name( 'social', 'Мы в соцсетях' ) ); ?></p>
					<?php bambika_footer_links( 'social', 'socials' ); ?>
				<?php endif; ?>
			</div>
		</div>
		<?php if ( $bambika_legal ) : ?>
			<p class="site-footer__legal"><?php foreach ( $bambika_legal as $line ) : ?><span><?php echo esc_html( $line ); ?></span><?php endforeach; ?></p>
		<?php endif; ?>
	</div>
</footer>

<?php if ( bambika_opt( 'cta_text' ) && ! is_404() ) : ?>
<div class="sticky-cta" data-sticky-cta aria-hidden="true">
	<a class="btn btn--gold btn--block" href="<?php echo esc_url( bambika_opt( 'cta_url' ) ); ?>" tabindex="-1"><?php echo esc_html( bambika_opt( 'cta_text' ) ); ?></a>
</div>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
