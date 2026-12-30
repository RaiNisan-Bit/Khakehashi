<?php
/**
 * Khakehashi Admin Dashboard UX — Control Center, Grouped Sidebar & CPT Hints.
 *
 * Makes WordPress Admin intuitive for non-technical clients without breaking
 * any existing CPT slugs, menu URLs, or permissions.
 *
 * @package Khakehashi
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ============================================================================
 * 1. CLEAN DASHBOARD HOME: "KHAKEHASHI CONTROL CENTER" + REMOVE CLUTTER
 * ============================================================================ */

function kh_customize_admin_dashboard() {
	// Remove noisy default WordPress widgets.
	remove_meta_box( 'dashboard_primary', 'dashboard', 'side' );     // WordPress Events and News.
	remove_meta_box( 'dashboard_quick_press', 'dashboard', 'side' ); // Quick Draft.

	wp_add_dashboard_widget(
		'kh_control_center_widget',
		'Khakehashi Website Control Center',
		'kh_render_control_center_widget'
	);
}
add_action( 'wp_dashboard_setup', 'kh_customize_admin_dashboard' );

function kh_render_control_center_widget() {
	$tr_settings = function_exists( 'kh_get_edu_translator_settings' ) ? kh_get_edu_translator_settings() : array();
	$kb_settings = function_exists( 'kh_get_khakebot_settings' ) ? kh_get_khakebot_settings() : array();
	$tr_on       = ! empty( $tr_settings['enabled'] ) && '1' === $tr_settings['enabled'];
	$kb_on       = ! empty( $kb_settings['enabled'] ) && '1' === $kb_settings['enabled'];
	?>
	<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px;margin-top:6px;">
		<!-- Card 1: Main Gate & Shared -->
		<div style="background:#f8fafc;border:1px solid #e2e8f0;border-top:3px solid #0f172a;border-radius:8px;padding:14px;">
			<h3 style="margin:0 0 6px;font-size:14px;color:#0f172a;">&#127760; Main Gate &amp; Shared</h3>
			<p style="margin:0 0 10px;font-size:12px;color:#475569;">Edit the landing portal, seasonal falling leaves/snow, and Khake-chan chatbot.</p>
			<div style="display:flex;flex-wrap:wrap;gap:6px;">
				<a class="button button-small" href="<?php echo esc_url( admin_url( 'admin.php?page=kh-maingate-settings' ) ); ?>">Main Gate Portal</a>
				<a class="button button-small" href="<?php echo esc_url( admin_url( 'admin.php?page=khakehashi-season' ) ); ?>">Season Animation</a>
				<a class="button button-small" href="<?php echo esc_url( admin_url( 'admin.php?page=kh-khakebot' ) ); ?>">KhakeBot (<?php echo $kb_on ? 'ON' : 'OFF'; ?>)</a>
			</div>
		</div>

		<!-- Card 2: Education Consultancy -->
		<div style="background:#fff7ed;border:1px solid #fed7aa;border-top:3px solid #EC4724;border-radius:8px;padding:14px;">
			<h3 style="margin:0 0 6px;font-size:14px;color:#9a3412;">&#127891; Education Consultancy</h3>
			<p style="margin:0 0 10px;font-size:12px;color:#7c2d12;">Add Schools &amp; Universities, Language Classes, Intakes, Cities, Team &amp; Translator.</p>
			<div style="display:flex;flex-wrap:wrap;gap:6px;">
				<a class="button button-primary button-small" href="<?php echo esc_url( admin_url( 'edit.php?post_type=hero_slide' ) ); ?>">Hero Slides</a>
				<a class="button button-primary button-small" href="<?php echo esc_url( admin_url( 'edit.php?post_type=edu_partner&kh_ep_type=language' ) ); ?>">Language Schools</a>
				<a class="button button-primary button-small" href="<?php echo esc_url( admin_url( 'edit.php?post_type=edu_partner&kh_ep_type=university' ) ); ?>">Universities</a>
				<a class="button button-small" href="<?php echo esc_url( admin_url( 'admin.php?page=kh-edu-trust' ) ); ?>">Education Settings &amp; Classes</a>
				<a class="button button-small" href="<?php echo esc_url( admin_url( 'edit.php?post_type=edu_city' ) ); ?>">Study Cities</a>
				<a class="button button-small" href="<?php echo esc_url( admin_url( 'edit.php?post_type=employee' ) ); ?>">Employee Cards</a>
				<a class="button button-small" href="<?php echo esc_url( admin_url( 'admin.php?page=kh-edu-translator' ) ); ?>">EN/JA Translator (<?php echo $tr_on ? 'ON' : 'OFF'; ?>)</a>
			</div>
		</div>

		<!-- Card 3: Educational Tours -->
		<div style="background:#eff6ff;border:1px solid #bfdbfe;border-top:3px solid #1a2d4f;border-radius:8px;padding:14px;">
			<h3 style="margin:0 0 6px;font-size:14px;color:#1e3a8a;">&#9992;&#65039; Educational Tours</h3>
			<p style="margin:0 0 10px;font-size:12px;color:#1e40af;">View school bookings, inquiries, 3D map destinations, and tour settings.</p>
			<div style="display:flex;flex-wrap:wrap;gap:6px;">
				<a class="button button-small" href="<?php echo esc_url( admin_url( 'edit.php?post_type=travel_booking' ) ); ?>">Travel Bookings</a>
				<a class="button button-small" href="<?php echo esc_url( admin_url( 'edit.php?post_type=inquiry' ) ); ?>">Inquiries</a>
				<a class="button button-small" href="<?php echo esc_url( admin_url( 'edit.php?post_type=destination' ) ); ?>">Destinations &amp; 3D Map</a>
				<a class="button button-small" href="<?php echo esc_url( admin_url( 'edit.php?post_type=travel_staff' ) ); ?>">Travel Staff IDs</a>
				<a class="button button-small" href="<?php echo esc_url( admin_url( 'admin.php?page=khakehashi-trust' ) ); ?>">Trust &amp; Display</a>
			</div>
		</div>
	</div>
	<?php
}

/* ============================================================================
 * 2. ORGANIZE ADMIN SIDEBAR INTO 3 CLEAR VISUAL SECTIONS
 * ============================================================================ */

function kh_hide_legacy_study_work_menus() {
	$edu_s = function_exists( 'kh_get_edu_trust_settings' ) ? kh_get_edu_trust_settings() : array();
	$legacy_study_on = isset( $edu_s['enable_legacy_study_page'] ) && '1' === $edu_s['enable_legacy_study_page'];
	$legacy_work_on  = isset( $edu_s['enable_legacy_work_page'] ) && '1' === $edu_s['enable_legacy_work_page'];

	if ( ! $legacy_study_on && ! $legacy_work_on ) {
		remove_menu_page( 'kh-study-work-editor' );
	}
	if ( ! $legacy_study_on ) {
		remove_menu_page( 'edit.php?post_type=study_program' );
		remove_menu_page( 'edit.php?post_type=vocational_program' );
	}
	if ( ! $legacy_work_on ) {
		remove_menu_page( 'edit.php?post_type=work_visa' );
	}
	remove_menu_page( 'edit.php?post_type=why_japan' );
	remove_menu_page( 'edit.php?post_type=top_programs' );
}
add_action( 'admin_menu', 'kh_hide_legacy_study_work_menus', 999 );

function kh_register_sidebar_section_headers() {
	if ( ! is_admin() ) {
		return;
	}
	global $menu;
	if ( ! is_array( $menu ) ) {
		return;
	}

	// Add clean visual group headers with unique classes so CSS/JS renders bold color-coded banners.
	$headers = array(
		'25.1' => array( '', 'edit_pages', 'kh-sep-shared', '', 'wp-menu-separator kh-admin-group-label kh-grp-shared' ),
		'26.9' => array( '', 'edit_pages', 'kh-sep-edu', '', 'wp-menu-separator kh-admin-group-label kh-grp-edu' ),
		'44.1' => array( '', 'edit_pages', 'kh-sep-travel', '', 'wp-menu-separator kh-admin-group-label kh-grp-travel' ),
		'59.1' => array( '', 'edit_pages', 'kh-sep-system', '', 'wp-menu-separator kh-admin-group-label kh-grp-system' ),
	);

	foreach ( $headers as $pos => $item ) {
		$menu[ $pos ] = $item;
	}
}
add_action( 'admin_menu', 'kh_register_sidebar_section_headers', 998 );

function kh_reorder_admin_sidebar( $menu_order ) {
	if ( ! is_array( $menu_order ) ) {
		return $menu_order;
	}

	$preferred = array(
		'index.php',

		// Shared Group
		'kh-sep-shared',
		'kh-maingate-settings',
		'khakehashi-season',
		'kh-khakebot',

		// Education Consultancy Group
		'kh-sep-edu',
		'edit.php?post_type=hero_slide',
		'edit.php?post_type=edu_partner&kh_ep_type=language',
		'edit.php?post_type=edu_partner&kh_ep_type=university',
		'edit.php?post_type=language_course',
		'edit.php?post_type=scholarship',
		'kh-edu-trust',
		'kh-edu-translator',
		'edit.php?post_type=edu_city',
		'edit.php?post_type=services',
		'edit.php?post_type=team',
		'edit.php?post_type=employee',
		'edit.php?post_type=testimonial',
		'edit.php?post_type=edu_gallery',
		'edit.php?post_type=faq',
		'edit.php?post_type=why_japan',
		'edit.php?post_type=top_programs',

		// Educational Tours Group
		'kh-sep-travel',
		'edit.php?post_type=travel_booking',
		'edit.php?post_type=inquiry',
		'edit.php?post_type=destination',
		'khakehashi-trust',
		'edit.php?post_type=travel_gallery',
		'edit.php?post_type=travel_faq',
		'edit.php?post_type=travel_team',
		'edit.php?post_type=travel_staff',
		'edit.php?post_type=travel_testimonial',
		'edit.php?post_type=travel_partner',

		// System, Pages & WordPress Core
		'kh-sep-system',
		'edit.php?post_type=page',
		'edit.php',
		'upload.php',
		'edit-comments.php',
		'wpcf7',
		'edit.php?post_type=acf-field-group',
		'ai1wm_export',
		'themes.php',
		'plugins.php',
		'users.php',
		'tools.php',
		'options-general.php',
	);

	$ordered = array();
	foreach ( $preferred as $slug ) {
		if ( in_array( $slug, $menu_order, true ) ) {
			$ordered[] = $slug;
		}
	}
	foreach ( $menu_order as $slug ) {
		if ( ! in_array( $slug, $ordered, true ) ) {
			$ordered[] = $slug;
		}
	}
	return $ordered;
}
add_filter( 'custom_menu_order', '__return_true' );
add_filter( 'menu_order', 'kh_reorder_admin_sidebar', 999 );

function kh_admin_sidebar_group_styles() {
	?>
	<style>
		#adminmenu li.kh-admin-group-label {
			height: auto !important;
			margin: 12px 8px 4px !important;
			padding: 0 !important;
			font-size: 10px !important;
			font-weight: 800 !important;
			letter-spacing: 0.08em !important;
			color: #ffffff !important;
			text-transform: uppercase !important;
			border-radius: 5px !important;
			overflow: hidden !important;
		}
		#adminmenu li.kh-admin-group-label .separator {
			display: none !important;
		}
		#adminmenu li.kh-grp-shared { background: #475569 !important; }
		#adminmenu li.kh-grp-edu    { background: #EC4724 !important; }
		#adminmenu li.kh-grp-travel { background: #2a6db5 !important; }
		#adminmenu li.kh-grp-system {
			background: #334155 !important;
			color: #cbd5e1 !important;
			padding: 5px 10px !important;
			pointer-events: none !important;
			cursor: default !important;
		}
		#adminmenu li.kh-grp-system::after { content: "PAGES & SYSTEM"; }

		#adminmenu li.kh-admin-group-label a.kh-grp-link {
			display: flex !important;
			align-items: center !important;
			justify-content: space-between !important;
			padding: 6px 10px !important;
			color: #ffffff !important;
			text-decoration: none !important;
			font-size: 10px !important;
			font-weight: 800 !important;
			letter-spacing: 0.08em !important;
			line-height: 1.3 !important;
			background: transparent !important;
			transition: background-color 0.15s ease, filter 0.15s ease !important;
		}
		#adminmenu li.kh-admin-group-label a.kh-grp-link:hover,
		#adminmenu li.kh-admin-group-label a.kh-grp-link:focus {
			background: rgba(255, 255, 255, 0.14) !important;
			color: #ffffff !important;
			box-shadow: none !important;
		}
		#adminmenu li.kh-admin-group-label a.kh-grp-link .kh-grp-ext {
			font-size: 11px !important;
			opacity: 0.88 !important;
			margin-left: 6px !important;
		}
	</style>
	<?php
}
add_action( 'admin_head', 'kh_admin_sidebar_group_styles' );

function kh_admin_sidebar_group_links_script() {
	$links = array(
		'kh-grp-shared' => array(
			'label' => 'MAIN GATE & SHARED',
			'url'   => home_url( '/' ),
			'title' => 'Open Main Gate Portal in new tab',
		),
		'kh-grp-edu'    => array(
			'label' => 'EDUCATION SITE',
			'url'   => home_url( '/education/' ),
			'title' => 'Open Education Site in new tab',
		),
		'kh-grp-travel' => array(
			'label' => 'TRAVEL / TOURS SITE',
			'url'   => home_url( '/travelsandtours/' ),
			'title' => 'Open Educational Tours Site in new tab',
		),
	);
	?>
	<script>
	(function(){
		var map = <?php echo wp_json_encode( $links ); ?>;
		Object.keys(map).forEach(function(cls){
			var li = document.querySelector('#adminmenu li.' + cls);
			if (!li || li.querySelector('a.kh-grp-link')) return;
			var cfg = map[cls];
			var a = document.createElement('a');
			a.className = 'kh-grp-link';
			a.href = cfg.url;
			a.target = '_blank';
			a.rel = 'noopener noreferrer';
			a.title = cfg.title;
			var txt = document.createElement('span');
			txt.textContent = cfg.label;
			var ext = document.createElement('span');
			ext.className = 'kh-grp-ext';
			ext.setAttribute('aria-hidden', 'true');
			ext.textContent = '\u2197';
			a.appendChild(txt);
			a.appendChild(ext);
			li.appendChild(a);
		});
	})();
	</script>
	<?php
}
add_action( 'admin_footer', 'kh_admin_sidebar_group_links_script' );

/* ============================================================================
 * 3. HELPFUL "WHERE THIS APPEARS" HINTS ON CPT LIST & EDIT SCREENS
 * ============================================================================ */

function kh_show_cpt_location_hint() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || empty( $screen->post_type ) ) {
		return;
	}

	$hints = array(
		'hero_slide'         => 'Education Site → Homepage Hero Slider (/education/). Set a Featured Image for each slide and use Order (0, 1, 2...) to sort.',
		'edu_city'           => 'Education Site → Study Destinations Carousel (/education/#cities). Set a Featured Image for each city.',
		'edu_partner'        => 'Education Site → Partner Schools & Institutions Marquee. Set a Featured Image for the school logo.',
		'testimonial'        => 'Education Site → Student Voices Carousel & Full Story Popup (/education/).',
		'edu_gallery'        => 'Education Site → Homepage Photo Gallery & Lightbox (/education/#edu-gallery). Set Featured Image for the photo.',
		'team'               => 'Education Site → Meet Our Team section (/about/) and Khake-chan chatbot answers.',
		'services'           => 'Education Site → Services Page (/services/) and Education Homepage preview.',
		'faq'                => 'Education Site → Frequently Asked Questions (/education/#faq).',
		'why_japan'          => 'Education Site → "Why Study in Japan" feature cards (/education/).',
		'top_programs'       => 'Education Site → Top Programs highlight cards (/education/).',
		'study_program'      => 'Education Site → Study in Japan page (/study-in-japan/).',
		'language_course'    => 'Education Site → Language Schools in Japan (/language-schools-in-japan/) → Course Types & Programs.',
		'vocational_program' => 'Education Site → Universities in Japan (/universities-in-japan/) → Vocational Programs.',
		'scholarship'        => 'Education Site → Universities in Japan (/universities-in-japan/) → Scholarships.',
		'work_visa'          => 'Education Site → Work in Japan page → Visa Pathways (/work-in-japan/).',
		'ssw_sector'         => 'Education Site → Work in Japan page → SSW Sectors (/work-in-japan/).',
		'titp_sector'        => 'Education Site → Work in Japan page → TITP Sectors (/work-in-japan/).',
		'destination'        => 'Educational Tours Site → Destinations & 3D WebGL Japan Route Map (/destinations/).',
		'travel_booking'     => 'Educational Tours Site → School & Group Tour Proposal Submissions (Read-Only CRM + A4 Print Slip).',
		'inquiry'            => 'Educational Tours Site → Contact Page Inquiries (Read-Only CRM).',
		'employee'           => 'Education Site → Verifiable Education Employee ID Cards (/employee/...).',
		'travel_staff'       => 'Educational Tours Site → Verifiable Travel Staff & Tour Coordinator ID Cards (/travel-staff/...).',
		'travel_testimonial' => 'Educational Tours Site → Homepage Testimonials Marquee (/travelsandtours/).',
		'travel_partner'     => 'Educational Tours Site → Homepage & About Partner Schools Directory (/travelsandtours/).',
	);

	if ( 'edu_partner' === $screen->post_type && function_exists( 'kh_detect_edu_partner_screen_type' ) ) {
		$ep_t = kh_detect_edu_partner_screen_type();
		$ep_msg = ( 'university' === $ep_t )
			? 'Education Site → Universities in Japan (/universities-in-japan/) & Homepage "Our Partner Schools & Institutions in Japan" marquee. Set Featured Image for the logo.'
			: 'Education Site → Language Schools in Japan (/language-schools-in-japan/) & Homepage "Our Partner Schools & Institutions in Japan" marquee. Set Featured Image for the logo.';
		echo '<div class="notice notice-info" style="margin:12px 0 6px;padding:8px 14px;border-left-color:#EC4724;"><strong>Where This Appears:</strong> ' . esc_html( $ep_msg ) . '</div>';
		return;
	}

	if ( isset( $hints[ $screen->post_type ] ) ) {
		echo '<div class="notice notice-info" style="margin:12px 0 6px;padding:8px 14px;border-left-color:#EC4724;"><strong>Where This Appears:</strong> ' . esc_html( $hints[ $screen->post_type ] ) . '</div>';
	}
}
add_action( 'admin_notices', 'kh_show_cpt_location_hint' );
