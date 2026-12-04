<?php
/**
 * Content fields of the Courses template (the /courses/ listing).
 * The page title and excerpt are the listing's heading and intro; a course category
 * uses its own name and description instead. The course cards come from Courses.
 */
defined( 'ABSPATH' ) || exit;

$t = 'ezywe-react';

return array(
	__( 'Course listing', $t ) => array(
		'h_courses_hero'  => array( 'head', __( 'Hero eyebrow (heading and text are the page title and excerpt)', $t ), array( 'Courses', '', '' ) ),
		'courses_search'  => array( 'text', __( 'Search box placeholder', $t ), 'Search e.g. Python, AWS' ),
		'h_courses_empty' => array( 'head', __( 'Shown when a search finds nothing (eyebrow = button text; {q} = the search)', $t ), array( 'Clear filters', 'No courses match “{q}”', 'Try a different skill, or clear the filters to see every course.' ) ),
	),
	__( 'Bottom call-to-action', $t ) => array(
		'h_courses_cta' => array( 'head', __( 'Heading (eyebrow = small label; leave the text empty to hide the band)', $t ), array( 'Not sure where to start?', 'Get a free career counselling call', 'Tell us your background and goals — a counsellor will suggest the right course and batch.' ) ),
	),
);
