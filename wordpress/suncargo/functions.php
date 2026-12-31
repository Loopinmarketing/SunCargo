<?php
/**
 * Sun Cargo theme.
 */
defined( 'ABSPATH' ) || exit;

const SUNCARGO_VERSION = '1.0.0';

require __DIR__ . '/inc/details.php';      // Sun Cargo > Contact details screen.
require __DIR__ . '/inc/blocks.php';       // Blocks that show those details.
require __DIR__ . '/inc/enquiries.php';    // Contact form and saved enquiries.
require __DIR__ . '/inc/home-content.php'; // First content of the home page and section patterns.

function suncargo_font_url() {
	return 'https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&family=Red+Hat+Display:wght@700;800;900&display=swap';
}

/** Version number that changes whenever the file changes, so browsers load the new one. */
function suncargo_asset_version( $file ) {
	$time = @filemtime( get_theme_file_path( $file ) );
	return $time ? SUNCARGO_VERSION . '.' . $time : SUNCARGO_VERSION;
}

add_action( 'after_setup_theme', function () {
	add_theme_support( 'editor-styles' );
	add_editor_style( array( suncargo_font_url(), 'assets/css/site.css', 'assets/css/editor.css' ) );
	add_theme_support( 'post-thumbnails' );
	remove_theme_support( 'core-block-patterns' );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'suncargo-fonts', suncargo_font_url(), array(), null );
	wp_enqueue_style( 'suncargo', get_theme_file_uri( 'assets/css/site.css' ), array( 'suncargo-fonts' ), suncargo_asset_version( 'assets/css/site.css' ) );
	wp_enqueue_script( 'suncargo', get_theme_file_uri( 'assets/js/site.js' ), array(), suncargo_asset_version( 'assets/js/site.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_localize_script( 'suncargo', 'suncargo', array(
		'whatsapp' => suncargo_detail( 'whatsapp' ),
		'endpoint' => esc_url_raw( rest_url( 'suncargo/v1/enquiry' ) ),
	) );
} );

add_filter( 'wp_resource_hints', function ( $urls, $type ) {
	if ( 'preconnect' === $type ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}, 10, 2 );

/** Moving ship behind every page. */
add_action( 'wp_body_open', function () {
	$ship = suncargo_detail( 'ship' );
	printf(
		'<div class="photo" aria-hidden="true"><div class="sea"><img src="%s" alt="" fetchpriority="high"></div></div>',
		esc_url( $ship ? $ship : get_theme_file_uri( 'assets/ship.webp' ) )
	);
} );

/** Floating WhatsApp button. */
add_action( 'wp_footer', function () {
	if ( ! suncargo_detail( 'whatsapp' ) ) {
		return;
	}
	printf(
		'<a class="float" href="%s" target="_blank" rel="noopener" aria-label="Chat with Sun Cargo on WhatsApp"><span aria-hidden="true">Chat with us</span><i>%s</i></a>',
		esc_url( suncargo_whatsapp_url() ),
		suncargo_icon( 'whatsapp' )
	);
} );

/** Search description, until an SEO plugin such as Rank Math takes over. */
add_action( 'wp_head', function () {
	if ( defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' ) || ! is_front_page() ) {
		return;
	}
	$text = has_excerpt( get_queried_object_id() ) ? get_the_excerpt( get_queried_object_id() ) : 'Logistics, transport and home shifting between Chennai and Andaman. Sun Cargo Packers and Movers helps with packing, pickup, shipping and delivery.';
	printf( '<meta name="description" content="%s">' . "\n", esc_attr( $text ) );
}, 1 );

/** Browser tab icon, until one is chosen in Settings > General. */
add_action( 'wp_head', function () {
	if ( ! has_site_icon() ) {
		printf( '<link rel="icon" href="%s">' . "\n", esc_url( get_theme_file_uri( 'assets/logo.png' ) ) );
	}
} );
