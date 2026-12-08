<?php
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_post_type_support( 'page', 'excerpt' ); // the line under a page's title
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
	wp_enqueue_script( 'mansoob-motion', get_theme_file_uri( 'assets/js/motion.js' ), array(), $v, true );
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

/** A field with one item per line, as a list. */
function mansoob_lines( $post, $key ) {
	return array_filter( array_map( 'trim', explode( "\n", (string) mansoob_meta( $post, $key ) ) ) );
}

/** What each service picture shows (read aloud to visitors who cannot see it). */
function mansoob_service_alt( $layer ) {
	$alts = array(
		'soil'        => 'حفر الأساسات وحديد التسليح في موقع بناء',
		'arch'        => 'ردهة مدخل بارتفاع دورين وجدار خشبي',
		'structure'   => 'هيكل خرساني قيد الإنشاء ورافعة وقت الغروب',
		'mep'         => 'غرفة معيشة بإنارة مخفية وفتحات تكييف خطية',
		'roof'        => 'سطح بمظلة خشبية وألواح شمسية',
		'supervision' => 'مبنى سكني حديث مكتمل وقت الغروب',
	);
	return isset( $alts[ $layer ] ) ? $alts[ $layer ] : '';
}

/** The address of a page by its slug, or the matching section of the home page. */
function mansoob_page_url( $slug, $anchor = '' ) {
	$page = get_page_by_path( $slug );
	return $page && 'publish' === $page->post_status ? get_permalink( $page ) : home_url( '/' ) . $anchor;
}

/** The list of all services or projects, or the matching section of the home page. */
function mansoob_archive_url( $type, $anchor ) {
	$link = get_post_type_archive_link( $type );
	return $link ? $link : home_url( '/' ) . $anchor;
}

/** Menu links: the assigned WordPress menu, or the theme's own pages. */
function mansoob_menu() {
	$locations = get_nav_menu_locations();
	$items     = ! empty( $locations['primary'] ) ? wp_get_nav_menu_items( $locations['primary'] ) : array();
	if ( $items ) {
		return array_map( function ( $item ) {
			return array( $item->url, $item->title );
		}, $items );
	}
	return array(
		array( mansoob_archive_url( 'mansoob_service', '#services-title' ), 'الخدمات' ),
		array( mansoob_archive_url( 'mansoob_project', '#projects-title' ), 'المشاريع' ),
		array( mansoob_page_url( 'process', '#process-title' ), 'مراحل العمل' ),
		array( mansoob_page_url( 'about', '#team-title' ), 'من نحن' ),
		array( mansoob_page_url( 'contact', '#contact' ), 'تواصل' ),
	);
}

/** Marks the menu link of the page being read. */
function mansoob_current( $url ) {
	$here = trailingslashit( (string) wp_parse_url( home_url( add_query_arg( array() ) ), PHP_URL_PATH ) );
	$link = trailingslashit( (string) wp_parse_url( $url, PHP_URL_PATH ) );
	$part = false === strpos( $url, '#' ) && ! is_front_page() && 0 === strpos( $here, $link ) && trailingslashit( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ) ) !== $link;
	if ( $part ) {
		echo ' aria-current="page"';
	}
}
