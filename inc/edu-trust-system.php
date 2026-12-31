<?php
/**
 * Education Consultancy — Trust & Display, Homepage Section Toggles, Impact Counters,
 * Japan Intakes, Language Classes, Study Cities CPT (`edu_city`) & Partners CPT (`edu_partner`).
 *
 * 100% independent from Travel's `kh_trust_settings`, `travel_partner`, and `travel_testimonial`.
 * Works with ACF Free — zero ACF Pro / paid plugins required.
 *
 * @package Khakehashi
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ============================================================================
 * 1. EDUCATION TRUST, SECTION TOGGLES, INTAKES & LANGUAGE CLASSES DEFAULTS
 * ============================================================================ */

function kh_get_edu_trust_defaults() {
	return array(
		'show_counters'         => '1',
		'show_visitor_counter'  => '1',
		'visitor_base_count'    => 20000,
		'use_context_strips'    => '1',
		'show_intakes'             => '1',
		'show_cities'              => '1',
		'show_pathway_compare'     => '0',
		'enable_legacy_study_page' => '0',
		'enable_legacy_work_page'  => '0',
		'show_language_classes'    => '1',
		'show_mock_banner'      => '1',
		'show_partners'            => '1',
		'show_testimonials'        => '1',
		'show_edu_gallery'         => '1',
		'show_checklist'           => '1',
		'show_visa_steps'       => '1',
		'show_faq'              => '1',
		'counters'              => array(
			array( 'num' => '500+',    'label' => 'Student & Work Visas' ),
			array( 'num' => '98%',     'label' => 'COE Success Rate' ),
			array( 'num' => '50+',     'label' => 'Japan Partner Schools' ),
			array( 'num' => '10+ Yrs', 'label' => 'Japan Guidance Experience' ),
		),
		'subpage_strips'        => array(
			'study-in-japan' => array(
				array( 'num' => '4 Intakes',  'label' => 'Jan · Apr · Jul · Oct Open' ),
				array( 'num' => 'COE Review', 'label' => '100% Document Verification' ),
				array( 'num' => '3 Pathways', 'label' => 'Language · Senmon · Univ' ),
				array( 'num' => 'Free Guide', 'label' => 'Kathmandu & Online Desk' ),
			),
			'language-schools-in-japan' => array(
				array( 'num' => '4 Intakes',  'label' => 'Jan · Apr · Jul · Oct' ),
				array( 'num' => '1.5–2 Yrs',  'label' => 'Student Visa Duration' ),
				array( 'num' => '28 Hrs/Wk',  'label' => 'Part-Time Work Allowed' ),
				array( 'num' => 'JLPT N2/N1', 'label' => 'University & Job Bridge' ),
			),
			'universities-in-japan' => array(
				array( 'num' => '780+ Univs', 'label' => 'National · Public · Private' ),
				array( 'num' => 'EN / JP',    'label' => 'English & Japanese Tracks' ),
				array( 'num' => 'MEXT/JASSO', 'label' => 'Scholarship Guidance' ),
				array( 'num' => '2–4 Years',  'label' => 'Senmon · Bachelor · Master' ),
			),
			'work-in-japan' => array(
				array( 'num' => '12 Sectors',    'label' => 'SSW Work Visa Pathways' ),
				array( 'num' => 'JFT / JLPT',    'label' => 'Language & Skill Test Prep' ),
				array( 'num' => 'Direct Match',  'label' => 'Employer Interview Support' ),
				array( 'num' => 'Pre-Departure', 'label' => 'Japan Living Orientation' ),
			),
			'about' => array(
				array( 'num' => 'Nepal & Japan',  'label' => 'Bilingual Guidance Team' ),
				array( 'num' => 'Transparent',    'label' => 'Clear Fee & Visa Process' ),
				array( 'num' => 'End-to-End',     'label' => 'Counseling to Airport Pickup' ),
				array( 'num' => 'Direct Tie-Ups', 'label' => 'Verified Japan Institutions' ),
			),
			'services' => array(
				array( 'num' => 'Free Demo',    'label' => 'Japanese Language Classes' ),
				array( 'num' => 'Full COE Prep','label' => 'Translation & Audit Support' ),
				array( 'num' => 'Interview',    'label' => 'Mock Screening Sessions' ),
				array( 'num' => 'Post-Arrival', 'label' => 'Part-Time & Dorm Support' ),
			),
		),
		'intakes'               => array(
			array( 'name' => 'April Intake',   'type' => 'open',     'status' => 'Main Intake',     'deadline' => 'Apply Oct – Nov', 'note' => 'Largest intake for Language Schools, Universities & Senmon Gakkou.' ),
			array( 'name' => 'July Intake',    'type' => 'open',     'status' => 'Admissions Open', 'deadline' => 'Apply Jan – Feb', 'note' => 'Ideal for 1 year 9 months Japanese Language School track.' ),
			array( 'name' => 'October Intake', 'type' => 'upcoming', 'status' => 'Popular Intake',  'deadline' => 'Apply Apr – May', 'note' => 'Second largest intake with wide school availability across Japan.' ),
			array( 'name' => 'January Intake', 'type' => 'upcoming', 'status' => 'Fast Track',      'deadline' => 'Apply Jul – Aug', 'note' => 'Best for students already holding JLPT N5/N4 level.' ),
		),
		'lang_badge'            => 'JLPT N5 • JLPT N4 • PHYSICAL & ONLINE',
		'lang_heading'          => 'Japanese Language Classes in Kathmandu',
		'lang_subheading'       => 'Structured physical and online batches taught by experienced instructors with weekly mock tests, interview prep, and free counseling.',
		'lang_intake_note'      => 'Morning physical batches (6:00–10:00 AM), Day batches (11:00 AM–12:00 PM), and Evening N4 Online batch (5:00–6:00 PM) — Free 2-day demo class available.',
		'lang_cta_text'         => 'Book Free Demo Class',
		'lang_classes'          => array(
			array(
				'level'      => 'JLPT N5',
				'title'      => '6:00 – 7:00 AM',
				'duration'   => '3 Months',
				'shift'      => 'Early Morning • Physical',
				'status'     => 'Admissions Open',
				'highlights' => 'Beginner Japanese foundation — Hiragana, Katakana, basic Kanji & daily conversation.',
			),
			array(
				'level'      => 'JLPT N4',
				'title'      => '7:00 – 8:00 AM',
				'duration'   => '3–4 Months',
				'shift'      => 'Morning • Physical',
				'status'     => 'Admissions Open',
				'highlights' => 'Elementary JLPT N4 grammar, reading comprehension, listening drills & mock tests.',
			),
			array(
				'level'      => 'JLPT N5 & N4',
				'title'      => '8:00 – 9:00 AM',
				'duration'   => '3–4 Months',
				'shift'      => 'Morning • Physical',
				'status'     => 'Popular Slot',
				'highlights' => 'Separate N5 and N4 classrooms running in parallel with guided visa interview practice.',
			),
			array(
				'level'      => 'JLPT N5',
				'title'      => '9:00 – 10:00 AM',
				'duration'   => '3 Months',
				'shift'      => 'Late Morning • Physical',
				'status'     => 'Admissions Open',
				'highlights' => 'Ideal morning batch for college students starting Japanese from scratch.',
			),
			array(
				'level'      => 'JLPT N5',
				'title'      => '11:00 AM – 12:00 PM',
				'duration'   => '3 Months',
				'shift'      => 'Day • 2 Physical Classes',
				'status'     => '2 Batches Open',
				'highlights' => 'Two dedicated N5 day classes with small group attention and weekly progress tests.',
			),
			array(
				'level'      => 'JLPT N4',
				'title'      => '5:00 – 6:00 PM',
				'duration'   => '3–4 Months',
				'shift'      => 'Evening • Live Online',
				'status'     => 'Online Class',
				'highlights' => 'Interactive live online N4 class for working students and learners outside Kathmandu.',
			),
		),
	);
}

function kh_get_edu_trust_settings() {
	$defaults = kh_get_edu_trust_defaults();
	$saved    = get_option( 'kh_edu_trust_settings', array() );
	if ( ! is_array( $saved ) ) {
		return $defaults;
	}

	$bool_keys = array(
		'show_counters',
		'use_context_strips',
		'show_visitor_counter',
		'show_intakes',
		'show_cities',
		'show_pathway_compare',
		'enable_legacy_study_page',
		'enable_legacy_work_page',
		'show_language_classes',
		'show_mock_banner',
		'show_partners',
		'show_testimonials',
		'show_edu_gallery',
		'show_checklist',
		'show_visa_steps',
		'show_faq',
	);

	$out = array();
	foreach ( $bool_keys as $bk ) {
		$out[ $bk ] = isset( $saved[ $bk ] ) ? (string) $saved[ $bk ] : $defaults[ $bk ];
	}

	$out['visitor_base_count'] = isset( $saved['visitor_base_count'] ) ? absint( $saved['visitor_base_count'] ) : (int) $defaults['visitor_base_count'];
	$out['lang_badge']         = ! empty( $saved['lang_badge'] ) ? (string) $saved['lang_badge'] : $defaults['lang_badge'];
	$out['lang_heading']       = ! empty( $saved['lang_heading'] ) ? (string) $saved['lang_heading'] : $defaults['lang_heading'];
	$out['lang_subheading']    = ! empty( $saved['lang_subheading'] ) ? (string) $saved['lang_subheading'] : $defaults['lang_subheading'];
	$out['lang_intake_note']   = ! empty( $saved['lang_intake_note'] ) ? (string) $saved['lang_intake_note'] : $defaults['lang_intake_note'];
	$out['lang_cta_text']      = ! empty( $saved['lang_cta_text'] ) ? (string) $saved['lang_cta_text'] : $defaults['lang_cta_text'];

	$out['counters'] = array();
	for ( $i = 0; $i < 4; $i++ ) {
		$row = isset( $saved['counters'][ $i ] ) && is_array( $saved['counters'][ $i ] ) ? $saved['counters'][ $i ] : array();
		$out['counters'][] = array(
			'num'   => isset( $row['num'] ) && '' !== trim( (string) $row['num'] ) ? (string) $row['num'] : $defaults['counters'][ $i ]['num'],
			'label' => isset( $row['label'] ) && '' !== trim( (string) $row['label'] ) ? (string) $row['label'] : $defaults['counters'][ $i ]['label'],
		);
	}

	$out['subpage_strips'] = array();
	foreach ( $defaults['subpage_strips'] as $slug => $def_rows ) {
		$out['subpage_strips'][ $slug ] = array();
		for ( $i = 0; $i < 4; $i++ ) {
			$row = ( isset( $saved['subpage_strips'][ $slug ][ $i ] ) && is_array( $saved['subpage_strips'][ $slug ][ $i ] ) )
				? $saved['subpage_strips'][ $slug ][ $i ]
				: array();
			$out['subpage_strips'][ $slug ][] = array(
				'num'   => isset( $row['num'] ) && '' !== trim( (string) $row['num'] ) ? (string) $row['num'] : $def_rows[ $i ]['num'],
				'label' => isset( $row['label'] ) && '' !== trim( (string) $row['label'] ) ? (string) $row['label'] : $def_rows[ $i ]['label'],
			);
		}
	}

	$out['intakes'] = ( ! empty( $saved['intakes'] ) && is_array( $saved['intakes'] ) ) ? $saved['intakes'] : $defaults['intakes'];
	$out['lang_classes'] = ( ! empty( $saved['lang_classes'] ) && is_array( $saved['lang_classes'] ) ) ? $saved['lang_classes'] : $defaults['lang_classes'];

	return $out;
}

function kh_sanitize_edu_trust_settings( $input ) {
	$defaults = kh_get_edu_trust_defaults();
	if ( ! is_array( $input ) ) {
		return $defaults;
	}

	$bool_keys = array(
		'show_counters',
		'use_context_strips',
		'show_visitor_counter',
		'show_intakes',
		'show_cities',
		'show_pathway_compare',
		'enable_legacy_study_page',
		'enable_legacy_work_page',
		'show_language_classes',
		'show_mock_banner',
		'show_partners',
		'show_testimonials',
		'show_edu_gallery',
		'show_checklist',
		'show_visa_steps',
		'show_faq',
	);

	$clean = array();
	foreach ( $bool_keys as $bk ) {
		$clean[ $bk ] = ! empty( $input[ $bk ] ) ? '1' : '0';
	}

	$clean['visitor_base_count'] = isset( $input['visitor_base_count'] ) ? absint( $input['visitor_base_count'] ) : 20000;
	$clean['lang_badge']         = isset( $input['lang_badge'] ) ? sanitize_text_field( wp_unslash( $input['lang_badge'] ) ) : $defaults['lang_badge'];
	$clean['lang_heading']       = isset( $input['lang_heading'] ) ? sanitize_text_field( wp_unslash( $input['lang_heading'] ) ) : $defaults['lang_heading'];
	$clean['lang_subheading']    = isset( $input['lang_subheading'] ) ? sanitize_textarea_field( wp_unslash( $input['lang_subheading'] ) ) : $defaults['lang_subheading'];
	$clean['lang_intake_note']   = isset( $input['lang_intake_note'] ) ? sanitize_text_field( wp_unslash( $input['lang_intake_note'] ) ) : $defaults['lang_intake_note'];
	$clean['lang_cta_text']      = isset( $input['lang_cta_text'] ) ? sanitize_text_field( wp_unslash( $input['lang_cta_text'] ) ) : $defaults['lang_cta_text'];

	$clean['counters'] = array();
	for ( $i = 0; $i < 4; $i++ ) {
		$clean['counters'][] = array(
			'num'   => isset( $input['counters'][ $i ]['num'] ) ? sanitize_text_field( wp_unslash( $input['counters'][ $i ]['num'] ) ) : $defaults['counters'][ $i ]['num'],
			'label' => isset( $input['counters'][ $i ]['label'] ) ? sanitize_text_field( wp_unslash( $input['counters'][ $i ]['label'] ) ) : $defaults['counters'][ $i ]['label'],
		);
	}

	$clean['subpage_strips'] = array();
	foreach ( $defaults['subpage_strips'] as $slug => $def_rows ) {
		$clean['subpage_strips'][ $slug ] = array();
		for ( $i = 0; $i < 4; $i++ ) {
			$clean['subpage_strips'][ $slug ][] = array(
				'num'   => isset( $input['subpage_strips'][ $slug ][ $i ]['num'] ) ? sanitize_text_field( wp_unslash( $input['subpage_strips'][ $slug ][ $i ]['num'] ) ) : $def_rows[ $i ]['num'],
				'label' => isset( $input['subpage_strips'][ $slug ][ $i ]['label'] ) ? sanitize_text_field( wp_unslash( $input['subpage_strips'][ $slug ][ $i ]['label'] ) ) : $def_rows[ $i ]['label'],
			);
		}
	}

	$clean['intakes'] = array();
	if ( isset( $input['intakes_json'] ) && is_string( $input['intakes_json'] ) ) {
		$decoded_in = json_decode( wp_unslash( $input['intakes_json'] ), true );
		if ( is_array( $decoded_in ) ) {
			foreach ( $decoded_in as $row ) {
				if ( ! is_array( $row ) ) {
					continue;
				}
				$name = isset( $row['name'] ) ? sanitize_text_field( $row['name'] ) : '';
				if ( '' === $name ) {
					continue;
				}
				$type = isset( $row['type'] ) ? sanitize_key( $row['type'] ) : 'open';
				$clean['intakes'][] = array(
					'name'     => $name,
					'type'     => in_array( $type, array( 'open', 'upcoming' ), true ) ? $type : 'open',
					'status'   => isset( $row['status'] ) ? sanitize_text_field( $row['status'] ) : '',
					'deadline' => isset( $row['deadline'] ) ? sanitize_text_field( $row['deadline'] ) : '',
					'note'     => isset( $row['note'] ) ? sanitize_text_field( $row['note'] ) : '',
				);
			}
		}
	} elseif ( isset( $input['intakes'] ) && is_array( $input['intakes'] ) ) {
		foreach ( $input['intakes'] as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$clean['intakes'][] = array(
				'name'     => isset( $row['name'] ) ? sanitize_text_field( wp_unslash( $row['name'] ) ) : '',
				'type'     => 'open',
				'status'   => isset( $row['status'] ) ? sanitize_text_field( wp_unslash( $row['status'] ) ) : '',
				'deadline' => isset( $row['deadline'] ) ? sanitize_text_field( wp_unslash( $row['deadline'] ) ) : '',
				'note'     => isset( $row['note'] ) ? sanitize_text_field( wp_unslash( $row['note'] ) ) : '',
			);
		}
	}
	if ( empty( $clean['intakes'] ) ) {
		$clean['intakes'] = $defaults['intakes'];
	}

	$clean['lang_classes'] = array();
	if ( isset( $input['lang_classes_json'] ) && is_string( $input['lang_classes_json'] ) ) {
		$decoded = json_decode( wp_unslash( $input['lang_classes_json'] ), true );
		if ( is_array( $decoded ) ) {
			foreach ( $decoded as $row ) {
				if ( ! is_array( $row ) ) {
					continue;
				}
				$title = isset( $row['title'] ) ? sanitize_text_field( $row['title'] ) : '';
				if ( '' === $title ) {
					continue;
				}
				$clean['lang_classes'][] = array(
					'level'      => isset( $row['level'] ) ? sanitize_text_field( $row['level'] ) : '',
					'title'      => $title,
					'duration'   => isset( $row['duration'] ) ? sanitize_text_field( $row['duration'] ) : '',
					'shift'      => isset( $row['shift'] ) ? sanitize_text_field( $row['shift'] ) : '',
					'status'     => isset( $row['status'] ) ? sanitize_text_field( $row['status'] ) : '',
					'highlights' => isset( $row['highlights'] ) ? sanitize_textarea_field( $row['highlights'] ) : '',
				);
			}
		}
	}
	if ( empty( $clean['lang_classes'] ) ) {
		$clean['lang_classes'] = $defaults['lang_classes'];
	}

	return $clean;
}

/* ============================================================================
 * 2. SEPARATE EDUCATION VISITOR COUNTER (Cookie-Throttled)
 * ============================================================================ */

function kh_track_edu_visit() {
	if ( is_admin() || wp_doing_ajax() || is_front_page() ) {
		return;
	}
	if ( function_exists( 'kh_is_travel_template' ) && kh_is_travel_template() ) {
		return;
	}
	if ( ! isset( $_COOKIE['kh_edu_visited'] ) ) {
		$count = (int) get_option( 'kh_edu_visitor_count', 0 );
		update_option( 'kh_edu_visitor_count', $count + 1, false );
		if ( ! headers_sent() ) {
			setcookie( 'kh_edu_visited', '1', time() + 6 * HOUR_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true );
		}
	}
}
add_action( 'template_redirect', 'kh_track_edu_visit' );

/* ============================================================================
 * 3. EDUCATION STUDY CITIES CPT (`edu_city`) — Unlimited Destinations w/o ACF Pro
 * ============================================================================ */

function kh_register_edu_city_cpt() {
	register_post_type(
		'edu_city',
		array(
			'labels'              => array(
				'name'          => 'Study Cities',
				'singular_name' => 'Study City',
				'menu_name'     => 'Study Cities',
				'add_new_item'  => 'Add New Study City',
				'edit_item'     => 'Edit Study City',
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'has_archive'         => false,
			'rewrite'             => false,
			'menu_icon'           => 'dashicons-location',
			'menu_position'       => 27,
			'supports'            => array( 'title', 'excerpt', 'thumbnail', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'kh_register_edu_city_cpt' );

function kh_add_edu_city_metabox() {
	add_meta_box( 'kh_edu_city_meta', 'Study City Highlights', 'kh_render_edu_city_metabox', 'edu_city', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'kh_add_edu_city_metabox' );

function kh_render_edu_city_metabox( $post ) {
	wp_nonce_field( 'kh_edu_city_save', 'kh_edu_city_nonce' );
	$tag  = get_post_meta( $post->ID, '_kh_ec_tag', true );
	$desc = get_post_meta( $post->ID, '_kh_ec_desc', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="kh_ec_tag">Highlight Tag (Optional)</label></th>
			<td><input type="text" id="kh_ec_tag" name="kh_ec_tag" value="<?php echo esc_attr( $tag ); ?>" class="regular-text" placeholder="e.g. Capital Hub / Tech & Jobs / Budget Friendly" /></td>
		</tr>
		<tr>
			<th><label for="kh_ec_desc">Short Description</label></th>
			<td><textarea id="kh_ec_desc" name="kh_ec_desc" rows="3" style="width:100%;" placeholder="Why Nepali students love studying in this Japanese city..."><?php echo esc_textarea( $desc ); ?></textarea></td>
		</tr>
	</table>
	<p class="description">Tip: Set a <strong>Featured Image</strong> on the right sidebar for the city photo.</p>
	<?php
}

function kh_save_edu_city_metabox( $post_id ) {
	if ( ! isset( $_POST['kh_edu_city_nonce'] ) || ! wp_verify_nonce( wp_unslash( $_POST['kh_edu_city_nonce'] ), 'kh_edu_city_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	update_post_meta( $post_id, '_kh_ec_tag', isset( $_POST['kh_ec_tag'] ) ? sanitize_text_field( wp_unslash( $_POST['kh_ec_tag'] ) ) : '' );
	update_post_meta( $post_id, '_kh_ec_desc', isset( $_POST['kh_ec_desc'] ) ? sanitize_textarea_field( wp_unslash( $_POST['kh_ec_desc'] ) ) : '' );
}
add_action( 'save_post_edu_city', 'kh_save_edu_city_metabox' );

/* ============================================================================
 * 4. EDUCATION PARTNERS CPT (`edu_partner`)
 * ============================================================================ */

function kh_register_edu_partner_cpt() {
	register_post_type(
		'edu_partner',
		array(
			'labels'              => array(
				'name'          => 'Schools & Universities',
				'singular_name' => 'School / University',
				'menu_name'     => 'Schools & Universities',
				'add_new_item'  => 'Add New School / University',
				'edit_item'     => 'Edit School / University',
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => false,
			'has_archive'         => false,
			'rewrite'             => false,
			'supports'            => array( 'title', 'thumbnail', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'kh_register_edu_partner_cpt' );

function kh_register_separate_edu_partner_menus() {
	add_menu_page(
		'Language Schools',
		'Language Schools',
		'edit_pages',
		'edit.php?post_type=edu_partner&kh_ep_type=language',
		'',
		'dashicons-translation',
		27
	);
	add_submenu_page(
		'edit.php?post_type=edu_partner&kh_ep_type=language',
		'Add New Language School',
		'Add New',
		'edit_pages',
		'post-new.php?post_type=edu_partner&kh_ep_type=language'
	);

	add_menu_page(
		'Universities',
		'Universities',
		'edit_pages',
		'edit.php?post_type=edu_partner&kh_ep_type=university',
		'',
		'dashicons-building',
		28
	);
	add_submenu_page(
		'edit.php?post_type=edu_partner&kh_ep_type=university',
		'Add New University',
		'Add New',
		'edit_pages',
		'post-new.php?post_type=edu_partner&kh_ep_type=university'
	);
}
add_action( 'admin_menu', 'kh_register_separate_edu_partner_menus' );

function kh_filter_edu_partner_admin_list( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( 'edu_partner' !== $query->get( 'post_type' ) ) {
		return;
	}
	$type = isset( $_GET['kh_ep_type'] ) ? sanitize_key( wp_unslash( $_GET['kh_ep_type'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( 'language' === $type ) {
		$query->set(
			'meta_query',
			array(
				array(
					'key'     => '_kh_ep_category',
					'value'   => 'Language',
					'compare' => 'LIKE',
				),
			)
		);
	} elseif ( 'university' === $type ) {
		$query->set(
			'meta_query',
			array(
				'relation' => 'OR',
				array(
					'key'     => '_kh_ep_category',
					'value'   => 'University',
					'compare' => 'LIKE',
				),
				array(
					'key'     => '_kh_ep_category',
					'value'   => 'College',
					'compare' => 'LIKE',
				),
				array(
					'key'     => '_kh_ep_category',
					'value'   => 'Vocational',
					'compare' => 'LIKE',
				),
			)
		);
	}
}
add_action( 'pre_get_posts', 'kh_filter_edu_partner_admin_list' );

/**
 * Highlight the active Language Schools or Universities sidebar menu item when viewing/editing.
 */
function kh_detect_edu_partner_screen_type() {
	$type = isset( $_GET['kh_ep_type'] ) ? sanitize_key( wp_unslash( $_GET['kh_ep_type'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( '' !== $type ) {
		return $type;
	}
	$post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( $post_id > 0 ) {
		$cat = (string) get_post_meta( $post_id, '_kh_ep_category', true );
		if ( false !== stripos( $cat, 'university' ) || false !== stripos( $cat, 'college' ) || false !== stripos( $cat, 'vocational' ) ) {
			return 'university';
		}
		return 'language';
	}
	return 'language';
}

add_filter(
	'parent_file',
	function ( $parent_file ) {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( $screen && 'edu_partner' === $screen->post_type ) {
			$t = kh_detect_edu_partner_screen_type();
			return 'university' === $t
				? 'edit.php?post_type=edu_partner&kh_ep_type=university'
				: 'edit.php?post_type=edu_partner&kh_ep_type=language';
		}
		return $parent_file;
	}
);

add_filter(
	'submenu_file',
	function ( $submenu_file ) {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( $screen && 'edu_partner' === $screen->post_type ) {
			$t = kh_detect_edu_partner_screen_type();
			if ( 'add' === $screen->action ) {
				return 'university' === $t
					? 'post-new.php?post_type=edu_partner&kh_ep_type=university'
					: 'post-new.php?post_type=edu_partner&kh_ep_type=language';
			}
			return 'university' === $t
				? 'edit.php?post_type=edu_partner&kh_ep_type=university'
				: 'edit.php?post_type=edu_partner&kh_ep_type=language';
		}
		return $submenu_file;
	}
);

function kh_add_edu_partner_metabox() {
	add_meta_box(
		'kh_edu_partner_details',
		'Partner Institution Details',
		'kh_render_edu_partner_metabox',
		'edu_partner',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'kh_add_edu_partner_metabox' );

function kh_render_edu_partner_metabox( $post ) {
	wp_nonce_field( 'kh_edu_partner_save', 'kh_edu_partner_nonce' );
	$category = get_post_meta( $post->ID, '_kh_ep_category', true );
	if ( '' === $category ) {
		$req_type = isset( $_GET['kh_ep_type'] ) ? sanitize_key( wp_unslash( $_GET['kh_ep_type'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( 'university' === $req_type ) {
			$category = 'University';
		} elseif ( 'language' === $req_type ) {
			$category = 'Japanese Language School';
		}
	}
	$city     = get_post_meta( $post->ID, '_kh_ep_city', true );
	$program  = get_post_meta( $post->ID, '_kh_ep_program', true );
	$intake   = get_post_meta( $post->ID, '_kh_ep_intake', true );
	$duration = get_post_meta( $post->ID, '_kh_ep_duration', true );
	$fees     = get_post_meta( $post->ID, '_kh_ep_fees', true );
	$url      = get_post_meta( $post->ID, '_kh_ep_url', true );
	$reqs     = get_post_meta( $post->ID, '_kh_ep_requirements', true );
	if ( '' === trim( (string) $reqs ) && ! empty( $post->post_content ) ) {
		$reqs = wp_strip_all_tags( $post->post_content );
	}
	?>
	<table class="form-table">
		<tr>
			<th><label for="kh_ep_category">Institution Type</label></th>
			<td>
				<select id="kh_ep_category" name="kh_ep_category">
					<?php
					$cats = array( 'Japanese Language School', 'University', 'Vocational College (Senmon Gakkou)', 'SSW Employer / Organization' );
					if ( $category && ! in_array( $category, $cats, true ) ) {
						$cats[] = $category;
					}
					foreach ( $cats as $c ) {
						echo '<option value="' . esc_attr( $c ) . '" ' . selected( $category, $c, false ) . '>' . esc_html( $c ) . '</option>';
					}
					?>
				</select>
				<p class="description">Automatically places this card on <strong>Language Schools in Japan</strong>, <strong>Universities in Japan</strong>, or <strong>Work in Japan</strong> + the Homepage marquee.</p>
			</td>
		</tr>
		<tr>
			<th><label for="kh_ep_city">City / Prefecture in Japan</label></th>
			<td><input type="text" id="kh_ep_city" name="kh_ep_city" value="<?php echo esc_attr( $city ); ?>" class="regular-text" placeholder="e.g. Tokyo / Osaka / Kyoto" /></td>
		</tr>
		<tr>
			<th><label for="kh_ep_program">Main Program / Course</label></th>
			<td><input type="text" id="kh_ep_program" name="kh_ep_program" value="<?php echo esc_attr( $program ); ?>" class="regular-text" placeholder="e.g. Global MBA / 2-Year Japanese Language" /></td>
		</tr>
		<tr>
			<th><label for="kh_ep_intake">Intake &amp; Start Date</label></th>
			<td><input type="text" id="kh_ep_intake" name="kh_ep_intake" value="<?php echo esc_attr( $intake ); ?>" class="regular-text" placeholder="e.g. Only September Intake (Starts Sep 1) / Jan · Apr · Jul · Oct" /></td>
		</tr>
		<tr>
			<th><label for="kh_ep_duration">Course Duration</label></th>
			<td><input type="text" id="kh_ep_duration" name="kh_ep_duration" value="<?php echo esc_attr( $duration ); ?>" class="regular-text" placeholder="e.g. 1 Year / 1.5–2 Years" /></td>
		</tr>
		<tr>
			<th><label for="kh_ep_fees">Key Fee Summary (Optional)</label></th>
			<td><input type="text" id="kh_ep_fees" name="kh_ep_fees" value="<?php echo esc_attr( $fees ); ?>" class="regular-text" placeholder="e.g. Total JPY 4,725,000 (App Fee JPY 15,000)" /></td>
		</tr>
		<tr>
			<th><label for="kh_ep_url">Website URL (Optional)</label></th>
			<td><input type="url" id="kh_ep_url" name="kh_ep_url" value="<?php echo esc_url( $url ); ?>" class="regular-text" placeholder="https://..." /></td>
		</tr>
		<tr>
			<th><label for="kh_ep_requirements">Admission Requirements &amp; Details</label></th>
			<td><textarea id="kh_ep_requirements" name="kh_ep_requirements" rows="6" style="width:100%;" placeholder="Enter eligibility, age, degree, language level, or scholarship notes..."><?php echo esc_textarea( $reqs ); ?></textarea></td>
		</tr>
	</table>
	<p class="description">Tip: Set a <strong>Featured Image</strong> (Logo) on the right sidebar to display the institution's logo.</p>
	<?php
}

function kh_save_edu_partner_metabox( $post_id ) {
	if ( ! isset( $_POST['kh_edu_partner_nonce'] ) || ! wp_verify_nonce( wp_unslash( $_POST['kh_edu_partner_nonce'] ), 'kh_edu_partner_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	update_post_meta( $post_id, '_kh_ep_category', isset( $_POST['kh_ep_category'] ) ? sanitize_text_field( wp_unslash( $_POST['kh_ep_category'] ) ) : '' );
	update_post_meta( $post_id, '_kh_ep_city', isset( $_POST['kh_ep_city'] ) ? sanitize_text_field( wp_unslash( $_POST['kh_ep_city'] ) ) : '' );
	update_post_meta( $post_id, '_kh_ep_program', isset( $_POST['kh_ep_program'] ) ? sanitize_text_field( wp_unslash( $_POST['kh_ep_program'] ) ) : '' );
	update_post_meta( $post_id, '_kh_ep_intake', isset( $_POST['kh_ep_intake'] ) ? sanitize_text_field( wp_unslash( $_POST['kh_ep_intake'] ) ) : '' );
	update_post_meta( $post_id, '_kh_ep_duration', isset( $_POST['kh_ep_duration'] ) ? sanitize_text_field( wp_unslash( $_POST['kh_ep_duration'] ) ) : '' );
	update_post_meta( $post_id, '_kh_ep_fees', isset( $_POST['kh_ep_fees'] ) ? sanitize_text_field( wp_unslash( $_POST['kh_ep_fees'] ) ) : '' );
	update_post_meta( $post_id, '_kh_ep_url', isset( $_POST['kh_ep_url'] ) ? esc_url_raw( wp_unslash( $_POST['kh_ep_url'] ) ) : '' );
	update_post_meta( $post_id, '_kh_ep_requirements', isset( $_POST['kh_ep_requirements'] ) ? wp_kses_post( wp_unslash( $_POST['kh_ep_requirements'] ) ) : '' );
}
add_action( 'save_post_edu_partner', 'kh_save_edu_partner_metabox' );

/* ============================================================================
 * 4B. EDUCATION TESTIMONIAL (`testimonial`) — CLEAN NATIVE METABOX (NO ACF NEEDED)
 * ============================================================================ */

function kh_add_edu_testimonial_metabox() {
	add_meta_box(
		'kh_edu_testimonial_meta',
		'Student Testimonial Details',
		'kh_render_edu_testimonial_metabox',
		'testimonial',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'kh_add_edu_testimonial_metabox' );

function kh_render_edu_testimonial_metabox( $post ) {
	wp_nonce_field( 'kh_edu_testimonial_save', 'kh_edu_testimonial_nonce' );
	$uni   = get_post_meta( $post->ID, 'student_university', true );
	if ( '' === $uni ) {
		$uni = get_post_meta( $post->ID, 'university', true );
	}
	$quote = get_post_meta( $post->ID, 'testimonial_text', true );
	if ( '' === $quote && ! empty( $post->post_content ) ) {
		$quote = wp_strip_all_tags( $post->post_content );
	}
	?>
	<p style="margin:0 0 12px;padding:10px 14px;background:#f0f6fc;border-left:4px solid #2271b1;border-radius:4px;font-size:13px;">
		<strong>Quick Guide:</strong> Type the <strong>Student Name</strong> in the Title box above, fill in their School/University and Quote below, upload the <strong>Student Photo</strong> under <strong>Featured Image</strong> (right sidebar), and click <strong>Publish</strong>.
	</p>
	<table class="form-table">
		<tr>
			<th><label for="kh_et_university">School / University in Japan</label></th>
			<td>
				<input type="text" id="kh_et_university" name="kh_et_university" value="<?php echo esc_attr( $uni ); ?>" class="large-text" placeholder="e.g. Asuka Japanese Language School, Tokyo / APU, Beppu" />
			</td>
		</tr>
		<tr>
			<th><label for="kh_et_quote">Student Testimonial / Quote</label></th>
			<td>
				<textarea id="kh_et_quote" name="kh_et_quote" rows="5" style="width:100%;" placeholder="Write what the student said about studying in Japan with Khakehashi..."><?php echo esc_textarea( $quote ); ?></textarea>
			</td>
		</tr>
	</table>
	<?php
}

function kh_save_edu_testimonial_metabox( $post_id ) {
	if ( ! isset( $_POST['kh_edu_testimonial_nonce'] ) || ! wp_verify_nonce( wp_unslash( $_POST['kh_edu_testimonial_nonce'] ), 'kh_edu_testimonial_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$uni   = isset( $_POST['kh_et_university'] ) ? sanitize_text_field( wp_unslash( $_POST['kh_et_university'] ) ) : '';
	$quote = isset( $_POST['kh_et_quote'] ) ? sanitize_textarea_field( wp_unslash( $_POST['kh_et_quote'] ) ) : '';
	update_post_meta( $post_id, 'student_university', $uni );
	update_post_meta( $post_id, 'testimonial_text', $quote );
}
add_action( 'save_post_testimonial', 'kh_save_edu_testimonial_metabox' );

function kh_edu_testimonial_title_placeholder( $placeholder, $post ) {
	if ( $post && 'testimonial' === $post->post_type ) {
		return 'Enter Student Name (e.g. Suman Gurung)';
	}
	return $placeholder;
}
add_filter( 'enter_title_here', 'kh_edu_testimonial_title_placeholder', 10, 2 );

function kh_edu_testimonial_admin_columns( $columns ) {
	return array(
		'cb'          => $columns['cb'],
		'kh_et_photo' => 'Photo',
		'title'       => 'Student Name',
		'kh_et_uni'   => 'School / University',
		'kh_et_quote' => 'Testimonial Preview',
		'date'        => $columns['date'],
	);
}
add_filter( 'manage_testimonial_posts_columns', 'kh_edu_testimonial_admin_columns' );

function kh_edu_testimonial_admin_column_content( $column, $post_id ) {
	if ( 'kh_et_photo' === $column ) {
		$thumb = get_the_post_thumbnail_url( $post_id, 'thumbnail' );
		if ( $thumb ) {
			echo '<img src="' . esc_url( $thumb ) . '" alt="" style="width:44px;height:44px;object-fit:cover;border-radius:50%;border:1px solid #dcdcde;" />';
		} else {
			echo '<span style="color:#888;">No photo</span>';
		}
	} elseif ( 'kh_et_uni' === $column ) {
		$uni = get_post_meta( $post_id, 'student_university', true ) ?: get_post_meta( $post_id, 'university', true );
		echo esc_html( $uni ?: '—' );
	} elseif ( 'kh_et_quote' === $column ) {
		$q = get_post_meta( $post_id, 'testimonial_text', true );
		if ( '' === $q ) {
			$q = wp_strip_all_tags( get_post_field( 'post_content', $post_id ) );
		}
		echo esc_html( wp_trim_words( $q, 14, '...' ) );
	}
}
add_action( 'manage_testimonial_posts_custom_column', 'kh_edu_testimonial_admin_column_content', 10, 2 );

/* ============================================================================
 * 5. ADMIN SETTINGS PAGE (`Edu Trust & Classes`)
 * ============================================================================ */

function kh_register_edu_trust_admin() {
	add_menu_page(
		'Education Settings',
		'Education Settings',
		'edit_pages',
		'kh-edu-trust',
		'kh_render_edu_trust_page',
		'dashicons-awards',
		27
	);
}

/**
 * Redirect legacy Study / Work pages cleanly when turned OFF in settings (preserving backups).
 */
function kh_guard_legacy_study_work_pages() {
	if ( is_admin() ) {
		return;
	}
	$s = kh_get_edu_trust_settings();
	if ( is_page( 'study-in-japan' ) && '1' !== $s['enable_legacy_study_page'] ) {
		wp_safe_redirect( home_url( '/language-schools-in-japan/' ), 302 );
		exit;
	}
	if ( is_page( 'work-in-japan' ) && '1' !== $s['enable_legacy_work_page'] ) {
		wp_safe_redirect( home_url( '/education/' ), 302 );
		exit;
	}
}
add_action( 'template_redirect', 'kh_guard_legacy_study_work_pages', 5 );
add_action( 'admin_menu', 'kh_register_edu_trust_admin' );

add_filter(
	'option_page_capability_kh_edu_trust_group',
	function () {
		return 'edit_pages';
	}
);

function kh_register_edu_trust_setting_init() {
	register_setting(
		'kh_edu_trust_group',
		'kh_edu_trust_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'kh_sanitize_edu_trust_settings',
			'default'           => kh_get_edu_trust_defaults(),
		)
	);
}
add_action( 'admin_init', 'kh_register_edu_trust_setting_init' );

function kh_render_edu_trust_page() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		return;
	}
	$s = kh_get_edu_trust_settings();
	?>
	<div class="wrap">
		<h1>Education Consultancy — Homepage Sections, Counters &amp; Classes</h1>
		<p class="description">Turn any Education homepage section <strong>ON or OFF</strong> with one click, edit impact counters, manage Japan intakes, and customize Language Classes.</p>

		<form method="post" action="options.php" id="kh-edu-trust-form" style="max-width:980px;margin-top:16px;">
			<?php settings_fields( 'kh_edu_trust_group' ); ?>

			<h2 class="nav-tab-wrapper kh-et-tabs" style="margin-bottom:18px;">
				<a href="#et-toggles" class="nav-tab nav-tab-active" data-tab="et-toggles">1. Homepage ON/OFF &amp; Counters</a>
				<a href="#et-classes" class="nav-tab" data-tab="et-classes">2. Japanese Language Classes</a>
				<a href="#et-intakes" class="nav-tab" data-tab="et-intakes">3. Upcoming Japan Intakes</a>
			</h2>

			<div id="et-toggles" class="kh-et-panel" style="background:#fff;border:1px solid #ccd0d4;border-radius:6px;padding:18px 22px;">
				<h3 style="margin-top:0;">Homepage Section Visibility (ON / OFF)</h3>
				<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:10px;margin-bottom:18px;">
					<?php
					$toggle_labels = array(
						'show_counters'         => 'Impact Counters Strip (4 Stats)',
						'use_context_strips'    => 'Subpage Context Strips (ON = Custom per page, OFF = Repeat 4 Stats)',
						'show_visitor_counter'  => 'Footer Visitor Counter Badge',
						'show_intakes'          => 'Upcoming Japan Intakes Strip',
						'show_cities'           => 'Study Cities Carousel (Dynamic CPT)',
						'show_language_classes' => 'Japanese Language Classes Carousel',
						'show_partners'         => 'Schools & Universities Marquee',
						'show_testimonials'     => 'Student Testimonials Carousel',
						'show_edu_gallery'      => 'Education Photo Gallery & Lightbox',
						'show_checklist'        => 'Document Checklist Accordion',
						'show_visa_steps'       => 'Visa Process Timeline (Steps 1–6)',
						'show_faq'              => 'FAQ Section',
					);
					foreach ( $toggle_labels as $tk => $tl ) :
						?>
						<label style="display:flex;align-items:center;gap:8px;padding:8px 10px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:6px;">
							<input type="checkbox" name="kh_edu_trust_settings[<?php echo esc_attr( $tk ); ?>]" value="1" <?php checked( $s[ $tk ], '1' ); ?> />
							<span><?php echo esc_html( $tl ); ?></span>
						</label>
					<?php endforeach; ?>
				</div>
				<p class="description" style="margin-bottom:14px;">Need to turn the <strong>EN | 日本語 Translate Button</strong> ON or OFF? Go to <a href="<?php echo esc_url( admin_url( 'admin.php?page=kh-edu-translator' ) ); ?>"><strong>Site Translator</strong></a>.</p>

				<details style="margin:12px 0 16px;border:1px solid #e2e8f0;border-radius:6px;padding:10px 14px;background:#f8fafc;">
					<summary style="cursor:pointer;font-weight:700;color:#475569;">Advanced: Legacy Study &amp; Work Controls (Kept OFF as Backup)</summary>
					<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:10px;margin-top:10px;">
						<label style="display:flex;align-items:center;gap:8px;padding:8px 10px;background:#fff;border:1px solid #e2e8f0;border-radius:6px;">
							<input type="checkbox" name="kh_edu_trust_settings[show_pathway_compare]" value="1" <?php checked( $s['show_pathway_compare'], '1' ); ?> />
							<span>Show Study vs Work Section on Homepage</span>
						</label>
						<label style="display:flex;align-items:center;gap:8px;padding:8px 10px;background:#fff;border:1px solid #e2e8f0;border-radius:6px;">
							<input type="checkbox" name="kh_edu_trust_settings[enable_legacy_study_page]" value="1" <?php checked( $s['enable_legacy_study_page'], '1' ); ?> />
							<span>Enable Legacy /study-in-japan/ Page</span>
						</label>
						<label style="display:flex;align-items:center;gap:8px;padding:8px 10px;background:#fff;border:1px solid #e2e8f0;border-radius:6px;">
							<input type="checkbox" name="kh_edu_trust_settings[enable_legacy_work_page]" value="1" <?php checked( $s['enable_legacy_work_page'], '1' ); ?> />
							<span>Enable Legacy /work-in-japan/ Page</span>
						</label>
					</div>
				</details>

				<table class="form-table">
					<tr>
						<th><label for="edu_visitor_base">Footer Visitor Counter Base</label></th>
						<td><input type="number" id="edu_visitor_base" name="kh_edu_trust_settings[visitor_base_count]" value="<?php echo esc_attr( (string) $s['visitor_base_count'] ); ?>" min="0" class="small-text" /> <span class="description">Separate Education visitor counter shown subtly in the Education footer.</span></td>
					</tr>
				</table>
				<hr>
				<h3>4 Impact Counters (Education Home)</h3>
				<table class="widefat striped" style="margin-top:8px;">
					<thead><tr><th>#</th><th>Stat Value (e.g. 500+, 98%)</th><th>Label</th></tr></thead>
					<tbody>
						<?php for ( $i = 0; $i < 4; $i++ ) : ?>
						<tr>
							<td><strong>Counter <?php echo (int) ( $i + 1 ); ?></strong></td>
							<td><input type="text" name="kh_edu_trust_settings[counters][<?php echo (int) $i; ?>][num]" value="<?php echo esc_attr( $s['counters'][ $i ]['num'] ); ?>" style="width:100%;" /></td>
							<td><input type="text" name="kh_edu_trust_settings[counters][<?php echo (int) $i; ?>][label]" value="<?php echo esc_attr( $s['counters'][ $i ]['label'] ); ?>" style="width:100%;" /></td>
						</tr>
						<?php endfor; ?>
					</tbody>
				</table>

				<h3 style="margin-top:22px;">Dynamic Subpage Context Strips (Editable per Page)</h3>
				<p class="description">When <strong>Subpage Context Strips</strong> is ON above, each subpage shows its own 4 highlights instead of repeating the Home counters. Uncheck it anytime to undo.</p>
				<?php
				$subpage_titles = array(
					'study-in-japan'            => 'Study in Japan Page (/study-in-japan/)',
					'language-schools-in-japan' => 'Language Schools in Japan (/language-schools-in-japan/)',
					'universities-in-japan'     => 'Universities in Japan (/universities-in-japan/)',
					'work-in-japan'             => 'Work in Japan Page (/work-in-japan/)',
					'about'                     => 'About Page (/about/)',
					'services'                  => 'Services Page (/services/)',
				);
				foreach ( $subpage_titles as $sp_slug => $sp_title ) :
					?>
					<details style="margin-top:10px;border:1px solid #e2e8f0;border-radius:6px;padding:10px 14px;background:#f8fafc;">
						<summary style="cursor:pointer;font-weight:700;color:#1e293b;"><?php echo esc_html( $sp_title ); ?></summary>
						<table class="widefat striped" style="margin-top:10px;">
							<thead><tr><th>#</th><th>Highlight Title / Value</th><th>Subtitle / Label</th></tr></thead>
							<tbody>
								<?php for ( $i = 0; $i < 4; $i++ ) : ?>
								<tr>
									<td><strong>Item <?php echo (int) ( $i + 1 ); ?></strong></td>
									<td><input type="text" name="kh_edu_trust_settings[subpage_strips][<?php echo esc_attr( $sp_slug ); ?>][<?php echo (int) $i; ?>][num]" value="<?php echo esc_attr( $s['subpage_strips'][ $sp_slug ][ $i ]['num'] ); ?>" style="width:100%;" /></td>
									<td><input type="text" name="kh_edu_trust_settings[subpage_strips][<?php echo esc_attr( $sp_slug ); ?>][<?php echo (int) $i; ?>][label]" value="<?php echo esc_attr( $s['subpage_strips'][ $sp_slug ][ $i ]['label'] ); ?>" style="width:100%;" /></td>
								</tr>
								<?php endfor; ?>
							</tbody>
						</table>
					</details>
				<?php endforeach; ?>
			</div>

			<div id="et-classes" class="kh-et-panel" style="display:none;background:#fff;border:1px solid #ccd0d4;border-radius:6px;padding:18px 22px;">
				<p style="margin:0 0 12px;padding:10px 14px;background:#f0f6fc;border-left:4px solid #2271b1;border-radius:4px;font-size:13px;">
					<strong>How to update:</strong> Change any class title, timing, or description below and click <strong>Save Education Settings</strong> at the bottom. Updates show immediately on the Education homepage.
				</p>
				<table class="form-table">
					<tr><th>Top Label (Badge)</th><td><input type="text" name="kh_edu_trust_settings[lang_badge]" value="<?php echo esc_attr( $s['lang_badge'] ); ?>" style="width:100%;" /></td></tr>
					<tr><th>Section Heading</th><td><input type="text" name="kh_edu_trust_settings[lang_heading]" value="<?php echo esc_attr( $s['lang_heading'] ); ?>" style="width:100%;" /></td></tr>
					<tr><th>Short Intro</th><td><textarea name="kh_edu_trust_settings[lang_subheading]" rows="2" style="width:100%;"><?php echo esc_textarea( $s['lang_subheading'] ); ?></textarea></td></tr>
					<tr><th>Bottom Schedule Banner</th><td><input type="text" name="kh_edu_trust_settings[lang_intake_note]" value="<?php echo esc_attr( $s['lang_intake_note'] ); ?>" style="width:100%;" /></td></tr>
					<tr><th>Button Text</th><td><input type="text" name="kh_edu_trust_settings[lang_cta_text]" value="<?php echo esc_attr( $s['lang_cta_text'] ); ?>" class="regular-text" /></td></tr>
				</table>
				<hr>
				<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
					<h3 style="margin:0;">Class Batches &amp; Timings</h3>
					<button type="button" class="button button-secondary" id="kh-add-class-row">+ Add New Class / Batch</button>
				</div>
				<div id="kh-class-rows"></div>
				<input type="hidden" name="kh_edu_trust_settings[lang_classes_json]" id="kh-lang-classes-json" value="<?php echo esc_attr( wp_json_encode( $s['lang_classes'] ) ); ?>" />
			</div>

			<div id="et-intakes" class="kh-et-panel" style="display:none;background:#fff;border:1px solid #ccd0d4;border-radius:6px;padding:18px 22px;">
				<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
					<div>
						<h3 style="margin:0;">Upcoming Japan Intakes (Add / Remove Unlimited)</h3>
						<p class="description" style="margin:2px 0 0;">All intakes automatically display in a clean filterable carousel on the Education homepage.</p>
					</div>
					<button type="button" class="button button-secondary" id="kh-add-intake-row">+ Add Intake</button>
				</div>
				<div id="kh-intake-rows"></div>
				<input type="hidden" name="kh_edu_trust_settings[intakes_json]" id="kh-intakes-json" value="<?php echo esc_attr( wp_json_encode( $s['intakes'] ) ); ?>" />
			</div>

			<?php submit_button( 'Save Education Settings' ); ?>
		</form>
	</div>
	<script>
	(function(){
		var tabs = document.querySelectorAll('.kh-et-tabs .nav-tab');
		var panels = document.querySelectorAll('.kh-et-panel');
		tabs.forEach(function(t){
			t.addEventListener('click', function(e){
				e.preventDefault();
				tabs.forEach(function(x){ x.classList.remove('nav-tab-active'); });
				panels.forEach(function(p){ p.style.display = 'none'; });
				t.classList.add('nav-tab-active');
				document.getElementById(t.dataset.tab).style.display = 'block';
			});
		});

		var rowsWrap = document.getElementById('kh-class-rows');
		var jsonInput = document.getElementById('kh-lang-classes-json');
		var classes = [];
		try { classes = JSON.parse(jsonInput.value || '[]'); } catch(e) { classes = []; }

		function esc(v){ return (v||'').replace(/&/g,'&amp;').replace(/"/g,'&quot;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }
		function syncJson() { jsonInput.value = JSON.stringify(classes); }
		function renderRows() {
			rowsWrap.innerHTML = '';
			classes.forEach(function(item, idx){
				var card = document.createElement('div');
				card.style.cssText = 'border:1px solid #dcdcde;border-radius:6px;padding:12px 14px;margin-bottom:12px;background:#f9f9fb;';
				card.innerHTML =
					'<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">' +
						'<strong style="font-size:14px;">Class #' + (idx+1) + (item.level ? ' — ' + esc(item.level) : '') + '</strong>' +
						'<button type="button" class="button-link-delete kh-del-class" data-idx="'+idx+'">Remove</button>' +
					'</div>' +
					'<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;margin-bottom:10px;">' +
						'<label style="display:block;font-size:12px;font-weight:600;color:#334155;">Level<input type="text" style="width:100%;margin-top:3px;" placeholder="e.g. JLPT N5" value="'+esc(item.level)+'" data-k="level" data-idx="'+idx+'" /></label>' +
						'<label style="display:block;font-size:12px;font-weight:600;color:#334155;">Class Name<input type="text" style="width:100%;margin-top:3px;" placeholder="e.g. Beginner Japanese (N5)" value="'+esc(item.title)+'" data-k="title" data-idx="'+idx+'" /></label>' +
						'<label style="display:block;font-size:12px;font-weight:600;color:#334155;">Status Tag<input type="text" style="width:100%;margin-top:3px;" placeholder="e.g. Admissions Open / Online Batch" value="'+esc(item.status)+'" data-k="status" data-idx="'+idx+'" /></label>' +
					'</div>' +
					'<div style="display:grid;grid-template-columns:1fr 2fr;gap:10px;margin-bottom:10px;">' +
						'<label style="display:block;font-size:12px;font-weight:600;color:#334155;">Duration<input type="text" style="width:100%;margin-top:3px;" placeholder="e.g. 3 Months" value="'+esc(item.duration)+'" data-k="duration" data-idx="'+idx+'" /></label>' +
						'<label style="display:block;font-size:12px;font-weight:600;color:#334155;">Class Timings / Shifts<input type="text" style="width:100%;margin-top:3px;" placeholder="e.g. 6–7 AM · 8–9 AM (Physical)" value="'+esc(item.shift)+'" data-k="shift" data-idx="'+idx+'" /></label>' +
					'</div>' +
					'<label style="display:block;font-size:12px;font-weight:600;color:#334155;">Short Description<textarea rows="2" style="width:100%;margin-top:3px;" placeholder="What students will learn in this class..." data-k="highlights" data-idx="'+idx+'">'+esc(item.highlights)+'</textarea></label>';
				rowsWrap.appendChild(card);
			});
			syncJson();
		}

		rowsWrap.addEventListener('input', function(e){
			var el = e.target;
			if (el.dataset && el.dataset.k !== undefined) {
				classes[parseInt(el.dataset.idx, 10)][el.dataset.k] = el.value;
				syncJson();
			}
		});
		rowsWrap.addEventListener('click', function(e){
			if (e.target.classList.contains('kh-del-class')) {
				classes.splice(parseInt(e.target.dataset.idx, 10), 1);
				renderRows();
			}
		});
		document.getElementById('kh-add-class-row').addEventListener('click', function(){
			classes.push({ level: 'JLPT N5', title: 'New Japanese Course', duration: '3 Months', shift: 'Morning / Day', status: 'Open', highlights: '' });
			renderRows();
		});
		renderRows();

		// Dynamic Unlimited Japan Intakes Repeater
		var inWrap = document.getElementById('kh-intake-rows');
		var inJson = document.getElementById('kh-intakes-json');
		var intakes = [];
		try { intakes = JSON.parse(inJson.value || '[]'); } catch(e) { intakes = []; }

		function syncIntakes() { inJson.value = JSON.stringify(intakes); }
		function renderIntakes() {
			inWrap.innerHTML = '';
			intakes.forEach(function(it, idx){
				var tp = it.type || 'open';
				var card = document.createElement('div');
				card.style.cssText = 'border:1px solid #dcdcde;border-radius:6px;padding:12px 14px;margin-bottom:10px;background:#f9f9fb;';
				card.innerHTML =
					'<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">' +
						'<strong>Intake #' + (idx+1) + '</strong>' +
						'<button type="button" class="button-link-delete kh-del-intake" data-idx="'+idx+'">Remove</button>' +
					'</div>' +
					'<div style="display:grid;grid-template-columns:1.2fr 0.9fr 1fr 1fr;gap:8px;margin-bottom:8px;">' +
						'<input type="text" placeholder="Intake Name (e.g. April 2027)" value="'+esc(it.name)+'" data-ik="name" data-idx="'+idx+'" />' +
						'<select data-ik="type" data-idx="'+idx+'">' +
							'<option value="open"'+(tp==='open'?' selected':'')+'>Filter: Open Now</option>' +
							'<option value="upcoming"'+(tp==='upcoming'?' selected':'')+'>Filter: Upcoming</option>' +
						'</select>' +
						'<input type="text" placeholder="Badge (e.g. Admissions Open)" value="'+esc(it.status)+'" data-ik="status" data-idx="'+idx+'" />' +
						'<input type="text" placeholder="Deadline (e.g. Apply Oct – Nov)" value="'+esc(it.deadline)+'" data-ik="deadline" data-idx="'+idx+'" />' +
					'</div>' +
					'<input type="text" style="width:100%;" placeholder="Short description / note" value="'+esc(it.note)+'" data-ik="note" data-idx="'+idx+'" />';
				inWrap.appendChild(card);
			});
			syncIntakes();
		}
		inWrap.addEventListener('input', function(e){
			var el = e.target;
			if (el.dataset && el.dataset.ik) {
				intakes[parseInt(el.dataset.idx, 10)][el.dataset.ik] = el.value;
				syncIntakes();
			}
		});
		inWrap.addEventListener('change', function(e){
			var el = e.target;
			if (el.dataset && el.dataset.ik) {
				intakes[parseInt(el.dataset.idx, 10)][el.dataset.ik] = el.value;
				syncIntakes();
			}
		});
		inWrap.addEventListener('click', function(e){
			if (e.target.classList.contains('kh-del-intake')) {
				intakes.splice(parseInt(e.target.dataset.idx, 10), 1);
				renderIntakes();
			}
		});
		document.getElementById('kh-add-intake-row').addEventListener('click', function(){
			intakes.push({ name: 'New Intake', type: 'upcoming', status: 'Upcoming', deadline: 'TBA', note: '' });
			renderIntakes();
		});
		renderIntakes();
	})();
	</script>
	<?php
}
