<?php
/**
 * Content fields of the Home template.
 * Each field: key => array( type, label, default ). Types: text, textarea, image,
 * head (section heading: eyebrow, title, text). {brand} and {course} are filled in on the site.
 */
defined( 'ABSPATH' ) || exit;

$t = 'ezywe-react';

return array(
	__( 'Hero', $t ) => array(
		'hero_badge'  => array( 'text', __( 'Hero badge', $t ), 'New batches every month · Online & Classroom' ),
		'hero_title'  => array( 'text', __( 'Hero heading (H1). Wrap the highlighted words in *stars*', $t ), 'Learn the skills *AI-era companies* are hiring for' ),
		'hero_text'   => array( 'textarea', __( 'Hero text', $t ), 'Industry-ready IT courses for college students, freshers and career-switchers. Learn by building real projects with mentors, earn a certificate and get placement support.' ),
		'hero_image'  => array( 'image', __( 'Hero photo (optional — leave empty to show the built-in illustration)', $t ), '' ),
		'hero_rotate' => array( 'text', __( 'Rotating words in the hero (comma separated)', $t ), 'Full Stack, Data Science, AI & ML, Cloud, DevOps' ),
		'stats'       => array( 'textarea', __( 'Highlights — one per line, "Value|Label" (also used on the About page)', $t ), "10+|Career-ready courses\n100%|Hands-on, project-based\n1:1|Mentor doubt support\n2|Learning modes: online & classroom" ),
	),
	__( 'Popular courses', $t ) => array(
		'h_home_courses' => array( 'head', __( 'Section heading', $t ), array( 'Popular courses', 'Job-ready courses with a clear syllabus', 'Every course lists its modules, projects, tools and batch dates up front, so you know exactly what you are signing up for.' ) ),
	),
	__( 'Why choose us', $t ) => array(
		'h_home_why' => array( 'head', __( 'Section heading', $t ), array( 'Why {brand}', 'Training that is built around getting you hired', 'Small batches, practical projects and honest guidance — from your first class to your first interview.' ) ),
		'why'        => array( 'textarea', __( 'Points — one per line, "Title|Description" (also used on the About page)', $t ), "Learn by building|Every module ends with a hands-on lab, and every course with portfolio projects you can show recruiters.\nMentors from the industry|Learn from working professionals who review your code and guide your career choices.\nAI-assisted learning|Practise with AI coding assistants and learn to use them responsibly — the way modern teams work.\nPlacement support|Resume building, mock interviews, LinkedIn optimisation and interview referrals.\nFlexible batches|Weekday, weekend and fast-track batches — online or in the classroom.\nCertification|Earn a course-completion certificate that showcases your projects and skills." ),
	),
	__( 'Learning journey', $t ) => array(
		'h_home_journey' => array( 'head', __( 'Section heading', $t ), array( 'How it works', 'Your path from first class to first job', '' ) ),
		'journey'        => array( 'textarea', __( 'Steps — one per line, "Title|Description" (also used on the About page)', $t ), "Pick your path|Use the course finder or talk to a counsellor to choose the right track.\nLearn live|Interactive live sessions, recordings and guided labs.\nBuild projects|Ship real-world projects and grow your GitHub portfolio.\nGet certified|Clear assessments and earn your EzyWe certificate.\nGet hired|Mock interviews, resume reviews and placement assistance." ),
	),
	__( 'Course finder', $t ) => array(
		'h_home_finder'      => array( 'head', __( 'Section heading', $t ), array( 'Course finder', 'Not sure which course is right for you?', 'Answer two quick questions and we will suggest where to start. Prefer to talk it through? Our counsellors will map a path for you — free.' ) ),
		'home_finder_points' => array( 'textarea', __( 'Tick-list points — one per line', $t ), "Advice based on your background and goals\nHonest answers about fees, duration and outcomes\nNo pressure to enrol" ),
	),
	__( 'Reviews, batches & blog', $t ) => array(
		'h_home_reviews' => array( 'head', __( 'Student reviews heading', $t ), array( 'Student reviews', 'What our learners say', '' ) ),
		'h_home_batches' => array( 'head', __( 'Upcoming batches heading', $t ), array( 'Upcoming batches', 'Reserve your seat in the next batch', '' ) ),
		'h_home_blog'    => array( 'head', __( 'Blog section heading', $t ), array( 'Career guides', 'From our blog', '' ) ),
	),
	__( 'FAQ', $t ) => array(
		'h_home_faq' => array( 'head', __( 'Section heading', $t ), array( 'FAQ', 'Questions students ask us', 'Can’t find your answer? Speak to a counsellor — we reply to every enquiry.' ) ),
		'home_faqs'  => array( 'textarea', __( 'Questions — one per line, "Question|Answer"', $t ), "Are these courses suitable for college students?|Yes. Our courses start from fundamentals and are designed for students and freshers, with weekend and evening batches that fit around college.\nDo I need a computer science background?|No. Many courses are open to any graduate. Each course page lists its prerequisites.\nAre classes online or in the classroom?|Both. You can choose live online classes or classroom training, and switch if your schedule changes.\nDo you provide placement support?|Yes. We help with resumes, mock interviews and job referrals. We do not promise guaranteed jobs — we prepare you to earn one.\nWill I get a certificate?|Yes. You receive a course-completion certificate after finishing the assessments and projects." ),
	),
	__( 'Bottom call-to-action', $t ) => array(
		'h_home_cta'      => array( 'head', __( 'Heading', $t ), array( 'Free career counselling', 'Start with a free demo class', 'See how we teach, meet your trainer and get the full syllabus, fees and batch dates — before you pay anything.' ) ),
		'home_cta_points' => array( 'textarea', __( 'Tick-list points — one per line', $t ), "Personalised course recommendation\nWeekday, weekend and fast-track batches\nNo payment needed for the demo" ),
		'h_home_form'     => array( 'head', __( 'Form card heading (eyebrow not used)', $t ), array( '', 'Book your free demo', 'We’ll call you to fix a time that suits you.' ) ),
	),
);
