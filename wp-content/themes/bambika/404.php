<?php
defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main">
	<section class="page-hero page-hero--plain">
		<div class="wrap">
			<h1 class="page-hero__title">Страница <mark class="hl">не найдена</mark></h1>
			<p class="page-hero__lead">Возможно, адрес изменился. Начните с главной или изучите условия франшизы.</p>
			<div class="hero__actions">
				<a class="btn btn--purple btn--large" href="<?php echo esc_url( home_url( '/' ) ); ?>">На главную</a>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
