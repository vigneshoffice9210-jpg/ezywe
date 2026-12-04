<?php
/**
 * REST API for the React frontend — namespace ezywe/v1.
 *
 * GET  /wp-json/ezywe/v1/site                → header/footer/global data
 * GET  /wp-json/ezywe/v1/route?path=/x/y/    → page data + SEO for any URL
 * POST /wp-json/ezywe/v1/enquiry             → store an enquiry (see enquiries.php)
 */
defined( 'ABSPATH' ) || exit;

add_action( 'rest_api_init', function () {
	register_rest_route( 'ezywe/v1', '/site', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'callback'            => function () {
			return rest_ensure_response( ezl_site_data() );
		},
	) );

	register_rest_route( 'ezywe/v1', '/route', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'args'                => array(
			'path' => array( 'type' => 'string', 'default' => '/', 'sanitize_callback' => 'sanitize_text_field' ),
		),
		'callback'            => function ( WP_REST_Request $req ) {
			$res = ezl_resolve( $req['path'] );
			return new WP_REST_Response( $res, 200 ); // 404 is reported inside the payload.
		},
	) );

	register_rest_route( 'ezywe/v1', '/search', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'args'                => array(
			'q' => array( 'type' => 'string', 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ),
		),
		'callback'            => function ( WP_REST_Request $req ) {
			return rest_ensure_response( ezl_search( (string) $req['q'] ) );
		},
	) );
} );

/**
 * Global site search: courses (title, text, tools/skills), categories, posts and pages.
 * Add-ons can append groups through the `ezl_search_results` filter.
 */
function ezl_search( $q ) {
	$q = trim( $q );
	if ( mb_strlen( $q ) < 2 ) {
		return array( 'q' => $q, 'results' => array() );
	}
	$out = array();

	// Courses: full-text, plus a match on tools/skills/topics stored in meta.
	$ids = get_posts( array( 'post_type' => 'course', 's' => $q, 'numberposts' => 8, 'fields' => 'ids' ) );
	$ids = array_merge( $ids, get_posts( array(
		'post_type'   => 'course',
		'numberposts' => 8,
		'fields'      => 'ids',
		'meta_query'  => array(
			'relation' => 'OR',
			array( 'key' => '_ezl_skills', 'value' => $q, 'compare' => 'LIKE' ),
			array( 'key' => '_ezl_tagline', 'value' => $q, 'compare' => 'LIKE' ),
			array( 'key' => '_ezl_modules', 'value' => $q, 'compare' => 'LIKE' ),
		),
	) ) );
	foreach ( array_slice( array_unique( $ids ), 0, 6 ) as $id ) {
		$out[] = array(
			'type'  => 'course',
			'title' => ezl_t( get_the_title( $id ) ),
			'path'  => ezl_rel( get_permalink( $id ) ),
			'meta'  => trim( ezl_get( $id, 'duration' ) . ' · ' . ezl_get( $id, 'level' ), ' ·' ),
			'icon'  => ezl_get( $id, 'icon' ),
		);
	}

	foreach ( get_terms( array( 'taxonomy' => 'course_category', 'name__like' => $q, 'hide_empty' => true, 'number' => 3 ) ) as $t ) {
		$out[] = array( 'type' => 'category', 'title' => ezl_t( $t->name ), 'path' => ezl_rel( get_term_link( $t ) ), 'meta' => sprintf( _n( '%d course', '%d courses', $t->count, 'ezywe-lms' ), $t->count ), 'icon' => 'layers' );
	}

	foreach ( get_posts( array( 'post_type' => 'post', 's' => $q, 'numberposts' => 4 ) ) as $p ) {
		$out[] = array( 'type' => 'post', 'title' => ezl_t( get_the_title( $p ) ), 'path' => ezl_rel( get_permalink( $p ) ), 'meta' => get_the_date( 'j M Y', $p ), 'icon' => 'book' );
	}

	$front = (int) get_option( 'page_on_front' );
	foreach ( get_posts( array( 'post_type' => 'page', 's' => $q, 'numberposts' => 4, 'exclude' => array( $front ) ) ) as $p ) {
		$out[] = array( 'type' => 'page', 'title' => ezl_t( get_the_title( $p ) ), 'path' => ezl_rel( get_permalink( $p ) ), 'meta' => '', 'icon' => 'arrow' );
	}

	return array( 'q' => $q, 'results' => apply_filters( 'ezl_search_results', $out, $q ) );
}

add_action( 'rest_api_init', function () {
} );
