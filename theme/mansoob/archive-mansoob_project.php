<?php
defined( 'ABSPATH' ) || exit;
$projects = mansoob_posts( 'mansoob_project' );
$types    = array_values( array_unique( array_filter( array_map( function ( $p ) {
	return mansoob_meta( $p, 'type' );
}, $projects ) ) ) );
get_header();
get_template_part( 'parts/page-hero', null, array(
	'title' => 'المشاريع',
	'lead'  => get_theme_mod( 'mansoob_projects_lead', mansoob_texts()['projects_lead'][1] ),
	'image' => 'prj-office-building',
) );
?>
<section class="mz-section" aria-label="قائمة المشاريع">
	<div class="wrap">
		<div class="mz-filter" data-filter hidden>
			<button type="button" aria-pressed="true" value="">الكل</button>
			<?php foreach ( $types as $type ) : ?>
				<button type="button" aria-pressed="false" value="<?php echo esc_attr( $type ); ?>"><?php echo esc_html( $type ); ?></button>
			<?php endforeach; ?>
		</div>
		<p class="sr-only" role="status" data-filter-count></p>
		<ul class="mz-projects">
			<?php foreach ( $projects as $project ) : ?>
				<?php get_template_part( 'parts/project-card', null, array( 'project' => $project ) ); ?>
			<?php endforeach; ?>
		</ul>
		<p class="mz-credit">الصور تصورية مولّدة بالذكاء الاصطناعي، والمشاريع توضيحية.</p>
	</div>
</section>
<?php
get_template_part( 'parts/cta' );
get_footer();
