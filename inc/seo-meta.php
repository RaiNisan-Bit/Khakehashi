<?php
/**
 * Lightweight SEO Meta Tags, Open Graph, Twitter Cards & JSON-LD Structured Data.
 *
 * Automatically yields to Yoast SEO, Rank Math, or All in One SEO when active.
 *
 * @package Khakehashi_Educational_Tours
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ============================================================================
 * 1. META DESCRIPTION, CANONICAL URL & OPEN GRAPH IMAGE RESOLVERS
 * ============================================================================ */

/**
 * Resolve a clean, unique meta description for the current page or destination.
 *
 * @return string
 */
function kh_seo_get_meta_description() {
	$default_desc = 'Khakehashi Educational Tours organises structured, safe educational tours to Japan for schools, colleges, teachers, and students from Nepal.';

	if ( is_singular( 'destination' ) ) {
		$post_id = get_queried_object_id();
		$excerpt = trim( wp_strip_all_tags( (string) get_post_field( 'post_excerpt', $post_id ) ) );
		if ( '' !== $excerpt ) {
			return wp_html_excerpt( $excerpt, 160, '...' );
		}
		$hero_sub = trim( wp_strip_all_tags( (string) kh_get_field( 'hero_subtitle', $post_id, '' ) ) );
		if ( '' !== $hero_sub ) {
			return wp_html_excerpt( $hero_sub, 160, '...' );
		}
		$title = get_the_title( $post_id );
		return sprintf(
			'Explore %s with Khakehashi Educational Tours — curriculum-aligned student itineraries, vetted accommodation, and local Japan coordinators.',
			$title
		);
	}

	if ( is_page( 'travelsandtours' ) || is_page_template( 'page-travelsandtours.php' ) ) {
		return 'Khakehashi Educational Tours designs curriculum-aligned educational tours to Japan for Grades 8–12 schools, colleges, and student groups from Nepal.';
	}

	if ( is_front_page() || is_home() ) {
		return 'Khakehashi Group — Nepal’s trusted gateway for Japan Education Consultancy (Study & Work in Japan) and Educational Tours to Japan.';
	}

	$slug_defaults = array(
		'education'      => 'Khakehashi Education Consultancy helps Nepali students and professionals study and work in Japan with expert Japanese language classes, visa guidance, and career support.',
		'study-in-japan' => 'Explore Study in Japan pathways from Nepal — Japanese language schools, vocational colleges, universities, scholarships, and student visa guidance with Khakehashi.',
		'work-in-japan'  => 'Work in Japan from Nepal through SSW (Specified Skilled Worker), TITP, and Engineer/Specialist work visa programmes with Khakehashi Education Consultancy.',
		'services'       => 'Comprehensive Japan consultancy services: Japanese language preparation, documentation, visa processing, interview coaching, and pre-departure orientation.',
		'stories'        => 'Read real success stories and student testimonials from Nepali students and workers placed in Japan through Khakehashi Education Consultancy.',
		'apply'          => 'Apply online for Study in Japan or Work in Japan programmes with Khakehashi Education Consultancy in Kathmandu.',
		'about'          => 'Learn about Khakehashi Education Consultancy — our mission, leadership team, and commitment to connecting Nepali talent with Japan.',
		'contact'        => 'Contact Khakehashi Education Consultancy in Bagbazar, Kathmandu for Study in Japan, Work in Japan, and Japanese language class inquiries.',
		'programmes'     => 'Explore structured Japan educational tour programmes across STEM, culture, sustainability, and university visits for Grades 8–12 and colleges.',
		'safety-info'    => 'Learn about Khakehashi student safety standards, teacher supervision ratios, vetted Japan accommodation, insurance, and 24/7 emergency support.',
		'plan-your-tour' => 'Step-by-step guide to planning a school educational tour to Japan — timelines, preparation checklists, and tailored institutional proposals.',
		'booking'        => 'Request a custom, itemised educational tour proposal for your school or student group travelling to Japan with Khakehashi Educational Tours.',
		'travel-about'   => 'Meet the Nepal and Japan-based educators and coordinators behind Khakehashi Educational Tours and our verified partner network.',
		'resources'      => 'Downloadable checklists, parent briefing guides, FAQs, and student tour photos to help schools and families prepare for Japan.',
		'gallery'        => 'Browse highlights from Khakehashi educational tours across Tokyo, Kyoto, Osaka, and student cultural exchange programmes in Japan.',
		'destinations'   => 'Discover Japan educational tour destinations including Tokyo, Kyoto, Osaka, Hiroshima, and Hokkaido with sample school itineraries.',
		'travel-contact' => 'Contact Khakehashi Educational Tours in Kathmandu for school tour inquiries, parent briefings, and Japan programme consultations.',
	);

	if ( is_page() ) {
		$post_id = get_queried_object_id();
		$excerpt = trim( wp_strip_all_tags( (string) get_post_field( 'post_excerpt', $post_id ) ) );
		if ( '' !== $excerpt ) {
			return wp_html_excerpt( $excerpt, 160, '...' );
		}

		$slug = (string) get_post_field( 'post_name', $post_id );
		if ( isset( $slug_defaults[ $slug ] ) ) {
			return $slug_defaults[ $slug ];
		}
	}

	if ( is_singular() ) {
		$post_id = get_queried_object_id();
		$content = trim( wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', $post_id ) ) ) );
		if ( '' !== $content ) {
			return wp_html_excerpt( $content, 160, '...' );
		}
	}

	$tagline = trim( (string) get_bloginfo( 'description' ) );
	return '' !== $tagline ? wp_html_excerpt( $tagline, 160, '...' ) : $default_desc;
}

/**
 * Resolve canonical URL for the current request.
 *
 * @return string
 */
function kh_seo_get_canonical_url() {
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_singular() ) {
		$permalink = get_permalink( get_queried_object_id() );
		if ( $permalink ) {
			return $permalink;
		}
	}
	global $wp;
	$req = ( isset( $wp ) && isset( $wp->request ) ) ? $wp->request : '';
	return home_url( '/' . ltrim( (string) $req, '/' ) );
}

/**
 * Determine the brand scope for the current request ('travel', 'maingate', or 'education').
 *
 * @return string
 */
function kh_seo_get_scope() {
	if ( function_exists( 'kh_is_travel_template' ) && kh_is_travel_template() ) {
		return 'travel';
	}
	if ( is_front_page() || is_home() || is_page_template( 'maingate.php' ) ) {
		return 'maingate';
	}
	return 'education';
}

/**
 * Resolve Open Graph image URL for the current request.
 *
 * @return string
 */
function kh_seo_get_og_image() {
	if ( is_singular() ) {
		$thumb_id = get_post_thumbnail_id( get_queried_object_id() );
		if ( $thumb_id ) {
			$img_url = wp_get_attachment_image_url( $thumb_id, 'large' );
			if ( $img_url ) {
				return $img_url;
			}
		}
	}

	$scope = kh_seo_get_scope();
	if ( 'travel' === $scope ) {
		return get_template_directory_uri() . '/assets/tokyo-hero.jpg';
	}
	if ( 'maingate' === $scope && function_exists( 'kh_get_maingate_settings' ) ) {
		$mg = kh_get_maingate_settings( get_queried_object_id() );
		if ( ! empty( $mg['portal_logo'] ) ) {
			return $mg['portal_logo'];
		}
	}

	return get_template_directory_uri() . '/assets/1x/no-bg-logo.png';
}

/**
 * Output SEO meta tags, Open Graph, Twitter Card, and JSON-LD structured data.
 */
function kh_output_seo_meta() {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) ) {
		return;
	}

	$scope       = kh_seo_get_scope();
	$title       = wp_get_document_title();
	$description = kh_seo_get_meta_description();
	$url         = kh_seo_get_canonical_url();
	$image       = kh_seo_get_og_image();
	$og_type     = is_singular( 'destination' ) ? 'article' : 'website';

	if ( 'travel' === $scope ) {
		$site_name = 'Khakehashi Educational Tours';
	} elseif ( 'maingate' === $scope ) {
		$mg        = function_exists( 'kh_get_maingate_settings' ) ? kh_get_maingate_settings( get_queried_object_id() ) : array();
		$site_name = ! empty( $mg['portal_name'] ) ? $mg['portal_name'] : 'Khakehashi Group';
	} else {
		$site_name = 'Khakehashi Japanese Education Consultancy';
	}

	echo "\n";
	echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( $site_name ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
	echo '<meta property="og:type" content="' . esc_attr( $og_type ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '">' . "\n";
	echo '<meta name="twitter:image" content="' . esc_url( $image ) . '">' . "\n";

	$graph = array();

	if ( 'travel' === $scope ) {
		$contact = function_exists( 'kh_get_site_contact' ) ? kh_get_site_contact() : array();
		$same_as = array();
		foreach ( array( 'instagram_url', 'tiktok_url', 'facebook_url' ) as $social_key ) {
			if ( ! empty( $contact[ $social_key ] ) ) {
				$same_as[] = esc_url_raw( $contact[ $social_key ] );
			}
		}

		$org_id   = home_url( '/travelsandtours/#organization' );
		$org_node = array(
			'@type'       => array( 'EducationalOrganization', 'TravelAgency' ),
			'@id'         => $org_id,
			'name'        => $site_name,
			'url'         => home_url( '/travelsandtours/' ),
			'logo'        => get_template_directory_uri() . '/assets/travellogo.jpg',
			'description' => ! empty( $contact['footer_tagline'] ) ? $contact['footer_tagline'] : $description,
		);
		if ( ! empty( $contact['office_phone'] ) ) {
			$org_node['telephone'] = $contact['office_phone'];
		}
		if ( ! empty( $contact['office_email'] ) ) {
			$org_node['email'] = $contact['office_email'];
		}
		if ( ! empty( $contact['office_address'] ) ) {
			$org_node['address'] = array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => $contact['office_address'],
				'addressLocality' => 'Kathmandu',
				'addressCountry'  => 'NP',
			);
		}
		if ( ! empty( $same_as ) ) {
			$org_node['sameAs'] = $same_as;
		}
		$graph[] = $org_node;
	} elseif ( 'maingate' === $scope ) {
		$org_id   = home_url( '/#organization' );
		$logo_url = ! empty( $mg['portal_logo'] ) ? $mg['portal_logo'] : get_template_directory_uri() . '/assets/1x/no-bg-logo.png';
		$graph[]  = array(
			'@type'       => 'Organization',
			'@id'         => $org_id,
			'name'        => $site_name,
			'url'         => home_url( '/' ),
			'logo'        => $logo_url,
			'description' => $description,
			'email'       => 'info@khakehashi.com',
			'address'     => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => 'Bagbazar Purple House, Kathmandu',
				'addressLocality' => 'Kathmandu',
				'addressCountry'  => 'NP',
			),
		);
	} else {
		$custom_logo_id = (int) get_theme_mod( 'custom_logo' );
		$logo_url       = $custom_logo_id ? wp_get_attachment_image_url( $custom_logo_id, 'full' ) : '';
		if ( ! $logo_url ) {
			$logo_url = get_template_directory_uri() . '/assets/1x/no-bg-logo.png';
		}

		$org_id  = home_url( '/education/#organization' );
		$graph[] = array(
			'@type'       => 'EducationalOrganization',
			'@id'         => $org_id,
			'name'        => $site_name,
			'url'         => home_url( '/education/' ),
			'logo'        => $logo_url,
			'description' => 'Khakehashi Education Consultancy helps Nepali students and professionals study and work in Japan with expert Japanese language classes, visa guidance, and career support.',
			'telephone'   => '+9779768582326',
			'email'       => 'info@khakehashi.com',
			'address'     => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => 'Bagbazar Purple House 2nd Floor',
				'addressLocality' => 'Kathmandu',
				'addressCountry'  => 'NP',
			),
			'sameAs'      => array(
				'https://www.facebook.com/khakehashi',
				'https://www.instagram.com/khakehashi_nepal/',
				'https://www.tiktok.com/@khakehashi.japane?_r=1&_t=ZS-9360noQhHtg',
			),
		);
	}

	// FAQPage JSON-LD on Travel Homepage and Resources page.
	if ( ( is_page( 'travelsandtours' ) || is_page_template( 'page-travelsandtours.php' ) || is_page( 'resources' ) ) && function_exists( 'kh_get_travel_faqs' ) ) {
		$faq_context = is_page( 'resources' ) ? 'all' : 'homepage';
		$faqs        = kh_get_travel_faqs( array( 'context' => $faq_context ) );
		$faq_nodes   = array();
		foreach ( $faqs as $faq ) {
			$q = trim( wp_strip_all_tags( (string) $faq['question'] ) );
			$a = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $faq['answer'] ) ) );
			if ( '' !== $q && '' !== $a ) {
				$faq_nodes[] = array(
					'@type'          => 'Question',
					'name'           => $q,
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => $a,
					),
				);
			}
		}
		if ( ! empty( $faq_nodes ) ) {
			$graph[] = array(
				'@type'      => 'FAQPage',
				'mainEntity' => $faq_nodes,
			);
		}
	}

	// TouristTrip JSON-LD on single Destination pages.
	if ( is_singular( 'destination' ) ) {
		$dest_id = get_queried_object_id();
		$graph[] = array(
			'@type'       => 'TouristTrip',
			'name'        => get_the_title( $dest_id ),
			'description' => $description,
			'url'         => $url,
			'image'       => $image,
			'touristType' => array( 'Students', 'Schools', 'Educational Groups' ),
			'provider'    => array( '@id' => $org_id ),
		);
	}

	$payload = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}
add_action( 'wp_head', 'kh_output_seo_meta', 2 );
