<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) {
	the_post();
	get_template_part( 'parts/page-hero', null, array( 'title' => get_the_title(), 'image' => 'svc-structure' ) );
	echo '<div class="wrap mz-services mz-services--one">';
	get_template_part( 'parts/service', null, array( 'service' => get_post() ) );
	echo '</div>';
}
get_template_part( 'parts/cta' );
get_footer();
