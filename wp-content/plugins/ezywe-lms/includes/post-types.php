<?php
/**
 * Courses, course categories and enquiries.
 * URL structure:  /courses/  /courses/{course}/  /course-category/{category}/
 */
defined( 'ABSPATH' ) || exit;

add_action( 'init', 'ezl_register_types' );

function ezl_register_types() {
	register_post_type( 'course', array(
		'labels'        => array(
			'name'               => __( 'Courses', 'ezywe-lms' ),
			'singular_name'      => __( 'Course', 'ezywe-lms' ),
			'add_new'            => __( 'Add New Course', 'ezywe-lms' ),
			'add_new_item'       => __( 'Add New Course', 'ezywe-lms' ),
			'edit_item'          => __( 'Edit Course', 'ezywe-lms' ),
			'all_items'          => __( 'All Courses', 'ezywe-lms' ),
			'search_items'       => __( 'Search Courses', 'ezywe-lms' ),
			'not_found'          => __( 'No courses found', 'ezywe-lms' ),
			'featured_image'     => __( 'Course image', 'ezywe-lms' ),
			'set_featured_image' => __( 'Set course image', 'ezywe-lms' ),
		),
		'public'        => true,
		'show_in_rest'  => true,
		'menu_icon'     => 'dashicons-welcome-learn-more',
		'menu_position' => 4,
		'has_archive'   => 'courses',
		'rewrite'       => array( 'slug' => 'courses', 'with_front' => false ),
		'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
	) );

	register_taxonomy( 'course_category', 'course', array(
		'labels'            => array(
			'name'          => __( 'Course Categories', 'ezywe-lms' ),
			'singular_name' => __( 'Course Category', 'ezywe-lms' ),
			'add_new_item'  => __( 'Add New Category', 'ezywe-lms' ),
			'menu_name'     => __( 'Categories', 'ezywe-lms' ),
		),
		'public'            => true,
		'hierarchical'      => true,
		'show_in_rest'      => true,
		'show_admin_column' => true,
		'rewrite'           => array( 'slug' => 'course-category', 'with_front' => false ),
	) );

	register_post_type( 'ezl_enquiry', array(
		'labels'          => array(
			'name'          => __( 'Enquiries', 'ezywe-lms' ),
			'singular_name' => __( 'Enquiry', 'ezywe-lms' ),
			'edit_item'     => __( 'Enquiry', 'ezywe-lms' ),
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_icon'       => 'dashicons-email-alt',
		'menu_position'   => 5,
		'supports'        => array( 'title' ),
		'capability_type' => 'post',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
}

/* Course archive: menu order, all courses on one page. */
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() || ! $q->is_main_query() ) {
		return;
	}
	if ( $q->is_post_type_archive( 'course' ) || $q->is_tax( 'course_category' ) ) {
		$q->set( 'posts_per_page', -1 );
		$q->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
	}
} );
