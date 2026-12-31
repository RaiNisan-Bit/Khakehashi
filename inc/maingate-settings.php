<?php
/**
 * Main Gate Portal — Editor-Friendly Tabbed Settings Page.
 *
 * Allows staff to edit Main Gate branding, Education Card, and Educational Tours Card
 * without touching code or relying on rigid ACF fields.
 *
 * @package Khakehashi
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Determine whether the current request is a Main Gate portal page
 * (Main Gate front page, Group About, or Group Contact).
 *
 * @return bool
 */
function kh_is_maingate_template() {
	return is_front_page()
		|| is_page( array( 'group-about', 'group-contact' ) )
		|| is_page_template( array( 'page-group-about.php', 'page-group-contact.php' ) );
}

/**
 * Return default Main Gate Portal settings.
 *
 * @return array<string, string>
 */
function kh_get_maingate_defaults() {
	$theme_uri = get_template_directory_uri();
	return array(
		'portal_logo'        => $theme_uri . '/assets/Group.png',
		'portal_name'        => 'Khakehashi Group',
		'hero_badge'         => 'Operational Divisions',
		'hero_title'         => 'Select Your Specialized Portal',
		'hero_description'   => 'Navigate directly to our dedicated Japan Education Consultancy, Educational Tours, or SSW Talent Preparation platforms below.',
		'edu_logo'           => $theme_uri . '/assets/1x/no-bg-logo.png',
		'edu_badge'          => 'Language & Visa Consultancy',
		'edu_title'          => 'Khakehashi Education',
		'edu_subtitle'       => 'Study in Japan from Nepal',
		'edu_description'    => 'Structured Japanese language classes (JLPT N5 & N4), partner language schools & universities in Japan, COE documentation, and end-to-end student visa guidance.',
		'edu_btn_text'       => 'Access Education Portal',
		'edu_btn_url'        => home_url( '/education/' ),
		'travel_logo'        => $theme_uri . '/assets/travellogo.jpg',
		'travel_badge'       => 'Educational Tours',
		'travel_title'       => 'Khakehashi Educational Tours',
		'travel_subtitle'    => 'Structured Japan Tours for Schools & Colleges',
		'travel_description' => 'Curriculum-aligned educational tours to Japan for Grades 8–12 schools and colleges — with vetted accommodation, Japan-based coordinators, and 24/7 student safety support.',
		'travel_btn_text'    => 'Access Tours Portal',
		'travel_btn_url'     => home_url( '/travelsandtours/' ),
		'ssw_logo'           => $theme_uri . '/assets/1x/no-bg-logo.png',
		'ssw_badge'          => 'Nepal × Japan · SSW',
		'ssw_title'          => 'Khakehashi SSW',
		'ssw_subtitle'       => 'Preparing people. Bridging futures.',
		'ssw_description'    => 'We prepare aspiring Nepali professionals for Japan through Japanese language education, sector-specific skills-test preparation and workplace orientation — in partnership with Sylvia Manpower.',
		'ssw_btn_text'       => 'Access SSW Portal',
		'ssw_btn_url'        => 'https://ssw.khakehashi.com/',
	);
}

/**
 * Retrieve saved Main Gate settings merged with ACF fallback and defaults.
 *
 * @param int $post_id Optional front page post ID for legacy ACF fallback.
 * @return array<string, string>
 */
function kh_get_maingate_settings( $post_id = 0 ) {
	$defaults = kh_get_maingate_defaults();
	$saved    = get_option( 'kh_maingate_settings', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	$out = array();
	foreach ( $defaults as $key => $default_val ) {
		if ( isset( $saved[ $key ] ) && '' !== trim( (string) $saved[ $key ] ) ) {
			$out[ $key ] = (string) $saved[ $key ];
			continue;
		}
		// Never fall back to legacy page ACF fields for portal_logo so Group.png remains consistent.
		if ( 'portal_logo' === $key ) {
			$out[ $key ] = $default_val;
			continue;
		}
		// Fallback to existing ACF field on Front Page if present.
		$acf_val = function_exists( 'kh_get_field' ) ? kh_get_field( $key, $post_id ?: false, '' ) : '';
		if ( '' === $acf_val && 'edu_btn_text' === $key && function_exists( 'kh_get_field' ) ) {
			$acf_val = kh_get_field( 'edu_button_text', $post_id ?: false, '' );
		}
		if ( '' === $acf_val && 'travel_btn_text' === $key && function_exists( 'kh_get_field' ) ) {
			$acf_val = kh_get_field( 'travel_button_text', $post_id ?: false, '' );
		}
		if ( is_array( $acf_val ) && ! empty( $acf_val['url'] ) ) {
			$acf_val = $acf_val['url'];
		}
		$out[ $key ] = ( is_string( $acf_val ) && '' !== trim( $acf_val ) ) ? $acf_val : $default_val;
	}

	return $out;
}

/**
 * Sanitize Main Gate settings payload.
 *
 * @param mixed $input Raw option payload.
 * @return array<string, string>
 */
function kh_sanitize_maingate_settings( $input ) {
	$defaults = kh_get_maingate_defaults();
	$clean    = array();
	$url_keys = array( 'portal_logo', 'edu_logo', 'edu_btn_url', 'travel_logo', 'travel_btn_url', 'ssw_logo', 'ssw_btn_url' );
	$ta_keys  = array( 'hero_description', 'edu_description', 'travel_description', 'ssw_description' );

	if ( ! is_array( $input ) ) {
		return $defaults;
	}

	foreach ( array_keys( $defaults ) as $key ) {
		$raw = isset( $input[ $key ] ) ? wp_unslash( $input[ $key ] ) : '';
		if ( in_array( $key, $url_keys, true ) ) {
			$clean[ $key ] = esc_url_raw( trim( (string) $raw ) );
		} elseif ( in_array( $key, $ta_keys, true ) ) {
			$clean[ $key ] = sanitize_textarea_field( (string) $raw );
		} else {
			$clean[ $key ] = sanitize_text_field( (string) $raw );
		}
	}

	return $clean;
}

/**
 * Register Main Gate Portal admin menu and setting.
 */
function kh_register_maingate_admin() {
	add_menu_page(
		'Main Gate Portal',
		'Main Gate Portal',
		'edit_pages',
		'kh-maingate-settings',
		'kh_render_maingate_settings_page',
		'dashicons-admin-home',
		26
	);
}
add_action( 'admin_menu', 'kh_register_maingate_admin' );

add_filter(
	'option_page_capability_kh_maingate_group',
	function () {
		return 'edit_pages';
	}
);

function kh_register_maingate_setting_init() {
	register_setting(
		'kh_maingate_group',
		'kh_maingate_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'kh_sanitize_maingate_settings',
			'default'           => kh_get_maingate_defaults(),
		)
	);
}
add_action( 'admin_init', 'kh_register_maingate_setting_init' );

function kh_maingate_admin_scripts( $hook ) {
	if ( 'toplevel_page_kh-maingate-settings' === $hook ) {
		wp_enqueue_media();
	}
}
add_action( 'admin_enqueue_scripts', 'kh_maingate_admin_scripts' );

/**
 * Render the Main Gate Portal settings page.
 */
function kh_render_maingate_settings_page() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		return;
	}
	$s = kh_get_maingate_settings();
	?>
	<div class="wrap">
		<h1>Main Gate Portal Settings</h1>
		<p class="description">Edit the Khakehashi Group landing portal (<code>/</code>). Leave any field blank to use its built-in default.</p>

		<form method="post" action="options.php" style="max-width:920px;margin-top:16px;">
			<?php settings_fields( 'kh_maingate_group' ); ?>

			<h2 class="nav-tab-wrapper kh-mg-tabs" style="margin-bottom:18px;">
				<a href="#mg-branding" class="nav-tab nav-tab-active" data-tab="mg-branding">1. Group Branding</a>
				<a href="#mg-edu" class="nav-tab" data-tab="mg-edu">2. Education Card</a>
				<a href="#mg-travel" class="nav-tab" data-tab="mg-travel">3. Educational Tours Card</a>
				<a href="#mg-ssw" class="nav-tab" data-tab="mg-ssw">4. SSW Card</a>
			</h2>

			<div id="mg-branding" class="kh-mg-panel" style="background:#fff;border:1px solid #ccd0d4;border-radius:6px;padding:18px 22px;">
				<table class="form-table">
					<tr>
						<th><label for="mg_portal_logo">Group Logo</label></th>
						<td>
							<input type="url" id="mg_portal_logo" name="kh_maingate_settings[portal_logo]" value="<?php echo esc_url( $s['portal_logo'] ); ?>" class="regular-text" style="width:72%;" />
							<button type="button" class="button kh-media-pick" data-target="mg_portal_logo">Choose Image</button>
						</td>
					</tr>
					<tr>
						<th><label for="mg_portal_name">Group Name</label></th>
						<td><input type="text" id="mg_portal_name" name="kh_maingate_settings[portal_name]" value="<?php echo esc_attr( $s['portal_name'] ); ?>" class="regular-text" style="width:100%;" /></td>
					</tr>
					<tr>
						<th><label for="mg_hero_badge">Hero Badge</label></th>
						<td><input type="text" id="mg_hero_badge" name="kh_maingate_settings[hero_badge]" value="<?php echo esc_attr( $s['hero_badge'] ); ?>" class="regular-text" style="width:100%;" /></td>
					</tr>
					<tr>
						<th><label for="mg_hero_title">Hero Heading</label></th>
						<td><input type="text" id="mg_hero_title" name="kh_maingate_settings[hero_title]" value="<?php echo esc_attr( $s['hero_title'] ); ?>" class="regular-text" style="width:100%;" /></td>
					</tr>
					<tr>
						<th><label for="mg_hero_desc">Hero Description</label></th>
						<td><textarea id="mg_hero_desc" name="kh_maingate_settings[hero_description]" rows="3" style="width:100%;"><?php echo esc_textarea( $s['hero_description'] ); ?></textarea></td>
					</tr>
				</table>
			</div>

			<div id="mg-edu" class="kh-mg-panel" style="display:none;background:#fff;border:1px solid #ccd0d4;border-radius:6px;padding:18px 22px;">
				<table class="form-table">
					<tr>
						<th><label for="mg_edu_logo">Education Logo</label></th>
						<td>
							<input type="url" id="mg_edu_logo" name="kh_maingate_settings[edu_logo]" value="<?php echo esc_url( $s['edu_logo'] ); ?>" class="regular-text" style="width:72%;" />
							<button type="button" class="button kh-media-pick" data-target="mg_edu_logo">Choose Image</button>
						</td>
					</tr>
					<tr>
						<th><label for="mg_edu_badge">Badge</label></th>
						<td><input type="text" id="mg_edu_badge" name="kh_maingate_settings[edu_badge]" value="<?php echo esc_attr( $s['edu_badge'] ); ?>" class="regular-text" style="width:100%;" /></td>
					</tr>
					<tr>
						<th><label for="mg_edu_title">Title</label></th>
						<td><input type="text" id="mg_edu_title" name="kh_maingate_settings[edu_title]" value="<?php echo esc_attr( $s['edu_title'] ); ?>" class="regular-text" style="width:100%;" /></td>
					</tr>
					<tr>
						<th><label for="mg_edu_sub">Subtitle</label></th>
						<td><input type="text" id="mg_edu_sub" name="kh_maingate_settings[edu_subtitle]" value="<?php echo esc_attr( $s['edu_subtitle'] ); ?>" class="regular-text" style="width:100%;" /></td>
					</tr>
					<tr>
						<th><label for="mg_edu_desc">Description</label></th>
						<td><textarea id="mg_edu_desc" name="kh_maingate_settings[edu_description]" rows="3" style="width:100%;"><?php echo esc_textarea( $s['edu_description'] ); ?></textarea></td>
					</tr>
					<tr>
						<th><label for="mg_edu_btn">Button Label</label></th>
						<td><input type="text" id="mg_edu_btn" name="kh_maingate_settings[edu_btn_text]" value="<?php echo esc_attr( $s['edu_btn_text'] ); ?>" class="regular-text" style="width:100%;" /></td>
					</tr>
					<tr>
						<th><label for="mg_edu_url">Button URL</label></th>
						<td><input type="url" id="mg_edu_url" name="kh_maingate_settings[edu_btn_url]" value="<?php echo esc_url( $s['edu_btn_url'] ); ?>" class="regular-text" style="width:100%;" /></td>
					</tr>
				</table>
			</div>

			<div id="mg-travel" class="kh-mg-panel" style="display:none;background:#fff;border:1px solid #ccd0d4;border-radius:6px;padding:18px 22px;">
				<table class="form-table">
					<tr>
						<th><label for="mg_tr_logo">Tours Logo</label></th>
						<td>
							<input type="url" id="mg_tr_logo" name="kh_maingate_settings[travel_logo]" value="<?php echo esc_url( $s['travel_logo'] ); ?>" class="regular-text" style="width:72%;" />
							<button type="button" class="button kh-media-pick" data-target="mg_tr_logo">Choose Image</button>
						</td>
					</tr>
					<tr>
						<th><label for="mg_tr_badge">Badge</label></th>
						<td><input type="text" id="mg_tr_badge" name="kh_maingate_settings[travel_badge]" value="<?php echo esc_attr( $s['travel_badge'] ); ?>" class="regular-text" style="width:100%;" /></td>
					</tr>
					<tr>
						<th><label for="mg_tr_title">Title</label></th>
						<td><input type="text" id="mg_tr_title" name="kh_maingate_settings[travel_title]" value="<?php echo esc_attr( $s['travel_title'] ); ?>" class="regular-text" style="width:100%;" /></td>
					</tr>
					<tr>
						<th><label for="mg_tr_sub">Subtitle</label></th>
						<td><input type="text" id="mg_tr_sub" name="kh_maingate_settings[travel_subtitle]" value="<?php echo esc_attr( $s['travel_subtitle'] ); ?>" class="regular-text" style="width:100%;" /></td>
					</tr>
					<tr>
						<th><label for="mg_tr_desc">Description</label></th>
						<td><textarea id="mg_tr_desc" name="kh_maingate_settings[travel_description]" rows="3" style="width:100%;"><?php echo esc_textarea( $s['travel_description'] ); ?></textarea></td>
					</tr>
					<tr>
						<th><label for="mg_tr_btn">Button Label</label></th>
						<td><input type="text" id="mg_tr_btn" name="kh_maingate_settings[travel_btn_text]" value="<?php echo esc_attr( $s['travel_btn_text'] ); ?>" class="regular-text" style="width:100%;" /></td>
					</tr>
					<tr>
						<th><label for="mg_tr_url">Button URL</label></th>
						<td><input type="url" id="mg_tr_url" name="kh_maingate_settings[travel_btn_url]" value="<?php echo esc_url( $s['travel_btn_url'] ); ?>" class="regular-text" style="width:100%;" /></td>
					</tr>
				</table>
			</div>

			<div id="mg-ssw" class="kh-mg-panel" style="display:none;background:#fff;border:1px solid #ccd0d4;border-radius:6px;padding:18px 22px;">
				<table class="form-table">
					<tr>
						<th><label for="mg_ssw_logo">SSW Logo</label></th>
						<td>
							<input type="url" id="mg_ssw_logo" name="kh_maingate_settings[ssw_logo]" value="<?php echo esc_url( $s['ssw_logo'] ); ?>" class="regular-text" style="width:72%;" />
							<button type="button" class="button kh-media-pick" data-target="mg_ssw_logo">Choose Image</button>
						</td>
					</tr>
					<tr>
						<th><label for="mg_ssw_badge">Badge</label></th>
						<td><input type="text" id="mg_ssw_badge" name="kh_maingate_settings[ssw_badge]" value="<?php echo esc_attr( $s['ssw_badge'] ); ?>" class="regular-text" style="width:100%;" /></td>
					</tr>
					<tr>
						<th><label for="mg_ssw_title">Title</label></th>
						<td><input type="text" id="mg_ssw_title" name="kh_maingate_settings[ssw_title]" value="<?php echo esc_attr( $s['ssw_title'] ); ?>" class="regular-text" style="width:100%;" /></td>
					</tr>
					<tr>
						<th><label for="mg_ssw_sub">Subtitle</label></th>
						<td><input type="text" id="mg_ssw_sub" name="kh_maingate_settings[ssw_subtitle]" value="<?php echo esc_attr( $s['ssw_subtitle'] ); ?>" class="regular-text" style="width:100%;" /></td>
					</tr>
					<tr>
						<th><label for="mg_ssw_desc">Description</label></th>
						<td><textarea id="mg_ssw_desc" name="kh_maingate_settings[ssw_description]" rows="3" style="width:100%;"><?php echo esc_textarea( $s['ssw_description'] ); ?></textarea></td>
					</tr>
					<tr>
						<th><label for="mg_ssw_btn">Button Label</label></th>
						<td><input type="text" id="mg_ssw_btn" name="kh_maingate_settings[ssw_btn_text]" value="<?php echo esc_attr( $s['ssw_btn_text'] ); ?>" class="regular-text" style="width:100%;" /></td>
					</tr>
					<tr>
						<th><label for="mg_ssw_url">Button URL (External Redirect)</label></th>
						<td><input type="url" id="mg_ssw_url" name="kh_maingate_settings[ssw_btn_url]" value="<?php echo esc_url( $s['ssw_btn_url'] ); ?>" class="regular-text" style="width:100%;" /></td>
					</tr>
				</table>
			</div>

			<?php submit_button( 'Save Main Gate Settings' ); ?>
		</form>
	</div>
	<script>
	jQuery(function($){
		$('.kh-mg-tabs .nav-tab').on('click', function(e){
			e.preventDefault();
			var tab = $(this).data('tab');
			$('.kh-mg-tabs .nav-tab').removeClass('nav-tab-active');
			$(this).addClass('nav-tab-active');
			$('.kh-mg-panel').hide();
			$('#' + tab).show();
		});
		$('.kh-media-pick').on('click', function(e){
			e.preventDefault();
			var target = $('#' + $(this).data('target'));
			var frame = wp.media({ title: 'Select Logo Image', button: { text: 'Use Image' }, multiple: false });
			frame.on('select', function(){
				var att = frame.state().get('selection').first().toJSON();
				if (att && att.url) target.val(att.url);
			});
			frame.open();
		});
	});
	</script>
	<?php
}

/**
 * Auto-create Main Gate About (`/group-about/`) and Contact (`/group-contact/`) pages once
 * so Main Gate navigation works out of the box locally and on live after theme update.
 */
function kh_maybe_create_maingate_pages() {
	if ( get_option( 'kh_maingate_pages_v1' ) ) {
		return;
	}

	$pages = array(
		array(
			'slug'     => 'group-about',
			'title'    => 'About Khakehashi Group',
			'template' => 'page-group-about.php',
		),
		array(
			'slug'     => 'group-contact',
			'title'    => 'Contact Khakehashi Group',
			'template' => 'page-group-contact.php',
		),
	);

	foreach ( $pages as $pg ) {
		$existing = get_page_by_path( $pg['slug'] );
		if ( $existing ) {
			$pid = (int) $existing->ID;
		} else {
			$pid = wp_insert_post(
				array(
					'post_type'   => 'page',
					'post_status' => 'publish',
					'post_title'  => $pg['title'],
					'post_name'   => $pg['slug'],
				),
				true
			);
		}
		if ( ! is_wp_error( $pid ) && $pid ) {
			update_post_meta( $pid, '_wp_page_template', $pg['template'] );
		}
	}

	update_option( 'kh_maingate_pages_v1', '1', false );
}
add_action( 'init', 'kh_maybe_create_maingate_pages', 20 );
