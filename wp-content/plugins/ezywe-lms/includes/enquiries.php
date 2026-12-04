<?php
/**
 * Enquiry / lead form: REST endpoint, storage, email notification, admin list.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'rest_api_init', function () {
	register_rest_route( 'ezywe/v1', '/enquiry', array(
		'methods'             => 'POST',
		'permission_callback' => '__return_true',
		'callback'            => 'ezl_handle_enquiry',
	) );
} );

function ezl_handle_enquiry( WP_REST_Request $req ) {
	$p = $req->get_json_params();
	if ( ! is_array( $p ) ) {
		$p = $req->get_body_params();
	}
	// Honeypot: bots fill hidden fields.
	if ( ! empty( $p['website'] ) ) {
		return rest_ensure_response( array( 'ok' => true ) );
	}
	$name    = sanitize_text_field( $p['name'] ?? '' );
	$email   = sanitize_email( $p['email'] ?? '' );
	$phone   = preg_replace( '/[^0-9+\-\s]/', '', (string) ( $p['phone'] ?? '' ) );
	$course  = sanitize_text_field( $p['course'] ?? '' );
	$mode    = sanitize_text_field( $p['mode'] ?? '' );
	$message = sanitize_textarea_field( $p['message'] ?? '' );
	$source  = esc_url_raw( $p['source'] ?? '' );
	$type    = 'corporate' === ( $p['type'] ?? '' ) ? 'corporate' : 'course';
	$company = sanitize_text_field( $p['company'] ?? '' );
	$team    = sanitize_text_field( $p['team_size'] ?? '' );

	$errors = array();
	if ( strlen( $name ) < 2 ) {
		$errors['name'] = __( 'Enter your name.', 'ezywe-lms' );
	}
	if ( ! is_email( $email ) ) {
		$errors['email'] = __( 'Enter a valid email address, like name@example.com.', 'ezywe-lms' );
	}
	if ( strlen( preg_replace( '/\D/', '', $phone ) ) < 8 ) {
		$errors['phone'] = __( 'Enter a phone number with at least 8 digits.', 'ezywe-lms' );
	}
	if ( 'corporate' === $type && strlen( $company ) < 2 ) {
		$errors['company'] = __( 'Enter your company name.', 'ezywe-lms' );
	}
	if ( $errors ) {
		return new WP_REST_Response( array( 'ok' => false, 'errors' => $errors ), 422 );
	}

	// Simple rate limit: 5 enquiries per IP per 10 minutes.
	$ip  = sanitize_text_field( $_SERVER['REMOTE_ADDR'] ?? '' );
	$key = 'ezl_rl_' . md5( $ip );
	$hit = (int) get_transient( $key );
	if ( $hit >= 5 ) {
		return new WP_REST_Response( array( 'ok' => false, 'message' => __( 'Too many requests. Please wait a few minutes and try again, or call us.', 'ezywe-lms' ) ), 429 );
	}
	set_transient( $key, $hit + 1, 10 * MINUTE_IN_SECONDS );

	$id = wp_insert_post( array(
		'post_type'   => 'ezl_enquiry',
		'post_status' => 'private',
		'post_title'  => ( 'corporate' === $type ? '[Corporate] ' . $company . ' — ' . $name : $name ) . ( $course ? ' — ' . $course : '' ),
	) );
	foreach ( compact( 'name', 'email', 'phone', 'course', 'mode', 'message', 'source', 'type', 'company', 'team' ) as $k => $v ) {
		update_post_meta( $id, '_ezl_' . $k, $v );
	}
	update_post_meta( $id, '_ezl_status', 'new' );

	$to   = ezl_opt( 'enquiry_to' ) ? ezl_opt( 'enquiry_to' ) : get_option( 'admin_email' );
	$head = 'corporate' === $type ? "New CORPORATE training enquiry\n\nCompany: $company\nTeam size: $team\n" : "New course enquiry\n";
	$body = $head . "\nName: $name\nEmail: $email\nPhone: $phone\nCourse: $course\nMode: $mode\n\nMessage:\n$message\n\nPage: $source\n\nView all enquiries: " . admin_url( 'edit.php?post_type=ezl_enquiry' );
	wp_mail( $to, sprintf( '[%s] New enquiry: %s', ezl_opt( 'brand' ), $course ? $course : $name ), $body, array( 'Reply-To: ' . $name . ' <' . $email . '>' ) );

	return rest_ensure_response( array( 'ok' => true ) );
}

/* Admin list columns. */
add_filter( 'manage_ezl_enquiry_posts_columns', function () {
	return array( 'cb' => '<input type="checkbox">', 'title' => __( 'Name', 'ezywe-lms' ), 'ezl_contact' => __( 'Contact', 'ezywe-lms' ), 'ezl_course' => __( 'Course', 'ezywe-lms' ), 'ezl_status' => __( 'Status', 'ezywe-lms' ), 'date' => __( 'Received', 'ezywe-lms' ) );
} );
add_action( 'manage_ezl_enquiry_posts_custom_column', function ( $col, $id ) {
	if ( 'ezl_contact' === $col ) {
		$e = get_post_meta( $id, '_ezl_email', true );
		$p = get_post_meta( $id, '_ezl_phone', true );
		echo '<a href="mailto:' . esc_attr( $e ) . '">' . esc_html( $e ) . '</a><br><a href="tel:' . esc_attr( $p ) . '">' . esc_html( $p ) . '</a>';
	} elseif ( 'ezl_course' === $col ) {
		echo esc_html( get_post_meta( $id, '_ezl_course', true ) );
	} elseif ( 'ezl_status' === $col ) {
		echo esc_html( ucfirst( (string) get_post_meta( $id, '_ezl_status', true ) ) );
	}
}, 10, 2 );

/* Enquiry detail screen. */
add_action( 'add_meta_boxes_ezl_enquiry', function () {
	add_meta_box( 'ezl_enquiry', __( 'Enquiry details', 'ezywe-lms' ), function ( $post ) {
		wp_nonce_field( 'ezl_enquiry', 'ezl_enquiry_nonce' );
		$rows = array( 'name' => 'Name', 'email' => 'Email', 'phone' => 'Phone', 'course' => 'Course', 'mode' => 'Preferred mode', 'message' => 'Message', 'source' => 'Submitted from' );
		echo '<table class="ezl-enquiry">';
		foreach ( $rows as $k => $label ) {
			echo '<tr><th>' . esc_html( $label ) . '</th><td>' . nl2br( esc_html( (string) get_post_meta( $post->ID, '_ezl_' . $k, true ) ) ) . '</td></tr>';
		}
		$status = get_post_meta( $post->ID, '_ezl_status', true );
		echo '<tr><th><label for="ezl-status">Status</label></th><td><select id="ezl-status" name="ezl_status">';
		foreach ( array( 'new' => 'New', 'contacted' => 'Contacted', 'enrolled' => 'Enrolled', 'closed' => 'Closed' ) as $k => $l ) {
			echo '<option value="' . esc_attr( $k ) . '"' . selected( $status, $k, false ) . '>' . esc_html( $l ) . '</option>';
		}
		echo '</select></td></tr></table>';
	}, 'ezl_enquiry', 'normal', 'high' );
} );
add_action( 'save_post_ezl_enquiry', function ( $id ) {
	if ( isset( $_POST['ezl_enquiry_nonce'], $_POST['ezl_status'] ) && wp_verify_nonce( sanitize_key( $_POST['ezl_enquiry_nonce'] ), 'ezl_enquiry' ) && current_user_can( 'edit_post', $id ) ) {
		update_post_meta( $id, '_ezl_status', sanitize_key( $_POST['ezl_status'] ) );
	}
} );
