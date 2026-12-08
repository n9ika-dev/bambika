<?php
/**
 * Title: Главная — первый экран с видео
 * Slug: bambika/home-hero
 * Categories: bambika-home
 * Description: Первый экран «Кино»: ролик сети на фоне с фиолетовой заливкой слева, заголовок с золотой первой частью, кнопки «Получить презентацию» и «Смотреть ролик», цифры сети и управление видео.
 * Viewport Width: 1400
 */

$bambika_video  = get_template_directory_uri() . '/assets/video/hero.mp4';
$bambika_poster = get_template_directory_uri() . '/assets/img/hero-video-poster.jpg';
?>
<!-- wp:group {"tagName":"section","className":"hero hero--video"} -->
<section class="wp-block-group hero hero--video"><!-- wp:video {"className":"hero__bg","controls":false,"loop":true,"muted":true,"playsInline":true,"preload":"none","poster":"<?php echo esc_url( $bambika_poster ); ?>","src":"<?php echo esc_url( $bambika_video ); ?>"} -->
<figure class="wp-block-video hero__bg"><video loop muted poster="<?php echo esc_url( $bambika_poster ); ?>" preload="none" src="<?php echo esc_url( $bambika_video ); ?>" playsinline></video></figure>
<!-- /wp:video -->

<!-- wp:group {"className":"hero__shade"} -->
<div class="wp-block-group hero__shade"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"wrap hero__content"} -->
<div class="wp-block-group wrap hero__content"><!-- wp:group {"className":"hero__text"} -->
<div class="wp-block-group hero__text"><!-- wp:heading {"level":1,"className":"hero__title"} -->
<h1 class="wp-block-heading hero__title"><span class="accent-gold">Франшиза частного детского сада</span> Bambika-Club</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hero__lead"} -->
<p class="hero__lead">Откройте детский сад по&nbsp;франшизе: команда поможет с&nbsp;помещением, сотрудниками и&nbsp;набором детей. Изучите условия и&nbsp;опыт партнеров до&nbsp;решения о&nbsp;покупке.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"hero__actions"} -->
<div class="wp-block-buttons hero__actions"><!-- wp:button {"className":"is-style-gold is-large"} -->
<div class="wp-block-button is-style-gold is-large"><a class="wp-block-button__link wp-element-button" href="#lead">Получить презентацию</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-glass is-large","linkTarget":"_blank","rel":"noreferrer noopener"} -->
<div class="wp-block-button is-style-glass is-large"><a class="wp-block-button__link wp-element-button" href="https://vkvideo.ru/video-197327735_456239272" target="_blank" rel="noreferrer noopener">Смотреть ролик · 40&nbsp;сек</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"hero__bottom"} -->
<div class="wp-block-group hero__bottom"><!-- wp:list {"className":"hero__stats"} -->
<ul class="wp-block-list hero__stats"><!-- wp:list-item -->
<li><strong>220+</strong> садов в&nbsp;сети</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>66</strong> городов</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>200+</strong> партнеров</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:html -->
<div class="hero__player" data-video-ui hidden>
	<span class="hero__player-label">Видео сети</span>
	<span class="hero__progress" aria-hidden="true"><span data-video-progress></span></span>
	<button class="hero__toggle" type="button" data-video-toggle aria-label="Остановить фоновое видео">
		<svg class="icon icon--pause" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14M16 5v14" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/></svg>
		<svg class="icon icon--play" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5.5v13l10.5-6.5z" fill="currentColor"/></svg>
	</button>
</div>
<dialog class="video-dialog" aria-label="Видео о сети Bambika-Club" data-video-dialog>
	<div class="video-dialog__frame" data-video-frame></div>
	<button class="video-dialog__close" type="button" data-video-close aria-label="Закрыть видео">
		<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg>
	</button>
</dialog>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
