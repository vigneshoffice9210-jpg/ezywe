<?php
/**
 * Data shaping + URL resolver shared by the REST API and the server-rendered first load.
 */
defined( 'ABSPATH' ) || exit;

/** Decode HTML entities WordPress adds to titles (e.g. &amp; &#038;). */
function ezl_t( $s ) {
	return html_entity_decode( (string) $s, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
}

/** Absolute URL â†’ path relative to the site root ("/courses/python/"). */
function ezl_rel( $url ) {
	$home = untrailingslashit( (string) wp_parse_url( home_url(), PHP_URL_PATH ) );
	$path = (string) wp_parse_url( $url, PHP_URL_PATH );
	if ( $home && 0 === strpos( $path, $home ) ) {
		$path = substr( $path, strlen( $home ) );
	}
	return $path ? $path : '/';
}

function ezl_img( $post_id, $size = 'large' ) {
	return has_post_thumbnail( $post_id ) ? get_the_post_thumbnail_url( $post_id, $size ) : null;
}

function ezl_terms( $post_id ) {
	$terms = get_the_terms( $post_id, 'course_category' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return array();
	}
	return array_map( function ( $t ) {
		return array( 'name' => ezl_t( $t->name ), 'slug' => $t->slug, 'path' => ezl_rel( get_term_link( $t ) ) );
	}, $terms );
}

function ezl_course_card( $p ) {
	$p = get_post( $p );
	return array(
		'id'         => $p->ID,
		'slug'       => $p->post_name,
		'title'      => ezl_t( get_the_title( $p ) ),
		'path'       => ezl_rel( get_permalink( $p ) ),
		'excerpt'    => wp_strip_all_tags( get_the_excerpt( $p ) ),
		'tagline'    => ezl_get( $p->ID, 'tagline' ),
		'duration'   => ezl_get( $p->ID, 'duration' ),
		'hours'      => ezl_get( $p->ID, 'hours' ),
		'mode'       => ezl_get( $p->ID, 'mode' ),
		'level'      => ezl_get( $p->ID, 'level' ),
		'fee'        => ezl_get( $p->ID, 'fee' ),
		'icon'       => ezl_get( $p->ID, 'icon' ),
		'featured'   => ezl_get( $p->ID, 'featured' ),
		'skills'     => array_slice( ezl_get( $p->ID, 'skills' ), 0, 6 ),
		'categories' => ezl_terms( $p->ID ),
		'image'      => ezl_img( $p->ID, 'medium_large' ),
		'next'       => ezl_next_batch( $p->ID ),
	);
}

function ezl_next_batch( $post_id ) {
	foreach ( ezl_upcoming_batches( $post_id ) as $b ) {
		if ( ! empty( $b['date'] ) ) {
			return $b['date'];
		}
	}
	return '';
}

/** Trust content from Site Settings (empty lists when not filled in). */
function ezl_trust_data() {
	return array(
		'trainers'     => array_map( function ( $r ) {
			return array( 'name' => $r[0], 'role' => $r[1], 'photo' => esc_url_raw( $r[2] ) );
		}, ezl_rows( ezl_opt( 'trainers' ), 3 ) ),
		'testimonials' => array_values( array_filter( array_map( function ( $r ) {
			return array( 'name' => $r[0], 'meta' => $r[1], 'text' => $r[2] );
		}, ezl_rows( ezl_opt( 'testimonials' ), 3 ) ), function ( $t ) {
			return '' !== $t['text'];
		} ) ),
		'partners'     => ezl_lines( ezl_opt( 'partners' ) ),
	);
}

/**
 * Upcoming batches of a course: the automatic monthly schedule (batch-schedule.php), its
 * manual dates, or both — as chosen on the course's Batches tab (empty = automatic).
 */
function ezl_upcoming_batches( $post_id ) {
	$source = ezl_get( $post_id, 'batch_auto' );
	$rows   = array();
	if ( EZL_BATCH_AUTO !== $source && '' !== $source ) {
		$today = wp_date( 'Y-m-d' );
		foreach ( ezl_get( $post_id, 'batches' ) as $b ) {
			if ( empty( $b['date'] ) || $b['date'] >= $today ) {
				$rows[] = array_merge( $b, array( 'type' => ezl_batch_type_of( $b['timing'] ?? '' ) ) );
			}
		}
	}
	if ( EZL_BATCH_MANUAL !== $source ) {
		$taken = array();
		foreach ( $rows as $b ) {
			$taken[ ( $b['date'] ?? '' ) . $b['type'] ] = true;
		}
		foreach ( ezl_auto_batches( $post_id ) as $b ) {
			if ( empty( $taken[ $b['date'] . $b['type'] ] ) ) {
				$rows[] = $b;
			}
		}
	}
	usort( $rows, function ( $a, $b ) {
		return strcmp( $a['date'] ?? '9', $b['date'] ?? '9' ); // Undated ("to be announced") last.
	} );
	return $rows;
}

function ezl_course_full( $p ) {
	$p    = get_post( $p );
	$card = ezl_course_card( $p );
	$cert = ezl_get( $p->ID, 'certification' );
	$cats = wp_list_pluck( $card['categories'], 'slug' );
	$rel  = get_posts( array(
		'post_type'    => 'course',
		'numberposts'  => 3,
		'exclude'      => array( $p->ID ),
		'orderby'      => 'menu_order',
		'order'        => 'ASC',
		'tax_query'    => $cats ? array( array( 'taxonomy' => 'course_category', 'field' => 'slug', 'terms' => $cats ) ) : array(),
	) );
	if ( count( $rel ) < 3 ) {
		$rel = array_merge( $rel, get_posts( array( 'post_type' => 'course', 'numberposts' => 3 - count( $rel ), 'exclude' => array_merge( array( $p->ID ), wp_list_pluck( $rel, 'ID' ) ) ) ) );
	}
	return array_merge( $card, array(
		'content'       => apply_filters( 'the_content', $p->post_content ),
		// Shared section headings: Courses → Course page template.
		'heads'         => ezl_heads( 'course', 0, array( '{course}' => $card['title'] ) ),
		'highlights'    => ezl_get( $p->ID, 'highlights' ),
		'skills'        => ezl_get( $p->ID, 'skills' ),
		'audience'      => ezl_get( $p->ID, 'audience' ),
		'prerequisites' => ezl_get( $p->ID, 'prerequisites' ),
		'modules'       => ezl_get( $p->ID, 'modules' ),
		'projects'      => ezl_get( $p->ID, 'projects' ),
		'careers'       => ezl_get( $p->ID, 'careers' ),
		'certification' => $cert ? $cert : ezl_opt( 'certification' ),
		'placement'     => ezl_lines( ezl_opt( 'placement' ) ),
		'faqs'          => ezl_get( $p->ID, 'faqs' ),
		'batches'       => ezl_upcoming_batches( $p->ID ),
		'image'         => ezl_img( $p->ID, 'large' ),
		'modified'      => get_the_modified_date( 'c', $p ),
		'related'       => array_map( 'ezl_course_card', $rel ),
		'feeOriginal'   => ezl_get( $p->ID, 'fee_original' ),
		'enrolled'      => ezl_get( $p->ID, 'enrolled' ),
		'lms'           => ezl_get( $p->ID, 'lms' ),
		'stats'         => ezl_course_stats( $p->ID ),
		'learn'         => ezl_get( $p->ID, 'learn' ),
		'included'      => ezl_course_included( $p->ID ),
		'salaries'      => ezl_get( $p->ID, 'salaries' ),
		'certTypes'     => array_map( function ( $r ) {
			return array( 'title' => $r[0], 'text' => $r[1] );
		}, ezl_pairs( ezl_opt( 'cert_types' ) ) ),
		'comparison'    => ezl_rows( ezl_opt( 'comparison' ), 3 ),
	), ezl_trust_data() );
}

/** Pricing-card stats: the course's own list, or built from its hours, modules and projects. */
function ezl_course_stats( $id ) {
	$own = array_map( function ( $r ) {
		return array( 'value' => $r[0], 'label' => $r[1] );
	}, ezl_pairs( implode( "\n", ezl_get( $id, 'stats' ) ) ) );
	if ( $own ) {
		return $own;
	}
	$out     = array();
	$hours   = ezl_get( $id, 'hours' );
	$modules = ezl_get( $id, 'modules' );
	$topics  = array_sum( array_map( function ( $m ) {
		return count( $m['topics'] ?? array() );
	}, $modules ) );
	$projects = count( ezl_get( $id, 'projects' ) );
	if ( $hours ) {
		$out[] = array( 'value' => (int) $hours . '+', 'label' => 'Learning hours' );
	}
	if ( $modules ) {
		$out[] = array( 'value' => (string) count( $modules ), 'label' => 'Modules' );
	}
	if ( $topics ) {
		$out[] = array( 'value' => $topics . '+', 'label' => 'Topics covered' );
	}
	if ( $projects ) {
		$out[] = array( 'value' => (string) $projects, 'label' => 'Hands-on projects' );
	}
	return $out;
}

/** "What's included": the course's own list, or the Site Settings default. */
function ezl_course_included( $id ) {
	$own = ezl_get( $id, 'included' );
	if ( $own ) {
		return array_values( $own );
	}
	return array_map( function ( $r ) {
		return array( 'title' => $r[0], 'points' => array_values( array_filter( array_map( 'trim', explode( ';', $r[1] ) ), 'strlen' ) ) );
	}, ezl_pairs( ezl_opt( 'included' ) ) );
}

function ezl_all_courses() {
	return get_posts( array( 'post_type' => 'course', 'numberposts' => -1, 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ) ) );
}

function ezl_categories() {
	$terms = get_terms( array( 'taxonomy' => 'course_category', 'hide_empty' => true ) );
	if ( is_wp_error( $terms ) ) {
		return array();
	}
	return array_map( function ( $t ) {
		return array( 'name' => ezl_t( $t->name ), 'slug' => $t->slug, 'count' => (int) $t->count, 'path' => ezl_rel( get_term_link( $t ) ), 'description' => ezl_t( $t->description ) );
	}, $terms );
}

function ezl_post_card( $p ) {
	$p    = get_post( $p );
	$cats = get_the_category( $p->ID );
	return array(
		'id'       => $p->ID,
		'title'    => ezl_t( get_the_title( $p ) ),
		'path'     => ezl_rel( get_permalink( $p ) ),
		'excerpt'  => wp_strip_all_tags( get_the_excerpt( $p ) ),
		'date'     => get_the_date( 'c', $p ),
		'modified' => get_the_modified_date( 'c', $p ),
		'category' => $cats ? ezl_t( $cats[0]->name ) : '',
		'catSlug'  => $cats ? $cats[0]->slug : '',
		'catPath'  => $cats ? ezl_rel( get_category_link( $cats[0] ) ) : '',
		'image'    => ezl_img( $p->ID, 'medium_large' ),
		'minutes'  => max( 1, (int) ceil( str_word_count( wp_strip_all_tags( $p->post_content ) ) / 220 ) ),
	);
}

// ezl_menu() — the header/footer menus with their EzyWe options — is in menu-fields.php.

/** Global data needed on every page (header, footer, forms). */
/**
 * Course mega menu: every course category (Courses → Categories, in their order) with its
 * published courses. Updates by itself when courses or categories change.
 * $only: category slugs to include (empty = all), set per menu item in Appearance → Menus.
 */
function ezl_course_menu( $only = array() ) {
	$out = array();
	foreach ( ezl_categories() as $cat ) {
		if ( $only && ! in_array( $cat['slug'], (array) $only, true ) ) {
			continue;
		}
		$courses = get_posts( array(
			'post_type'   => 'course',
			'post_status' => 'publish',
			'numberposts' => -1,
			'orderby'     => 'menu_order title',
			'order'       => 'ASC',
			'tax_query'   => array( array( 'taxonomy' => 'course_category', 'field' => 'slug', 'terms' => $cat['slug'] ) ),
		) );
		if ( ! $courses ) {
			continue;
		}
		$items = array_map( function ( $c ) {
			return array(
				'title'    => ezl_t( get_the_title( $c ) ),
				'path'     => ezl_rel( get_permalink( $c ) ),
				'icon'     => ezl_get( $c->ID, 'icon' ),
				'duration' => ezl_get( $c->ID, 'duration' ),
				'level'    => ezl_get( $c->ID, 'level' ),
			);
		}, $courses );
		$out[] = array(
			'name'    => $cat['name'],
			'slug'    => $cat['slug'],
			'path'    => $cat['path'],
			'text'    => $cat['description'],
			'icon'    => $items[0]['icon'],
			'courses' => $items,
		);
	}
	return $out;
}

/** Site-wide data (brand, menus, contact…), cached like pages. */
function ezl_site_data() {
	return ezl_cached( 'site', 'site', 'ezl_site_data_live' );
}

/** Build the site-wide data (no cache). */
function ezl_site_data_live() {
	$courses = array_map( function ( $c ) {
		return array( 'title' => ezl_t( get_the_title( $c ) ), 'path' => ezl_rel( get_permalink( $c ) ) );
	}, ezl_all_courses() );
	return array(
		'brand'      => ezl_opt( 'brand' ),
		'tagline'    => get_bloginfo( 'description' ),
		'nav'        => ezl_menu( 'primary', array(
			array( 'title' => 'Courses', 'path' => '/courses/' ),
			array( 'title' => 'Blog', 'path' => '/blog/' ),
			array( 'title' => 'Contact', 'path' => '/contact-us/' ),
		) ),
		'footerNav'  => ezl_menu( 'footer', array(
			array( 'title' => 'About Us', 'path' => '/about-us/' ),
			array( 'title' => 'All Courses', 'path' => '/courses/' ),
			array( 'title' => 'Blog', 'path' => '/blog/' ),
			array( 'title' => 'Contact Us', 'path' => '/contact-us/' ),
			array( 'title' => 'Privacy Policy', 'path' => '/privacy-policy/' ),
			array( 'title' => 'Terms & Conditions', 'path' => '/terms-and-conditions/' ),
		) ),
		'contact'    => array(
			'email'    => ezl_opt( 'email' ),
			'phone'    => ezl_opt( 'phone' ),
			'whatsapp' => preg_replace( '/\D/', '', ezl_opt( 'whatsapp' ) ),
			'address'  => ezl_opt( 'address' ),
			'hours'    => ezl_opt( 'hours' ),
		),
		'social'     => array(
			'instagram' => ezl_opt( 'instagram' ),
			'linkedin'  => ezl_opt( 'linkedin' ),
			'youtube'   => ezl_opt( 'youtube' ),
			'facebook'  => ezl_opt( 'facebook' ),
			'x'         => ezl_opt( 'x' ),
		),
		'currency'   => ezl_opt( 'currency' ),
		'footerAbout' => ezl_opt( 'footer_about' ),
		'blogCta'    => array( 'title' => ezl_opt( 'blog_cta_title' ), 'text' => ezl_opt( 'blog_cta_text' ) ),
		'trust'      => array(
			'points'      => ezl_lines( ezl_opt( 'trust_points' ) ),
			'rating'      => ezl_opt( 'rating' ),
			'ratingCount' => ezl_opt( 'rating_count' ),
			'ratingSource' => ezl_opt( 'rating_source' ),
			'ratingUrl'   => ezl_opt( 'rating_url' ),
			'credentials' => ezl_lines( ezl_opt( 'credentials' ) ),
		),
		'categories' => ezl_categories(),
		'courses'    => $courses,
	);
}

/* ---------------------------------------------------------------- */
/* SEO (Yoast) helpers                                               */
/* ---------------------------------------------------------------- */

function ezl_seo_from_meta( $meta, $fallback_title = '' ) {
	$j = array();
	if ( $meta && is_object( $meta ) ) {
		$head = $meta->get_head();
		$j    = is_object( $head ) ? (array) $head->json : array();
	}
	$img = '';
	if ( ! empty( $j['og_image'][0] ) ) {
		$img = is_array( $j['og_image'][0] ) ? ( $j['og_image'][0]['url'] ?? '' ) : ( $j['og_image'][0]->url ?? '' );
	}
	return array(
		'title'       => $j['title'] ?? ( $fallback_title ? $fallback_title . ' | ' . get_bloginfo( 'name' ) : get_bloginfo( 'name' ) ),
		'description' => $j['description'] ?? ( $j['og_description'] ?? '' ),
		'canonical'   => $j['canonical'] ?? '',
		'robots'      => isset( $j['robots'] ) ? implode( ', ', array_values( (array) $j['robots'] ) ) : 'index, follow',
		'og'          => array(
			'type'        => $j['og_type'] ?? 'website',
			'title'       => $j['og_title'] ?? '',
			'description' => $j['og_description'] ?? '',
			'url'         => $j['og_url'] ?? '',
			'image'       => $img,
			'site_name'   => $j['og_site_name'] ?? get_bloginfo( 'name' ),
		),
		'schema'      => $j['schema'] ?? null,
	);
}

function ezl_yoast() {
	return function_exists( 'YoastSEO' ) ? YoastSEO()->meta : null;
}

/* ---------------------------------------------------------------- */
/* Resolver                                                          */
/* ---------------------------------------------------------------- */

/**
 * Resolve a site-relative path to { status, type, data, seo }.
 */
/**
 * Page data for a path, from the server cache when possible (see cache.php).
 * Only real pages are cached, so random 404 URLs can't fill the cache.
 */
function ezl_resolve( $path ) {
	return ezl_cached( 'route', ezl_rel( $path ), function () use ( $path ) {
		return ezl_resolve_live( $path );
	}, function ( $res ) {
		return 200 === (int) ( $res['status'] ?? 0 );
	} );
}

/** Build the page data for a path (no cache). */
function ezl_resolve_live( $path ) {
	$path  = trim( (string) wp_parse_url( '/' . ltrim( (string) $path, '/' ), PHP_URL_PATH ), '/' );
	$parts = '' === $path ? array() : explode( '/', $path );
	$y     = ezl_yoast();
	$paged = 1;
	if ( count( $parts ) >= 2 && 'page' === $parts[ count( $parts ) - 2 ] && ctype_digit( end( $parts ) ) ) {
		$paged = (int) end( $parts );
		$parts = array_slice( $parts, 0, -2 );
	}

	// Home.
	if ( ! $parts ) {
		$front = (int) get_option( 'page_on_front' );
		return array(
			'status' => 200,
			'type'   => 'home',
			'data'   => ezl_home_data( $front ),
			'seo'    => ezl_seo_from_meta( $y ? ( $front ? $y->for_post( $front ) : $y->for_home_page() ) : null ),
		);
	}

	// Courses archive.
	if ( 'courses' === $parts[0] && 1 === count( $parts ) ) {
		return array(
			'status' => 200,
			'type'   => 'courses',
			'data'   => ezl_courses_page_data( ezl_page_kind_id( 'courses' ) ),
			'seo'    => ezl_seo_from_meta( $y ? $y->for_post_type_archive( 'course' ) : null, 'Courses' ),
		);
	}

	// Single course.
	if ( 'courses' === $parts[0] && 2 === count( $parts ) ) {
		$c = get_page_by_path( $parts[1], OBJECT, 'course' );
		if ( $c && 'publish' === $c->post_status ) {
			return array( 'status' => 200, 'type' => 'course', 'data' => ezl_course_full( $c ), 'seo' => ezl_seo_from_meta( $y ? $y->for_post( $c->ID ) : null, $c->post_title ) );
		}
	}

	// Course category.
	if ( 'course-category' === $parts[0] && 2 === count( $parts ) ) {
		$t = get_term_by( 'slug', $parts[1], 'course_category' );
		if ( $t ) {
			$courses = get_posts( array(
				'post_type'   => 'course',
				'numberposts' => -1,
				'orderby'     => 'menu_order',
				'order'       => 'ASC',
				'tax_query'   => array( array( 'taxonomy' => 'course_category', 'field' => 'term_id', 'terms' => $t->term_id ) ),
			) );
			return array(
				'status' => 200,
				'type'   => 'category',
				'data'   => array(
					'term'       => array( 'name' => ezl_t( $t->name ), 'slug' => $t->slug, 'description' => ezl_t( $t->description ) ),
					'courses'    => array_map( 'ezl_course_card', $courses ),
					'categories' => ezl_categories(),
					'heads'      => ezl_heads( 'courses', ezl_page_kind_id( 'courses' ) ),
					'search'     => ezl_pv( 'courses_search', ezl_page_kind_id( 'courses' ) ),
				),
				'seo'    => ezl_seo_from_meta( $y ? $y->for_term( $t->term_id ) : null, $t->name ),
			);
		}
	}

	// Blog index.
	$blog_id = (int) get_option( 'page_for_posts' );
	$blog    = $blog_id ? get_post_field( 'post_name', $blog_id ) : 'blog';
	if ( $blog === $parts[0] && 1 === count( $parts ) ) {
		$q = new WP_Query( array( 'post_type' => 'post', 'post_status' => 'publish', 'paged' => $paged, 'posts_per_page' => 9 ) );
		if ( $paged > 1 && $paged > $q->max_num_pages ) {
			return ezl_not_found();
		}
		return array(
			'status' => 200,
			'type'   => 'blog',
			'data'   => array(
				'title'   => $blog_id ? ezl_t( get_the_title( $blog_id ) ) : 'Blog',
				'intro'   => $blog_id && has_excerpt( $blog_id ) ? get_the_excerpt( $blog_id ) : ezl_heads( 'blog' )['hero']['text'],
				'heads'   => ezl_heads( 'blog' ),
				'base'    => '/' . $blog . '/',
				'posts'   => array_map( 'ezl_post_card', $q->posts ),
				'found'   => (int) $q->found_posts,
				'page'    => $paged,
				'pages'   => (int) $q->max_num_pages,
				'sidebar' => ezl_blog_sidebar(),
				'active'  => '',
			),
			'seo'    => ezl_seo_from_meta( $y ? $y->for_posts_page() : null, 'Blog' ),
		);
	}

	// Blog category archive: /blog/category/{slug}/.
	if ( $blog === $parts[0] && 3 === count( $parts ) && 'category' === $parts[1] ) {
		$term = get_category_by_slug( $parts[2] );
		if ( $term ) {
			$q = new WP_Query( array( 'post_type' => 'post', 'post_status' => 'publish', 'paged' => $paged, 'posts_per_page' => 9, 'cat' => $term->term_id ) );
			if ( $paged > 1 && $paged > $q->max_num_pages ) {
				return ezl_not_found();
			}
			return array(
				'status' => 200,
				'type'   => 'blog',
				'data'   => array(
					'title'   => ezl_t( $term->name ),
					'intro'   => wp_strip_all_tags( $term->description ),
					'base'    => ezl_rel( get_category_link( $term ) ),
					'posts'   => array_map( 'ezl_post_card', $q->posts ),
					'found'   => (int) $q->found_posts,
					'page'    => $paged,
					'pages'   => (int) $q->max_num_pages,
					'sidebar' => ezl_blog_sidebar(),
					'active'  => $term->slug,
					'heads'   => ezl_heads( 'blog' ),
				),
				'seo'    => ezl_seo_from_meta( $y ? $y->for_term( $term->term_id ) : null, $term->name ),
			);
		}
	}

	// Single post: /blog/{slug}/.
	if ( $blog === $parts[0] && 2 === count( $parts ) ) {
		$p = get_page_by_path( $parts[1], OBJECT, 'post' );
		if ( $p && 'publish' === $p->post_status ) {
			return array(
				'status' => 200,
				'type'   => 'post',
				'data'   => ezl_post_full( $p ),
				'seo'    => ezl_seo_from_meta( $y ? $y->for_post( $p->ID ) : null, $p->post_title ),
			);
		}
	}

	// Pages (supports nested paths).
	$page = get_page_by_path( implode( '/', $parts ), OBJECT, 'page' );
	if ( $page && 'publish' === $page->post_status && (int) $page->ID !== (int) get_option( 'page_on_front' ) ) {
		// The page's template (Pages → Edit → Template) picks its layout and content fields.
		$kind = ezl_page_kind_of( $page->ID );
		$tpl  = ezl_kind_view( $kind );
		/** Lets add-on plugins give a page its own frontend template. */
		$tpl  = apply_filters( 'ezl_page_template', $tpl, $page );
		$id   = $page->ID;
		$data = array(
			'title'   => ezl_t( get_the_title( $page ) ),
			'excerpt' => has_excerpt( $page ) ? get_the_excerpt( $page ) : '',
			'content' => apply_filters( 'the_content', $page->post_content ),
			'image'   => ezl_img( $id, 'large' ),
			'heads'   => $kind ? ezl_heads( $kind, $id ) : (object) array(),
		);
		if ( 'home' === $tpl ) {
			$data = array_merge( ezl_home_data( $id ), $data );
		} elseif ( 'about' === $tpl ) {
			// Highlights, why points and journey steps are shared with the Home page.
			$data['stats'] = ezl_pairs( ezl_opt( 'stats' ) );
			$data['why']   = ezl_pairs( ezl_opt( 'why' ) );
			$data['about'] = array_merge( ezl_trust_data(), array(
				'image'    => ezl_pv( 'about_image', $id ) ? ezl_pv( 'about_image', $id ) : ezl_img( $id, 'large' ),
				'quote'    => ezl_pv( 'about_quote', $id ),
				'mission'  => ezl_pv( 'about_mission', $id ),
				'vision'   => ezl_pv( 'about_vision', $id ),
				'audience' => ezl_pairs( ezl_pv( 'about_audience', $id ) ),
				'values'   => ezl_pairs( ezl_pv( 'about_values', $id ) ),
				'journey'  => ezl_pairs( ezl_opt( 'journey' ) ),
				'courses'  => count( ezl_all_courses() ),
			) );
		} elseif ( 'corporate' === $tpl ) {
			$data['corporate'] = ezl_corporate_data( $id );
		} elseif ( 'courses' === $tpl ) {
			$data = array_merge( $data, ezl_courses_page_data( $id ) );
		} elseif ( 'legal' === $kind ) {
			$data['modified'] = ezl_pv( 'legal_updated', $id ) ? get_the_modified_date( 'c', $page ) : '';
			if ( ezl_pv( 'legal_toc', $id ) && function_exists( 'ezl_content_toc' ) ) {
				list( $data['content'], $data['toc'] ) = ezl_content_toc( $data['content'] );
			}
			$data['legal'] = true;
		}
		return array(
			'status' => 200,
			'type'   => $tpl,
			/** Lets add-on plugins add data for their page template. */
			'data'   => apply_filters( 'ezl_page_data', $data, $tpl, $page ),
			'seo'    => ezl_seo_from_meta( $y ? $y->for_post( $page->ID ) : null, $page->post_title ),
		);
	}

	return ezl_not_found();
}

/** Courses template data: the listing's text from the page ($id) plus every course. */
function ezl_courses_page_data( $id ) {
	$p = $id ? get_post( $id ) : null;
	return array(
		'title'      => $p ? ezl_t( get_the_title( $p ) ) : __( 'All Courses', 'ezywe-lms' ),
		'excerpt'    => $p && has_excerpt( $p ) ? get_the_excerpt( $p ) : '',
		'content'    => $p ? apply_filters( 'the_content', $p->post_content ) : '',
		'heads'      => ezl_heads( 'courses', $id ),
		'search'     => ezl_pv( 'courses_search', $id ),
		'courses'    => array_map( 'ezl_course_card', ezl_all_courses() ),
		'categories' => ezl_categories(),
	);
}

/** Home template data, read from the page that uses it ($id). */
function ezl_home_data( $id ) {
	$featured = array_filter( ezl_all_courses(), function ( $c ) {
		return ezl_get( $c->ID, 'featured' );
	} );
	if ( ! $featured ) {
		$featured = array_slice( ezl_all_courses(), 0, 6 );
	}
	$batches = array();
	foreach ( ezl_all_courses() as $c ) {
		foreach ( ezl_upcoming_batches( $c->ID ) as $b ) {
			if ( ! empty( $b['date'] ) ) {
				$batches[] = array_merge( $b, array( 'course' => ezl_t( get_the_title( $c ) ), 'path' => ezl_rel( get_permalink( $c ) ) ) );
			}
		}
	}
	usort( $batches, function ( $a, $b ) {
		return strcmp( $a['date'], $b['date'] );
	} );
	$posts = get_posts( array( 'numberposts' => 3 ) );
	return array_merge( ezl_trust_data(), array(
		'hero'     => array(
			'badge'  => ezl_pv( 'hero_badge', $id ),
			'title'  => ezl_pv( 'hero_title', $id ),
			'text'   => ezl_pv( 'hero_text', $id ),
			'image'  => ezl_pv( 'hero_image', $id ),
			'rotate' => array_values( array_filter( array_map( 'trim', explode( ',', ezl_pv( 'hero_rotate', $id ) ) ) ) ),
		),
		'stats'    => ezl_pairs( ezl_pv( 'stats', $id ) ),
		'why'      => ezl_pairs( ezl_pv( 'why', $id ) ),
		'journey'  => ezl_pairs( ezl_pv( 'journey', $id ) ),
		'faqs'     => ezl_pairs( ezl_pv( 'home_faqs', $id ) ),
		'heads'    => ezl_heads( 'home', $id ),
		'finderPoints' => ezl_lines( ezl_pv( 'home_finder_points', $id ) ),
		'ctaPoints'    => ezl_lines( ezl_pv( 'home_cta_points', $id ) ),
		'featured' => array_values( array_map( 'ezl_course_card', $featured ) ),
		'all'      => array_map( 'ezl_course_card', ezl_all_courses() ),
		'batches'  => array_slice( $batches, 0, 6 ),
		'posts'    => array_map( 'ezl_post_card', $posts ),
		'content'  => $id ? apply_filters( 'the_content', get_post_field( 'post_content', $id ) ) : '',
	) );
}

/** Corporate training page: Site Settings content + courses grouped by category. */
function ezl_corporate_data( $id = 0 ) {
	$programs = array();
	foreach ( ezl_categories() as $cat ) {
		$courses = get_posts( array(
			'post_type'   => 'course',
			'numberposts' => -1,
			'orderby'     => 'menu_order',
			'order'       => 'ASC',
			'tax_query'   => array( array( 'taxonomy' => 'course_category', 'field' => 'slug', 'terms' => $cat['slug'] ) ),
		) );
		$programs[] = array_merge( $cat, array(
			'courses' => array_map( function ( $c ) {
				return array( 'title' => ezl_t( get_the_title( $c ) ), 'path' => ezl_rel( get_permalink( $c ) ), 'duration' => ezl_get( $c->ID, 'duration' ), 'icon' => ezl_get( $c->ID, 'icon' ) );
			}, $courses ),
		) );
	}
	return array_merge( ezl_trust_data(), array(
		'image'      => ezl_pv( 'corp_image', $id ),
		'stats'      => ezl_pairs( ezl_pv( 'corp_stats', $id ) ),
		'benefits'   => ezl_pairs( ezl_pv( 'corp_benefits', $id ) ),
		'modes'      => ezl_pairs( ezl_pv( 'corp_modes', $id ) ),
		'process'    => ezl_pairs( ezl_pv( 'corp_process', $id ) ),
		'industries' => ezl_lines( ezl_pv( 'corp_industries', $id ) ),
		'faqs'       => ezl_pairs( ezl_pv( 'corp_faqs', $id ) ),
		'heroPoints' => ezl_lines( ezl_pv( 'corp_hero_points', $id ) ),
		'programs'   => $programs,
	) );
}

function ezl_not_found() {
	$y = ezl_yoast();
	return array(
		'status' => 404,
		'type'   => '404',
		'data'   => array( 'courses' => array_map( 'ezl_course_card', array_slice( ezl_all_courses(), 0, 3 ) ) ),
		'seo'    => array_merge( ezl_seo_from_meta( $y ? $y->for_404() : null, 'Page not found' ), array( 'robots' => 'noindex, follow' ) ),
	);
}
