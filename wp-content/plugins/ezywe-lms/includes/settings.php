<?php
/**
 * Site Settings — everything on the frontend that is not a course, post or page.
 */
defined( 'ABSPATH' ) || exit;

function ezl_settings_schema() {
	return array(
		__( 'Brand & contact', 'ezywe-lms' ) => array(
			'brand'     => array( 'text', __( 'Brand name', 'ezywe-lms' ), 'EzyWe' ),
			'email'     => array( 'text', __( 'Email', 'ezywe-lms' ), 'info@ezywe.com' ),
			'phone'     => array( 'text', __( 'Phone', 'ezywe-lms' ), '' ),
			'whatsapp'  => array( 'text', __( 'WhatsApp (digits with country code, e.g. 919876543210)', 'ezywe-lms' ), '' ),
			'address'   => array( 'textarea', __( 'Address', 'ezywe-lms' ), '' ),
			'hours'     => array( 'text', __( 'Office hours', 'ezywe-lms' ), 'Mon – Sat, 9:00 AM – 8:00 PM' ),
			'currency'  => array( 'text', __( 'Currency code for fees (e.g. INR)', 'ezywe-lms' ), 'INR' ),
			'enquiry_to' => array( 'text', __( 'Send enquiry emails to (defaults to admin email)', 'ezywe-lms' ), '' ),
		),
		__( 'Social profiles', 'ezywe-lms' ) => array(
			'instagram' => array( 'text', 'Instagram URL', '' ),
			'linkedin'  => array( 'text', 'LinkedIn URL', '' ),
			'youtube'   => array( 'text', 'YouTube URL', '' ),
			'facebook'  => array( 'text', 'Facebook URL', '' ),
			'x'         => array( 'text', 'X (Twitter) URL', '' ),
		),
		__( 'Home page', 'ezywe-lms' ) => array(
			'hero_badge'    => array( 'text', __( 'Hero badge', 'ezywe-lms' ), 'New batches every month · Online & Classroom' ),
			'hero_title'    => array( 'text', __( 'Hero heading (H1). Wrap the highlighted words in *stars*', 'ezywe-lms' ), 'Learn the skills *AI-era companies* are hiring for' ),
			'hero_text'     => array( 'textarea', __( 'Hero text', 'ezywe-lms' ), 'Industry-ready IT courses for college students, freshers and career-switchers. Learn by building real projects with mentors, earn a certificate and get placement support.' ),
			'hero_image'    => array( 'image', __( 'Hero photo (optional — a real photo of your classroom or students works best; leave empty to show the built-in illustration)', 'ezywe-lms' ), '' ),
			'hero_rotate'   => array( 'text', __( 'Rotating words in the hero (comma separated)', 'ezywe-lms' ), 'Full Stack, Data Science, AI & ML, Cloud, DevOps' ),
			'stats'         => array( 'textarea', __( 'Highlights — one per line, "Value|Label"', 'ezywe-lms' ), "10+|Career-ready courses\n100%|Hands-on, project-based\n1:1|Mentor doubt support\n2|Learning modes: online & classroom" ),
			'why'           => array( 'textarea', __( 'Why choose us — one per line, "Title|Description"', 'ezywe-lms' ), "Learn by building|Every module ends with a hands-on lab, and every course with portfolio projects you can show recruiters.\nMentors from the industry|Learn from working professionals who review your code and guide your career choices.\nAI-assisted learning|Practise with AI coding assistants and learn to use them responsibly — the way modern teams work.\nPlacement support|Resume building, mock interviews, LinkedIn optimisation and interview referrals.\nFlexible batches|Weekday, weekend and fast-track batches — online or in the classroom.\nCertification|Earn a course-completion certificate that showcases your projects and skills." ),
			'journey'       => array( 'textarea', __( 'Learning journey steps — "Title|Description"', 'ezywe-lms' ), "Pick your path|Use the course finder or talk to a counsellor to choose the right track.\nLearn live|Interactive live sessions, recordings and guided labs.\nBuild projects|Ship real-world projects and grow your GitHub portfolio.\nGet certified|Clear assessments and earn your EzyWe certificate.\nGet hired|Mock interviews, resume reviews and placement assistance." ),
			'home_faqs'     => array( 'textarea', __( 'Home FAQs — one per line, "Question|Answer"', 'ezywe-lms' ), "Are these courses suitable for college students?|Yes. Our courses start from fundamentals and are designed for students and freshers, with weekend and evening batches that fit around college.\nDo I need a computer science background?|No. Many courses are open to any graduate. Each course page lists its prerequisites.\nAre classes online or in the classroom?|Both. You can choose live online classes or classroom training, and switch if your schedule changes.\nDo you provide placement support?|Yes. We help with resumes, mock interviews and job referrals. We do not promise guaranteed jobs — we prepare you to earn one.\nWill I get a certificate?|Yes. You receive a course-completion certificate after finishing the assessments and projects." ),
			'certification' => array( 'textarea', __( 'Default certification text (course pages)', 'ezywe-lms' ), 'After completing the modules, assessments and capstone project, you receive an EzyWe course-completion certificate. Your certificate lists the skills and projects you completed, so recruiters can see exactly what you can do.' ),
			'placement'     => array( 'textarea', __( 'Placement support points — one per line', 'ezywe-lms' ), "Resume & LinkedIn profile building\nMock technical and HR interviews\nPortfolio and GitHub review\nInterview referrals and job alerts\nSoft-skills and aptitude sessions" ),
			'footer_about'  => array( 'textarea', __( 'Footer about text', 'ezywe-lms' ), 'EzyWe is a career-focused tech training platform helping college students and professionals master in-demand skills through live classes, real projects and placement support.' ),
		),
		__( 'Trust & proof (each section shows on the site only when filled in — use real details only)', 'ezywe-lms' ) => array(
			'trust_points'  => array( 'textarea', __( 'Promises shown under the hero and on course pages — one per line', 'ezywe-lms' ), "Free demo class before you pay\nLive, instructor-led classes\nCourse-completion certificate\nPlacement assistance for every learner" ),
			'rating'        => array( 'text', __( 'Average review rating, e.g. 4.8 (leave empty to hide)', 'ezywe-lms' ), '' ),
			'rating_count'  => array( 'text', __( 'Number of reviews, e.g. 320', 'ezywe-lms' ), '' ),
			'rating_source' => array( 'text', __( 'Where the reviews are, e.g. Google', 'ezywe-lms' ), '' ),
			'rating_url'    => array( 'text', __( 'Link to the reviews page', 'ezywe-lms' ), '' ),
			'trainers'      => array( 'textarea', __( 'Trainers — one per line, "Name|Role & experience|Photo URL (optional)"', 'ezywe-lms' ), '' ),
			'testimonials'  => array( 'textarea', __( 'Student reviews — one per line, "Name|Course or company|Review text"', 'ezywe-lms' ), '' ),
			'partners'      => array( 'textarea', __( 'Companies where your learners work — one company name per line', 'ezywe-lms' ), '' ),
			'credentials'   => array( 'textarea', __( 'Registrations & credentials — one per line, e.g. "Registered under MSME (Udyam)"', 'ezywe-lms' ), '' ),
		),
	);
}

function ezl_settings_defaults() {
	$d = array();
	foreach ( ezl_settings_schema() as $fields ) {
		foreach ( $fields as $k => $f ) {
			$d[ $k ] = $f[2];
		}
	}
	return $d;
}

function ezl_opt( $key ) {
	static $opts = null;
	if ( null === $opts ) {
		$opts = wp_parse_args( (array) get_option( 'ezl_settings', array() ), ezl_settings_defaults() );
	}
	return $opts[ $key ] ?? '';
}

/** "A|B" lines → [[A,B],...] */
function ezl_pairs( $text ) {
	$out = array();
	foreach ( preg_split( '/\r\n|\r|\n/', (string) $text ) as $line ) {
		$p = array_map( 'trim', explode( '|', $line, 2 ) );
		if ( 2 === count( $p ) && '' !== $p[0] ) {
			$out[] = $p;
		}
	}
	return $out;
}
/** "A|B|C" lines → [[A,B,C],...] padded to $n columns. */
function ezl_rows( $text, $n ) {
	$out = array();
	foreach ( preg_split( '/\r\n|\r|\n/', (string) $text ) as $line ) {
		$p = array_map( 'trim', explode( '|', $line, $n ) );
		if ( '' !== $p[0] ) {
			$out[] = array_pad( $p, $n, '' );
		}
	}
	return $out;
}
function ezl_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ), 'strlen' ) );
}

add_action( 'admin_menu', function () {
	add_menu_page( __( 'EzyWe Settings', 'ezywe-lms' ), __( 'Site Settings', 'ezywe-lms' ), 'manage_options', 'ezl-settings', 'ezl_settings_page', 'dashicons-admin-settings', 3 );
} );

add_action( 'admin_init', function () {
	register_setting( 'ezl_settings', 'ezl_settings', array(
		'type'              => 'array',
		'sanitize_callback' => function ( $in ) {
			$out = array();
			foreach ( ezl_settings_schema() as $fields ) {
				foreach ( $fields as $k => $f ) {
					$v = isset( $in[ $k ] ) ? $in[ $k ] : '';
					if ( 'image' === $f[0] || in_array( $k, array( 'instagram', 'linkedin', 'youtube', 'facebook', 'x', 'rating_url' ), true ) ) {
						$out[ $k ] = esc_url_raw( $v );
					} elseif ( 'textarea' === $f[0] ) {
						$out[ $k ] = sanitize_textarea_field( $v );
					} else {
						$out[ $k ] = sanitize_text_field( $v );
					}
				}
			}
			return $out;
		},
	) );
} );

function ezl_settings_page() {
	wp_enqueue_media();
	?>
	<div class="wrap ezl-settings">
		<h1><?php esc_html_e( 'Site Settings', 'ezywe-lms' ); ?></h1>
		<p><?php esc_html_e( 'Text and contact details used across the website. Courses are edited under Courses; page SEO is edited in Yoast SEO.', 'ezywe-lms' ); ?></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'ezl_settings' ); ?>
			<?php foreach ( ezl_settings_schema() as $group => $fields ) : ?>
				<h2><?php echo esc_html( $group ); ?></h2>
				<table class="form-table" role="presentation">
					<?php foreach ( $fields as $k => $f ) : ?>
						<tr>
							<th scope="row"><label for="ezl-<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $f[1] ); ?></label></th>
							<td>
								<?php if ( 'image' === $f[0] ) : ?>
									<div class="ezl-image-field">
										<input class="regular-text" type="url" id="ezl-<?php echo esc_attr( $k ); ?>" name="ezl_settings[<?php echo esc_attr( $k ); ?>]" value="<?php echo esc_attr( ezl_opt( $k ) ); ?>" placeholder="https://">
										<button type="button" class="button ezl-pick-image"><?php esc_html_e( 'Choose image', 'ezywe-lms' ); ?></button>
										<button type="button" class="button-link ezl-clear-image"><?php esc_html_e( 'Remove', 'ezywe-lms' ); ?></button>
										<p><img src="<?php echo esc_url( ezl_opt( $k ) ); ?>" alt="" style="max-width:320px;height:auto;margin-top:8px;border-radius:8px;<?php echo ezl_opt( $k ) ? '' : 'display:none'; ?>"></p>
									</div>
								<?php elseif ( 'textarea' === $f[0] ) : ?>
									<textarea id="ezl-<?php echo esc_attr( $k ); ?>" name="ezl_settings[<?php echo esc_attr( $k ); ?>]" rows="<?php echo substr_count( ezl_opt( $k ), "\n" ) > 2 ? 7 : 3; ?>"><?php echo esc_textarea( ezl_opt( $k ) ); ?></textarea>
								<?php else : ?>
									<input class="regular-text" type="text" id="ezl-<?php echo esc_attr( $k ); ?>" name="ezl_settings[<?php echo esc_attr( $k ); ?>]" value="<?php echo esc_attr( ezl_opt( $k ) ); ?>">
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</table>
			<?php endforeach; ?>
			<?php submit_button( __( 'Save settings', 'ezywe-lms' ) ); ?>
		</form>
	</div>
	<script>
	jQuery( function ( $ ) {
		$( '.ezl-pick-image' ).on( 'click', function () {
			var box = $( this ).closest( '.ezl-image-field' );
			var frame = wp.media( { title: 'Choose image', library: { type: 'image' }, multiple: false } );
			frame.on( 'select', function () {
				var a = frame.state().get( 'selection' ).first().toJSON();
				var url = ( a.sizes && a.sizes.large ) ? a.sizes.large.url : a.url;
				box.find( 'input' ).val( url );
				box.find( 'img' ).attr( 'src', url ).show();
			} );
			frame.open();
		} );
		$( '.ezl-clear-image' ).on( 'click', function () {
			var box = $( this ).closest( '.ezl-image-field' );
			box.find( 'input' ).val( '' );
			box.find( 'img' ).hide();
		} );
	} );
	</script>
	<?php
}
