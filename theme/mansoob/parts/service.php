<?php
/** One service in full: its picture, when it is needed, and what the owner receives. */
defined( 'ABSPATH' ) || exit;
$service = $args['service'];
$layer   = mansoob_meta( $service, 'layer' );
$image   = mansoob_image_url( $service, 'svc-' . $layer );
$slug    = mansoob_meta( $service, 'example' );
$example = $slug ? get_page_by_path( $slug, OBJECT, 'mansoob_project' ) : null;
?>
<article class="mz-service" id="<?php echo esc_attr( $layer ); ?>" data-service>
	<?php if ( $image ) : ?>
		<figure class="mz-service__media" data-tilt>
			<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( mansoob_service_alt( $layer ) ); ?>" width="1344" height="756" loading="lazy">
			<figcaption class="ltr"><?php echo esc_html( mansoob_meta( $service, 'level' ) ); ?></figcaption>
		</figure>
	<?php endif; ?>
	<div class="mz-service__text" data-reveal>
		<h2><?php echo esc_html( get_the_title( $service ) ); ?></h2>
		<p class="mz-service__summary"><?php echo esc_html( $service->post_excerpt ); ?></p>
		<dl class="mz-pair">
			<div><dt>متى تحتاجها</dt><dd><?php echo esc_html( mansoob_meta( $service, 'needed' ) ); ?></dd></div>
			<div><dt>ما نحتاجه منك</dt><dd><?php echo esc_html( mansoob_meta( $service, 'from' ) ); ?></dd></div>
		</dl>
		<h3>ما تستلمه</h3>
		<ul class="mz-tags">
			<?php foreach ( mansoob_lines( $service, 'deliverables' ) as $item ) : ?>
				<li><?php echo esc_html( $item ); ?></li>
			<?php endforeach; ?>
		</ul>
		<?php if ( $example ) : ?>
			<a class="mz-more" href="<?php echo esc_url( get_permalink( $example ) ); ?>">مثال: <?php echo esc_html( get_the_title( $example ) ); ?></a>
		<?php endif; ?>
	</div>
</article>
