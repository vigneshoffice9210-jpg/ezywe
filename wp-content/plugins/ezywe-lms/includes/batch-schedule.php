<?php
/**
 * Automatic batch schedule (Courses → Batch schedule).
 *
 * Every month is split into four weeks (days 1–7, 8–14, 15–21, 22–28). Each week is set to a
 * weekday batch, a weekend batch or no batch — by default weekday, weekend, weekday, weekend,
 * i.e. 2 weekday + 2 weekend batches a month. Start dates are worked out from today, so the
 * schedule rolls forward on its own and past batches drop off.
 *
 * Each course chooses (Batches tab): automatic, manual dates only, or automatic + manual dates,
 * and can override the timings.
 */
defined( 'ABSPATH' ) || exit;

const EZL_BATCH_AUTO   = 'Automatic (Courses → Batch schedule)';
const EZL_BATCH_MANUAL = 'Manual dates only';
const EZL_BATCH_BOTH   = 'Automatic + manual dates';

function ezl_batch_defaults() {
	return array(
		'enabled'      => 1,
		'weeks'        => array( 'weekday', 'weekend', 'weekday', 'weekend' ),
		'weekday_day'  => 1, // Monday.
		'weekend_day'  => 6, // Saturday.
		'weekday_time' => 'Mon – Fri · 7:00 PM – 9:00 PM',
		'weekend_time' => 'Sat & Sun · 10:00 AM – 1:00 PM',
		'weekday_mode' => 'Online & Classroom',
		'weekend_mode' => 'Online & Classroom',
		'show'         => 4,
		'close_days'   => 0,
		'skip'         => '',
	);
}

function ezl_batch_settings() {
	$s = wp_parse_args( (array) get_option( 'ezl_batches', array() ), ezl_batch_defaults() );
	$s['weeks'] = array_pad( array_slice( (array) $s['weeks'], 0, 4 ), 4, 'off' );
	return $s;
}

function ezl_batch_week_types() {
	return array(
		'weekday' => __( 'Weekday batch', 'ezywe-lms' ),
		'weekend' => __( 'Weekend batch', 'ezywe-lms' ),
		'off'     => __( 'No batch', 'ezywe-lms' ),
	);
}

function ezl_batch_days() {
	return array( 0 => 'Sunday', 1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday' );
}

/** "Weekend" when the timing text mentions the weekend, otherwise "weekday" (for manual rows). */
function ezl_batch_type_of( $timing ) {
	return preg_match( '/weekend|\bsat|\bsun/i', (string) $timing ) ? 'weekend' : 'weekday';
}

/**
 * Generated batches from today on: [ date, timing, mode, type, auto ].
 *
 * @param int   $post_id Course (0 = site defaults only).
 * @param array $s       Settings (defaults to the saved ones; the admin preview passes its own).
 */
function ezl_auto_batches( $post_id = 0, $s = null ) {
	$s = $s ? $s : ezl_batch_settings();
	if ( empty( $s['enabled'] ) || ! in_array( 'weekday', $s['weeks'], true ) && ! in_array( 'weekend', $s['weeks'], true ) ) {
		return array();
	}
	$time = array(
		'weekday' => ( $post_id ? ezl_get( $post_id, 'batch_weekday_time' ) : '' ) ?: $s['weekday_time'],
		'weekend' => ( $post_id ? ezl_get( $post_id, 'batch_weekend_time' ) : '' ) ?: $s['weekend_time'],
	);
	$skip  = array_flip( ezl_lines( $s['skip'] ) );
	$today = new DateTimeImmutable( 'today', wp_timezone() );
	$from  = $today->modify( '+' . max( 0, (int) $s['close_days'] ) . ' days' )->format( 'Y-m-d' );
	$month = $today->modify( 'first day of this month' );
	$want  = max( 1, min( 12, (int) $s['show'] ) );
	$out   = array();

	for ( $m = 0; $m < 12 && count( $out ) < $want; $m++ ) {
		$first = $month->modify( "+$m months" );
		foreach ( $s['weeks'] as $i => $type ) {
			if ( 'weekday' !== $type && 'weekend' !== $type ) {
				continue;
			}
			// First chosen start day on or after the first day of this week of the month.
			$start = $first->modify( '+' . ( $i * 7 ) . ' days' );
			$dow   = (int) ( 'weekend' === $type ? $s['weekend_day'] : $s['weekday_day'] );
			$date  = $start->modify( '+' . ( ( $dow - (int) $start->format( 'w' ) + 7 ) % 7 ) . ' days' )->format( 'Y-m-d' );
			if ( $date < $from || isset( $skip[ $date ] ) ) {
				continue;
			}
			$out[] = array(
				'date'   => $date,
				'timing' => $time[ $type ],
				'mode'   => $s[ $type . '_mode' ],
				'type'   => $type,
				'auto'   => true,
			);
			if ( count( $out ) >= $want ) {
				break 2;
			}
		}
	}
	return $out;
}

/* ---------- Admin page: Courses → Batch schedule ---------- */

add_action( 'admin_menu', function () {
	add_submenu_page( 'edit.php?post_type=course', __( 'Batch schedule', 'ezywe-lms' ), __( 'Batch schedule', 'ezywe-lms' ), 'manage_options', 'ezl-batches', 'ezl_batches_page' );
} );

add_action( 'admin_init', function () {
	register_setting( 'ezl_batches', 'ezl_batches', array(
		'type'              => 'array',
		'sanitize_callback' => function ( $in ) {
			$d     = ezl_batch_defaults();
			$types = array_keys( ezl_batch_week_types() );
			$weeks = array();
			for ( $i = 0; $i < 4; $i++ ) {
				$w       = $in['weeks'][ $i ] ?? 'off';
				$weeks[] = in_array( $w, $types, true ) ? $w : 'off';
			}
			$skip = array_filter( ezl_lines( $in['skip'] ?? '' ), function ( $l ) {
				return (bool) preg_match( '/^\d{4}-\d{2}-\d{2}$/', $l );
			} );
			$wd = (int) ( $in['weekday_day'] ?? 1 );
			$we = (int) ( $in['weekend_day'] ?? 6 );
			return array(
				'enabled'      => empty( $in['enabled'] ) ? 0 : 1,
				'weeks'        => $weeks,
				'weekday_day'  => $wd >= 1 && $wd <= 5 ? $wd : $d['weekday_day'],
				'weekend_day'  => in_array( $we, array( 0, 6 ), true ) ? $we : $d['weekend_day'],
				'weekday_time' => sanitize_text_field( $in['weekday_time'] ?? '' ),
				'weekend_time' => sanitize_text_field( $in['weekend_time'] ?? '' ),
				'weekday_mode' => sanitize_text_field( $in['weekday_mode'] ?? '' ),
				'weekend_mode' => sanitize_text_field( $in['weekend_mode'] ?? '' ),
				'show'         => max( 1, min( 12, (int) ( $in['show'] ?? 4 ) ) ),
				'close_days'   => max( 0, min( 30, (int) ( $in['close_days'] ?? 0 ) ) ),
				'skip'         => implode( "\n", $skip ),
			);
		},
	) );
} );

function ezl_batches_page() {
	$s     = ezl_batch_settings();
	$types = ezl_batch_week_types();
	$days  = ezl_batch_days();
	$n     = 'ezl_batches';
	$weeks = array( __( 'Week 1 (days 1–7)', 'ezywe-lms' ), __( 'Week 2 (days 8–14)', 'ezywe-lms' ), __( 'Week 3 (days 15–21)', 'ezywe-lms' ), __( 'Week 4 (days 22–28)', 'ezywe-lms' ) );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Batch schedule', 'ezywe-lms' ); ?></h1>
		<p><?php esc_html_e( 'Batch dates are created automatically every month from this pattern and roll forward on their own — no need to add dates by hand. Each course can use this schedule, its own manual dates, or both (Edit course → Batches tab).', 'ezywe-lms' ); ?></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'ezl_batches' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Automatic batches', 'ezywe-lms' ); ?></th>
					<td><label><input type="checkbox" name="<?php echo esc_attr( $n ); ?>[enabled]" value="1" <?php checked( ! empty( $s['enabled'] ) ); ?>> <?php esc_html_e( 'Create batch dates automatically every month', 'ezywe-lms' ); ?></label></td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Monthly pattern', 'ezywe-lms' ); ?></th>
					<td>
						<?php foreach ( $weeks as $i => $label ) : ?>
							<p>
								<label style="display:inline-block;min-width:170px" for="ezl-week-<?php echo (int) $i; ?>"><?php echo esc_html( $label ); ?></label>
								<select id="ezl-week-<?php echo (int) $i; ?>" name="<?php echo esc_attr( $n ); ?>[weeks][<?php echo (int) $i; ?>]">
									<?php foreach ( $types as $k => $t ) : ?>
										<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $s['weeks'][ $i ], $k ); ?>><?php echo esc_html( $t ); ?></option>
									<?php endforeach; ?>
								</select>
							</p>
						<?php endforeach; ?>
						<p class="description"><?php esc_html_e( 'Default: weekday, weekend, weekday, weekend = 2 weekday and 2 weekend batches every month.', 'ezywe-lms' ); ?></p>
					</td>
				</tr>
				<?php
				foreach ( array(
					'weekday' => array( __( 'Weekday batches', 'ezywe-lms' ), array( 1, 2, 3, 4, 5 ) ),
					'weekend' => array( __( 'Weekend batches', 'ezywe-lms' ), array( 6, 0 ) ),
				) as $type => $cfg ) :
					?>
					<tr>
						<th scope="row"><?php echo esc_html( $cfg[0] ); ?></th>
						<td>
							<p>
								<label style="display:inline-block;min-width:170px"><?php esc_html_e( 'Starts on', 'ezywe-lms' ); ?></label>
								<select name="<?php echo esc_attr( $n . '[' . $type . '_day]' ); ?>">
									<?php foreach ( $cfg[1] as $d ) : ?>
										<option value="<?php echo (int) $d; ?>" <?php selected( (int) $s[ $type . '_day' ], $d ); ?>><?php echo esc_html( $days[ $d ] ); ?></option>
									<?php endforeach; ?>
								</select>
							</p>
							<p>
								<label style="display:inline-block;min-width:170px"><?php esc_html_e( 'Timing', 'ezywe-lms' ); ?></label>
								<input class="regular-text" type="text" name="<?php echo esc_attr( $n . '[' . $type . '_time]' ); ?>" value="<?php echo esc_attr( $s[ $type . '_time' ] ); ?>">
							</p>
							<p>
								<label style="display:inline-block;min-width:170px"><?php esc_html_e( 'Mode', 'ezywe-lms' ); ?></label>
								<input class="regular-text" type="text" name="<?php echo esc_attr( $n . '[' . $type . '_mode]' ); ?>" value="<?php echo esc_attr( $s[ $type . '_mode' ] ); ?>">
							</p>
						</td>
					</tr>
				<?php endforeach; ?>
				<tr>
					<th scope="row"><label for="ezl-batch-show"><?php esc_html_e( 'Batches to show', 'ezywe-lms' ); ?></label></th>
					<td><input id="ezl-batch-show" type="number" min="1" max="12" name="<?php echo esc_attr( $n ); ?>[show]" value="<?php echo (int) $s['show']; ?>" style="width:80px"> <span class="description"><?php esc_html_e( 'How many upcoming automatic batches each course page lists.', 'ezywe-lms' ); ?></span></td>
				</tr>
				<tr>
					<th scope="row"><label for="ezl-batch-close"><?php esc_html_e( 'Close enrolment', 'ezywe-lms' ); ?></label></th>
					<td><input id="ezl-batch-close" type="number" min="0" max="30" name="<?php echo esc_attr( $n ); ?>[close_days]" value="<?php echo (int) $s['close_days']; ?>" style="width:80px"> <span class="description"><?php esc_html_e( 'days before the start date (0 = show the batch until the day it starts).', 'ezywe-lms' ); ?></span></td>
				</tr>
				<tr>
					<th scope="row"><label for="ezl-batch-skip"><?php esc_html_e( 'Skip dates (holidays)', 'ezywe-lms' ); ?></label></th>
					<td><textarea id="ezl-batch-skip" name="<?php echo esc_attr( $n ); ?>[skip]" rows="4" cols="30" placeholder="2027-01-26"><?php echo esc_textarea( $s['skip'] ); ?></textarea><p class="description"><?php esc_html_e( 'One date per line (YYYY-MM-DD). A batch that would start on one of these dates is not shown.', 'ezywe-lms' ); ?></p></td>
				</tr>
			</table>
			<?php submit_button( __( 'Save schedule', 'ezywe-lms' ) ); ?>
		</form>

		<h2><?php esc_html_e( 'Next batches (preview)', 'ezywe-lms' ); ?></h2>
		<?php $preview = ezl_auto_batches( 0, array_merge( $s, array( 'show' => 8 ) ) ); ?>
		<?php if ( $preview ) : ?>
			<table class="widefat striped" style="max-width:720px">
				<thead><tr><th><?php esc_html_e( 'Starts', 'ezywe-lms' ); ?></th><th><?php esc_html_e( 'Type', 'ezywe-lms' ); ?></th><th><?php esc_html_e( 'Timing', 'ezywe-lms' ); ?></th><th><?php esc_html_e( 'Mode', 'ezywe-lms' ); ?></th></tr></thead>
				<tbody>
					<?php foreach ( $preview as $b ) : ?>
						<tr>
							<td><?php echo esc_html( wp_date( 'D, j M Y', strtotime( $b['date'] . ' 12:00' ) ) ); ?></td>
							<td><?php echo esc_html( 'weekend' === $b['type'] ? __( 'Weekend', 'ezywe-lms' ) : __( 'Weekday', 'ezywe-lms' ) ); ?></td>
							<td><?php echo esc_html( $b['timing'] ); ?></td>
							<td><?php echo esc_html( $b['mode'] ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php else : ?>
			<p><?php esc_html_e( 'Automatic batches are off — courses show only their manual dates.', 'ezywe-lms' ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}
