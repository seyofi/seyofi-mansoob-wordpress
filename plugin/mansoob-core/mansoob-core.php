<?php
/**
 * Plugin Name: Mansoob Core
 * Description: محتوى موقع منسوب (الخدمات والمشاريع والمراحل والفريق) وطلبات الزوار. يبقى المحتوى عند تغيير القالب.
 * Version: 0.1.0
 * Requires PHP: 7.4
 * Author: Seyofi Intelligent Core
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

defined( 'ABSPATH' ) || exit;

/** Content types: plural, singular, dashicon, extra fields (key => [label, type]). */
function mansoob_types() {
	return array(
		'mansoob_service' => array( 'الخدمات', 'خدمة', 'hammer', array(
			'layer'        => array( 'طبقة الرسم (soil, arch, structure, mep, roof, supervision)', 'text' ),
			'level'        => array( 'المنسوب المعروض بجانب الاسم', 'text' ),
			'deliverables' => array( 'ما يستلمه العميل (سطر لكل بند)', 'textarea' ),
			'needed'       => array( 'متى تحتاجها', 'textarea' ),
			'from'         => array( 'ما نحتاجه من العميل', 'textarea' ),
			'example'      => array( 'مشروع مثال (الاسم اللطيف للمشروع)', 'text' ),
		) ),
		'mansoob_project' => array( 'المشاريع', 'مشروع', 'building', array(
			'type'  => array( 'النوع', 'text' ),
			'area'  => array( 'مسطح البناء بالمتر المربع', 'number' ),
			'city'  => array( 'المدينة', 'text' ),
			'scope' => array( 'نطاق العمل', 'text' ),
			'tile'  => array( 'لون خلفية المخطط', 'color' ),
			'plan'  => array( 'رسم المخطط (يظهر إن لم تضع صورة بارزة)', 'text' ),
			'challenge' => array( 'التحدي', 'textarea' ),
			'work'      => array( 'ما عملناه (سطر لكل بند)', 'textarea' ),
			'handover'  => array( 'ما استلمه المالك (سطر لكل بند)', 'textarea' ),
			'services'  => array( 'الخدمات المقدمة (مفاتيح الطبقات مفصولة بفواصل)', 'text' ),
		) ),
		'mansoob_stage' => array( 'مراحل العمل', 'مرحلة', 'list-view', array(
			'approve' => array( 'ما يعتمده العميل في المرحلة', 'text' ),
			'yours'   => array( 'ما على العميل', 'textarea' ),
			'receive' => array( 'ما يستلمه العميل', 'textarea' ),
		) ),
		'mansoob_member' => array( 'الفريق', 'تخصص', 'groups', array(
			'icon' => array( 'الرمز (lead, structural, mep, site)', 'text' ),
			'owns' => array( 'مسؤول عن (سطر لكل بند)', 'textarea' ),
		) ),
	);
}

function mansoob_register_types() {
	// Services and projects have their own pages; stages and team members appear inside pages.
	$archives = array( 'mansoob_service' => 'services', 'mansoob_project' => 'projects' );
	foreach ( mansoob_types() as $type => $def ) {
		$slug = isset( $archives[ $type ] ) ? $archives[ $type ] : false;
		register_post_type( $type, array(
			'labels'       => array( 'name' => $def[0], 'singular_name' => $def[1], 'add_new_item' => 'إضافة ' . $def[1], 'edit_item' => 'تعديل ' . $def[1] ),
			'public'       => (bool) $slug,
			'has_archive'  => $slug,
			'rewrite'      => $slug ? array( 'slug' => $slug, 'with_front' => false ) : false,
			'show_ui'      => true,
			'show_in_rest' => false,
			'menu_icon'    => 'dashicons-' . $def[2],
			'supports'     => array( 'title', 'excerpt', 'thumbnail', 'page-attributes' ),
		) );
	}
	register_post_type( 'mansoob_request', array(
		'labels'       => array( 'name' => 'طلبات الزوار', 'singular_name' => 'طلب' ),
		'public'       => false,
		'show_ui'      => true,
		'menu_icon'    => 'dashicons-email',
		'supports'     => array( 'title', 'editor' ),
		'capabilities' => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap' => true,
	) );
}
add_action( 'init', 'mansoob_register_types' );

register_activation_hook( __FILE__, function () {
	mansoob_register_types();
	flush_rewrite_rules();
} );

add_action( 'add_meta_boxes', function () {
	foreach ( mansoob_types() as $type => $def ) {
		add_meta_box( 'mansoob_fields', 'تفاصيل', 'mansoob_fields_box', $type, 'normal', 'high' );
	}
} );

function mansoob_fields_box( $post ) {
	wp_nonce_field( 'mansoob_fields', 'mansoob_fields_nonce' );
	foreach ( mansoob_types()[ $post->post_type ][3] as $key => $field ) {
		list( $label, $kind ) = $field;
		$value = get_post_meta( $post->ID, '_mansoob_' . $key, true );
		echo '<p><label for="mansoob_' . esc_attr( $key ) . '"><strong>' . esc_html( $label ) . '</strong></label><br>';
		if ( 'textarea' === $kind ) {
			echo '<textarea class="widefat" rows="4" id="mansoob_' . esc_attr( $key ) . '" name="mansoob[' . esc_attr( $key ) . ']">' . esc_textarea( $value ) . '</textarea>';
		} else {
			echo '<input class="widefat" type="' . esc_attr( $kind ) . '" id="mansoob_' . esc_attr( $key ) . '" name="mansoob[' . esc_attr( $key ) . ']" value="' . esc_attr( $value ) . '">';
		}
		echo '</p>';
	}
}

add_action( 'save_post', function ( $post_id, $post ) {
	$types = mansoob_types();
	if ( ! isset( $types[ $post->post_type ], $_POST['mansoob_fields_nonce'] )
		|| ! wp_verify_nonce( sanitize_key( $_POST['mansoob_fields_nonce'] ), 'mansoob_fields' )
		|| ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$sent = isset( $_POST['mansoob'] ) ? wp_unslash( (array) $_POST['mansoob'] ) : array();
	foreach ( $types[ $post->post_type ][3] as $key => $field ) {
		$value = isset( $sent[ $key ] ) ? $sent[ $key ] : '';
		$value = 'textarea' === $field[1] ? sanitize_textarea_field( $value ) : sanitize_text_field( $value );
		update_post_meta( $post_id, '_mansoob_' . $key, $value );
	}
}, 10, 2 );

function mansoob_project_types() {
	return array( 'villa' => 'فيلا سكنية', 'commercial' => 'مبنى تجاري', 'industrial' => 'مستودع أو منشأة صناعية', 'renovation' => 'ترميم أو إضافة' );
}

/** The request form (home and contact pages): saved in the dashboard under «طلبات الزوار». */
function mansoob_handle_request() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( 'request', $back );
	$fail = function () use ( $back ) {
		wp_safe_redirect( add_query_arg( 'request', 'error', $back ) . '#contact' );
		exit;
	};
	if ( ! isset( $_POST['mansoob_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['mansoob_nonce'] ), 'mansoob_request' ) || ! empty( $_POST['website'] ) ) {
		$fail();
	}
	$get    = function ( $key, $max ) {
		return mb_substr( sanitize_text_field( wp_unslash( isset( $_POST[ $key ] ) ? $_POST[ $key ] : '' ) ), 0, $max );
	};
	$name   = $get( 'full_name', 80 );
	$mobile = strtr( $get( 'mobile', 20 ), array_combine( array( '٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩' ), range( 0, 9 ) ) );
	$mobile = preg_replace( '/[\s-]/', '', $mobile );
	$city   = $get( 'city', 60 );
	$types  = mansoob_project_types();
	$type   = $get( 'project_type', 20 );
	if ( '' === $name || '' === $city || ! isset( $types[ $type ] ) || ! preg_match( '/^(05\d{8}|(\+|00)9665\d{8})$/', $mobile ) ) {
		$fail();
	}
	$message = mb_substr( sanitize_textarea_field( wp_unslash( isset( $_POST['message'] ) ? $_POST['message'] : '' ) ), 0, 600 );
	$saved   = wp_insert_post( array(
		'post_type'    => 'mansoob_request',
		'post_status'  => 'private',
		'post_title'   => $name . ' · ' . $city,
		'post_content' => "الجوال: $mobile\nنوع المشروع: {$types[ $type ]}\nالمدينة: $city\n\n$message",
	) );
	if ( ! $saved ) {
		$fail();
	}
	wp_safe_redirect( add_query_arg( 'request', 'sent', $back ) . '#contact' );
	exit;
}
add_action( 'admin_post_nopriv_mansoob_request', 'mansoob_handle_request' );
add_action( 'admin_post_mansoob_request', 'mansoob_handle_request' );
