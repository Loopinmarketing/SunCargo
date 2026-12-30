<?php
/**
 * Contact form: saves every message in WordPress (Enquiries) and emails it.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'sc_enquiry', array(
		'labels'          => array(
			'name'               => 'Enquiries',
			'singular_name'      => 'Enquiry',
			'edit_item'          => 'Enquiry',
			'search_items'       => 'Search enquiries',
			'not_found'          => 'No enquiries yet.',
			'not_found_in_trash' => 'No enquiries in the bin.',
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_rest'    => false,
		'menu_icon'       => 'dashicons-email-alt',
		'menu_position'   => 4,
		'supports'        => array( 'title' ),
		'capability_type' => 'page',
		'map_meta_cap'    => true,
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
	) );
} );

function suncargo_block_form() {
	$options = '';
	foreach ( suncargo_form_services() as $service ) {
		$options .= '<option>' . esc_html( $service ) . '</option>';
	}
	ob_start();
	?>
<div class="ask">
<form id="form" method="post" novalidate>
<div><label for="name">Name</label><input id="name" name="name" autocomplete="name" aria-describedby="e-name"><p class="err" id="e-name"></p></div>
<div><label for="phone">Mobile number</label><input id="phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" aria-describedby="e-phone"><p class="err" id="e-phone"></p></div>
<div><label for="email">Email <i>(optional)</i></label><input id="email" name="email" type="email" autocomplete="email" aria-describedby="e-email"><p class="err" id="e-email"></p></div>
<div><label for="service">Service</label><select id="service" name="service"><?php echo $options; // phpcs:ignore -- escaped above. ?></select></div>
<div class="wide"><label for="message">Message</label><textarea id="message" name="message" rows="4" maxlength="1000" aria-describedby="e-message" placeholder="Tell us how we can help"></textarea><p class="err" id="e-message"></p></div>
<div class="trap" aria-hidden="true"><label for="website">Leave this empty</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
<div class="wide"><button class="btn gold" type="submit">Send message</button><p class="err" id="e-form" role="alert"></p><p class="note">We use your details only to reply to you.</p></div>
</form>
<div class="done" id="done" tabindex="-1" hidden><h3>Thank you for your message.</h3><p>We received it and will contact you soon. Want a faster reply? Send the same details on WhatsApp.</p><div class="acts"><a class="btn wa" id="sendwa" href="<?php echo esc_url( suncargo_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php echo suncargo_icon( 'whatsapp' ); // phpcs:ignore ?>Continue on WhatsApp</a><button class="btn white" id="again" type="button">New message</button></div></div>
</div>
	<?php
	return ob_get_clean();
}

add_action( 'rest_api_init', function () {
	register_rest_route( 'suncargo/v1', '/enquiry', array(
		'methods'             => 'POST',
		'callback'            => 'suncargo_save_enquiry',
		'permission_callback' => '__return_true', // Visitors are not logged in. Checked and limited below.
	) );
} );

function suncargo_save_enquiry( WP_REST_Request $request ) {
	$get = function ( $key ) use ( $request ) {
		$value = $request->get_param( $key );
		return is_string( $value ) ? $value : '';
	};
	// Spam programs fill in the hidden field or send at once. They get a normal answer, but nothing is saved.
	if ( '' !== $get( 'website' ) || (int) $request->get_param( 'seconds' ) < 3 ) {
		return array( 'ok' => true );
	}

	$name    = mb_substr( sanitize_text_field( $get( 'name' ) ), 0, 100 );
	$phone   = preg_replace( '/^(?:91|0)(?=\d{10}$)/', '', preg_replace( '/\D/', '', $get( 'phone' ) ) );
	$email   = sanitize_email( $get( 'email' ) );
	$message = mb_substr( sanitize_textarea_field( $get( 'message' ) ), 0, 1000 );
	$service = sanitize_text_field( $get( 'service' ) );
	$service = in_array( $service, suncargo_form_services(), true ) ? $service : 'Other';

	if ( mb_strlen( $name ) < 2 || ! preg_match( '/^[6-9]\d{9}$/', $phone ) || '' === $message || ( '' !== trim( $get( 'email' ) ) && ! is_email( $email ) ) ) {
		return new WP_Error( 'suncargo_invalid', 'Please check your details and try again.', array( 'status' => 400 ) );
	}

	// At most 5 messages an hour from one visitor.
	$visitor = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key     = 'sc_limit_' . md5( $visitor . wp_salt() );
	$count   = (int) get_transient( $key );
	if ( $count >= 5 ) {
		return new WP_Error( 'suncargo_limit', 'You have sent several messages. Please call us or use WhatsApp.', array( 'status' => 429 ) );
	}
	set_transient( $key, $count + 1, HOUR_IN_SECONDS );

	$id = wp_insert_post( wp_slash( array(
		'post_type'    => 'sc_enquiry',
		'post_status'  => 'private',
		'post_title'   => "$name - $service",
		'post_content' => $message,
		'meta_input'   => array( '_sc_name' => $name, '_sc_phone' => $phone, '_sc_email' => $email, '_sc_service' => $service ),
	) ), true );
	if ( is_wp_error( $id ) ) {
		return new WP_Error( 'suncargo_failed', 'Your message could not be saved. Please call us or use WhatsApp.', array( 'status' => 500 ) );
	}

	$lines = array( "Name: $name", "Mobile: $phone", 'Email: ' . ( $email ? $email : 'not given' ), "Service: $service", '', $message );
	$sent  = wp_mail(
		suncargo_detail( 'email' ),
		"New website enquiry: $service - $name",
		implode( "\n", $lines ),
		$email ? array( "Reply-To: $email" ) : array()
	);
	update_post_meta( $id, '_sc_mailed', $sent ? 'yes' : 'no' );
	return array( 'ok' => true );
}

/* Enquiries list and details. */
add_filter( 'manage_sc_enquiry_posts_columns', function () {
	return array( 'cb' => '<input type="checkbox">', 'title' => 'Enquiry', 'sc_phone' => 'Mobile', 'sc_message' => 'Message', 'sc_mailed' => 'Email sent', 'date' => 'Date' );
} );
add_action( 'manage_sc_enquiry_posts_custom_column', function ( $column, $id ) {
	if ( 'sc_phone' === $column ) {
		$phone = get_post_meta( $id, '_sc_phone', true );
		printf( '<a href="%s">%s</a>', esc_url( suncargo_tel_url( $phone ) ), esc_html( $phone ) );
	} elseif ( 'sc_message' === $column ) {
		echo esc_html( wp_trim_words( get_post_field( 'post_content', $id ), 18 ) );
	} elseif ( 'sc_mailed' === $column ) {
		echo 'yes' === get_post_meta( $id, '_sc_mailed', true ) ? 'Yes' : '<strong>No</strong>';
	}
}, 10, 2 );
add_filter( 'display_post_states', function ( $states, $post ) {
	return 'sc_enquiry' === $post->post_type ? array() : $states;
}, 10, 2 );
add_filter( 'post_row_actions', function ( $actions, $post ) {
	if ( 'sc_enquiry' === $post->post_type ) {
		unset( $actions['inline hide-if-no-js'] );
	}
	return $actions;
}, 10, 2 );

add_action( 'add_meta_boxes_sc_enquiry', function () {
	add_meta_box( 'sc_enquiry', 'Details', function ( $post ) {
		$meta  = function ( $key ) use ( $post ) {
			return (string) get_post_meta( $post->ID, "_sc_$key", true );
		};
		$phone = $meta( 'phone' );
		$email = $meta( 'email' );
		echo '<table class="form-table">';
		printf( '<tr><th>Name</th><td>%s</td></tr>', esc_html( $meta( 'name' ) ) );
		printf( '<tr><th>Mobile</th><td><a href="%s">%s</a> &nbsp; <a href="%s" target="_blank" rel="noopener">WhatsApp</a></td></tr>', esc_url( suncargo_tel_url( $phone ) ), esc_html( $phone ), esc_url( 'https://wa.me/' . suncargo_full_number( $phone ) ) );
		printf( '<tr><th>Email</th><td>%s</td></tr>', $email ? '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>' : 'Not given' );
		printf( '<tr><th>Service</th><td>%s</td></tr>', esc_html( $meta( 'service' ) ) );
		printf( '<tr><th>Message</th><td>%s</td></tr>', nl2br( esc_html( $post->post_content ) ) );
		echo '</table>';
	}, null, 'normal', 'high' );
} );
