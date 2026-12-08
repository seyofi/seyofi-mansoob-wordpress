<?php
defined( 'ABSPATH' ) || exit;
$services = mansoob_posts( 'mansoob_service' );
get_header();
get_template_part( 'parts/page-hero', null, array(
	'title' => 'خدماتنا',
	'lead'  => get_theme_mod( 'mansoob_services_lead', mansoob_texts()['services_lead'][1] ),
	'image' => 'svc-structure',
) );
?>
<div class="wrap mz-services">
	<nav class="mz-levels" aria-label="الخدمات حسب المنسوب">
		<ol>
			<?php foreach ( $services as $service ) : ?>
				<li><a href="#<?php echo esc_attr( mansoob_meta( $service, 'layer' ) ); ?>"><b class="ltr"><?php echo esc_html( mansoob_meta( $service, 'level' ) ); ?></b><span><?php echo esc_html( get_the_title( $service ) ); ?></span></a></li>
			<?php endforeach; ?>
		</ol>
	</nav>
	<div>
		<?php foreach ( $services as $service ) : ?>
			<?php get_template_part( 'parts/service', null, array( 'service' => $service ) ); ?>
		<?php endforeach; ?>
		<p class="mz-credit">صور توضيحية مولّدة بالذكاء الاصطناعي، لا تمثل مشاريع منفذة.</p>
	</div>
</div>
<?php
get_template_part( 'parts/cta' );
get_footer();
