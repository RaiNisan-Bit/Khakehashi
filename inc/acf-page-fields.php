<?php
/**
 * ACF Free Local Field Groups for Page Content Editing.
 *
 * Registers tabbed, page-scoped ACF Free field groups for:
 * - Programmes (`programmes`)
 * - Safety & Info (`safety-info`)
 * - Plan Your Tour (`plan-your-tour`)
 * - Booking (`booking`)
 * - Resources (`resources`)
 * - Contact (`travel-contact`)
 *
 * All fields are optional — leaving any field blank falls back to the template's
 * built-in default copy or image.
 *
 * @package Khakehashi_Educational_Tours
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ============================================================================
 * 1. TARGET PAGE ID RESOLUTION & CACHE INVALIDATION
 * ============================================================================ */

/**
 * Resolve and cache the 6 target page IDs so frontend requests do not run
 * uncached `get_page_by_path()` SQL queries on every page load.
 *
 * @return array<string, int>
 */
function kh_get_acf_target_page_ids() {
	$cached = get_transient( 'kh_acf_page_ids_v2' );
	if ( is_array( $cached ) ) {
		return $cached;
	}

	$slugs = array( 'programmes', 'safety-info', 'plan-your-tour', 'booking', 'resources', 'travel-contact' );
	$ids   = array();
	foreach ( $slugs as $slug ) {
		$page         = get_page_by_path( $slug );
		$ids[ $slug ] = ( $page && ! empty( $page->ID ) ) ? (int) $page->ID : 0;
	}

	set_transient( 'kh_acf_page_ids_v2', $ids, 12 * HOUR_IN_SECONDS );
	return $ids;
}

/**
 * Invalidate cached ACF target page IDs when pages are saved or trashed.
 */
function kh_flush_acf_page_ids_cache() {
	delete_transient( 'kh_acf_page_ids_v2' );
}
add_action( 'save_post_page', 'kh_flush_acf_page_ids_cache' );
add_action( 'trashed_post', 'kh_flush_acf_page_ids_cache' );

/* ============================================================================
 * 2. LOCAL ACF FREE FIELD GROUP REGISTRATION
 * ============================================================================ */

/**
 * Register local ACF Free page field groups on `acf/init`.
 */
function kh_register_acf_page_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$page_ids                  = kh_get_acf_target_page_ids();
	$default_text_instruction  = 'Leave blank to use default text/image';
	$default_image_instruction = 'Leave blank to use default text/image';

	/* =========================================================================
	 * 1. PROGRAMMES PAGE (`programmes`)
	 * ========================================================================= */
	$prog_page_id = isset( $page_ids['programmes'] ) ? (int) $page_ids['programmes'] : 0;
	if ( $prog_page_id > 0 ) {
		acf_add_local_field_group(
			array(
				'key'                   => 'group_kh_prog_fields',
				'title'                 => 'Programmes Page Content',
				'fields'                => array(
					array(
						'key'       => 'field_kh_prog_tab_hero',
						'label'     => 'Hero Section',
						'name'      => '',
						'type'      => 'tab',
						'placement' => 'top',
					),
					array(
						'key'          => 'field_kh_prog_hero_eyebrow',
						'label'        => 'Hero Eyebrow',
						'name'         => 'prog_hero_eyebrow',
						'type'         => 'text',
						'instructions' => $default_text_instruction,
						'placeholder'  => 'e.g. Educational Programmes in Japan',
					),
					array(
						'key'          => 'field_kh_prog_hero_title',
						'label'        => 'Hero Title',
						'name'         => 'prog_hero_title',
						'type'         => 'text',
						'instructions' => $default_text_instruction,
						'placeholder'  => 'e.g. Structured Learning Beyond the Classroom',
					),
					array(
						'key'          => 'field_kh_prog_hero_desc',
						'label'        => 'Hero Description',
						'name'         => 'prog_hero_desc',
						'type'         => 'textarea',
						'rows'         => 3,
						'instructions' => $default_text_instruction,
						'placeholder'  => 'Brief overview of the Japan educational tour programmes...',
					),
					array(
						'key'           => 'field_kh_prog_hero_image',
						'label'         => 'Hero Image',
						'name'          => 'prog_hero_image',
						'type'          => 'image',
						'return_format' => 'url',
						'preview_size'  => 'medium',
						'library'       => 'all',
						'instructions'  => $default_image_instruction,
					),
					array(
						'key'          => 'field_kh_prog_badge_top',
						'label'        => 'Hero Badge Top Label',
						'name'         => 'prog_badge_top',
						'type'         => 'text',
						'instructions' => $default_text_instruction,
						'placeholder'  => 'e.g. Curriculum-Aligned',
					),
					array(
						'key'          => 'field_kh_prog_badge_main',
						'label'        => 'Hero Badge Main Text',
						'name'         => 'prog_badge_main',
						'type'         => 'text',
						'instructions' => $default_text_instruction,
						'placeholder'  => 'e.g. Grades 8–12 & Colleges',
					),
					array(
						'key'       => 'field_kh_prog_tab_sections',
						'label'     => 'Sections & CTA',
						'name'      => '',
						'type'      => 'tab',
						'placement' => 'top',
					),
					array(
						'key'          => 'field_kh_prog_themes_heading',
						'label'        => 'Learning Themes Heading',
						'name'         => 'prog_themes_heading',
						'type'         => 'text',
						'instructions' => $default_text_instruction,
						'placeholder'  => 'e.g. Six Core Learning Themes',
					),
					array(
						'key'          => 'field_kh_prog_themes_sub',
						'label'        => 'Learning Themes Subheading',
						'name'         => 'prog_themes_sub',
						'type'         => 'textarea',
						'rows'         => 2,
						'instructions' => $default_text_instruction,
						'placeholder'  => 'Supporting description for the learning themes grid...',
					),
					array(
						'key'          => 'field_kh_prog_tw_heading',
						'label'        => 'Teacher Workshops Heading',
						'name'         => 'prog_tw_heading',
						'type'         => 'text',
						'instructions' => $default_text_instruction,
						'placeholder'  => 'e.g. Teacher Workshops & Japanese Pedagogy',
					),
					array(
						'key'          => 'field_kh_prog_tw_sub',
						'label'        => 'Teacher Workshops Subheading',
						'name'         => 'prog_tw_sub',
						'type'         => 'textarea',
						'rows'         => 2,
						'instructions' => $default_text_instruction,
						'placeholder'  => 'Supporting description for the teacher workshops section...',
					),
					array(
						'key'          => 'field_kh_prog_cta_heading',
						'label'        => 'Bottom CTA Heading',
						'name'         => 'prog_cta_heading',
						'type'         => 'text',
						'instructions' => $default_text_instruction,
						'placeholder'  => 'e.g. Ready to Design Your School Programme?',
					),
					array(
						'key'          => 'field_kh_prog_cta_desc',
						'label'        => 'Bottom CTA Description',
						'name'         => 'prog_cta_desc',
						'type'         => 'textarea',
						'rows'         => 2,
						'instructions' => $default_text_instruction,
						'placeholder'  => 'Encourage schools to request a custom proposal...',
					),
				),
				'location'              => array(
					array(
						array(
							'param'    => 'page',
							'operator' => '==',
							'value'    => (string) $prog_page_id,
						),
					),
				),
				'menu_order'            => 0,
				'position'              => 'normal',
				'style'                 => 'default',
				'label_placement'       => 'top',
				'instruction_placement' => 'label',
				'active'                => true,
			)
		);
	}

	/* =========================================================================
	 * 2. SAFETY & INFO PAGE (`safety-info`)
	 * ========================================================================= */
	$safety_page_id = isset( $page_ids['safety-info'] ) ? (int) $page_ids['safety-info'] : 0;
	if ( $safety_page_id > 0 ) {
		acf_add_local_field_group(
			array(
				'key'                   => 'group_kh_safety_fields',
				'title'                 => 'Safety & Info Page Content',
				'fields'                => array(
					array(
						'key'       => 'field_kh_safety_tab_hero',
						'label'     => 'Hero & Callout',
						'name'      => '',
						'type'      => 'tab',
						'placement' => 'top',
					),
					array(
						'key'          => 'field_kh_safety_hero_eyebrow',
						'label'        => 'Hero Eyebrow',
						'name'         => 'safety_hero_eyebrow',
						'type'         => 'text',
						'instructions' => $default_text_instruction,
						'placeholder'  => 'e.g. Student Safety & Parent Assurance',
					),
					array(
						'key'          => 'field_kh_safety_hero_title',
						'label'        => 'Hero Title',
						'name'         => 'safety_hero_title',
						'type'         => 'text',
						'instructions' => $default_text_instruction,
						'placeholder'  => 'e.g. Safety First, Every Step of the Way',
					),
					array(
						'key'          => 'field_kh_safety_hero_desc',
						'label'        => 'Hero Description',
						'name'         => 'safety_hero_desc',
						'type'         => 'textarea',
						'rows'         => 3,
						'instructions' => $default_text_instruction,
						'placeholder'  => 'Overview of student safety protocols and supervision...',
					),
					array(
						'key'           => 'field_kh_safety_hero_image',
						'label'         => 'Hero Image',
						'name'          => 'safety_hero_image',
						'type'          => 'image',
						'return_format' => 'url',
						'preview_size'  => 'medium',
						'library'       => 'all',
						'instructions'  => $default_image_instruction,
					),
					array(
						'key'          => 'field_kh_safety_callout_text',
						'label'        => 'Safety Callout Text',
						'name'         => 'safety_callout_text',
						'type'         => 'textarea',
						'rows'         => 2,
						'instructions' => $default_text_instruction,
						'placeholder'  => 'Highlighted reassurance note for parents and principals...',
					),
					array(
						'key'       => 'field_kh_safety_tab_standards',
						'label'     => 'Standards & Checklist',
						'name'      => '',
						'type'      => 'tab',
						'placement' => 'top',
					),
					array(
						'key'          => 'field_kh_safety_pillars_heading',
						'label'        => 'Safety Pillars Heading',
						'name'         => 'safety_pillars_heading',
						'type'         => 'text',
						'instructions' => $default_text_instruction,
						'placeholder'  => 'e.g. Our Safety & Supervision Standards',
					),
					array(
						'key'          => 'field_kh_safety_pillars_sub',
						'label'        => 'Safety Pillars Subheading',
						'name'         => 'safety_pillars_sub',
						'type'         => 'textarea',
						'rows'         => 2,
						'instructions' => $default_text_instruction,
						'placeholder'  => 'Supporting summary of key safety pillars...',
					),
					array(
						'key'          => 'field_kh_safety_hotel_title',
						'label'        => 'Hotel Standards Title',
						'name'         => 'safety_hotel_title',
						'type'         => 'text',
						'instructions' => $default_text_instruction,
						'placeholder'  => 'e.g. Vetted Student-Friendly Accommodation',
					),
					array(
						'key'          => 'field_kh_safety_hotel_desc',
						'label'        => 'Hotel Standards Description',
						'name'         => 'safety_hotel_desc',
						'type'         => 'textarea',
						'rows'         => 3,
						'instructions' => $default_text_instruction,
						'placeholder'  => 'Details on hotel vetting, rooming, and curfew protocols...',
					),
					array(
						'key'          => 'field_kh_safety_payment_title',
						'label'        => 'Payment & Transparency Title',
						'name'         => 'safety_payment_title',
						'type'         => 'text',
						'instructions' => $default_text_instruction,
						'placeholder'  => 'e.g. Clear Pricing & School Documentation',
					),
					array(
						'key'          => 'field_kh_safety_payment_desc',
						'label'        => 'Payment & Transparency Description',
						'name'         => 'safety_payment_desc',
						'type'         => 'textarea',
						'rows'         => 3,
						'instructions' => $default_text_instruction,
						'placeholder'  => 'Details on itemised quotes, invoicing, and refund terms...',
					),
					array(
						'key'          => 'field_kh_safety_checklist_items',
						'label'        => 'Pre-Departure Checklist Items',
						'name'         => 'safety_checklist_items',
						'type'         => 'textarea',
						'rows'         => 5,
						'instructions' => 'One checklist item per line (leave blank for defaults)',
						'placeholder'  => "Valid passport & Japan group visa documentation\nComprehensive travel & medical insurance\nSigned parent consent & medical disclosure form",
					),
					array(
						'key'          => 'field_kh_safety_emergency_desc',
						'label'        => 'Emergency Support Description',
						'name'         => 'safety_emergency_desc',
						'type'         => 'textarea',
						'rows'         => 2,
						'instructions' => $default_text_instruction,
						'placeholder'  => '24/7 Japan-based emergency coordination and escalation details...',
					),
				),
				'location'              => array(
					array(
						array(
							'param'    => 'page',
							'operator' => '==',
							'value'    => (string) $safety_page_id,
						),
					),
				),
				'menu_order'            => 0,
				'position'              => 'normal',
				'style'                 => 'default',
				'label_placement'       => 'top',
				'instruction_placement' => 'label',
				'active'                => true,
			)
		);
	}

	/* =========================================================================
	 * 3. PLAN YOUR TOUR PAGE (`plan-your-tour`)
	 * ========================================================================= */
	$plan_page_id = isset( $page_ids['plan-your-tour'] ) ? (int) $page_ids['plan-your-tour'] : 0;
	if ( $plan_page_id > 0 ) {
		acf_add_local_field_group(
			array(
				'key'                   => 'group_kh_plan_fields',
				'title'                 => 'Plan Your Tour Page Content',
				'fields'                => array(
					array(
						'key'       => 'field_kh_plan_tab_hero',
						'label'     => 'Hero & Steps',
						'name'      => '',
						'type'      => 'tab',
						'placement' => 'top',
					),
					array(
						'key'          => 'field_kh_plan_hero_eyebrow',
						'label'        => 'Hero Eyebrow',
						'name'         => 'plan_hero_eyebrow',
						'type'         => 'text',
						'instructions' => $default_text_instruction,
						'placeholder'  => 'e.g. Step-by-Step Tour Planning',
					),
					array(
						'key'          => 'field_kh_plan_hero_title',
						'label'        => 'Hero Title',
						'name'         => 'plan_hero_title',
						'type'         => 'text',
						'instructions' => $default_text_instruction,
						'placeholder'  => 'e.g. Plan Your School Tour to Japan',
					),
					array(
						'key'          => 'field_kh_plan_hero_desc',
						'label'        => 'Hero Description',
						'name'         => 'plan_hero_desc',
						'type'         => 'textarea',
						'rows'         => 3,
						'instructions' => $default_text_instruction,
						'placeholder'  => 'How Khakehashi guides schools from initial inquiry to departure...',
					),
					array(
						'key'           => 'field_kh_plan_hero_image',
						'label'         => 'Hero Image',
						'name'          => 'plan_hero_image',
						'type'          => 'image',
						'return_format' => 'url',
						'preview_size'  => 'medium',
						'library'       => 'all',
						'instructions'  => $default_image_instruction,
					),
					array(
						'key'          => 'field_kh_plan_steps_heading',
						'label'        => 'Planning Steps Heading',
						'name'         => 'plan_steps_heading',
						'type'         => 'text',
						'instructions' => $default_text_instruction,
						'placeholder'  => 'e.g. How Planning Works',
					),
					array(
						'key'       => 'field_kh_plan_tab_prep',
						'label'     => 'Prepare & Form',
						'name'      => '',
						'type'      => 'tab',
						'placement' => 'top',
					),
					array(
						'key'          => 'field_kh_plan_prep_heading',
						'label'        => 'Preparation Section Heading',
						'name'         => 'plan_prep_heading',
						'type'         => 'text',
						'instructions' => $default_text_instruction,
						'placeholder'  => 'e.g. What to Prepare Before Requesting a Proposal',
					),
					array(
						'key'          => 'field_kh_plan_prep_desc',
						'label'        => 'Preparation Section Description',
						'name'         => 'plan_prep_desc',
						'type'         => 'textarea',
						'rows'         => 2,
						'instructions' => $default_text_instruction,
						'placeholder'  => 'Brief note on dates, group size, and learning goals...',
					),
					array(
						'key'          => 'field_kh_plan_form_heading',
						'label'        => 'Proposal Form Heading',
						'name'         => 'plan_form_heading',
						'type'         => 'text',
						'instructions' => $default_text_instruction,
						'placeholder'  => 'e.g. Request Your Custom School Proposal',
					),
				),
				'location'              => array(
					array(
						array(
							'param'    => 'page',
							'operator' => '==',
							'value'    => (string) $plan_page_id,
						),
					),
				),
				'menu_order'            => 0,
				'position'              => 'normal',
				'style'                 => 'default',
				'label_placement'       => 'top',
				'instruction_placement' => 'label',
				'active'                => true,
			)
		);
	}

	/* =========================================================================
	 * 4. BOOKING PAGE (`booking`)
	 * ========================================================================= */
	$book_page_id = isset( $page_ids['booking'] ) ? (int) $page_ids['booking'] : 0;
	if ( $book_page_id > 0 ) {
		acf_add_local_field_group(
			array(
				'key'                   => 'group_kh_book_fields',
				'title'                 => 'Booking Page Content',
				'fields'                => array(
					array(
						'key'       => 'field_kh_book_tab_hero',
						'label'     => 'Hero & Trust Strip',
						'name'      => '',
						'type'      => 'tab',
						'placement' => 'top',
					),
					array(
						'key'          => 'field_kh_book_hero_eyebrow',
						'label'        => 'Hero Eyebrow',
						'name'         => 'book_hero_eyebrow',
						'type'         => 'text',
						'instructions' => $default_text_instruction,
						'placeholder'  => 'e.g. School & Group Proposals',
					),
					array(
						'key'          => 'field_kh_book_hero_title',
						'label'        => 'Hero Title',
						'name'         => 'book_hero_title',
						'type'         => 'text',
						'instructions' => $default_text_instruction,
						'placeholder'  => 'e.g. Request an Educational Tour Proposal',
					),
					array(
						'key'          => 'field_kh_book_hero_desc',
						'label'        => 'Hero Description',
						'name'         => 'book_hero_desc',
						'type'         => 'textarea',
						'rows'         => 3,
						'instructions' => $default_text_instruction,
						'placeholder'  => 'Explain what happens after submitting the booking form...',
					),
				),
				'location'              => array(
					array(
						array(
							'param'    => 'page',
							'operator' => '==',
							'value'    => (string) $book_page_id,
						),
					),
				),
				'menu_order'            => 0,
				'position'              => 'normal',
				'style'                 => 'default',
				'label_placement'       => 'top',
				'instruction_placement' => 'label',
				'active'                => true,
			)
		);
	}

	/* =========================================================================
	 * 5. RESOURCES PAGE (`resources`)
	 * ========================================================================= */
	$res_page_id = isset( $page_ids['resources'] ) ? (int) $page_ids['resources'] : 0;
	if ( $res_page_id > 0 ) {
		acf_add_local_field_group(
			array(
				'key'                   => 'group_kh_res_fields',
				'title'                 => 'Resources Page Content',
				'fields'                => array(
					array(
						'key'       => 'field_kh_res_tab_hero',
						'label'     => 'Hero & Library',
						'name'      => '',
						'type'      => 'tab',
						'placement' => 'top',
					),
					array(
						'key'          => 'field_kh_res_hero_eyebrow',
						'label'        => 'Hero Eyebrow',
						'name'         => 'res_hero_eyebrow',
						'type'         => 'text',
						'instructions' => $default_text_instruction,
						'placeholder'  => 'e.g. Guides & Downloads',
					),
					array(
						'key'          => 'field_kh_res_hero_title',
						'label'        => 'Hero Title',
						'name'         => 'res_hero_title',
						'type'         => 'text',
						'instructions' => $default_text_instruction,
						'placeholder'  => 'e.g. Resources for Schools, Parents & Students',
					),
					array(
						'key'          => 'field_kh_res_hero_desc',
						'label'        => 'Hero Description',
						'name'         => 'res_hero_desc',
						'type'         => 'textarea',
						'rows'         => 3,
						'instructions' => $default_text_instruction,
						'placeholder'  => 'Overview of checklists, parent packs, and sample itineraries...',
					),
					array(
						'key'           => 'field_kh_res_hero_image',
						'label'         => 'Hero Image',
						'name'          => 'res_hero_image',
						'type'          => 'image',
						'return_format' => 'url',
						'preview_size'  => 'medium',
						'library'       => 'all',
						'instructions'  => $default_image_instruction,
					),
					array(
						'key'          => 'field_kh_res_lib_heading',
						'label'        => 'Resource Library Heading',
						'name'         => 'res_lib_heading',
						'type'         => 'text',
						'instructions' => $default_text_instruction,
						'placeholder'  => 'e.g. Downloadable Guides & Templates',
					),
					array(
						'key'          => 'field_kh_res_lib_sub',
						'label'        => 'Resource Library Subheading',
						'name'         => 'res_lib_sub',
						'type'         => 'textarea',
						'rows'         => 2,
						'instructions' => $default_text_instruction,
						'placeholder'  => 'Supporting description for the resource library...',
					),
					array(
						'key'       => 'field_kh_res_tab_cta',
						'label'     => 'Bottom CTA',
						'name'      => '',
						'type'      => 'tab',
						'placement' => 'top',
					),
					array(
						'key'          => 'field_kh_res_cta_heading',
						'label'        => 'Bottom CTA Heading',
						'name'         => 'res_cta_heading',
						'type'         => 'text',
						'instructions' => $default_text_instruction,
						'placeholder'  => 'e.g. Need a Custom Parent Briefing Pack?',
					),
					array(
						'key'          => 'field_kh_res_cta_desc',
						'label'        => 'Bottom CTA Description',
						'name'         => 'res_cta_desc',
						'type'         => 'textarea',
						'rows'         => 2,
						'instructions' => $default_text_instruction,
						'placeholder'  => 'Invite schools to reach out for tailored materials...',
					),
				),
				'location'              => array(
					array(
						array(
							'param'    => 'page',
							'operator' => '==',
							'value'    => (string) $res_page_id,
						),
					),
				),
				'menu_order'            => 0,
				'position'              => 'normal',
				'style'                 => 'default',
				'label_placement'       => 'top',
				'instruction_placement' => 'label',
				'active'                => true,
			)
		);
	}

	/* =========================================================================
	 * 6. CONTACT PAGE (`travel-contact`)
	 * ========================================================================= */
	$contact_page_id = isset( $page_ids['travel-contact'] ) ? (int) $page_ids['travel-contact'] : 0;
	if ( $contact_page_id > 0 ) {
		acf_add_local_field_group(
			array(
				'key'                   => 'group_kh_contact_fields',
				'title'                 => 'Contact Page — Content',
				'fields'                => array(
					array(
						'key'       => 'field_kh_contact_tab_hero',
						'label'     => 'Hero Section',
						'name'      => '',
						'type'      => 'tab',
						'placement' => 'top',
					),
					array(
						'key'          => 'field_kh_contact_hero_tag',
						'label'        => 'Hero Tag / Eyebrow',
						'name'         => 'contact_hero_tagline',
						'type'         => 'text',
						'instructions' => $default_text_instruction,
						'placeholder'  => 'e.g. Get In Touch',
					),
					array(
						'key'          => 'field_kh_contact_hero_title',
						'label'        => 'Hero Title',
						'name'         => 'contact_hero_title',
						'type'         => 'text',
						'instructions' => $default_text_instruction,
						'placeholder'  => 'e.g. Connect With Our Educational Tour Team',
					),
					array(
						'key'          => 'field_kh_contact_hero_desc',
						'label'        => 'Hero Description',
						'name'         => 'contact_hero_desc',
						'type'         => 'textarea',
						'rows'         => 3,
						'instructions' => $default_text_instruction,
						'placeholder'  => 'Brief introduction for school coordinators, teachers, and parents...',
					),
					array(
						'key'       => 'field_kh_contact_tab_cards',
						'label'     => 'Contact Info Cards',
						'name'      => '',
						'type'      => 'tab',
						'placement' => 'top',
					),
					array(
						'key'          => 'field_kh_contact_card1_title',
						'label'        => 'Card 1 Title',
						'name'         => 'contact_card1_title',
						'type'         => 'text',
						'instructions' => $default_text_instruction,
						'placeholder'  => 'e.g. Kathmandu Office',
					),
					array(
						'key'          => 'field_kh_contact_card1_content',
						'label'        => 'Card 1 Content',
						'name'         => 'contact_card1_content',
						'type'         => 'textarea',
						'rows'         => 3,
						'instructions' => $default_text_instruction,
						'placeholder'  => 'Office address, visiting hours, or location details...',
					),
					array(
						'key'          => 'field_kh_contact_card2_title',
						'label'        => 'Card 2 Title',
						'name'         => 'contact_card2_title',
						'type'         => 'text',
						'instructions' => $default_text_instruction,
						'placeholder'  => 'e.g. Phone & WhatsApp',
					),
					array(
						'key'          => 'field_kh_contact_card2_content',
						'label'        => 'Card 2 Content',
						'name'         => 'contact_card2_content',
						'type'         => 'textarea',
						'rows'         => 3,
						'instructions' => $default_text_instruction,
						'placeholder'  => 'Direct phone number and WhatsApp details...',
					),
					array(
						'key'          => 'field_kh_contact_card2_badge',
						'label'        => 'Card 2 Badge',
						'name'         => 'contact_card2_badge',
						'type'         => 'text',
						'instructions' => $default_text_instruction,
						'placeholder'  => 'e.g. Sun–Fri, 9:00 AM – 6:00 PM',
					),
					array(
						'key'          => 'field_kh_contact_card3_title',
						'label'        => 'Card 3 Title',
						'name'         => 'contact_card3_title',
						'type'         => 'text',
						'instructions' => $default_text_instruction,
						'placeholder'  => 'e.g. Email Inquiries',
					),
					array(
						'key'          => 'field_kh_contact_card3_content',
						'label'        => 'Card 3 Content',
						'name'         => 'contact_card3_content',
						'type'         => 'textarea',
						'rows'         => 3,
						'instructions' => $default_text_instruction,
						'placeholder'  => 'Official email address and response time note...',
					),
					array(
						'key'       => 'field_kh_contact_tab_map',
						'label'     => 'Location Map',
						'name'      => '',
						'type'      => 'tab',
						'placement' => 'top',
					),
					array(
						'key'          => 'field_kh_contact_map_url',
						'label'        => 'Google Maps Embed URL',
						'name'         => 'contact_map_url',
						'type'         => 'url',
						'instructions' => 'Paste a Google Maps embed URL (`https://www.google.com/maps/embed?...`). Leave blank to use the default Kathmandu office map.',
						'placeholder'  => 'https://www.google.com/maps/embed?...',
					),
				),
				'location'              => array(
					array(
						array(
							'param'    => 'page',
							'operator' => '==',
							'value'    => (string) $contact_page_id,
						),
					),
				),
				'menu_order'            => 0,
				'position'              => 'normal',
				'style'                 => 'default',
				'label_placement'       => 'top',
				'instruction_placement' => 'label',
				'active'                => true,
			)
		);
	}
}
add_action( 'acf/init', 'kh_register_acf_page_fields' );
