<?php
/**
 * Server-side cache for page data.
 *
 * Building a page's data (courses, batches, SEO, menus…) takes WordPress a second or more.
 * The result is saved and reused until anything changes: saving a post, page, course or
 * student, editing a category, menu or Site Settings bumps the cache version, so visitors
 * never see stale content. Entries also expire after an hour (batch dates move with time).
 * Logged-in editors always get fresh data.
 */
defined( 'ABSPATH' ) || exit;

const EZL_CACHE_TTL = HOUR_IN_SECONDS;

function ezl_cache_version() {
	return (int) get_option( 'ezl_cache_v', 1 );
}

/** Throw away every cached page (old entries are simply never read again and expire). */
function ezl_cache_flush() {
	static $done = false; // once per request is enough
	if ( $done ) {
		return;
	}
	$done = true;
	update_option( 'ezl_cache_v', ezl_cache_version() + 1, true );
}

/**
 * Return the cached value for $key, or build it with $build and cache it.
 * $keep decides whether a built value may be cached (e.g. not 404 pages).
 */
function ezl_cached( $group, $key, $build, $keep = null ) {
	if ( is_user_logged_in() && current_user_can( 'edit_posts' ) ) {
		return $build();
	}
	$name = 'ezl_' . $group . '_' . md5( ezl_cache_version() . '|' . $key );
	$hit  = get_transient( $name );
	if ( false !== $hit ) {
		return $hit;
	}
	$value = $build();
	if ( ! $keep || $keep( $value ) ) {
		set_transient( $name, $value, EZL_CACHE_TTL );
	}
	return $value;
}

/* ---------- Anything that changes content clears the cache ---------- */

foreach ( array( 'save_post', 'deleted_post', 'trashed_post', 'untrashed_post', 'edited_term', 'created_term', 'delete_term', 'wp_update_nav_menu', 'wp_delete_nav_menu', 'switch_theme', 'activated_plugin', 'deactivated_plugin' ) as $ezl_hook ) {
	add_action( $ezl_hook, 'ezl_cache_flush' );
}
unset( $ezl_hook );

add_action( 'updated_option', function ( $option ) {
	if ( 'ezl_cache_v' === $option || 0 === strpos( $option, '_transient' ) || 0 === strpos( $option, '_site_transient' ) ) {
		return;
	}
	if ( 0 === strpos( $option, 'ezl_' ) || 0 === strpos( $option, 'ezp_' ) || 0 === strpos( $option, 'wpseo' ) || in_array( $option, array( 'page_on_front', 'page_for_posts', 'show_on_front', 'blogname', 'blogdescription', 'permalink_structure', 'theme_mods_' . get_option( 'stylesheet' ) ), true ) ) {
		ezl_cache_flush();
	}
} );

// Fields saved outside the normal Save button (imports, scripts, quick edits).
foreach ( array( 'added_post_meta', 'updated_post_meta', 'deleted_post_meta' ) as $ezl_hook ) {
	add_action( $ezl_hook, function ( $meta_id, $object_id, $key ) {
		if ( preg_match( '/^(_ezl_|_ezp_|_yoast_wpseo_|_wp_page_template|_thumbnail_id)/', (string) $key ) ) {
			ezl_cache_flush();
		}
	}, 10, 3 );
}
unset( $ezl_hook );
