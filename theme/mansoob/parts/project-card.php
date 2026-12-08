<?php
/** A project card: its picture, its drawing on request, and the facts of the title block. */
defined( 'ABSPATH' ) || exit;
$project = $args['project'];
$plan    = mansoob_meta( $project, 'plan' );
$image   = mansoob_image_url( $project, 'prj-' . $plan );
$area    = mansoob_meta( $project, 'area' );
$type    = mansoob_meta( $project, 'type' );
$facts   = array( 'النوع' => $type, 'مسطح البناء' => $area ? $area . ' م²' : '', 'المدينة' => mansoob_meta( $project, 'city' ), 'نطاق العمل' => mansoob_meta( $project, 'scope' ) );
$link    = get_permalink( $project );
?>
<li data-type="<?php echo esc_attr( $type ); ?>">
	<article class="mz-card<?php echo $image ? '' : ' show-plan'; ?>" data-card>
		<div class="mz-card__media">
			<?php if ( $image ) : ?>
				<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( 'صورة تصورية: ' . get_the_title( $project ) ); ?>" width="1344" height="756" loading="lazy">
			<?php endif; ?>
			<div class="mz-card__plan plan-tile" style="background-color:<?php echo esc_attr( mansoob_meta( $project, 'tile' ) ); ?>"><?php mansoob_art( 'plan-' . $plan ); ?></div>
			<?php if ( $image ) : ?>
				<button type="button" data-plan-toggle aria-pressed="false">المخطط</button>
			<?php endif; ?>
		</div>
		<h3><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( get_the_title( $project ) ); ?></a></h3>
		<dl>
			<?php foreach ( $facts as $term => $value ) : ?>
				<div><dt><?php echo esc_html( $term ); ?></dt><dd><?php echo esc_html( $value ); ?></dd></div>
			<?php endforeach; ?>
		</dl>
		<p class="mz-card__note">مشروع توضيحي لا يمثل عميلًا حقيقيًا</p>
	</article>
</li>
