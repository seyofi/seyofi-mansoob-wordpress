<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'parts/page-hero', null, array( 'title' => get_the_title(), 'lead' => get_post()->post_excerpt, 'image' => 'svc-supervision' ) );
	?>
	<section class="mz-section">
		<div class="wrap mz-about">
			<div class="mz-datum" aria-hidden="true" data-reveal><span class="ltr">+7.20</span><span class="ltr">+3.60</span><span class="ltr">±0.00</span></div>
			<div class="mz-prose" data-reveal><?php the_content(); ?></div>
		</div>
	</section>
	<?php
endwhile;
?>
<section class="mz-section mz-section--deep" aria-labelledby="team-title">
	<div class="wrap">
		<h2 id="team-title" class="mz-title"><?php mansoob_text( 'team_title' ); ?></h2>
		<p class="mz-lead">نعرض الأدوار لا الأشخاص، لأن المنشأة غير حقيقية.</p>
		<ul class="mz-team">
			<?php foreach ( mansoob_posts( 'mansoob_member' ) as $member ) : ?>
				<li data-reveal>
					<?php mansoob_art( 'role-' . mansoob_meta( $member, 'icon' ) ); ?>
					<h3><?php echo esc_html( get_the_title( $member ) ); ?></h3>
					<p><?php echo esc_html( $member->post_excerpt ); ?></p>
					<p class="mz-owns">مسؤول عن: <?php echo esc_html( implode( '، ', mansoob_lines( $member, 'owns' ) ) ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
<?php
get_template_part( 'parts/cta' );
get_footer();
