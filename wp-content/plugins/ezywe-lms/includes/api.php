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
} );
