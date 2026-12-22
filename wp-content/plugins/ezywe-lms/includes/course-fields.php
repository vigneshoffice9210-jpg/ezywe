<?php
/**
 * Course details editor (tabbed meta box with repeaters).
 * All values are stored in post meta with the "_ezl_" prefix.
 */
defined( 'ABSPATH' ) || exit;

/**
 * Field definitions. type: text | number | select | checkbox | lines | repeater
 */
function ezl_course_fields() {
	return array(
		'basics'     => array(
			'label'  => __( 'Basics', 'ezywe-lms' ),
			'fields' => array(
				'tagline'   => array( 'type' => 'text', 'label' => __( 'Tagline (one line under the course title)', 'ezywe-lms' ) ),
				'duration'  => array( 'type' => 'text', 'label' => __( 'Duration (e.g. 3 Months)', 'ezywe-lms' ) ),
				'hours'     => array( 'type' => 'number', 'label' => __( 'Total learning hours (used in Course schema)', 'ezywe-lms' ) ),
				'mode'      => array( 'type' => 'text', 'label' => __( 'Training mode (e.g. Online & Classroom)', 'ezywe-lms' ) ),
				'level'     => array( 'type' => 'select', 'label' => __( 'Level', 'ezywe-lms' ), 'options' => array( 'Beginner', 'Beginner to Advanced', 'Intermediate', 'Advanced' ) ),
				'fee'       => array( 'type' => 'number', 'label' => __( 'Course fee (numbers only, leave empty to hide)', 'ezywe-lms' ) ),
				'fee_original' => array( 'type' => 'number', 'label' => __( 'Original fee — shown struck through next to the course fee (optional)', 'ezywe-lms' ) ),
				'enrolled'  => array( 'type' => 'text', 'label' => __( 'Learners enrolled, e.g. "1,200+" (optional — use real numbers only)', 'ezywe-lms' ) ),
				'lms'       => array( 'type' => 'text', 'label' => __( 'Learning material access, e.g. "Lifetime LMS access"', 'ezywe-lms' ) ),
				'stats'     => array( 'type' => 'lines', 'label' => __( 'Pricing card stats — one per line, "Value|Label" (e.g. 60+|Hands-on hours). Leave empty to build them from hours, modules and projects', 'ezywe-lms' ) ),
				'icon'      => array( 'type' => 'select', 'label' => __( 'Card icon', 'ezywe-lms' ), 'options' => array( 'code', 'python', 'java', 'layers', 'brain', 'chart', 'database', 'cloud', 'infinity', 'bug', 'megaphone', 'shield', 'palette' ) ),
				'featured'  => array( 'type' => 'checkbox', 'label' => __( 'Show on home page (featured)', 'ezywe-lms' ) ),
				'highlights' => array( 'type' => 'lines', 'label' => __( 'Key highlights — one per line', 'ezywe-lms' ) ),
				'skills'    => array( 'type' => 'lines', 'label' => __( 'Tools & skills covered — one per line', 'ezywe-lms' ) ),
				'audience'  => array( 'type' => 'lines', 'label' => __( 'Who should join — one per line', 'ezywe-lms' ) ),
				'prerequisites' => array( 'type' => 'lines', 'label' => __( 'Prerequisites — one per line', 'ezywe-lms' ) ),
			),
		),
		'curriculum' => array(
			'label'  => __( 'Curriculum', 'ezywe-lms' ),
			'fields' => array(
				'modules' => array(
					'type'   => 'repeater',
					'label'  => __( 'Modules', 'ezywe-lms' ),
					'add'    => __( 'Add module', 'ezywe-lms' ),
					'fields' => array(
						'title'  => array( 'type' => 'text', 'label' => __( 'Module title', 'ezywe-lms' ) ),
						'topics' => array( 'type' => 'lines', 'label' => __( 'Topics — one per line', 'ezywe-lms' ) ),
					),
				),
			),
		),
		'learning'   => array(
			'label'  => __( 'Course page', 'ezywe-lms' ),
			'fields' => array(
				'learn'    => array(
					'type'   => 'repeater',
					'label'  => __( 'What you’ll learn (cards under the overview)', 'ezywe-lms' ),
					'add'    => __( 'Add card', 'ezywe-lms' ),
					'fields' => array(
						'title'       => array( 'type' => 'text', 'label' => __( 'Title', 'ezywe-lms' ) ),
						'description' => array( 'type' => 'lines', 'label' => __( 'Short description', 'ezywe-lms' ) ),
					),
				),
				'included' => array(
					'type'   => 'repeater',
					'label'  => __( 'What’s included — leave empty to use the site default from Site Settings', 'ezywe-lms' ),
					'add'    => __( 'Add item', 'ezywe-lms' ),
					'fields' => array(
						'title'  => array( 'type' => 'text', 'label' => __( 'Title', 'ezywe-lms' ) ),
						'points' => array( 'type' => 'lines', 'label' => __( 'Points — one per line', 'ezywe-lms' ) ),
					),
				),
				'salaries' => array(
					'type'   => 'repeater',
					'label'  => __( 'Salary table (job role and typical salary range)', 'ezywe-lms' ),
					'add'    => __( 'Add role', 'ezywe-lms' ),
					'fields' => array(
						'role'   => array( 'type' => 'text', 'label' => __( 'Job role', 'ezywe-lms' ) ),
						'salary' => array( 'type' => 'text', 'label' => __( 'Salary range, e.g. ₹3.5 – 6 LPA', 'ezywe-lms' ) ),
					),
				),
			),
		),
		'outcomes'   => array(
			'label'  => __( 'Projects & Careers', 'ezywe-lms' ),
			'fields' => array(
				'projects' => array(
					'type'   => 'repeater',
					'label'  => __( 'Hands-on projects', 'ezywe-lms' ),
					'add'    => __( 'Add project', 'ezywe-lms' ),
					'fields' => array(
						'title'       => array( 'type' => 'text', 'label' => __( 'Project title', 'ezywe-lms' ) ),
						'description' => array( 'type' => 'lines', 'label' => __( 'Description', 'ezywe-lms' ) ),
					),
				),
				'careers'  => array( 'type' => 'lines', 'label' => __( 'Job roles after this course — one per line', 'ezywe-lms' ) ),
				'certification' => array( 'type' => 'lines', 'label' => __( 'Certification text (leave empty to use the site default)', 'ezywe-lms' ) ),
			),
		),
		'faqs'       => array(
			'label'  => __( 'FAQs', 'ezywe-lms' ),
			'fields' => array(
				'faqs' => array(
					'type'   => 'repeater',
					'label'  => __( 'Frequently asked questions (adds FAQ schema)', 'ezywe-lms' ),
					'add'    => __( 'Add question', 'ezywe-lms' ),
					'fields' => array(
						'q' => array( 'type' => 'text', 'label' => __( 'Question', 'ezywe-lms' ) ),
						'a' => array( 'type' => 'lines', 'label' => __( 'Answer', 'ezywe-lms' ) ),
					),
				),
			),
		),
		'batches'    => array(
			'label'  => __( 'Batches', 'ezywe-lms' ),
			'fields' => array(
				'batch_auto'         => array( 'type' => 'select', 'label' => __( 'Batch dates (pattern and timings: Courses → Batch schedule)', 'ezywe-lms' ), 'options' => array( EZL_BATCH_AUTO, EZL_BATCH_MANUAL, EZL_BATCH_BOTH ) ),
				'batch_weekday_time' => array( 'type' => 'text', 'label' => __( 'Weekday timing for this course (leave empty to use the schedule’s)', 'ezywe-lms' ) ),
				'batch_weekend_time' => array( 'type' => 'text', 'label' => __( 'Weekend timing for this course (leave empty to use the schedule’s)', 'ezywe-lms' ) ),
				'batches' => array(
					'type'   => 'repeater',
					'label'  => __( 'Manual batches (used with “Manual dates only” or “Automatic + manual dates”)', 'ezywe-lms' ),
					'add'    => __( 'Add batch', 'ezywe-lms' ),
					'fields' => array(
						'date'   => array( 'type' => 'date', 'label' => __( 'Start date', 'ezywe-lms' ) ),
						'timing' => array( 'type' => 'text', 'label' => __( 'Timing (e.g. Weekdays 7–9 PM)', 'ezywe-lms' ) ),
						'mode'   => array( 'type' => 'text', 'label' => __( 'Mode (Online / Classroom)', 'ezywe-lms' ) ),
					),
				),
			),
		),
	);
}

/** Flat map: key => definition. */
function ezl_course_field_map() {
	$map = array();
	foreach ( ezl_course_fields() as $tab ) {
		$map = array_merge( $map, $tab['fields'] );
	}
	return $map;
}

/** Read one course field (lines → array, repeater → array of rows). */
function ezl_get( $post_id, $key ) {
	$map = ezl_course_field_map();
	$val = get_post_meta( $post_id, '_ezl_' . $key, true );
	$def = $map[ $key ] ?? array( 'type' => 'text' );
	if ( 'lines' === $def['type'] ) {
		return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $val ) ), 'strlen' ) );
	}
	if ( 'repeater' === $def['type'] ) {
		$rows = is_array( $val ) ? $val : array();
		foreach ( $rows as &$row ) {
			foreach ( $def['fields'] as $sk => $sd ) {
				if ( 'lines' === $sd['type'] && in_array( $sk, array( 'topics', 'points' ), true ) ) {
					$row[ $sk ] = array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) ( $row[ $sk ] ?? '' ) ) ), 'strlen' ) );
				}
			}
		}
		return $rows;
	}
	if ( 'checkbox' === $def['type'] ) {
		return (bool) $val;
	}
	if ( 'number' === $def['type'] ) {
		return '' === $val ? null : (float) $val;
	}
	return (string) $val;
}

/* ---------------- Meta box ---------------- */

add_action( 'add_meta_boxes_course', function () {
	add_meta_box( 'ezl_course', __( 'Course Details', 'ezywe-lms' ), 'ezl_render_course_box', 'course', 'normal', 'high' );
} );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	$screen = get_current_screen();
	if ( $screen && in_array( $screen->post_type, array( 'course', 'ezl_enquiry' ), true ) || ( $screen && 'toplevel_page_ezl-settings' === $screen->id ) ) {
		wp_enqueue_style( 'ezl-admin', EZL_URL . 'assets/admin.css', array(), EZL_VERSION );
		wp_enqueue_script( 'ezl-admin', EZL_URL . 'assets/admin.js', array(), EZL_VERSION, true );
	}
} );

function ezl_field_input( $name, $id, $def, $value ) {
	switch ( $def['type'] ) {
		case 'lines':
			$v = is_array( $value ) ? implode( "\n", $value ) : (string) $value;
			return '<textarea id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" rows="4">' . esc_textarea( $v ) . '</textarea>';
		case 'select':
			$h = '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">';
			foreach ( $def['options'] as $o ) {
				$h .= '<option value="' . esc_attr( $o ) . '"' . selected( $value, $o, false ) . '>' . esc_html( $o ) . '</option>';
			}
			return $h . '</select>';
		case 'checkbox':
			return '<input type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="1"' . checked( (bool) $value, true, false ) . '>';
		case 'number':
			return '<input type="number" step="any" min="0" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '">';
		case 'date':
			return '<input type="date" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '">';
		default:
			return '<input type="text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '">';
	}
}

function ezl_repeater_row( $key, $def, $index, $row ) {
	$h = '<div class="ezl-row" data-index="' . esc_attr( $index ) . '"><div class="ezl-row__bar"><span class="ezl-row__handle">⋮⋮</span><strong class="ezl-row__num"></strong><span class="ezl-row__actions"><button type="button" class="button-link ezl-up" aria-label="Move up">↑</button><button type="button" class="button-link ezl-down" aria-label="Move down">↓</button><button type="button" class="button-link ezl-remove">' . esc_html__( 'Remove', 'ezywe-lms' ) . '</button></span></div><div class="ezl-row__fields">';
	foreach ( $def['fields'] as $sk => $sd ) {
		$val  = $row[ $sk ] ?? '';
		$name = 'ezl[' . $key . '][' . $index . '][' . $sk . ']';
		$id   = 'ezl-' . $key . '-' . $index . '-' . $sk;
		$h   .= '<p class="ezl-f ezl-f--' . esc_attr( $sd['type'] ) . '"><label for="' . esc_attr( $id ) . '">' . esc_html( $sd['label'] ) . '</label>' . ezl_field_input( $name, $id, $sd, $val ) . '</p>';
	}
	return $h . '</div></div>';
}

function ezl_render_course_box( $post ) {
	wp_nonce_field( 'ezl_course_save', 'ezl_nonce' );
	$tabs = ezl_course_fields();
	echo '<div class="ezl-box"><nav class="ezl-tabs" role="tablist">';
	$first = true;
	foreach ( $tabs as $tk => $tab ) {
		echo '<button type="button" role="tab" class="ezl-tab' . ( $first ? ' is-active' : '' ) . '" data-tab="' . esc_attr( $tk ) . '">' . esc_html( $tab['label'] ) . '</button>';
		$first = false;
	}
	echo '</nav>';
	$first = true;
	foreach ( $tabs as $tk => $tab ) {
		echo '<div class="ezl-panel' . ( $first ? ' is-active' : '' ) . '" data-panel="' . esc_attr( $tk ) . '">';
		$first = false;
		foreach ( $tab['fields'] as $key => $def ) {
			$raw = get_post_meta( $post->ID, '_ezl_' . $key, true );
			if ( 'repeater' === $def['type'] ) {
				$rows = is_array( $raw ) ? $raw : array();
				echo '<div class="ezl-repeater" data-key="' . esc_attr( $key ) . '"><h3>' . esc_html( $def['label'] ) . '</h3><div class="ezl-rows">';
				foreach ( array_values( $rows ) as $i => $row ) {
					echo ezl_repeater_row( $key, $def, $i, $row ); // phpcs:ignore
				}
				echo '</div><template>' . ezl_repeater_row( $key, $def, '__i__', array() ) . '</template>'; // phpcs:ignore
				echo '<button type="button" class="button ezl-add">+ ' . esc_html( $def['add'] ) . '</button></div>';
			} else {
				$id = 'ezl-' . $key;
				echo '<p class="ezl-f ezl-f--' . esc_attr( $def['type'] ) . '"><label for="' . esc_attr( $id ) . '">' . esc_html( $def['label'] ) . '</label>' . ezl_field_input( 'ezl[' . $key . ']', $id, $def, $raw ) . '</p>'; // phpcs:ignore
			}
		}
		echo '</div>';
	}
	echo '<p class="ezl-help">' . esc_html__( 'Tip: the course title, URL slug, main description (editor above), short description (Excerpt) and image are edited in the standard WordPress fields. SEO title, meta description and focus keyword are edited in the Yoast SEO box below.', 'ezywe-lms' ) . '</p></div>';
}

add_action( 'save_post_course', function ( $post_id ) {
	if ( ! isset( $_POST['ezl_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['ezl_nonce'] ), 'ezl_course_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$in = isset( $_POST['ezl'] ) ? wp_unslash( $_POST['ezl'] ) : array(); // phpcs:ignore
	ezl_save_course_meta( $post_id, is_array( $in ) ? $in : array() );
} );

/** Sanitize and store course meta (also used by the seeder). */
function ezl_save_course_meta( $post_id, $in ) {
	foreach ( ezl_course_field_map() as $key => $def ) {
		$raw = $in[ $key ] ?? null;
		if ( 'repeater' === $def['type'] ) {
			$rows = array();
			foreach ( (array) $raw as $row ) {
				$clean = array();
				$empty = true;
				foreach ( $def['fields'] as $sk => $sd ) {
					$v = $row[ $sk ] ?? '';
					if ( is_array( $v ) ) {
						$v = implode( "\n", $v );
					}
					$v = 'lines' === $sd['type'] ? sanitize_textarea_field( $v ) : sanitize_text_field( $v );
					if ( '' !== $v ) {
						$empty = false;
					}
					$clean[ $sk ] = $v;
				}
				if ( ! $empty ) {
					$rows[] = $clean;
				}
			}
			update_post_meta( $post_id, '_ezl_' . $key, $rows );
			continue;
		}
		if ( 'checkbox' === $def['type'] ) {
			update_post_meta( $post_id, '_ezl_' . $key, empty( $raw ) ? '' : '1' );
			continue;
		}
		if ( is_array( $raw ) ) {
			$raw = implode( "\n", $raw );
		}
		$raw = (string) $raw;
		if ( 'lines' === $def['type'] ) {
			$v = sanitize_textarea_field( $raw );
		} elseif ( 'number' === $def['type'] ) {
			$v = '' === trim( $raw ) ? '' : (string) floatval( $raw );
		} elseif ( 'select' === $def['type'] ) {
			$v = in_array( $raw, $def['options'], true ) ? $raw : $def['options'][0];
		} else {
			$v = sanitize_text_field( $raw );
		}
		update_post_meta( $post_id, '_ezl_' . $key, $v );
	}
}
