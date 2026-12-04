<?php
/**
 * Content fields of the Placed students template.
 * Each field: key => array( type, label, default ). Types: text, textarea, image,
 * head (section heading: eyebrow, title, text). {brand} and {course} are filled in on the site.
 */
defined( 'ABSPATH' ) || exit;

$t = 'ezywe-react';

return array(
	__( 'Placed students page', $t ) => array(
		'h_place_hero'  => array( 'head', __( 'Hero eyebrow (title and text are the page title and excerpt)', $t ), array( 'Placement stories', '', '' ) ),
		'h_place_empty' => array( 'head', __( 'Shown while no students are published (eyebrow not used)', $t ), array( '', 'Placement stories are coming soon', 'We’re collecting stories from learners who have moved into new roles, with their permission. Want to be one of them?' ) ),
		'h_place_cta'   => array( 'head', __( 'Bottom call-to-action', $t ), array( 'Your story could be next', 'Start your tech career with {brand}', 'Get free counselling on the right course, batch and career path for you.' ) ),
	),
);
