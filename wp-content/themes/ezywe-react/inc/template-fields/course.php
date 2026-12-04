<?php
/**
 * Content fields of the Course pages (common to every course) template.
 * Each field: key => array( type, label, default ). Types: text, textarea, image,
 * head (section heading: eyebrow, title, text). {brand} and {course} are filled in on the site.
 */
defined( 'ABSPATH' ) || exit;

$t = 'ezywe-react';

return array(
	__( 'Top of the page', $t ) => array(
		'h_course_demo'     => array( 'head', __( 'Demo form in the price card (eyebrow = button text)', $t ), array( 'Book my free demo', 'Book a free demo class', '' ) ),
		'h_course_overview' => array( 'head', __( 'Overview heading (the text is each course’s main content)', $t ), array( 'Course overview', '{course} overview', '' ) ),
		'h_course_tools'    => array( 'head', __( 'Tools heading', $t ), array( 'Tools covered', 'Tools & technologies you’ll master', '' ) ),
		'h_course_batches'  => array( 'head', __( 'Batch schedule heading', $t ), array( 'Batch schedule', 'Upcoming {course} batches', '' ) ),
		'h_course_audience' => array( 'head', __( '"Who this course is for" heading', $t ), array( 'Who can join', 'Who this course is for', '' ) ),
		'h_course_roles'    => array( 'head', __( 'Job roles heading', $t ), array( 'Job roles', 'Roles you can apply for', '' ) ),
	),
	__( 'What’s included', $t ) => array(
		'h_course_included' => array( 'head', __( 'Section heading', $t ), array( 'Key features', 'What’s included in the course', '' ) ),
		'included'          => array( 'textarea', __( 'Features — one per line, "Title|point; point; point" (a course can override these)', $t ), "Live instructor-led classes|Interactive online or classroom sessions; Doubt clearing in every class; Session recordings to revise\nHands-on projects|Guided labs after each module; Capstone project for your portfolio; Code and work reviews\nInterview preparation|Mock technical and HR interviews; Aptitude and communication practice; Common interview question banks\nCareer support|Resume and LinkedIn makeover; Job alerts and interview referrals; One-to-one career guidance\nLearning portal access|Notes, assignments and quizzes; Recorded sessions; Access after the course ends" ),
	),
	__( 'Syllabus & projects', $t ) => array(
		'h_course_syllabus' => array( 'head', __( 'Syllabus heading', $t ), array( 'Syllabus', '{course} syllabus', '' ) ),
		'h_course_projects' => array( 'head', __( 'Projects heading', $t ), array( 'Hands-on projects', 'Projects you’ll build', '' ) ),
	),
	__( 'Placement & salary', $t ) => array(
		'h_course_placement' => array( 'head', __( 'Placement support heading', $t ), array( 'Placement support', 'Career support that comes with the course', '' ) ),
		'placement'          => array( 'textarea', __( 'Placement support points — one per line', $t ), "Resume & LinkedIn profile building\nMock technical and HR interviews\nPortfolio and GitHub review\nInterview referrals and job alerts\nSoft-skills and aptitude sessions" ),
		'h_course_salary'    => array( 'head', __( 'Salary heading', $t ), array( 'Job market', 'Salary ranges after this course', '' ) ),
	),
	__( 'Certification', $t ) => array(
		'h_course_cert' => array( 'head', __( 'Section heading', $t ), array( 'Certification', '{course} certification', '' ) ),
		'certification' => array( 'textarea', __( 'Certification text (a course can override it)', $t ), 'After completing the modules, assessments and capstone project, you receive an EzyWe course-completion certificate. Your certificate lists the skills and projects you completed, so recruiters can see exactly what you can do.' ),
		'cert_types'    => array( 'textarea', __( 'Certificate formats — one per line, "Title|Description"', $t ), "Digital certificate|A shareable PDF certificate you can add to LinkedIn, your resume and job applications.\nSkills & projects listed|Your certificate names the course, the skills covered and the projects you completed." ),
	),
	__( 'Comparison, reviews & FAQ', $t ) => array(
		'h_course_compare' => array( 'head', __( 'Comparison heading', $t ), array( 'Why {brand}', 'How we compare', '' ) ),
		'comparison'       => array( 'textarea', __( 'Comparison table — one per line, "Feature|EzyWe|Typical institutes" (leave empty to hide; keep it factual)', $t ), '' ),
		'h_course_reviews' => array( 'head', __( 'Reviews heading', $t ), array( 'Reviews', 'What our learners say', '' ) ),
		'h_course_faq'     => array( 'head', __( 'FAQ heading', $t ), array( 'FAQ', '{course} FAQs', 'Still have questions? Our advisors reply to every enquiry.' ) ),
		'h_course_related' => array( 'head', __( 'Related courses heading', $t ), array( 'Keep exploring', 'Related courses', '' ) ),
	),
	__( 'Bottom call-to-action', $t ) => array(
		'h_course_cta'  => array( 'head', __( 'Heading (the tick-list uses the trust promises from Site Settings)', $t ), array( 'Free career counselling', 'Start your {course} journey', 'Attend a free demo class, meet your trainer and get the full syllabus, fee and batch dates.' ) ),
		'h_course_form' => array( 'head', __( 'Form card heading (eyebrow = button text)', $t ), array( 'Book my free demo', 'Book your free demo', 'We’ll call you to fix a time that suits you.' ) ),
	),
);
