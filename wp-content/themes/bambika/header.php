<?php
/**
 * Шапка: капсула с логотипом, меню «Основное меню», телефоном, мессенджерами и кнопкой.
 * Пункты меню — Внешний вид → Меню (область «Шапка: основное меню»),
 * телефон и ссылки — Внешний вид → Настроить → Контакты Bambika.
 */

defined( 'ABSPATH' ) || exit;

$bambika_menu     = bambika_menu_tree( 'primary' );
$bambika_phone    = bambika_opt( 'phone' );
$bambika_tel      = bambika_phone_href();
$bambika_whatsapp = bambika_opt( 'whatsapp' );
$bambika_telegram = bambika_opt( 'telegram' );
$bambika_cta      = bambika_opt( 'cta_text' );
$bambika_cta_url  = bambika_opt( 'cta_url' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">Перейти к содержанию</a>

<svg width="0" height="0" class="sprite" aria-hidden="true" focusable="false">
	<symbol id="i-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
	<symbol id="i-chevron" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
	<symbol id="i-phone" viewBox="0 0 24 24"><path d="M6.6 3.5h2.6l1.4 4-1.9 1.3a12 12 0 0 0 6.5 6.5l1.3-1.9 4 1.4v2.6a2 2 0 0 1-2.1 2A16.5 16.5 0 0 1 4.6 5.6a2 2 0 0 1 2-2.1z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></symbol>
	<symbol id="i-whatsapp" viewBox="0 0 24 24"><path d="M12 3a9 9 0 0 0-7.8 13.5L3 21l4.6-1.2A9 9 0 1 0 12 3z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M9 8.2h1.4l.8 2-1 .8a6 6 0 0 0 2.8 2.8l.8-1 2 .8V15a1 1 0 0 1-1.1 1A7.6 7.6 0 0 1 8 9.3a1 1 0 0 1 1-1.1z" fill="currentColor"/></symbol>
	<symbol id="i-telegram" viewBox="0 0 24 24"><path d="M21 4.5 3 11.6l6 2.1 2.2 6.3 3.3-4 4.6 3.5z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="m9 13.7 8.6-6.4-6.4 8.7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></symbol>
</svg>

<header class="site-header" data-header>
	<div class="site-header__bar">
		<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" title="На главную"<?php echo is_front_page() ? ' aria-current="page"' : ''; ?>>
			<?php bambika_logo(); ?>
		</a>

		<?php if ( $bambika_menu ) : ?>
		<nav class="main-nav" aria-label="Основное меню">
			<ul class="main-nav__list">
				<?php foreach ( $bambika_menu as $item ) : ?>
					<?php if ( $item['children'] ) : ?>
						<li class="main-nav__item<?php echo $item['active'] ? ' is-current' : ''; ?>" data-dropdown>
							<button class="main-nav__link main-nav__toggle" type="button" aria-expanded="false" aria-controls="menu-<?php echo (int) $item['id']; ?>">
								<?php echo esc_html( $item['title'] ); ?> <?php echo bambika_icon( 'chevron', 'icon icon--sm' ); // phpcs:ignore ?>
							</button>
							<div class="dropdown" id="menu-<?php echo (int) $item['id']; ?>">
								<ul>
									<?php foreach ( $item['children'] as $child ) : ?>
										<li><a<?php echo bambika_link_attrs( $child ); // phpcs:ignore ?>><?php echo esc_html( $child['title'] ) . bambika_new_tab_note( $child ); // phpcs:ignore ?></a></li>
									<?php endforeach; ?>
								</ul>
							</div>
						</li>
					<?php else : ?>
						<li class="main-nav__item<?php echo $item['active'] ? ' is-current' : ''; ?>"><a class="main-nav__link"<?php echo bambika_link_attrs( $item ); // phpcs:ignore ?>><?php echo esc_html( $item['title'] ); ?></a></li>
					<?php endif; ?>
				<?php endforeach; ?>
			</ul>
		</nav>
		<?php endif; ?>

		<a class="header-phone" href="<?php echo esc_attr( $bambika_tel ); ?>" aria-label="Позвонить: <?php echo esc_attr( $bambika_phone ); ?>">
			<?php echo bambika_icon( 'phone' ); // phpcs:ignore ?>
			<span><?php echo esc_html( $bambika_phone ); ?></span>
		</a>
		<div class="header-msg">
			<?php if ( $bambika_whatsapp ) : ?>
				<a class="header-msg__link" href="<?php echo esc_url( $bambika_whatsapp ); ?>" target="_blank" rel="noopener" aria-label="Написать в WhatsApp (откроется в новой вкладке)"><?php echo bambika_icon( 'whatsapp' ); // phpcs:ignore ?></a>
			<?php endif; ?>
			<?php if ( $bambika_telegram ) : ?>
				<a class="header-msg__link" href="<?php echo esc_url( $bambika_telegram ); ?>" target="_blank" rel="noopener" aria-label="Telegram-канал Bambika-Club (откроется в новой вкладке)"><?php echo bambika_icon( 'telegram' ); // phpcs:ignore ?></a>
			<?php endif; ?>
		</div>
		<?php if ( $bambika_cta ) : ?>
			<a class="btn btn--gold btn--compact header-cta" href="<?php echo esc_url( $bambika_cta_url ); ?>"><?php echo esc_html( $bambika_cta ); ?></a>
		<?php endif; ?>

		<button class="burger" type="button" aria-expanded="false" aria-controls="mobile-menu" data-burger>
			<span class="burger__lines" aria-hidden="true"></span>
			<span class="visually-hidden">Открыть меню</span>
		</button>
	</div>

	<div class="mobile-menu" id="mobile-menu" data-mobile-menu hidden>
		<nav aria-label="Мобильное меню">
			<?php foreach ( $bambika_menu as $item ) : ?>
				<?php if ( $item['children'] ) : ?>
					<details class="mobile-menu__group"<?php echo $item['active'] ? ' open' : ''; ?>>
						<summary><?php echo esc_html( $item['title'] ); ?> <?php echo bambika_icon( 'chevron' ); // phpcs:ignore ?></summary>
						<ul>
							<?php foreach ( $item['children'] as $child ) : ?>
								<li><a<?php echo bambika_link_attrs( $child ); // phpcs:ignore ?>><?php echo esc_html( $child['title'] ) . bambika_new_tab_note( $child ); // phpcs:ignore ?></a></li>
							<?php endforeach; ?>
						</ul>
					</details>
				<?php else : ?>
					<a class="mobile-menu__link"<?php echo bambika_link_attrs( $item ); // phpcs:ignore ?>><?php echo esc_html( $item['title'] ); ?></a>
				<?php endif; ?>
			<?php endforeach; ?>
		</nav>
		<div class="mobile-menu__footer">
			<a class="mobile-menu__phone" href="<?php echo esc_attr( $bambika_tel ); ?>"><?php echo esc_html( $bambika_phone ); ?></a>
			<div class="mobile-menu__msg">
				<?php if ( $bambika_whatsapp ) : ?>
					<a class="msg-pill" href="<?php echo esc_url( $bambika_whatsapp ); ?>" target="_blank" rel="noopener"><?php echo bambika_icon( 'whatsapp' ); // phpcs:ignore ?>WhatsApp<span class="visually-hidden"> (откроется в новой вкладке)</span></a>
				<?php endif; ?>
				<?php if ( $bambika_telegram ) : ?>
					<a class="msg-pill" href="<?php echo esc_url( $bambika_telegram ); ?>" target="_blank" rel="noopener"><?php echo bambika_icon( 'telegram' ); // phpcs:ignore ?>Telegram<span class="visually-hidden"> (откроется в новой вкладке)</span></a>
				<?php endif; ?>
			</div>
			<?php if ( $bambika_cta ) : ?>
				<a class="btn btn--gold btn--block" href="<?php echo esc_url( $bambika_cta_url ); ?>" data-close-menu><?php echo esc_html( $bambika_cta ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</header>
