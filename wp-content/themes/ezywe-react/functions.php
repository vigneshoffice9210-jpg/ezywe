<?php
/**
 * EzyWe React bridge theme.
 *
 * Production: loads the built React app from /dist (Vite manifest).
 * Development: add  define( 'EZYWE_VITE_DEV', 'http://localhost:5173' );  to wp-config.php
 *              and run  npm run dev  in /frontend for hot reload.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'script', 'style' ) );
	add_theme_support( 'responsive-embeds' );
	register_nav_menus( array(
		'primary' => __( 'Header menu', 'ezywe-react' ),
		'footer'  => __( 'Footer menu', 'ezywe-react' ),
	) );
} );

/* Lean <head>: the React app styles everything itself. */
add_action( 'init', function () {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'rest_output_link_wp_head' );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
} );
add_action( 'wp_enqueue_scripts', function () {
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'global-styles' );
}, 100 );
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
remove_action( 'wp_body_open', 'wp_global_styles_render_svg_filters' );

/**
 * Print the React app's CSS/JS tags.
 */
function ezt_assets( $where ) {
	if ( defined( 'EZYWE_VITE_DEV' ) && EZYWE_VITE_DEV ) {
		if ( 'head' === $where ) {
			$dev = untrailingslashit( EZYWE_VITE_DEV );
			echo '<script type="module">import RefreshRuntime from "' . esc_url( $dev ) . '/@react-refresh";RefreshRuntime.injectIntoGlobalHook(window);window.$RefreshReg$=()=>{};window.$RefreshSig$=()=>(t)=>t;window.__vite_plugin_react_preamble_installed__=true;</script>' . "\n";
			echo '<script type="module" src="' . esc_url( $dev ) . '/@vite/client"></script>' . "\n";
			echo '<script type="module" src="' . esc_url( $dev ) . '/src/main.jsx"></script>' . "\n";
		}
		return;
	}
	$manifest_file = get_theme_file_path( 'dist/.vite/manifest.json' );
	if ( ! file_exists( $manifest_file ) ) {
		return;
	}
	$manifest = json_decode( (string) file_get_contents( $manifest_file ), true );
	$entry    = $manifest['src/main.jsx'] ?? null;
	if ( ! $entry ) {
		return;
	}
	$base = get_theme_file_uri( 'dist/' );
	if ( 'head' === $where ) {
		foreach ( (array) ( $entry['css'] ?? array() ) as $css ) {
			echo '<link rel="stylesheet" href="' . esc_url( $base . $css ) . '">' . "\n";
		}
		echo '<link rel="modulepreload" href="' . esc_url( $base . $entry['file'] ) . '">' . "\n";
	} else {
		echo '<script type="module" src="' . esc_url( $base . $entry['file'] ) . '"></script>' . "\n";
	}
}

add_action( 'wp_head', function () {
	echo '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
	echo '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">' . "\n";
	echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( get_theme_file_uri( 'assets/favicon.svg' ) ) . '">' . "\n";
	echo '<meta name="theme-color" content="#0d0628">' . "\n";
	ezt_assets( 'head' );
}, 5 );

add_action( 'wp_footer', function () {
	ezt_assets( 'footer' );
}, 50 );

/* Never redirect /courses/ → a guessed URL; React handles routing. */
add_filter( 'do_redirect_guess_404_permalink', '__return_false' );

require get_template_directory() . '/inc/fallback.php';
require get_template_directory() . '/inc/shell.php';     // ezt_render(): the page every template prints.
require get_template_directory() . '/inc/templates.php'; // Templates per menu page + common course template, and their fields.
