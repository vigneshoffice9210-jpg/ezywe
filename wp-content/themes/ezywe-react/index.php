<?php
/**
 * Single entry point for every URL.
 * 1. WordPress/Yoast print SEO tags for the current URL in <head>.
 * 2. A crawlable HTML version of the page is rendered inside #root.
 * 3. The React app mounts on #root using the same data (no second request).
 */
defined( 'ABSPATH' ) || exit;

$ezt_path = function_exists( 'ezl_rel' ) ? ezl_rel( $_SERVER['REQUEST_URI'] ?? '/' ) : '/';
$ezt_res  = function_exists( 'ezl_resolve' ) ? ezl_resolve( $ezt_path ) : array( 'status' => 200, 'type' => 'page', 'data' => array(), 'seo' => array() );
$ezt_site = function_exists( 'ezl_site_data' ) ? ezl_site_data() : array();

if ( 404 === (int) $ezt_res['status'] && ! is_404() ) {
	status_header( 404 );
	nocache_headers();
}

$ezt_boot = array(
	'base'    => untrailingslashit( (string) wp_parse_url( home_url(), PHP_URL_PATH ) ),
	'api'     => esc_url_raw( rest_url( 'ezywe/v1/' ) ),
	'site'    => $ezt_site,
	'initial' => array_merge( array( 'path' => $ezt_path ), $ezt_res ),
);
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="ez-boot-loader" aria-hidden="true"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/mark.svg' ) ); ?>" alt="" width="56" height="70"></div>
<div id="root"><?php ezt_fallback( $ezt_res, $ezt_site ); ?></div>
<script>window.EZYWE=<?php echo wp_json_encode( $ezt_boot, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?>;</script>
<?php wp_footer(); ?>
</body>
</html>
