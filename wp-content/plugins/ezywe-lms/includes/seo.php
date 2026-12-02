<?php
/**
 * Structured data added to Yoast's schema graph (so it appears both in the
 * server-rendered <head> and in the REST "seo" payload the React app uses).
 * Sitemaps: Yoast generates /sitemap_index.xml automatically, including courses
 * and course categories, and updates it whenever content is saved.
 */
defined( 'ABSPATH' ) || exit;

/* Mark the organisation as an educational organisation. */
add_filter( 'wpseo_schema_organization', function ( $data ) {
	$data['@type'] = array( 'Organization', 'EducationalOrganization' );
	$same          = array_values( array_filter( array( ezl_opt( 'instagram' ), ezl_opt( 'linkedin' ), ezl_opt( 'youtube' ), ezl_opt( 'facebook' ), ezl_opt( 'x' ) ) ) );
	if ( $same ) {
		$data['sameAs'] = array_values( array_unique( array_merge( (array) ( $data['sameAs'] ?? array() ), $same ) ) );
	}
	if ( ezl_opt( 'email' ) ) {
		$data['email'] = ezl_opt( 'email' );
	}
	if ( ezl_opt( 'phone' ) ) {
		$data['telephone'] = ezl_opt( 'phone' );
	}
	return $data;
} );

/* Add Course + FAQPage to course pages; FAQPage to the home page. */
add_filter( 'wpseo_schema_graph', function ( $graph, $context ) {
	$ind = $context->indexable ?? null;
	if ( ! $ind ) {
		return $graph;
	}

	if ( 'post' === $ind->object_type && 'course' === $ind->object_sub_type ) {
		$id   = (int) $ind->object_id;
		$url  = get_permalink( $id );
		$org  = home_url( '/#organization' );
		$mode = strtolower( (string) ezl_get( $id, 'mode' ) );
		$modes = array();
		if ( false !== strpos( $mode, 'online' ) ) {
			$modes[] = 'Online';
		}
		if ( false !== strpos( $mode, 'class' ) || false !== strpos( $mode, 'offline' ) ) {
			$modes[] = 'Onsite';
		}
		if ( ! $modes ) {
			$modes[] = 'Online';
		}
		$instance = array( '@type' => 'CourseInstance', 'courseMode' => $modes );
		$hours    = ezl_get( $id, 'hours' );
		if ( $hours ) {
			$instance['courseWorkload'] = 'PT' . (int) $hours . 'H';
		}
		$course = array(
			'@type'             => 'Course',
			'@id'               => $url . '#course',
			'name'              => get_the_title( $id ),
			'description'       => wp_strip_all_tags( get_the_excerpt( $id ) ),
			'url'               => $url,
			'provider'          => array( '@id' => $org ),
			'inLanguage'        => 'en',
			'educationalLevel'  => ezl_get( $id, 'level' ),
			'teaches'           => ezl_get( $id, 'skills' ),
			'hasCourseInstance' => array( $instance ),
			'isPartOf'          => array( '@id' => $url ),
		);
		$fee = ezl_get( $id, 'fee' );
		$course['offers'] = array_filter( array(
			'@type'         => 'Offer',
			'category'      => 'Paid',
			'price'         => $fee ? $fee : null,
			'priceCurrency' => $fee ? ezl_opt( 'currency' ) : null,
			'url'           => $url,
		) );
		$modules = ezl_get( $id, 'modules' );
		if ( $modules ) {
			$course['syllabusSections'] = array_map( function ( $m ) {
				return array( '@type' => 'Syllabus', 'name' => $m['title'], 'description' => implode( ', ', (array) $m['topics'] ) );
			}, $modules );
		}
		if ( has_post_thumbnail( $id ) ) {
			$course['image'] = get_the_post_thumbnail_url( $id, 'large' );
		}
		$graph[] = $course;

		$faqs = ezl_get( $id, 'faqs' );
		if ( $faqs ) {
			$graph[] = ezl_faq_schema( $url, array_map( function ( $f ) {
				return array( $f['q'], $f['a'] );
			}, $faqs ) );
		}
	}

	if ( 'post' === $ind->object_type && (int) $ind->object_id === (int) get_option( 'page_on_front' ) && get_option( 'page_on_front' ) ) {
		$faqs = ezl_pairs( ezl_opt( 'home_faqs' ) );
		if ( $faqs ) {
			$graph[] = ezl_faq_schema( home_url( '/' ), $faqs );
		}
		$list = ezl_all_courses();
		if ( $list ) {
			$graph[] = array(
				'@type'           => 'ItemList',
				'@id'             => home_url( '/#courses' ),
				'name'            => 'Courses',
				'itemListElement' => array_map( function ( $c, $i ) {
					return array( '@type' => 'ListItem', 'position' => $i + 1, 'url' => get_permalink( $c ), 'name' => get_the_title( $c ) );
				}, $list, array_keys( $list ) ),
			);
		}
	}

	return $graph;
}, 10, 2 );

function ezl_faq_schema( $url, $pairs ) {
	return array(
		'@type'      => 'FAQPage',
		'@id'        => $url . '#faq',
		'mainEntity' => array_map( function ( $f ) {
			return array( '@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $f[1] ) );
		}, $pairs ),
	);
}

/* Enquiries never in sitemaps. */
add_filter( 'wpseo_sitemap_exclude_post_type', function ( $exclude, $type ) {
	return 'ezl_enquiry' === $type ? true : $exclude;
}, 10, 2 );
