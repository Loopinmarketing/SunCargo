<?php
/**
 * Blocks that show the details saved in Sun Cargo > Contact details.
 */
defined( 'ABSPATH' ) || exit;

function suncargo_icon( $name ) {
	$paths = array(
		'whatsapp' => '<svg class="ico" viewBox="-1.5 -1.5 27 27" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>',
		'phone'    => '<svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M6.600 2.500 9.800 3l1.200 5-2.300 1.800a13 13 0 0 0 5.500 5.500L16 13l5 1.200.5 3.200c.1 2-1.600 4.100-3.600 4.100C9.700 21.500 2.500 14.300 2.500 6.100c0-2 2.100-3.700 4.100-3.600Z"/></svg>',
		'mail'     => '<svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5h18a1 1 0 0 1 1 1v.600l-10 6.200L2 6.600V6a1 1 0 0 1 1-1Zm-1 4 9.500 5.900a1 1 0 0 0 1 0L22 9v9a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V9Z"/></svg>',
	);
	return $paths[ $name ];
}

function suncargo_blocks() {
	return array(
		'brand'          => array( 'Sun Cargo logo and name', 'suncargo_block_brand' ),
		'call-buttons'   => array( 'Office call buttons', 'suncargo_block_calls' ),
		'contact-form'   => array( 'Contact form', 'suncargo_block_form' ),
		'offices'        => array( 'Office addresses', 'suncargo_block_offices' ),
		'footer-contact' => array( 'Footer contact links', 'suncargo_block_footer' ),
	);
}

add_action( 'init', function () {
	wp_register_script( 'suncargo-blocks', get_theme_file_uri( 'assets/js/blocks.js' ), array( 'wp-blocks', 'wp-element', 'wp-server-side-render', 'wp-block-editor', 'wp-components' ), suncargo_asset_version( 'assets/js/blocks.js' ), true );
	$list = array();
	foreach ( suncargo_blocks() as $slug => $block ) {
		$list[] = array( 'name' => "suncargo/$slug", 'title' => $block[0] );
		register_block_type( "suncargo/$slug", array(
			'api_version'           => 3,
			'title'                 => $block[0],
			'category'              => 'theme',
			'editor_script_handles' => array( 'suncargo-blocks' ),
			'render_callback'       => $block[1],
			'supports'              => array( 'html' => false ),
		) );
	}
	wp_localize_script( 'suncargo-blocks', 'suncargoBlocks', array( 'blocks' => $list, 'details' => admin_url( 'admin.php?page=suncargo' ) ) );

	register_block_style( 'core/button', array( 'name' => 'gold', 'label' => 'Yellow', 'is_default' => true ) );
	register_block_style( 'core/button', array( 'name' => 'white', 'label' => 'White' ) );
	// For a review with a rating: add a paragraph with ★★★★★ and the class "stars", then pick the rating under Styles.
	foreach ( array( '5', '4.5', '4', '3.5', '3' ) as $rating ) {
		register_block_style( 'core/paragraph', array( 'name' => 'stars-' . str_replace( '.', '-', $rating ), 'label' => "$rating stars" ) );
	}
} );

function suncargo_block_brand() {
	$logo = get_theme_mod( 'custom_logo' );
	$src  = $logo ? wp_get_attachment_image_url( $logo, 'medium' ) : '';
	return sprintf(
		'<a class="brand" href="%s"><img src="%s" width="268" height="226" alt=""><span><b>Sun Cargo</b><span>Packers and Movers</span></span></a><button class="menu" id="menu" type="button" aria-label="Menu" aria-expanded="false"><svg width="26" height="26" viewBox="0 0 26 26" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M4 7h18M4 13h18M4 19h18"/></svg></button>',
		esc_url( home_url( '/' ) ),
		esc_url( $src ? $src : get_theme_file_uri( 'assets/logo.png' ) )
	);
}

function suncargo_block_calls() {
	$html = '';
	foreach ( array( 'chennai', 'andaman' ) as $office ) {
		$phone = suncargo_detail( "{$office}_phone1" );
		if ( $phone ) {
			$html .= sprintf( '<a href="%s">%s<span>%s Office<b>%s</b></span></a>', esc_url( suncargo_tel_url( $phone ) ), suncargo_icon( 'phone' ), esc_html( suncargo_detail( "{$office}_name" ) ), esc_html( suncargo_phone_text( $phone ) ) );
		}
	}
	return '<div class="calls">' . $html . '</div>';
}

function suncargo_block_offices() {
	$html = '';
	foreach ( array( 'chennai', 'andaman' ) as $office ) {
		$phones = '';
		foreach ( array( 'phone1', 'phone2' ) as $key ) {
			$phone = suncargo_detail( "{$office}_$key" );
			if ( $phone ) {
				$phones .= sprintf( '<a href="%s">%s</a>', esc_url( suncargo_tel_url( $phone ) ), esc_html( suncargo_phone_text( $phone ) ) );
			}
		}
		$map   = suncargo_detail( "{$office}_map" );
		$html .= sprintf(
			'<article><h3>%s</h3><address>%s</address><div class="tel">%s</div>%s</article>',
			esc_html( suncargo_detail( "{$office}_name" ) ),
			nl2br( esc_html( suncargo_detail( "{$office}_address" ) ) ),
			$phones,
			$map ? '<a class="btn gold" href="' . esc_url( $map ) . '">Open in Google Maps</a>' : ''
		);
	}
	return '<div class="branch">' . $html . '</div>';
}

function suncargo_block_footer() {
	$html = '<b>Get in touch</b>';
	if ( suncargo_detail( 'whatsapp' ) ) {
		$html .= sprintf( '<a href="%s" target="_blank" rel="noopener">%s%s</a>', esc_url( suncargo_whatsapp_url() ), suncargo_icon( 'whatsapp' ), esc_html( suncargo_phone_text( suncargo_detail( 'whatsapp' ) ) ) );
	}
	$email = suncargo_detail( 'email' );
	$html .= sprintf( '<a href="mailto:%s">%s%s</a>', esc_attr( $email ), suncargo_icon( 'mail' ), esc_html( $email ) );
	return '<div class="reachus">' . $html . '</div>';
}

/**
 * Buttons and links in the page text can point to #whatsapp or #email.
 * They then always use the number and address from Contact details.
 */
add_filter( 'render_block', function ( $html, $block ) {
	if ( ! in_array( $block['blockName'], array( 'core/button', 'core/paragraph' ), true ) ) {
		return $html;
	}
	if ( false !== strpos( $html, 'href="#whatsapp"' ) ) {
		$html = str_replace( 'href="#whatsapp"', 'href="' . esc_url( suncargo_whatsapp_url() ) . '"', $html );
		$html = preg_replace( '/(<a class="wp-block-button__link[^>]*>)/', '$1' . suncargo_icon( 'whatsapp' ), $html, 1 );
	}
	if ( false !== strpos( $html, 'href="#email"' ) ) {
		$email = suncargo_detail( 'email' );
		$html  = preg_replace_callback( '#<a([^>]*)href="\#email"([^>]*)>.*?</a>#s', function () use ( $email ) {
			return sprintf( '<a class="mail" href="mailto:%s">%s</a>', esc_attr( $email ), esc_html( $email ) );
		}, $html );
	}
	return $html;
}, 10, 2 );
