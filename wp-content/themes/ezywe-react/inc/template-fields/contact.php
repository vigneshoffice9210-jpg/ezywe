<?php
/**
 * Content fields of the Contact template.
 * Each field: key => array( type, label, default ). Types: text, textarea, image,
 * head (section heading: eyebrow, title, text). {brand} and {course} are filled in on the site.
 */
defined( 'ABSPATH' ) || exit;

$t = 'ezywe-react';

return array(
	__( 'Contact page', $t ) => array(
		'h_contact_form' => array( 'head', __( 'Form heading', $t ), array( '', 'Send us a message', 'We usually reply within one working day.' ) ),
	),
);
