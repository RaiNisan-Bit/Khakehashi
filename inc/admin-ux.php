<?php
/**
 * WordPress Admin UX Enhancements & Unified Destination Itinerary/Route Workspace.
 *
 * - Sticky Publish/Update box + floating quick-save bar across Classic & Block editors
 * - Compact ACF field styling to cut vertical scrolling on long pages (Home, About, Contact)
 * - Unified 2-column "Daily Itinerary, Route Map & Flight" meta box for `destination` CPT
 *
 * @package Khakehashi_Educational_Tours
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ============================================================================
 * 1. ADMIN SCREEN HELPER & GLOBAL EDITOR STYLES
 * ============================================================================ */

/**
 * Helper: Check if current admin screen is a post/page editor.
 *
 * @return bool
 */
function kh_is_post_edit_screen() {
	global $pagenow;
	return in_array( $pagenow, array( 'post.php', 'post-new.php' ), true );
}

/**
 * Global Admin UX CSS (sticky Publish box, compact ACF fields, floating quick-save bar,
 * and unified Destination workspace styles).
 */
function kh_admin_ux_head_styles() {
	if ( ! kh_is_post_edit_screen() ) {
		return;
	}
	?>
	<style id="kh-admin-ux-css">
		/* 1. Sticky Publish / Update Box on Desktop */
		@media (min-width: 851px) {
			#postbox-container-1 {
				position: sticky;
				top: 44px;
				z-index: 20;
			}
			#postbox-container-1 #submitdiv {
				position: sticky;
				top: 44px;
				z-index: 20;
			}
		}

		/* 2. Compact ACF Field Styling (Home, About, Contact, etc.) */
		.acf-fields > .acf-field {
			padding: 10px 12px;
			border-top: 1px solid #e2e8f0;
		}
		.acf-fields > .acf-field:first-child {
			border-top: none;
		}
		.acf-field .acf-label {
			margin: 0 0 5px;
		}
		.acf-field .acf-label label {
			margin-bottom: 2px;
			font-size: 13px;
		}
		.acf-field .acf-label p.description {
			margin: 2px 0 0;
			font-size: 12px;
		}
		.acf-field textarea:not(.wp-editor-area) {
			min-height: 68px;
			height: 76px;
			resize: vertical;
		}

		/* 3. Floating Quick-Save Bar */
		#kh-floating-save-bar {
			position: fixed;
			right: 24px;
			bottom: 24px;
			z-index: 9999;
			display: flex;
			align-items: center;
			gap: 10px;
			padding: 8px 10px;
			background: rgba(15, 23, 42, 0.92);
			backdrop-filter: blur(6px);
			border: 1px solid rgba(148, 163, 184, 0.25);
			border-radius: 10px;
			box-shadow: 0 10px 28px rgba(15, 23, 42, 0.25);
			opacity: 0;
			transform: translateY(14px);
			pointer-events: none;
			transition: opacity 0.2s ease, transform 0.2s ease;
		}
		#kh-floating-save-bar.is-visible {
			opacity: 1;
			transform: translateY(0);
			pointer-events: auto;
		}
		#kh-floating-save-btn {
			background: #2271b1;
			color: #fff;
			border: 1px solid #135e96;
			border-radius: 6px;
			padding: 7px 16px;
			font-size: 13px;
			font-weight: 600;
			line-height: 1.4;
			cursor: pointer;
			transition: background 0.15s ease;
		}
		#kh-floating-save-btn:hover {
			background: #135e96;
		}
		#kh-floating-save-btn:disabled {
			opacity: 0.7;
			cursor: wait;
		}

		/* 4. Hide redundant 30-field vertical ACF itinerary group on Destination edit screen */
		body.post-type-destination #acf-group_19588a63064bd {
			display: none !important;
		}

		/* 5. Unified Destination 2-Column Workspace */
		.kh-ws {
			margin: -6px -12px -12px;
			font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
		}
		.kh-ws-tabs {
			display: flex;
			gap: 4px;
			padding: 10px 14px 0;
			background: #f8fafc;
			border-bottom: 1px solid #cbd5e1;
		}
		.kh-ws-tab {
			appearance: none;
			background: transparent;
			border: 1px solid transparent;
			border-bottom: none;
			border-radius: 6px 6px 0 0;
			padding: 9px 16px;
			font-size: 13px;
			font-weight: 600;
			color: #475569;
			cursor: pointer;
			margin-bottom: -1px;
			transition: background 0.15s ease, color 0.15s ease;
		}
		.kh-ws-tab:hover {
			color: #0f172a;
			background: #eef2f7;
		}
		.kh-ws-tab.is-active {
			background: #fff;
			color: #0f172a;
			border-color: #cbd5e1;
			border-bottom: 1px solid #fff;
		}
		.kh-ws-panel {
			display: none;
			padding: 14px;
			background: #fff;
		}
		.kh-ws-panel.is-active {
			display: block;
		}
		.kh-ws-toolbar {
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			padding: 10px 12px;
			margin-bottom: 12px;
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 6px;
		}
		.kh-ws-toolbar-left {
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			gap: 10px;
		}
		#khGeoStatus {
			font-size: 12px;
			color: #1d4ed8;
			font-weight: 500;
		}

		/* Day Cards */
		.kh-days-list {
			display: flex;
			flex-direction: column;
			gap: 10px;
		}
		.kh-day-card {
			border: 1px solid #cbd5e1;
			border-radius: 6px;
			background: #fff;
			overflow: hidden;
		}
		.kh-day-card.is-hidden-day {
			display: none;
		}
		.kh-day-header {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			padding: 8px 12px;
			background: #f8fafc;
			border-bottom: 1px solid #e2e8f0;
			cursor: pointer;
			user-select: none;
		}
		.kh-day-card.is-collapsed .kh-day-header {
			border-bottom: none;
		}
		.kh-day-header-left {
			display: flex;
			align-items: center;
			gap: 8px;
			min-width: 0;
			flex: 1;
		}
		.kh-day-badge {
			display: inline-block;
			background: #0f172a;
			color: #fff;
			font-size: 11px;
			font-weight: 700;
			padding: 2px 7px;
			border-radius: 4px;
			letter-spacing: 0.03em;
			flex-shrink: 0;
		}
		.kh-day-dash {
			color: #94a3b8;
			flex-shrink: 0;
		}
		.kh-day-preview {
			font-size: 13px;
			font-weight: 600;
			color: #1e293b;
			white-space: nowrap;
			overflow: hidden;
			text-overflow: ellipsis;
		}
		.kh-day-preview.is-empty {
			color: #94a3b8;
			font-weight: 400;
			font-style: italic;
		}
		.kh-day-chevron {
			font-size: 16px;
			color: #64748b;
			transition: transform 0.15s ease;
			flex-shrink: 0;
		}
		.kh-day-card.is-collapsed .kh-day-chevron {
			transform: rotate(-90deg);
		}
		.kh-day-body {
			padding: 12px;
		}
		.kh-day-card.is-collapsed .kh-day-body {
			display: none;
		}
		.kh-day-grid {
			display: grid;
			grid-template-columns: 1.35fr 1fr;
			gap: 16px;
			align-items: start;
		}
		@media (max-width: 782px) {
			.kh-day-grid {
				grid-template-columns: 1fr;
			}
		}
		.kh-col-label {
			display: block;
			font-size: 11px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.04em;
			color: #64748b;
			margin: 0 0 8px;
			padding-bottom: 4px;
			border-bottom: 1px solid #f1f5f9;
		}
		.kh-field-group {
			margin-bottom: 10px;
		}
		.kh-field-group:last-child {
			margin-bottom: 0;
		}
		.kh-field-group > label {
			display: block;
			font-size: 12px;
			font-weight: 600;
			color: #334155;
			margin-bottom: 4px;
		}
		.kh-field-group textarea {
			resize: vertical;
			min-height: 68px;
		}
		.kh-place-row {
			display: flex;
			gap: 6px;
			align-items: center;
		}
		.kh-place-row input {
			flex: 1;
			min-width: 0;
		}
		.kh-coords-grid {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 8px;
		}
		.kh-add-day-wrap {
			margin-top: 12px;
			text-align: center;
		}
		#khAddDayBtn {
			padding: 6px 18px;
			font-weight: 600;
		}

		/* Flight Tab Grid */
		.kh-flight-box {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 6px;
			padding: 14px 16px;
		}
		.kh-flight-toggle {
			margin: 0 0 14px;
			padding-bottom: 12px;
			border-bottom: 1px solid #e2e8f0;
		}
		.kh-flight-grid {
			display: grid;
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: 14px 16px;
		}
		@media (max-width: 782px) {
			.kh-flight-grid {
				grid-template-columns: 1fr;
			}
		}
	</style>
	<?php
}
add_action( 'admin_head', 'kh_admin_ux_head_styles' );

/* ============================================================================
 * 2. FLOATING QUICK-SAVE BAR (CLASSIC EDITOR + BLOCK EDITOR)
 * ============================================================================ */

/**
 * Global Admin UX Footer: Floating Quick-Save Bar on Classic Editor CPTs and Block Editor Pages.
 */
function kh_admin_ux_footer_bar() {
	if ( ! kh_is_post_edit_screen() ) {
		return;
	}
	?>
	<div id="kh-floating-save-bar" aria-hidden="true">
		<button type="button" id="kh-floating-save-btn">Update / Save Changes</button>
	</div>
	<script>
	(function() {
		const bar = document.getElementById('kh-floating-save-bar');
		const btn = document.getElementById('kh-floating-save-btn');
		if (!bar || !btn) {
			return;
		}

		const classicPublishBtn = document.getElementById('publish');
		const isBlockEditor = !classicPublishBtn && (
			document.body.classList.contains('block-editor-page') ||
			Boolean(document.getElementById('editor'))
		);

		if (!classicPublishBtn && !isBlockEditor) {
			bar.remove();
			return;
		}

		let scrollContainer = null;

		function getScrollOffset() {
			const winY = window.scrollY || document.documentElement.scrollTop || 0;
			const boxY = scrollContainer ? scrollContainer.scrollTop : 0;
			return Math.max(winY, boxY);
		}

		function syncVisibility() {
			const threshold = isBlockEditor ? 280 : 320;
			const show = getScrollOffset() > threshold;
			bar.classList.toggle('is-visible', show);
			bar.setAttribute('aria-hidden', show ? 'false' : 'true');
		}

		window.addEventListener('scroll', syncVisibility, { passive: true });

		if (isBlockEditor) {
			function attachGutenbergScroller() {
				const el = document.querySelector('.interface-interface-skeleton__content, .edit-post-layout__content');
				if (el && el !== scrollContainer) {
					scrollContainer = el;
					scrollContainer.addEventListener('scroll', syncVisibility, { passive: true });
					syncVisibility();
					return true;
				}
				return false;
			}

			if (!attachGutenbergScroller()) {
				let tries = 0;
				const poll = setInterval(function() {
					tries++;
					if (attachGutenbergScroller() || tries > 30) {
						clearInterval(poll);
					}
				}, 250);
			}
		}

		syncVisibility();

		btn.addEventListener('click', function() {
			const originalLabel = btn.textContent;
			btn.disabled = true;
			btn.textContent = 'Saving...';

			if (classicPublishBtn) {
				classicPublishBtn.click();
				setTimeout(function() {
					if (document.body.contains(btn)) {
						btn.disabled = false;
						btn.textContent = originalLabel;
					}
				}, 6000);
				return;
			}

			// Block Editor (Gutenberg): prefer wp.data store dispatch, fall back to toolbar button click.
			const wpData = window.wp && window.wp.data;
			if (wpData && typeof wpData.dispatch === 'function' && wpData.dispatch('core/editor') && typeof wpData.dispatch('core/editor').savePost === 'function') {
				const editorDispatch = wpData.dispatch('core/editor');
				const editorSelect = typeof wpData.select === 'function' ? wpData.select('core/editor') : null;
				const result = editorDispatch.savePost();

				const finishSave = function() {
					if (!document.body.contains(btn)) return;
					btn.textContent = 'Saved \u2713';
					setTimeout(function() {
						if (document.body.contains(btn)) {
							btn.disabled = false;
							btn.textContent = originalLabel;
						}
					}, 1600);
				};

				if (result && typeof result.then === 'function') {
					result.then(finishSave, function() {
						btn.disabled = false;
						btn.textContent = originalLabel;
					});
				} else if (editorSelect && typeof wpData.subscribe === 'function') {
					let sawSaving = false;
					const unsubscribe = wpData.subscribe(function() {
						const saving = Boolean(editorSelect.isSavingPost && editorSelect.isSavingPost());
						if (saving) {
							sawSaving = true;
						} else if (sawSaving) {
							unsubscribe();
							finishSave();
						}
					});
					setTimeout(function() {
						unsubscribe();
						if (document.body.contains(btn) && btn.disabled) {
							btn.disabled = false;
							btn.textContent = originalLabel;
						}
					}, 6000);
				} else {
					setTimeout(finishSave, 1200);
				}
				return;
			}

			const gutenbergBtn = document.querySelector('.editor-post-publish-button__button, .editor-post-publish-button');
			if (gutenbergBtn) {
				gutenbergBtn.click();
			}
			setTimeout(function() {
				if (document.body.contains(btn)) {
					btn.disabled = false;
					btn.textContent = originalLabel;
				}
			}, 3000);
		});
	})();
	</script>
	<?php
}
add_action( 'admin_footer', 'kh_admin_ux_footer_bar' );

/* ============================================================================
 * 3. UNIFIED DESTINATION ITINERARY, ROUTE MAP & FLIGHT WORKSPACE
 * ============================================================================ */

/**
 * Register Unified "Daily Itinerary, Route Map & Flight" Meta Box on `destination`.
 */
function kh_register_destination_workspace_metabox() {
	add_meta_box(
		'kh_destination_route_map',
		'Daily Itinerary, Route Map & Flight',
		'kh_render_route_map_metabox',
		'destination',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'kh_register_destination_workspace_metabox' );

/**
 * Render Unified 2-Column "Daily Itinerary, Route Map & Flight" Workspace.
 *
 * @param WP_Post $post Current destination post object.
 */
function kh_render_route_map_metabox( $post ) {
	wp_nonce_field( 'kh_save_route_map_nonce', 'kh_route_map_nonce' );

	$saved = get_post_meta( $post->ID, '_kh_route_days', true );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	$flight = get_post_meta( $post->ID, '_kh_route_flight', true );
	if ( ! is_array( $flight ) ) {
		$flight = array();
	}
	$show_flight       = isset( $flight['show_flight'] ) ? (string) $flight['show_flight'] : '0';
	$outbound_transit  = isset( $flight['outbound_transit'] ) ? $flight['outbound_transit'] : 'direct';
	$arrival_airport   = isset( $flight['arrival_airport'] ) ? $flight['arrival_airport'] : 'auto';
	$departure_airport = isset( $flight['departure_airport'] ) ? $flight['departure_airport'] : 'same';
	$return_transit    = isset( $flight['return_transit'] ) ? $flight['return_transit'] : 'same';

	$transit_hubs = array(
		'direct' => 'Direct Flight (No Transit)',
		'BKK'    => 'Bangkok (BKK)',
		'HKG'    => 'Hong Kong (HKG)',
		'KUL'    => 'Kuala Lumpur (KUL)',
		'SIN'    => 'Singapore (SIN)',
		'ICN'    => 'Seoul Incheon (ICN)',
		'DEL'    => 'New Delhi (DEL)',
		'CAN'    => 'Guangzhou (CAN)',
		'TFU'    => 'Chengdu (TFU)',
	);

	$japan_airports = array(
		'NRT' => 'Tokyo Narita (NRT)',
		'HND' => 'Tokyo Haneda (HND)',
		'KIX' => 'Osaka Kansai (KIX)',
		'FUK' => 'Fukuoka (FUK)',
		'NGO' => 'Nagoya Chubu (NGO)',
		'CTS' => 'Sapporo New Chitose (CTS)',
	);

	$transports = array(
		''           => 'Auto-Detect from Itinerary',
		'shinkansen' => 'Shinkansen (Bullet Train)',
		'train'      => 'Local Train',
		'bus'        => 'Private Coach',
		'flight'     => 'Flight',
		'ferry'      => 'Ferry',
		'walk'       => 'Walking Tour',
	);

	// Preload all 15 days from existing ACF meta keys + route days meta.
	$days_data          = array();
	$highest_filled_day = 0;

	for ( $i = 1; $i <= 15; $i++ ) {
		$day_title    = (string) get_post_meta( $post->ID, 'day_' . $i . '_title', true );
		$day_activity = (string) get_post_meta( $post->ID, 'day_' . $i . '_activity', true );
		$row          = isset( $saved[ $i ] ) && is_array( $saved[ $i ] ) ? $saved[ $i ] : array();
		$place        = isset( $row['place'] ) ? (string) $row['place'] : '';
		$mode         = isset( $row['transport'] ) ? (string) $row['transport'] : '';
		$lat          = isset( $row['lat'] ) ? (string) $row['lat'] : '';
		$lng          = isset( $row['lng'] ) ? (string) $row['lng'] : '';

		if (
			trim( $day_title ) !== '' ||
			trim( $day_activity ) !== '' ||
			trim( $place ) !== '' ||
			trim( $mode ) !== '' ||
			trim( $lat ) !== '' ||
			trim( $lng ) !== ''
		) {
			$highest_filled_day = $i;
		}

		$days_data[ $i ] = array(
			'title'     => $day_title,
			'activity'  => $day_activity,
			'place'     => $place,
			'transport' => $mode,
			'lat'       => $lat,
			'lng'       => $lng,
		);
	}

	$visible_count = max( 3, $highest_filled_day );
	?>
	<div class="kh-ws" id="khDestinationWorkspace" data-visible-count="<?php echo (int) $visible_count; ?>">
		<!-- Tabs -->
		<div class="kh-ws-tabs" role="tablist">
			<button type="button" class="kh-ws-tab is-active" data-tab="itinerary" role="tab" aria-selected="true">
				Day-by-Day Itinerary &amp; Route Map
			</button>
			<button type="button" class="kh-ws-tab" data-tab="flight" role="tab" aria-selected="false">
				Nepal &#8644; Japan Flight &amp; Transit
			</button>
		</div>

		<!-- Tab 1: Day-by-Day Itinerary & Route Map -->
		<div class="kh-ws-panel is-active" data-panel="itinerary">
			<div class="kh-ws-toolbar">
				<div class="kh-ws-toolbar-left">
					<button type="button" id="khAutoGeocodeAll" class="button button-primary">
						Auto-Find All Missing Coords (Free)
					</button>
					<span id="khGeoStatus"></span>
				</div>
				<div>
					<button type="button" id="khToggleAllDays" class="button" data-state="expanded">
						Collapse All
					</button>
				</div>
			</div>

			<div class="kh-days-list" id="khDaysList">
				<?php for ( $i = 1; $i <= 15; $i++ ) :
					$d         = $days_data[ $i ];
					$is_hidden = $i > $visible_count;
					$day_label = 'Day ' . str_pad( (string) $i, 2, '0', STR_PAD_LEFT );
					$has_title = trim( $d['title'] ) !== '';
				?>
				<div class="kh-day-card kh-geo-row<?php echo $is_hidden ? ' is-hidden-day' : ''; ?>" data-day="<?php echo (int) $i; ?>">
					<div class="kh-day-header" role="button" tabindex="0" aria-expanded="true">
						<div class="kh-day-header-left">
							<span class="kh-day-badge"><?php echo esc_html( $day_label ); ?></span>
							<span class="kh-day-dash">&mdash;</span>
							<span class="kh-day-preview<?php echo $has_title ? '' : ' is-empty'; ?>">
								<?php echo $has_title ? esc_html( $d['title'] ) : 'Untitled Day'; ?>
							</span>
						</div>
						<span class="kh-day-chevron" aria-hidden="true">&#9662;</span>
					</div>

					<div class="kh-day-body">
						<div class="kh-day-grid">
							<!-- Left Column: Itinerary -->
							<div>
								<span class="kh-col-label">Itinerary</span>
								<div class="kh-field-group">
									<label for="kh_day_title_<?php echo (int) $i; ?>">Day Title</label>
									<input
										type="text"
										id="kh_day_title_<?php echo (int) $i; ?>"
										class="widefat kh-day-title-input"
										name="kh_itinerary_days[<?php echo (int) $i; ?>][title]"
										value="<?php echo esc_attr( $d['title'] ); ?>"
										placeholder="e.g. Arrival in Tokyo &amp; Shibuya Orientation"
									/>
								</div>
								<div class="kh-field-group">
									<label for="kh_day_activity_<?php echo (int) $i; ?>">Experience Details</label>
									<textarea
										id="kh_day_activity_<?php echo (int) $i; ?>"
										rows="3"
										class="widefat kh-day-activity-input"
										name="kh_itinerary_days[<?php echo (int) $i; ?>][activity]"
										placeholder="Describe key activities, cultural visits, meals, and highlights..."
									><?php echo esc_textarea( $d['activity'] ); ?></textarea>
								</div>
							</div>

							<!-- Right Column: Route Map & Transport -->
							<div>
								<span class="kh-col-label">Route Map &amp; Transport</span>
								<div class="kh-field-group">
									<label for="kh_route_place_<?php echo (int) $i; ?>">Place / City in Japan</label>
									<div class="kh-place-row">
										<input
											type="text"
											id="kh_route_place_<?php echo (int) $i; ?>"
											class="widefat kh-geo-place"
											name="kh_route_days[<?php echo (int) $i; ?>][place]"
											value="<?php echo esc_attr( $d['place'] ); ?>"
											placeholder="e.g. Kyoto Station / Mt. Fuji"
										/>
										<button type="button" class="button kh-geo-btn">Find Coords</button>
									</div>
								</div>
								<div class="kh-field-group">
									<label for="kh_route_transport_<?php echo (int) $i; ?>">Transport Mode</label>
									<select
										id="kh_route_transport_<?php echo (int) $i; ?>"
										class="widefat"
										name="kh_route_days[<?php echo (int) $i; ?>][transport]"
									>
										<?php foreach ( $transports as $val => $lbl ) : ?>
											<option value="<?php echo esc_attr( $val ); ?>" <?php selected( $d['transport'], $val ); ?>>
												<?php echo esc_html( $lbl ); ?>
											</option>
										<?php endforeach; ?>
									</select>
								</div>
								<div class="kh-coords-grid">
									<div class="kh-field-group">
										<label for="kh_route_lat_<?php echo (int) $i; ?>">Latitude</label>
										<input
											type="text"
											id="kh_route_lat_<?php echo (int) $i; ?>"
											class="widefat kh-geo-lat"
											name="kh_route_days[<?php echo (int) $i; ?>][lat]"
											value="<?php echo esc_attr( $d['lat'] ); ?>"
											placeholder="35.6762"
										/>
									</div>
									<div class="kh-field-group">
										<label for="kh_route_lng_<?php echo (int) $i; ?>">Longitude</label>
										<input
											type="text"
											id="kh_route_lng_<?php echo (int) $i; ?>"
											class="widefat kh-geo-lng"
											name="kh_route_days[<?php echo (int) $i; ?>][lng]"
											value="<?php echo esc_attr( $d['lng'] ); ?>"
											placeholder="139.6503"
										/>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<?php endfor; ?>
			</div>

			<?php if ( $visible_count < 15 ) : ?>
				<div class="kh-add-day-wrap" id="khAddDayWrap">
					<button type="button" id="khAddDayBtn" class="button button-secondary">
						+ Add Day <?php echo (int) ( $visible_count + 1 ); ?>
					</button>
				</div>
			<?php endif; ?>
		</div>

		<!-- Tab 2: Nepal ⇄ Japan Flight & Transit -->
		<div class="kh-ws-panel" data-panel="flight">
			<div class="kh-flight-box">
				<div class="kh-flight-toggle">
					<label style="font-weight:600;color:#1e293b;font-size:13px;">
						<input
							type="checkbox"
							name="kh_route_flight[show_flight]"
							value="1"
							<?php checked( $show_flight, '1' ); ?>
						/>
						Show Nepal &#8644; Japan Flight Route (KTM &#8644; Japan)
					</label>
				</div>

				<div class="kh-flight-grid">
					<div class="kh-field-group">
						<label for="kh_outbound_transit">Outbound Transit (KTM &rarr; Japan)</label>
						<select id="kh_outbound_transit" class="widefat" name="kh_route_flight[outbound_transit]">
							<?php foreach ( $transit_hubs as $code => $label ) : ?>
								<option value="<?php echo esc_attr( $code ); ?>" <?php selected( $outbound_transit, $code ); ?>>
									<?php echo esc_html( $label ); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>

					<div class="kh-field-group">
						<label for="kh_arrival_airport">Japan Arrival Airport</label>
						<select id="kh_arrival_airport" class="widefat" name="kh_route_flight[arrival_airport]">
							<option value="auto" <?php selected( $arrival_airport, 'auto' ); ?>>Auto (Nearest to Day 1 City)</option>
							<?php foreach ( $japan_airports as $code => $label ) : ?>
								<option value="<?php echo esc_attr( $code ); ?>" <?php selected( $arrival_airport, $code ); ?>>
									<?php echo esc_html( $label ); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>

					<div class="kh-field-group">
						<label for="kh_departure_airport">Japan Departure Airport</label>
						<select id="kh_departure_airport" class="widefat" name="kh_route_flight[departure_airport]">
							<option value="same" <?php selected( $departure_airport, 'same' ); ?>>Same as Arrival Airport</option>
							<?php foreach ( $japan_airports as $code => $label ) : ?>
								<option value="<?php echo esc_attr( $code ); ?>" <?php selected( $departure_airport, $code ); ?>>
									<?php echo esc_html( $label ); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>

					<div class="kh-field-group">
						<label for="kh_return_transit">Return Transit (Japan &rarr; KTM)</label>
						<select id="kh_return_transit" class="widefat" name="kh_route_flight[return_transit]">
							<option value="same" <?php selected( $return_transit, 'same' ); ?>>Same as Outbound Transit</option>
							<?php foreach ( $transit_hubs as $code => $label ) : ?>
								<option value="<?php echo esc_attr( $code ); ?>" <?php selected( $return_transit, $code ); ?>>
									<?php echo esc_html( $label ); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>
				</div>
			</div>
		</div>
	</div>

	<script>
	(function() {
		const ws = document.getElementById('khDestinationWorkspace');
		if (!ws) return;

		// 1. Disable legacy redundant ACF itinerary group inputs so they never overwrite our unified editor.
		function disableLegacyAcfItinerary() {
			const legacyGroup = document.getElementById('acf-group_19588a63064bd');
			if (!legacyGroup) return;
			legacyGroup.querySelectorAll('input, textarea, select').forEach(function(el) {
				el.disabled = true;
			});
		}
		disableLegacyAcfItinerary();
		document.addEventListener('DOMContentLoaded', disableLegacyAcfItinerary);
		if (window.acf && typeof window.acf.addAction === 'function') {
			window.acf.addAction('ready', disableLegacyAcfItinerary);
		}
		const postForm = document.getElementById('post');
		if (postForm) {
			postForm.addEventListener('submit', disableLegacyAcfItinerary);
		}

		// 2. Tab switching
		const tabs = ws.querySelectorAll('.kh-ws-tab');
		const panels = ws.querySelectorAll('.kh-ws-panel');
		tabs.forEach(function(tab) {
			tab.addEventListener('click', function() {
				const target = tab.getAttribute('data-tab');
				tabs.forEach(function(t) {
					const active = t === tab;
					t.classList.toggle('is-active', active);
					t.setAttribute('aria-selected', active ? 'true' : 'false');
				});
				panels.forEach(function(p) {
					p.classList.toggle('is-active', p.getAttribute('data-panel') === target);
				});
			});
		});

		// 3. Card collapse / expand + live title preview
		const cards = Array.from(ws.querySelectorAll('.kh-day-card'));
		cards.forEach(function(card) {
			const header = card.querySelector('.kh-day-header');
			const titleInput = card.querySelector('.kh-day-title-input');
			const preview = card.querySelector('.kh-day-preview');

			function toggleCard() {
				const collapsed = card.classList.toggle('is-collapsed');
				header.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
			}

			header.addEventListener('click', toggleCard);
			header.addEventListener('keydown', function(e) {
				if (e.key === 'Enter' || e.key === ' ') {
					e.preventDefault();
					toggleCard();
				}
			});

			if (titleInput && preview) {
				titleInput.addEventListener('input', function() {
					const val = titleInput.value.trim();
					if (val) {
						preview.textContent = val;
						preview.classList.remove('is-empty');
					} else {
						preview.textContent = 'Untitled Day';
						preview.classList.add('is-empty');
					}
				});
			}
		});

		// 4. Expand All / Collapse All toggle
		const toggleAllBtn = document.getElementById('khToggleAllDays');
		if (toggleAllBtn) {
			toggleAllBtn.addEventListener('click', function() {
				const isExpanded = toggleAllBtn.getAttribute('data-state') === 'expanded';
				const nextCollapse = isExpanded;
				cards.forEach(function(card) {
					if (card.classList.contains('is-hidden-day')) return;
					card.classList.toggle('is-collapsed', nextCollapse);
					const hdr = card.querySelector('.kh-day-header');
					if (hdr) hdr.setAttribute('aria-expanded', nextCollapse ? 'false' : 'true');
				});
				toggleAllBtn.setAttribute('data-state', nextCollapse ? 'collapsed' : 'expanded');
				toggleAllBtn.textContent = nextCollapse ? 'Expand All' : 'Collapse All';
			});
		}

		// 5. Progressive "+ Add Day X" button
		let visibleCount = parseInt(ws.getAttribute('data-visible-count') || '3', 10);
		const addDayBtn = document.getElementById('khAddDayBtn');
		const addDayWrap = document.getElementById('khAddDayWrap');
		if (addDayBtn) {
			addDayBtn.addEventListener('click', function() {
				if (visibleCount >= 15) return;
				visibleCount++;
				const nextCard = ws.querySelector('.kh-day-card[data-day="' + visibleCount + '"]');
				if (nextCard) {
					nextCard.classList.remove('is-hidden-day', 'is-collapsed');
					const hdr = nextCard.querySelector('.kh-day-header');
					if (hdr) hdr.setAttribute('aria-expanded', 'true');
					const input = nextCard.querySelector('.kh-day-title-input');
					if (input) input.focus();
				}
				if (visibleCount >= 15 && addDayWrap) {
					addDayWrap.style.display = 'none';
				} else {
					addDayBtn.textContent = '+ Add Day ' + (visibleCount + 1);
				}
			});
		}

		// 6. Free OpenStreetMap Nominatim Coordinate Lookup
		const statusEl = document.getElementById('khGeoStatus');
		async function lookupRow(row) {
			const placeInput = row.querySelector('.kh-geo-place');
			const place = placeInput ? placeInput.value.trim() : '';
			if (!place) return false;
			const btn = row.querySelector('.kh-geo-btn');
			const oldTxt = btn.textContent;
			btn.disabled = true;
			btn.textContent = '...';
			try {
				const url = 'https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=jp&q=' + encodeURIComponent(place + ', Japan');
				const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
				const data = await res.json();
				if (data && data.length > 0) {
					row.querySelector('.kh-geo-lat').value = parseFloat(data[0].lat).toFixed(5);
					row.querySelector('.kh-geo-lng').value = parseFloat(data[0].lon).toFixed(5);
					btn.textContent = 'Found \u2713';
					setTimeout(function() { btn.textContent = oldTxt; btn.disabled = false; }, 1200);
					return true;
				} else {
					btn.textContent = 'Not found';
					setTimeout(function() { btn.textContent = oldTxt; btn.disabled = false; }, 1500);
					return false;
				}
			} catch (e) {
				btn.textContent = 'Error';
				setTimeout(function() { btn.textContent = oldTxt; btn.disabled = false; }, 1500);
				return false;
			}
		}

		ws.querySelectorAll('.kh-geo-btn').forEach(function(btn) {
			btn.addEventListener('click', function() {
				lookupRow(btn.closest('.kh-geo-row'));
			});
		});

		const allBtn = document.getElementById('khAutoGeocodeAll');
		if (allBtn) {
			allBtn.addEventListener('click', async function() {
				const rows = Array.from(ws.querySelectorAll('.kh-geo-row')).filter(function(r) {
					return r.querySelector('.kh-geo-place').value.trim() && (
						!r.querySelector('.kh-geo-lat').value.trim() ||
						!r.querySelector('.kh-geo-lng').value.trim()
					);
				});
				if (!rows.length) {
					statusEl.textContent = 'All filled places already have coordinates.';
					return;
				}
				allBtn.disabled = true;
				let ok = 0;
				for (let i = 0; i < rows.length; i++) {
					statusEl.textContent = 'Looking up (' + (i + 1) + '/' + rows.length + ')...';
					if (await lookupRow(rows[i])) ok++;
					await new Promise(function(r) { setTimeout(r, 1100); });
				}
				statusEl.textContent = ok + ' / ' + rows.length + ' coordinates found. Click Update to save.';
				allBtn.disabled = false;
			});
		}
	})();
	</script>
	<?php
}

/**
 * Save Unified Destination Itinerary, Route Days & Flight Settings.
 * Priority 25 ensures this runs AFTER ACF's save_post (priority 10).
 *
 * @param int $post_id Post ID being saved.
 */
function kh_save_destination_workspace_meta( $post_id ) {
	if (
		! isset( $_POST['kh_route_map_nonce'] ) ||
		! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['kh_route_map_nonce'] ) ), 'kh_save_route_map_nonce' )
	) {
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

	// 1. Save Day 1–15 Itinerary Titles & Activities (exact ACF meta keys).
	if ( isset( $_POST['kh_itinerary_days'] ) && is_array( $_POST['kh_itinerary_days'] ) ) {
		for ( $i = 1; $i <= 15; $i++ ) {
			if ( ! isset( $_POST['kh_itinerary_days'][ $i ] ) || ! is_array( $_POST['kh_itinerary_days'][ $i ] ) ) {
				continue;
			}
			$day_row  = $_POST['kh_itinerary_days'][ $i ];
			$title    = isset( $day_row['title'] ) ? sanitize_text_field( wp_unslash( $day_row['title'] ) ) : '';
			$activity = isset( $day_row['activity'] ) ? wp_kses_post( wp_unslash( $day_row['activity'] ) ) : '';

			update_post_meta( $post_id, 'day_' . $i . '_title', $title );
			update_post_meta( $post_id, 'day_' . $i . '_activity', $activity );
		}
	}

	// 2. Save Route Days (_kh_route_days) & bust cached geometry.
	$clean = array();
	if ( isset( $_POST['kh_route_days'] ) && is_array( $_POST['kh_route_days'] ) ) {
		foreach ( $_POST['kh_route_days'] as $day_num => $row ) {
			$d = absint( $day_num );
			if ( $d < 1 || $d > 15 || ! is_array( $row ) ) {
				continue;
			}
			$place = isset( $row['place'] ) ? sanitize_text_field( wp_unslash( $row['place'] ) ) : '';
			$mode  = isset( $row['transport'] ) ? sanitize_text_field( wp_unslash( $row['transport'] ) ) : '';
			$lat   = isset( $row['lat'] ) ? sanitize_text_field( wp_unslash( $row['lat'] ) ) : '';
			$lng   = isset( $row['lng'] ) ? sanitize_text_field( wp_unslash( $row['lng'] ) ) : '';

			if ( $place !== '' || $mode !== '' || $lat !== '' || $lng !== '' ) {
				$clean[ $d ] = array(
					'place'     => $place,
					'transport' => $mode,
					'lat'       => is_numeric( $lat ) ? (string) round( (float) $lat, 5 ) : '',
					'lng'       => is_numeric( $lng ) ? (string) round( (float) $lng, 5 ) : '',
				);
			}
		}
	}
	update_post_meta( $post_id, '_kh_route_days', $clean );
	delete_post_meta( $post_id, '_kh_route_geometry_cache' );

	// 3. Save International Flight & Transit Settings (_kh_route_flight).
	$allowed_transits = array( 'direct', 'BKK', 'HKG', 'KUL', 'SIN', 'ICN', 'DEL', 'CAN', 'TFU' );
	$allowed_airports = array( 'NRT', 'HND', 'KIX', 'FUK', 'NGO', 'CTS' );
	$flight_raw       = ( isset( $_POST['kh_route_flight'] ) && is_array( $_POST['kh_route_flight'] ) ) ? $_POST['kh_route_flight'] : array();

	$outbound_transit  = isset( $flight_raw['outbound_transit'] ) ? sanitize_text_field( wp_unslash( $flight_raw['outbound_transit'] ) ) : 'direct';
	$arrival_airport   = isset( $flight_raw['arrival_airport'] ) ? sanitize_text_field( wp_unslash( $flight_raw['arrival_airport'] ) ) : 'auto';
	$departure_airport = isset( $flight_raw['departure_airport'] ) ? sanitize_text_field( wp_unslash( $flight_raw['departure_airport'] ) ) : 'same';
	$return_transit    = isset( $flight_raw['return_transit'] ) ? sanitize_text_field( wp_unslash( $flight_raw['return_transit'] ) ) : 'same';

	$flight_clean = array(
		'show_flight'       => ! empty( $flight_raw['show_flight'] ) ? '1' : '0',
		'outbound_transit'  => in_array( $outbound_transit, $allowed_transits, true ) ? $outbound_transit : 'direct',
		'arrival_airport'   => ( $arrival_airport === 'auto' || in_array( $arrival_airport, $allowed_airports, true ) ) ? $arrival_airport : 'auto',
		'departure_airport' => ( $departure_airport === 'same' || in_array( $departure_airport, $allowed_airports, true ) ) ? $departure_airport : 'same',
		'return_transit'    => ( $return_transit === 'same' || in_array( $return_transit, $allowed_transits, true ) ) ? $return_transit : 'same',
	);
	update_post_meta( $post_id, '_kh_route_flight', $flight_clean );
}
add_action( 'save_post_destination', 'kh_save_destination_workspace_meta', 25 );
