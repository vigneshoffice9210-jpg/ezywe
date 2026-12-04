<?php
/**
 * Plugin Name: EzyWe Placements
 * Description: "Placed Students" records (photo, company, role, package, course, review) managed like posts and shown on the /placed-students/ page of the EzyWe React site. Requires EzyWe LMS.
 * Version:     1.0.0
 * Author:      EzyWe
 * Text Domain: ezywe-placements
 * Requires PHP: 7.4
 */

defined( 'ABSPATH' ) || exit;

define( 'EZP_VERSION', '1.0.0' );
const EZP_PAGE_SLUG = 'placed-students';

/* ---------------------------------------------------------------- */
/* Post type                                                         */
/* ---------------------------------------------------------------- */

function ezp_register_type() {
	register_post_type( 'ezp_student', array(
		'labels'          => array(
			'name'               => __( 'Placed Students', 'ezywe-placements' ),
			'singular_name'      => __( 'Placed Student', 'ezywe-placements' ),
			'menu_name'          => __( 'Placed Students', 'ezywe-placements' ),
			'add_new'            => __( 'Add Placed Student', 'ezywe-placements' ),
			'add_new_item'       => __( 'Add Placed Student', 'ezywe-placements' ),
			'edit_item'          => __( 'Edit Placed Student', 'ezywe-placements' ),
			'new_item'           => __( 'New Placed Student', 'ezywe-placements' ),
			'search_items'       => __( 'Search Placed Students', 'ezywe-placements' ),
			'not_found'          => __( 'No placed students yet.', 'ezywe-placements' ),
			'featured_image'     => __( 'Student photo', 'ezywe-placements' ),
			'set_featured_image' => __( 'Set student photo', 'ezywe-placements' ),
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_position'   => 5,
		'menu_icon'       => 'dashicons-awards',
		'supports'        => array( 'title', 'thumbnail' ),
		'capability_type' => 'post',
		'map_meta_cap'    => true,
	) );
}
add_action( 'init', 'ezp_register_type' );

add_filter( 'enter_title_here', function ( $t, $post ) {
	return 'ezp_student' === $post->post_type ? __( 'Student name', 'ezywe-placements' ) : $t;
}, 10, 2 );

register_activation_hook( __FILE__, function () {
	ezp_register_type();
	// Create the public page if it does not exist yet.
	if ( ! get_page_by_path( EZP_PAGE_SLUG ) ) {
		wp_insert_post( array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => 'Placed Students',
			'post_name'    => EZP_PAGE_SLUG,
			'post_excerpt' => 'Meet learners who trained with us and moved into new tech roles.',
		) );
	}
	flush_rewrite_rules();
} );

/* ---------------------------------------------------------------- */
/* Fields                                                            */
/* ---------------------------------------------------------------- */

function ezp_backgrounds() {
	return array( 'Fresher', 'Final-year student', 'Non-IT to IT', 'Career gap', 'Working professional' );
}

function ezp_fields() {
	return array(
		'company'    => array( 'text', __( 'Company', 'ezywe-placements' ), __( 'Where the student was placed', 'ezywe-placements' ) ),
		'role'       => array( 'text', __( 'Job role', 'ezywe-placements' ), __( 'e.g. Java Developer', 'ezywe-placements' ) ),
		'package'    => array( 'text', __( 'Package (optional)', 'ezywe-placements' ), __( 'e.g. 6.5 LPA — leave empty to hide', 'ezywe-placements' ) ),
		'course_id'  => array( 'course', __( 'Course completed', 'ezywe-placements' ), '' ),
		'batch'      => array( 'text', __( 'Batch (optional)', 'ezywe-placements' ), __( 'e.g. Jan 2026 weekend batch', 'ezywe-placements' ) ),
		'background' => array( 'select', __( 'Background', 'ezywe-placements' ), '' ),
		'location'   => array( 'text', __( 'Job location (optional)', 'ezywe-placements' ), __( 'e.g. Bengaluru', 'ezywe-placements' ) ),
		'placed_on'  => array( 'date', __( 'Placement date', 'ezywe-placements' ), '' ),
		'quote'      => array( 'textarea', __( 'Student review (optional)', 'ezywe-placements' ), __( 'In the student’s own words', 'ezywe-placements' ) ),
		'linkedin'   => array( 'url', __( 'LinkedIn profile URL (optional)', 'ezywe-placements' ), 'https://www.linkedin.com/in/…' ),
		'pinned'     => array( 'checkbox', __( 'Pin to the top of the list', 'ezywe-placements' ), '' ),
		'consent'    => array( 'checkbox', __( 'The student has agreed to have their name, photo and placement shown on the website (required to publish)', 'ezywe-placements' ), '' ),
	);
}

function ezp_get( $id, $key ) {
	return get_post_meta( $id, '_ezp_' . $key, true );
}

add_action( 'add_meta_boxes_ezp_student', function () {
	add_meta_box( 'ezp_details', __( 'Placement details', 'ezywe-placements' ), 'ezp_render_box', 'ezp_student', 'normal', 'high' );
} );

function ezp_render_box( $post ) {
	wp_nonce_field( 'ezp_save', 'ezp_nonce' );
	$courses = get_posts( array( 'post_type' => 'course', 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC' ) );
	echo '<style>.ezp-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px 20px}.ezp-f label{display:block;font-weight:600;margin-bottom:4px}.ezp-f input[type=text],.ezp-f input[type=url],.ezp-f input[type=date],.ezp-f select,.ezp-f textarea{width:100%}.ezp-f--wide{grid-column:1/-1}.ezp-f--check label{display:flex;gap:8px;align-items:flex-start;font-weight:500}.ezp-consent{padding:10px 12px;background:#fff8e5;border-left:4px solid #dba617}</style><div class="ezp-grid">';
	foreach ( ezp_fields() as $k => $f ) {
		list( $type, $label, $ph ) = $f;
		$v    = ezp_get( $post->ID, $k );
		$id   = 'ezp-' . $k;
		$name = 'ezp[' . $k . ']';
		$wide = in_array( $type, array( 'textarea', 'checkbox' ), true ) ? ' ezp-f--wide' : '';
		echo '<div class="ezp-f ezp-f--' . esc_attr( $type ) . $wide . ( 'consent' === $k ? ' ezp-consent' : '' ) . '">';
		switch ( $type ) {
			case 'checkbox':
				echo '<label><input type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="1"' . checked( (bool) $v, true, false ) . '> ' . esc_html( $label ) . '</label>';
				break;
			case 'textarea':
				echo '<label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label><textarea id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" rows="4" placeholder="' . esc_attr( $ph ) . '">' . esc_textarea( $v ) . '</textarea>';
				break;
			case 'select':
				echo '<label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label><select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '"><option value="">—</option>';
				foreach ( ezp_backgrounds() as $o ) {
					echo '<option' . selected( $v, $o, false ) . '>' . esc_html( $o ) . '</option>';
				}
				echo '</select>';
				break;
			case 'course':
				echo '<label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label><select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '"><option value="">—</option>';
				foreach ( $courses as $c ) {
					echo '<option value="' . esc_attr( $c->ID ) . '"' . selected( (int) $v, $c->ID, false ) . '>' . esc_html( html_entity_decode( get_the_title( $c ) ) ) . '</option>';
				}
				echo '</select>';
				break;
			default:
				echo '<label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label><input type="' . esc_attr( $type ) . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $v ) . '" placeholder="' . esc_attr( $ph ) . '">';
		}
		echo '</div>';
	}
	echo '</div><p class="description">' . esc_html__( 'The student’s photo is set with “Student photo” in the sidebar. Only published records with consent ticked appear on the website.', 'ezywe-placements' ) . '</p>';
}

add_action( 'save_post_ezp_student', function ( $post_id ) {
	if ( ! isset( $_POST['ezp_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['ezp_nonce'] ), 'ezp_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$in = isset( $_POST['ezp'] ) ? (array) wp_unslash( $_POST['ezp'] ) : array(); // phpcs:ignore
	foreach ( ezp_fields() as $k => $f ) {
		$raw = $in[ $k ] ?? '';
		switch ( $f[0] ) {
			case 'checkbox':
				$v = empty( $raw ) ? '' : '1';
				break;
			case 'textarea':
				$v = sanitize_textarea_field( $raw );
				break;
			case 'url':
				$v = esc_url_raw( $raw );
				break;
			case 'course':
				$v = absint( $raw ) ? (string) absint( $raw ) : '';
				break;
			case 'select':
				$v = in_array( $raw, ezp_backgrounds(), true ) ? $raw : '';
				break;
			case 'date':
				$v = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $raw ) ? $raw : '';
				break;
			default:
				$v = sanitize_text_field( $raw );
		}
		update_post_meta( $post_id, '_ezp_' . $k, $v );
	}
} );

/* ---------------------------------------------------------------- */
/* Admin list                                                        */
/* ---------------------------------------------------------------- */

add_filter( 'manage_ezp_student_posts_columns', function () {
	return array(
		'cb'          => '<input type="checkbox">',
		'ezp_photo'   => '',
		'title'       => __( 'Student', 'ezywe-placements' ),
		'ezp_job'     => __( 'Placed as', 'ezywe-placements' ),
		'ezp_course'  => __( 'Course', 'ezywe-placements' ),
		'ezp_package' => __( 'Package', 'ezywe-placements' ),
		'ezp_shown'   => __( 'On website', 'ezywe-placements' ),
		'date'        => __( 'Date', 'ezywe-placements' ),
	);
} );
add_action( 'manage_ezp_student_posts_custom_column', function ( $col, $id ) {
	switch ( $col ) {
		case 'ezp_photo':
			echo get_the_post_thumbnail( $id, array( 40, 40 ), array( 'style' => 'border-radius:50%;width:40px;height:40px;object-fit:cover' ) ); // phpcs:ignore
			break;
		case 'ezp_job':
			echo esc_html( trim( ezp_get( $id, 'role' ) . ' @ ' . ezp_get( $id, 'company' ), ' @' ) );
			break;
		case 'ezp_course':
			$c = (int) ezp_get( $id, 'course_id' );
			echo $c ? esc_html( html_entity_decode( get_the_title( $c ) ) ) : '—';
			break;
		case 'ezp_package':
			echo esc_html( ezp_get( $id, 'package' ) ? ezp_get( $id, 'package' ) : '—' );
			break;
		case 'ezp_shown':
			$ok = 'publish' === get_post_status( $id ) && ezp_get( $id, 'consent' );
			echo $ok ? '<span style="color:#008a20">✔ ' . esc_html__( 'Shown', 'ezywe-placements' ) . '</span>' : '<span style="color:#b32d2e">' . esc_html__( 'Hidden — needs consent / publish', 'ezywe-placements' ) . '</span>';
			break;
	}
}, 10, 2 );
add_filter( 'manage_edit-ezp_student_sortable_columns', function ( $c ) {
	return $c;
} );

/* ---------------------------------------------------------------- */
/* Data for the React frontend                                       */
/* ---------------------------------------------------------------- */

function ezp_student_data( $p ) {
	$cid    = (int) ezp_get( $p->ID, 'course_id' );
	$course = $cid && 'course' === get_post_type( $cid ) ? array( 'id' => $cid, 'title' => html_entity_decode( get_the_title( $cid ) ), 'path' => function_exists( 'ezl_rel' ) ? ezl_rel( get_permalink( $cid ) ) : '' ) : null;
	return array(
		'id'         => $p->ID,
		'name'       => html_entity_decode( get_the_title( $p ) ),
		'photo'      => has_post_thumbnail( $p ) ? get_the_post_thumbnail_url( $p, 'medium' ) : null,
		'company'    => ezp_get( $p->ID, 'company' ),
		'role'       => ezp_get( $p->ID, 'role' ),
		'package'    => ezp_get( $p->ID, 'package' ),
		'course'     => $course,
		'batch'      => ezp_get( $p->ID, 'batch' ),
		'background' => ezp_get( $p->ID, 'background' ),
		'location'   => ezp_get( $p->ID, 'location' ),
		'date'       => ezp_get( $p->ID, 'placed_on' ),
		'quote'      => ezp_get( $p->ID, 'quote' ),
		'linkedin'   => ezp_get( $p->ID, 'linkedin' ),
		'pinned'     => (bool) ezp_get( $p->ID, 'pinned' ),
	);
}

/** Published, consented students: pinned first, then newest placement. */
function ezp_students( $limit = 1000 ) {
	$posts = get_posts( array(
		'post_type'   => 'ezp_student',
		'post_status' => 'publish',
		'numberposts' => $limit,
		'meta_query'  => array( array( 'key' => '_ezp_consent', 'value' => '1' ) ),
	) );
	$rows = array_map( 'ezp_student_data', $posts );
	usort( $rows, function ( $a, $b ) {
		if ( $a['pinned'] !== $b['pinned'] ) {
			return $a['pinned'] ? -1 : 1;
		}
		return strcmp( $b['date'] ?: '', $a['date'] ?: '' );
	} );
	return $rows;
}

// Page layout comes from its template: Pages → Edit → Template → "EzyWe · Placed students".

add_filter( 'ezl_page_data', function ( $data, $tpl ) {
	if ( 'placements' !== $tpl ) {
		return $data;
	}
	$students         = ezp_students();
	$data['students'] = $students;
	$data['summary']  = array(
		'total'     => count( $students ),
		'companies' => count( array_unique( array_filter( wp_list_pluck( $students, 'company' ) ) ) ),
		'courses'   => count( array_unique( array_filter( array_map( function ( $s ) {
			return $s['course']['id'] ?? null;
		}, $students ) ) ) ),
	);
	$data['backgrounds'] = ezp_backgrounds();
	return $data;
}, 10, 2 );

/** Global search: matching students link to the placed-students page, pre-filtered. */
add_filter( 'ezl_search_results', function ( $out, $q ) {
	$ql = mb_strtolower( $q );
	$n  = 0;
	foreach ( ezp_students( 300 ) as $s ) {
		if ( false !== mb_strpos( mb_strtolower( $s['name'] . ' ' . $s['company'] . ' ' . $s['role'] ), $ql ) ) {
			$out[] = array(
				'type'  => 'student',
				'title' => $s['name'],
				'path'  => '/' . EZP_PAGE_SLUG . '/?q=' . rawurlencode( $s['name'] ),
				'meta'  => trim( $s['role'] . ' @ ' . $s['company'], ' @' ),
				'icon'  => 'award',
			);
			if ( ++$n >= 4 ) {
				break;
			}
		}
	}
	return $out;
}, 10, 2 );
