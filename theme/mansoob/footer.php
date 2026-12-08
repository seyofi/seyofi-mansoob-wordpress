<?php defined( 'ABSPATH' ) || exit; ?>
</main>
<footer class="mz-footer">
	<div class="wrap">
		<img alt="<?php bloginfo( 'name' ); ?>" width="109" height="36" src="<?php echo esc_url( get_theme_file_uri( 'assets/brand/logo-ar-reversed.svg' ) ); ?>">
		<p><?php mansoob_text( 'footer_note' ); ?></p>
		<nav aria-label="روابط أسفل الصفحة">
			<ul>
				<?php foreach ( mansoob_menu() as $item ) : ?>
					<li><a href="<?php echo esc_url( $item[0] ); ?>"><?php echo esc_html( $item[1] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>
		<ul>
			<?php foreach ( array( 'privacy' => 'الخصوصية', 'terms' => 'الشروط' ) as $slug => $label ) : ?>
				<?php if ( get_page_by_path( $slug ) ) : ?>
					<li><a href="<?php echo esc_url( mansoob_page_url( $slug ) ); ?>"><?php echo esc_html( $label ); ?></a></li>
				<?php endif; ?>
			<?php endforeach; ?>
		</ul>
		<p><span lang="en" class="ltr">© <?php echo esc_html( wp_date( 'Y' ) ); ?> Seyofi Intelligent Core. All Rights Reserved.</span></p>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
