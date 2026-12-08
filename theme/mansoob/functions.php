<?php
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	register_nav_menus( array( 'primary' => 'القائمة الرئيسية' ) );
} );

/** The منسوب mark in the browser tab until the owner sets a site icon. */
add_action( 'wp_head', function () {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( get_theme_file_uri( 'assets/brand/icon.svg' ) ) . '">' . "
";
	}
} );

add_action( 'wp_enqueue_scripts', function () {
	$v = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'mansoob-site', get_theme_file_uri( 'assets/css/site.css' ), array(), $v );
	wp_enqueue_style( 'mansoob-theme', get_theme_file_uri( 'assets/css/theme.css' ), array( 'mansoob-site' ), $v );
	if ( is_front_page() ) {
		wp_enqueue_script( 'mansoob-hero', get_theme_file_uri( 'assets/js/hero3d.js' ), array(), $v, true );
	}
	wp_enqueue_script( 'mansoob-home', get_theme_file_uri( 'assets/js/home.js' ), array(), $v, true );
	// The design brings its own styles; WordPress block styles would override them.
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'global-styles' );
}, 100 );

/** Texts the client edits under المظهر ← تخصيص ← نصوص الصفحة الرئيسية. */
function mansoob_texts() {
	return array(
		'demo_notice'    => array( 'شريط التنبيه أعلى الموقع', 'موقع توضيحي: «منسوب» منشأة غير حقيقية، وصوره مولّدة بالذكاء الاصطناعي.' ),
		'hero_title'     => array( 'العنوان الرئيسي', 'من المخطط إلى المبنى، ونبقى حتى التسليم' ),
		'hero_intro'     => array( 'المقدمة', 'نصمّم الفلل والمباني السكنية والتجارية الحديثة ونشرف على تنفيذها وفق كود البناء السعودي، من جهة واحدة مسؤولة.' ),
		'services_title' => array( 'عنوان الخدمات', 'خدماتنا من الأساس إلى السطح' ),
		'services_lead'  => array( 'وصف الخدمات', 'اصعد مع المبنى: لكل منسوب خدمة، ولكل خدمة مخرجات مكتوبة تستلمها. اطلب واحدة أو المشروع كله.' ),
		'projects_title' => array( 'عنوان المشاريع', 'مشاريع من المخطط إلى الواقع' ),
		'projects_lead'  => array( 'وصف المشاريع', 'صورة تصورية لكل مشروع، ومخططه بضغطة، وبياناته كما في زاوية اللوحة.' ),
		'process_title'  => array( 'عنوان المراحل', 'خمس مراحل، ولك قرار في كل مرحلة' ),
		'process_lead'   => array( 'وصف المراحل', 'لا ننتقل إلى مرحلة قبل أن تعتمد التي قبلها.' ),
		'team_title'     => array( 'عنوان الفريق', 'من يعمل على مشروعك' ),
		'team_lead'      => array( 'وصف الفريق', 'أربعة تخصصات تجتمع على المخطط نفسه.' ),
		'contact_title'  => array( 'عنوان التواصل', 'حدّثنا عن أرضك أو مبناك' ),
		'contact_lead'   => array( 'وصف التواصل', 'أرسل التفاصيل الأساسية، ونحدد موعدًا لزيارة الموقع.' ),
		'footer_note'    => array( 'نص التذييل', '«منسوب» منشأة غير حقيقية. هذا تصميم توضيحي يعرض أسلوب العمل، ولا يُقدّم خدمات هندسية.' ),
	);
}

function mansoob_text( $key ) {
	echo esc_html( get_theme_mod( 'mansoob_' . $key, mansoob_texts()[ $key ][1] ) );
}

add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_section( 'mansoob_texts', array( 'title' => 'نصوص الصفحة الرئيسية', 'priority' => 30 ) );
	foreach ( mansoob_texts() as $key => $def ) {
		$wp_customize->add_setting( 'mansoob_' . $key, array( 'default' => $def[1], 'sanitize_callback' => 'sanitize_textarea_field' ) );
		$wp_customize->add_control( 'mansoob_' . $key, array( 'label' => $def[0], 'section' => 'mansoob_texts', 'type' => 'textarea' ) );
	}
} );

/** Drawings shipped with the theme (our own files, printed as they are). */
function mansoob_art( $name ) {
	$file = get_theme_file_path( 'art/' . sanitize_file_name( $name ) . '.svg' );
	if ( is_readable( $file ) ) {
		echo file_get_contents( $file ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
}

/** The picture of a service or project: its featured image, or the one shipped with the theme. */
function mansoob_image_url( $post, $name ) {
	if ( has_post_thumbnail( $post ) ) {
		return get_the_post_thumbnail_url( $post, 'full' );
	}
	$path = 'assets/img/' . sanitize_file_name( $name ) . '.webp';
	return is_readable( get_theme_file_path( $path ) ) ? get_theme_file_uri( $path ) : '';
}

function mansoob_posts( $type, $count = -1 ) {
	return get_posts( array( 'post_type' => $type, 'numberposts' => $count, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
}

function mansoob_meta( $post, $key ) {
	return get_post_meta( $post->ID, '_mansoob_' . $key, true );
}

/** Menu links: the assigned WordPress menu, or the sections of the home page. */
function mansoob_menu() {
	$locations = get_nav_menu_locations();
	$items     = ! empty( $locations['primary'] ) ? wp_get_nav_menu_items( $locations['primary'] ) : array();
	if ( $items ) {
		return array_map( function ( $item ) {
			return array( $item->url, $item->title );
		}, $items );
	}
	$home = home_url( '/' );
	return array(
		array( $home . '#services-title', 'الخدمات' ),
		array( $home . '#projects-title', 'المشاريع' ),
		array( $home . '#process-title', 'مراحل العمل' ),
		array( $home . '#team-title', 'من نحن' ),
		array( $home . '#contact', 'تواصل' ),
	);
}
