<?php
/**
 * EzyWe templates — one per menu page, plus a common course template.
 *
 *   kind        theme file                    React layout         content edited in
 *   home        templates/home.php            pages/Home.jsx       Pages → Home
 *   courses     templates/courses.php         pages/Courses.jsx    Pages → Courses
 *   corporate   templates/corporate.php       pages/Corporate.jsx  Pages → Corporate Training
 *   placements  templates/placements.php      pages/Placements.jsx Pages → Placed Students
 *   blog        home.php (WordPress Posts page) pages/Blog.jsx     Pages → Blog
 *   about       templates/about.php           pages/About.jsx      Pages → About
 *   contact     templates/contact.php         pages/Contact.jsx    Pages → Contact Us
 *   legal       templates/legal.php           pages/Page.jsx       Pages → Privacy Policy / Terms
 *   course      single-course.php (every course) pages/Course.jsx  Courses → Course page template
 *
 * Each kind's fields are in inc/template-fields/{kind}.php. The EzyWe LMS plugin stores the
 * values and shows them on the edit screen; the React app shows them on the site.
 */
defined( 'ABSPATH' ) || exit;

function ezt_templates() {
	$t = 'ezywe-react';
	return array(
		'home'       => array( 'label' => __( 'Home page content', $t ), 'template' => 'templates/home.php', 'view' => 'home', 'page' => 'front' ),
		'courses'    => array( 'label' => __( 'Courses page content', $t ), 'template' => 'templates/courses.php', 'view' => 'courses', 'page' => 'courses' ),
		'corporate'  => array( 'label' => __( 'Corporate training page content', $t ), 'template' => 'templates/corporate.php', 'view' => 'corporate', 'page' => 'corporate-training' ),
		'placements' => array( 'label' => __( 'Placed students page content', $t ), 'template' => 'templates/placements.php', 'view' => 'placements', 'page' => 'placed-students' ),
		// The blog listing is WordPress's Posts page (Settings → Reading): it always uses home.php.
		'blog'       => array( 'label' => __( 'Blog page content', $t ), 'template' => '', 'view' => 'blog', 'page' => 'posts' ),
		'about'      => array( 'label' => __( 'About page content', $t ), 'template' => 'templates/about.php', 'view' => 'about', 'page' => 'about-us' ),
		'contact'    => array( 'label' => __( 'Contact page content', $t ), 'template' => 'templates/contact.php', 'view' => 'contact', 'page' => 'contact-us' ),
		'legal'      => array( 'label' => __( 'Legal page content', $t ), 'template' => 'templates/legal.php', 'view' => 'page', 'page' => '' ),
	);
}

add_filter( 'ezl_page_kinds', function ( $kinds ) {
	return array_merge( $kinds, ezt_templates() );
} );

/** Fields: every template's file, plus the common course template. */
add_filter( 'ezl_page_schema', function ( $schema ) {
	foreach ( array_merge( array_keys( ezt_templates() ), array( 'course' ) ) as $kind ) {
		$file = get_theme_file_path( 'inc/template-fields/' . $kind . '.php' );
		if ( file_exists( $file ) ) {
			$schema[ $kind ] = include $file;
		}
	}
	return $schema;
} );

/**
 * One-time setup for sites made before the templates moved into the theme:
 * point pages at the theme files, give Privacy/Terms the legal template,
 * and create the Courses page that holds the course listing's content.
 */
add_action( 'init', function () {
	if ( get_option( 'ezt_templates_v2' ) || ! function_exists( 'ezl_page_kind_home_id' ) ) {
		return;
	}
	$old = array( 'ezywe-home' => 'home', 'ezywe-about' => 'about', 'ezywe-corporate' => 'corporate', 'ezywe-placements' => 'placements', 'ezywe-contact' => 'contact' );
	$tpl = ezt_templates();
	foreach ( get_pages( array( 'post_status' => 'publish,draft,private' ) ) as $p ) {
		$cur = get_post_meta( $p->ID, '_wp_page_template', true );
		if ( isset( $old[ $cur ] ) ) {
			update_post_meta( $p->ID, '_wp_page_template', $tpl[ $old[ $cur ] ]['template'] );
		}
		if ( in_array( $p->post_name, array( 'privacy-policy', 'terms-and-conditions', 'refund-policy', 'cookie-policy' ), true ) && in_array( $cur, array( '', 'default' ), true ) ) {
			update_post_meta( $p->ID, '_wp_page_template', $tpl['legal']['template'] );
		}
	}
	if ( ! get_page_by_path( 'courses', OBJECT, 'page' ) ) {
		$id = wp_insert_post( array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => 'All Courses',
			'post_name'    => 'courses',
			'post_excerpt' => 'Job-ready programmes in development, data science, AI, cloud, testing and marketing — with live classes, projects and placement support.',
			'post_content' => '',
		) );
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_wp_page_template', $tpl['courses']['template'] );
		}
	}
	update_option( 'ezt_templates_v2', 1, false );
}, 30 );
