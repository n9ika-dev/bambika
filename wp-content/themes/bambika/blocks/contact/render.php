<?php
/**
 * Контакт из настроек темы (Настроить → Контакты Bambika).
 * Пустое значение — пробел данных «Нет данных» вместо выдуманного контакта.
 *
 * @var array $attributes
 */

defined( 'ABSPATH' ) || exit;

$kind  = isset( $attributes['kind'] ) ? $attributes['kind'] : 'phone';
$text  = isset( $attributes['text'] ) ? trim( $attributes['text'] ) : '';
$value = trim( (string) bambika_opt( $kind ) );
$html  = '';

if ( '' === $value ) {
	$missing = array(
		'phone'    => 'телефон',
		'whatsapp' => 'ссылка WhatsApp',
		'telegram' => 'ссылка Telegram',
		'email'    => 'актуальный адрес почты для обращений',
		'pd_email' => 'почта по персональным данным',
		'hours'    => 'согласованный график и часовой пояс',
		'address'  => 'адрес офиса для встреч',
	);
	$html = '<span class="tbd">[ЗАПРОСИТЬ: ' . esc_html( isset( $missing[ $kind ] ) ? $missing[ $kind ] : $kind ) . ']</span>';
} else {
	switch ( $kind ) {
		case 'phone':
			$html = sprintf( '<a href="%s">%s</a>', esc_attr( bambika_phone_href() ), esc_html( $text ? $text : $value ) );
			break;
		case 'whatsapp':
		case 'telegram':
			$label = $text;
			if ( ! $label ) {
				$label = 'telegram' === $kind && preg_match( '~t\.me/([\w]+)~', $value, $m ) ? '@' . $m[1] : $value;
			}
			$html = sprintf( '<a href="%s" target="_blank" rel="noopener">%s<span class="visually-hidden"> (откроется в новой вкладке)</span></a>', esc_url( $value ), esc_html( $label ) );
			break;
		case 'email':
		case 'pd_email':
			$html = sprintf( '<a href="mailto:%1$s">%2$s</a>', esc_attr( antispambot( $value ) ), esc_html( $text ? $text : antispambot( $value ) ) );
			break;
		default:
			$html = nl2br( esc_html( $value ) );
	}
}
?>
<p <?php echo get_block_wrapper_attributes( array( 'class' => 'contact-value contact-value--' . sanitize_html_class( $kind ) ) ); ?>><?php echo $html; // phpcs:ignore WordPress.Security.EscapeOutput -- экранировано выше ?></p>
