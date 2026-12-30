<?php
/**
 * Trust & Display Settings, Testimonials CPT, Partners CPT & Gallery Page Creator.
 *
 * Manages homepage trust counters, section visibility toggles, Testimonials,
 * Partners/Verification directory entries, and one-time /gallery/ page setup.
 *
 * @package Khakehashi_Educational_Tours
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ============================================================================
 * 1. TRUST & DISPLAY SETTINGS PAGE
 * ============================================================================ */

/**
 * Return default Global Footer & Contact Info settings.
 *
 * @return array
 */
function kh_get_site_contact_defaults() {
	return array(
		'footer_tagline'  => 'Educational tours to Japan — helping schools, parents and students learn beyond the classroom.',
		'office_address'  => 'Bagbazar Purple House, Kathmandu',
		'office_phone'    => '+977 9747533190',
		'whatsapp_number' => '9779747533190',
		'office_email'    => 'info@khakehashi.com',
		'instagram_url'   => 'https://www.instagram.com/khakehashitt1?igsh=ZDlpanJ6cXY4b3h5',
		'tiktok_url'      => 'https://www.tiktok.com/@khakehashi.travel?_r=1&_t=ZS-96vYdGdOR53',
		'facebook_url'    => 'https://www.facebook.com/share/1GiN2BxATH/',
		'footer_map_url'  => 'https://maps.google.com/maps?q=27.705773376183473,85.31969497526559&z=15&output=embed',
	);
}

/**
 * Return default Trust & Display settings.
 *
 * @return array
 */
function kh_get_trust_settings_defaults() {
	return array_merge(
		array(
			'show_counters'           => '1',
			'counters'                => array(
				array(
					'num'   => '6',
					'label' => 'Learning Themes',
				),
				array(
					'num'   => 'Grades 8–12',
					'label' => 'Core Programmes',
				),
				array(
					'num'   => 'Local Team',
					'label' => 'Japan-Based Coordinators',
				),
				array(
					'num'   => '100%',
					'label' => 'Itemised Proposals',
				),
			),
			'show_testimonials'       => '1',
			'show_partners_home'      => '1',
			'show_partners_directory' => '1',
			'show_visitor_counter'    => '1',
			'visitor_base_count'      => 20000,
		),
		kh_get_site_contact_defaults()
	);
}

/**
 * Retrieve Trust & Display settings merged with defaults.
 *
 * @return array
 */
function kh_get_trust_settings() {
	$defaults         = kh_get_trust_settings_defaults();
	$contact_defaults = kh_get_site_contact_defaults();
	$saved            = get_option( 'kh_trust_settings', false );

	if ( ! is_array( $saved ) ) {
		return $defaults;
	}

	$settings = array(
		'show_counters'           => isset( $saved['show_counters'] ) ? (string) $saved['show_counters'] : $defaults['show_counters'],
		'show_testimonials'       => isset( $saved['show_testimonials'] ) ? (string) $saved['show_testimonials'] : $defaults['show_testimonials'],
		'show_partners_home'      => isset( $saved['show_partners_home'] ) ? (string) $saved['show_partners_home'] : $defaults['show_partners_home'],
		'show_partners_directory' => isset( $saved['show_partners_directory'] ) ? (string) $saved['show_partners_directory'] : $defaults['show_partners_directory'],
		'show_visitor_counter'    => isset( $saved['show_visitor_counter'] ) ? (string) $saved['show_visitor_counter'] : $defaults['show_visitor_counter'],
		'visitor_base_count'      => isset( $saved['visitor_base_count'] ) ? absint( $saved['visitor_base_count'] ) : (int) $defaults['visitor_base_count'],
		'counters'                => array(),
	);

	for ( $i = 0; $i < 4; $i++ ) {
		$has_saved_row        = isset( $saved['counters'][ $i ] ) && is_array( $saved['counters'][ $i ] );
		$settings['counters'][] = array(
			'num'   => $has_saved_row && isset( $saved['counters'][ $i ]['num'] )
				? (string) $saved['counters'][ $i ]['num']
				: $defaults['counters'][ $i ]['num'],
			'label' => $has_saved_row && isset( $saved['counters'][ $i ]['label'] )
				? (string) $saved['counters'][ $i ]['label']
				: $defaults['counters'][ $i ]['label'],
		);
	}

	foreach ( $contact_defaults as $key => $default_val ) {
		$settings[ $key ] = array_key_exists( $key, $saved ) ? (string) $saved[ $key ] : $default_val;
	}

	return $settings;
}

/**
 * Validate a Google Maps embed URL (HTTPS on maps.google.com or www.google.com/maps).
 *
 * @param string $url      Candidate URL.
 * @param string $fallback Fallback URL when invalid.
 * @return string
 */
function kh_sanitize_google_maps_embed_url( $url, $fallback = '' ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return $fallback;
	}

	$parsed = wp_parse_url( $url );
	if ( ! is_array( $parsed ) || empty( $parsed['scheme'] ) || empty( $parsed['host'] ) ) {
		return $fallback;
	}

	$scheme = strtolower( (string) $parsed['scheme'] );
	$host   = strtolower( (string) $parsed['host'] );
	$path   = isset( $parsed['path'] ) ? (string) $parsed['path'] : '';

	if ( 'https' !== $scheme ) {
		return $fallback;
	}

	$is_valid_host = ( 'maps.google.com' === $host ) || ( 'www.google.com' === $host );
	if ( ! $is_valid_host || 0 !== strpos( $path, '/maps' ) ) {
		return $fallback;
	}

	return esc_url_raw( $url );
}

/**
 * Helper: Retrieve merged Global Footer & Contact Info.
 *
 * Core contact fields are guaranteed non-empty (falling back to defaults if cleared).
 * Social URLs and WhatsApp number may be left blank to hide their floating buttons.
 *
 * @return array
 */
function kh_get_site_contact() {
	$defaults = kh_get_site_contact_defaults();
	$settings = kh_get_trust_settings();

	$core_keys = array(
		'footer_tagline',
		'office_address',
		'office_phone',
		'office_email',
		'footer_map_url',
	);

	$contact = array();
	foreach ( $defaults as $key => $default_val ) {
		$val = isset( $settings[ $key ] ) ? trim( (string) $settings[ $key ] ) : $default_val;
		if ( in_array( $key, $core_keys, true ) && '' === $val ) {
			$val = $default_val;
		}
		$contact[ $key ] = $val;
	}

	$contact['footer_map_url'] = kh_sanitize_google_maps_embed_url(
		$contact['footer_map_url'],
		$defaults['footer_map_url']
	);

	return $contact;
}

/**
 * Sanitize callback for `kh_trust_settings` option.
 *
 * @param mixed $input Raw submitted settings.
 * @return array
 */
function kh_sanitize_trust_settings( $input ) {
	$input            = is_array( $input ) ? $input : array();
	$contact_defaults = kh_get_site_contact_defaults();

	$toggle_keys = array(
		'show_counters',
		'show_testimonials',
		'show_partners_home',
		'show_partners_directory',
		'show_visitor_counter',
	);

	$clean = array();
	foreach ( $toggle_keys as $key ) {
		$clean[ $key ] = ( isset( $input[ $key ] ) && '1' === (string) $input[ $key ] ) ? '1' : '0';
	}

	$clean['visitor_base_count'] = isset( $input['visitor_base_count'] )
		? absint( $input['visitor_base_count'] )
		: 20000;

	$clean['counters'] = array();
	for ( $i = 0; $i < 4; $i++ ) {
		$row_num   = isset( $input['counters'][ $i ]['num'] ) ? sanitize_text_field( wp_unslash( $input['counters'][ $i ]['num'] ) ) : '';
		$row_label = isset( $input['counters'][ $i ]['label'] ) ? sanitize_text_field( wp_unslash( $input['counters'][ $i ]['label'] ) ) : '';

		$clean['counters'][] = array(
			'num'   => $row_num,
			'label' => $row_label,
		);
	}

	$clean['footer_tagline'] = isset( $input['footer_tagline'] )
		? sanitize_textarea_field( wp_unslash( $input['footer_tagline'] ) )
		: $contact_defaults['footer_tagline'];

	$clean['office_address'] = isset( $input['office_address'] )
		? sanitize_text_field( wp_unslash( $input['office_address'] ) )
		: $contact_defaults['office_address'];

	$clean['office_phone'] = isset( $input['office_phone'] )
		? sanitize_text_field( wp_unslash( $input['office_phone'] ) )
		: $contact_defaults['office_phone'];

	$raw_wa                   = isset( $input['whatsapp_number'] ) ? sanitize_text_field( wp_unslash( $input['whatsapp_number'] ) ) : '';
	$clean['whatsapp_number'] = preg_replace( '/[^0-9]/', '', $raw_wa );

	$clean['office_email'] = isset( $input['office_email'] )
		? sanitize_email( wp_unslash( $input['office_email'] ) )
		: $contact_defaults['office_email'];

	$url_keys = array(
		'instagram_url',
		'tiktok_url',
		'facebook_url',
	);
	foreach ( $url_keys as $url_key ) {
		$clean[ $url_key ] = isset( $input[ $url_key ] )
			? esc_url_raw( trim( (string) wp_unslash( $input[ $url_key ] ) ) )
			: '';
	}

	$raw_map_url             = isset( $input['footer_map_url'] ) ? trim( (string) wp_unslash( $input['footer_map_url'] ) ) : '';
	$clean['footer_map_url'] = kh_sanitize_google_maps_embed_url( $raw_map_url, $contact_defaults['footer_map_url'] );

	return $clean;
}

/**
 * Return the combined total website visits (configurable base + real live visits).
 *
 * @return int
 */
function kh_get_total_visits() {
	$settings = kh_get_trust_settings();
	$base     = isset( $settings['visitor_base_count'] ) ? absint( $settings['visitor_base_count'] ) : 20000;
	$real     = absint( get_option( 'kh_live_visit_count', 0 ) );
	return $base + $real;
}

/**
 * AJAX handler to increment the live website visit counter once per visitor session.
 */
function kh_handle_record_visit() {
	check_ajax_referer( 'kh_record_visit_nonce', 'nonce' );

	// Short 5-second per-IP guard to prevent rapid automated inflation.
	$ip       = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$lock_key = 'kh_visit_lock_' . md5( $ip );

	if ( false === get_transient( $lock_key ) ) {
		$current = absint( get_option( 'kh_live_visit_count', 0 ) );
		update_option( 'kh_live_visit_count', $current + 1, false );
		set_transient( $lock_key, 1, 5 );
	}

	$total = kh_get_total_visits();
	wp_send_json_success(
		array(
			'total'     => $total,
			'formatted' => number_format_i18n( $total ),
		)
	);
}
add_action( 'wp_ajax_kh_record_visit', 'kh_handle_record_visit' );
add_action( 'wp_ajax_nopriv_kh_record_visit', 'kh_handle_record_visit' );

/**
 * Allow Editors (`edit_pages`) to save `Trust & Display` settings cleanly.
 */
add_filter(
	'option_page_capability_kh_trust_settings_group',
	function () {
		return 'edit_pages';
	}
);

/**
 * Register `Trust & Display` top-level admin menu page.
 */
function kh_register_trust_settings_menu() {
	add_menu_page(
		__( 'Trust & Display', 'khakehashi' ),
		__( 'Trust & Display', 'khakehashi' ),
		'edit_pages',
		'khakehashi-trust',
		'kh_render_trust_settings_page',
		'dashicons-awards',
		29
	);
}
add_action( 'admin_menu', 'kh_register_trust_settings_menu' );

/**
 * Register `kh_trust_settings` option via WordPress Settings API.
 */
function kh_register_trust_settings() {
	register_setting(
		'kh_trust_settings_group',
		'kh_trust_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'kh_sanitize_trust_settings',
			'default'           => kh_get_trust_settings_defaults(),
		)
	);
}
add_action( 'admin_init', 'kh_register_trust_settings' );

/**
 * Render the `Trust & Display` admin settings page.
 */
function kh_render_trust_settings_page() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		return;
	}

	$settings = kh_get_trust_settings();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Trust & Display Settings', 'khakehashi' ); ?></h1>
		<p class="description">
			<?php esc_html_e( 'Control visibility of trust signals across the site, configure the 4 homepage counter highlights, and update global footer & contact details.', 'khakehashi' ); ?>
		</p>

		<?php settings_errors(); ?>

		<form method="post" action="options.php" style="max-width:820px;margin-top:16px;">
			<?php settings_fields( 'kh_trust_settings_group' ); ?>

			<div style="background:#fff;border:1px solid #ccd0d4;border-radius:6px;padding:18px 22px;margin-bottom:20px;">
				<h2 style="margin-top:0;font-size:15px;"><?php esc_html_e( 'Section Visibility', 'khakehashi' ); ?></h2>
				<table class="form-table" role="presentation" style="margin-top:4px;">
					<tbody>
						<tr>
							<th scope="row"><?php esc_html_e( 'Trust Counters Bar', 'khakehashi' ); ?></th>
							<td>
								<label for="kh_show_counters">
									<input type="checkbox" id="kh_show_counters" name="kh_trust_settings[show_counters]" value="1" <?php checked( $settings['show_counters'], '1' ); ?> />
									<?php esc_html_e( 'Display the 4-item trust counters bar', 'khakehashi' ); ?>
								</label>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Testimonials', 'khakehashi' ); ?></th>
							<td>
								<label for="kh_show_testimonials">
									<input type="checkbox" id="kh_show_testimonials" name="kh_trust_settings[show_testimonials]" value="1" <?php checked( $settings['show_testimonials'], '1' ); ?> />
									<?php esc_html_e( 'Display testimonials section on the frontend', 'khakehashi' ); ?>
								</label>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Partners (Homepage)', 'khakehashi' ); ?></th>
							<td>
								<label for="kh_show_partners_home">
									<input type="checkbox" id="kh_show_partners_home" name="kh_trust_settings[show_partners_home]" value="1" <?php checked( $settings['show_partners_home'], '1' ); ?> />
									<?php esc_html_e( 'Display partner logos strip on the homepage', 'khakehashi' ); ?>
								</label>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Partners (Directory)', 'khakehashi' ); ?></th>
							<td>
								<label for="kh_show_partners_directory">
									<input type="checkbox" id="kh_show_partners_directory" name="kh_trust_settings[show_partners_directory]" value="1" <?php checked( $settings['show_partners_directory'], '1' ); ?> />
									<?php esc_html_e( 'Display detailed partners & verification directory', 'khakehashi' ); ?>
								</label>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Live Visitor Counter', 'khakehashi' ); ?></th>
							<td>
								<label for="kh_show_visitor_counter" style="display:block;margin-bottom:8px;">
									<input type="checkbox" id="kh_show_visitor_counter" name="kh_trust_settings[show_visitor_counter]" value="1" <?php checked( $settings['show_visitor_counter'], '1' ); ?> />
									<?php esc_html_e( 'Display floating live visitor counter above WhatsApp', 'khakehashi' ); ?>
								</label>
								<div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
									<label for="kh_visitor_base_count" style="font-weight:600;"><?php esc_html_e( 'Starting Base Count:', 'khakehashi' ); ?></label>
									<input type="number" id="kh_visitor_base_count" name="kh_trust_settings[visitor_base_count]" min="0" step="1" value="<?php echo esc_attr( (int) $settings['visitor_base_count'] ); ?>" class="small-text" style="width:110px;" />
									<span class="description">
										<?php
										$kh_live_real  = absint( get_option( 'kh_live_visit_count', 0 ) );
										$kh_live_total = (int) $settings['visitor_base_count'] + $kh_live_real;
										printf(
											/* translators: 1: live real visits, 2: total displayed visits */
											esc_html__( '+ %1$s real live visits = %2$s total displayed', 'khakehashi' ),
											esc_html( number_format_i18n( $kh_live_real ) ),
											esc_html( number_format_i18n( $kh_live_total ) )
										);
										?>
									</span>
								</div>
							</td>
						</tr>
					</tbody>
				</table>
			</div>

			<div style="background:#fff;border:1px solid #ccd0d4;border-radius:6px;padding:18px 22px;margin-bottom:16px;">
				<h2 style="margin-top:0;font-size:15px;"><?php esc_html_e( 'Homepage Trust Counters (1–4)', 'khakehashi' ); ?></h2>
				<table class="widefat fixed striped" style="margin-top:10px;">
					<thead>
						<tr>
							<th style="width:90px;"><?php esc_html_e( 'Slot', 'khakehashi' ); ?></th>
							<th><?php esc_html_e( 'Number / Value', 'khakehashi' ); ?></th>
							<th><?php esc_html_e( 'Label', 'khakehashi' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php for ( $i = 0; $i < 4; $i++ ) : ?>
							<?php
							$num_val   = isset( $settings['counters'][ $i ]['num'] ) ? $settings['counters'][ $i ]['num'] : '';
							$label_val = isset( $settings['counters'][ $i ]['label'] ) ? $settings['counters'][ $i ]['label'] : '';
							?>
							<tr>
								<td style="vertical-align:middle;font-weight:600;">
									<?php
									/* translators: %d: counter slot number */
									printf( esc_html__( 'Counter %d', 'khakehashi' ), $i + 1 );
									?>
								</td>
								<td>
									<input
										type="text"
										class="regular-text"
										style="width:100%;"
										name="kh_trust_settings[counters][<?php echo (int) $i; ?>][num]"
										value="<?php echo esc_attr( $num_val ); ?>"
										placeholder="<?php esc_attr_e( 'e.g. 100% or Grades 8–12', 'khakehashi' ); ?>"
									/>
								</td>
								<td>
									<input
										type="text"
										class="regular-text"
										style="width:100%;"
										name="kh_trust_settings[counters][<?php echo (int) $i; ?>][label]"
										value="<?php echo esc_attr( $label_val ); ?>"
										placeholder="<?php esc_attr_e( 'e.g. Itemised Proposals', 'khakehashi' ); ?>"
									/>
								</td>
							</tr>
						<?php endfor; ?>
					</tbody>
				</table>
			</div>

			<div style="background:#fff;border:1px solid #ccd0d4;border-radius:6px;padding:18px 22px;margin-bottom:20px;">
				<h2 style="margin-top:0;font-size:15px;"><?php esc_html_e( 'Footer & Global Contact Info', 'khakehashi' ); ?></h2>
				<p class="description" style="margin-top:0;">
					<?php esc_html_e( 'Updates the site footer, floating social buttons, and A4 Booking/Inquiry Print Slips. Leave a social URL or WhatsApp number blank to hide its floating button.', 'khakehashi' ); ?>
				</p>
				<table class="form-table" role="presentation" style="margin-top:4px;">
					<tbody>
						<tr>
							<th scope="row">
								<label for="kh_footer_tagline"><?php esc_html_e( 'Footer Tagline', 'khakehashi' ); ?></label>
							</th>
							<td>
								<textarea
									id="kh_footer_tagline"
									name="kh_trust_settings[footer_tagline]"
									rows="2"
									style="width:100%;"
									placeholder="<?php esc_attr_e( 'Educational tours to Japan — helping schools, parents and students learn beyond the classroom.', 'khakehashi' ); ?>"
								><?php echo esc_textarea( isset( $settings['footer_tagline'] ) ? $settings['footer_tagline'] : '' ); ?></textarea>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="kh_office_address"><?php esc_html_e( 'Office Address', 'khakehashi' ); ?></label>
							</th>
							<td>
								<input
									type="text"
									id="kh_office_address"
									name="kh_trust_settings[office_address]"
									class="regular-text"
									style="width:100%;"
									value="<?php echo esc_attr( isset( $settings['office_address'] ) ? $settings['office_address'] : '' ); ?>"
									placeholder="<?php esc_attr_e( 'Bagbazar Purple House, Kathmandu', 'khakehashi' ); ?>"
								/>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="kh_office_phone"><?php esc_html_e( 'Office Phone', 'khakehashi' ); ?></label>
							</th>
							<td>
								<input
									type="text"
									id="kh_office_phone"
									name="kh_trust_settings[office_phone]"
									class="regular-text"
									value="<?php echo esc_attr( isset( $settings['office_phone'] ) ? $settings['office_phone'] : '' ); ?>"
									placeholder="+977 9747533190"
								/>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="kh_whatsapp_number"><?php esc_html_e( 'WhatsApp Number (Digits Only)', 'khakehashi' ); ?></label>
							</th>
							<td>
								<input
									type="text"
									id="kh_whatsapp_number"
									name="kh_trust_settings[whatsapp_number]"
									class="regular-text"
									value="<?php echo esc_attr( isset( $settings['whatsapp_number'] ) ? $settings['whatsapp_number'] : '' ); ?>"
									placeholder="9779747533190"
								/>
								<p class="description">
									<?php esc_html_e( 'Country code + number without + or spaces (e.g. 9779747533190). Leave blank to hide WhatsApp button.', 'khakehashi' ); ?>
								</p>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="kh_office_email"><?php esc_html_e( 'Office Email', 'khakehashi' ); ?></label>
							</th>
							<td>
								<input
									type="email"
									id="kh_office_email"
									name="kh_trust_settings[office_email]"
									class="regular-text"
									value="<?php echo esc_attr( isset( $settings['office_email'] ) ? $settings['office_email'] : '' ); ?>"
									placeholder="info@khakehashi.com"
								/>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="kh_instagram_url"><?php esc_html_e( 'Instagram URL', 'khakehashi' ); ?></label>
							</th>
							<td>
								<input
									type="url"
									id="kh_instagram_url"
									name="kh_trust_settings[instagram_url]"
									class="regular-text"
									style="width:100%;"
									value="<?php echo esc_url( isset( $settings['instagram_url'] ) ? $settings['instagram_url'] : '' ); ?>"
									placeholder="https://www.instagram.com/..."
								/>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="kh_tiktok_url"><?php esc_html_e( 'TikTok URL', 'khakehashi' ); ?></label>
							</th>
							<td>
								<input
									type="url"
									id="kh_tiktok_url"
									name="kh_trust_settings[tiktok_url]"
									class="regular-text"
									style="width:100%;"
									value="<?php echo esc_url( isset( $settings['tiktok_url'] ) ? $settings['tiktok_url'] : '' ); ?>"
									placeholder="https://www.tiktok.com/@..."
								/>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="kh_facebook_url"><?php esc_html_e( 'Facebook URL', 'khakehashi' ); ?></label>
							</th>
							<td>
								<input
									type="url"
									id="kh_facebook_url"
									name="kh_trust_settings[facebook_url]"
									class="regular-text"
									style="width:100%;"
									value="<?php echo esc_url( isset( $settings['facebook_url'] ) ? $settings['facebook_url'] : '' ); ?>"
									placeholder="https://www.facebook.com/..."
								/>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="kh_footer_map_url"><?php esc_html_e( 'Google Map Embed URL', 'khakehashi' ); ?></label>
							</th>
							<td>
								<input
									type="url"
									id="kh_footer_map_url"
									name="kh_trust_settings[footer_map_url]"
									class="regular-text"
									style="width:100%;"
									value="<?php echo esc_url( isset( $settings['footer_map_url'] ) ? $settings['footer_map_url'] : '' ); ?>"
									placeholder="https://maps.google.com/maps?q=...&output=embed"
								/>
							</td>
						</tr>
					</tbody>
				</table>
			</div>

			<?php submit_button( __( 'Save Trust & Display Settings', 'khakehashi' ) ); ?>
		</form>
	</div>
	<?php
}

/* ============================================================================
 * 2. TESTIMONIALS CUSTOM POST TYPE (`travel_testimonial`)
 * ============================================================================ */

/**
 * Register `travel_testimonial` Custom Post Type.
 */
function kh_register_travel_testimonial_cpt() {
	$labels = array(
		'name'                  => _x( 'Testimonials', 'Post type general name', 'khakehashi' ),
		'singular_name'         => _x( 'Testimonial', 'Post type singular name', 'khakehashi' ),
		'menu_name'             => _x( 'Travel Testimonials', 'Admin Menu text', 'khakehashi' ),
		'name_admin_bar'        => _x( 'Testimonial', 'Add New on Toolbar', 'khakehashi' ),
		'add_new'               => __( 'Add New Testimonial', 'khakehashi' ),
		'add_new_item'          => __( 'Add New Testimonial', 'khakehashi' ),
		'new_item'              => __( 'New Testimonial', 'khakehashi' ),
		'edit_item'             => __( 'Edit Testimonial', 'khakehashi' ),
		'view_item'             => __( 'View Testimonial', 'khakehashi' ),
		'all_items'             => __( 'All Testimonials', 'khakehashi' ),
		'search_items'          => __( 'Search Testimonials', 'khakehashi' ),
		'not_found'             => __( 'No testimonials found.', 'khakehashi' ),
		'not_found_in_trash'    => __( 'No testimonials found in Trash.', 'khakehashi' ),
		'featured_image'        => __( 'Author Photo', 'khakehashi' ),
		'set_featured_image'    => __( 'Set author photo', 'khakehashi' ),
		'remove_featured_image' => __( 'Remove author photo', 'khakehashi' ),
		'use_featured_image'    => __( 'Use as author photo', 'khakehashi' ),
	);

	register_post_type(
		'travel_testimonial',
		array(
			'labels'              => $labels,
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => false,
			'has_archive'         => false,
			'rewrite'             => false,
			'show_in_rest'        => false,
			'menu_icon'           => 'dashicons-format-quote',
			'menu_position'       => 30,
			'supports'            => array( 'title', 'thumbnail', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'kh_register_travel_testimonial_cpt', 10 );

/**
 * Register "Testimonial Details" meta box on `travel_testimonial`.
 */
function kh_register_testimonial_meta_boxes() {
	add_meta_box(
		'kh_testimonial_details',
		__( 'Testimonial Details', 'khakehashi' ),
		'kh_render_testimonial_details_meta_box',
		'travel_testimonial',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_travel_testimonial', 'kh_register_testimonial_meta_boxes' );

/**
 * Render the Testimonial Details meta box.
 *
 * @param WP_Post $post Current post object.
 */
function kh_render_testimonial_details_meta_box( $post ) {
	wp_nonce_field( 'kh_save_testimonial_details', 'kh_testimonial_details_nonce' );

	$role   = get_post_meta( $post->ID, '_kh_testi_role', true );
	$school = get_post_meta( $post->ID, '_kh_testi_school', true );
	$quote  = get_post_meta( $post->ID, '_kh_testi_quote', true );
	?>
	<table class="form-table" role="presentation">
		<tbody>
			<tr>
				<th scope="row">
					<label for="kh_testi_role"><?php esc_html_e( 'Role', 'khakehashi' ); ?></label>
				</th>
				<td>
					<input
						type="text"
						id="kh_testi_role"
						name="kh_testi_role"
						list="kh_testi_role_presets"
						class="regular-text"
						value="<?php echo esc_attr( $role ); ?>"
						placeholder="<?php esc_attr_e( 'e.g. Principal, Teacher, Parent', 'khakehashi' ); ?>"
					/>
					<datalist id="kh_testi_role_presets">
						<option value="Principal"></option>
						<option value="Vice Principal"></option>
						<option value="Teacher"></option>
						<option value="Parent"></option>
						<option value="Student"></option>
					</datalist>
				</td>
			</tr>
			<tr>
				<th scope="row">
					<label for="kh_testi_school"><?php esc_html_e( 'School / Organisation', 'khakehashi' ); ?></label>
				</th>
				<td>
					<input
						type="text"
						id="kh_testi_school"
						name="kh_testi_school"
						class="regular-text"
						value="<?php echo esc_attr( $school ); ?>"
						placeholder="<?php esc_attr_e( 'e.g. Kathmandu Model Secondary School', 'khakehashi' ); ?>"
					/>
				</td>
			</tr>
			<tr>
				<th scope="row">
					<label for="kh_testi_quote"><?php esc_html_e( 'Quote / Feedback', 'khakehashi' ); ?></label>
				</th>
				<td>
					<textarea
						id="kh_testi_quote"
						name="kh_testi_quote"
						rows="4"
						style="width:100%;"
						placeholder="<?php esc_attr_e( 'Enter the verified quote or feedback from the author...', 'khakehashi' ); ?>"
					><?php echo esc_textarea( $quote ); ?></textarea>
					<p class="description">
						<?php esc_html_e( 'Use the post Title for the author name, Featured Image for an optional portrait, and Page Attributes → Order to control sequence.', 'khakehashi' ); ?>
					</p>
				</td>
			</tr>
		</tbody>
	</table>
	<?php
}

/**
 * Save Testimonial Details meta box values.
 *
 * @param int $post_id Post ID.
 */
function kh_save_testimonial_details_meta( $post_id ) {
	if ( ! isset( $_POST['kh_testimonial_details_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['kh_testimonial_details_nonce'] ) ), 'kh_save_testimonial_details' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( wp_is_post_revision( $post_id ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$role   = isset( $_POST['kh_testi_role'] ) ? sanitize_text_field( wp_unslash( $_POST['kh_testi_role'] ) ) : '';
	$school = isset( $_POST['kh_testi_school'] ) ? sanitize_text_field( wp_unslash( $_POST['kh_testi_school'] ) ) : '';
	$quote  = isset( $_POST['kh_testi_quote'] ) ? sanitize_textarea_field( wp_unslash( $_POST['kh_testi_quote'] ) ) : '';

	update_post_meta( $post_id, '_kh_testi_role', $role );
	update_post_meta( $post_id, '_kh_testi_school', $school );
	update_post_meta( $post_id, '_kh_testi_quote', $quote );
}
add_action( 'save_post_travel_testimonial', 'kh_save_testimonial_details_meta' );

/**
 * Admin list table columns for `travel_testimonial`.
 *
 * @param array $columns Existing columns.
 * @return array
 */
function kh_travel_testimonial_admin_columns( $columns ) {
	return array(
		'cb'              => isset( $columns['cb'] ) ? $columns['cb'] : '<input type="checkbox" />',
		'title'           => __( 'Author', 'khakehashi' ),
		'kh_testi_role'   => __( 'Role', 'khakehashi' ),
		'kh_testi_school' => __( 'School', 'khakehashi' ),
		'kh_testi_order'  => __( 'Order', 'khakehashi' ),
		'date'            => isset( $columns['date'] ) ? $columns['date'] : __( 'Date', 'khakehashi' ),
	);
}
add_filter( 'manage_travel_testimonial_posts_columns', 'kh_travel_testimonial_admin_columns' );

/**
 * Populate custom admin columns for `travel_testimonial`.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function kh_travel_testimonial_admin_column_content( $column, $post_id ) {
	if ( 'kh_testi_role' === $column ) {
		$role = get_post_meta( $post_id, '_kh_testi_role', true );
		echo $role ? esc_html( $role ) : '<span style="color:#94a3b8;">&mdash;</span>';
	} elseif ( 'kh_testi_school' === $column ) {
		$school = get_post_meta( $post_id, '_kh_testi_school', true );
		echo $school ? esc_html( $school ) : '<span style="color:#94a3b8;">&mdash;</span>';
	} elseif ( 'kh_testi_order' === $column ) {
		echo (int) get_post_field( 'menu_order', $post_id );
	}
}
add_action( 'manage_travel_testimonial_posts_custom_column', 'kh_travel_testimonial_admin_column_content', 10, 2 );

/**
 * Make Order column sortable for `travel_testimonial`.
 *
 * @param array $columns Sortable columns.
 * @return array
 */
function kh_travel_testimonial_sortable_columns( $columns ) {
	$columns['kh_testi_order'] = 'menu_order';
	return $columns;
}
add_filter( 'manage_edit-travel_testimonial_sortable_columns', 'kh_travel_testimonial_sortable_columns' );

/**
 * Helper: Query Testimonials for templates.
 *
 * @param int $limit Maximum number of testimonials to return. Default 12.
 * @return array[] Array of ['name', 'role', 'school', 'quote', 'photo_url'].
 */
function kh_get_testimonials( $limit = 12 ) {
	$query = new WP_Query(
		array(
			'post_type'              => 'travel_testimonial',
			'post_status'            => 'publish',
			'posts_per_page'         => (int) $limit,
			'orderby'                => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
		)
	);

	$thumb_ids = array();
	foreach ( $query->posts as $testi_post ) {
		$tid = (int) get_post_thumbnail_id( $testi_post->ID );
		if ( $tid ) {
			$thumb_ids[] = $tid;
		}
	}
	if ( ! empty( $thumb_ids ) ) {
		_prime_post_caches( array_unique( $thumb_ids ), false, true );
	}

	$items = array();
	foreach ( $query->posts as $testi_post ) {
		$thumb_id  = get_post_thumbnail_id( $testi_post->ID );
		$photo_url = $thumb_id ? (string) wp_get_attachment_image_url( $thumb_id, 'thumbnail' ) : '';

		$items[] = array(
			'name'      => get_the_title( $testi_post ),
			'role'      => (string) get_post_meta( $testi_post->ID, '_kh_testi_role', true ),
			'school'    => (string) get_post_meta( $testi_post->ID, '_kh_testi_school', true ),
			'quote'     => (string) get_post_meta( $testi_post->ID, '_kh_testi_quote', true ),
			'photo_url' => $photo_url,
		);
	}

	return $items;
}

/* ============================================================================
 * 3. PARTNERS CUSTOM POST TYPE (`travel_partner`)
 * ============================================================================ */

/**
 * Allowed relationship types for `travel_partner`.
 *
 * @return string[]
 */
function kh_get_partner_type_options() {
	return array(
		'Partner School',
		'Partner Hotel',
		'Travel Association',
		'Education Partner',
		'Local Japan Operator',
		'Transport Partner',
	);
}

/**
 * Register `travel_partner` Custom Post Type.
 */
function kh_register_travel_partner_cpt() {
	$labels = array(
		'name'                  => _x( 'Partners', 'Post type general name', 'khakehashi' ),
		'singular_name'         => _x( 'Partner', 'Post type singular name', 'khakehashi' ),
		'menu_name'             => _x( 'Partners', 'Admin Menu text', 'khakehashi' ),
		'name_admin_bar'        => _x( 'Partner', 'Add New on Toolbar', 'khakehashi' ),
		'add_new'               => __( 'Add New Partner', 'khakehashi' ),
		'add_new_item'          => __( 'Add New Partner', 'khakehashi' ),
		'new_item'              => __( 'New Partner', 'khakehashi' ),
		'edit_item'             => __( 'Edit Partner', 'khakehashi' ),
		'view_item'             => __( 'View Partner', 'khakehashi' ),
		'all_items'             => __( 'All Partners', 'khakehashi' ),
		'search_items'          => __( 'Search Partners', 'khakehashi' ),
		'not_found'             => __( 'No partners found.', 'khakehashi' ),
		'not_found_in_trash'    => __( 'No partners found in Trash.', 'khakehashi' ),
		'featured_image'        => __( 'Partner Logo', 'khakehashi' ),
		'set_featured_image'    => __( 'Set partner logo', 'khakehashi' ),
		'remove_featured_image' => __( 'Remove partner logo', 'khakehashi' ),
		'use_featured_image'    => __( 'Use as partner logo', 'khakehashi' ),
	);

	register_post_type(
		'travel_partner',
		array(
			'labels'              => $labels,
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => false,
			'has_archive'         => false,
			'rewrite'             => false,
			'show_in_rest'        => false,
			'menu_icon'           => 'dashicons-building',
			'menu_position'       => 31,
			'supports'            => array( 'title', 'thumbnail', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'kh_register_travel_partner_cpt', 10 );

/**
 * Register "Partner & Verification Details" meta box on `travel_partner`.
 */
function kh_register_partner_meta_boxes() {
	add_meta_box(
		'kh_partner_details',
		__( 'Partner & Verification Details', 'khakehashi' ),
		'kh_render_partner_details_meta_box',
		'travel_partner',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_travel_partner', 'kh_register_partner_meta_boxes' );

/**
 * Render the Partner & Verification Details meta box.
 *
 * @param WP_Post $post Current post object.
 */
function kh_render_partner_details_meta_box( $post ) {
	wp_nonce_field( 'kh_save_partner_details', 'kh_partner_details_nonce' );

	$type         = get_post_meta( $post->ID, '_kh_partner_type', true );
	$desc         = get_post_meta( $post->ID, '_kh_partner_desc', true );
	$url          = get_post_meta( $post->ID, '_kh_partner_url', true );
	$type_options = kh_get_partner_type_options();
	?>
	<table class="form-table" role="presentation">
		<tbody>
			<tr>
				<th scope="row">
					<label for="kh_partner_type"><?php esc_html_e( 'Relationship Type', 'khakehashi' ); ?></label>
				</th>
				<td>
					<select id="kh_partner_type" name="kh_partner_type">
						<option value=""><?php esc_html_e( '— Select Relationship —', 'khakehashi' ); ?></option>
						<?php foreach ( $type_options as $option ) : ?>
							<option value="<?php echo esc_attr( $option ); ?>" <?php selected( $type, $option ); ?>>
								<?php echo esc_html( $option ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</td>
			</tr>
			<tr>
				<th scope="row">
					<label for="kh_partner_desc"><?php esc_html_e( 'Relationship Description', 'khakehashi' ); ?></label>
				</th>
				<td>
					<textarea
						id="kh_partner_desc"
						name="kh_partner_desc"
						rows="3"
						style="width:100%;"
						placeholder="<?php esc_attr_e( 'Brief description of the partnership so parents and schools can verify the relationship...', 'khakehashi' ); ?>"
					><?php echo esc_textarea( $desc ); ?></textarea>
				</td>
			</tr>
			<tr>
				<th scope="row">
					<label for="kh_partner_url"><?php esc_html_e( 'Official Website URL', 'khakehashi' ); ?></label>
				</th>
				<td>
					<input
						type="url"
						id="kh_partner_url"
						name="kh_partner_url"
						class="regular-text"
						value="<?php echo esc_url( $url ); ?>"
						placeholder="https://example.org"
					/>
					<p class="description">
						<?php esc_html_e( 'Used for parent & school verification links. Upload the partner logo via Featured Image.', 'khakehashi' ); ?>
					</p>
				</td>
			</tr>
		</tbody>
	</table>
	<?php
}

/**
 * Save Partner & Verification Details meta box values.
 *
 * @param int $post_id Post ID.
 */
function kh_save_partner_details_meta( $post_id ) {
	if ( ! isset( $_POST['kh_partner_details_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['kh_partner_details_nonce'] ) ), 'kh_save_partner_details' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( wp_is_post_revision( $post_id ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$raw_type = isset( $_POST['kh_partner_type'] ) ? sanitize_text_field( wp_unslash( $_POST['kh_partner_type'] ) ) : '';
	$allowed  = kh_get_partner_type_options();
	$type     = in_array( $raw_type, $allowed, true ) ? $raw_type : '';

	$desc = isset( $_POST['kh_partner_desc'] ) ? sanitize_textarea_field( wp_unslash( $_POST['kh_partner_desc'] ) ) : '';
	$url  = isset( $_POST['kh_partner_url'] ) ? esc_url_raw( wp_unslash( $_POST['kh_partner_url'] ) ) : '';

	update_post_meta( $post_id, '_kh_partner_type', $type );
	update_post_meta( $post_id, '_kh_partner_desc', $desc );
	update_post_meta( $post_id, '_kh_partner_url', $url );
}
add_action( 'save_post_travel_partner', 'kh_save_partner_details_meta' );

/**
 * Admin list table columns for `travel_partner`.
 *
 * @param array $columns Existing columns.
 * @return array
 */
function kh_travel_partner_admin_columns( $columns ) {
	return array(
		'cb'               => isset( $columns['cb'] ) ? $columns['cb'] : '<input type="checkbox" />',
		'kh_partner_logo'  => __( 'Logo', 'khakehashi' ),
		'title'            => __( 'Partner Name', 'khakehashi' ),
		'kh_partner_type'  => __( 'Relationship', 'khakehashi' ),
		'kh_partner_url'   => __( 'Website', 'khakehashi' ),
		'kh_partner_order' => __( 'Order', 'khakehashi' ),
		'date'             => isset( $columns['date'] ) ? $columns['date'] : __( 'Date', 'khakehashi' ),
	);
}
add_filter( 'manage_travel_partner_posts_columns', 'kh_travel_partner_admin_columns' );

/**
 * Populate custom admin columns for `travel_partner`.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function kh_travel_partner_admin_column_content( $column, $post_id ) {
	if ( 'kh_partner_logo' === $column ) {
		$thumb_id = get_post_thumbnail_id( $post_id );
		if ( $thumb_id ) {
			$logo_url = wp_get_attachment_image_url( $thumb_id, 'medium' );
			if ( $logo_url ) {
				echo '<img src="' . esc_url( $logo_url ) . '" alt="" width="56" height="40" style="width:56px;height:40px;object-fit:contain;background:#fff;border-radius:4px;display:block;border:1px solid #e2e8f0;padding:2px;box-sizing:border-box;" />';
				return;
			}
		}
		echo '<span style="display:inline-flex;align-items:center;justify-content:center;width:56px;height:40px;border-radius:4px;background:#f1f5f9;color:#94a3b8;font-size:11px;">No logo</span>';
	} elseif ( 'kh_partner_type' === $column ) {
		$type = get_post_meta( $post_id, '_kh_partner_type', true );
		echo $type ? esc_html( $type ) : '<span style="color:#94a3b8;">&mdash;</span>';
	} elseif ( 'kh_partner_url' === $column ) {
		$url = get_post_meta( $post_id, '_kh_partner_url', true );
		if ( $url ) {
			$host = wp_parse_url( $url, PHP_URL_HOST );
			$text = $host ? $host : $url;
			echo '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $text ) . '</a>';
		} else {
			echo '<span style="color:#94a3b8;">&mdash;</span>';
		}
	} elseif ( 'kh_partner_order' === $column ) {
		echo (int) get_post_field( 'menu_order', $post_id );
	}
}
add_action( 'manage_travel_partner_posts_custom_column', 'kh_travel_partner_admin_column_content', 10, 2 );

/**
 * Make Order column sortable for `travel_partner`.
 *
 * @param array $columns Sortable columns.
 * @return array
 */
function kh_travel_partner_sortable_columns( $columns ) {
	$columns['kh_partner_order'] = 'menu_order';
	return $columns;
}
add_filter( 'manage_edit-travel_partner_sortable_columns', 'kh_travel_partner_sortable_columns' );

/**
 * Admin column widths for Testimonials and Partners list tables.
 */
function kh_trust_cpts_admin_styles() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen ) {
		return;
	}

	if ( 'edit-travel_testimonial' === $screen->id ) {
		?>
		<style id="kh-testimonial-admin-css">
			.wp-list-table .column-kh_testi_role { width: 130px; }
			.wp-list-table .column-kh_testi_order { width: 80px; }
		</style>
		<?php
	} elseif ( 'edit-travel_partner' === $screen->id ) {
		?>
		<style id="kh-partner-admin-css">
			.wp-list-table .column-kh_partner_logo { width: 72px; }
			.wp-list-table .column-kh_partner_type { width: 160px; }
			.wp-list-table .column-kh_partner_order { width: 80px; }
		</style>
		<?php
	}
}
add_action( 'admin_head', 'kh_trust_cpts_admin_styles' );

/**
 * Helper: Query Partners for templates.
 *
 * @param int $limit Maximum number of partners to return. Default 24.
 * @return array[] Array of ['name', 'type', 'desc', 'url', 'logo_url'].
 */
function kh_get_partners( $limit = 24 ) {
	$query = new WP_Query(
		array(
			'post_type'              => 'travel_partner',
			'post_status'            => 'publish',
			'posts_per_page'         => (int) $limit,
			'orderby'                => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
		)
	);

	$thumb_ids = array();
	foreach ( $query->posts as $partner_post ) {
		$tid = (int) get_post_thumbnail_id( $partner_post->ID );
		if ( $tid ) {
			$thumb_ids[] = $tid;
		}
	}
	if ( ! empty( $thumb_ids ) ) {
		_prime_post_caches( array_unique( $thumb_ids ), false, true );
	}

	$items = array();
	foreach ( $query->posts as $partner_post ) {
		$thumb_id = get_post_thumbnail_id( $partner_post->ID );
		$logo_url = $thumb_id ? (string) wp_get_attachment_image_url( $thumb_id, 'medium' ) : '';

		$items[] = array(
			'name'     => get_the_title( $partner_post ),
			'type'     => (string) get_post_meta( $partner_post->ID, '_kh_partner_type', true ),
			'desc'     => (string) get_post_meta( $partner_post->ID, '_kh_partner_desc', true ),
			'url'      => (string) get_post_meta( $partner_post->ID, '_kh_partner_url', true ),
			'logo_url' => $logo_url,
		);
	}

	return $items;
}

/* ============================================================================
 * 4. ONE-TIME `/gallery/` PAGE CREATOR
 * ============================================================================ */

/**
 * Ensure a published `/gallery/` page exists once so `page-gallery.php` auto-activates.
 */
function kh_maybe_create_gallery_page() {
	if ( get_option( 'kh_gallery_page_created_v1' ) ) {
		return;
	}

	if ( ! get_page_by_path( 'gallery' ) ) {
		$created = wp_insert_post(
			array(
				'post_title'  => 'Gallery',
				'post_name'   => 'gallery',
				'post_type'   => 'page',
				'post_status' => 'publish',
			)
		);

		if ( is_wp_error( $created ) || ! $created ) {
			return;
		}
	}

	update_option( 'kh_gallery_page_created_v1', 1, false );
}
add_action( 'init', 'kh_maybe_create_gallery_page', 20 );
