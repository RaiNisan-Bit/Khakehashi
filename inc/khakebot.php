<?php
/**
 * KhakeBot — Compact, Fixed-Size Smart Assistant Powered by Live Website Data.
 *
 * Features:
 * - Compact fixed-size chat window (280x360px) that NEVER resizes or covers the site.
 * - Dynamically indexes REAL website data from WordPress DB (Language Classes, Intakes,
 *   Education & Travel FAQs, Services, Study Cities, Travel Destinations, and Pages).
 * - Admin ON/OFF master switch + per-site toggles + Mascot Icon uploader (Khake-chan).
 * - Unlimited Custom Q&A overrides + dual WhatsApp handoff with visitor's question pre-filled.
 *
 * @package Khakehashi
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ============================================================================
 * 1. DEFAULTS, GETTER & SANITIZER
 * ============================================================================ */

function kh_get_khakebot_defaults() {
	return array(
		'enabled'              => '1',
		'show_education'       => '1',
		'show_travel'          => '1',
		'show_maingate'        => '0',
		'show_bubble'          => '1',
		'bot_name'             => 'Khake-chan',
		'bot_subtitle'         => 'Khakehashi Education Assistant',
		'mascot_icon'          => '',
		'bubble_text'          => 'Ask Khake-chan!',
		'welcome_msg'          => 'Konnichiwa! I am Khake-chan. Ask me anything about our Team, Study in Japan, Work Visas (SSW), Language Classes, Intakes, or Office Contact.',
		'travel_bot_name'      => 'Khake-chan Tours',
		'travel_bot_subtitle'  => 'Educational Tours Assistant',
		'travel_bubble_text'   => 'Plan Your Japan Tour!',
		'travel_welcome_msg'   => 'Konnichiwa! Ask me anything about our Japan Educational Tour Programmes, Destinations, Safety & Supervision, Custom Proposals, or Tour Contact.',
		'travel_qa'            => array(
			array(
				'chip'     => 'Tour Programmes',
				'keywords' => 'programme, programmes, curriculum, stem, cultural, heritage, package, itinerary',
				'answer'   => 'We design curriculum-aligned Japan Educational Tours for Grades 8–12 & colleges covering STEM & Innovation, Cultural Heritage, and Language Immersion.',
				'cta_text' => 'Explore Programmes',
				'cta_url'  => home_url( '/programmes/' ),
			),
			array(
				'chip'     => 'Destinations',
				'keywords' => 'destination, destinations, tokyo, kyoto, osaka, hokkaido, oita, nara, city',
				'answer'   => 'Our educational tours cover Tokyo, Kyoto, Osaka, Hokkaido, Oita, and regional cultural hubs with vetted hotels and local Japan coordinators.',
				'cta_text' => 'View Destinations',
				'cta_url'  => home_url( '/destinations/' ),
			),
			array(
				'chip'     => 'Safety & Info',
				'keywords' => 'safety, security, insurance, supervisor, coordinator, emergency, medical',
				'answer'   => 'Every tour includes 24/7 Japan-based coordinators, vetted group accommodations, pre-departure briefings, and clear safety protocols for schools & parents.',
				'cta_text' => 'Safety & Info',
				'cta_url'  => home_url( '/safety-info/' ),
			),
			array(
				'chip'     => 'Request Proposal',
				'keywords' => 'proposal, quote, price, cost, book, booking, group, school trip',
				'answer'   => 'Submit your school or group size, preferred dates, and learning themes to receive a 100% itemised tour proposal.',
				'cta_text' => 'Request a Proposal',
				'cta_url'  => home_url( '/booking/' ),
			),
			array(
				'chip'     => 'Tour Contact',
				'keywords' => 'contact, office, phone, whatsapp, email, bagbazar, inquiry',
				'answer'   => 'Khakehashi Educational Tours — Bagbazar Purple House, Kathmandu | WhatsApp: +977 9747533190 | info@khakehashi.com',
				'cta_text' => 'Contact Tours Desk',
				'cta_url'  => home_url( '/travel-contact/' ),
			),
		),
		'qa'                   => array(
			array(
				'chip'     => 'Study in Japan',
				'keywords' => 'study, student, university, language school, senmon, coe, college',
				'answer'   => 'We guide Nepali students for Japanese Language Schools, Vocational Colleges (Senmon Gakkou), and Universities across Japan with full COE & visa support.',
				'cta_text' => 'Study in Japan',
				'cta_url'  => home_url( '/study-in-japan/' ),
			),
			array(
				'chip'     => 'Work Visa (SSW)',
				'keywords' => 'work, ssw, titp, job, salary, jft, visa, caregiving, food',
				'answer'   => 'For SSW Work Visa in Japan, you need JLPT N4 or JFT-Basic A2 + Sector Skill Test. We run dedicated JFT-Basic & SSW prep batches in Kathmandu.',
				'cta_text' => 'Work in Japan',
				'cta_url'  => home_url( '/work-in-japan/' ),
			),
			array(
				'chip'     => 'Language Classes',
				'keywords' => 'class, jlpt, n5, n4, n3, nat, demo, shift, timing, fee, course',
				'answer'   => 'Morning, Day & Evening batches for JLPT N5, N4, N3, NAT-TEST & JFT-Basic taught by N1/N2 certified instructors. Free 2-day demo class available!',
				'cta_text' => 'View Classes',
				'cta_url'  => home_url( '/education/#language-classes' ),
			),
			array(
				'chip'     => 'Japan Intakes',
				'keywords' => 'intake, april, july, october, january, deadline, when, apply',
				'answer'   => 'Japan has 4 intakes: April (apply Oct–Nov), July (apply Jan–Feb), October (apply Apr–May), and January (apply Jul–Aug).',
				'cta_text' => 'Apply Now',
				'cta_url'  => home_url( '/apply/' ),
			),
			array(
				'chip'     => 'Japan Tours',
				'keywords' => 'tour, travel, school, trip, tokyo, kyoto, osaka, package, proposal',
				'answer'   => 'Khakehashi Educational Tours organizes safe, curriculum-aligned Japan tours for Grades 8–12 schools & colleges with Japan-based coordinators.',
				'cta_text' => 'Educational Tours',
				'cta_url'  => home_url( '/travelsandtours/' ),
			),
			array(
				'chip'     => 'Office & Contact',
				'keywords' => 'location, office, address, bagbazar, phone, whatsapp, contact, map',
				'answer'   => 'Purple House, 2nd Floor, Bagbazar Road, Kathmandu. WhatsApp Business: +977 9768582326 | Direct: +977 9808628698 | info@khakehashi.com',
				'cta_text' => 'Contact Us',
				'cta_url'  => home_url( '/contact/' ),
			),
		),
	);
}

function kh_get_khakebot_settings() {
	$defaults = kh_get_khakebot_defaults();
	$saved    = get_option( 'kh_khakebot_settings', array() );
	if ( ! is_array( $saved ) ) {
		return $defaults;
	}

	return array(
		'enabled'             => isset( $saved['enabled'] ) ? (string) $saved['enabled'] : $defaults['enabled'],
		'show_education'      => isset( $saved['show_education'] ) ? (string) $saved['show_education'] : $defaults['show_education'],
		'show_travel'         => isset( $saved['show_travel'] ) ? (string) $saved['show_travel'] : $defaults['show_travel'],
		'show_maingate'       => isset( $saved['show_maingate'] ) ? (string) $saved['show_maingate'] : $defaults['show_maingate'],
		'show_bubble'         => isset( $saved['show_bubble'] ) ? (string) $saved['show_bubble'] : $defaults['show_bubble'],
		'bot_name'            => ! empty( $saved['bot_name'] ) ? (string) $saved['bot_name'] : $defaults['bot_name'],
		'bot_subtitle'        => ! empty( $saved['bot_subtitle'] ) ? (string) $saved['bot_subtitle'] : $defaults['bot_subtitle'],
		'mascot_icon'          => isset( $saved['mascot_icon'] ) ? (string) $saved['mascot_icon'] : '',
		'mascot_hover_icon'    => isset( $saved['mascot_hover_icon'] ) ? (string) $saved['mascot_hover_icon'] : '',
		'mascot_thinking_icon' => isset( $saved['mascot_thinking_icon'] ) ? (string) $saved['mascot_thinking_icon'] : '',
		'mascot_sad_icon'      => isset( $saved['mascot_sad_icon'] ) ? (string) $saved['mascot_sad_icon'] : '',
		'thought_lines'        => isset( $saved['thought_lines'] ) ? (string) $saved['thought_lines'] : "Confused which university fits?\nWant to learn a quick Japanese phrase?\nLooking for 2027 Japan intakes?\nWorried about JLPT or visas?",
		'ai_api_key'           => isset( $saved['ai_api_key'] ) ? (string) $saved['ai_api_key'] : '',
		'ai_model'            => ! empty( $saved['ai_model'] ) ? (string) $saved['ai_model'] : 'openai/gpt-oss-20b',
		'bubble_text'         => ! empty( $saved['bubble_text'] ) ? (string) $saved['bubble_text'] : $defaults['bubble_text'],
		'welcome_msg'         => ! empty( $saved['welcome_msg'] ) ? (string) $saved['welcome_msg'] : $defaults['welcome_msg'],
		'travel_bot_name'     => ! empty( $saved['travel_bot_name'] ) ? (string) $saved['travel_bot_name'] : $defaults['travel_bot_name'],
		'travel_bot_subtitle' => ! empty( $saved['travel_bot_subtitle'] ) ? (string) $saved['travel_bot_subtitle'] : $defaults['travel_bot_subtitle'],
		'travel_bubble_text'   => ! empty( $saved['travel_bubble_text'] ) ? (string) $saved['travel_bubble_text'] : $defaults['travel_bubble_text'],
		'travel_thought_lines' => isset( $saved['travel_thought_lines'] ) ? (string) $saved['travel_thought_lines'] : "Planning a school or college tour?\nCurious about Japan educational tours?\nNeed a custom group tour proposal?\nQuestions about tour safety & itinerary?",
		'travel_welcome_msg'   => ! empty( $saved['travel_welcome_msg'] ) ? (string) $saved['travel_welcome_msg'] : $defaults['travel_welcome_msg'],
		'travel_qa'           => ( ! empty( $saved['travel_qa'] ) && is_array( $saved['travel_qa'] ) ) ? $saved['travel_qa'] : $defaults['travel_qa'],
		'qa'                  => ( ! empty( $saved['qa'] ) && is_array( $saved['qa'] ) ) ? $saved['qa'] : $defaults['qa'],
	);
}

function kh_sanitize_khakebot_settings( $input ) {
	$defaults = kh_get_khakebot_defaults();
	if ( ! is_array( $input ) ) {
		return $defaults;
	}

	$clean = array(
		'enabled'             => ! empty( $input['enabled'] ) ? '1' : '0',
		'show_education'      => ! empty( $input['show_education'] ) ? '1' : '0',
		'show_travel'         => ! empty( $input['show_travel'] ) ? '1' : '0',
		'show_maingate'       => ! empty( $input['show_maingate'] ) ? '1' : '0',
		'show_bubble'         => ! empty( $input['show_bubble'] ) ? '1' : '0',
		'bot_name'            => isset( $input['bot_name'] ) ? sanitize_text_field( wp_unslash( $input['bot_name'] ) ) : $defaults['bot_name'],
		'bot_subtitle'        => isset( $input['bot_subtitle'] ) ? sanitize_text_field( wp_unslash( $input['bot_subtitle'] ) ) : $defaults['bot_subtitle'],
		'mascot_icon'          => isset( $input['mascot_icon'] ) ? esc_url_raw( trim( (string) wp_unslash( $input['mascot_icon'] ) ) ) : '',
		'mascot_hover_icon'    => isset( $input['mascot_hover_icon'] ) ? esc_url_raw( trim( (string) wp_unslash( $input['mascot_hover_icon'] ) ) ) : '',
		'mascot_thinking_icon' => isset( $input['mascot_thinking_icon'] ) ? esc_url_raw( trim( (string) wp_unslash( $input['mascot_thinking_icon'] ) ) ) : '',
		'mascot_sad_icon'      => isset( $input['mascot_sad_icon'] ) ? esc_url_raw( trim( (string) wp_unslash( $input['mascot_sad_icon'] ) ) ) : '',
		'thought_lines'        => isset( $input['thought_lines'] ) ? sanitize_textarea_field( wp_unslash( $input['thought_lines'] ) ) : "Confused which university fits?\nWant to learn a quick Japanese phrase?\nLooking for 2027 Japan intakes?\nWorried about JLPT or visas?",
		'ai_api_key'           => isset( $input['ai_api_key'] ) ? sanitize_text_field( trim( (string) wp_unslash( $input['ai_api_key'] ) ) ) : '',
		'ai_model'            => isset( $input['ai_model'] ) && '' !== trim( (string) $input['ai_model'] ) ? sanitize_text_field( trim( (string) wp_unslash( $input['ai_model'] ) ) ) : 'openai/gpt-oss-20b',
		'bubble_text'         => isset( $input['bubble_text'] ) ? sanitize_text_field( wp_unslash( $input['bubble_text'] ) ) : $defaults['bubble_text'],
		'welcome_msg'         => isset( $input['welcome_msg'] ) ? sanitize_textarea_field( wp_unslash( $input['welcome_msg'] ) ) : $defaults['welcome_msg'],
		'travel_bot_name'     => isset( $input['travel_bot_name'] ) && '' !== trim( (string) $input['travel_bot_name'] ) ? sanitize_text_field( wp_unslash( $input['travel_bot_name'] ) ) : $defaults['travel_bot_name'],
		'travel_bot_subtitle' => isset( $input['travel_bot_subtitle'] ) && '' !== trim( (string) $input['travel_bot_subtitle'] ) ? sanitize_text_field( wp_unslash( $input['travel_bot_subtitle'] ) ) : $defaults['travel_bot_subtitle'],
		'travel_bubble_text'   => isset( $input['travel_bubble_text'] ) && '' !== trim( (string) $input['travel_bubble_text'] ) ? sanitize_text_field( wp_unslash( $input['travel_bubble_text'] ) ) : $defaults['travel_bubble_text'],
		'travel_thought_lines' => isset( $input['travel_thought_lines'] ) ? sanitize_textarea_field( wp_unslash( $input['travel_thought_lines'] ) ) : "Planning a school or college tour?\nCurious about Japan educational tours?\nNeed a custom group tour proposal?\nQuestions about tour safety & itinerary?",
		'travel_welcome_msg'   => isset( $input['travel_welcome_msg'] ) && '' !== trim( (string) $input['travel_welcome_msg'] ) ? sanitize_textarea_field( wp_unslash( $input['travel_welcome_msg'] ) ) : $defaults['travel_welcome_msg'],
		'travel_qa'           => $defaults['travel_qa'],
		'qa'                  => array(),
	);

	if ( isset( $input['qa_json'] ) && is_string( $input['qa_json'] ) ) {
		$decoded = json_decode( wp_unslash( $input['qa_json'] ), true );
		if ( is_array( $decoded ) ) {
			foreach ( $decoded as $row ) {
				if ( ! is_array( $row ) ) {
					continue;
				}
				$chip = isset( $row['chip'] ) ? trim( sanitize_text_field( $row['chip'] ) ) : '';
				$ans  = isset( $row['answer'] ) ? trim( sanitize_textarea_field( $row['answer'] ) ) : '';
				if ( '' === $chip && '' === $ans ) {
					continue;
				}
				$clean['qa'][] = array(
					'chip'     => $chip,
					'keywords' => isset( $row['keywords'] ) ? sanitize_text_field( $row['keywords'] ) : '',
					'answer'   => $ans,
					'cta_text' => isset( $row['cta_text'] ) ? sanitize_text_field( $row['cta_text'] ) : '',
					'cta_url'  => isset( $row['cta_url'] ) ? esc_url_raw( $row['cta_url'] ) : '',
				);
			}
		}
	}

	if ( empty( $clean['qa'] ) ) {
		$clean['qa'] = $defaults['qa'];
	}

	delete_transient( 'kh_khakebot_site_index_v1' );
	delete_transient( 'kh_khakebot_site_index_v2_education' );
	delete_transient( 'kh_khakebot_site_index_v2_travel' );
	delete_transient( 'kh_khakebot_site_index_v2_maingate' );
	return $clean;
}

/* ============================================================================
 * 2. LIVE WEBSITE KNOWLEDGE INDEX (SEPARATE PER SITE: EDUCATION VS TRAVEL)
 * ============================================================================ */

function kh_build_khakebot_site_knowledge( $scope = 'education' ) {
	$scope  = in_array( $scope, array( 'education', 'travel', 'maingate' ), true ) ? $scope : 'education';
	$t_key  = 'kh_khakebot_site_index_v2_' . $scope;
	$cached = get_transient( $t_key );
	if ( is_array( $cached ) ) {
		return $cached;
	}

	$index       = array();
	$include_edu = ( 'education' === $scope || 'maingate' === $scope );
	$include_trv = ( 'travel' === $scope || 'maingate' === $scope );

	if ( $include_edu ) {
	// 1. Live Language Classes from Edu Trust settings.
	if ( function_exists( 'kh_get_edu_trust_settings' ) ) {
		$edu = kh_get_edu_trust_settings();
		if ( ! empty( $edu['lang_classes'] ) && is_array( $edu['lang_classes'] ) ) {
			foreach ( $edu['lang_classes'] as $cls ) {
				$title = trim( ( $cls['level'] ?? '' ) . ' ' . ( $cls['title'] ?? '' ) );
				if ( '' === $title ) {
					continue;
				}
				$index[] = array(
					'title'    => $title,
					'keywords' => strtolower( $title . ' language class batch shift duration ' . ( $cls['highlights'] ?? '' ) ),
					'answer'   => sprintf(
						'%s (%s | Shifts: %s). %s',
						$title,
						$cls['duration'] ?? 'Flexible',
						$cls['shift'] ?? 'Morning/Day/Evening',
						$cls['highlights'] ?? ''
					),
					'cta_text' => 'Book Demo Class',
					'cta_url'  => home_url( '/education/#language-classes' ),
				);
			}
		}

		// 2. Live Japan Intakes from Edu Trust settings.
		if ( ! empty( $edu['intakes'] ) && is_array( $edu['intakes'] ) ) {
			foreach ( $edu['intakes'] as $in ) {
				$name = trim( (string) ( $in['name'] ?? '' ) );
				if ( '' === $name ) {
					continue;
				}
				$index[] = array(
					'title'    => $name,
					'keywords' => strtolower( $name . ' intake deadline apply ' . ( $in['status'] ?? '' ) . ' ' . ( $in['deadline'] ?? '' ) ),
					'answer'   => sprintf(
						'%s [%s — %s]: %s',
						$name,
						$in['status'] ?? 'Open',
						$in['deadline'] ?? 'Contact for deadline',
						$in['note'] ?? ''
					),
					'cta_text' => 'Apply Now',
					'cta_url'  => home_url( '/apply/' ),
				);
			}
		}
	}

	// 3. Live Education FAQs (`faq` CPT).
	$edu_faqs = get_posts( array( 'post_type' => 'faq', 'posts_per_page' => 25, 'post_status' => 'publish' ) );
	foreach ( $edu_faqs as $f ) {
		$ans = function_exists( 'kh_get_field' ) ? kh_get_field( 'faq_answer', $f->ID, '' ) : get_post_meta( $f->ID, 'faq_answer', true );
		if ( '' === trim( (string) $ans ) ) {
			continue;
		}
		$index[] = array(
			'title'    => $f->post_title,
			'keywords' => strtolower( $f->post_title . ' ' . wp_strip_all_tags( (string) $ans ) ),
			'answer'   => wp_trim_words( wp_strip_all_tags( (string) $ans ), 45, '...' ),
			'cta_text' => 'See Education FAQs',
			'cta_url'  => home_url( '/education/#faq' ),
		);
	}

	}

	// 4. Live Travel FAQs (`travel_faq` CPT) — Travel & Main Gate only.
	if ( $include_trv && function_exists( 'kh_get_travel_faqs' ) ) {
		$t_faqs     = kh_get_travel_faqs( array( 'context' => 'all' ) );
		$seen_tfaqs = array();
		$t_added    = 0;
		foreach ( $t_faqs as $tf ) {
			$q_txt = trim( wp_strip_all_tags( (string) ( $tf['question'] ?? '' ) ) );
			$a_txt = trim( wp_strip_all_tags( (string) ( $tf['answer'] ?? '' ) ) );
			if ( '' === $q_txt || '' === $a_txt ) {
				continue;
			}
			$q_key = strtolower( $q_txt );
			if ( isset( $seen_tfaqs[ $q_key ] ) ) {
				continue;
			}
			$seen_tfaqs[ $q_key ] = true;
			$index[]              = array(
				'title'    => $q_txt,
				'keywords' => strtolower( $q_txt . ' tour travel ' . $a_txt ),
				'answer'   => wp_trim_words( $a_txt, 45, '...' ),
				'cta_text' => 'Tour Resources & FAQs',
				'cta_url'  => home_url( '/resources/' ),
			);
			$t_added++;
			if ( $t_added >= 20 ) {
				break;
			}
		}
	}

	// 5. Live Travel Destinations (`destination` CPT — Tokyo, Osaka, Kyoto, etc.) — Travel & Main Gate only.
	$dests = $include_trv ? get_posts( array( 'post_type' => 'destination', 'posts_per_page' => 20, 'post_status' => 'publish' ) ) : array();
	foreach ( $dests as $d ) {
		$desc = trim( wp_strip_all_tags( (string) $d->post_excerpt ) );
		if ( '' === $desc && function_exists( 'kh_get_field' ) ) {
			$desc = trim( wp_strip_all_tags( (string) kh_get_field( 'hero_subtitle', $d->ID, '' ) ) );
		}
		if ( '' === $desc ) {
			$desc = 'Explore our structured educational tour itinerary for ' . $d->post_title . ' with vetted accommodation and local Japan coordinators.';
		}
		$index[] = array(
			'title'    => $d->post_title . ' Educational Tour',
			'keywords' => strtolower( $d->post_title . ' destination tour itinerary japan ' . $desc ),
			'answer'   => wp_trim_words( $desc, 40, '...' ),
			'cta_text' => 'View ' . $d->post_title . ' Itinerary',
			'cta_url'  => get_permalink( $d->ID ),
		);
	}

	if ( $include_trv ) {
		$t_partners = get_posts( array( 'post_type' => 'travel_partner', 'posts_per_page' => 25, 'post_status' => 'publish' ) );
		if ( ! empty( $t_partners ) ) {
			$tp_names = array();
			foreach ( $t_partners as $tpr ) {
				$tp_names[] = $tpr->post_title;
			}
			$index[] = array(
				'title'    => 'Educational Tour Partners',
				'keywords' => 'partner partners school college institution tour travel',
				'answer'   => 'Khakehashi Educational Tours works with trusted partner institutions including: ' . implode( ', ', $tp_names ) . '.',
				'cta_text' => 'View Programmes',
				'cta_url'  => home_url( '/programmes/' ),
			);
		}
		$t_team = get_posts( array( 'post_type' => 'travel_team', 'posts_per_page' => 20, 'post_status' => 'publish' ) );
		if ( ! empty( $t_team ) ) {
			$tt_names = array();
			foreach ( $t_team as $tt ) {
				$tt_names[] = $tt->post_title;
			}
			$index[] = array(
				'title'    => 'Educational Tours Team',
				'keywords' => 'team coordinator coordinators guide staff travel tour',
				'answer'   => 'Our Educational Tours team & Japan coordinators include: ' . implode( ', ', $tt_names ) . '.',
				'cta_text' => 'About Our Tours',
				'cta_url'  => home_url( '/travel-about/' ),
			);
		}
	}

	if ( $include_edu ) {
	// 6. Live Education Services (`services` CPT).
	$svcs = get_posts( array( 'post_type' => 'services', 'posts_per_page' => 15, 'post_status' => 'publish' ) );
	foreach ( $svcs as $sv ) {
		$h = function_exists( 'kh_get_field' ) ? kh_get_field( 'service_heading', $sv->ID, $sv->post_title ) : $sv->post_title;
		$p = function_exists( 'kh_get_field' ) ? kh_get_field( 'service_paragraph', $sv->ID, '' ) : '';
		if ( '' === trim( (string) $p ) ) {
			$p = wp_strip_all_tags( (string) $sv->post_content );
		}
		$index[] = array(
			'title'    => (string) $h,
			'keywords' => strtolower( $h . ' service consultancy ' . $p ),
			'answer'   => wp_trim_words( wp_strip_all_tags( (string) $p ?: $h ), 40, '...' ),
			'cta_text' => 'Our Services',
			'cta_url'  => home_url( '/services/' ),
		);
	}

	// 7. Live Study Cities (`edu_city` CPT).
	$cities = get_posts( array( 'post_type' => 'edu_city', 'posts_per_page' => 20, 'post_status' => 'publish' ) );
	foreach ( $cities as $c ) {
		$cd = get_post_meta( $c->ID, '_kh_ec_desc', true ) ?: $c->post_excerpt;
		$index[] = array(
			'title'    => 'Study in ' . $c->post_title,
			'keywords' => strtolower( $c->post_title . ' study city japan ' . $cd ),
			'answer'   => wp_trim_words( wp_strip_all_tags( (string) $cd ?: ( 'Study in ' . $c->post_title . ', Japan with Khakehashi.' ) ), 40, '...' ),
			'cta_text' => 'Study Destinations',
			'cta_url'  => home_url( '/education/#cities' ),
		);
	}

	// 8. Live Education Team (`team` CPT) — Summary + Individual Members.
	$team_posts = get_posts( array( 'post_type' => 'team', 'posts_per_page' => 30, 'post_status' => 'publish', 'orderby' => 'menu_order date', 'order' => 'ASC' ) );
	if ( ! empty( $team_posts ) ) {
		$team_names = array();
		foreach ( $team_posts as $tm ) {
			$t_name = function_exists( 'kh_get_field' ) ? ( kh_get_field( 'team_name', $tm->ID, '' ) ?: $tm->post_title ) : $tm->post_title;
			$role   = function_exists( 'kh_get_field' ) ? ( kh_get_field( 'team_position', $tm->ID, '' ) ?: kh_get_field( 'role', $tm->ID, '' ) ) : get_post_meta( $tm->ID, 'team_position', true );
			if ( '' === $role && function_exists( 'kh_get_field' ) ) {
				$role = kh_get_field( 'designation', $tm->ID, '' ) ?: kh_get_field( 'position', $tm->ID, '' );
			}
			$bio = wp_strip_all_tags( (string) $tm->post_content );
			$label = $t_name . ( $role ? ' (' . $role . ')' : '' );
			$team_names[] = $label;

			$index[] = array(
				'title'    => $t_name,
				'keywords' => strtolower( $t_name . ' ' . $role . ' team member staff counselor ceo teacher ' . $bio ),
				'answer'   => $label . ( $bio ? ' — ' . wp_trim_words( $bio, 35, '...' ) : ' is part of the Khakehashi Education Consultancy team.' ),
				'cta_text' => 'Meet Our Team',
				'cta_url'  => home_url( '/about/' ),
			);
		}
		$index[] = array(
			'title'    => 'Our Team Members',
			'keywords' => 'team member members staff counselor teacher ceo founder who ko xa cha ko-ko',
			'answer'   => 'Our Khakehashi Education team includes: ' . implode( ', ', $team_names ) . '.',
			'cta_text' => 'About & Team',
			'cta_url'  => home_url( '/about/' ),
		);
	}

	// 9. Study Programs, Language Courses, Vocational Programs & Scholarships.
	foreach ( array(
		'study_program'      => array( 'Study Program', '/study-in-japan/' ),
		'language_course'    => array( 'Language Course', '/study-in-japan/' ),
		'vocational_program' => array( 'Vocational Program', '/study-in-japan/' ),
		'scholarship'        => array( 'Scholarship', '/study-in-japan/' ),
		'work_visa'          => array( 'Work Visa', '/work-in-japan/' ),
		'ssw_sector'         => array( 'SSW Sector', '/work-in-japan/' ),
		'titp_sector'        => array( 'TITP Sector', '/work-in-japan/' ),
	) as $pt => $meta ) {
		$items = get_posts( array( 'post_type' => $pt, 'posts_per_page' => 25, 'post_status' => 'publish' ) );
		foreach ( $items as $it ) {
			$txt = wp_strip_all_tags( (string) $it->post_content );
			$index[] = array(
				'title'    => $it->post_title,
				'keywords' => strtolower( $it->post_title . ' ' . $meta[0] . ' ' . $txt ),
				'answer'   => $it->post_title . ( $txt ? ': ' . wp_trim_words( $txt, 38, '...' ) : ' (' . $meta[0] . ')' ),
				'cta_text' => 'View Details',
				'cta_url'  => home_url( $meta[1] ),
			);
		}
	}

	// 10. Education Partner Schools (`edu_partner` CPT).
	$partners = get_posts( array( 'post_type' => 'edu_partner', 'posts_per_page' => 25, 'post_status' => 'publish' ) );
	if ( ! empty( $partners ) ) {
		$p_names = array();
		foreach ( $partners as $pr ) {
			$city = get_post_meta( $pr->ID, '_kh_ep_city', true );
			$p_names[] = $pr->post_title . ( $city ? ' (' . $city . ')' : '' );
		}
		$index[] = array(
			'title'    => 'Partner Schools & Institutions',
			'keywords' => 'partner partners school university college institution tie-up',
			'answer'   => 'Our partner institutions in Japan include: ' . implode( ', ', $p_names ) . '.',
			'cta_text' => 'View Partners',
			'cta_url'  => home_url( '/education/' ),
		);
	}

	// 11. About Page & CEO Message fallback.
	$about_page = get_page_by_path( 'about' );
	if ( $about_page ) {
		$who = function_exists( 'kh_get_field' ) ? kh_get_field( 'who_paragraph', $about_page->ID, '' ) : '';
		$ceo = function_exists( 'kh_get_field' ) ? kh_get_field( 'ceo_message', $about_page->ID, '' ) : '';
		if ( '' !== trim( (string) $who ) ) {
			$index[] = array(
				'title'    => 'About Khakehashi Education',
				'keywords' => 'about khakehashi who we are company consultancy background history',
				'answer'   => wp_trim_words( wp_strip_all_tags( (string) $who ), 45, '...' ),
				'cta_text' => 'Read About Us',
				'cta_url'  => home_url( '/about/' ),
			);
		}
		if ( '' !== trim( (string) $ceo ) ) {
			$index[] = array(
				'title'    => 'CEO Message',
				'keywords' => 'ceo message founder director leadership',
				'answer'   => wp_trim_words( wp_strip_all_tags( (string) $ceo ), 45, '...' ),
				'cta_text' => 'Read CEO Message',
				'cta_url'  => home_url( '/about/#ceo-message' ),
			);
		}
	}

	} // end if ( $include_edu )

	set_transient( $t_key, $index, HOUR_IN_SECONDS );
	return $index;
}

function kh_flush_khakebot_index() {
	delete_transient( 'kh_khakebot_site_index_v1' );
	delete_transient( 'kh_khakebot_site_index_v2_education' );
	delete_transient( 'kh_khakebot_site_index_v2_travel' );
	delete_transient( 'kh_khakebot_site_index_v2_maingate' );
}
add_action( 'save_post', 'kh_flush_khakebot_index' );

/* ============================================================================
 * 3. ADMIN PAGE (`WP Admin → KhakeBot`)
 * ============================================================================ */

function kh_register_khakebot_admin() {
	add_menu_page(
		'KhakeBot',
		'KhakeBot',
		'edit_pages',
		'kh-khakebot',
		'kh_render_khakebot_admin_page',
		'dashicons-format-chat',
		30
	);
}
add_action( 'admin_menu', 'kh_register_khakebot_admin' );

add_filter(
	'option_page_capability_kh_khakebot_group',
	function () {
		return 'edit_pages';
	}
);

function kh_register_khakebot_setting_init() {
	register_setting(
		'kh_khakebot_group',
		'kh_khakebot_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'kh_sanitize_khakebot_settings',
			'default'           => kh_get_khakebot_defaults(),
		)
	);
}
add_action( 'admin_init', 'kh_register_khakebot_setting_init' );

function kh_khakebot_admin_scripts( $hook ) {
	if ( 'toplevel_page_kh-khakebot' === $hook ) {
		wp_enqueue_media();
	}
}
add_action( 'admin_enqueue_scripts', 'kh_khakebot_admin_scripts' );

function kh_render_khakebot_admin_page() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		return;
	}
	$s          = kh_get_khakebot_settings();
	$site_index = kh_build_khakebot_site_knowledge();
	?>
	<div class="wrap">
		<h1>KhakeBot — Compact Smart Assistant &amp; Mascot Settings</h1>
		<p class="description">Automatically answers using <strong><?php echo (int) count( $site_index ); ?> live items</strong> indexed from your website (Language Classes, Intakes, FAQs, Services, Study Cities &amp; Travel Destinations) plus your custom Q&amp;A topics below.</p>

		<form method="post" action="options.php" style="max-width:980px;margin-top:16px;">
			<?php settings_fields( 'kh_khakebot_group' ); ?>

			<div style="background:#fff;border:1px solid #ccd0d4;border-radius:6px;padding:18px 22px;margin-bottom:18px;">
				<table class="form-table">
					<tr>
						<th>Visibility Controls</th>
						<td>
							<label style="display:block;margin-bottom:8px;">
								<input type="checkbox" name="kh_khakebot_settings[enabled]" value="1" <?php checked( $s['enabled'], '1' ); ?> />
								<strong>Enable KhakeBot (Master Switch)</strong>
							</label>
							<label style="display:inline-block;margin-right:16px;">
								<input type="checkbox" name="kh_khakebot_settings[show_education]" value="1" <?php checked( $s['show_education'], '1' ); ?> />
								Education Site
							</label>
							<label style="display:inline-block;margin-right:16px;">
								<input type="checkbox" name="kh_khakebot_settings[show_travel]" value="1" <?php checked( $s['show_travel'], '1' ); ?> />
								Educational Tours Site
							</label>
							<label style="display:inline-block;margin-right:16px;">
								<input type="checkbox" name="kh_khakebot_settings[show_maingate]" value="1" <?php checked( $s['show_maingate'], '1' ); ?> />
								Main Gate Portal
							</label>
							<label style="display:block;margin-top:8px;">
								<input type="checkbox" name="kh_khakebot_settings[show_bubble]" value="1" <?php checked( $s['show_bubble'], '1' ); ?> />
								Show compact greeting tip next to icon (dismissible by visitor)
							</label>
						</td>
					</tr>
					<tr>
						<th><label for="kh_bot_name">Bot / Mascot Name</label></th>
						<td><input type="text" id="kh_bot_name" name="kh_khakebot_settings[bot_name]" value="<?php echo esc_attr( $s['bot_name'] ); ?>" class="regular-text" /></td>
					</tr>
					<tr>
						<th><label for="kh_bot_sub">Bot Subtitle</label></th>
						<td><input type="text" id="kh_bot_sub" name="kh_khakebot_settings[bot_subtitle]" value="<?php echo esc_attr( $s['bot_subtitle'] ); ?>" class="regular-text" /></td>
					</tr>
					<tr>
						<th><label for="kh_bot_icon">Mascot / Logo Icon (Khake-chan)</label></th>
						<td>
							<div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
								<input type="url" id="kh_bot_icon" name="kh_khakebot_settings[mascot_icon]" value="<?php echo esc_url( $s['mascot_icon'] ); ?>" class="regular-text" style="width:65%;" placeholder="Upload Khake-chan PNG/SVG or leave blank for default" />
								<button type="button" class="button" id="kh-bot-pick-icon">Upload / Choose Mascot</button>
							</div>
						</td>
					</tr>
					<tr>
						<th><label for="kh_bot_hover_icon">Mascot Hover Image (Smiling)</label></th>
						<td>
							<div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
								<input type="url" id="kh_bot_hover_icon" name="kh_khakebot_settings[mascot_hover_icon]" value="<?php echo esc_url( $s['mascot_hover_icon'] ); ?>" class="regular-text" style="width:65%;" placeholder="Upload smiling Khake-chan PNG (shown on hover)" />
								<button type="button" class="button" id="kh-bot-pick-hover-icon">Upload / Choose Smiling</button>
							</div>
						</td>
					</tr>
					<tr>
						<th><label for="kh_bot_bubble">Compact Tip Text</label></th>
						<td><input type="text" id="kh_bot_bubble" name="kh_khakebot_settings[bubble_text]" value="<?php echo esc_attr( $s['bubble_text'] ); ?>" class="regular-text" /></td>
					</tr>
					<tr>
						<th><label for="kh_bot_thoughts">Occasional Thought Bubble Lines</label></th>
						<td>
							<textarea id="kh_bot_thoughts" name="kh_khakebot_settings[thought_lines]" rows="4" style="width:100%;" placeholder="One thought per line..."><?php echo esc_textarea( $s['thought_lines'] ); ?></textarea>
							<p class="description">One thought per line. Khake-chan shows these occasionally with matching expressions &amp; seasonal styling.</p>
						</td>
					</tr>
					<tr>
						<th><label for="kh_bot_welcome">Education Welcome Message</label></th>
						<td><textarea id="kh_bot_welcome" name="kh_khakebot_settings[welcome_msg]" rows="2" style="width:100%;"><?php echo esc_textarea( $s['welcome_msg'] ); ?></textarea></td>
					</tr>
					<tr>
						<th><label for="kh_bot_api_key">AI API Key (Groq)</label></th>
						<td>
							<input type="password" id="kh_bot_api_key" name="kh_khakebot_settings[ai_api_key]" value="<?php echo esc_attr( $s['ai_api_key'] ); ?>" class="regular-text" autocomplete="off" placeholder="gsk_..." />
							<p class="description">Powers smart AI replies in KhakeBot using your live website data.</p>
						</td>
					</tr>
					<tr>
						<th><label for="kh_bot_api_model">AI Model</label></th>
						<td>
							<input type="text" id="kh_bot_api_model" name="kh_khakebot_settings[ai_model]" value="<?php echo esc_attr( $s['ai_model'] ); ?>" class="regular-text" />
						</td>
					</tr>
				</table>
			</div>

			<div style="background:#fff;border:1px solid #ccd0d4;border-radius:6px;padding:18px 22px;margin-bottom:18px;">
				<h2 style="margin-top:0;font-size:16px;">Educational Tours Bot (Separate Travel Assistant)</h2>
				<p class="description">On the Travel website, KhakeBot automatically switches to Travel-only answers (Programmes, Destinations, Safety, Proposals) and Travel WhatsApp.</p>
				<table class="form-table">
					<tr>
						<th><label for="kh_tbot_name">Travel Bot Name</label></th>
						<td><input type="text" id="kh_tbot_name" name="kh_khakebot_settings[travel_bot_name]" value="<?php echo esc_attr( $s['travel_bot_name'] ); ?>" class="regular-text" /></td>
					</tr>
					<tr>
						<th><label for="kh_tbot_sub">Travel Bot Subtitle</label></th>
						<td><input type="text" id="kh_tbot_sub" name="kh_khakebot_settings[travel_bot_subtitle]" value="<?php echo esc_attr( $s['travel_bot_subtitle'] ); ?>" class="regular-text" /></td>
					</tr>
					<tr>
						<th><label for="kh_tbot_thoughts">Travel Thought Bubble Lines</label></th>
						<td>
							<textarea id="kh_tbot_thoughts" name="kh_khakebot_settings[travel_thought_lines]" rows="4" style="width:100%;" placeholder="One travel thought per line..."><?php echo esc_textarea( $s['travel_thought_lines'] ); ?></textarea>
							<p class="description">Shown only on Educational Tours pages (one thought per line).</p>
						</td>
					</tr>
					<tr>
						<th><label for="kh_tbot_bubble">Travel Tip Text</label></th>
						<td><input type="text" id="kh_tbot_bubble" name="kh_khakebot_settings[travel_bubble_text]" value="<?php echo esc_attr( $s['travel_bubble_text'] ); ?>" class="regular-text" /></td>
					</tr>
					<tr>
						<th><label for="kh_tbot_welcome">Travel Welcome Message</label></th>
						<td><textarea id="kh_tbot_welcome" name="kh_khakebot_settings[travel_welcome_msg]" rows="2" style="width:100%;"><?php echo esc_textarea( $s['travel_welcome_msg'] ); ?></textarea></td>
					</tr>
				</table>
			</div>

			<div style="background:#fff;border:1px solid #ccd0d4;border-radius:6px;padding:18px 22px;">
				<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
					<div>
						<h2 style="margin:0;font-size:16px;">Custom Quick-Reply Topics &amp; Overrides</h2>
						<p class="description" style="margin:2px 0 0;">Quick buttons shown inside KhakeBot. Live website FAQs, Destinations, Classes &amp; Intakes are also searched automatically.</p>
					</div>
					<button type="button" class="button button-secondary" id="kh-add-qa">+ Add Q&amp;A Topic</button>
				</div>
				<div id="kh-qa-rows"></div>
				<input type="hidden" name="kh_khakebot_settings[qa_json]" id="kh-qa-json" value="<?php echo esc_attr( wp_json_encode( $s['qa'] ) ); ?>" />
			</div>

			<?php submit_button( 'Save KhakeBot Settings' ); ?>
		</form>
	</div>
	<script>
	jQuery(function($){
		$('#kh-bot-pick-icon').on('click', function(e){
			e.preventDefault();
			var frame = wp.media({ title: 'Select Mascot / Logo Icon', button: { text: 'Use as Mascot Icon' }, multiple: false });
			frame.on('select', function(){
				var att = frame.state().get('selection').first().toJSON();
				if (att && att.url) $('#kh_bot_icon').val(att.url);
			});
			frame.open();
		});
		$('#kh-bot-pick-hover-icon').on('click', function(e){
			e.preventDefault();
			var frame = wp.media({ title: 'Select Smiling Mascot Hover Image', button: { text: 'Use as Hover Image' }, multiple: false });
			frame.on('select', function(){
				var att = frame.state().get('selection').first().toJSON();
				if (att && att.url) $('#kh_bot_hover_icon').val(att.url);
			});
			frame.open();
		});
	});
	(function(){
		var wrap = document.getElementById('kh-qa-rows');
		var input = document.getElementById('kh-qa-json');
		var rows = [];
		try { rows = JSON.parse(input.value || '[]'); } catch(e) { rows = []; }

		function esc(v){ return (v||'').replace(/&/g,'&amp;').replace(/"/g,'&quot;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }
		function sync(){ input.value = JSON.stringify(rows); }
		function render(){
			wrap.innerHTML = '';
			rows.forEach(function(r, i){
				var card = document.createElement('div');
				card.style.cssText = 'border:1px solid #dcdcde;border-radius:6px;padding:12px 14px;margin-bottom:10px;background:#f9f9fb;';
				card.innerHTML =
					'<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">' +
						'<strong>Topic #' + (i+1) + '</strong>' +
						'<button type="button" class="button-link-delete kh-del-qa" data-i="'+i+'">Remove</button>' +
					'</div>' +
					'<div style="display:grid;grid-template-columns:1fr 2fr;gap:8px;margin-bottom:8px;">' +
						'<input type="text" placeholder="Quick Button Label" value="'+esc(r.chip)+'" data-k="chip" data-i="'+i+'" />' +
						'<input type="text" placeholder="Keywords (comma separated)" value="'+esc(r.keywords)+'" data-k="keywords" data-i="'+i+'" />' +
					'</div>' +
					'<textarea rows="2" style="width:100%;margin-bottom:8px;" placeholder="Reply Answer" data-k="answer" data-i="'+i+'">'+esc(r.answer)+'</textarea>' +
					'<div style="display:grid;grid-template-columns:1fr 2fr;gap:8px;">' +
						'<input type="text" placeholder="Optional Link Label" value="'+esc(r.cta_text)+'" data-k="cta_text" data-i="'+i+'" />' +
						'<input type="url" placeholder="Optional Link URL" value="'+esc(r.cta_url)+'" data-k="cta_url" data-i="'+i+'" />' +
					'</div>';
				wrap.appendChild(card);
			});
			sync();
		}

		wrap.addEventListener('input', function(e){
			var el = e.target;
			if (el.dataset && el.dataset.k) {
				rows[parseInt(el.dataset.i, 10)][el.dataset.k] = el.value;
				sync();
			}
		});
		wrap.addEventListener('click', function(e){
			if (e.target.classList.contains('kh-del-qa')) {
				rows.splice(parseInt(e.target.dataset.i, 10), 1);
				render();
			}
		});
		document.getElementById('kh-add-qa').addEventListener('click', function(){
			rows.push({ chip: 'New Topic', keywords: '', answer: '', cta_text: '', cta_url: '' });
			render();
		});
		render();
	})();
	</script>
	<?php
}

/* ============================================================================
 * 4. COMPACT FIXED-SIZE FRONT-END KHAKEBOT WIDGET
 * ============================================================================ */

function kh_render_khakebot_widget() {
	$s = kh_get_khakebot_settings();
	if ( '1' !== $s['enabled'] ) {
		return;
	}

	if ( is_front_page() ) {
		if ( '1' !== $s['show_maingate'] ) {
			return;
		}
	} elseif ( function_exists( 'kh_is_travel_template' ) && kh_is_travel_template() ) {
		if ( '1' !== $s['show_travel'] ) {
			return;
		}
	} else {
		if ( '1' !== $s['show_education'] ) {
			return;
		}
	}

	$is_travel  = ( function_exists( 'kh_is_travel_template' ) && kh_is_travel_template() );
	$scope      = is_front_page() ? 'maingate' : ( $is_travel ? 'travel' : 'education' );
	$accent     = $is_travel ? '#1a2d4f' : '#E84122';
	$accent2    = $is_travel ? '#2a6db5' : '#3B939B';
	$grad_css   = $is_travel
		? 'linear-gradient(135deg, #1a2d4f 0%, #2a6db5 65%, #3B939B 100%)'
		: 'linear-gradient(135deg, #1D3557 0%, #3B939B 38%, #E84122 76%, #F07F13 100%)';
	$icon_url          = $s['mascot_icon'];
	$hover_icon_url    = $s['mascot_hover_icon'];
	$thinking_icon_url = $s['mascot_thinking_icon'];
	$sad_icon_url      = $s['mascot_sad_icon'];
	$bot_name          = $is_travel ? $s['travel_bot_name'] : $s['bot_name'];
	$bot_sub    = $is_travel ? $s['travel_bot_subtitle'] : $s['bot_subtitle'];
	$bubble_txt = $is_travel ? $s['travel_bubble_text'] : $s['bubble_text'];
	$welcome    = $is_travel ? $s['travel_welcome_msg'] : $s['welcome_msg'];
	$qa_list    = $is_travel ? $s['travel_qa'] : $s['qa'];
	$site_index = kh_build_khakebot_site_knowledge( $scope );
	$tr_contact = ( $is_travel && function_exists( 'kh_get_site_contact' ) ) ? kh_get_site_contact() : array();
	$travel_wa  = ! empty( $tr_contact['whatsapp_number'] ) ? preg_replace( '/[^0-9]/', '', (string) $tr_contact['whatsapp_number'] ) : '9779747533190';

	// Detect active Season Animation for current site.
	$season_setting = get_option( 'current_season_setting', 'auto' );
	$season_sites   = get_option( 'kh_season_sites', array( 'maingate' => '1', 'education' => '1', 'travel' => '1' ) );
	$active_season  = 'off';
	if ( 'off' !== $season_setting && ! empty( $season_sites[ $scope ] ) ) {
		if ( 'auto' === $season_setting ) {
			$mo = (int) wp_date( 'n' );
			if ( $mo >= 3 && $mo <= 5 ) {
				$active_season = 'spring';
			} elseif ( $mo >= 6 && $mo <= 8 ) {
				$active_season = 'summer';
			} elseif ( $mo >= 9 && $mo <= 11 ) {
				$active_season = 'autumn';
			} else {
				$active_season = 'winter';
			}
		} else {
			$active_season = $season_setting;
		}
	}

	$thought_src  = $is_travel ? ( $s['travel_thought_lines'] ?? '' ) : ( $s['thought_lines'] ?? '' );
	$raw_thoughts = preg_split( '/\r\n|\r|\n/', (string) $thought_src );
	$thoughts     = array();
	foreach ( $raw_thoughts as $tl ) {
		$tl = trim( $tl );
		if ( '' === $tl ) {
			continue;
		}
		$mood = 'smiling';
		if ( preg_match( '/\b(confused|which|where|how|not sure|intake|choose|curious|planning|questions)\b/i', $tl ) ) {
			$mood = 'thinking';
		} elseif ( preg_match( '/\b(worried|stress|fail|hard|difficult|nervous)\b/i', $tl ) ) {
			$mood = 'sad';
		}
		$thoughts[] = array( 'text' => $tl, 'mood' => $mood );
	}
	if ( $is_travel ) {
		if ( 'winter' === $active_season ) {
			$thoughts[] = array( 'text' => 'Winter tour in Japan? Let’s plan it!', 'mood' => 'smiling' );
		} elseif ( 'spring' === $active_season ) {
			$thoughts[] = array( 'text' => 'Sakura season educational tour? 🌸', 'mood' => 'smiling' );
		} elseif ( 'autumn' === $active_season ) {
			$thoughts[] = array( 'text' => 'Autumn leaves tour in Kyoto?', 'mood' => 'thinking' );
		} elseif ( 'summer' === $active_season ) {
			$thoughts[] = array( 'text' => 'Summer group tour in Japan?', 'mood' => 'smiling' );
		}
	} else {
		if ( 'winter' === $active_season ) {
			$thoughts[] = array( 'text' => 'Snowy vibes! Ready for Japan intake?', 'mood' => 'smiling' );
			$thoughts[] = array( 'text' => 'Brrr, cozy onsen & study weather!', 'mood' => 'smiling' );
		} elseif ( 'spring' === $active_season ) {
			$thoughts[] = array( 'text' => 'Sakura season! April intake is iconic 🌸', 'mood' => 'smiling' );
		} elseif ( 'autumn' === $active_season ) {
			$thoughts[] = array( 'text' => 'Autumn leaves in Kyoto — October intake?', 'mood' => 'thinking' );
		} elseif ( 'summer' === $active_season ) {
			$thoughts[] = array( 'text' => 'Sunny Tokyo vibes — ready for Japan?', 'mood' => 'smiling' );
		}
	}
	if ( empty( $thoughts ) && ! empty( $bubble_txt ) ) {
		$thoughts[] = array( 'text' => $bubble_txt, 'mood' => 'smiling' );
	}
	?>
	<style>
		#khakebot-root {
			position: fixed;
			left: 16px;
			bottom: 16px;
			z-index: 10050;
			display: flex;
			flex-direction: column;
			align-items: flex-start;
			gap: 8px;
			font-family: inherit;
		}
		@media (min-width: 640px) {
			#khakebot-root {
				left: 22px;
				bottom: 22px;
			}
		}
		#khakebot-window {
			width: min(380px, calc(100vw - 28px));
			height: min(460px, calc(100dvh - 190px));
			background: #ffffff;
			border-radius: 20px;
			border: 1px solid #e2e8f0;
			box-shadow: 0 20px 48px rgba(15, 23, 42, 0.24);
			display: none;
			flex-direction: column;
			overflow: hidden;
		}
		#khakebot-window.kb-open {
			display: flex;
		}
		#khakebot-messages {
			flex: 1 1 0%;
			min-height: 0;
			overflow-y: auto;
			padding: 14px;
			background: #f8fafc;
			display: flex;
			flex-direction: column;
			gap: 10px;
		}
		#khakebot-chips {
			flex: 0 0 auto;
			max-height: 66px;
			overflow-y: auto;
			padding: 6px 10px;
			background: #ffffff;
			border-top: 1px solid #f1f5f9;
			display: flex;
			flex-wrap: wrap;
			gap: 5px;
		}
		#khakebot-launcher {
			width: 52px;
			height: 52px;
			border-radius: 9999px;
			border: 2.5px solid #ffffff;
			box-shadow: 0 8px 24px rgba(236, 71, 36, 0.35);
			display: flex;
			align-items: center;
			justify-content: center;
			cursor: pointer;
			overflow: hidden;
			transition: transform 0.2s ease;
			position: relative;
		}
		@keyframes khMascotIdle {
			0%, 100% { transform: translateY(0) rotate(0deg); }
			50% { transform: translateY(-4px) rotate(-1.5deg); }
		}
		@keyframes khMascotHappy {
			0% { transform: translateY(0) scale(1) rotate(0deg); }
			30% { transform: translateY(-9px) scale(1.13) rotate(-6deg); }
			60% { transform: translateY(-5px) scale(1.11) rotate(5deg); }
			80% { transform: translateY(-7px) scale(1.12) rotate(-2deg); }
			100% { transform: translateY(-4px) scale(1.1) rotate(0deg); }
		}
		#khakebot-launcher.has-mascot-img {
			width: 92px;
			height: 92px;
			border-radius: 0 !important;
			border: 0 !important;
			background: transparent !important;
			box-shadow: none !important;
			overflow: visible !important;
			filter: drop-shadow(0 6px 14px rgba(15, 23, 42, 0.22));
			animation: khMascotIdle 3.2s ease-in-out infinite;
		}
		#khakebot-launcher:hover,
		#khakebot-launcher:focus-visible {
			transform: scale(1.08);
		}
		#khakebot-launcher.has-mascot-img:hover,
		#khakebot-launcher.has-mascot-img:focus-visible {
			animation: khMascotHappy 0.48s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
			filter: drop-shadow(0 12px 20px rgba(232, 65, 34, 0.3));
		}
		#khakebot-launcher .kh-mascot-hover,
		#khakebot-launcher .kh-mascot-thinking,
		#khakebot-launcher .kh-mascot-sad {
			opacity: 0;
			transition: opacity 0.14s ease;
		}
		#khakebot-launcher.is-mood-thinking .kh-mascot-thinking,
		#khakebot-launcher.is-mood-sad .kh-mascot-sad,
		#khakebot-launcher:hover .kh-mascot-hover,
		#khakebot-launcher:focus-visible .kh-mascot-hover,
		#khakebot-launcher.is-chat-open .kh-mascot-hover {
			opacity: 1;
		}
		#khakebot-launcher.has-hover-img:hover .kh-mascot-default,
		#khakebot-launcher.has-hover-img:focus-visible .kh-mascot-default,
		#khakebot-launcher.has-hover-img.is-chat-open .kh-mascot-default,
		#khakebot-launcher.is-mood-thinking .kh-mascot-default,
		#khakebot-launcher.is-mood-sad .kh-mascot-default,
		#khakebot-launcher.is-mood-smiling .kh-mascot-default {
			opacity: 0;
		}
		#khakebot-launcher.is-mood-smiling .kh-mascot-hover {
			opacity: 1;
		}
		#khakebot-bubble {
			position: relative;
			display: none;
			align-items: center;
			gap: 8px;
			background: #ffffff;
			color: #1e293b;
			font-size: 12.5px;
			font-weight: 700;
			padding: 9px 14px;
			border-radius: 20px;
			box-shadow: 0 8px 22px rgba(15, 23, 42, 0.14);
			border: 1.5px solid #e2e8f0;
			max-width: 235px;
			opacity: 0;
			transform: translateY(6px) scale(0.95);
			transition: opacity 0.28s ease, transform 0.28s ease;
		}
		#khakebot-bubble.is-visible {
			display: flex;
			opacity: 1;
			transform: translateY(0) scale(1);
		}
		#khakebot-bubble::before,
		#khakebot-bubble::after {
			content: "";
			position: absolute;
			background: inherit;
			border: 1.5px solid inherit;
			border-radius: 50%;
			pointer-events: none;
		}
		#khakebot-bubble::before {
			width: 10px;
			height: 10px;
			left: -13px;
			bottom: 10px;
			border-color: inherit;
		}
		#khakebot-bubble::after {
			width: 6px;
			height: 6px;
			left: -21px;
			bottom: 6px;
			border-color: inherit;
		}
		#khakebot-bubble.is-season-winter {
			background: linear-gradient(180deg, #ffffff 0%, #f0f9ff 100%);
			border-color: #7dd3fc;
			box-shadow: inset 0 4px 0 #e0f2fe, 0 8px 22px rgba(14, 165, 233, 0.18);
		}
		#khakebot-bubble.is-season-spring {
			background: linear-gradient(180deg, #ffffff 0%, #fff1f5 100%);
			border-color: #f9a8d4;
		}
		#khakebot-bubble.is-season-autumn {
			background: linear-gradient(180deg, #ffffff 0%, #fffbeb 100%);
			border-color: #fdba74;
		}
		#khakebot-bubble.is-season-summer {
			background: linear-gradient(180deg, #ffffff 0%, #f0fdf4 100%);
			border-color: #86efac;
		}
	</style>

	<div id="khakebot-root" class="notranslate">
		<!-- Compact Fixed-Size Chat Window (280x360px) -->
		<div id="khakebot-window" role="dialog" aria-label="<?php echo esc_attr( $bot_name ); ?>">
			<!-- Header -->
			<div style="flex:0 0 auto;padding:12px 14px;color:#fff;display:flex;align-items:center;justify-content:space-between;gap:10px;background:<?php echo esc_attr( $grad_css ); ?>;">
				<div style="display:flex;align-items:center;gap:10px;min-width:0;">
					<?php if ( ! empty( $icon_url ) ) : ?>
						<img src="<?php echo esc_url( $icon_url ); ?>" alt="<?php echo esc_attr( $bot_name ); ?>" style="width:42px;height:42px;object-fit:contain;flex-shrink:0;filter:drop-shadow(0 2px 4px rgba(0,0,0,0.2));">
					<?php else : ?>
						<div style="width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,0.22);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
							<svg style="width:18px;height:18px;color:#fff;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
						</div>
					<?php endif; ?>
					<div style="min-width:0;">
						<div style="font-weight:800;font-size:15px;line-height:1.2;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?php echo esc_html( $bot_name ); ?></div>
						<div style="font-size:12px;opacity:0.92;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?php echo esc_html( $bot_sub ); ?></div>
					</div>
				</div>
				<button type="button" id="khakebot-close" aria-label="Close chat" style="background:rgba(255,255,255,0.16);border:0;border-radius:50%;width:30px;height:30px;color:#fff;font-size:20px;font-weight:700;line-height:1;cursor:pointer;display:flex;align-items:center;justify-content:center;">&times;</button>
			</div>

			<!-- Scrollable Fixed-Height Messages -->
			<div id="khakebot-messages"></div>

			<!-- Input Form -->
			<form id="khakebot-form" style="flex:0 0 auto;padding:12px;background:#fff;border-top:1px solid #e2e8f0;display:flex;align-items:center;gap:8px;">
				<input type="text" id="khakebot-input" placeholder="Ask about Japan study, visas, or Japanese..." autocomplete="off" style="flex:1;min-width:0;font-size:14px;padding:10px 14px;border-radius:12px;border:1px solid #cbd5e1;outline:none;" />
				<button type="submit" style="padding:10px 16px;border-radius:12px;border:0;color:#fff;font-size:13px;font-weight:700;cursor:pointer;background:<?php echo esc_attr( $accent ); ?>;">Send</button>
			</form>
		</div>

		<!-- Compact Launcher Row (dedicated bottom-left corner, never collides with right-side Social / Back-to-Top) -->
		<div style="display:flex;align-items:center;gap:8px;flex-direction:row;">
			<button type="button" id="khakebot-launcher" class="<?php echo ! empty( $icon_url ) ? 'has-mascot-img' : ''; ?><?php echo ! empty( $hover_icon_url ) ? ' has-hover-img' : ''; ?>" aria-label="Open <?php echo esc_attr( $bot_name ); ?>" style="background:<?php echo ! empty( $icon_url ) ? 'transparent' : esc_attr( $grad_css ); ?>;">
				<?php if ( ! empty( $icon_url ) ) : ?>
					<img src="<?php echo esc_url( $icon_url ); ?>" alt="<?php echo esc_attr( $bot_name ); ?>" class="kh-mascot-default" decoding="sync" style="width:100%;height:100%;object-fit:contain;display:block;">
					<?php if ( ! empty( $hover_icon_url ) ) : ?>
						<img src="<?php echo esc_url( $hover_icon_url ); ?>" alt="<?php echo esc_attr( $bot_name ); ?>" class="kh-mascot-hover" decoding="sync" style="position:absolute;inset:0;width:100%;height:100%;object-fit:contain;display:block;">
					<?php endif; ?>
					<?php if ( ! empty( $thinking_icon_url ) ) : ?>
						<img src="<?php echo esc_url( $thinking_icon_url ); ?>" alt="<?php echo esc_attr( $bot_name ); ?>" class="kh-mascot-thinking" decoding="sync" style="position:absolute;inset:0;width:100%;height:100%;object-fit:contain;display:block;">
					<?php endif; ?>
					<?php if ( ! empty( $sad_icon_url ) ) : ?>
						<img src="<?php echo esc_url( $sad_icon_url ); ?>" alt="<?php echo esc_attr( $bot_name ); ?>" class="kh-mascot-sad" decoding="sync" style="position:absolute;inset:0;width:100%;height:100%;object-fit:contain;display:block;">
					<?php endif; ?>
				<?php else : ?>
					<svg style="width:22px;height:22px;color:#fff;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
				<?php endif; ?>
			</button>

			<?php if ( '1' === $s['show_bubble'] && ! empty( $thoughts ) ) : ?>
				<div id="khakebot-bubble" class="is-season-<?php echo esc_attr( $active_season ); ?>">
					<button type="button" id="khakebot-bubble-open" style="background:transparent;border:0;color:inherit;font:inherit;cursor:pointer;padding:0;text-align:left;line-height:1.35;"><?php echo esc_html( $thoughts[0]['text'] ); ?></button>
					<button type="button" id="khakebot-bubble-close" aria-label="Hide tip" style="background:transparent;border:0;color:#94a3b8;font-size:15px;font-weight:700;cursor:pointer;padding:0 2px;line-height:1;flex-shrink:0;">&times;</button>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<script>
	(function(){
		var KB_QA = <?php echo wp_json_encode( $qa_list ); ?>;
		var KB_SITE = <?php echo wp_json_encode( $site_index ); ?>;
		var KB_WELCOME = <?php echo wp_json_encode( $welcome ); ?>;
		var KB_ACCENT = <?php echo wp_json_encode( $accent ); ?>;
		var KB_IS_TRAVEL = <?php echo $is_travel ? 'true' : 'false'; ?>;
		var KB_TRAVEL_WA = <?php echo wp_json_encode( $travel_wa ); ?>;
		var KB_AI_ON = <?php echo ! empty( $s['ai_api_key'] ) ? 'true' : 'false'; ?>;
		var KB_AJAX_URL = <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>;
		var KB_AI_NONCE = <?php echo wp_json_encode( wp_create_nonce( 'kh_khakebot_ai_nonce' ) ); ?>;
		var KB_SCOPE = <?php echo wp_json_encode( $scope ); ?>;
		var KB_ICON = <?php echo wp_json_encode( $icon_url ); ?>;
		var KB_HOVER_ICON = <?php echo wp_json_encode( $hover_icon_url ); ?>;
		var KB_THINK_ICON = <?php echo wp_json_encode( $thinking_icon_url ); ?>;
		var KB_SAD_ICON = <?php echo wp_json_encode( $sad_icon_url ); ?>;
		var KB_GRAD = <?php echo wp_json_encode( $grad_css ); ?>;
		var KB_BOT_NAME = <?php echo wp_json_encode( $bot_name ); ?>;
		var KB_THOUGHTS = <?php echo wp_json_encode( $thoughts ); ?>;
		var chatHistory = [];

		var win = document.getElementById('khakebot-window');
		var launcher = document.getElementById('khakebot-launcher');
		var closeBtn = document.getElementById('khakebot-close');
		var bubble = document.getElementById('khakebot-bubble');
		var bubbleOpen = document.getElementById('khakebot-bubble-open');
		var bubbleClose = document.getElementById('khakebot-bubble-close');
		var msgs = document.getElementById('khakebot-messages');
		var chips = document.getElementById('khakebot-chips');
		var form = document.getElementById('khakebot-form');
		var input = document.getElementById('khakebot-input');

		if (!win || !launcher) return;

		[KB_ICON, KB_HOVER_ICON, KB_THINK_ICON, KB_SAD_ICON].forEach(function(u){
			if (u) { var im = new Image(); im.src = u; }
		});

		function setLauncherMood(mood) {
			launcher.classList.remove('is-mood-smiling', 'is-mood-thinking', 'is-mood-sad');
			if (mood !== 'smiling' && mood !== 'thinking' && mood !== 'sad') return;
			var sel = (mood === 'smiling') ? '.kh-mascot-hover' : (mood === 'thinking' ? '.kh-mascot-thinking' : '.kh-mascot-sad');
			var targetImg = launcher.querySelector(sel);
			if (!targetImg) return;
			if (targetImg.complete && targetImg.naturalWidth > 0) {
				launcher.classList.add('is-mood-' + mood);
			} else {
				targetImg.addEventListener('load', function onL(){
					targetImg.removeEventListener('load', onL);
					launcher.classList.add('is-mood-' + mood);
				});
			}
		}

		var thoughtTimer = null;
		var thoughtDismissed = false;
		var firstThoughtShown = false;
		var currentThoughtText = '';
		function showThoughtNow() {
			if (!bubble || !KB_THOUGHTS || !KB_THOUGHTS.length) return;
			if (thoughtDismissed || win.classList.contains('kb-open')) return;
			var item;
			if (!firstThoughtShown) {
				firstThoughtShown = true;
				var lastIdx = -1;
				try { lastIdx = parseInt(localStorage.getItem('kh_kb_last_thought_idx') || '-1', 10); } catch(e) {}
				var nextIdx = (isNaN(lastIdx) || lastIdx < 0) ? 0 : ((lastIdx + 1) % KB_THOUGHTS.length);
				try { localStorage.setItem('kh_kb_last_thought_idx', String(nextIdx)); } catch(e) {}
				item = KB_THOUGHTS[nextIdx];
			} else {
				item = KB_THOUGHTS[Math.floor(Math.random() * KB_THOUGHTS.length)];
			}
			currentThoughtText = item.text || '';
			if (bubbleOpen) bubbleOpen.textContent = currentThoughtText;
			setLauncherMood(item.mood || 'smiling');
			bubble.classList.add('is-visible');
			clearTimeout(thoughtTimer);
			thoughtTimer = setTimeout(function(){
				bubble.classList.remove('is-visible');
				setLauncherMood('normal');
				scheduleNextThought(16000 + Math.floor(Math.random() * 12000));
			}, 5800);
		}
		function scheduleNextThought(delayMs) {
			if (!bubble || !KB_THOUGHTS || !KB_THOUGHTS.length || thoughtDismissed) return;
			clearTimeout(thoughtTimer);
			thoughtTimer = setTimeout(showThoughtNow, delayMs);
		}
		if (bubble) {
			scheduleNextThought(250);
		}

		function esc(str){ return String(str||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }

		function botAvatarHtml(mood) {
			var src = KB_ICON;
			if (mood === 'thinking' && KB_THINK_ICON) src = KB_THINK_ICON;
			else if (mood === 'sad' && KB_SAD_ICON) src = KB_SAD_ICON;
			else if (mood === 'smiling' && KB_HOVER_ICON) src = KB_HOVER_ICON;
			else if (!src) src = KB_HOVER_ICON;
			if (src) {
				return '<img src="' + esc(src) + '" alt="' + esc(KB_BOT_NAME) + '" style="width:52px;height:52px;object-fit:contain;flex-shrink:0;filter:drop-shadow(0 2px 5px rgba(15,23,42,0.18));">';
			}
			return '<div style="width:44px;height:44px;border-radius:50%;background:' + esc(KB_GRAD) + ';color:#fff;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:15px;font-weight:800;box-shadow:0 2px 6px rgba(15,23,42,0.15);">' + esc((KB_BOT_NAME || 'K').charAt(0).toUpperCase()) + '</div>';
		}

		function addBotMsg(text, ctaText, ctaUrl, userQuery, mood) {
			var row = document.createElement('div');
			row.style.cssText = 'display:flex;align-items:flex-end;gap:9px;max-width:96%;';
			var div = document.createElement('div');
			div.style.cssText = 'background:#fff;border:1px solid #e2e8f0;border-radius:16px 16px 16px 4px;padding:11px 14px;color:#334155;font-size:14px;line-height:1.55;min-width:0;flex:1;word-wrap:break-word;';
			var formatted = esc(text).replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>').replace(/\n/g, '<br>');
			var html = '<div>' + formatted + '</div>';
			if (ctaText && ctaUrl) {
				html += '<a href="' + esc(ctaUrl) + '" style="display:inline-block;margin-top:5px;font-size:11px;font-weight:700;text-decoration:underline;color:' + KB_ACCENT + ';">' + esc(ctaText) + ' &rarr;</a>';
			}
			if (userQuery) {
				var qEnc = encodeURIComponent((KB_IS_TRAVEL ? 'Hello Khakehashi Tours! I have a question: ' : 'Hello Khakehashi! I have a question: ') + userQuery);
				if (KB_IS_TRAVEL) {
					html += '<div style="margin-top:6px;padding-top:6px;border-top:1px solid #f1f5f9;display:flex;flex-wrap:wrap;gap:5px;">' +
						'<a href="https://wa.me/' + KB_TRAVEL_WA + '?text=' + qEnc + '" target="_blank" rel="noopener noreferrer" style="padding:4px 9px;border-radius:6px;background:#16a34a;color:#fff;font-size:10px;font-weight:700;text-decoration:none;">WhatsApp Tours Desk</a>' +
					'</div>';
				} else {
					html += '<div style="margin-top:6px;padding-top:6px;border-top:1px solid #f1f5f9;display:flex;flex-wrap:wrap;gap:5px;">' +
						'<a href="https://wa.me/9779768582326?text=' + qEnc + '" target="_blank" rel="noopener noreferrer" style="padding:3px 7px;border-radius:6px;background:#16a34a;color:#fff;font-size:10px;font-weight:700;text-decoration:none;">WhatsApp Business</a>' +
						'<a href="https://wa.me/9779808628698?text=' + qEnc + '" target="_blank" rel="noopener noreferrer" style="padding:3px 7px;border-radius:6px;background:#065f46;color:#fff;font-size:10px;font-weight:700;text-decoration:none;">WhatsApp Direct</a>' +
					'</div>';
				}
			}
			div.innerHTML = html;
			row.innerHTML = botAvatarHtml(mood || 'normal');
			row.appendChild(div);
			msgs.appendChild(row);
			msgs.scrollTop = msgs.scrollHeight;
		}

		function addUserMsg(text) {
			var div = document.createElement('div');
			div.style.cssText = 'margin-left:auto;color:#fff;border-radius:16px 16px 4px 16px;padding:10px 14px;font-size:14px;line-height:1.5;max-width:85%;word-wrap:break-word;background:' + KB_ACCENT + ';';
			div.textContent = text;
			msgs.appendChild(div);
			msgs.scrollTop = msgs.scrollHeight;
		}

		function tokenize(str) {
			return String(str || '').toLowerCase().replace(/[^a-z0-9\s]/g, ' ').split(/\s+/).filter(function(w){
				return w.length >= 2 && ['the','and','for','are','you','how','what','can','with','from','about','this','that','have','does','want','need','please'].indexOf(w) === -1;
			});
		}

		function findBestAnswer(query) {
			var q = query.toLowerCase();
			var tokens = tokenize(query);
			var best = null;
			var bestScore = 0;

			// 1. Search Live Website Knowledge Base (Classes, Intakes, FAQs, Destinations, Services, Cities)
			(KB_SITE || []).forEach(function(item){
				var hay = (item.keywords || '') + ' ' + (item.title || '').toLowerCase();
				var score = 0;
				if (item.title && q.indexOf(item.title.toLowerCase()) !== -1) score += 6;
				tokens.forEach(function(tk){
					if (hay.indexOf(tk) !== -1) score += (tk.length >= 4 ? 2.5 : 1.5);
				});
				if (score > bestScore) { bestScore = score; best = item; }
			});

			// 2. Search Admin Custom Q&A (gives slight boost on exact keyword hits)
			(KB_QA || []).forEach(function(item){
				var kws = (item.keywords || '').toLowerCase().split(',').map(function(k){ return k.trim(); }).filter(Boolean);
				var chip = (item.chip || '').toLowerCase();
				var score = 0;
				if (chip && q.indexOf(chip) !== -1) score += 5;
				kws.forEach(function(kw){ if (kw && q.indexOf(kw) !== -1) score += 3; });
				if (score > bestScore) { bestScore = score; best = item; }
			});

			return bestScore >= 2 ? best : null;
		}

		function addTypingMsg() {
			var row = document.createElement('div');
			row.style.cssText = 'display:flex;align-items:flex-end;gap:8px;max-width:78%;';
			var div = document.createElement('div');
			div.style.cssText = 'background:#fff;border:1px solid #e2e8f0;border-radius:14px 14px 14px 4px;padding:10px 12px;color:#64748b;font-size:13.5px;font-style:italic;';
			div.textContent = 'Thinking...';
			row.innerHTML = botAvatarHtml('thinking');
			row.appendChild(div);
			msgs.appendChild(row);
			msgs.scrollTop = msgs.scrollHeight;
			return row;
		}

		function handleQuery(text, exactItem) {
			addUserMsg(text);
			if (exactItem) {
				setTimeout(function(){
					addBotMsg(exactItem.answer, exactItem.cta_text, exactItem.cta_url, '');
				}, 160);
				return;
			}
			var localMatch = findBestAnswer(text);
			if (!KB_AI_ON) {
				setTimeout(function(){
					if (localMatch) addBotMsg(localMatch.answer, localMatch.cta_text, localMatch.cta_url, '');
					else addBotMsg('I could not find an exact match on the website — tap below to ask our counselor directly on WhatsApp:', '', '', text);
				}, 180);
				return;
			}
			var typingEl = addTypingMsg();
			var fd = new FormData();
			fd.append('action', 'kh_khakebot_ai');
			fd.append('nonce', KB_AI_NONCE);
			fd.append('query', text);
			fd.append('scope', KB_SCOPE);
			fd.append('lang', (localStorage.getItem('kh_edu_lang_v3') === 'ja') ? 'ja' : 'en');
			fd.append('history', JSON.stringify(chatHistory.slice(-6)));
			fetch(KB_AJAX_URL, { method: 'POST', body: fd, credentials: 'same-origin' })
				.then(function(r){ return r.json(); })
				.then(function(res){
					if (typingEl && typingEl.parentNode) typingEl.parentNode.removeChild(typingEl);
					if (res && res.success && res.data && res.data.reply) {
						chatHistory.push({ role: 'user', content: text });
						chatHistory.push({ role: 'assistant', content: res.data.reply });
						if (chatHistory.length > 10) chatHistory = chatHistory.slice(-10);
						var showWa = !!(res.data.show_wa);
						var mood = res.data.mood || 'smiling';
						addBotMsg(res.data.reply, localMatch ? localMatch.cta_text : '', localMatch ? localMatch.cta_url : '', showWa ? text : '', mood);
					} else if (localMatch) {
						addBotMsg(localMatch.answer, localMatch.cta_text, localMatch.cta_url, '');
					} else {
						addBotMsg('Tap below to ask our counselor directly on WhatsApp:', '', '', text);
					}
				})
				.catch(function(){
					if (typingEl && typingEl.parentNode) typingEl.parentNode.removeChild(typingEl);
					if (localMatch) addBotMsg(localMatch.answer, localMatch.cta_text, localMatch.cta_url, text);
					else addBotMsg('Tap below to ask our counselor directly on WhatsApp:', '', '', text);
				});
		}

		var initialized = false;
		function openChat(seedThought) {
			win.classList.add('kb-open');
			launcher.classList.add('is-chat-open');
			setLauncherMood('normal');
			clearTimeout(thoughtTimer);
			if (bubble) bubble.classList.remove('is-visible');
			if (seedThought) {
				initialized = true;
				handleQuery(seedThought, null);
				input.focus();
				return;
			}
			if (!initialized) {
				initialized = true;
				if (KB_AI_ON) {
					var tEl = addTypingMsg();
					var curLang = (localStorage.getItem('kh_edu_lang_v3') === 'ja') ? 'ja' : 'en';
					var fd = new FormData();
					fd.append('action', 'kh_khakebot_ai');
					fd.append('nonce', KB_AI_NONCE);
					fd.append('query', curLang === 'ja' ? 'Greet the visitor warmly in 1-2 short natural Japanese sentences as Khake-chan. Vary your phrasing freshly each time.' : 'Greet the visitor warmly in 1-2 short natural English sentences as Khake-chan. Vary your phrasing freshly each time.');
					fd.append('scope', KB_SCOPE);
					fd.append('lang', curLang);
					fetch(KB_AJAX_URL, { method: 'POST', body: fd, credentials: 'same-origin' })
						.then(function(r){ return r.json(); })
						.then(function(res){
							if (tEl && tEl.parentNode) tEl.parentNode.removeChild(tEl);
							if (res && res.success && res.data && res.data.reply) {
								addBotMsg(res.data.reply, '', '', '', res.data.mood || 'smiling');
							} else {
								addBotMsg(KB_WELCOME, '', '', '', 'smiling');
							}
						})
						.catch(function(){
							if (tEl && tEl.parentNode) tEl.parentNode.removeChild(tEl);
							addBotMsg(KB_WELCOME, '', '', '', 'smiling');
						});
				} else {
					addBotMsg(KB_WELCOME, '', '', '', 'smiling');
				}
			}
			input.focus();
		}

		function closeChat() {
			win.classList.remove('kb-open');
			launcher.classList.remove('is-chat-open');
			if (!thoughtDismissed) scheduleNextThought(18000);
		}

		launcher.addEventListener('click', function(){
			if (win.classList.contains('kb-open')) closeChat();
			else openChat('');
		});
		if (closeBtn) closeBtn.addEventListener('click', closeChat);
		if (bubbleOpen) bubbleOpen.addEventListener('click', function(){
			openChat(currentThoughtText || (bubbleOpen.textContent || '').trim());
		});
		if (bubbleClose) bubbleClose.addEventListener('click', function(){
			thoughtDismissed = true;
			bubble.classList.remove('is-visible');
			setLauncherMood('normal');
			clearTimeout(thoughtTimer);
		});

		form.addEventListener('submit', function(e){
			e.preventDefault();
			var val = (input.value || '').trim();
			if (!val) return;
			input.value = '';
			handleQuery(val, null);
		});
	})();
	</script>
	<?php
}
add_action( 'wp_footer', 'kh_render_khakebot_widget', 50 );

/* ============================================================================
 * 5. AI CHAT COMPLETION AJAX HANDLER (GROQ)
 * ============================================================================ */

function kh_handle_khakebot_ai() {
	check_ajax_referer( 'kh_khakebot_ai_nonce', 'nonce' );

	if ( function_exists( 'kh_check_rate_limit' ) && ! kh_check_rate_limit( 'khakebot_ai', 40, 300 ) ) {
		wp_send_json_error( array( 'message' => 'Too many requests.' ), 429 );
	}

	$query = isset( $_POST['query'] ) ? sanitize_text_field( wp_unslash( $_POST['query'] ) ) : '';
	$scope = isset( $_POST['scope'] ) ? sanitize_key( wp_unslash( $_POST['scope'] ) ) : 'education';
	$lang  = isset( $_POST['lang'] ) && 'ja' === sanitize_key( wp_unslash( $_POST['lang'] ) ) ? 'ja' : 'en';
	if ( '' === trim( $query ) ) {
		wp_send_json_error( array( 'message' => 'Empty query.' ), 400 );
	}

	$s       = kh_get_khakebot_settings();
	$api_key = trim( (string) ( $s['ai_api_key'] ?? '' ) );
	$model   = trim( (string) ( $s['ai_model'] ?? 'openai/gpt-oss-20b' ) );
	if ( '' === $api_key ) {
		wp_send_json_error( array( 'message' => 'AI not configured.' ), 400 );
	}

	$site_index = kh_build_khakebot_site_knowledge( $scope );
	$qa_list    = ( 'travel' === $scope ) ? $s['travel_qa'] : $s['qa'];
	$ctx_lines  = array();
	foreach ( array_slice( $qa_list, 0, 10 ) as $q ) {
		if ( ! empty( $q['chip'] ) && ! empty( $q['answer'] ) ) {
			$ctx_lines[] = '- ' . $q['chip'] . ': ' . $q['answer'];
		}
	}
	foreach ( array_slice( $site_index, 0, 28 ) as $it ) {
		if ( ! empty( $it['title'] ) && ! empty( $it['answer'] ) ) {
			$ctx_lines[] = '- ' . $it['title'] . ': ' . $it['answer'];
		}
	}

	$live_extra = 'Current Date/Time: ' . wp_date( 'l, F j, Y g:i A' ) . '.';
	if ( preg_match( '/\b(weather|temperature|rain|hot|cold|forecast|climate)\b/i', $query ) ) {
		$city_q = 'Kathmandu';
		if ( preg_match( '/\b(tokyo|osaka|kyoto|nagoya|fukuoka|beppu|sapporo|pokhara|lalitpur|london|new york)\b/i', $query, $cm ) ) {
			$city_q = $cm[1];
		}
		$geo = wp_remote_get( 'https://geocoding-api.open-meteo.com/v1/search?name=' . rawurlencode( $city_q ) . '&count=1', array( 'timeout' => 5, 'sslverify' => false ) );
		if ( ! is_wp_error( $geo ) ) {
			$gj = json_decode( wp_remote_retrieve_body( $geo ), true );
			if ( ! empty( $gj['results'][0]['latitude'] ) ) {
				$lat = $gj['results'][0]['latitude'];
				$lon = $gj['results'][0]['longitude'];
				$cname = $gj['results'][0]['name'];
				$wx = wp_remote_get( "https://api.open-meteo.com/v1/forecast?latitude={$lat}&longitude={$lon}&current_weather=true", array( 'timeout' => 5, 'sslverify' => false ) );
				if ( ! is_wp_error( $wx ) ) {
					$wj = json_decode( wp_remote_retrieve_body( $wx ), true );
					if ( ! empty( $wj['current_weather'] ) ) {
						$cw = $wj['current_weather'];
						$live_extra .= " Live Weather in {$cname}: {$cw['temperature']}°C, Wind {$cw['windspeed']} km/h.";
					}
				}
			}
		}
	}

	$lang_rule = ( 'ja' === $lang )
		? ' Default language is Japanese (日本語), but ALWAYS match the exact language and script of the user’s message (e.g. if they write in Romanized Nepali like "k garnu parxa", reply in Romanized Nepali; if English, reply in English; if Devanagari Nepali, reply in Devanagari).'
		: ' ALWAYS match the exact language and script of the user’s latest message: if they write in Romanized Nepali (Nepali in English letters like "k cha", "padhna man xa", "yessari lekhyo vane"), reply in natural Romanized Nepali (using English letters, NOT Devanagari and NOT English); if Devanagari Nepali, reply in Devanagari; if Japanese, reply in Japanese; if English or any other language, reply in that same language.';
	$mood_rule = $lang_rule . " Keep every reply short and concise (2-4 sentences max, under 80 words; never write long essays). Start your reply with one mood tag: [MOOD:smiling], [MOOD:thinking], [MOOD:sad], or [MOOD:normal] matching your reply's emotion.";
	if ( 'travel' === $scope ) {
		$sys = "You are KhakeBot, the Educational Tours Advisor for Khakehashi Educational Tours & Travels (Bagbazar, Kathmandu). Answer naturally in your own voice using the context below when relevant. Keep replies concise and friendly." . $mood_rule . "\n\nLive Info: {$live_extra}\n\nContext:\n" . implode( "\n", $ctx_lines );
	} else {
		$sys = "You are Khake-chan, the Japan Study & Career Advisor for Khakehashi Education Consultancy (Bagbazar, Kathmandu). Answer naturally in your own voice—whether the visitor asks about studying/working in Japan, learning Japanese, Khakehashi universities, or casual topics—using the live info and context below when relevant. Never use Markdown tables." . $mood_rule . "\n\nLive Info: {$live_extra}\n\nContext:\n" . implode( "\n", $ctx_lines );
	}

	$messages = array( array( 'role' => 'system', 'content' => $sys ) );
	if ( ! empty( $_POST['history'] ) ) {
		$hist = json_decode( wp_unslash( $_POST['history'] ), true );
		if ( is_array( $hist ) ) {
			foreach ( array_slice( $hist, -6 ) as $h ) {
				$r = isset( $h['role'] ) && in_array( $h['role'], array( 'user', 'assistant' ), true ) ? $h['role'] : '';
				$c = isset( $h['content'] ) ? sanitize_text_field( (string) $h['content'] ) : '';
				if ( $r && '' !== $c ) {
					$messages[] = array( 'role' => $r, 'content' => $c );
				}
			}
		}
	}
	$messages[] = array( 'role' => 'user', 'content' => $query );

	$resp = wp_remote_post(
		'https://api.groq.com/openai/v1/chat/completions',
		array(
			'timeout'   => 18,
			'sslverify' => false,
			'headers'   => array(
				'Content-Type'  => 'application/json',
				'Authorization' => 'Bearer ' . $api_key,
			),
			'body'      => wp_json_encode(
				array(
					'model'            => $model,
					'reasoning_effort' => 'low',
					'temperature'      => 0.65,
					'max_tokens'       => 900,
					'messages'         => $messages,
				)
			),
		)
	);

	if ( is_wp_error( $resp ) ) {
		wp_send_json_error( array( 'message' => $resp->get_error_message() ), 502 );
	}
	$code = wp_remote_retrieve_response_code( $resp );
	$body = json_decode( wp_remote_retrieve_body( $resp ), true );
	$text = isset( $body['choices'][0]['message']['content'] ) ? trim( (string) $body['choices'][0]['message']['content'] ) : '';

	if ( 200 !== $code || '' === $text ) {
		wp_send_json_error( array( 'message' => 'AI response empty.' ), 502 );
	}

	$mood = 'smiling';
	if ( preg_match( '/^\s*\[MOOD:(smiling|thinking|sad|normal)\]\s*/i', $text, $mm ) ) {
		$mood = strtolower( $mm[1] );
		$text = trim( substr( $text, strlen( $mm[0] ) ) );
	}

	$show_wa = (bool) preg_match( '/\b(whatsapp|contact|call|phone|counsel|apply|admission|fee|fees|tuition|cost|deadline|date|coe|document|checklist|book|proposal|visit|office|location)\b/i', $query );
	wp_send_json_success(
		array(
			'reply'   => $text,
			'mood'    => $mood,
			'show_wa' => $show_wa,
		)
	);
}
add_action( 'wp_ajax_kh_khakebot_ai', 'kh_handle_khakebot_ai' );
add_action( 'wp_ajax_nopriv_kh_khakebot_ai', 'kh_handle_khakebot_ai' );
