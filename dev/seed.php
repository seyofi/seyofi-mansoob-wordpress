<?php
/** Demonstration only: fills a fresh WordPress with منسوب's demonstration content. */
require_once '/wordpress/wp-load.php';

if ( get_posts( array( 'post_type' => 'mansoob_service', 'numberposts' => 1 ) ) ) {
	return;
}
$seed = json_decode( file_get_contents( '/wordpress/wp-content/themes/mansoob/data/seed.json' ), true );

$add = function ( $type, $title, $excerpt, $order, $meta, $slug = '', $content = '' ) {
	$id = wp_insert_post( array(
		'post_type'    => $type,
		'post_status'  => 'publish',
		'post_title'   => $title,
		'post_excerpt' => $excerpt,
		'post_content' => $content,
		'post_name'    => $slug,
		'menu_order'   => $order,
	) );
	foreach ( $meta as $key => $value ) {
		update_post_meta( $id, '_mansoob_' . $key, wp_slash( $value ) );
	}
};
$lines = function ( $items ) {
	return implode( "\n", $items );
};

foreach ( $seed['services'] as $i => $s ) {
	$add( 'mansoob_service', $s['name']['ar'], $s['summary']['ar'], $i, array(
		'layer'        => $s['key'],
		'level'        => $s['level'],
		'deliverables' => $lines( $s['deliverables']['ar'] ),
		'needed'       => $s['needed']['ar'],
		'from'         => $s['from']['ar'],
		'example'      => $s['example'],
	), $s['key'] );
}
foreach ( $seed['projects'] as $i => $p ) {
	$add( 'mansoob_project', $p['name']['ar'], $p['brief']['ar'], $i, array(
		'type'      => $seed['typeLabels'][ $p['type'] ]['ar'],
		'area'      => $p['area'],
		'city'      => $seed['cityLabels'][ $p['city'] ]['ar'],
		'scope'     => $p['scope']['ar'],
		'tile'      => $seed['cityTile'][ $p['city'] ],
		'plan'      => $p['slug'],
		'challenge' => $p['challenge']['ar'],
		'work'      => $lines( $p['work']['ar'] ),
		'handover'  => $lines( $p['handover']['ar'] ),
		'services'  => implode( ',', $p['services'] ),
	), $p['slug'] );
}
foreach ( $seed['stages'] as $i => $s ) {
	$add( 'mansoob_stage', $s['name']['ar'], $s['summary']['ar'], $i, array(
		'approve' => $s['approve']['ar'],
		'yours'   => $s['yours']['ar'],
		'receive' => $s['receive']['ar'],
	) );
}
foreach ( $seed['team'] as $i => $m ) {
	$add( 'mansoob_member', $m['role']['ar'], $m['summary']['ar'], $i, array(
		'icon' => $m['key'],
		'owns' => $lines( $m['owns']['ar'] ),
	) );
}

// The pages, with addresses such as /about/.
foreach ( array( 1, 2, 3 ) as $default ) { // WordPress's own sample post and pages
	wp_delete_post( $default, true );
}
foreach ( $seed['pages'] as $i => $page ) {
	$add( 'page', $page['title'], $page['excerpt'], $i, array(), $page['slug'], $page['content'] );
}
global $wp_rewrite;
$wp_rewrite->set_permalink_structure( '/%postname%/' );
flush_rewrite_rules( false );
