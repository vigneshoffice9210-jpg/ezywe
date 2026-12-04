<?php
/**
 * Server-rendered, crawlable HTML for each route. React replaces it on load;
 * search engines and no-JS visitors get real headings, text and links.
 */
defined( 'ABSPATH' ) || exit;

function ezt_link( $path, $text ) {
	return '<a href="' . esc_url( home_url( $path ) ) . '">' . esc_html( $text ) . '</a>';
}

function ezt_course_list( $courses ) {
	if ( ! $courses ) {
		return '';
	}
	$h = '<ul class="ssr-list">';
	foreach ( $courses as $c ) {
		$h .= '<li><h3>' . ezt_link( $c['path'], $c['title'] ) . '</h3><p>' . esc_html( $c['excerpt'] ) . '</p></li>';
	}
	return $h . '</ul>';
}

function ezt_fallback( $res, $site ) {
	$d    = $res['data'] ?? array();
	$type = $res['type'] ?? 'page';

	echo '<div class="ssr"><header class="ssr-header"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html( $site['brand'] ?? get_bloginfo( 'name' ) ) . '</a><nav aria-label="Primary">';
	foreach ( (array) ( $site['nav'] ?? array() ) as $n ) {
		echo $n['external'] ?? false ? '<a href="' . esc_url( $n['path'] ) . '">' . esc_html( $n['title'] ) . '</a> ' : ezt_link( $n['path'], $n['title'] ) . ' '; // phpcs:ignore
	}
	echo '</nav></header><main>';

	switch ( $type ) {
		case 'home':
			echo '<h1>' . esc_html( str_replace( '*', '', $d['hero']['title'] ?? '' ) ) . '</h1><p>' . esc_html( $d['hero']['text'] ?? '' ) . '</p>';
			echo '<h2>Courses</h2>' . ezt_course_list( $d['all'] ?? array() ); // phpcs:ignore
			if ( ! empty( $d['why'] ) ) {
				echo '<h2>Why choose us</h2><ul>';
				foreach ( $d['why'] as $w ) {
					echo '<li><strong>' . esc_html( $w[0] ) . '</strong> — ' . esc_html( $w[1] ) . '</li>';
				}
				echo '</ul>';
			}
			if ( ! empty( $d['faqs'] ) ) {
				echo '<h2>Frequently asked questions</h2>';
				foreach ( $d['faqs'] as $f ) {
					echo '<h3>' . esc_html( $f[0] ) . '</h3><p>' . esc_html( $f[1] ) . '</p>';
				}
			}
			break;

		case 'courses':
			echo '<h1>All Courses</h1>' . ezt_course_list( $d['courses'] ?? array() ); // phpcs:ignore
			break;

		case 'category':
			echo '<h1>' . esc_html( $d['term']['name'] ) . ' Courses</h1><p>' . esc_html( $d['term']['description'] ) . '</p>' . ezt_course_list( $d['courses'] ?? array() ); // phpcs:ignore
			break;

		case 'course':
			echo '<nav aria-label="Breadcrumb">' . ezt_link( '/', 'Home' ) . ' / ' . ezt_link( '/courses/', 'Courses' ) . ' / ' . esc_html( $d['title'] ) . '</nav>'; // phpcs:ignore
			echo '<h1>' . esc_html( $d['title'] ) . '</h1><p>' . esc_html( $d['tagline'] ) . '</p>';
			echo '<p>Duration: ' . esc_html( $d['duration'] ) . ' · Mode: ' . esc_html( $d['mode'] ) . ' · Level: ' . esc_html( $d['level'] ) . '</p>';
			echo wp_kses_post( $d['content'] );
			if ( $d['highlights'] ) {
				echo '<h2>Course highlights</h2><ul><li>' . implode( '</li><li>', array_map( 'esc_html', $d['highlights'] ) ) . '</li></ul>';
			}
			if ( ! empty( $d['learn'] ) ) {
				echo '<h2>What you’ll learn</h2>';
				foreach ( $d['learn'] as $l ) {
					echo '<h3>' . esc_html( $l['title'] ) . '</h3><p>' . esc_html( $l['description'] ) . '</p>';
				}
			}
			if ( ! empty( $d['batches'] ) ) {
				echo '<h2>Upcoming batches</h2><ul>';
				foreach ( $d['batches'] as $b ) {
					echo '<li>' . esc_html( trim( ( $b['date'] ?? '' ) . ' · ' . ( $b['timing'] ?? '' ) . ' · ' . ( $b['mode'] ?? '' ), ' ·' ) ) . '</li>';
				}
				echo '</ul>';
			}
			if ( ! empty( $d['audience'] ) ) {
				echo '<h2>Who can join</h2><ul><li>' . implode( '</li><li>', array_map( 'esc_html', $d['audience'] ) ) . '</li></ul>';
			}
			if ( ! empty( $d['included'] ) ) {
				echo '<h2>What’s included</h2>';
				foreach ( $d['included'] as $f ) {
					echo '<h3>' . esc_html( $f['title'] ) . '</h3><ul><li>' . implode( '</li><li>', array_map( 'esc_html', (array) ( $f['points'] ?? array() ) ) ) . '</li></ul>';
				}
			}
			if ( $d['modules'] ) {
				echo '<h2>' . esc_html( $d['title'] ) . ' Syllabus</h2>';
				foreach ( $d['modules'] as $m ) {
					echo '<h3>' . esc_html( $m['title'] ) . '</h3><ul><li>' . implode( '</li><li>', array_map( 'esc_html', (array) $m['topics'] ) ) . '</li></ul>';
				}
			}
			if ( $d['skills'] ) {
				echo '<h2>Tools &amp; skills</h2><p>' . esc_html( implode( ', ', $d['skills'] ) ) . '</p>';
			}
			if ( $d['projects'] ) {
				echo '<h2>Projects</h2>';
				foreach ( $d['projects'] as $p ) {
					echo '<h3>' . esc_html( $p['title'] ) . '</h3><p>' . esc_html( $p['description'] ) . '</p>';
				}
			}
			if ( $d['careers'] ) {
				echo '<h2>Career opportunities</h2><ul><li>' . implode( '</li><li>', array_map( 'esc_html', $d['careers'] ) ) . '</li></ul>';
			}
			if ( ! empty( $d['salaries'] ) ) {
				echo '<h2>Salary ranges</h2><table><tr><th>Job role</th><th>Typical salary</th></tr>';
				foreach ( $d['salaries'] as $s ) {
					echo '<tr><td>' . esc_html( $s['role'] ) . '</td><td>' . esc_html( $s['salary'] ) . '</td></tr>';
				}
				echo '</table>';
			}
			if ( ! empty( $d['certification'] ) ) {
				echo '<h2>Certification</h2><p>' . esc_html( $d['certification'] ) . '</p>';
			}
			if ( $d['faqs'] ) {
				echo '<h2>FAQs</h2>';
				foreach ( $d['faqs'] as $f ) {
					echo '<h3>' . esc_html( $f['q'] ) . '</h3><p>' . esc_html( $f['a'] ) . '</p>';
				}
			}
			echo '<h2>Related courses</h2>' . ezt_course_list( $d['related'] ); // phpcs:ignore
			break;

		case 'blog':
			echo '<h1>' . esc_html( $d['title'] ) . '</h1><ul>';
			foreach ( $d['posts'] as $p ) {
				echo '<li><h2>' . ezt_link( $p['path'], $p['title'] ) . '</h2><p>' . esc_html( $p['excerpt'] ) . '</p></li>'; // phpcs:ignore
			}
			echo '</ul>';
			break;

		case 'post':
			echo '<article><h1>' . esc_html( $d['title'] ) . '</h1><p>By ' . esc_html( $d['author']['name'] ?? '' ) . ' · Updated <time datetime="' . esc_attr( $d['modified'] ?? $d['date'] ) . '">' . esc_html( mysql2date( get_option( 'date_format' ), $d['modified'] ?? $d['date'] ) ) . '</time></p>';
			if ( ! empty( $d['takeaways'] ) ) {
				echo '<h2>Key takeaways</h2><ul>';
				foreach ( $d['takeaways'] as $t ) {
					echo '<li>' . esc_html( $t ) . '</li>';
				}
				echo '</ul>';
			}
			echo wp_kses_post( $d['content'] );
			if ( ! empty( $d['course'] ) ) {
				echo '<p>Recommended course: ' . ezt_link( $d['course']['path'], $d['course']['title'] ) . '</p>'; // phpcs:ignore
			}
			if ( ! empty( $d['faqs'] ) ) {
				echo '<h2>Frequently asked questions</h2>';
				foreach ( $d['faqs'] as $f ) {
					echo '<h3>' . esc_html( $f[0] ) . '</h3><p>' . esc_html( $f[1] ) . '</p>';
				}
			}
			foreach ( (array) ( $d['related'] ?? array() ) as $r ) {
				echo '<p>' . ezt_link( $r['path'], $r['title'] ) . '</p>'; // phpcs:ignore
			}
			echo '</article>';
			break;

		case 'corporate':
			$c = (array) ( $d['corporate'] ?? array() );
			echo '<h1>' . esc_html( $d['title'] ?? '' ) . '</h1><p>' . esc_html( $d['excerpt'] ?? '' ) . '</p>' . wp_kses_post( $d['content'] ?? '' );
			$sections = array( 'benefits' => 'Why companies train with us', 'modes' => 'Delivery formats', 'process' => 'How it works' );
			foreach ( $sections as $key => $heading ) {
				if ( ! empty( $c[ $key ] ) ) {
					echo '<h2>' . esc_html( $heading ) . '</h2><ul>';
					foreach ( $c[ $key ] as $row ) {
						echo '<li><strong>' . esc_html( $row[0] ) . '</strong> — ' . esc_html( $row[1] ?? '' ) . '</li>';
					}
					echo '</ul>';
				}
			}
			if ( ! empty( $c['programs'] ) ) {
				echo '<h2>Training programmes</h2>';
				foreach ( $c['programs'] as $p ) {
					echo '<h3>' . ezt_link( $p['path'], $p['name'] ) . '</h3><ul>'; // phpcs:ignore
					foreach ( (array) ( $p['courses'] ?? array() ) as $co ) {
						echo '<li>' . ezt_link( $co['path'], $co['title'] ) . '</li>'; // phpcs:ignore
					}
					echo '</ul>';
				}
			}
			if ( ! empty( $c['industries'] ) ) {
				echo '<h2>Teams we train</h2><p>' . esc_html( implode( ' · ', $c['industries'] ) ) . '</p>';
			}
			if ( ! empty( $c['faqs'] ) ) {
				echo '<h2>Frequently asked questions</h2>';
				foreach ( $c['faqs'] as $f ) {
					echo '<h3>' . esc_html( $f[0] ) . '</h3><p>' . esc_html( $f[1] ) . '</p>';
				}
			}
			break;

		case 'placements':
			echo '<h1>' . esc_html( $d['title'] ?? '' ) . '</h1><p>' . esc_html( $d['excerpt'] ?? '' ) . '</p>';
			if ( empty( $d['students'] ) ) {
				echo '<p>Placement stories are coming soon. ' . ezt_link( '/courses/', 'Explore our courses' ) . '</p>'; // phpcs:ignore
			} else {
				echo '<ul class="ssr-list">';
				foreach ( $d['students'] as $s ) {
					$line = trim( ( $s['role'] ?? '' ) . ( ! empty( $s['company'] ) ? ' at ' . $s['company'] : '' ) );
					echo '<li><h2>' . esc_html( $s['name'] ) . '</h2>';
					echo $line ? '<p>' . esc_html( $line ) . '</p>' : '';
					echo ! empty( $s['course']['path'] ) ? '<p>Course: ' . ezt_link( $s['course']['path'], $s['course']['title'] ) . '</p>' : ''; // phpcs:ignore
					echo ! empty( $s['quote'] ) ? '<blockquote>' . esc_html( $s['quote'] ) . '</blockquote>' : '';
					echo '</li>';
				}
				echo '</ul>';
			}
			break;

		case '404':
			echo '<h1>Page not found</h1><p>' . ezt_link( '/courses/', 'Browse all courses' ) . '</p>'; // phpcs:ignore
			break;

		default:
			echo '<h1>' . esc_html( $d['title'] ?? '' ) . '</h1>' . wp_kses_post( $d['content'] ?? '' );
	}

	echo '</main><footer class="ssr-footer"><nav aria-label="Courses">';
	foreach ( (array) ( $site['courses'] ?? array() ) as $c ) {
		echo ezt_link( $c['path'], $c['title'] ) . ' '; // phpcs:ignore
	}
	echo '</nav></footer></div>';
}
