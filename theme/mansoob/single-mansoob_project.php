<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$project = get_post();
	$plan    = mansoob_meta( $project, 'plan' );
	$image   = mansoob_image_url( $project, 'prj-' . $plan );
	$tile    = mansoob_meta( $project, 'tile' );
	$area    = mansoob_meta( $project, 'area' );
	$facts   = array( 'النوع' => mansoob_meta( $project, 'type' ), 'مسطح البناء' => $area ? $area . ' م²' : '', 'المدينة' => mansoob_meta( $project, 'city' ), 'نطاق العمل' => mansoob_meta( $project, 'scope' ) );
	$layers  = array_filter( array_map( 'trim', explode( ',', (string) mansoob_meta( $project, 'services' ) ) ) );
	$all     = mansoob_posts( 'mansoob_project' );
	$at      = array_search( $project->ID, wp_list_pluck( $all, 'ID' ), true );
	?>
	<section class="mz-phero mz-phero--project" data-phero>
		<?php if ( $image ) : ?>
			<img class="mz-phero__image" src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( 'صورة تصورية: ' . get_the_title() ); ?>" width="1344" height="756" data-drift>
		<?php else : ?>
			<div class="mz-phero__drawing plan-tile" style="background-color:<?php echo esc_attr( $tile ); ?>" data-drift aria-hidden="true"><?php mansoob_art( 'plan-' . $plan ); ?></div>
		<?php endif; ?>
		<div class="wrap mz-phero__text">
			<nav aria-label="مسار الصفحة"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">الرئيسية</a> <span aria-hidden="true">/</span> <a href="<?php echo esc_url( mansoob_archive_url( 'mansoob_project', '#projects-title' ) ); ?>">المشاريع</a></nav>
			<h1><?php the_title(); ?></h1>
			<p><?php echo esc_html( $project->post_excerpt ); ?></p>
			<dl class="mz-block">
				<?php foreach ( $facts as $term => $value ) : ?>
					<div><dt><?php echo esc_html( $term ); ?></dt><dd><?php echo esc_html( $value ); ?></dd></div>
				<?php endforeach; ?>
			</dl>
		</div>
	</section>

	<section class="mz-section">
		<div class="wrap mz-story">
			<div data-reveal>
				<h2>التحدي</h2>
				<p class="mz-story__challenge"><?php echo esc_html( mansoob_meta( $project, 'challenge' ) ); ?></p>
				<h2>ما عملناه</h2>
				<ol class="mz-work">
					<?php foreach ( mansoob_lines( $project, 'work' ) as $item ) : ?>
						<li><?php echo esc_html( $item ); ?></li>
					<?php endforeach; ?>
				</ol>
			</div>
			<figure class="mz-sheet" data-tilt>
				<div class="plan-tile" style="background-color:<?php echo esc_attr( $tile ); ?>" data-draw><?php mansoob_art( 'plan-' . $plan ); ?></div>
				<figcaption>المخطط المبسط للمشروع</figcaption>
			</figure>
		</div>
		<div class="wrap mz-given" data-reveal>
			<div>
				<h2>ما استلمه المالك</h2>
				<ul class="mz-tags">
					<?php foreach ( mansoob_lines( $project, 'handover' ) as $item ) : ?>
						<li><?php echo esc_html( $item ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<div>
				<h2>الخدمات المقدمة</h2>
				<ul class="mz-tags">
					<?php foreach ( $layers as $layer ) : ?>
						<?php $service = get_page_by_path( $layer, OBJECT, 'mansoob_service' ); ?>
						<?php if ( $service ) : ?>
							<li><a href="<?php echo esc_url( mansoob_archive_url( 'mansoob_service', '#services-title' ) . '#' . $layer ); ?>"><?php echo esc_html( get_the_title( $service ) ); ?></a></li>
						<?php endif; ?>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
		<p class="mz-credit">مشروع توضيحي لا يمثل عميلًا حقيقيًا<?php echo $image ? '، وصورته مولّدة بالذكاء الاصطناعي' : ''; ?>.</p>
	</section>

	<?php if ( false !== $at && count( $all ) > 1 ) : ?>
		<nav class="wrap mz-around" aria-label="مشاريع أخرى">
			<?php foreach ( array( 'المشروع السابق' => $at - 1, 'المشروع التالي' => $at + 1 ) as $label => $i ) : ?>
				<?php $other = $all[ ( $i + count( $all ) ) % count( $all ) ]; ?>
				<a href="<?php echo esc_url( get_permalink( $other ) ); ?>"><small><?php echo esc_html( $label ); ?></small><b><?php echo esc_html( get_the_title( $other ) ); ?></b></a>
			<?php endforeach; ?>
		</nav>
	<?php endif; ?>
	<?php
endwhile;
get_template_part( 'parts/cta' );
get_footer();
