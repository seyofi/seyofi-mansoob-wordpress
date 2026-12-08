<?php
defined( 'ABSPATH' ) || exit;
$contact  = home_url( '/#contact' );
$services = mansoob_posts( 'mansoob_service' );
get_header();
?>

<section class="mz-hero" data-hero>
	<div class="mz-hero__stage">
		<img class="mz-hero__poster" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/svc-supervision.webp' ) ); ?>" alt="">
		<canvas class="mz-hero__canvas" role="img" aria-label="مجسم ثلاثي الأبعاد لفيلا حديثة ترتفع من مخططها"></canvas>

		<div class="mz-hero__copy" data-hero-copy>
			<h1><?php mansoob_text( 'hero_title' ); ?></h1>
			<p><?php mansoob_text( 'hero_intro' ); ?></p>
			<div class="mz-actions">
				<a class="mz-btn" href="<?php echo esc_url( $contact ); ?>">اطلب استشارة</a>
				<a class="mz-btn mz-btn--ghost" href="#projects-title">تصفّح المشاريع</a>
			</div>
		</div>

		<div class="mz-hero__phase" data-hero-phase aria-hidden="true">
			<p><b>الهيكل يرتفع</b><span>نتابع الحديد والخرسانة في كل منسوب قبل أن يُغطّى.</span></p>
			<p><b>التشطيب والإنارة</b><span>كهرباء وتكييف ومواد واجهة، منسّقة مع المخطط.</span></p>
		</div>

		<div class="mz-hero__done" data-hero-done>
			<p>هكذا يصير مخططك بيتًا.</p>
			<a class="mz-btn" href="<?php echo esc_url( $contact ); ?>">ابدأ بمخططك</a>
		</div>

		<div class="mz-hud">
			<ol class="mz-phases" aria-label="مراحل المجسم">
				<li data-step class="is-on">المخطط</li>
				<li data-step>الهيكل</li>
				<li data-step>الإنارة</li>
				<li data-step>التسليم</li>
			</ol>
			<p class="mz-level">المنسوب <b class="ltr" data-level>±0.00</b></p>
			<fieldset class="mz-facade">
				<legend>الواجهة</legend>
				<?php foreach ( array( 'حجر', 'أبيض', 'داكن' ) as $i => $label ) : ?>
					<label><input type="radio" name="facade" value="<?php echo (int) $i; ?>" <?php checked( 0, $i ); ?>><span><?php echo esc_html( $label ); ?></span></label>
				<?php endforeach; ?>
			</fieldset>
		</div>
		<p class="mz-hint" data-hint aria-hidden="true">مرّر لترى المبنى يرتفع</p>
	</div>
</section>

<section class="mz-intro" aria-labelledby="services-title">
	<div class="wrap">
		<h2 id="services-title" class="mz-title"><?php mansoob_text( 'services_title' ); ?></h2>
		<p class="mz-lead"><?php mansoob_text( 'services_lead' ); ?></p>
	</div>
</section>

<div class="mz-ascent" data-ascent style="--n:<?php echo (int) count( $services ); ?>">
	<div class="mz-ascent__stage">
		<ol class="mz-ascent__list">
			<?php foreach ( $services as $service ) : ?>
				<?php
				$layer = mansoob_meta( $service, 'layer' );
				$image = mansoob_image_url( $service, 'svc-' . $layer );
				$level = mansoob_meta( $service, 'level' );
				?>
				<li class="mz-slide" data-level="<?php echo esc_attr( $level ); ?>">
					<?php if ( $image ) : ?>
						<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( mansoob_service_alt( $layer ) ); ?>" width="1344" height="756" loading="lazy">
					<?php endif; ?>
					<div class="mz-slide__text">
						<span class="mz-slide__level ltr"><?php echo esc_html( $level ); ?></span>
						<h3><?php echo esc_html( get_the_title( $service ) ); ?></h3>
						<p><?php echo esc_html( $service->post_excerpt ); ?></p>
						<ul class="mz-tags" aria-label="ما تستلمه">
							<?php foreach ( mansoob_lines( $service, 'deliverables' ) as $item ) : ?>
								<li><?php echo esc_html( $item ); ?></li>
							<?php endforeach; ?>
						</ul>
						<a class="mz-more" href="<?php echo esc_url( mansoob_archive_url( 'mansoob_service', '#services-title' ) . '#' . $layer ); ?>">تفاصيل الخدمة</a>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
		<i class="mz-wipe" aria-hidden="true"></i>
		<div class="mz-ruler" aria-hidden="true"><span><i data-ruler-dot></i></span><b class="ltr" data-ruler-level></b></div>
		<p class="mz-credit">صور توضيحية مولّدة بالذكاء الاصطناعي، لا تمثل مشاريع منفذة.</p>
	</div>
</div>

<section class="mz-section" aria-labelledby="projects-title">
	<div class="wrap">
		<h2 id="projects-title" class="mz-title"><?php mansoob_text( 'projects_title' ); ?></h2>
		<p class="mz-lead"><?php mansoob_text( 'projects_lead' ); ?></p>
		<ul class="mz-projects">
			<?php foreach ( mansoob_posts( 'mansoob_project', 3 ) as $project ) : ?>
				<?php get_template_part( 'parts/project-card', null, array( 'project' => $project ) ); ?>
			<?php endforeach; ?>
		</ul>
		<p class="mz-all"><a class="mz-btn mz-btn--ghost" href="<?php echo esc_url( mansoob_archive_url( 'mansoob_project', '#projects-title' ) ); ?>">كل المشاريع</a></p>
	</div>
</section>

<section class="mz-section mz-section--deep" aria-labelledby="process-title">
	<div class="wrap">
		<h2 id="process-title" class="mz-title"><?php mansoob_text( 'process_title' ); ?></h2>
		<p class="mz-lead"><?php mansoob_text( 'process_lead' ); ?></p>
		<ol class="mz-stairs" data-steps>
			<?php foreach ( mansoob_posts( 'mansoob_stage' ) as $n => $stage ) : ?>
				<li style="--i:<?php echo (int) $n; ?>">
					<span aria-hidden="true"><?php echo (int) $n + 1; ?></span>
					<h3><?php echo esc_html( get_the_title( $stage ) ); ?></h3>
					<p><?php echo esc_html( $stage->post_excerpt ); ?></p>
					<p class="mz-approve">تعتمد: <?php echo esc_html( mansoob_meta( $stage, 'approve' ) ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
		<p class="mz-all"><a class="mz-btn mz-btn--ghost" href="<?php echo esc_url( mansoob_page_url( 'process', '#process-title' ) ); ?>">المراحل بالتفصيل</a></p>
	</div>
</section>

<section class="mz-section" aria-labelledby="team-title">
	<div class="wrap">
		<h2 id="team-title" class="mz-title"><?php mansoob_text( 'team_title' ); ?></h2>
		<p class="mz-lead"><?php mansoob_text( 'team_lead' ); ?></p>
		<ul class="mz-team">
			<?php foreach ( mansoob_posts( 'mansoob_member' ) as $member ) : ?>
				<li>
					<?php mansoob_art( 'role-' . mansoob_meta( $member, 'icon' ) ); ?>
					<h3><?php echo esc_html( get_the_title( $member ) ); ?></h3>
					<p><?php echo esc_html( $member->post_excerpt ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<?php get_template_part( 'parts/contact' ); ?>

<?php
get_footer();
