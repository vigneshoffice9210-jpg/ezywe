<?php
/**
 * Blog article extras, edited in the post editor ("Article extras" box):
 *  - Related course (promoted inside the article and in the sidebar)
 *  - Key takeaways (summary box at the top)
 *  - FAQs (accordion at the end + FAQPage schema)
 *  - Show table of contents (on by default)
 * Plus an author "Job title" on the user profile for the author box.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'add_meta_boxes_post', function () {
	add_meta_box( 'ezl_post_extras', __( 'Article extras', 'ezywe-lms' ), 'ezl_render_post_box', 'post', 'normal', 'high' );
} );

function ezl_post_meta( $post_id, $key ) {
	return get_post_meta( $post_id, '_ezl_post_' . $key, true );
}

function ezl_render_post_box( $post ) {
	wp_nonce_field( 'ezl_post_save', 'ezl_post_nonce' );
	$course  = (int) ezl_post_meta( $post->ID, 'course' );
	$toc_off = '1' === ezl_post_meta( $post->ID, 'toc_off' );
	?>
	<table class="form-table" role="presentation">
		<tr>
			<th scope="row"><label for="ezl_post_course"><?php esc_html_e( 'Related course', 'ezywe-lms' ); ?></label></th>
			<td>
				<select id="ezl_post_course" name="ezl_post[course]">
					<option value="0"><?php esc_html_e( '— None —', 'ezywe-lms' ); ?></option>
					<?php foreach ( ezl_all_courses() as $c ) : ?>
						<option value="<?php echo (int) $c->ID; ?>" <?php selected( $course, $c->ID ); ?>><?php echo esc_html( get_the_title( $c ) ); ?></option>
					<?php endforeach; ?>
				</select>
				<p class="description"><?php esc_html_e( 'Shown as a course card inside the article, in the sidebar and with its upcoming batch.', 'ezywe-lms' ); ?></p>
			</td>
		</tr>
		<tr>
			<th scope="row"><label for="ezl_post_takeaways"><?php esc_html_e( 'Key takeaways', 'ezywe-lms' ); ?></label></th>
			<td>
				<textarea id="ezl_post_takeaways" name="ezl_post[takeaways]" rows="4" class="large-text"><?php echo esc_textarea( ezl_post_meta( $post->ID, 'takeaways' ) ); ?></textarea>
				<p class="description"><?php esc_html_e( 'One point per line. Shown in a summary box at the top of the article. Leave empty to hide.', 'ezywe-lms' ); ?></p>
			</td>
		</tr>
		<tr>
			<th scope="row"><label for="ezl_post_faqs"><?php esc_html_e( 'FAQs', 'ezywe-lms' ); ?></label></th>
			<td>
				<textarea id="ezl_post_faqs" name="ezl_post[faqs]" rows="6" class="large-text"><?php echo esc_textarea( ezl_post_meta( $post->ID, 'faqs' ) ); ?></textarea>
				<p class="description"><?php esc_html_e( 'One per line: Question | Answer. Shown as an accordion and added to Google FAQ structured data.', 'ezywe-lms' ); ?></p>
			</td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e( 'Table of contents', 'ezywe-lms' ); ?></th>
			<td><label><input type="checkbox" name="ezl_post[toc_off]" value="1" <?php checked( $toc_off ); ?>> <?php esc_html_e( 'Hide the table of contents (built automatically from H2/H3 headings)', 'ezywe-lms' ); ?></label></td>
		</tr>
	</table>
	<?php
}

add_action( 'save_post_post', function ( $post_id ) {
	if ( ! isset( $_POST['ezl_post_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['ezl_post_nonce'] ), 'ezl_post_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$in = isset( $_POST['ezl_post'] ) ? wp_unslash( (array) $_POST['ezl_post'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	update_post_meta( $post_id, '_ezl_post_course', absint( $in['course'] ?? 0 ) );
	update_post_meta( $post_id, '_ezl_post_takeaways', sanitize_textarea_field( $in['takeaways'] ?? '' ) );
	update_post_meta( $post_id, '_ezl_post_faqs', sanitize_textarea_field( $in['faqs'] ?? '' ) );
	update_post_meta( $post_id, '_ezl_post_toc_off', empty( $in['toc_off'] ) ? '0' : '1' );
} );

/* Author job title on the user profile. */
function ezl_profile_field( $user ) {
	?>
	<h2><?php esc_html_e( 'EzyWe author box', 'ezywe-lms' ); ?></h2>
	<table class="form-table" role="presentation">
		<tr>
			<th><label for="ezl_job_title"><?php esc_html_e( 'Job title', 'ezywe-lms' ); ?></label></th>
			<td>
				<input type="text" name="ezl_job_title" id="ezl_job_title" class="regular-text" value="<?php echo esc_attr( get_user_meta( $user->ID, 'ezl_job_title', true ) ); ?>">
				<p class="description"><?php esc_html_e( 'Shown under your name on blog articles. The author bio comes from "Biographical Info" above; the photo from your Gravatar.', 'ezywe-lms' ); ?></p>
			</td>
		</tr>
	</table>
	<?php
}
add_action( 'show_user_profile', 'ezl_profile_field' );
add_action( 'edit_user_profile', 'ezl_profile_field' );
function ezl_profile_save( $user_id ) {
	if ( current_user_can( 'edit_user', $user_id ) && isset( $_POST['ezl_job_title'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- core profile nonce already verified.
		update_user_meta( $user_id, 'ezl_job_title', sanitize_text_field( wp_unslash( $_POST['ezl_job_title'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification
	}
}
add_action( 'personal_options_update', 'ezl_profile_save' );
add_action( 'edit_user_profile_update', 'ezl_profile_save' );

/**
 * Give every H2/H3 in the content an id and return [ html, toc ].
 */
function ezl_content_toc( $html ) {
	$toc  = array();
	$used = array();
	$html = preg_replace_callback( '#<h([23])([^>]*)>(.*?)</h\1>#is', function ( $m ) use ( &$toc, &$used ) {
		$text = trim( wp_strip_all_tags( $m[3] ) );
		if ( '' === $text ) {
			return $m[0];
		}
		if ( preg_match( '/\sid=["\']([^"\']+)["\']/', $m[2], $idm ) ) {
			$id    = $idm[1];
			$attrs = $m[2];
		} else {
			$base = sanitize_title( $text );
			$base = $base ? $base : 'section';
			$id   = $base;
			$n    = 2;
			while ( isset( $used[ $id ] ) ) {
				$id = $base . '-' . $n++;
			}
			$attrs = $m[2] . ' id="' . esc_attr( $id ) . '"';
		}
		$used[ $id ] = true;
		$toc[]       = array( 'id' => $id, 'text' => html_entity_decode( $text, ENT_QUOTES ), 'level' => (int) $m[1] );
		return '<h' . $m[1] . $attrs . '>' . $m[3] . '</h' . $m[1] . '>';
	}, $html );
	return array( $html, $toc );
}

/** All the data a single article page needs. */
function ezl_post_full( $p ) {
	$card              = ezl_post_card( $p );
	list( $html, $toc ) = ezl_content_toc( apply_filters( 'the_content', $p->post_content ) );
	$author            = (int) $p->post_author;

	// Related: same category first, then latest.
	$cat_ids = wp_get_post_categories( $p->ID );
	$rel     = $cat_ids ? get_posts( array( 'numberposts' => 3, 'exclude' => array( $p->ID ), 'category__in' => $cat_ids ) ) : array();
	if ( count( $rel ) < 3 ) {
		$rel = array_merge( $rel, get_posts( array( 'numberposts' => 3 - count( $rel ), 'exclude' => array_merge( array( $p->ID ), wp_list_pluck( $rel, 'ID' ) ) ) ) );
	}

	$GLOBALS['post'] = $p; // get_adjacent_post() reads the global post
	$prev   = get_adjacent_post( false, '', true );
	$next   = get_adjacent_post( false, '', false );
	$course = (int) ezl_post_meta( $p->ID, 'course' );
	$course = $course && 'publish' === get_post_status( $course ) ? ezl_course_card( $course ) : null;
	if ( $course ) {
		$course['batches'] = array_slice( ezl_upcoming_batches( $course['id'] ), 0, 3 );
	}

	return array_merge( $card, array(
		'content'    => $html,
		'toc'        => '1' === ezl_post_meta( $p->ID, 'toc_off' ) ? array() : $toc,
		'modified'   => get_the_modified_date( 'c', $p ),
		'image'      => ezl_img( $p->ID, 'large' ),
		'categories' => array_map( function ( $t ) {
			return array( 'name' => ezl_t( $t->name ), 'path' => ezl_rel( get_category_link( $t ) ) );
		}, get_the_category( $p->ID ) ),
		'tags'       => array_map( function ( $t ) {
			return ezl_t( $t->name );
		}, is_array( get_the_tags( $p->ID ) ) ? get_the_tags( $p->ID ) : array() ),
		'author'     => array(
			'name'   => get_the_author_meta( 'display_name', $author ),
			'role'   => get_user_meta( $author, 'ezl_job_title', true ),
			'bio'    => get_the_author_meta( 'description', $author ),
			'avatar' => get_option( 'show_avatars' ) ? get_avatar_url( $author, array( 'size' => 160, 'default' => '404' ) ) : '', // 404 when no Gravatar: the frontend falls back to initials
			'posts'  => (int) count_user_posts( $author, 'post', true ),
		),
		'takeaways'  => ezl_lines( ezl_post_meta( $p->ID, 'takeaways' ) ),
		'faqs'       => ezl_pairs( ezl_post_meta( $p->ID, 'faqs' ) ),
		'course'     => $course,
		'prev'       => $prev ? array( 'title' => ezl_t( get_the_title( $prev ) ), 'path' => ezl_rel( get_permalink( $prev ) ) ) : null,
		'next'       => $next ? array( 'title' => ezl_t( get_the_title( $next ) ), 'path' => ezl_rel( get_permalink( $next ) ) ) : null,
		'related'    => array_map( 'ezl_post_card', $rel ),
		'sidebar'    => ezl_blog_sidebar(),
	) );
}

/** Blog categories with counts + latest posts + popular courses (blog sidebar). */
function ezl_blog_sidebar() {
	$cats = get_categories( array( 'hide_empty' => true ) );
	return array(
		'total'      => (int) wp_count_posts( 'post' )->publish,
		'categories' => array_map( function ( $t ) {
			return array( 'name' => ezl_t( $t->name ), 'slug' => $t->slug, 'count' => (int) $t->count, 'path' => ezl_rel( get_category_link( $t ) ) );
		}, $cats ),
		'latest'     => array_map( function ( $p ) {
			return array( 'title' => ezl_t( get_the_title( $p ) ), 'path' => ezl_rel( get_permalink( $p ) ), 'date' => get_the_modified_date( 'c', $p ), 'image' => ezl_img( $p->ID, 'thumbnail' ), 'category' => ( get_the_category( $p->ID )[0]->name ?? '' ) );
		}, get_posts( array( 'numberposts' => 4 ) ) ),
		'courses'    => array_map( function ( $c ) {
			return array( 'title' => ezl_t( get_the_title( $c ) ), 'path' => ezl_rel( get_permalink( $c ) ), 'icon' => ezl_get( $c->ID, 'icon' ), 'duration' => ezl_get( $c->ID, 'duration' ), 'slug' => $c->post_name );
		}, array_slice( array_values( array_filter( ezl_all_courses(), function ( $c ) {
			return ezl_get( $c->ID, 'featured' );
		} ) ) ?: ezl_all_courses(), 0, 5 ) ),
	);
}

/* FAQPage schema for articles with FAQs. */
add_filter( 'wpseo_schema_graph', function ( $graph, $context ) {
	$ind = $context->indexable ?? null;
	if ( $ind && 'post' === $ind->object_type && 'post' === $ind->object_sub_type ) {
		$faqs = ezl_pairs( ezl_post_meta( (int) $ind->object_id, 'faqs' ) );
		if ( $faqs ) {
			$graph[] = ezl_faq_schema( get_permalink( (int) $ind->object_id ), $faqs );
		}
	}
	return $graph;
}, 11, 2 );
