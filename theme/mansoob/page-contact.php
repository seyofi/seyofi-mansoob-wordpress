<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) {
	the_post();
	get_template_part( 'parts/page-hero', null, array( 'title' => get_the_title(), 'lead' => get_post()->post_excerpt, 'image' => 'svc-roof' ) );
	get_template_part( 'parts/contact', null, array( 'beside' => apply_filters( 'the_content', get_the_content() ) ) );
}
get_footer();
