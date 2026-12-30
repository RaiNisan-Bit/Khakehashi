<?php
/**
 * Core Theme Setup, Asset Enqueuing, Custom Post Types & Form Handlers.
 * Unified Khakehashi Group Theme (Main Gate + Education Consultancy + Educational Tours).
 *
 * @package Khakehashi
 * @author  Nisan Rai <https://nissanrai.com.np>
 * @version 2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'KHAKEHASHI_VERSION' ) ) {
	define( 'KHAKEHASHI_VERSION', '2.0.0' );
}
if ( ! defined( '_S_VERSION' ) ) {
	define( '_S_VERSION', KHAKEHASHI_VERSION );
}

/* ============================================================================
 * 1. THEME SETUP, CONTENT WIDTH & WIDGETS
 * ============================================================================ */

/**
 * Configure theme supports, custom image sizes, and navigation menus.
 */
function khakehashi_setup() {
	load_theme_textdomain( 'khakehashi', get_template_directory() . '/languages' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_image_size( 'kh_lightbox', 1400, 1000, false );

	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'khakehashi' ),
		)
	);

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	add_theme_support(
		'custom-background',
		apply_filters(
			'khakehashi_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	add_theme_support( 'customize-selective-refresh-widgets' );

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'khakehashi_setup' );

/**
 * Use Khakehashi Group favicon in WP Admin & Login instead of the default WordPress W icon.
 */
function kh_output_admin_favicon() {
	remove_action( 'admin_head', 'wp_site_icon', 99 );
	remove_action( 'login_head', 'wp_site_icon', 99 );
	$icon_url = esc_url( get_template_directory_uri() . '/assets/Group.png' );
	echo '<link rel="icon" href="' . $icon_url . '" sizes="32x32" />' . "\n";
	echo '<link rel="icon" href="' . $icon_url . '" sizes="192x192" />' . "\n";
	echo '<link rel="apple-touch-icon" href="' . $icon_url . '" />' . "\n";
}
add_action( 'admin_head', 'kh_output_admin_favicon', 1 );
add_action( 'login_head', 'kh_output_admin_favicon', 1 );

/**
 * Set the global content width in pixels.
 */
function khakehashi_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'khakehashi_content_width', 640 );
}
add_action( 'after_setup_theme', 'khakehashi_content_width', 0 );

/**
 * Register the default widget area.
 */
function khakehashi_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'khakehashi' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'khakehashi' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'khakehashi_widgets_init' );

/* ============================================================================
 * 2. FRONT-END ASSET ENQUEUING
 * ============================================================================ */

/**
 * Determine whether the current request uses a Travel Educational Tours template.
 *
 * @return bool
 */
function kh_is_travel_template() {
	return is_page( 'travelsandtours' )
		|| is_page_template( 'page-travelsandtours.php' )
		|| is_singular( array( 'destination', 'travel_staff' ) )
		|| is_page(
			array(
				'programmes',
				'safety-info',
				'plan-your-tour',
				'booking',
				'travel-about',
				'resources',
				'gallery',
				'destinations',
				'travel-contact',
			)
		);
}

/**
 * Enqueue front-end stylesheets and scripts conditionally per template.
 */
function khakehashi_scripts() {
	$theme_dir = get_template_directory();
	$theme_uri = get_template_directory_uri();

	// Compiled Tailwind CSS stylesheet.
	wp_enqueue_style(
		'khakehashi-tailwind',
		$theme_uri . '/assets/css/style.css',
		array(),
		filemtime( $theme_dir . '/assets/css/style.css' )
	);

	// Professional polish layer (Travel templates only, loaded after Tailwind).
	if ( kh_is_travel_template() && file_exists( $theme_dir . '/assets/css/polish.css' ) ) {
		wp_enqueue_style(
			'khakehashi-polish',
			$theme_uri . '/assets/css/polish.css',
			array( 'khakehashi-tailwind' ),
			filemtime( $theme_dir . '/assets/css/polish.css' )
		);
	}

	// Lightbox modal script (Travel Homepage, Gallery, and Resources pages only).
	if ( is_page( array( 'travelsandtours', 'gallery', 'resources' ) ) || is_page_template( 'page-travelsandtours.php' ) ) {
		if ( file_exists( $theme_dir . '/assets/js/polish-modal.js' ) ) {
			wp_enqueue_script(
				'khakehashi-polish-modal',
				$theme_uri . '/assets/js/polish-modal.js',
				array(),
				filemtime( $theme_dir . '/assets/js/polish-modal.js' ),
				true
			);
		}
	}

	// Education Consultancy navigation & main scripts (excluded on Travel templates).
	if ( ! kh_is_travel_template() ) {
		wp_enqueue_script(
			'khakehashi-navigation',
			$theme_uri . '/js/navigation.js',
			array(),
			KHAKEHASHI_VERSION,
			true
		);

		wp_enqueue_script(
			'khakehashi-main',
			$theme_uri . '/js/main.js',
			array(),
			filemtime( $theme_dir . '/js/main.js' ),
			true
		);
	}

	// Interactive 3D WebGL MapLibre + Three.js route map assets (single Destination pages only).
	// Legacy 2D Leaflet backup remains preserved in assets/vendor/leaflet/ & assets/js/destination-map-leaflet-backup.js.
	if ( is_singular( 'destination' ) ) {
		$maplibre_css = $theme_dir . '/assets/vendor/maplibre/maplibre-gl.css';
		$maplibre_js  = $theme_dir . '/assets/vendor/maplibre/maplibre-gl.js';
		$three_js     = $theme_dir . '/assets/vendor/three/three.min.js';
		$dest_map_js  = $theme_dir . '/assets/js/destination-map.js';

		if ( file_exists( $maplibre_css ) ) {
			wp_enqueue_style(
				'kh-maplibre-css',
				$theme_uri . '/assets/vendor/maplibre/maplibre-gl.css',
				array(),
				filemtime( $maplibre_css )
			);
		}

		if ( file_exists( $maplibre_js ) ) {
			wp_enqueue_script(
				'kh-maplibre-js',
				$theme_uri . '/assets/vendor/maplibre/maplibre-gl.js',
				array(),
				filemtime( $maplibre_js ),
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
		}

		if ( file_exists( $three_js ) ) {
			wp_enqueue_script(
				'kh-three-js',
				$theme_uri . '/assets/vendor/three/three.min.js',
				array(),
				filemtime( $three_js ),
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
		}

		if ( file_exists( $dest_map_js ) ) {
			wp_enqueue_script(
				'kh-destination-map',
				$theme_uri . '/assets/js/destination-map.js',
				array( 'kh-maplibre-js', 'kh-three-js' ),
				filemtime( $dest_map_js ),
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
		}
	}

	// Threaded comment reply script.
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'khakehashi_scripts' );

/* ============================================================================
 * 3. SHARED HELPERS & SECURITY UTILITIES
 * ============================================================================ */

/**
 * Safe ACF/post-meta field getter with fallback.
 *
 * @param string   $selector Field name or key.
 * @param int|bool $post_id  Optional post ID (defaults to current post).
 * @param mixed    $default  Fallback value when empty.
 * @return mixed
 */
function kh_get_field( $selector, $post_id = false, $default = '' ) {
	if ( function_exists( 'get_field' ) ) {
		$value = get_field( $selector, $post_id );
	} else {
		$resolved_id = $post_id ? absint( $post_id ) : get_the_ID();
		$value       = $resolved_id ? get_post_meta( $resolved_id, $selector, true ) : '';
	}

	if ( '' === $value || null === $value || false === $value || ( is_array( $value ) && empty( $value ) ) ) {
		return $default;
	}

	return $value;
}

/**
 * Lightweight per-IP transient rate limiter.
 *
 * @param string $bucket         Rate-limit bucket identifier.
 * @param int    $max_requests   Maximum allowed requests within the window.
 * @param int    $window_seconds Window length in seconds.
 * @return bool True if allowed, false if rate-limited.
 */
function kh_check_rate_limit( $bucket, $max_requests = 10, $window_seconds = 600 ) {
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$key = 'kh_rl_' . sanitize_key( $bucket ) . '_' . md5( $ip );
	$now = time();

	$state = get_transient( $key );
	if ( ! is_array( $state ) || empty( $state['expires'] ) || (int) $state['expires'] <= $now ) {
		$state = array(
			'count'   => 1,
			'expires' => $now + (int) $window_seconds,
		);
		set_transient( $key, $state, (int) $window_seconds );
		return true;
	}

	if ( (int) $state['count'] >= (int) $max_requests ) {
		return false;
	}

	$state['count'] = (int) $state['count'] + 1;
	$remaining      = max( 1, (int) $state['expires'] - $now );
	set_transient( $key, $state, $remaining );
	return true;
}

/* ============================================================================
 * 4. THEME MODULE INCLUDES
 * ============================================================================ */

require get_template_directory() . '/inc/custom-header.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/template-functions.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/admin-ux.php';
require get_template_directory() . '/inc/booking-crm.php';
require get_template_directory() . '/inc/faq-system.php';
require get_template_directory() . '/inc/gallery-system.php';
require get_template_directory() . '/inc/trust-system.php';
require get_template_directory() . '/inc/acf-page-fields.php';
require get_template_directory() . '/inc/seo-meta.php';
require get_template_directory() . '/inc/maingate-settings.php';
require get_template_directory() . '/inc/edu-trust-system.php';
require get_template_directory() . '/inc/hero-slider-cpt.php';
require get_template_directory() . '/inc/edu-translator.php';
require get_template_directory() . '/inc/study-work-editor.php';
require get_template_directory() . '/inc/khakebot.php';
require get_template_directory() . '/inc/admin-dashboard-ux.php';
require get_template_directory() . '/inc/whatsapp-forms.php';

if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

/* ============================================================================
 * 5. EDUCATION CONSULTANCY CUSTOM POST TYPES
 * ============================================================================ */

// Register Testimonial CPT (Education).
function khakehashi_testimonial_cpt() {
	$labels = array(
		'name'               => _x( 'Education Testimonials', 'post type general name', 'khakehashi' ),
		'singular_name'      => _x( 'Education Testimonial', 'post type singular name', 'khakehashi' ),
		'menu_name'          => _x( 'Edu Testimonials', 'admin menu', 'khakehashi' ),
		'name_admin_bar'     => _x( 'Edu Testimonial', 'add new on admin bar', 'khakehashi' ),
		'add_new'            => _x( 'Add New', 'testimonial', 'khakehashi' ),
		'add_new_item'       => __( 'Add New Testimonial', 'khakehashi' ),
		'new_item'           => __( 'New Testimonial', 'khakehashi' ),
		'edit_item'          => __( 'Edit Testimonial', 'khakehashi' ),
		'view_item'          => __( 'View Testimonial', 'khakehashi' ),
		'all_items'          => __( 'All Testimonials', 'khakehashi' ),
		'search_items'       => __( 'Search Testimonials', 'khakehashi' ),
		'parent_item_colon'  => __( 'Parent Testimonials:', 'khakehashi' ),
		'not_found'          => __( 'No testimonials found.', 'khakehashi' ),
		'not_found_in_trash' => __( 'No testimonials found in Trash.', 'khakehashi' ),
	);

	register_post_type(
		'testimonial',
		array(
			'labels'             => $labels,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'query_var'          => true,
			'rewrite'            => array( 'slug' => 'testimonial' ),
			'capability_type'    => 'post',
			'has_archive'        => false,
			'hierarchical'       => false,
			'menu_icon'          => 'dashicons-format-quote',
			'supports'           => array( 'title', 'editor', 'thumbnail' ),
			'show_in_rest'       => true,
		)
	);
}
add_action( 'init', 'khakehashi_testimonial_cpt' );

// Register Team CPT (Education).
function khakehashi_team_cpt() {
	$labels = array(
		'name'               => _x( 'Team Members', 'post type general name', 'khakehashi' ),
		'singular_name'      => _x( 'Team Member', 'post type singular name', 'khakehashi' ),
		'menu_name'          => _x( 'Team', 'admin menu', 'khakehashi' ),
		'add_new'            => __( 'Add New', 'khakehashi' ),
		'add_new_item'       => __( 'Add New Team Member', 'khakehashi' ),
		'edit_item'          => __( 'Edit Team Member', 'khakehashi' ),
		'view_item'          => __( 'View Team Member', 'khakehashi' ),
		'all_items'          => __( 'All Team Members', 'khakehashi' ),
		'search_items'       => __( 'Search Team Members', 'khakehashi' ),
		'not_found'          => __( 'No team members found.', 'khakehashi' ),
		'not_found_in_trash' => __( 'No team members found in Trash.', 'khakehashi' ),
	);

	register_post_type(
		'team',
		array(
			'labels'          => $labels,
			'public'          => true,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'query_var'       => true,
			'rewrite'         => array( 'slug' => 'team' ),
			'capability_type' => 'post',
			'has_archive'     => false,
			'hierarchical'    => false,
			'menu_icon'       => 'dashicons-groups',
			'supports'        => array( 'title', 'editor', 'thumbnail' ),
			'show_in_rest'    => true,
		)
	);
}
add_action( 'init', 'khakehashi_team_cpt' );

// Register Why Japan CPT.
function khakehashi_why_japan_cpt() {
	register_post_type(
		'why_japan',
		array(
			'labels'       => array(
				'name'          => __( 'Why Japan Cards', 'khakehashi' ),
				'singular_name' => __( 'Why Japan Card', 'khakehashi' ),
				'menu_name'     => __( 'Why Japan', 'khakehashi' ),
				'add_new_item'  => __( 'Add New Card', 'khakehashi' ),
				'edit_item'     => __( 'Edit Card', 'khakehashi' ),
				'all_items'     => __( 'All Cards', 'khakehashi' ),
			),
			'public'       => true,
			'show_ui'      => true,
			'show_in_menu' => true,
			'supports'     => array( 'title' ),
			'has_archive'  => false,
		)
	);
}
add_action( 'init', 'khakehashi_why_japan_cpt' );

// Register Top Programs CPT.
function khakehashi_top_programs_cpt() {
	register_post_type(
		'top_programs',
		array(
			'labels'       => array(
				'name'          => __( 'Top Programs', 'khakehashi' ),
				'singular_name' => __( 'Top Program', 'khakehashi' ),
				'menu_name'     => __( 'Top Programs', 'khakehashi' ),
				'add_new_item'  => __( 'Add New Program', 'khakehashi' ),
				'edit_item'     => __( 'Edit Program', 'khakehashi' ),
				'all_items'     => __( 'All Programs', 'khakehashi' ),
			),
			'public'       => true,
			'show_ui'      => true,
			'show_in_menu' => true,
			'supports'     => array( 'title' ),
			'has_archive'  => false,
		)
	);
}
add_action( 'init', 'khakehashi_top_programs_cpt' );

// Register Services CPT.
function khakehashi_services_cpt() {
	$labels = array(
		'name'               => _x( 'Services', 'post type general name', 'khakehashi' ),
		'singular_name'      => _x( 'Service', 'post type singular name', 'khakehashi' ),
		'menu_name'          => _x( 'Services', 'admin menu', 'khakehashi' ),
		'add_new'            => __( 'Add New', 'khakehashi' ),
		'add_new_item'       => __( 'Add New Service', 'khakehashi' ),
		'edit_item'          => __( 'Edit Service', 'khakehashi' ),
		'view_item'          => __( 'View Service', 'khakehashi' ),
		'all_items'          => __( 'All Services', 'khakehashi' ),
		'search_items'       => __( 'Search Services', 'khakehashi' ),
		'not_found'          => __( 'No services found.', 'khakehashi' ),
		'not_found_in_trash' => __( 'No services found in Trash.', 'khakehashi' ),
	);

	register_post_type(
		'services',
		array(
			'labels'          => $labels,
			'public'          => true,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'query_var'       => true,
			'rewrite'         => array( 'slug' => 'services' ),
			'capability_type' => 'post',
			'has_archive'     => false,
			'hierarchical'    => false,
			'menu_icon'       => 'dashicons-admin-tools',
			'supports'        => array( 'title', 'editor', 'thumbnail' ),
			'show_in_rest'    => true,
		)
	);
}
add_action( 'init', 'khakehashi_services_cpt' );

// Register Education FAQ CPT.
function khakehashi_register_faq_cpt() {
	register_post_type(
		'faq',
		array(
			'labels'       => array(
				'name'          => 'Education FAQs',
				'singular_name' => 'FAQ',
				'menu_name'     => 'Education FAQs',
			),
			'public'       => true,
			'menu_icon'    => 'dashicons-editor-help',
			'supports'     => array( 'title' ),
			'show_in_rest' => true,
		)
	);
}
add_action( 'init', 'khakehashi_register_faq_cpt' );

// Register Work Visa, SSW Sector & TITP Sector CPTs.
function register_work_visa_cpt() {
	register_post_type(
		'work_visa',
		array(
			'labels'             => array(
				'name'               => 'Work Visas',
				'singular_name'      => 'Work Visa',
				'menu_name'          => 'Work Visas',
				'add_new'            => 'Add New Visa',
				'add_new_item'       => 'Add New Work Visa',
				'edit_item'          => 'Edit Work Visa',
				'new_item'           => 'New Work Visa',
				'view_item'          => 'View Work Visa',
				'search_items'       => 'Search Work Visas',
				'not_found'          => 'No work visas found',
				'not_found_in_trash' => 'No work visas found in trash',
			),
			'public'             => true,
			'has_archive'        => false,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_nav_menus'  => true,
			'menu_icon'          => 'dashicons-id-alt',
			'supports'           => array( 'title', 'editor', 'page-attributes' ),
			'rewrite'            => array( 'slug' => 'work-visa' ),
		)
	);
}
add_action( 'init', 'register_work_visa_cpt' );

function register_ssw_sector_cpt() {
	register_post_type(
		'ssw_sector',
		array(
			'labels'       => array(
				'name'          => 'SSW Sectors',
				'singular_name' => 'SSW Sector',
				'menu_name'     => 'SSW Sectors',
				'add_new'       => 'Add New Sector',
				'add_new_item'  => 'Add New SSW Sector',
				'edit_item'     => 'Edit SSW Sector',
			),
			'public'       => true,
			'has_archive'  => false,
			'show_ui'      => true,
			'show_in_menu' => 'edit.php?post_type=work_visa',
			'menu_icon'    => 'dashicons-portfolio',
			'supports'     => array( 'title', 'editor', 'page-attributes' ),
			'rewrite'      => array( 'slug' => 'ssw-sector' ),
		)
	);
}
add_action( 'init', 'register_ssw_sector_cpt' );

function register_titp_sector_cpt() {
	register_post_type(
		'titp_sector',
		array(
			'labels'       => array(
				'name'          => 'TITP Sectors',
				'singular_name' => 'TITP Sector',
				'menu_name'     => 'TITP Sectors',
				'add_new'       => 'Add New Sector',
			),
			'public'       => true,
			'has_archive'  => false,
			'show_ui'      => true,
			'show_in_menu' => 'edit.php?post_type=work_visa',
			'supports'     => array( 'title', 'editor', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'register_titp_sector_cpt' );

// Register Study Programs, Language Courses, Vocational Programs & Scholarships CPTs.
function register_study_program_cpt() {
	register_post_type(
		'study_program',
		array(
			'labels'       => array(
				'name'          => 'Study Programs',
				'singular_name' => 'Study Program',
				'menu_name'     => 'Study Programs',
				'add_new'       => 'Add New Program',
				'add_new_item'  => 'Add New Study Program',
				'edit_item'     => 'Edit Study Program',
			),
			'public'       => true,
			'has_archive'  => false,
			'show_ui'      => true,
			'show_in_menu' => true,
			'menu_icon'    => 'dashicons-welcome-learn-more',
			'supports'     => array( 'title', 'editor', 'page-attributes' ),
			'rewrite'      => array( 'slug' => 'study-program' ),
		)
	);
}
add_action( 'init', 'register_study_program_cpt' );

function register_language_course_cpt() {
	register_post_type(
		'language_course',
		array(
			'labels'       => array(
				'name'          => 'Language Courses',
				'singular_name' => 'Language Course',
				'menu_name'     => 'Language Courses',
				'add_new'       => 'Add New Course',
			),
			'public'       => true,
			'has_archive'  => false,
			'show_ui'      => true,
			'show_in_menu' => true,
			'menu_icon'    => 'dashicons-book-alt',
			'supports'     => array( 'title', 'editor', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'register_language_course_cpt' );

function register_vocational_program_cpt() {
	register_post_type(
		'vocational_program',
		array(
			'labels'       => array(
				'name'          => 'Vocational Programs',
				'singular_name' => 'Vocational Program',
				'menu_name'     => 'Vocational Programs',
			),
			'public'       => true,
			'has_archive'  => false,
			'show_ui'      => true,
			'show_in_menu' => 'edit.php?post_type=study_program',
			'supports'     => array( 'title', 'editor', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'register_vocational_program_cpt' );

function register_scholarship_cpt() {
	register_post_type(
		'scholarship',
		array(
			'labels'       => array(
				'name'          => 'Scholarships',
				'singular_name' => 'Scholarship',
				'menu_name'     => 'Scholarships',
				'add_new'       => 'Add New Scholarship',
			),
			'public'       => true,
			'has_archive'  => false,
			'show_ui'      => true,
			'show_in_menu' => true,
			'menu_icon'    => 'dashicons-awards',
			'supports'     => array( 'title', 'editor', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'register_scholarship_cpt' );

add_filter( 'wpcf7_autop_or_not', '__return_true' );

/* ============================================================================
 * 6. TRAVEL & STAFF CUSTOM POST TYPES + NAVIGATION MENU
 * ============================================================================ */

/**
 * Register the internal `travel_team` Custom Post Type for team member profiles.
 */
function kh_register_travel_team_cpt() {
	$args = array(
		'labels'              => array( 'name' => 'Travel Team', 'singular_name' => 'Member' ),
		'public'              => false,
		'publicly_queryable'  => false,
		'exclude_from_search' => true,
		'show_ui'             => true,
		'has_archive'         => false,
		'rewrite'             => false,
		'show_in_rest'        => false,
		'menu_icon'           => 'dashicons-businessperson',
		'supports'            => array( 'title', 'thumbnail' ),
	);
	register_post_type( 'travel_team', $args );
}
add_action( 'init', 'kh_register_travel_team_cpt' );

/**
 * Register the `employee` Custom Post Type for verifiable Staff & Tour Coordinator ID Cards.
 */
function kh_register_employee_cpt() {
	register_post_type(
		'employee',
		array(
			'labels'              => array(
				'name'               => 'Employee Cards',
				'singular_name'      => 'Employee Card',
				'menu_name'          => 'Employee Cards',
				'add_new'            => 'Add Employee',
				'add_new_item'       => 'Add New Employee Card',
				'edit_item'          => 'Edit Employee Card',
				'new_item'           => 'New Employee Card',
				'view_item'          => 'View Employee Card',
				'search_items'       => 'Search Employee Cards',
				'not_found'          => 'No employee cards found',
				'not_found_in_trash' => 'No employee cards found in Trash',
			),
			'public'              => true,
			'publicly_queryable'  => true,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'has_archive'         => true,
			'rewrite'             => array( 'slug' => 'employee' ),
			'show_in_rest'        => true,
			'menu_icon'           => 'dashicons-id',
			'supports'            => array( 'title', 'thumbnail' ),
		)
	);
}
add_action( 'init', 'kh_register_employee_cpt' );

/**
 * Register the `travel_staff` Custom Post Type for Travel Staff & Tour Coordinator ID Cards.
 */
function kh_register_travel_staff_cpt() {
	register_post_type(
		'travel_staff',
		array(
			'labels'              => array(
				'name'               => 'Travel Staff IDs',
				'singular_name'      => 'Travel Staff ID',
				'menu_name'          => 'Travel Staff IDs',
				'add_new'            => 'Add Travel Staff',
				'add_new_item'       => 'Add New Travel Staff ID',
				'edit_item'          => 'Edit Travel Staff ID',
				'new_item'           => 'New Travel Staff ID',
				'view_item'          => 'View Travel Staff ID',
				'search_items'       => 'Search Travel Staff IDs',
				'not_found'          => 'No travel staff IDs found',
				'not_found_in_trash' => 'No travel staff IDs found in Trash',
			),
			'public'              => true,
			'publicly_queryable'  => true,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'has_archive'         => false,
			'rewrite'             => array( 'slug' => 'travel-staff' ),
			'show_in_rest'        => false,
			'menu_icon'           => 'dashicons-id-alt',
			'supports'            => array( 'title', 'thumbnail' ),
		)
	);
}
add_action( 'init', 'kh_register_travel_staff_cpt' );

function kh_add_travel_staff_metabox() {
	add_meta_box(
		'kh_travel_staff_details',
		'Travel Staff ID Card Details',
		'kh_render_travel_staff_metabox',
		'travel_staff',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'kh_add_travel_staff_metabox' );

function kh_render_travel_staff_metabox( $post ) {
	wp_nonce_field( 'kh_travel_staff_save', 'kh_travel_staff_nonce' );
	$sid   = get_post_meta( $post->ID, '_kh_ts_id', true ) ?: 'KHT-' . str_pad( (string) $post->ID, 4, '0', STR_PAD_LEFT );
	$role  = get_post_meta( $post->ID, '_kh_ts_role', true );
	$dept  = get_post_meta( $post->ID, '_kh_ts_dept', true ) ?: 'Educational Tours';
	$phone = get_post_meta( $post->ID, '_kh_ts_phone', true );
	$email = get_post_meta( $post->ID, '_kh_ts_email', true );
	$valid = get_post_meta( $post->ID, '_kh_ts_valid', true );
	?>
	<table class="form-table">
		<tr><th><label for="kh_ts_id">Staff ID Number</label></th><td><input type="text" id="kh_ts_id" name="kh_ts_id" value="<?php echo esc_attr( $sid ); ?>" class="regular-text" /></td></tr>
		<tr><th><label for="kh_ts_role">Designation / Role</label></th><td><input type="text" id="kh_ts_role" name="kh_ts_role" value="<?php echo esc_attr( $role ); ?>" class="regular-text" placeholder="e.g. Tour Coordinator / Operations Lead" /></td></tr>
		<tr><th><label for="kh_ts_dept">Department</label></th><td><input type="text" id="kh_ts_dept" name="kh_ts_dept" value="<?php echo esc_attr( $dept ); ?>" class="regular-text" /></td></tr>
		<tr><th><label for="kh_ts_phone">Contact Phone</label></th><td><input type="text" id="kh_ts_phone" name="kh_ts_phone" value="<?php echo esc_attr( $phone ); ?>" class="regular-text" placeholder="+977 9747533190" /></td></tr>
		<tr><th><label for="kh_ts_email">Official Email</label></th><td><input type="email" id="kh_ts_email" name="kh_ts_email" value="<?php echo esc_attr( $email ); ?>" class="regular-text" placeholder="info@khakehashi.com" /></td></tr>
		<tr><th><label for="kh_ts_valid">Valid Through (Optional)</label></th><td><input type="text" id="kh_ts_valid" name="kh_ts_valid" value="<?php echo esc_attr( $valid ); ?>" class="regular-text" placeholder="e.g. Dec 2027" /></td></tr>
	</table>
	<p class="description">Tip: Set a <strong>Featured Image</strong> on the right sidebar for the staff portrait.</p>
	<?php
}

function kh_save_travel_staff_metabox( $post_id ) {
	if ( ! isset( $_POST['kh_travel_staff_nonce'] ) || ! wp_verify_nonce( wp_unslash( $_POST['kh_travel_staff_nonce'] ), 'kh_travel_staff_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array( 'kh_ts_id' => '_kh_ts_id', 'kh_ts_role' => '_kh_ts_role', 'kh_ts_dept' => '_kh_ts_dept', 'kh_ts_phone' => '_kh_ts_phone', 'kh_ts_valid' => '_kh_ts_valid' ) as $f => $mk ) {
		update_post_meta( $post_id, $mk, isset( $_POST[ $f ] ) ? sanitize_text_field( wp_unslash( $_POST[ $f ] ) ) : '' );
	}
	update_post_meta( $post_id, '_kh_ts_email', isset( $_POST['kh_ts_email'] ) ? sanitize_email( wp_unslash( $_POST['kh_ts_email'] ) ) : '' );
}
add_action( 'save_post_travel_staff', 'kh_save_travel_staff_metabox' );

/**
 * Register the dedicated Travel primary navigation menu location.
 */
function khakehashi_register_travel_menu() {
	register_nav_menus(
		array(
			'travel-menu' => 'Travel Menu',
		)
	);
}
add_action( 'after_setup_theme', 'khakehashi_register_travel_menu' );

/**
 * Register the public `destination` Custom Post Type for Japan tour itineraries.
 */
function register_destination_post_type() {
	register_post_type(
		'destination',
		array(
			'labels'      => array(
				'name'          => 'Destinations',
				'singular_name' => 'Destination',
				'add_new'       => 'Add New Destination',
				'edit_item'     => 'Edit Destination',
			),
			'public'      => true,
			'has_archive' => false,
			'supports'    => array( 'title', 'thumbnail', 'excerpt' ),
			'menu_icon'   => 'dashicons-location-alt',
		)
	);
}
add_action( 'init', 'register_destination_post_type' );

/* ============================================================================
 * 7. BOOKING & INQUIRY CPTs AND FORM HANDLERS
 * ============================================================================ */

/**
 * Register the read-only `travel_booking` CPT (CRM columns, meta boxes & A4 print slip live in inc/booking-crm.php).
 */
function khakehashi_setup_complete_booking_system() {
	$labels = array(
		'name'          => 'Travel Bookings',
		'singular_name' => 'Booking',
		'menu_name'     => 'Travel Bookings',
		'edit_item'     => 'View Booking',
	);

	register_post_type(
		'travel_booking',
		array(
			'labels'              => $labels,
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'has_archive'         => false,
			'rewrite'             => false,
			'show_in_rest'        => false,
			'capability_type'     => 'post',
			'capabilities'        => array(
				'create_posts' => 'do_not_allow',
			),
			'map_meta_cap'        => true,
			'hierarchical'        => false,
			'menu_icon'           => 'dashicons-calendar-alt',
			'supports'            => array( 'title' ),
		)
	);
}
add_action( 'init', 'khakehashi_setup_complete_booking_system' );

/**
 * Handle school/group educational tour proposal submissions via `admin-post.php`.
 */
add_action( 'admin_post_b2b_travel_booking', 'handle_khakehashi_full_submission' );
add_action( 'admin_post_nopriv_b2b_travel_booking', 'handle_khakehashi_full_submission' );

function handle_khakehashi_full_submission() {
	if ( ! isset( $_POST['booking_nonce'] ) || ! wp_verify_nonce( wp_unslash( $_POST['booking_nonce'] ), 'b2b_booking_nonce' ) ) {
		wp_die( 'Security check failed!' );
	}

	$redirect_url = wp_validate_redirect( wp_get_referer(), home_url( '/booking/' ) );

	if ( ! kh_check_rate_limit( 'b2b_booking', 10, 600 ) ) {
		wp_die( 'Too many submissions. Please wait a few minutes and try again.', 'Too Many Requests', array( 'response' => 429 ) );
	}

	$learning_interests = '';
	if ( isset( $_POST['learning_interests'] ) ) {
		if ( is_array( $_POST['learning_interests'] ) ) {
			$learning_interests = implode(
				', ',
				array_filter(
					array_map(
						function ( $item ) {
							return sanitize_text_field( wp_unslash( $item ) );
						},
						$_POST['learning_interests']
					)
				)
			);
		} else {
			$learning_interests = sanitize_text_field( wp_unslash( $_POST['learning_interests'] ) );
		}
	}

	$data = array(
		'company'      => isset( $_POST['company_name'] ) ? sanitize_text_field( wp_unslash( $_POST['company_name'] ) ) : '',
		'designation'  => isset( $_POST['designation'] ) ? sanitize_text_field( wp_unslash( $_POST['designation'] ) ) : '',
		'contact'      => isset( $_POST['contact_name'] ) ? sanitize_text_field( wp_unslash( $_POST['contact_name'] ) ) : '',
		'email'        => isset( $_POST['work_email'] ) ? sanitize_email( wp_unslash( $_POST['work_email'] ) ) : '',
		'phone'        => isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '',
		'purpose'      => isset( $_POST['travel_purpose'] ) ? sanitize_text_field( wp_unslash( $_POST['travel_purpose'] ) ) : '',
		'group_size'   => isset( $_POST['group_size'] ) ? sanitize_text_field( wp_unslash( $_POST['group_size'] ) ) : '',
		'grades'       => isset( $_POST['grades'] ) ? sanitize_text_field( wp_unslash( $_POST['grades'] ) ) : '',
		'duration'     => isset( $_POST['duration'] ) ? sanitize_text_field( wp_unslash( $_POST['duration'] ) ) : '',
		'interests'    => $learning_interests,
		'destination'  => isset( $_POST['destination'] ) ? sanitize_text_field( wp_unslash( $_POST['destination'] ) ) : '',
		'date'         => isset( $_POST['travel_date'] ) ? sanitize_text_field( wp_unslash( $_POST['travel_date'] ) ) : '',
		'requirements' => isset( $_POST['requirements'] ) ? sanitize_textarea_field( wp_unslash( $_POST['requirements'] ) ) : '',
	);

	if ( '' === $data['company'] || '' === $data['contact'] || '' === $data['email'] || ! is_email( $data['email'] ) ) {
		wp_safe_redirect( add_query_arg( 'booking', 'error', $redirect_url ) );
		exit;
	}

	$booking_id = wp_insert_post(
		array(
			'post_title'  => trim( $data['company'] . ' - ' . $data['purpose'], ' -' ),
			'post_type'   => 'travel_booking',
			'post_status' => 'publish',
		),
		true
	);

	if ( ! $booking_id || is_wp_error( $booking_id ) ) {
		wp_safe_redirect( add_query_arg( 'booking', 'error', $redirect_url ) );
		exit;
	}

	foreach ( $data as $key => $value ) {
		update_post_meta( $booking_id, '_b2b_' . $key, $value );
	}

	$to      = get_option( 'admin_email' );
	$subject = 'Educational Tour Proposal Request: ' . $data['company'];
	$body    = '<h3>New Educational Tour Proposal Request</h3><hr>';
	foreach ( $data as $k => $v ) {
		$label = ucwords( str_replace( '_', ' ', $k ) );
		$body .= '<b>' . esc_html( $label ) . ':</b> ' . nl2br( esc_html( $v ) ) . '<br>';
	}
	wp_mail( $to, $subject, $body, array( 'Content-Type: text/html; charset=UTF-8' ) );

	$travel_contact = function_exists( 'kh_get_site_contact' ) ? kh_get_site_contact() : array();
	$travel_wa      = ! empty( $travel_contact['whatsapp_number'] ) ? $travel_contact['whatsapp_number'] : '9779747533190';
	$wa_lines       = array( 'Hello Khakehashi Tours! New Proposal Request:' );
	foreach ( $data as $k => $v ) {
		if ( '' !== trim( (string) $v ) ) {
			$wa_lines[ ucwords( str_replace( '_', ' ', $k ) ) ] = $v;
		}
	}
	$wa_token       = function_exists( 'kh_build_whatsapp_redirect_token' ) ? kh_build_whatsapp_redirect_token( $travel_wa, $wa_lines ) : '';
	$redir_args     = array( 'booking' => 'success' );
	if ( '' !== $wa_token ) {
		$redir_args['wa_token'] = $wa_token;
	}

	wp_safe_redirect( add_query_arg( $redir_args, $redirect_url ) );
	exit;
}

/**
 * Register the read-only `inquiry` Custom Post Type for general contact inquiries.
 */
function kh_register_inquiry_cpt() {
	register_post_type(
		'inquiry',
		array(
			'labels'              => array(
				'name'          => 'Inquiries',
				'singular_name' => 'Inquiry',
				'edit_item'     => 'View Inquiry',
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'has_archive'         => false,
			'rewrite'             => false,
			'show_in_rest'        => false,
			'capability_type'     => 'post',
			'capabilities'        => array(
				'create_posts' => 'do_not_allow',
			),
			'map_meta_cap'        => true,
			'menu_icon'           => 'dashicons-email-alt',
			'supports'            => array( 'title', 'editor' ),
		)
	);
}
add_action( 'init', 'kh_register_inquiry_cpt' );

/**
 * Handle general contact page inquiry submissions via `admin-post.php`.
 */
function handle_travel_inquiry() {
	if ( ! isset( $_POST['inquiry_nonce'] ) || ! wp_verify_nonce( wp_unslash( $_POST['inquiry_nonce'] ), 'submit_inquiry_action' ) ) {
		wp_die( 'Security check failed!' );
	}

	$redirect_url = wp_validate_redirect( wp_get_referer(), home_url( '/travel-contact/' ) );

	if ( ! kh_check_rate_limit( 'travel_inquiry', 10, 600 ) ) {
		wp_die( 'Too many submissions. Please wait a few minutes and try again.', 'Too Many Requests', array( 'response' => 429 ) );
	}

	$name    = isset( $_POST['full_name'] ) ? sanitize_text_field( wp_unslash( $_POST['full_name'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$type    = isset( $_POST['inquiry_type'] ) ? sanitize_text_field( wp_unslash( $_POST['inquiry_type'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	if ( '' === $name || '' === $email || ! is_email( $email ) || '' === $message ) {
		wp_safe_redirect( add_query_arg( 'error', '1', $redirect_url ) );
		exit;
	}

	$inquiry_id = wp_insert_post(
		array(
			'post_type'    => 'inquiry',
			'post_title'   => $name . ' (' . $type . ')',
			'post_content' => "From: $name \nEmail: $email \nType: $type \n\nMessage: \n$message",
			'post_status'  => 'publish',
		),
		true
	);

	if ( ! $inquiry_id || is_wp_error( $inquiry_id ) ) {
		wp_safe_redirect( add_query_arg( 'error', '1', $redirect_url ) );
		exit;
	}

	$to      = get_option( 'admin_email' );
	$subject = "New Travel Inquiry: $type";
	$body    = "You have a new inquiry from $name ($email). \n\nCheck the dashboard for details.";
	wp_mail( $to, $subject, $body );

	$travel_contact = function_exists( 'kh_get_site_contact' ) ? kh_get_site_contact() : array();
	$travel_wa      = ! empty( $travel_contact['whatsapp_number'] ) ? $travel_contact['whatsapp_number'] : '9779747533190';
	$wa_lines       = array(
		'Hello Khakehashi Tours! New Travel Inquiry:',
		'Name'    => $name,
		'Email'   => $email,
		'Type'    => $type,
		'Message' => $message,
	);
	$wa_token       = function_exists( 'kh_build_whatsapp_redirect_token' ) ? kh_build_whatsapp_redirect_token( $travel_wa, $wa_lines ) : '';
	$redir_args     = array( 'success' => '1' );
	if ( '' !== $wa_token ) {
		$redir_args['wa_token'] = $wa_token;
	}

	wp_safe_redirect( add_query_arg( $redir_args, $redirect_url ) );
	exit;
}
add_action( 'admin_post_submit_inquiry', 'handle_travel_inquiry' );
add_action( 'admin_post_nopriv_submit_inquiry', 'handle_travel_inquiry' );

/* ============================================================================
 * 8. SEASONAL ANIMATION SETTINGS
 * ============================================================================ */

function khakehashi_admin_menu() {
	add_menu_page(
		'Season Settings',
		'Season Settings',
		'manage_options',
		'khakehashi-season',
		'khakehashi_season_page_html',
		'dashicons-cloud',
		60
	);
}
add_action( 'admin_menu', 'khakehashi_admin_menu' );

function kh_sanitize_season_setting( $value ) {
	$allowed = array( 'auto', 'spring', 'summer', 'autumn', 'winter', 'off' );
	$clean   = is_string( $value ) ? sanitize_key( $value ) : 'auto';
	return in_array( $clean, $allowed, true ) ? $clean : 'auto';
}

function kh_sanitize_season_sites( $value ) {
	$raw = is_array( $value ) ? $value : array();
	return array(
		'maingate'  => ! empty( $raw['maingate'] ) ? '1' : '0',
		'education' => ! empty( $raw['education'] ) ? '1' : '0',
		'travel'    => ! empty( $raw['travel'] ) ? '1' : '0',
	);
}

function khakehashi_register_settings() {
	register_setting(
		'khakehashi_season_group',
		'current_season_setting',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'kh_sanitize_season_setting',
			'default'           => 'auto',
		)
	);
	register_setting(
		'khakehashi_season_group',
		'kh_season_sites',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'kh_sanitize_season_sites',
			'default'           => array(
				'maingate'  => '1',
				'education' => '1',
				'travel'    => '1',
			),
		)
	);
}
add_action( 'admin_init', 'khakehashi_register_settings' );

function khakehashi_season_page_html() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$current = get_option( 'current_season_setting', 'auto' );
	$sites   = get_option(
		'kh_season_sites',
		array(
			'maingate'  => '1',
			'education' => '1',
			'travel'    => '1',
		)
	);
	?>
	<div class="wrap">
		<h1>Khakehashi Site Animation Settings</h1>
		<form method="post" action="options.php">
			<?php
			settings_fields( 'khakehashi_season_group' );
			do_settings_sections( 'khakehashi_season_group' );
			?>
			<table class="form-table">
				<tr valign="top">
					<th scope="row">Select Animation Effect:</th>
					<td>
						<select name="current_season_setting">
							<option value="auto" <?php selected( $current, 'auto' ); ?>>Automatic (Japan Weather Time)</option>
							<option value="spring" <?php selected( $current, 'spring' ); ?>>Spring (Sakura Petals)</option>
							<option value="summer" <?php selected( $current, 'summer' ); ?>>Summer (Green Leaves)</option>
							<option value="autumn" <?php selected( $current, 'autumn' ); ?>>Autumn (Momiji)</option>
							<option value="winter" <?php selected( $current, 'winter' ); ?>>Winter (Snowflakes)</option>
							<option value="off" <?php selected( $current, 'off' ); ?>>Turn Off Animation</option>
						</select>
						<p class="description">Controls the seasonal ambient animation across Main Gate, Education, and Travel websites.</p>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row">Show Animation On:</th>
					<td>
						<fieldset>
							<label style="display:block;margin-bottom:6px;">
								<input type="checkbox" name="kh_season_sites[maingate]" value="1" <?php checked( ! empty( $sites['maingate'] ) ); ?> />
								<strong>Main Gate Portal</strong> (<code>/</code>)
							</label>
							<label style="display:block;margin-bottom:6px;">
								<input type="checkbox" name="kh_season_sites[education]" value="1" <?php checked( ! empty( $sites['education'] ) ); ?> />
								<strong>Education Consultancy Site</strong> (<code>/education/</code>, Study, Work, Services, etc.)
							</label>
							<label style="display:block;">
								<input type="checkbox" name="kh_season_sites[travel]" value="1" <?php checked( ! empty( $sites['travel'] ) ); ?> />
								<strong>Educational Tours Site</strong> (<code>/travelsandtours/</code>, Destinations, etc.)
							</label>
						</fieldset>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/* ============================================================================
 * 9. AJAX ROUTE GEOMETRY CACHE HANDLER
 * ============================================================================ */

function kh_handle_cache_route_geometry() {
	if ( ! check_ajax_referer( 'kh_route_cache_nonce', 'nonce', false ) ) {
		wp_send_json_error( array( 'message' => 'Invalid security token.' ), 403 );
	}

	if ( ! kh_check_rate_limit( 'route_cache', 30, 300 ) ) {
		wp_send_json_error( array( 'message' => 'Too many requests. Please try again later.' ), 429 );
	}

	$post_id = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;
	if ( ! $post_id || get_post_type( $post_id ) !== 'destination' || get_post_status( $post_id ) !== 'publish' ) {
		wp_send_json_error( array( 'message' => 'Invalid destination post.' ), 400 );
	}

	$leg_key = isset( $_POST['leg_key'] ) ? sanitize_text_field( wp_unslash( $_POST['leg_key'] ) ) : '';
	if ( ! preg_match( '/^(-?\d+(?:\.\d+)?),(-?\d+(?:\.\d+)?)->(-?\d+(?:\.\d+)?),(-?\d+(?:\.\d+)?)$/', $leg_key, $leg_matches ) ) {
		wp_send_json_error( array( 'message' => 'Invalid leg key format.' ), 400 );
	}

	$start_lat = (float) $leg_matches[1];
	$start_lng = (float) $leg_matches[2];
	$end_lat   = (float) $leg_matches[3];
	$end_lng   = (float) $leg_matches[4];
	if (
		$start_lat < 20.0 || $start_lat > 48.0 || $start_lng < 122.0 || $start_lng > 154.0 ||
		$end_lat < 20.0 || $end_lat > 48.0 || $end_lng < 122.0 || $end_lng > 154.0
	) {
		wp_send_json_error( array( 'message' => 'Leg endpoints outside Japan bounds.' ), 400 );
	}

	if ( ! isset( $_POST['points'] ) || ! is_string( $_POST['points'] ) ) {
		wp_send_json_error( array( 'message' => 'Invalid points payload.' ), 400 );
	}

	$cache = get_post_meta( $post_id, '_kh_route_geometry_cache', true );
	if ( ! is_array( $cache ) ) {
		$cache = array();
	}

	if ( isset( $cache[ $leg_key ] ) ) {
		wp_send_json_success( array( 'cached' => true ) );
	}

	$raw_points = json_decode( wp_unslash( $_POST['points'] ), true );
	if ( ! is_array( $raw_points ) || count( $raw_points ) < 2 || count( $raw_points ) > 300 ) {
		wp_send_json_error( array( 'message' => 'Invalid points array.' ), 400 );
	}

	$clean_points = array();
	foreach ( $raw_points as $pt ) {
		if ( ! is_array( $pt ) || count( $pt ) !== 2 || ! isset( $pt[0], $pt[1] ) || ! is_numeric( $pt[0] ) || ! is_numeric( $pt[1] ) ) {
			wp_send_json_error( array( 'message' => 'Invalid coordinate pair.' ), 400 );
		}
		$lat = (float) $pt[0];
		$lng = (float) $pt[1];
		if ( $lat < 20.0 || $lat > 48.0 || $lng < 122.0 || $lng > 154.0 ) {
			wp_send_json_error( array( 'message' => 'Coordinates outside Japan bounds.' ), 400 );
		}
		$clean_points[] = array( round( $lat, 5 ), round( $lng, 5 ) );
	}

	if ( count( $cache ) >= 20 ) {
		wp_send_json_error( array( 'message' => 'Route cache limit reached for this destination.' ), 400 );
	}

	$cache[ $leg_key ] = $clean_points;
	update_post_meta( $post_id, '_kh_route_geometry_cache', $cache );

	wp_send_json_success(
		array(
			'leg_key' => $leg_key,
			'points'  => count( $clean_points ),
		)
	);
}
add_action( 'wp_ajax_kh_cache_route_geometry', 'kh_handle_cache_route_geometry' );
add_action( 'wp_ajax_nopriv_kh_cache_route_geometry', 'kh_handle_cache_route_geometry' );
