<?php
defined( 'ABSPATH' ) || exit;
$logo  = get_theme_file_uri( 'assets/brand/logo-ar-reversed.svg' );
$items = mansoob_menu();
?><!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#070d10">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a href="#main" class="mz-skip">انتقل إلى المحتوى</a>
<header class="mz-header">
	<p class="mz-notice"><?php mansoob_text( 'demo_notice' ); ?></p>
	<div class="wrap mz-bar">
		<a class="mz-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img alt="<?php bloginfo( 'name' ); ?>" width="127" height="42" src="<?php echo esc_url( $logo ); ?>"></a>
		<nav class="mz-nav" aria-label="التنقل الرئيسي">
			<ul>
				<?php foreach ( $items as $item ) : ?>
					<li><a href="<?php echo esc_url( $item[0] ); ?>"<?php mansoob_current( $item[0] ); ?>><?php echo esc_html( $item[1] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>
		<a class="mz-btn mz-btn--small mz-cta" href="<?php echo esc_url( mansoob_page_url( 'contact', '#contact' ) ); ?>">اطلب استشارة</a>
		<details class="mz-menu">
			<summary>القائمة</summary>
			<nav aria-label="التنقل الرئيسي">
				<ul>
					<?php foreach ( $items as $item ) : ?>
						<li><a href="<?php echo esc_url( $item[0] ); ?>"<?php mansoob_current( $item[0] ); ?>><?php echo esc_html( $item[1] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>
		</details>
	</div>
</header>
<main id="main" tabindex="-1">
