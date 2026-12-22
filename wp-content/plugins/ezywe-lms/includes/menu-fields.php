<?php
/**
 * Menu options — Appearance → Menus, open any menu item:
 *
 *  Dropdown style (top-level items of the Header menu)
 *    • Normal            sub-items show as a simple dropdown (none = plain link)
 *    • Course mega menu  course categories + their courses, built automatically
 *    • Custom mega menu  sub-items are column headings; their sub-items are the links
 *  Course categories   (course mega menu) which categories to show — none ticked = all
 *  Icon / Description / Badge   shown in mega menus and dropdowns
 *
 * Stored as menu item meta "_ezl_menu" and read by ezl_menu() for the React header.
 */
defined( 'ABSPATH' ) || exit;

/** Icons available on the site (frontend/src/components/Icon.jsx). */
function ezl_menu_icons() {
	return array( '', 'book', 'code', 'python', 'java', 'layers', 'brain', 'chart', 'database', 'cloud', 'infinity', 'bug', 'megaphone', 'shield', 'palette', 'laptop', 'rocket', 'target', 'bot', 'spark', 'award', 'briefcase', 'building', 'badge', 'users', 'user', 'calendar', 'clock', 'video', 'star', 'quote', 'lock', 'mail', 'phone', 'pin', 'link', 'download', 'arrow', 'check' );
}

function ezl_menu_meta( $item_id ) {
	$m = get_post_meta( $item_id, '_ezl_menu', true );
	return wp_parse_args( is_array( $m ) ? $m : array(), array( 'mega' => '', 'cats' => array(), 'icon' => '', 'desc' => '', 'badge' => '' ) );
}

/* ---------- Fields in Appearance → Menus ---------- */

add_action( 'wp_nav_menu_item_custom_fields', function ( $item_id, $item, $depth ) {
	$m    = ezl_menu_meta( $item_id );
	$id   = 'ezl-menu-' . $item_id;
	$name = 'ezl_menu[' . $item_id . ']';
	wp_nonce_field( 'ezl_menu_save', 'ezl_menu_nonce', false );
	?>
	<div class="ezl-menu-box description-wide" style="margin:10px 0;padding:10px 12px;border:1px solid #dcdcde;border-radius:6px;background:#f6f7f7">
		<strong style="display:block;margin-bottom:6px">EzyWe menu options</strong>
		<?php if ( 0 === (int) $depth ) : ?>
			<p class="field-ezl-mega description description-wide">
				<label for="<?php echo esc_attr( $id ); ?>-mega">Dropdown style<br>
					<select id="<?php echo esc_attr( $id ); ?>-mega" name="<?php echo esc_attr( $name ); ?>[mega]" class="widefat ezl-mega-select">
						<option value="" <?php selected( $m['mega'], '' ); ?>>Normal — sub-items as a simple dropdown (no sub-items = plain link)</option>
						<option value="courses" <?php selected( $m['mega'], 'courses' ); ?>>Course mega menu — course categories and their courses (automatic)</option>
						<option value="custom" <?php selected( $m['mega'], 'custom' ); ?>>Custom mega menu — sub-items are column headings, their sub-items are links</option>
					</select>
				</label>
			</p>
			<div class="ezl-mega-cats" style="<?php echo 'courses' === $m['mega'] ? '' : 'display:none'; ?>">
				<p style="margin:6px 0 4px">Course categories to show <em>(none ticked = all, in their normal order)</em></p>
				<?php
				$terms = get_terms( array( 'taxonomy' => 'course_category', 'hide_empty' => false ) );
				foreach ( is_wp_error( $terms ) ? array() : $terms as $t ) :
					?>
					<label style="display:inline-block;margin:0 14px 4px 0"><input type="checkbox" name="<?php echo esc_attr( $name ); ?>[cats][]" value="<?php echo esc_attr( $t->slug ); ?>" <?php checked( in_array( $t->slug, (array) $m['cats'], true ) ); ?>> <?php echo esc_html( $t->name ); ?></label>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<p class="description description-thin">
			<label for="<?php echo esc_attr( $id ); ?>-icon">Icon<br>
				<select id="<?php echo esc_attr( $id ); ?>-icon" name="<?php echo esc_attr( $name ); ?>[icon]" class="widefat">
					<?php foreach ( ezl_menu_icons() as $ic ) : ?>
						<option value="<?php echo esc_attr( $ic ); ?>" <?php selected( $m['icon'], $ic ); ?>><?php echo esc_html( $ic ? $ic : '— none —' ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
		</p>
		<p class="description description-thin">
			<label for="<?php echo esc_attr( $id ); ?>-badge">Badge <em>(e.g. New, Popular)</em><br>
				<input type="text" id="<?php echo esc_attr( $id ); ?>-badge" class="widefat" name="<?php echo esc_attr( $name ); ?>[badge]" value="<?php echo esc_attr( $m['badge'] ); ?>" maxlength="16">
			</label>
		</p>
		<p class="description description-wide">
			<label for="<?php echo esc_attr( $id ); ?>-desc">Short description <em>(shown under the link in mega menus)</em><br>
				<input type="text" id="<?php echo esc_attr( $id ); ?>-desc" class="widefat" name="<?php echo esc_attr( $name ); ?>[desc]" value="<?php echo esc_attr( $m['desc'] ); ?>" maxlength="120">
			</label>
		</p>
	</div>
	<?php
}, 10, 3 );

// Show the category boxes only for the course mega menu.
add_action( 'admin_footer-nav-menus.php', function () {
	?>
	<script>
	jQuery( document ).on( 'change', '.ezl-mega-select', function () {
		jQuery( this ).closest( '.ezl-menu-box' ).find( '.ezl-mega-cats' ).toggle( this.value === 'courses' );
	} );
	</script>
	<?php
} );

add_action( 'wp_update_nav_menu_item', function ( $menu_id, $item_id ) {
	if ( ! isset( $_POST['ezl_menu_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['ezl_menu_nonce'] ), 'ezl_menu_save' ) || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$all = isset( $_POST['ezl_menu'] ) ? wp_unslash( (array) $_POST['ezl_menu'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	$in  = isset( $all[ $item_id ] ) ? (array) $all[ $item_id ] : array();
	$old = ezl_menu_meta( $item_id );
	$val = array(
		// Only top-level items show the style box; keep the saved style if it wasn't posted.
		'mega'  => isset( $in['mega'] ) ? ( in_array( $in['mega'], array( 'courses', 'custom' ), true ) ? $in['mega'] : '' ) : $old['mega'],
		'cats'  => isset( $in['mega'] ) ? array_values( array_map( 'sanitize_title', (array) ( $in['cats'] ?? array() ) ) ) : $old['cats'],
		'icon'  => in_array( $in['icon'] ?? '', ezl_menu_icons(), true ) ? $in['icon'] : '',
		'desc'  => sanitize_text_field( $in['desc'] ?? '' ),
		'badge' => sanitize_text_field( $in['badge'] ?? '' ),
	);
	update_post_meta( $item_id, '_ezl_menu', $val );
}, 10, 2 );

/* ---------- Menu data for the site ---------- */

/**
 * A menu as a tree: [ title, path, external, newTab, icon, desc, badge, mega, children[], courses[] ].
 * Course mega menus carry their category/course list in "courses".
 */
function ezl_menu( $location, $fallback ) {
	$locations = get_nav_menu_locations();
	$items     = empty( $locations[ $location ] ) ? array() : wp_get_nav_menu_items( $locations[ $location ] );
	if ( ! $items ) {
		return $fallback;
	}
	$nodes = array();
	foreach ( $items as $it ) {
		$m        = ezl_menu_meta( $it->ID );
		$url = trim( (string) $it->url );
		// "#" (or any URL ending in a bare "#") means a heading with no page of its own.
		$heading  = '' === $url || '#' === substr( $url, -1 );
		$external = ! $heading && 0 !== strpos( $url, home_url() );
		$node     = array(
			'id'       => (int) $it->ID,
			'title'    => ezl_t( $it->title ),
			'path'     => $heading ? '' : ( $external ? $url : ezl_rel( $url ) ),
			'external' => $external,
			'newTab'   => '_blank' === $it->target,
			'icon'     => $m['icon'],
			'desc'     => $m['desc'] ? $m['desc'] : ( $it->description ? wp_strip_all_tags( $it->description ) : '' ),
			'badge'    => $m['badge'],
			'mega'     => (int) $it->menu_item_parent ? '' : $m['mega'],
			'children' => array(),
		);
		if ( 'courses' === $node['mega'] ) {
			$node['courses'] = ezl_course_menu( $m['cats'] );
		}
		$nodes[ $it->ID ] = array( 'node' => $node, 'parent' => (int) $it->menu_item_parent );
	}
	// Build the tree (children keep the menu's order).
	$build = function ( $parent ) use ( &$build, $nodes ) {
		$out = array();
		foreach ( $nodes as $id => $n ) {
			if ( $n['parent'] === $parent ) {
				$node             = $n['node'];
				$node['children'] = $build( $id );
				$out[]            = $node;
			}
		}
		return $out;
	};
	return $build( 0 );
}

/**
 * One-time: the header's Courses item becomes a course mega menu, so the site keeps
 * the mega menu it already had when these options were introduced.
 */
add_action( 'init', function () {
	if ( get_option( 'ezl_menu_fields_v1' ) ) {
		return;
	}
	$locations = get_nav_menu_locations();
	foreach ( empty( $locations['primary'] ) ? array() : (array) wp_get_nav_menu_items( $locations['primary'] ) as $it ) {
		if ( ! (int) $it->menu_item_parent && preg_match( '#/courses/?$#', untrailingslashit( wp_parse_url( $it->url, PHP_URL_PATH ) ) . '/' ) ) {
			$m         = ezl_menu_meta( $it->ID );
			$m['mega'] = 'courses';
			update_post_meta( $it->ID, '_ezl_menu', $m );
		}
	}
	update_option( 'ezl_menu_fields_v1', 1, false );
}, 25 );
