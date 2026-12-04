<?php
/**
 * Content fields of the Blog listing and article pages template.
 * Each field: key => array( type, label, default ). Types: text, textarea, image,
 * head (section heading: eyebrow, title, text). {brand} and {course} are filled in on the site.
 */
defined( 'ABSPATH' ) || exit;

$t = 'ezywe-react';

return array(
	__( 'Blog listing', $t ) => array(
		'h_blog_hero' => array( 'head', __( 'Hero (title is the page title; text is used when the page has no excerpt)', $t ), array( 'Articles & guides', '', 'Career guides, technology trends, interview tips and learning roadmaps for students, freshers and working professionals.' ) ),
		'h_blog_side' => array( 'head', __( 'Sidebar counsellor card (eyebrow = button text)', $t ), array( 'Talk to a counsellor', 'Not sure which course fits you?', 'Get a free 1:1 career counselling call.' ) ),
	),
	__( 'Article pages', $t ) => array(
		'blog_cta_title' => array( 'text', __( 'Call-to-action heading at the end of every article', $t ), 'Want to build these skills with a mentor?' ),
		'blog_cta_text'  => array( 'textarea', __( 'Call-to-action text', $t ), 'Join a free demo class, meet a trainer and get a personalised learning path for your career goal.' ),
	),
);
