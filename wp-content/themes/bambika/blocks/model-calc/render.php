<?php
/**
 * Калькулятор вводных модели. Разметка и классы — как в верстке
 * (site/franshiza/investicii/index.html, секция «Проверьте вводные»), логика — assets/js/main.js.
 *
 * @var array $attributes
 */

defined( 'ABSPATH' ) || exit;

$title = $attributes['resultTitle'] ? $attributes['resultTitle'] : 'Предварительный результат';
$p     = 'mc-';
$fields = array(
	array( 'capacity', 'Вместимость сада, мест', 'Число мест', '' ),
	array( 'paid', 'Оплаченные места в&nbsp;месяц', 'Число мест', 'Не&nbsp;больше вместимости сада' ),
	array( 'price', 'Средняя оплата за&nbsp;месяц', 'Сумма, руб.', '' ),
	array( 'costs', 'Все ежемесячные выплаты', 'Сумма, руб.', 'Аренда, команда, питание, налоги, роялти и&nbsp;прочее' ),
);
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'calc' ) ); ?> data-calc>
	<form class="calc__form" novalidate aria-describedby="calc-note">
		<?php foreach ( $fields as $f ) :
			$id    = $p . $f[0];
			$descr = ( $f[3] ? $id . '-hint ' : '' ) . $id . '-err';
			?>
			<div class="calc__field">
				<label class="field__label" for="<?php echo esc_attr( $id ); ?>"><?php echo wp_kses_post( $f[1] ); ?></label>
				<input class="field__input" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $f[0] ); ?>" type="text" inputmode="numeric" autocomplete="off" placeholder="<?php echo esc_attr( $f[2] ); ?>" aria-describedby="<?php echo esc_attr( $descr ); ?>">
				<?php if ( $f[3] ) : ?>
					<p class="field__hint" id="<?php echo esc_attr( $id ); ?>-hint"><?php echo wp_kses_post( $f[3] ); ?></p>
				<?php endif; ?>
				<p class="field__error" id="<?php echo esc_attr( $id ); ?>-err" hidden></p>
			</div>
		<?php endforeach; ?>
	</form>

	<div class="calc__result" aria-labelledby="<?php echo esc_attr( $p ); ?>result-title">
		<h3 id="<?php echo esc_attr( $p ); ?>result-title" class="h3 calc__result-title"><?php echo esc_html( $title ); ?></h3>
		<dl class="calc__figures" aria-live="polite">
			<div class="calc__figure">
				<dt>Поступления за&nbsp;месяц</dt>
				<dd data-calc-out="revenue"><span class="calc__empty">Введите оплаченные места и&nbsp;оплату</span></dd>
			</div>
			<div class="calc__figure">
				<dt>Все выплаты</dt>
				<dd data-calc-out="costs"><span class="calc__empty">Введите ежемесячные выплаты</span></dd>
			</div>
			<div class="calc__figure calc__figure--main">
				<dt>Денежный поток</dt>
				<dd data-calc-out="flow"><span class="calc__empty">Появится, когда заполнены все поля</span></dd>
			</div>
		</dl>
	</div>
</div>
