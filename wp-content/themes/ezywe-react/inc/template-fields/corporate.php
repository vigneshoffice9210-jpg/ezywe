<?php
/**
 * Content fields of the Corporate training template.
 * Each field: key => array( type, label, default ). Types: text, textarea, image,
 * head (section heading: eyebrow, title, text). {brand} and {course} are filled in on the site.
 */
defined( 'ABSPATH' ) || exit;

$t = 'ezywe-react';

return array(
	__( 'Hero & intro', $t ) => array(
		'h_corp_hero'     => array( 'head', __( 'Hero eyebrow (title and text are the page title and excerpt)', $t ), array( 'For companies & teams', '', '' ) ),
		'corp_hero_points' => array( 'textarea', __( 'Hero tick-list — one per line', $t ), "Syllabus customised to your stack\nPractitioner trainers & hands-on labs\nAssessments and a skills report" ),
		'corp_image'      => array( 'image', __( 'Photo (optional — leave empty for the built-in illustration)', $t ), '' ),
		'corp_stats'      => array( 'textarea', __( 'Highlights — one per line, "Value|Label"', $t ), "10+|Technology tracks\n3|Delivery formats\n100%|Customisable syllabus\n1:1|Account manager" ),
		'h_corp_intro'    => array( 'head', __( 'Intro heading (the intro text is this page’s main content)', $t ), array( 'Training that fits your team', 'Upskill your people on the tools they use every day', '' ) ),
		'corp_industries' => array( 'textarea', __( 'Industries / teams we train — one per line', $t ), "IT services & consulting\nProduct & SaaS companies\nBanking, finance & insurance\nHealthcare & pharma\nRetail & e-commerce\nManufacturing\nStartups\nColleges & universities" ),
		'h_corp_form'     => array( 'head', __( 'Form card heading (eyebrow not used)', $t ), array( '', 'Request a training proposal', 'Tell us about your team. We’ll reply within one working day.' ) ),
	),
	__( 'Sections', $t ) => array(
		'h_corp_why'      => array( 'head', __( '"Why companies choose us" heading', $t ), array( 'Why {brand}', 'Why companies train with us', 'Programmes designed around business outcomes, not generic course outlines.' ) ),
		'corp_benefits'   => array( 'textarea', __( 'Benefits — one per line, "Title|Description"', $t ), "Syllabus built around your stack|We map the programme to your projects, tools and skill gaps — not a generic course outline.\nPractitioner trainers|Sessions are led by working engineers and marketers who use these tools every day.\nHands-on labs on your use cases|Teams practise on exercises modelled on their real work, so learning transfers to the job.\nMeasurable progress|Pre- and post-training assessments and a skills report for every participant.\nFlexible scheduling|Weekday, weekend or intensive bootcamp formats that fit around delivery deadlines.\nPost-training support|Doubt-clearing sessions and learning material after the programme ends." ),
		'h_corp_programs' => array( 'head', __( 'Programmes heading (tracks come from your course categories)', $t ), array( 'Programmes', 'Technology tracks we deliver', 'Pick a track as a starting point — every programme is tailored to your team.' ) ),
		'h_corp_custom'   => array( 'head', __( '"Custom programme" card (eyebrow = button text)', $t ), array( 'Ask for a custom programme', 'Need something else?', 'We build custom programmes for tools and topics outside our catalogue.' ) ),
		'h_corp_modes'    => array( 'head', __( 'Delivery formats heading', $t ), array( 'Delivery', 'Train where your team works', '' ) ),
		'corp_modes'      => array( 'textarea', __( 'Delivery formats — one per line, "Title|Description"', $t ), "Live virtual training|Instructor-led online sessions for distributed teams, with recordings and labs.\nOn-site at your office|Our trainer comes to your workplace for focused, in-person sessions.\nAt the EzyWe centre|Classroom training in our labs, away from day-to-day distractions.\nHybrid bootcamps|A mix of live sessions, self-paced modules and mentored project work." ),
		'h_corp_process'  => array( 'head', __( '"How it works" heading', $t ), array( 'How it works', 'From first call to skills report', '' ) ),
		'corp_process'    => array( 'textarea', __( 'Steps — one per line, "Step|Description"', $t ), "Share your goals|Tell us the skills, team size and timelines you have in mind.\nSkill-gap assessment|We assess current skill levels to set the right starting point.\nCustom programme|You approve a tailored syllabus, schedule and trainer.\nTraining & labs|Live sessions with hands-on labs on your use cases.\nReport & support|Assessment results, a skills report and post-training help." ),
		'h_corp_reviews'  => array( 'head', __( 'Reviews heading', $t ), array( 'Reviews', 'What learners say', '' ) ),
	),
	__( 'FAQ & call-to-action', $t ) => array(
		'h_corp_faq' => array( 'head', __( 'FAQ heading', $t ), array( 'FAQ', 'Corporate training questions', 'Can’t find your answer? Our team will help you plan the right programme.' ) ),
		'corp_faqs'  => array( 'textarea', __( 'Questions — one per line, "Question|Answer"', $t ), "What is the minimum team size?|We run programmes for teams of any size, from a few people to large cohorts. Pricing depends on headcount, duration and format.\nCan you customise the syllabus?|Yes. Every corporate programme is tailored to your tools, projects and the team’s current skill level.\nDo you train at our office?|Yes. We offer on-site training, live virtual sessions, classroom training at our centre or a hybrid mix.\nWill participants get certificates?|Yes. Participants who complete the programme and assessments receive a course-completion certificate.\nHow do you measure results?|We run assessments before and after training and share a skills report for each participant." ),
		'h_corp_cta' => array( 'head', __( 'Bottom call-to-action', $t ), array( 'Let’s plan your programme', 'Ready to upskill your team?', 'Share your goals and we’ll send a tailored syllabus, schedule and quote.' ) ),
	),
);
