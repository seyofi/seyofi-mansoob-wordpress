<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) {
	the_post();
	get_template_part( 'parts/page-hero', null, array( 'title' => get_the_title(), 'lead' => get_post()->post_excerpt, 'image' => 'svc-soil' ) );
}
?>
<section class="mz-section" aria-label="المراحل">
	<div class="wrap">
		<ol class="mz-line" data-line>
			<?php foreach ( mansoob_posts( 'mansoob_stage' ) as $n => $stage ) : ?>
				<li data-reveal>
					<span class="mz-line__n" aria-hidden="true"><?php echo (int) $n + 1; ?></span>
					<div>
						<h2><?php echo esc_html( get_the_title( $stage ) ); ?></h2>
						<p><?php echo esc_html( $stage->post_excerpt ); ?></p>
						<dl class="mz-pair mz-pair--three">
							<div><dt>ما عليك</dt><dd><?php echo esc_html( mansoob_meta( $stage, 'yours' ) ); ?></dd></div>
							<div><dt>ما تستلمه</dt><dd><?php echo esc_html( mansoob_meta( $stage, 'receive' ) ); ?></dd></div>
							<div class="mz-pair__approve"><dt>ما تعتمده</dt><dd><?php echo esc_html( mansoob_meta( $stage, 'approve' ) ); ?></dd></div>
						</dl>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
<?php
get_template_part( 'parts/cta' );
get_footer();
