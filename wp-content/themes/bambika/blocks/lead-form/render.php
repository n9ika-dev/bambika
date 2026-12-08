<?php
/**
 * Форма заявки. Разметка и классы — как в верстке (site/index.html, секция «Заявка»).
 *
 * @var array $attributes
 */

defined( 'ABSPATH' ) || exit;

$GLOBALS['bambika_form_n'] = isset( $GLOBALS['bambika_form_n'] ) ? $GLOBALS['bambika_form_n'] + 1 : 1;
$p = 'lf' . $GLOBALS['bambika_form_n'] . '-';

$button  = $attributes['buttonText'] ? $attributes['buttonText'] : 'Получить презентацию';
$source  = $attributes['source'];
$phone   = bambika_opt( 'phone' );
$privacy = bambika_opt( 'privacy_url' );
$consent = bambika_opt( 'consent_url' );
?>
<div <?php echo get_block_wrapper_attributes(); ?>>
	<form class="form" action="<?php echo esc_url( rest_url( 'bambika/v1/lead' ) ); ?>" method="post" novalidate data-lead-form>
		<input type="hidden" name="source" value="<?php echo esc_attr( $source ); ?>">
		<div class="form__trap" aria-hidden="true">
			<label for="<?php echo esc_attr( $p ); ?>website">Не заполняйте это поле</label>
			<input id="<?php echo esc_attr( $p ); ?>website" name="website" type="text" tabindex="-1" autocomplete="off">
		</div>

		<div class="field">
			<label class="field__label" for="<?php echo esc_attr( $p ); ?>city">Город открытия</label>
			<input class="field__input" id="<?php echo esc_attr( $p ); ?>city" name="city" type="text" autocomplete="address-level2" placeholder="Например, Новосибирск" required aria-describedby="<?php echo esc_attr( $p ); ?>city-err">
			<p class="field__error" id="<?php echo esc_attr( $p ); ?>city-err" data-error-for="city" hidden></p>
		</div>

		<fieldset class="field field--choice">
			<legend class="field__label">Как удобнее связаться?</legend>
			<div class="segmented">
				<label class="segmented__option">
					<input type="radio" name="contact" value="call" checked>
					<span>Звонок</span>
				</label>
				<label class="segmented__option">
					<input type="radio" name="contact" value="telegram">
					<span>Telegram</span>
				</label>
			</div>
		</fieldset>

		<div class="field">
			<label class="field__label" for="<?php echo esc_attr( $p ); ?>phone">Номер телефона</label>
			<input class="field__input" id="<?php echo esc_attr( $p ); ?>phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="+7 (___) ___-__-__" required aria-describedby="<?php echo esc_attr( $p ); ?>phone-hint <?php echo esc_attr( $p ); ?>phone-err">
			<p class="field__hint" id="<?php echo esc_attr( $p ); ?>phone-hint" data-phone-hint>Для связи менеджера по вашему запросу</p>
			<p class="field__error" id="<?php echo esc_attr( $p ); ?>phone-err" data-error-for="phone" hidden></p>
		</div>

		<div class="field field--check">
			<label class="check">
				<input type="checkbox" name="consent" value="1" id="<?php echo esc_attr( $p ); ?>consent" required aria-describedby="<?php echo esc_attr( $p ); ?>consent-err">
				<span class="check__box" aria-hidden="true"><svg class="icon" viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
				<span class="check__text">Даю <?php if ( $consent ) : ?><a href="<?php echo esc_url( $consent ); ?>" target="_blank" rel="noopener">согласие на обработку персональных данных<span class="visually-hidden"> (откроется в новой вкладке)</span></a><?php else : ?>согласие на обработку персональных данных<?php endif; ?>.<?php if ( $privacy ) : ?> <a href="<?php echo esc_url( $privacy ); ?>" target="_blank" rel="noopener">Политика в области обработки персональных данных<span class="visually-hidden"> (откроется в новой вкладке)</span></a><?php endif; ?></span>
			</label>
			<p class="field__error" id="<?php echo esc_attr( $p ); ?>consent-err" data-error-for="consent" hidden></p>
		</div>

		<button class="btn btn--purple btn--large btn--block" type="submit" data-label="<?php echo esc_attr( $button ); ?>"><?php echo esc_html( $button ); ?></button>
		<p class="form__note">По нажатию отправляется запрос менеджеру.</p>
		<p class="form__failure" role="alert" data-form-error hidden>Не получилось отправить заявку. Попробуйте еще раз или позвоните: <a href="<?php echo esc_attr( bambika_phone_href() ); ?>"><?php echo esc_html( $phone ); ?></a>.</p>
	</form>

	<div class="form-success" data-form-success hidden tabindex="-1">
		<span class="form-success__icon" aria-hidden="true"><svg class="icon" viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
		<h3 class="h3"><?php echo esc_html( $attributes['successTitle'] ); ?></h3>
		<p><?php echo esc_html( $attributes['successText'] ); ?></p>
	</div>
</div>
