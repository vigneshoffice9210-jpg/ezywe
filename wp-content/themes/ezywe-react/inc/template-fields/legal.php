<?php
/**
 * Content fields of the Legal page template (Privacy Policy, Terms & Conditions …).
 * The page's own title, excerpt and content are the policy text.
 */
defined( 'ABSPATH' ) || exit;

$t = 'ezywe-react';

return array(
	__( 'Legal page', $t ) => array(
		'h_legal_hero'     => array( 'head', __( 'Hero eyebrow', $t ), array( 'Legal', '', '' ) ),
		'legal_updated'    => array( 'check', __( 'Show the "Last updated" date (the page’s last edit)', $t ), '1' ),
		'legal_toc'        => array( 'check', __( 'Show a table of contents built from the page headings', $t ), '1' ),
		'h_legal_help'     => array( 'head', __( 'Questions box at the end (eyebrow = button text; leave the heading as is and the text empty to hide)', $t ), array( 'Contact us', 'Questions about this policy?', 'Write to us and we’ll get back to you within two working days.' ) ),
	),
);
