<?php
/** The top of an inner page: a picture that drifts behind a drawing grid, and the page's title. */
defined( 'ABSPATH' ) || exit;
$title = isset( $args['title'] ) ? $args['title'] : '';
$lead  = isset( $args['lead'] ) ? $args['lead'] : '';
$image = isset( $args['image'] ) ? get_theme_file_uri( 'assets/img/' . $args['image'] . '.webp' ) : '';
?>
<section class="mz-phero<?php echo $image ? '' : ' mz-phero--plain'; ?>" data-phero>
	<?php if ( $image ) : ?>
		<img class="mz-phero__image" src="<?php echo esc_url( $image ); ?>" alt="" width="1344" height="756" data-drift>
	<?php endif; ?>
	<div class="mz-phero__floor" aria-hidden="true"></div>
	<div class="wrap mz-phero__text">
		<nav aria-label="مسار الصفحة"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">الرئيسية</a> <span aria-hidden="true">/</span> <span><?php echo esc_html( $title ); ?></span></nav>
		<h1><?php echo esc_html( $title ); ?></h1>
		<?php if ( $lead ) : ?>
			<p><?php echo esc_html( $lead ); ?></p>
		<?php endif; ?>
	</div>
</section>
