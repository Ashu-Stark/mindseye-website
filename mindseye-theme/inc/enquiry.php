<?php
/**
 * Contact enquiry form: [mindseye_enquiry_form]
 *
 * - Every submission is saved as a private "Enquiry" post (wp-admin → Enquiries),
 *   so nothing is lost if email delivery fails.
 * - A notification is emailed to the site admin address (Settings → General).
 *   On real hosting, install an SMTP plugin so wp_mail() is actually delivered.
 * - Spam protection: nonce, honeypot field, minimum fill time, per-IP rate limit.
 *
 * This is deliberately small. If the business later wants CRM integrations or
 * conditional logic, replace it with a form plugin and remove this file.
 *
 * @package mindseye
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const MINDSEYE_ENQUIRY_TYPES = array(
	'Leadership Development',
	'Executive Coaching',
	'Communication & Interpersonal Skills',
	'Soft Skills for Workplace Success',
	'Multi-Skill Curated Learning Journeys',
	'Train the Trainer',
	'Off-site / team-building programme',
	'Something else',
);

const MINDSEYE_TEAM_SIZES = array( 'Under 25', '25–100', '100–500', '500+' );

/**
 * Private post type that stores enquiries.
 */
function mindseye_register_enquiry_cpt() {
	register_post_type(
		'me_enquiry',
		array(
			'labels'          => array(
				'name'          => __( 'Enquiries', 'mindseye' ),
				'singular_name' => __( 'Enquiry', 'mindseye' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_rest'    => false,
			'menu_icon'       => 'dashicons-email-alt',
			'menu_position'   => 26,
			'supports'        => array( 'title', 'editor' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'mindseye_register_enquiry_cpt' );

/**
 * Renders the form.
 */
function mindseye_enquiry_form_shortcode() {
	$status = isset( $_GET['enquiry'] ) ? sanitize_key( wp_unslash( $_GET['enquiry'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	ob_start();

	if ( 'sent' === $status ) {
		?>
		<div class="me-form-notice me-form-notice--ok" role="status">
			<strong>Thank you, we've received your message.</strong>
			Our team will get back to you shortly.
		</div>
		<?php
		return ob_get_clean();
	}

	$messages = array(
		'invalid' => 'Please fill in all required fields with a valid email address, and tick the consent box.',
		'expired' => 'Your session expired. Please submit the form again.',
		'wait'    => 'Please wait a minute before sending another message.',
		'failed'  => 'Something went wrong. Please try again, or email us directly.',
	);
	if ( isset( $messages[ $status ] ) ) {
		printf( '<div class="me-form-notice me-form-notice--error" role="alert">%s</div>', esc_html( $messages[ $status ] ) );
	}

	$privacy = get_privacy_policy_url();
	?>
	<form class="me-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
		<input type="hidden" name="action" value="mindseye_enquiry">
		<input type="hidden" name="me_ts" value="<?php echo esc_attr( time() ); ?>">
		<?php wp_nonce_field( 'mindseye_enquiry', 'me_nonce' ); ?>

		<div class="me-form-grid">
			<p class="me-field">
				<label for="me-name">Full name <span aria-hidden="true">*</span></label>
				<input id="me-name" name="me_name" type="text" autocomplete="name" required>
			</p>
			<p class="me-field">
				<label for="me-email">Work email <span aria-hidden="true">*</span></label>
				<input id="me-email" name="me_email" type="email" autocomplete="email" required>
			</p>
			<p class="me-field">
				<label for="me-phone">Phone</label>
				<input id="me-phone" name="me_phone" type="tel" autocomplete="tel" inputmode="tel">
			</p>
			<p class="me-field">
				<label for="me-org">Organization <span aria-hidden="true">*</span></label>
				<input id="me-org" name="me_org" type="text" autocomplete="organization" required>
			</p>
			<p class="me-field">
				<label for="me-role">Your role</label>
				<input id="me-role" name="me_role" type="text" autocomplete="organization-title">
			</p>
			<p class="me-field">
				<label for="me-size">Team size</label>
				<select id="me-size" name="me_size">
					<option value="">Select</option>
					<?php foreach ( MINDSEYE_TEAM_SIZES as $s ) : ?>
						<option><?php echo esc_html( $s ); ?></option>
					<?php endforeach; ?>
				</select>
			</p>
			<p class="me-field me-field--full">
				<label for="me-type">I'm interested in <span aria-hidden="true">*</span></label>
				<select id="me-type" name="me_type" required>
					<option value="">Select an area</option>
					<?php foreach ( MINDSEYE_ENQUIRY_TYPES as $t ) : ?>
						<option><?php echo esc_html( $t ); ?></option>
					<?php endforeach; ?>
				</select>
			</p>
			<p class="me-field me-field--full">
				<label for="me-msg">What would you like to achieve?</label>
				<textarea id="me-msg" name="me_message" rows="5" placeholder="Tell us about your team, the challenge, and any timelines."></textarea>
			</p>
			<p class="me-field me-hp" aria-hidden="true">
				<label for="me-website">Leave this empty</label>
				<input id="me-website" name="me_website" type="text" tabindex="-1" autocomplete="off">
			</p>
			<p class="me-field me-field--full me-consent">
				<input id="me-consent" name="me_consent" type="checkbox" value="1" required>
				<label for="me-consent">I agree that MindsEye may use these details to respond to my enquiry.<?php
				if ( $privacy ) {
					printf( ' <a href="%s">Privacy policy</a>.', esc_url( $privacy ) );
				}
				?> <span aria-hidden="true">*</span></label>
			</p>
		</div>
		<p class="me-form-actions">
			<button type="submit" class="wp-element-button">Send enquiry</button>
			<span class="me-form-hint">* Required</span>
		</p>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'mindseye_enquiry_form', 'mindseye_enquiry_form_shortcode' );

/**
 * Handles submissions (logged-in and logged-out).
 */
function mindseye_handle_enquiry() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/contact/' );
	$back = remove_query_arg( 'enquiry', $back );
	$go   = static function ( $status ) use ( $back ) {
		wp_safe_redirect( add_query_arg( 'enquiry', $status, $back ) . '#enquiry' );
		exit;
	};

	if ( ! isset( $_POST['me_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['me_nonce'] ) ), 'mindseye_enquiry' ) ) {
		$go( 'expired' );
	}

	// Bots: honeypot filled, or form submitted faster than a human could.
	$ts = isset( $_POST['me_ts'] ) ? absint( $_POST['me_ts'] ) : 0;
	if ( ! empty( $_POST['me_website'] ) || ( time() - $ts ) < 3 ) {
		$go( 'sent' ); // Pretend success; store nothing.
	}

	$ip_key = 'me_enq_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' );
	if ( get_transient( $ip_key ) ) {
		$go( 'wait' );
	}

	$f = array(
		'name'    => sanitize_text_field( wp_unslash( $_POST['me_name'] ?? '' ) ),
		'email'   => sanitize_email( wp_unslash( $_POST['me_email'] ?? '' ) ),
		'phone'   => sanitize_text_field( wp_unslash( $_POST['me_phone'] ?? '' ) ),
		'org'     => sanitize_text_field( wp_unslash( $_POST['me_org'] ?? '' ) ),
		'role'    => sanitize_text_field( wp_unslash( $_POST['me_role'] ?? '' ) ),
		'size'    => sanitize_text_field( wp_unslash( $_POST['me_size'] ?? '' ) ),
		'type'    => sanitize_text_field( wp_unslash( $_POST['me_type'] ?? '' ) ),
		'message' => sanitize_textarea_field( wp_unslash( $_POST['me_message'] ?? '' ) ),
	);

	$valid = $f['name'] && is_email( $f['email'] ) && $f['org']
		&& in_array( $f['type'], MINDSEYE_ENQUIRY_TYPES, true )
		&& ( '' === $f['size'] || in_array( $f['size'], MINDSEYE_TEAM_SIZES, true ) )
		&& ! empty( $_POST['me_consent'] );
	if ( ! $valid ) {
		$go( 'invalid' );
	}

	$body = sprintf(
		"Name: %s\nEmail: %s\nPhone: %s\nOrganization: %s\nRole: %s\nTeam size: %s\nInterested in: %s\n\nMessage:\n%s",
		$f['name'], $f['email'], $f['phone'], $f['org'], $f['role'], $f['size'], $f['type'], $f['message']
	);

	$post_id = wp_insert_post(
		array(
			'post_type'    => 'me_enquiry',
			'post_status'  => 'private',
			'post_title'   => sprintf( '%s — %s (%s)', $f['name'], $f['org'], $f['type'] ),
			'post_content' => $body,
		),
		true
	);
	if ( is_wp_error( $post_id ) ) {
		$go( 'failed' );
	}

	set_transient( $ip_key, 1, MINUTE_IN_SECONDS );

	wp_mail(
		get_option( 'admin_email' ),
		sprintf( '[MindsEye] New enquiry: %s, %s', $f['name'], $f['org'] ),
		$body,
		array( sprintf( 'Reply-To: %s <%s>', $f['name'], $f['email'] ) )
	);

	$go( 'sent' );
}
add_action( 'admin_post_nopriv_mindseye_enquiry', 'mindseye_handle_enquiry' );
add_action( 'admin_post_mindseye_enquiry', 'mindseye_handle_enquiry' );
