<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'parts/page-hero', null, array( 'title' => get_the_title(), 'lead' => get_post()->post_excerpt ) );
	?>
	<section class="mz-section">
		<div class="wrap mz-prose mz-prose--narrow"><?php the_content(); ?></div>
	</section>
	<?php
endwhile;
get_footer();
