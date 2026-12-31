<?php
/**
 * First content of the home page. It is copied into Pages > Home once, when the theme is switched on.
 * After that the page is edited in WordPress, and this file is only used for the ready-made sections
 * under Patterns > Sun Cargo.
 */
defined( 'ABSPATH' ) || exit;

function suncargo_group( $inner, $class = '', $tag = 'div', $anchor = '' ) {
	$attrs = array();
	if ( 'div' !== $tag ) {
		$attrs['tagName'] = $tag;
	}
	if ( $class ) {
		$attrs['className'] = $class;
	}
	$attrs['layout'] = array( 'type' => 'default' );
	return sprintf(
		"<!-- wp:group %s -->\n<%s%s class=\"wp-block-group%s\">%s</%s>\n<!-- /wp:group -->",
		wp_json_encode( $attrs ),
		$tag,
		$anchor ? ' id="' . $anchor . '"' : '',
		$class ? " $class" : '',
		is_array( $inner ) ? implode( "\n\n", $inner ) : $inner,
		$tag
	);
}
function suncargo_heading( $text, $level = 2 ) {
	return sprintf( "<!-- wp:heading%s -->\n<h%d class=\"wp-block-heading\">%s</h%d>\n<!-- /wp:heading -->", 2 === $level ? '' : ' {"level":' . $level . '}', $level, $text, $level );
}
function suncargo_text( $text, $class = '' ) {
	return $class
		? sprintf( "<!-- wp:paragraph {\"className\":\"%s\"} -->\n<p class=\"%s\">%s</p>\n<!-- /wp:paragraph -->", $class, $class, $text )
		: "<!-- wp:paragraph -->\n<p>$text</p>\n<!-- /wp:paragraph -->";
}
function suncargo_buttons( $buttons ) {
	$html = array();
	foreach ( $buttons as $b ) {
		$html[] = sprintf( "<!-- wp:button {\"className\":\"is-style-%s\"} -->\n<div class=\"wp-block-button is-style-%s\"><a class=\"wp-block-button__link wp-element-button\" href=\"%s\">%s</a></div>\n<!-- /wp:button -->", $b[2], $b[2], $b[1], $b[0] );
	}
	return "<!-- wp:buttons -->\n<div class=\"wp-block-buttons\">" . implode( "\n\n", $html ) . "</div>\n<!-- /wp:buttons -->";
}
function suncargo_image( $image, $alt ) {
	list( $url, $id ) = $image;
	return sprintf(
		"<!-- wp:image {%s\"sizeSlug\":\"full\",\"linkDestination\":\"none\"} -->\n<figure class=\"wp-block-image size-full\"><img src=\"%s\" alt=\"%s\"%s/></figure>\n<!-- /wp:image -->",
		$id ? "\"id\":$id," : '', esc_url( $url ), esc_attr( $alt ), $id ? " class=\"wp-image-$id\"" : ''
	);
}

/** @param array $images Name => array( url, media library id ). */
function suncargo_sections( $images = array() ) {
	$img = function ( $name ) use ( $images ) {
		return isset( $images[ $name ] ) ? $images[ $name ] : array( get_theme_file_uri( "assets/$name.jpg" ), 0 );
	};
	$head = function ( $title, $text ) {
		return suncargo_group( array( suncargo_heading( $title ), suncargo_text( $text ) ), 'head' );
	};

	$cards = array();
	foreach ( array(
		array( 's1', 'service-logistics', 'Front view of a container ship at a port, loaded with containers', 'Logistics', "<strong>Business goods that need to reach the islands?</strong> We handle the movement of shop stock, commercial goods and other business shipments between Chennai and Andaman. Whether it's a regular shipment or a one-time requirement, let's plan the right way to move it." ),
		array( 's2', 'service-transport', 'Black Tata Nexon car and a black Honda Unicorn bike', 'Transport', "<strong>Need to send a vehicle to Andaman?</strong> We arrange transport for cars, bikes and other vehicles between Chennai and Andaman. Tell us what you need to move, and we'll help you understand the process." ),
		array( 's3', 'service-home', 'Family packing boxes together at home', 'Home Shifting', "<strong>Moving your home? Let's make it easier.</strong> From furniture and appliances to everyday household belongings, we help pack and move your things safely between Chennai and Andaman." ),
	) as $c ) {
		$cards[] = suncargo_group( array(
			suncargo_image( $img( $c[1] ), $c[2] ),
			suncargo_group( array( suncargo_heading( $c[3], 3 ), suncargo_text( $c[4] ), suncargo_text( '<a href="#contact">Enquire About ' . $c[3] . ' →</a>', 'more' ) ), 'card-text' ),
		), $c[0], 'article' );
	}

	$steps = array();
	foreach ( array(
		array( 'survey', '01. Survey', "First, we understand what you need to send. We'll check the items, quantity and delivery location before discussing the next steps." ),
		array( 'packing', '02. Packing and Moving', "Once everything is planned, your goods are packed and prepared for transportation. We make sure they're ready for the journey." ),
		array( 'port', '03. Port', 'Your shipment is taken to the port and prepared for loading onto the vessel.' ),
		array( 'shipping', '04. Shipping', 'Your goods travel by sea from the mainland to Andaman, following the planned shipping schedule.' ),
		array( 'delivery', '05. Delivery', 'Once the shipment reaches Andaman, we coordinate the next step to get your goods to the intended delivery address.' ),
	) as $s ) {
		$steps[] = suncargo_group( array( suncargo_heading( $s[1], 3 ), suncargo_text( $s[2] ) ), "step icon-$s[0]" );
	}

	$rows = '';
	foreach ( array(
		array( 'Packing', 'Find a packer', 'We help you pack' ),
		array( 'Pickup', 'Book a truck to the port', 'We plan the pickup' ),
		array( 'Shipping', 'Deal with the shipping side', 'We arrange the sea journey' ),
		array( 'Delivery', 'Find delivery in Andaman', 'We coordinate the delivery' ),
	) as $r ) {
		$rows .= '<tr><td>' . implode( '</td><td>', $r ) . '</td></tr>';
	}
	$table = "<!-- wp:table {\"hasFixedLayout\":true,\"className\":\"vs\"} -->\n<figure class=\"wp-block-table vs\"><table class=\"has-fixed-layout\"><thead><tr><th></th><th>Without us</th><th>With Sun Cargo</th></tr></thead><tbody>$rows</tbody></table></figure>\n<!-- /wp:table -->";

	$faq = array();
	foreach ( array(
		'How long does shipping from Chennai to Andaman take?' => "The time depends on the vessel schedule, port handling and the type of shipment. Once we understand your requirements, we'll give you an estimated timeline before confirming your booking.",
		'Do you pack everything for me?'            => "Yes. We can help with packing your household items and other goods before transportation. Let us know what you're planning to send so we can discuss the packing requirements.",
		'What if something gets damaged?'           => "We recommend discussing the nature of your goods and packing requirements with our team before booking. We'll explain the available precautions and any applicable coverage.",
		'What items can I send to Andaman?'         => 'Household belongings, business goods and eligible vehicles can be transported. Some items may have shipping restrictions or require special handling. Please check with us before booking.',
		'How is the transportation price calculated?' => "The cost depends on what you're sending, the quantity or size of the shipment, packing requirements and the transportation route. Share your details with us and we'll help you with a suitable quotation.",
		'Can you move my bike or car?'              => 'Yes, we handle vehicle transportation enquiries too. Share the vehicle details and your preferred route with us so we can check the available arrangements.',
	) as $question => $answer ) {
		$open  = empty( $faq );
		$faq[] = sprintf( "<!-- wp:details%s -->\n<details class=\"wp-block-details\"%s><summary>%s</summary>%s</details>\n<!-- /wp:details -->", $open ? ' {"showContent":true}' : '', $open ? ' open' : '', $question, suncargo_text( $answer ) );
	}

	// Real customer reviews, in their own words.
	$reviews = array();
	foreach ( array(
		array( 'Arjun Kumar', '4-5', 'Really good service. The team was helpful and my cargo reached safely. Overall a smooth experience.' ),
		array( 'Priya S', '5', 'Had a nice experience with them. Quick response and everything was handled properly.' ),
		array( 'Mohammed Rizwan', '4', 'Good service and reasonable pricing. The staff were supportive throughout the process.' ),
		array( 'Naveen Raj', '5', 'Reliable service. They kept me updated and handled my shipment with care.' ),
		array( 'Bharath', '4-5', 'Had a really good experience with their cargo service. The team was friendly and helpful, and everything went smoothly. My shipment reached safely. Happy with the service!' ),
	) as $r ) {
		$reviews[] = suncargo_group( array(
			suncargo_text( '★★★★★', "stars is-style-stars-$r[1]" ),
			suncargo_text( $r[2], 'said' ),
			suncargo_text( "<strong>$r[0]</strong>", 'who' ),
		), 'review', 'article' );
	}

	$band = function ( $anchor, $inner, $class = '' ) {
		return suncargo_group( suncargo_group( $inner, 'wrap' ), trim( "band $class" ), 'section', $anchor );
	};

	return array(
		'hero'     => array( 'Top section', suncargo_group( suncargo_group( array(
			suncargo_heading( "Moving from Chennai to Andaman? We've Got It Covered.", 1 ),
			suncargo_text( "Whether you're shifting your home, sending business goods or transporting a vehicle, we'll help you get everything where it needs to be." ),
			suncargo_text( 'From packing and pickup to shipping and delivery, we take care of the journey.' ),
			suncargo_buttons( array( array( 'Contact Us', '#contact', 'gold' ), array( 'Chat on WhatsApp', '#whatsapp', 'white' ) ) ),
		), 'wrap' ), 'hero', 'section', 'home' ) ),
		'services' => array( 'Services', $band( 'services', array(
			$head( 'One Team for Your Home, Goods and Transport', "Every move is different. Sometimes it's an entire household, sometimes it's a business shipment, and sometimes it's just a vehicle that needs to reach the islands. Whatever you're sending, we're here to help make the process easier." ),
			suncargo_group( $cards, 'serv' ),
		) ) ),
		'about'    => array( 'About us', $band( 'about', array(
			suncargo_group( array(
				suncargo_image( $img( 'managing-director' ), 'U. Mohamed Rafiq, Founder and Managing Director, at an office desk' ),
				suncargo_group( array(
					suncargo_heading( 'About Us' ),
					suncargo_text( "Founded by U. Mohamed Rafiq, with over 20 years of experience in the cargo industry, our journey is built on hard work, trust and a passion for delivering reliable service." ),
					suncargo_text( "Over the years, we've learned that cargo is more than just moving shipments. It's about understanding people's needs, handling every delivery with care and keeping our promises." ),
					suncargo_text( "With experience, dedication and a customer-first approach, we continue to make cargo services simpler, smoother and more dependable." ),
					suncargo_text( '<strong>U. Mohamed Rafiq</strong><br>Founder and Managing Director', 'lead-name' ),
				), 'lead-text' ),
			), 'lead' ),
		) ) ),
		'process'  => array( 'How it works', $band( 'process', array(
			$head( "From Chennai to Andaman, Here's How It Works", "Shipping things between the mainland and the islands involves a few steps. Here's what happens after you get in touch with us." ),
			suncargo_group( $steps, 'steps' ),
		), 'route' ) ),
		'why'      => array( 'Why us', $band( 'why', array(
			$head( 'One Call Covers the Whole Journey', 'Sending things to the islands can mean many separate bookings. With us, you talk to one team.' ),
			$table,
			'<!-- wp:suncargo/call-buttons /-->',
		) ) ),
		'reviews'  => array( 'Customer reviews', $band( 'reviews', array(
			suncargo_group( suncargo_heading( 'What Our Customers Say' ), 'head' ),
			suncargo_group( $reviews, 'rev' ),
		), 'reviews' ) ),
		'faq'      => array( 'Questions', $band( 'faq', array(
			suncargo_group( array(
				suncargo_group( array( suncargo_heading( 'Questions Before You Book?' ), suncargo_text( 'Planning a shipment can bring up a lot of questions. Here are a few things you might want to know before getting started.' ) ), 'faq-head' ),
				suncargo_group( array( suncargo_heading( 'Still have questions?', 3 ), suncargo_text( 'Not sure where to start? Just send us a message. Our team will help you understand the process.' ), suncargo_buttons( array( array( 'Ask Us on WhatsApp', '#whatsapp', 'gold' ) ) ) ), 'still' ),
			), 'faq-side' ),
			suncargo_group( $faq, 'faq-list' ),
		), 'faq' ) ),
		'contact'  => array( 'Contact', $band( 'contact', array(
			$head( 'Contact us', 'Send us a message, call the office near you, or email <a href="#email">our email address</a>' ),
			suncargo_group( array( '<!-- wp:suncargo/contact-form /-->', '<!-- wp:suncargo/offices /-->' ), 'reach' ),
		), 'contact' ) ),
	);
}

/** Ready-made sections, so a deleted section can be added again. */
add_action( 'init', function () {
	register_block_pattern_category( 'suncargo', array( 'label' => 'Sun Cargo' ) );
	foreach ( suncargo_sections() as $slug => $section ) {
		register_block_pattern( "suncargo/$slug", array( 'title' => $section[0], 'categories' => array( 'suncargo' ), 'content' => $section[1] ) );
	}
} );

/** Copies a theme photo into the Media Library, so it can be replaced like any other photo. */
function suncargo_import_image( $name, $title ) {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$tmp = wp_tempnam( "$name.jpg" );
	copy( get_theme_file_path( "assets/$name.jpg" ), $tmp );
	$id = media_handle_sideload( array( 'name' => "$name.jpg", 'tmp_name' => $tmp ), 0, $title );
	if ( is_wp_error( $id ) ) {
		@unlink( $tmp );
		return null;
	}
	return array( wp_get_attachment_url( $id ), $id );
}

/** First time the theme is switched on: make the Home page. A site that already has one is left alone. */
add_action( 'after_switch_theme', function () {
	if ( get_option( 'suncargo_home_made' ) || get_option( 'page_on_front' ) ) {
		return;
	}
	$images = array_filter( array(
		'service-logistics' => suncargo_import_image( 'service-logistics', 'Logistics' ),
		'service-transport' => suncargo_import_image( 'service-transport', 'Transport' ),
		'service-home'      => suncargo_import_image( 'service-home', 'Home Shifting' ),
		'managing-director' => suncargo_import_image( 'managing-director', 'Managing Director' ),
	) );
	$admins = get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID' ) );
	$id     = wp_insert_post( wp_slash( array(
		'post_type'    => 'page',
		'post_author'  => get_current_user_id() ? get_current_user_id() : (int) reset( $admins ),
		'post_status'  => 'publish',
		'post_title'   => 'Home',
		'post_content' => implode( "\n\n", wp_list_pluck( suncargo_sections( $images ), 1 ) ),
	) ) );
	if ( $id && ! is_wp_error( $id ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $id );
		update_option( 'suncargo_home_made', 1 );
	}
} );
