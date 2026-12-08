<?php
/** Demonstration only: fills a fresh WordPress with منسوب's demonstration content. */
require_once '/wordpress/wp-load.php';

if ( get_posts( array( 'post_type' => 'mansoob_service', 'numberposts' => 1 ) ) ) {
	return;
}
$seed = json_decode( file_get_contents( '/wordpress/wp-content/themes/mansoob/data/seed.json' ), true );

$add = function ( $type, $title, $excerpt, $order, $meta ) {
	$id = wp_insert_post( array(
		'post_type'    => $type,
		'post_status'  => 'publish',
		'post_title'   => $title,
		'post_excerpt' => $excerpt,
		'menu_order'   => $order,
	) );
	foreach ( $meta as $key => $value ) {
		update_post_meta( $id, '_mansoob_' . $key, wp_slash( $value ) );
	}
};

foreach ( $seed['services'] as $i => $s ) {
	$add( 'mansoob_service', $s['name']['ar'], $s['summary']['ar'], $i, array(
		'layer'        => $s['key'],
		'level'        => $s['level'],
		'deliverables' => implode( "\n", $s['deliverables']['ar'] ),
	) );
}
foreach ( $seed['projects'] as $i => $p ) {
	$add( 'mansoob_project', $p['name']['ar'], $p['brief']['ar'], $i, array(
		'type'  => $seed['typeLabels'][ $p['type'] ]['ar'],
		'area'  => $p['area'],
		'city'  => $seed['cityLabels'][ $p['city'] ]['ar'],
		'scope' => $p['scope']['ar'],
		'tile'  => $seed['cityTile'][ $p['city'] ],
		'plan'  => $p['slug'],
	) );
}
foreach ( $seed['stages'] as $i => $s ) {
	$add( 'mansoob_stage', $s['name']['ar'], $s['summary']['ar'], $i, array( 'approve' => $s['approve']['ar'] ) );
}
foreach ( $seed['team'] as $i => $m ) {
	$add( 'mansoob_member', $m['role']['ar'], $m['summary']['ar'], $i, array( 'icon' => $m['key'] ) );
}
