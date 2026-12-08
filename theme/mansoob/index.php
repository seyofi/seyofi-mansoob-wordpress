<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="wrap py-14">
	<?php while ( have_posts() ) : the_post(); ?>
		<article class="mb-10">
			<h1 class="section-title font-display font-extrabold"><?php the_title(); ?></h1>
			<?php the_content(); ?>
		</article>
	<?php endwhile; ?>
</div>
<?php
get_footer();
