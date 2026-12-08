<?php
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'parts/page-hero', null, array( 'title' => 'هذا المنسوب غير موجود', 'lead' => 'الصفحة التي طلبتها ليست هنا. ارجع إلى الرئيسية أو تصفّح المشاريع.' ) );
?>
<section class="mz-section">
	<div class="wrap mz-actions">
		<a class="mz-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">الرئيسية</a>
		<a class="mz-btn mz-btn--ghost" href="<?php echo esc_url( mansoob_archive_url( 'mansoob_project', '#projects-title' ) ); ?>">المشاريع</a>
	</div>
</section>
<?php
get_footer();
