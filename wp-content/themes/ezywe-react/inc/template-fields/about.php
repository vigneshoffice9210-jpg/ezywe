<?php
/**
 * Content fields of the About template.
 * Each field: key => array( type, label, default ). Types: text, textarea, image,
 * head (section heading: eyebrow, title, text). {brand} and {course} are filled in on the site.
 */
defined( 'ABSPATH' ) || exit;

$t = 'ezywe-react';

return array(
	__( 'Hero & story', $t ) => array(
		'h_about_hero'      => array( 'head', __( 'Hero eyebrow (title and text are the page title and excerpt)', $t ), array( 'About {brand}', '', '' ) ),
		'about_image'       => array( 'image', __( 'Photo (optional — your team, classroom or students; leave empty for the built-in illustration)', $t ), '' ),
		'about_quote'       => array( 'text', __( 'Quote on the story card', $t ), 'Start from the job, then teach the skills it needs.' ),
		'h_about_story'     => array( 'head', __( '"Our story" heading (the story text is this page’s main content)', $t ), array( 'Our story', 'Built to make tech careers reachable', '' ) ),
	),
	__( 'Mission & vision', $t ) => array(
		'about_mission' => array( 'textarea', __( 'Mission', $t ), 'To make industry-relevant tech skills easy to learn and easy to prove — through live mentoring, hands-on projects and honest career guidance.' ),
		'about_vision'  => array( 'textarea', __( 'Vision', $t ), 'A future where every motivated student, whatever their college or background, can build the skills to land a rewarding tech career.' ),
	),
	__( 'Sections', $t ) => array(
		'h_about_teach'   => array( 'head', __( '"How we teach" heading (points come from the Home page "Why choose us")', $t ), array( 'What makes us different', 'How we teach', 'Practical, mentored and focused on the job you want.' ) ),
		'h_about_who'     => array( 'head', __( '"Who we help" heading', $t ), array( 'Who we help', 'Courses for every starting point', '' ) ),
		'about_audience'  => array( 'textarea', __( 'Who we help — one per line, "Title|Description"', $t ), "College students|Build job-ready skills alongside your degree with weekend and evening batches.\nFreshers & graduates|Turn your degree into a first job with projects, interview practice and referrals.\nWorking professionals|Upskill or move into a new role without pausing your career.\nCareer switchers|Start from fundamentals and move into tech from any background." ),
		'h_about_journey' => array( 'head', __( 'Journey heading (steps come from the Home page)', $t ), array( 'How it works', 'From first class to first job', '' ) ),
		'h_about_values'  => array( 'head', __( '"Our values" heading', $t ), array( 'Our values', 'What we stand for', 'The principles behind every class, project and conversation with our learners.' ) ),
		'about_values'    => array( 'textarea', __( 'Values — one per line, "Title|Description"', $t ), "Learning by doing|Every concept is practised in labs and projects, not just explained.\nHonest guidance|We tell you what a course can and can’t do for your career — no false promises.\nSmall, supported batches|Trainers know every learner and help them through doubts.\nAlways current|Our syllabus evolves with the tools companies actually use." ),
		'h_about_reviews' => array( 'head', __( 'Student reviews heading', $t ), array( 'Student reviews', 'What our learners say', '' ) ),
	),
	__( 'Bottom call-to-action', $t ) => array(
		'h_about_cta'  => array( 'head', __( 'Heading', $t ), array( 'Free career counselling', 'Let’s plan your tech career together', 'Tell us where you are today and where you want to be. A counsellor will suggest the right course and batch — free, with no obligation.' ) ),
		'h_about_form' => array( 'head', __( 'Form card heading (eyebrow not used)', $t ), array( '', 'Request a call back', 'We’ll call you at a time that suits you.' ) ),
	),
);
