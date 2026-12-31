<?php
/**
 * Sun Cargo > Contact details: one screen for the phone numbers, addresses, email and WhatsApp number.
 * Changing a detail here changes it everywhere on the website.
 */
defined( 'ABSPATH' ) || exit;

function suncargo_detail_fields() {
	return array(
		'General' => array(
			'whatsapp' => array( 'WhatsApp number', 'tel', '94742 80777', 'Used by every WhatsApp button. +91 is added by itself.' ),
			'email'    => array( 'Email address', 'email', 'suncargopb2026@gmail.com', 'Shown on the website. Contact form messages are sent here too.' ),
			'services' => array( 'Services in the contact form', 'textarea', "Logistics\nTransport\nHome Shifting\nOther", 'One on each line.' ),
			'ship'     => array( 'Ship picture', 'image', '', 'Optional. Use a picture with a transparent background, ship pointing down. Leave empty for the original ship.' ),
		),
		'Chennai office' => array(
			'chennai_name'    => array( 'Name', 'text', 'Chennai', '' ),
			'chennai_address' => array( 'Address', 'textarea', 'No.341 Sivagami Transport, S.N. Chetty Street, Opp IOC and BP Petrol Pump, Near Kasimedu Graveyard, Tondiarpet, Chennai - 600081', '' ),
			'chennai_phone1'  => array( 'Phone 1', 'tel', '98402 33238', 'Also shown under Why Us.' ),
			'chennai_phone2'  => array( 'Phone 2', 'tel', '98405 30215', '' ),
			'chennai_map'     => array( 'Google Maps link', 'url', 'https://www.google.com/maps/search/?api=1&query=S.N.+Chetty+Street+Tondiarpet+Chennai+600081', '' ),
		),
		'Andaman office' => array(
			'andaman_name'    => array( 'Name', 'text', 'Andaman', '' ),
			'andaman_address' => array( 'Address', 'textarea', 'Prem Nagar Junction, Sri Vijaya Puram - 744102', '' ),
			'andaman_phone1'  => array( 'Phone 1', 'tel', '94742 80777', 'Also shown under Why Us.' ),
			'andaman_phone2'  => array( 'Phone 2', 'tel', '99320 80666', '' ),
			'andaman_map'     => array( 'Google Maps link', 'url', 'https://www.google.com/maps/search/?api=1&query=Prem+Nagar+Junction+Port+Blair+744102', '' ),
		),
	);
}

function suncargo_detail( $key ) {
	static $defaults = null;
	if ( null === $defaults ) {
		$defaults = array();
		foreach ( suncargo_detail_fields() as $fields ) {
			foreach ( $fields as $id => $field ) {
				$defaults[ $id ] = $field[2];
			}
		}
	}
	$saved = get_option( 'suncargo_details', array() );
	return isset( $saved[ $key ] ) ? $saved[ $key ] : ( isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

/** 94742 80777 becomes 919474280777. */
function suncargo_full_number( $phone ) {
	$digits = ltrim( preg_replace( '/\D/', '', $phone ), '0' );
	return 10 === strlen( $digits ) ? '91' . $digits : $digits;
}

/** How a number is shown: 98402 33238 becomes +91 98402 33238. */
function suncargo_phone_text( $phone ) {
	return 10 === strlen( ltrim( preg_replace( '/\D/', '', $phone ), '0' ) ) ? '+91 ' . ltrim( trim( $phone ), '0' ) : $phone;
}

function suncargo_tel_url( $phone ) {
	return 'tel:+' . suncargo_full_number( $phone );
}

function suncargo_whatsapp_url( $text = 'Hi, I want to know about your services.' ) {
	return 'https://wa.me/' . suncargo_full_number( suncargo_detail( 'whatsapp' ) ) . '?text=' . rawurlencode( $text );
}

function suncargo_form_services() {
	return array_values( array_filter( array_map( 'trim', explode( "\n", suncargo_detail( 'services' ) ) ) ) );
}

function suncargo_clean_details( $input ) {
	$input = is_array( $input ) ? $input : array();
	$clean = array();
	foreach ( suncargo_detail_fields() as $fields ) {
		foreach ( $fields as $id => $field ) {
			$value = isset( $input[ $id ] ) ? trim( (string) $input[ $id ] ) : '';
			switch ( $field[1] ) {
				case 'email':
					$email = sanitize_email( $value );
					if ( ! is_email( $email ) ) {
						add_settings_error( 'suncargo_details', $id, 'The email address was not correct, so the old one was kept.' );
						$email = suncargo_detail( $id );
					}
					$clean[ $id ] = $email;
					break;
				case 'tel':
					$phone = trim( preg_replace( '/[^\d+ ]/', '', $value ) );
					if ( '' !== $phone && strlen( preg_replace( '/\D/', '', $phone ) ) < 8 ) {
						add_settings_error( 'suncargo_details', $id, sprintf( 'The number for "%s" was too short, so the old one was kept.', $field[0] ) );
						$phone = suncargo_detail( $id );
					}
					$clean[ $id ] = $phone;
					break;
				case 'url':
				case 'image':
					$clean[ $id ] = esc_url_raw( $value );
					break;
				case 'textarea':
					$clean[ $id ] = sanitize_textarea_field( $value );
					break;
				default:
					$clean[ $id ] = sanitize_text_field( $value );
			}
		}
	}
	return $clean;
}

add_action( 'admin_init', function () {
	register_setting( 'suncargo_details', 'suncargo_details', array( 'type' => 'array', 'sanitize_callback' => 'suncargo_clean_details' ) );
} );
add_filter( 'option_page_capability_suncargo_details', function () {
	return 'edit_pages';
} );

add_action( 'admin_menu', function () {
	add_menu_page( 'Contact details', 'Sun Cargo', 'edit_pages', 'suncargo', 'suncargo_details_screen', 'dashicons-location', 3 );
	add_submenu_page( 'suncargo', 'Contact details', 'Contact details', 'edit_pages', 'suncargo', 'suncargo_details_screen' );
} );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( 'toplevel_page_suncargo' === $hook ) {
		wp_enqueue_media();
		wp_enqueue_script( 'suncargo-details', get_theme_file_uri( 'assets/js/details.js' ), array( 'jquery' ), suncargo_asset_version( 'assets/js/details.js' ), true );
	}
} );

function suncargo_details_screen() {
	?>
	<div class="wrap">
		<h1>Contact details</h1>
		<p>Change a detail here and it changes everywhere on the website. To change other text or photos, open <a href="<?php echo esc_url( (string) get_edit_post_link( (int) get_option( 'page_on_front' ) ) ); ?>">the Home page</a>.</p>
		<?php settings_errors(); ?>
		<form method="post" action="options.php">
			<?php settings_fields( 'suncargo_details' ); ?>
			<?php foreach ( suncargo_detail_fields() as $title => $fields ) : ?>
				<h2><?php echo esc_html( $title ); ?></h2>
				<table class="form-table" role="presentation">
				<?php
				foreach ( $fields as $id => $field ) :
					list( $label, $type, , $help ) = $field;
					$name  = "suncargo_details[$id]";
					$value = suncargo_detail( $id );
					?>
					<tr>
						<th scope="row"><label for="sc-<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label></th>
						<td>
						<?php if ( 'textarea' === $type ) : ?>
							<textarea class="large-text" rows="4" id="sc-<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>"><?php echo esc_textarea( $value ); ?></textarea>
						<?php else : ?>
							<input class="regular-text" type="<?php echo esc_attr( 'image' === $type ? 'url' : $type ); ?>" id="sc-<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>">
							<?php if ( 'image' === $type ) : ?>
								<button type="button" class="button" data-sc-pick="sc-<?php echo esc_attr( $id ); ?>">Choose picture</button>
							<?php endif; ?>
						<?php endif; ?>
						<?php if ( $help ) : ?>
							<p class="description"><?php echo esc_html( $help ); ?></p>
						<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
				</table>
			<?php endforeach; ?>
			<?php submit_button( 'Save details' ); ?>
		</form>
	</div>
	<?php
}
