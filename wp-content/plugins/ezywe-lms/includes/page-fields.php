<?php
/**
 * Page content fields — edited on each page's own edit screen (Pages → Edit),
 * not in Site Settings. Values are stored as post meta "_ezl_pg_{key}" on that page.
 *
 * The templates and their fields live in the theme (templates/*.php, inc/template-fields/*.php);
 * this file stores and edits the values. Page templates are picked in Pages → Edit → Template;
 * the course template is shared by every course
 * (Courses → Course page template, stored in the "ezl_course_tpl" option).
 *
 * Field types: text, textarea, image, check, head (section heading: eyebrow, title, intro text).
 * Use {brand} in any heading to insert the brand name.
 */
defined( 'ABSPATH' ) || exit;

/**
 * Page templates, by kind. The theme declares them (inc/templates.php) through the
 * ezl_page_kinds filter: [ kind => [ label, template (theme file), view (React layout), page ] ].
 * 'page' says where a kind's content lives when no page has picked it yet:
 * 'front' / 'posts' (Settings → Reading) or a page slug.
 */
function ezl_page_kinds() {
	return (array) apply_filters( 'ezl_page_kinds', array() );
}

/** Frontend layout of a template kind ('page' = standard page layout). */
function ezl_kind_view( $kind ) {
	$kinds = ezl_page_kinds();
	return $kind && ! empty( $kinds[ $kind ]['view'] ) ? $kinds[ $kind ]['view'] : 'page';
}

/**
 * Fields of every template, by kind. The theme defines them (inc/template-fields/*.php)
 * through the ezl_page_schema filter; this plugin only stores and edits the values.
 */
function ezl_page_schema() {
	static $schema = null;
	if ( null === $schema ) {
		$schema = (array) apply_filters( 'ezl_page_schema', array() );
	}
	return $schema;
}

/** key => [kind, field] for every page field. */
function ezl_page_field_index() {
	static $idx = null;
	if ( null === $idx ) {
		$idx = array();
		foreach ( ezl_page_schema() as $kind => $groups ) {
			foreach ( $groups as $fields ) {
				foreach ( $fields as $k => $f ) {
					$idx[ $k ] = array( $kind, $f );
				}
			}
		}
	}
	return $idx;
}

/** Where a template's content lives by default: the front/posts page, or a page by slug. */
function ezl_page_kind_home_id( $kind ) {
	$kinds = ezl_page_kinds();
	if ( ! isset( $kinds[ $kind ] ) ) {
		return 0;
	}
	$where = $kinds[ $kind ]['page'];
	if ( 'front' === $where ) {
		return (int) get_option( 'page_on_front' );
	}
	if ( 'posts' === $where ) {
		return (int) get_option( 'page_for_posts' );
	}
	$p = get_page_by_path( $where, OBJECT, 'page' );
	return $p ? (int) $p->ID : 0;
}

/**
 * The main page of a template — used where other pages share its content
 * (the About page shows the Home page's highlights; every article shows the Blog call-to-action).
 */
function ezl_page_kind_id( $kind ) {
	static $cache = array();
	if ( isset( $cache[ $kind ] ) ) {
		return $cache[ $kind ];
	}
	$id    = ezl_page_kind_home_id( $kind );
	$kinds = ezl_page_kinds();
	if ( ( ! $id || ezl_page_kind_of( $id ) !== $kind ) && ! empty( $kinds[ $kind ]['template'] ) ) {
		$found = get_posts( array( 'post_type' => 'page', 'post_status' => 'publish', 'numberposts' => 1, 'orderby' => 'ID', 'order' => 'ASC', 'fields' => 'ids', 'meta_key' => '_wp_page_template', 'meta_value' => $kinds[ $kind ]['template'] ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		$id    = $found ? (int) $found[0] : $id;
	}
	return $cache[ $kind ] = (int) $id;
}

/** Which template a page uses ('' for a normal page). */
function ezl_page_kind_of( $post_id ) {
	$post_id = (int) $post_id;
	if ( ! $post_id ) {
		return '';
	}
	$tpl = get_post_meta( $post_id, '_wp_page_template', true );
	foreach ( ezl_page_kinds() as $kind => $k ) {
		if ( $k['template'] && $tpl === $k['template'] ) {
			return $kind;
		}
	}
	// The front page and posts page always use their template; other pages only when picked,
	// except pages saved before templates existed (no template set), which keep their old layout.
	foreach ( ezl_page_kinds() as $kind => $k ) {
		if ( in_array( $k['page'], array( 'front', 'posts' ), true ) || ( '' === $tpl && ! metadata_exists( 'post', $post_id, '_wp_page_template' ) ) ) {
			if ( ezl_page_kind_home_id( $kind ) === $post_id ) {
				return $kind;
			}
		}
	}
	return '';
}

/**
 * Read a template field. Page templates store values on the page ($page_id, or the template's
 * main page); the course template stores them in the "ezl_course_tpl" option.
 * Falls back to the old Site Settings value, then the default.
 */
function ezl_page_value( $key, $page_id = 0 ) {
	$idx = ezl_page_field_index();
	list( $kind, $f ) = $idx[ $key ];
	$legacy = (array) get_option( 'ezl_settings', array() );
	$v      = isset( $legacy[ $key ] ) ? $legacy[ $key ] : $f[2];
	if ( 'course' === $kind ) {
		$o = (array) get_option( 'ezl_course_tpl', array() );
		if ( array_key_exists( $key, $o ) ) {
			$v = $o[ $key ];
		}
	} else {
		$id = $page_id ? (int) $page_id : ezl_page_kind_id( $kind );
		if ( $id && metadata_exists( 'post', $id, '_ezl_pg_' . $key ) ) {
			$v = get_post_meta( $id, '_ezl_pg_' . $key, true );
		}
	}
	if ( 'head' === $f[0] ) {
		$v = array_pad( array_values( (array) $v ), 3, '' );
		if ( '' === trim( $v[1] ) ) {
			$v[1] = $f[2][1]; // A heading is never left blank.
		}
	}
	return $v;
}

/**
 * All section headings of a template: ['why' => ['eyebrow'=>, 'title'=>, 'text'=>], ...].
 * {brand} is replaced everywhere; pass more tokens (e.g. {course}) in $tokens.
 */
function ezl_heads( $kind, $page_id = 0, $tokens = array() ) {
	$tokens = array_merge( array( '{brand}' => ezl_opt( 'brand' ) ), $tokens );
	$out    = array();
	foreach ( ezl_page_field_index() as $k => $row ) {
		if ( $row[0] !== $kind || 'head' !== $row[1][0] ) {
			continue;
		}
		$v = array_map( function ( $s ) use ( $tokens ) {
			return strtr( (string) $s, $tokens );
		}, ezl_page_value( $k, $page_id ) );
		$out[ preg_replace( '/^h_[a-z]+_/', '', $k ) ] = array( 'eyebrow' => $v[0], 'title' => $v[1], 'text' => $v[2] );
	}
	return $out;
}

/** Shortcut for one field of a page: ezl_pv( 'about_mission', $page_id ). */
function ezl_pv( $key, $page_id = 0 ) {
	return ezl_page_value( $key, $page_id );
}

/* ---------- Shared form: renders and saves the fields of one template ---------- */

function ezl_fields_form( $kind, $page_id = 0 ) {
	$schema = ezl_page_schema();
	foreach ( $schema[ $kind ] as $group => $fields ) {
		echo '<h3 class="ezl-pg__group">' . esc_html( $group ) . '</h3><div class="ezl-pg__fields">';
		foreach ( $fields as $k => $f ) {
			$v    = ezl_page_value( $k, $page_id );
			$id   = 'ezl-pg-' . $k;
			$name = 'ezl_pg[' . $k . ']';
			echo '<div class="ezl-pg__row"><label for="' . esc_attr( $id ) . '">' . esc_html( $f[1] ) . '</label>';
			if ( 'head' === $f[0] ) {
				echo '<div class="ezl-pg__head">';
				echo '<input type="text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '[]" value="' . esc_attr( $v[0] ) . '" placeholder="' . esc_attr__( 'Small label above (eyebrow)', 'ezywe-lms' ) . '" aria-label="' . esc_attr__( 'Eyebrow', 'ezywe-lms' ) . '">';
				echo '<input type="text" class="ezl-pg__title" name="' . esc_attr( $name ) . '[]" value="' . esc_attr( $v[1] ) . '" placeholder="' . esc_attr__( 'Heading', 'ezywe-lms' ) . '" aria-label="' . esc_attr__( 'Heading', 'ezywe-lms' ) . '">';
				echo '<textarea rows="2" name="' . esc_attr( $name ) . '[]" placeholder="' . esc_attr__( 'Short text under the heading (optional)', 'ezywe-lms' ) . '" aria-label="' . esc_attr__( 'Text', 'ezywe-lms' ) . '">' . esc_textarea( $v[2] ) . '</textarea>';
				echo '</div>';
			} elseif ( 'image' === $f[0] ) {
				echo '<div class="ezl-image-field"><input type="url" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $v ) . '" placeholder="https://"> ';
				echo '<button type="button" class="button ezl-pick-image">' . esc_html__( 'Choose image', 'ezywe-lms' ) . '</button> ';
				echo '<button type="button" class="button-link ezl-clear-image">' . esc_html__( 'Remove', 'ezywe-lms' ) . '</button>';
				echo '<p><img src="' . esc_url( $v ) . '" alt="" style="max-width:280px;height:auto;border-radius:8px;' . ( $v ? '' : 'display:none' ) . '"></p></div>';
			} elseif ( 'check' === $f[0] ) {
				echo '<label><input type="hidden" name="' . esc_attr( $name ) . '" value=""><input type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="1"' . checked( (bool) $v, true, false ) . '> ' . esc_html__( 'Yes', 'ezywe-lms' ) . '</label>';
			} elseif ( 'textarea' === $f[0] ) {
				echo '<textarea id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" rows="' . ( substr_count( (string) $v, "\n" ) > 1 ? 6 : 3 ) . '">' . esc_textarea( $v ) . '</textarea>';
			} else {
				echo '<input type="text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $v ) . '">';
			}
			echo '</div>';
		}
		echo '</div>';
	}
	?>
	<style>
		.ezl-tpl .ezl-pg__group { margin: 22px 0 8px; padding-top: 14px; border-top: 1px solid #e2e4e7; font-size: 14px; }
		.ezl-tpl .ezl-pg__group:first-of-type { border-top: 0; padding-top: 0; }
		.ezl-tpl .ezl-pg__row { display: grid; grid-template-columns: 240px 1fr; gap: 14px; padding: 8px 0; align-items: start; }
		.ezl-tpl .ezl-pg__row > label { font-weight: 600; padding-top: 6px; }
		.ezl-tpl input[type=text], .ezl-tpl input[type=url], .ezl-tpl textarea { width: 100%; max-width: 860px; }
		.ezl-tpl .ezl-image-field input { width: 60%; }
		.ezl-tpl .ezl-pg__head { display: grid; gap: 6px; }
		.ezl-tpl .ezl-pg__title { font-weight: 600; }
		@media (max-width: 782px) { .ezl-tpl .ezl-pg__row { grid-template-columns: 1fr; gap: 6px; } }
	</style>
	<script>
	jQuery( function ( $ ) {
		$( '.ezl-tpl' ).off( '.ezl' ).on( 'click.ezl', '.ezl-pick-image', function () {
			var box = $( this ).closest( '.ezl-image-field' );
			var frame = wp.media( { title: 'Choose image', library: { type: 'image' }, multiple: false } );
			frame.on( 'select', function () {
				var a = frame.state().get( 'selection' ).first().toJSON();
				var url = ( a.sizes && a.sizes.large ) ? a.sizes.large.url : a.url;
				box.find( 'input' ).val( url );
				box.find( 'img' ).attr( 'src', url ).show();
			} );
			frame.open();
		} ).on( 'click.ezl', '.ezl-clear-image', function () {
			var box = $( this ).closest( '.ezl-image-field' );
			box.find( 'input' ).val( '' );
			box.find( 'img' ).hide();
		} );
	} );
	</script>
	<?php
}

/** Clean the posted values of one template. Only fields actually posted are returned. */
function ezl_fields_clean( $kind, $in ) {
	$out = array();
	foreach ( ezl_page_field_index() as $k => $row ) {
		if ( $row[0] !== $kind || ! array_key_exists( $k, $in ) ) {
			continue;
		}
		$type = $row[1][0];
		$v    = $in[ $k ];
		if ( 'head' === $type ) {
			$v = array_pad( array_values( (array) $v ), 3, '' );
			$v = array( sanitize_text_field( $v[0] ), sanitize_text_field( $v[1] ), sanitize_textarea_field( $v[2] ) );
		} elseif ( 'check' === $type ) {
			$v = $v ? '1' : '';
		} elseif ( 'image' === $type ) {
			$v = esc_url_raw( $v );
		} elseif ( 'textarea' === $type ) {
			$v = sanitize_textarea_field( $v );
		} else {
			$v = sanitize_text_field( $v );
		}
		$out[ $k ] = $v;
	}
	return $out;
}

/* ---------- Page edit screen ---------- */

add_action( 'add_meta_boxes_page', function ( $post ) {
	$kind  = ezl_page_kind_of( $post->ID );
	$kinds = ezl_page_kinds();
	if ( $kind ) {
		add_meta_box( 'ezl_page_content', $kinds[ $kind ]['label'], 'ezl_page_box', 'page', 'normal', 'high', array( 'kind' => $kind ) );
	} else {
		add_meta_box( 'ezl_page_content', __( 'EzyWe page template', 'ezywe-lms' ), function () {
			echo '<p>' . esc_html__( 'This page uses the standard layout: title, excerpt and the content above.', 'ezywe-lms' ) . '</p>';
			echo '<p>' . esc_html__( 'For a designed layout, choose an "EzyWe ·" template under Page → Template (in the sidebar), click Save, then reload this screen to see that template’s content fields.', 'ezywe-lms' ) . '</p>';
		}, 'page', 'normal', 'high' );
	}
} );

function ezl_page_box( $post, $box ) {
	wp_enqueue_media();
	$kind = $box['args']['kind'];
	wp_nonce_field( 'ezl_page_save', 'ezl_page_nonce' );
	echo '<div class="ezl-tpl">';
	echo '<p class="description">' . esc_html__( 'Everything below appears on this page of the website. Leave a list empty to hide that section. Use {brand} to insert your brand name. Changed the Template? Save, then reload this screen to see the new template’s fields.', 'ezywe-lms' ) . '</p>';
	ezl_fields_form( $kind, $post->ID );
	echo '</div>';
}

add_action( 'save_post_page', function ( $post_id ) {
	if ( ! isset( $_POST['ezl_page_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['ezl_page_nonce'] ), 'ezl_page_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_page', $post_id ) ) {
		return;
	}
	$kind = ezl_page_kind_of( $post_id );
	if ( ! $kind ) {
		return;
	}
	$in = isset( $_POST['ezl_pg'] ) ? wp_unslash( (array) $_POST['ezl_pg'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	foreach ( ezl_fields_clean( $kind, $in ) as $k => $v ) {
		update_post_meta( $post_id, '_ezl_pg_' . $k, $v );
	}
} );

/* ---------- Course page template (one shared template for every course) ---------- */

add_action( 'admin_menu', function () {
	add_submenu_page( 'edit.php?post_type=course', __( 'Course page template', 'ezywe-lms' ), __( 'Course page template', 'ezywe-lms' ), 'manage_options', 'ezl-course-template', function () {
		wp_enqueue_media();
		?>
		<div class="wrap ezl-tpl">
			<h1><?php esc_html_e( 'Course page template', 'ezywe-lms' ); ?></h1>
			<p><?php esc_html_e( 'Section headings and common content shared by every course page. Course-specific details (syllabus, fees, batches, tools, projects, FAQs…) are edited on each course. Use {course} for the course name and {brand} for your brand name.', 'ezywe-lms' ); ?></p>
			<?php if ( isset( $_GET['updated'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
				<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Course template saved.', 'ezywe-lms' ); ?></p></div>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="ezl_course_tpl">
				<?php wp_nonce_field( 'ezl_course_tpl' ); ?>
				<?php ezl_fields_form( 'course' ); ?>
				<?php submit_button( __( 'Save course template', 'ezywe-lms' ) ); ?>
			</form>
		</div>
		<?php
	} );
} );

add_action( 'admin_post_ezl_course_tpl', function () {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'ezl_course_tpl' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'ezywe-lms' ) );
	}
	$in = isset( $_POST['ezl_pg'] ) ? wp_unslash( (array) $_POST['ezl_pg'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	update_option( 'ezl_course_tpl', array_merge( (array) get_option( 'ezl_course_tpl', array() ), ezl_fields_clean( 'course', $in ) ), false );
	wp_safe_redirect( admin_url( 'edit.php?post_type=course&page=ezl-course-template&updated=1' ) );
	exit;
} );

/**
 * One-time moves, so nothing typed earlier is lost:
 * 1. page values saved in Site Settings → onto their pages;
 * 2. existing designed pages get their template set, so the Template dropdown shows it;
 * 3. course defaults saved in Site Settings → the course template.
 */
add_action( 'init', function () {
	$legacy = (array) get_option( 'ezl_settings', array() );
	if ( ! get_option( 'ezl_page_fields_moved' ) ) {
		foreach ( ezl_page_field_index() as $k => $row ) {
			$id = 'course' === $row[0] ? 0 : ezl_page_kind_home_id( $row[0] );
			if ( $id && isset( $legacy[ $k ] ) && ! metadata_exists( 'post', $id, '_ezl_pg_' . $k ) ) {
				update_post_meta( $id, '_ezl_pg_' . $k, $legacy[ $k ] );
			}
		}
		$about = ezl_page_kind_home_id( 'about' );
		if ( $about && ! empty( $legacy['about_story_title'] ) && ! metadata_exists( 'post', $about, '_ezl_pg_h_about_story' ) ) {
			update_post_meta( $about, '_ezl_pg_h_about_story', array( 'Our story', $legacy['about_story_title'], '' ) );
		}
		update_option( 'ezl_page_fields_moved', 1, false );
	}
	if ( ! get_option( 'ezl_page_templates_set' ) ) {
		foreach ( ezl_page_kinds() as $kind => $k ) {
			$id = $k['template'] ? ezl_page_kind_home_id( $kind ) : 0;
			$cur = $id ? get_post_meta( $id, '_wp_page_template', true ) : 'x';
			if ( $id && ( '' === $cur || 'default' === $cur ) ) {
				update_post_meta( $id, '_wp_page_template', $k['template'] );
			}
		}
		$course = array();
		foreach ( ezl_page_field_index() as $k => $row ) {
			if ( 'course' === $row[0] && isset( $legacy[ $k ] ) ) {
				$course[ $k ] = $legacy[ $k ];
			}
		}
		if ( $course && ! get_option( 'ezl_course_tpl' ) ) {
			update_option( 'ezl_course_tpl', $course, false );
		}
		update_option( 'ezl_page_templates_set', 1, false );
	}
}, 20 );
