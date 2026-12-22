<?php
/**
 * Admin conveniences: duplicate course, course list columns, admin-only branded login.
 */
defined( 'ABSPATH' ) || exit;

/* ---------- Duplicate course (quick way to create a new course) ---------- */
add_filter( 'post_row_actions', function ( $actions, $post ) {
	if ( 'course' === $post->post_type && current_user_can( 'edit_posts' ) ) {
		$url                    = wp_nonce_url( admin_url( 'admin-post.php?action=ezl_duplicate&post=' . $post->ID ), 'ezl_dup_' . $post->ID );
		$actions['ezl_duplicate'] = '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Duplicate as new course', 'ezywe-lms' ) . '</a>';
	}
	return $actions;
}, 10, 2 );

add_action( 'admin_post_ezl_duplicate', function () {
	$id = absint( $_GET['post'] ?? 0 );
	check_admin_referer( 'ezl_dup_' . $id );
	if ( ! current_user_can( 'edit_posts' ) || 'course' !== get_post_type( $id ) ) {
		wp_die( esc_html__( 'You cannot duplicate this course.', 'ezywe-lms' ) );
	}
	$src = get_post( $id );
	$new = wp_insert_post( array(
		'post_type'    => 'course',
		'post_status'  => 'draft',
		'post_title'   => $src->post_title . ' (Copy)',
		'post_content' => $src->post_content,
		'post_excerpt' => $src->post_excerpt,
		'menu_order'   => $src->menu_order + 1,
	) );
	foreach ( get_post_meta( $id ) as $k => $vals ) {
		if ( 0 === strpos( $k, '_ezl_' ) || 0 === strpos( $k, '_yoast_wpseo_' ) || '_thumbnail_id' === $k ) {
			update_post_meta( $new, $k, maybe_unserialize( $vals[0] ) );
		}
	}
	delete_post_meta( $new, '_yoast_wpseo_title' );
	delete_post_meta( $new, '_yoast_wpseo_metadesc' );
	delete_post_meta( $new, '_yoast_wpseo_focuskw' );
	wp_set_object_terms( $new, wp_get_object_terms( $id, 'course_category', array( 'fields' => 'ids' ) ), 'course_category' );
	wp_safe_redirect( admin_url( 'post.php?action=edit&post=' . $new ) );
	exit;
} );

/* ---------- Course list columns ---------- */
add_filter( 'manage_course_posts_columns', function ( $cols ) {
	$new = array();
	foreach ( $cols as $k => $v ) {
		$new[ $k ] = $v;
		if ( 'title' === $k ) {
			$new['ezl_duration'] = __( 'Duration', 'ezywe-lms' );
			$new['ezl_featured'] = __( 'Featured', 'ezywe-lms' );
			$new['ezl_order']    = __( 'Order', 'ezywe-lms' );
		}
	}
	return $new;
} );
add_action( 'manage_course_posts_custom_column', function ( $col, $id ) {
	if ( 'ezl_duration' === $col ) {
		echo esc_html( ezl_get( $id, 'duration' ) );
	} elseif ( 'ezl_featured' === $col ) {
		echo ezl_get( $id, 'featured' ) ? '★' : '—';
	} elseif ( 'ezl_order' === $col ) {
		echo (int) get_post_field( 'menu_order', $id );
	}
}, 10, 2 );

/* "New course" shortcut on the dashboard. */
add_action( 'wp_dashboard_setup', function () {
	wp_add_dashboard_widget( 'ezl_quick', __( 'EzyWe — Quick actions', 'ezywe-lms' ), function () {
		$n = wp_count_posts( 'ezl_enquiry' );
		echo '<p><a class="button button-primary" href="' . esc_url( admin_url( 'post-new.php?post_type=course' ) ) . '">' . esc_html__( '+ Add new course', 'ezywe-lms' ) . '</a> ';
		echo '<a class="button" href="' . esc_url( admin_url( 'edit.php?post_type=course' ) ) . '">' . esc_html__( 'Manage courses', 'ezywe-lms' ) . '</a> ';
		echo '<a class="button" href="' . esc_url( admin_url( 'edit.php?post_type=ezl_enquiry' ) ) . '">' . esc_html( sprintf( __( 'Enquiries (%d)', 'ezywe-lms' ), (int) ( $n->private ?? 0 ) ) ) . '</a> ';
		echo '<a class="button" href="' . esc_url( admin_url( 'admin.php?page=ezl-settings' ) ) . '">' . esc_html__( 'Site settings', 'ezywe-lms' ) . '</a></p>';
		echo '<p>' . esc_html__( 'Sitemap (auto-updated):', 'ezywe-lms' ) . ' <a href="' . esc_url( home_url( '/sitemap_index.xml' ) ) . '" target="_blank">' . esc_html( home_url( '/sitemap_index.xml' ) ) . '</a></p>';
	} );
} );

/* ---------- Admin-only login ---------- */
add_filter( 'option_users_can_register', '__return_zero' );

add_action( 'template_redirect', function () {
	$path = trim( ezl_rel( $_SERVER['REQUEST_URI'] ?? '/' ), '/' );
	if ( in_array( $path, array( 'login', 'admin-login' ), true ) ) {
		wp_safe_redirect( is_user_logged_in() ? admin_url() : wp_login_url() );
		exit;
	}
}, 1 );

add_filter( 'login_headerurl', function () {
	return home_url( '/' );
} );
add_action( 'login_enqueue_scripts', function () {
	$logo = get_theme_file_uri( 'assets/logo-ezywe-light.png' );
	?>
	<style>
		body.login{background:radial-gradient(900px 500px at 0% 0%,#7c2cf0 0,transparent 60%),radial-gradient(800px 500px at 100% 100%,#2b0a7a 0,transparent 60%),#0d0628;font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif}
		body.login h1 a, body.login h1.wp-login-logo a{background:url(<?php echo esc_url( $logo ); ?>) center/contain no-repeat;width:260px;height:80px}
		.login form{border:0;border-radius:18px;box-shadow:0 30px 70px rgba(0,0,0,.45);padding:28px 26px}
		.login label{color:#160b40;font-weight:600}
		.login input[type=text],.login input[type=password]{border-radius:10px;border:1.5px solid #ddd6f5}
		.login input:focus{border-color:#7c2cf0!important;box-shadow:0 0 0 3px rgba(124,44,240,.2)!important}
		.wp-core-ui .button-primary{background:linear-gradient(135deg,#9b3cff,#5b12d6);border:0;border-radius:10px;font-weight:600}
		.login #nav a,.login #backtoblog a,.login .privacy-policy-page-link a{color:#e2d6ff!important}
		.login .language-switcher{display:none}
	</style>
	<?php
} );
