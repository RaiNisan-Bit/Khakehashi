<?php
/**
 * Education Consultancy — Ultra-Fast Zero-Bar EN ↔ 日本語 Translator
 * with Visual Click-to-Edit Inline Mode for Logged-In Editors.
 *
 * Architecture:
 * 1. Full-page Auto-Translation via parallel PHP `curl_multi` (1-to-1 accurate, ~0.6s per batch,
 *    permanently cached in WP DB, zero Google iframe/top bar).
 * 2. Visual Click-to-Edit Mode (TranslatePress-style) for logged-in admins/editors:
 *    click ANY text on the live page in 日本語 mode to edit & save its custom Japanese translation
 *    with zero copy-pasting!
 * 3. Clean 3-mode switch in WP Admin → Edu Translator (Hybrid / Auto Only / Custom Only).
 *
 * @package Khakehashi
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ============================================================================
 * 1. SETTINGS DEFAULTS, GETTER & SANITIZER (EN ↔ JA ONLY)
 * ============================================================================ */

function kh_get_edu_translator_defaults() {
	return array(
		'enabled'          => '1',
		'enable_education' => '1',
		'enable_travel'    => '1',
		'enable_maingate'  => '0',
		'mode'             => 'hybrid', // 'hybrid' | 'auto' | 'custom'
		'phrases' => array(
			array( 'en' => 'Home', 'ja' => 'ホーム' ),
			array( 'en' => 'Study in Japan', 'ja' => '日本留学' ),
			array( 'en' => 'Work in Japan', 'ja' => '日本で働く' ),
			array( 'en' => 'Services', 'ja' => 'サービス' ),
			array( 'en' => 'Our Services', 'ja' => '私たちのサービス' ),
			array( 'en' => 'Stories', 'ja' => '留学生の声' ),
			array( 'en' => 'Student Stories', 'ja' => '留学生の声' ),
			array( 'en' => 'About', 'ja' => '会社概要' ),
			array( 'en' => 'Contact', 'ja' => 'お問い合わせ' ),
			array( 'en' => 'Apply Now', 'ja' => '今すぐ申し込む' ),
			array( 'en' => 'Book Free Demo Class', 'ja' => '無料体験レッスンを予約' ),
			array( 'en' => 'Get Free Counseling', 'ja' => '無料カウンセリングを受ける' ),
			array( 'en' => 'Japanese Language Classes in Kathmandu', 'ja' => 'カトマンズの日本語クラス' ),
			array( 'en' => 'Upcoming Japan Intakes', 'ja' => '日本の入学時期' ),
			array( 'en' => 'All Intakes', 'ja' => 'すべての入学時期' ),
			array( 'en' => 'Open Now', 'ja' => '受付中' ),
			array( 'en' => 'Upcoming', 'ja' => '次回募集' ),
			array( 'en' => 'Study Destinations', 'ja' => '留学先の都市' ),
			array( 'en' => 'Study in Japan vs Work in Japan', 'ja' => '日本留学 vs 日本就労の比較' ),
			array( 'en' => 'Essential Document Checklist', 'ja' => '必要書類チェックリスト' ),
			array( 'en' => 'Frequently Asked Questions', 'ja' => 'よくある質問' ),
			array( 'en' => 'Educational Tours', 'ja' => '教育ツアー' ),
			array( 'en' => 'Programmes', 'ja' => 'プログラム' ),
			array( 'en' => 'Destinations', 'ja' => '目的地' ),
			array( 'en' => 'Plan Your Tour', 'ja' => 'ツアーを計画' ),
			array( 'en' => 'Safety & Info', 'ja' => '安全と情報' ),
			array( 'en' => 'Resources', 'ja' => 'リソース' ),
			array( 'en' => 'Contact Us', 'ja' => 'お問い合わせ' ),
			array( 'en' => 'Request a Proposal', 'ja' => '見積もりを依頼' ),
			array( 'en' => 'Explore Programmes', 'ja' => 'プログラムを見る' ),
			array( 'en' => 'From Neon Streets to Ancient Shrines', 'ja' => 'ネオン輝く街から古社寺まで' ),
		),
	);
}

function kh_get_edu_translator_settings() {
	$defaults = kh_get_edu_translator_defaults();
	$saved    = get_option( 'kh_edu_translator_settings', array() );
	if ( ! is_array( $saved ) ) {
		return $defaults;
	}

	$mode = isset( $saved['mode'] ) ? (string) $saved['mode'] : 'hybrid';
	if ( ! in_array( $mode, array( 'hybrid', 'auto', 'custom' ), true ) ) {
		$mode = 'hybrid';
	}

	return array(
		'enabled'          => isset( $saved['enabled'] ) ? (string) $saved['enabled'] : $defaults['enabled'],
		'enable_education' => isset( $saved['enable_education'] ) ? (string) $saved['enable_education'] : $defaults['enable_education'],
		'enable_travel'    => isset( $saved['enable_travel'] ) ? (string) $saved['enable_travel'] : $defaults['enable_travel'],
		'enable_maingate'  => isset( $saved['enable_maingate'] ) ? (string) $saved['enable_maingate'] : $defaults['enable_maingate'],
		'mode'             => $mode,
		'phrases'          => ( ! empty( $saved['phrases'] ) && is_array( $saved['phrases'] ) ) ? $saved['phrases'] : $defaults['phrases'],
	);
}

function kh_is_translator_active_for_current_site() {
	$s = kh_get_edu_translator_settings();
	if ( '1' !== $s['enabled'] ) {
		return false;
	}
	if ( is_front_page() ) {
		return '1' === $s['enable_maingate'];
	}
	if ( function_exists( 'kh_is_travel_template' ) && kh_is_travel_template() ) {
		return '1' === $s['enable_travel'];
	}
	return '1' === $s['enable_education'];
}

function kh_sanitize_edu_translator_settings( $input ) {
	$defaults = kh_get_edu_translator_defaults();
	if ( ! is_array( $input ) ) {
		return $defaults;
	}
	$mode = isset( $input['mode'] ) ? sanitize_key( wp_unslash( $input['mode'] ) ) : 'hybrid';
	if ( ! in_array( $mode, array( 'hybrid', 'auto', 'custom' ), true ) ) {
		$mode = 'hybrid';
	}

	$clean = array(
		'enabled'          => ! empty( $input['enabled'] ) ? '1' : '0',
		'enable_education' => ! empty( $input['enable_education'] ) ? '1' : '0',
		'enable_travel'    => ! empty( $input['enable_travel'] ) ? '1' : '0',
		'enable_maingate'  => ! empty( $input['enable_maingate'] ) ? '1' : '0',
		'mode'             => $mode,
		'phrases'          => array(),
	);
	if ( isset( $input['phrases_json'] ) && is_string( $input['phrases_json'] ) ) {
		$decoded = json_decode( wp_unslash( $input['phrases_json'] ), true );
		if ( is_array( $decoded ) ) {
			foreach ( $decoded as $row ) {
				if ( ! is_array( $row ) ) {
					continue;
				}
				$en = isset( $row['en'] ) ? trim( sanitize_textarea_field( $row['en'] ) ) : '';
				if ( '' === $en ) {
					continue;
				}
				$clean['phrases'][] = array(
					'en' => $en,
					'ja' => isset( $row['ja'] ) ? trim( sanitize_textarea_field( $row['ja'] ) ) : '',
				);
			}
		}
	}
	if ( empty( $clean['phrases'] ) ) {
		$clean['phrases'] = $defaults['phrases'];
	}
	return $clean;
}

/* ============================================================================
 * 2. PARALLEL `curl_multi` AUTO-TRANSLATION ENGINE (FAST, 1-TO-1, CACHED)
 * ============================================================================ */

function kh_tr_is_local_host() {
	$host = isset( $_SERVER['HTTP_HOST'] ) ? strtolower( (string) $_SERVER['HTTP_HOST'] ) : '';
	return ( false !== strpos( $host, 'localhost' ) || false !== strpos( $host, '127.0.0.1' ) || false !== strpos( $host, '.local' ) );
}

function kh_tr_parse_gtx_json( $raw_body ) {
	if ( ! is_string( $raw_body ) || '' === $raw_body ) {
		return '';
	}
	$body = json_decode( $raw_body, true );
	if ( ! is_array( $body ) || ! isset( $body[0] ) || ! is_array( $body[0] ) ) {
		return '';
	}
	$out = '';
	foreach ( $body[0] as $seg ) {
		if ( is_array( $seg ) && isset( $seg[0] ) ) {
			$out .= (string) $seg[0];
		}
	}
	$out = preg_replace( '/<\/?g[^>]*>/iu', '', $out );
	return trim( (string) $out );
}

function kh_tr_call_gtx_single( $text ) {
	$url       = 'https://translate.googleapis.com/translate_a/single?client=gtx&sl=en&tl=ja&dt=t';
	$sslverify = ! kh_tr_is_local_host();

	if ( function_exists( 'curl_init' ) && ! get_transient( 'kh_tr_gtx_cooldown' ) ) {
		$ch = curl_init( $url );
		curl_setopt_array(
			$ch,
			array(
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_POST           => true,
				CURLOPT_POSTFIELDS     => 'q=' . rawurlencode( $text ),
				CURLOPT_SSL_VERIFYPEER => $sslverify,
				CURLOPT_SSL_VERIFYHOST => $sslverify ? 2 : 0,
				CURLOPT_TIMEOUT        => 6,
				CURLOPT_CONNECTTIMEOUT => 3,
				CURLOPT_USERAGENT      => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
			)
		);
		$res  = curl_exec( $ch );
		$code = (int) curl_getinfo( $ch, CURLINFO_HTTP_CODE );
		curl_close( $ch );
		if ( 429 === $code || 302 === $code ) {
			set_transient( 'kh_tr_gtx_cooldown', 1, 120 );
		} elseif ( 200 === $code && is_string( $res ) ) {
			$ja = kh_tr_parse_gtx_json( $res );
			if ( '' !== $ja ) {
				return $ja;
			}
		}
	}

	// Fallback: MyMemory API for single strings <= 450 chars.
	if ( strlen( $text ) <= 450 && ! get_transient( 'kh_tr_mm_cooldown' ) ) {
		$mm_url = add_query_arg( array( 'q' => $text, 'langpair' => 'en|ja' ), 'https://api.mymemory.translated.net/get' );
		$mm_res = wp_remote_get( $mm_url, array( 'timeout' => 5, 'sslverify' => $sslverify ) );
		if ( ! is_wp_error( $mm_res ) ) {
			$mm_code = (int) wp_remote_retrieve_response_code( $mm_res );
			if ( 429 === $mm_code ) {
				set_transient( 'kh_tr_mm_cooldown', 1, 300 );
			} elseif ( 200 === $mm_code ) {
				$mm_json = json_decode( wp_remote_retrieve_body( $mm_res ), true );
				$mm_txt  = isset( $mm_json['responseData']['translatedText'] ) ? trim( (string) $mm_json['responseData']['translatedText'] ) : '';
				if ( '' !== $mm_txt && false === stripos( $mm_txt, 'MYMEMORY WARNING' ) ) {
					return $mm_txt;
				}
			}
		}
	}

	return '';
}

function kh_tr_translate_batch_parallel( $strings ) {
	$url       = 'https://translate.googleapis.com/translate_a/single?client=gtx&sl=en&tl=ja&dt=t';
	$sslverify = ! kh_tr_is_local_host();
	$out       = array();

	if ( empty( $strings ) ) {
		return $out;
	}

	// 1. Fast 1-HTTP-call newline batching (avoids 20+ concurrent requests getting throttled by Google!).
	$single_line = array();
	$multi_line  = array();
	foreach ( $strings as $s ) {
		if ( false === strpos( $s, "\n" ) && false === strpos( $s, "\r" ) ) {
			$single_line[] = $s;
		} else {
			$multi_line[] = $s;
		}
	}

	if ( ! empty( $single_line ) ) {
		$combined_out = kh_tr_call_gtx_single( implode( "\n", $single_line ) );
		if ( '' !== $combined_out ) {
			$lines = preg_split( '/\r\n|\r|\n/u', $combined_out );
			if ( is_array( $lines ) && count( $lines ) === count( $single_line ) ) {
				foreach ( $single_line as $idx => $orig ) {
					$ja = trim( (string) $lines[ $idx ] );
					if ( '' !== $ja ) {
						$out[ $orig ] = $ja;
					}
				}
			}
		}
	}

	// 2. Any remaining untranslated strings run in small polite chunks of 5 via curl_multi.
	$remaining = array();
	foreach ( $strings as $s ) {
		if ( ! isset( $out[ $s ] ) ) {
			$remaining[] = $s;
		}
	}

	if ( ! empty( $remaining ) && ! get_transient( 'kh_tr_gtx_cooldown' ) && function_exists( 'curl_multi_init' ) && function_exists( 'curl_init' ) ) {
		foreach ( array_chunk( $remaining, 5 ) as $chunk ) {
			$mh      = curl_multi_init();
			$handles = array();
			foreach ( $chunk as $idx => $txt ) {
				$ch = curl_init( $url );
				curl_setopt_array(
					$ch,
					array(
						CURLOPT_RETURNTRANSFER => true,
						CURLOPT_POST           => true,
						CURLOPT_POSTFIELDS     => 'q=' . rawurlencode( $txt ),
						CURLOPT_SSL_VERIFYPEER => $sslverify,
						CURLOPT_SSL_VERIFYHOST => $sslverify ? 2 : 0,
						CURLOPT_TIMEOUT        => 10,
						CURLOPT_CONNECTTIMEOUT => 6,
						CURLOPT_USERAGENT      => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
					)
				);
				curl_multi_add_handle( $mh, $ch );
				$handles[ $idx ] = array( 'ch' => $ch, 'txt' => $txt );
			}
			$running = null;
			do {
				$status = curl_multi_exec( $mh, $running );
				if ( $running ) {
					curl_multi_select( $mh, 0.2 );
				}
			} while ( $running && CURLM_OK === $status );

			foreach ( $handles as $h ) {
				$code = (int) curl_getinfo( $h['ch'], CURLINFO_HTTP_CODE );
				$raw  = curl_multi_getcontent( $h['ch'] );
				if ( 200 === $code ) {
					$ja = kh_tr_parse_gtx_json( $raw );
					if ( '' !== $ja ) {
						$out[ $h['txt'] ] = $ja;
					}
				}
				curl_multi_remove_handle( $mh, $h['ch'] );
				curl_close( $h['ch'] );
			}
			curl_multi_close( $mh );
		}
	}

	// 3. No slow sequential per-string fallback (step 1 newline batch + step 2 curl_multi handle all strings fast).

	return $out;
}

function kh_handle_edu_auto_translate() {
	if ( ! check_ajax_referer( 'kh_edu_tr_nonce', 'nonce', false ) ) {
		wp_send_json_error( array( 'message' => 'Invalid nonce.' ), 403 );
	}
	if ( function_exists( 'kh_check_rate_limit' ) && ! kh_check_rate_limit( 'edu_translate', 200, 300 ) ) {
		wp_send_json_error( array( 'message' => 'Rate limit exceeded.' ), 429 );
	}

	$raw_texts = isset( $_POST['texts'] ) ? wp_unslash( $_POST['texts'] ) : '';
	$texts     = is_string( $raw_texts ) ? json_decode( $raw_texts, true ) : array();
	if ( ! is_array( $texts ) || empty( $texts ) ) {
		wp_send_json_success( array( 'translations' => array() ) );
	}

	$clean_texts = array();
	foreach ( $texts as $item ) {
		if ( ! is_scalar( $item ) ) {
			continue;
		}
		$t = trim( (string) $item );
		if ( '' !== $t ) {
			$clean_texts[] = $t;
		}
	}
	$texts = array_slice( array_values( array_unique( $clean_texts ) ), 0, 35 );

	$cache = get_option( 'kh_edu_ja_cache_v1', array() );
	if ( ! is_array( $cache ) ) {
		$cache = array();
	}

	$results  = array();
	$to_fetch = array();

	$long_map = array();
	foreach ( $texts as $t ) {
		if ( strlen( $t ) > 4000 ) {
			continue;
		}
		$hash = md5( $t );
		if ( isset( $cache[ $hash ] ) && '' !== $cache[ $hash ] ) {
			$results[ $t ] = $cache[ $hash ];
		} elseif ( strlen( $t ) > 700 ) {
			$sentences = preg_split( '/(?<=[.!?])\s+/u', $t, -1, PREG_SPLIT_NO_EMPTY );
			$chunks    = array();
			$buf       = '';
			foreach ( $sentences as $sn ) {
				if ( '' !== $buf && ( strlen( $buf ) + strlen( $sn ) + 1 ) > 650 ) {
					$chunks[] = $buf;
					$buf      = $sn;
				} else {
					$buf = ( '' === $buf ) ? $sn : ( $buf . ' ' . $sn );
				}
			}
			if ( '' !== $buf ) {
				$chunks[] = $buf;
			}
			if ( ! empty( $chunks ) ) {
				$long_map[ $t ] = $chunks;
				foreach ( $chunks as $ck ) {
					if ( isset( $cache[ md5( $ck ) ] ) && '' !== $cache[ md5( $ck ) ] ) {
						$results[ $ck ] = $cache[ md5( $ck ) ];
					} else {
						$to_fetch[] = $ck;
					}
				}
			}
		} else {
			$to_fetch[] = $t;
		}
	}

	if ( ! empty( $to_fetch ) ) {
		$fetched = kh_tr_translate_batch_parallel( array_values( array_unique( $to_fetch ) ) );
		if ( ! empty( $fetched ) ) {
			foreach ( $fetched as $orig => $ja ) {
				$results[ $orig ]      = $ja;
				$cache[ md5( $orig ) ] = $ja;
			}
		}
	}

	if ( ! empty( $long_map ) ) {
		foreach ( $long_map as $full => $chunks ) {
			$joined = array();
			$ok     = true;
			foreach ( $chunks as $ck ) {
				if ( ! empty( $results[ $ck ] ) ) {
					$joined[] = $results[ $ck ];
				} else {
					$ok = false;
					break;
				}
			}
			if ( $ok && ! empty( $joined ) ) {
				$full_ja                 = implode( '', $joined );
				$results[ $full ]        = $full_ja;
				$cache[ md5( $full ) ]   = $full_ja;
			}
		}
	}

	if ( ! empty( $to_fetch ) || ! empty( $long_map ) ) {
		if ( count( $cache ) > 3000 ) {
			$cache = array_slice( $cache, -3000, null, true );
		}
		update_option( 'kh_edu_ja_cache_v1', $cache, false );
	}

	wp_send_json_success( array( 'translations' => $results ) );
}
add_action( 'wp_ajax_kh_edu_auto_translate', 'kh_handle_edu_auto_translate' );
add_action( 'wp_ajax_nopriv_kh_edu_auto_translate', 'kh_handle_edu_auto_translate' );

/* ============================================================================
 * 3. VISUAL CLICK-TO-EDIT SAVE HANDLER (FOR LOGGED-IN EDITORS)
 * ============================================================================ */

function kh_handle_save_inline_ja() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		wp_send_json_error( array( 'message' => 'Permission denied.' ), 403 );
	}
	if ( ! check_ajax_referer( 'kh_edu_inline_ja_nonce', 'nonce', false ) ) {
		wp_send_json_error( array( 'message' => 'Invalid security token.' ), 403 );
	}

	$en = isset( $_POST['en'] ) ? trim( sanitize_textarea_field( wp_unslash( $_POST['en'] ) ) ) : '';
	$ja = isset( $_POST['ja'] ) ? trim( sanitize_textarea_field( wp_unslash( $_POST['ja'] ) ) ) : '';

	if ( '' === $en ) {
		wp_send_json_error( array( 'message' => 'Missing English source text.' ), 400 );
	}

	$settings = kh_get_edu_translator_settings();
	$phrases  = isset( $settings['phrases'] ) && is_array( $settings['phrases'] ) ? $settings['phrases'] : array();
	$en_key   = strtolower( preg_replace( '/\s+/', ' ', $en ) );
	$updated  = false;

	foreach ( $phrases as $idx => $row ) {
		$row_key = strtolower( preg_replace( '/\s+/', ' ', trim( (string) ( $row['en'] ?? '' ) ) ) );
		if ( $row_key === $en_key ) {
			if ( '' === $ja ) {
				unset( $phrases[ $idx ] );
			} else {
				$phrases[ $idx ]['ja'] = $ja;
			}
			$updated = true;
			break;
		}
	}

	if ( ! $updated && '' !== $ja ) {
		$phrases[] = array( 'en' => $en, 'ja' => $ja );
	}

	$settings['phrases'] = array_values( $phrases );
	update_option( 'kh_edu_translator_settings', $settings );

	wp_send_json_success(
		array(
			'en'    => $en,
			'ja'    => $ja,
			'total' => count( $settings['phrases'] ),
		)
	);
}
add_action( 'wp_ajax_kh_edu_save_inline_ja', 'kh_handle_save_inline_ja' );

/* ============================================================================
 * 4. GLOBAL ADMIN PAGE (`Edu Translator`) — SIMPLE MODE SWITCH & SAVED LIST
 * ============================================================================ */

function kh_register_edu_translator_admin() {
	add_menu_page(
		'Site Translator',
		'Site Translator',
		'edit_pages',
		'kh-edu-translator',
		'kh_render_edu_translator_page',
		'dashicons-translation',
		29
	);
}
add_action( 'admin_menu', 'kh_register_edu_translator_admin' );

add_filter(
	'option_page_capability_kh_edu_translator_group',
	function () {
		return 'edit_pages';
	}
);

function kh_register_edu_translator_setting_init() {
	register_setting(
		'kh_edu_translator_group',
		'kh_edu_translator_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'kh_sanitize_edu_translator_settings',
			'default'           => kh_get_edu_translator_defaults(),
		)
	);
}
add_action( 'admin_init', 'kh_register_edu_translator_setting_init' );

function kh_handle_clear_ja_cache() {
	if ( ! current_user_can( 'edit_pages' ) || ! check_admin_referer( 'kh_clear_ja_cache' ) ) {
		wp_die( 'Unauthorized' );
	}
	delete_option( 'kh_edu_ja_cache_v1' );
	wp_safe_redirect( add_query_arg( array( 'page' => 'kh-edu-translator', 'cache_cleared' => '1' ), admin_url( 'admin.php' ) ) );
	exit;
}
add_action( 'admin_post_kh_clear_ja_cache', 'kh_handle_clear_ja_cache' );

function kh_render_edu_translator_page() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		return;
	}
	$s           = kh_get_edu_translator_settings();
	$cache       = get_option( 'kh_edu_ja_cache_v1', array() );
	$cache_count = is_array( $cache ) ? count( $cache ) : 0;
	?>
	<div class="wrap">
		<h1>Education Site Translator (EN &harr; 日本語)</h1>

		<div style="background:#f0fdf4;border-left:4px solid #16a34a;padding:14px 18px;margin:14px 0 18px;max-width:940px;border-radius:4px;">
			<strong>Visual Click-to-Edit Mode (Easiest Way for Editors!):</strong>
			Visit any Education page (e.g. <a href="<?php echo esc_url( home_url( '/education/' ) ); ?>" target="_blank">Education Home</a>, <a href="<?php echo esc_url( home_url( '/study-in-japan/' ) ); ?>" target="_blank">Study in Japan</a>, <a href="<?php echo esc_url( home_url( '/work-in-japan/' ) ); ?>" target="_blank">Work in Japan</a>), click <strong>日本語</strong> in the header, then click the floating <strong>✎ Edit Japanese</strong> button at the bottom-left to click and edit any text directly on the page!
		</div>

		<?php if ( ! empty( $_GET['cache_cleared'] ) ) : ?>
			<div class="notice notice-success is-dismissible"><p>Auto-translation cache cleared.</p></div>
		<?php endif; ?>

		<form method="post" action="options.php" style="max-width:980px;">
			<?php settings_fields( 'kh_edu_translator_group' ); ?>
			<div style="background:#fff;border:1px solid #ccd0d4;border-radius:6px;padding:18px 22px;margin-bottom:18px;">
				<table class="form-table">
					<tr>
						<th>Language Switcher</th>
						<td>
							<label style="display:block;margin-bottom:8px;">
								<input type="checkbox" name="kh_edu_translator_settings[enabled]" value="1" <?php checked( $s['enabled'], '1' ); ?> />
								<strong>Enable EN | 日本語 Switcher (Master Switch)</strong>
							</label>
							<label style="display:inline-block;margin-right:16px;">
								<input type="checkbox" name="kh_edu_translator_settings[enable_education]" value="1" <?php checked( $s['enable_education'], '1' ); ?> />
								Education Consultancy Site
							</label>
							<label style="display:inline-block;margin-right:16px;">
								<input type="checkbox" name="kh_edu_translator_settings[enable_travel]" value="1" <?php checked( $s['enable_travel'], '1' ); ?> />
								Educational Tours (Travel) Site
							</label>
							<label style="display:inline-block;">
								<input type="checkbox" name="kh_edu_translator_settings[enable_maingate]" value="1" <?php checked( $s['enable_maingate'], '1' ); ?> />
								Main Gate Portal
							</label>
						</td>
					</tr>
					<tr>
						<th>Translation Mode</th>
						<td>
							<fieldset>
								<label style="display:block;margin-bottom:8px;">
									<input type="radio" name="kh_edu_translator_settings[mode]" value="hybrid" <?php checked( $s['mode'], 'hybrid' ); ?> />
									<strong>Hybrid — Auto-Translate Everything + Custom Visual Overrides (Recommended)</strong>
								</label>
								<label style="display:block;margin-bottom:8px;">
									<input type="radio" name="kh_edu_translator_settings[mode]" value="auto" <?php checked( $s['mode'], 'auto' ); ?> />
									<strong>Auto Translate Only (Full Page)</strong>
								</label>
								<label style="display:block;">
									<input type="radio" name="kh_edu_translator_settings[mode]" value="custom" <?php checked( $s['mode'], 'custom' ); ?> />
									<strong>Custom Translations Only (Manual)</strong>
								</label>
							</fieldset>
						</td>
					</tr>
					<tr>
						<th>Auto-Translation Cache</th>
						<td>
							<span><strong><?php echo (int) $cache_count; ?></strong> auto-translated blocks cached for instant loading.</span>
							<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=kh_clear_ja_cache' ), 'kh_clear_ja_cache' ) ); ?>" class="button" style="margin-left:10px;">Clear Cache</a>
						</td>
					</tr>
				</table>
			</div>

			<div style="background:#fff;border:1px solid #ccd0d4;border-radius:6px;padding:18px 22px;">
				<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
					<div>
						<h2 style="margin:0;font-size:16px;">Saved Custom Japanese Translations</h2>
						<p class="description" style="margin:2px 0 0;">Anything you save using the live <strong>✎ Edit Japanese</strong> visual editor also appears here automatically.</p>
					</div>
					<button type="button" class="button button-secondary" id="kh-add-phrase">+ Add Row</button>
				</div>
				<table class="widefat striped">
					<thead>
						<tr>
							<th style="width:46%;">English Text</th>
							<th style="width:48%;">Custom Japanese (日本語)</th>
							<th style="width:6%;"></th>
						</tr>
					</thead>
					<tbody id="kh-phrase-tbody"></tbody>
				</table>
				<input type="hidden" name="kh_edu_translator_settings[phrases_json]" id="kh-phrases-json" value="<?php echo esc_attr( wp_json_encode( $s['phrases'] ) ); ?>" />
			</div>

			<?php submit_button( 'Save Translator Settings' ); ?>
		</form>
	</div>
	<script>
	(function(){
		var tbody = document.getElementById('kh-phrase-tbody');
		var jsonInput = document.getElementById('kh-phrases-json');
		var phrases = [];
		try { phrases = JSON.parse(jsonInput.value || '[]'); } catch(e) { phrases = []; }

		function esc(v){ return (v||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }
		function sync(){ jsonInput.value = JSON.stringify(phrases); }
		function render(){
			tbody.innerHTML = '';
			phrases.forEach(function(row, i){
				var tr = document.createElement('tr');
				tr.innerHTML =
					'<td><textarea rows="2" style="width:100%;" data-k="en" data-i="'+i+'">'+esc(row.en)+'</textarea></td>' +
					'<td><textarea rows="2" style="width:100%;" data-k="ja" data-i="'+i+'">'+esc(row.ja)+'</textarea></td>' +
					'<td><button type="button" class="button-link-delete kh-del-phrase" data-i="'+i+'">&times;</button></td>';
				tbody.appendChild(tr);
			});
			sync();
		}

		tbody.addEventListener('input', function(e){
			var el = e.target;
			if (el.dataset && el.dataset.k) {
				phrases[parseInt(el.dataset.i, 10)][el.dataset.k] = el.value;
				sync();
			}
		});
		tbody.addEventListener('click', function(e){
			if (e.target.classList.contains('kh-del-phrase')) {
				phrases.splice(parseInt(e.target.dataset.i, 10), 1);
				render();
			}
		});
		document.getElementById('kh-add-phrase').addEventListener('click', function(){
			phrases.push({ en: '', ja: '' });
			render();
		});
		render();
	})();
	</script>
	<?php
}

/* ============================================================================
 * 5. FRONT-END SWITCHER (EN | 日本語) + FULL-PAGE AUTO ENGINE + VISUAL EDITOR
 * ============================================================================ */

function kh_render_edu_lang_switcher() {
	if ( ! kh_is_translator_active_for_current_site() ) {
		return;
	}
	$s          = kh_get_edu_translator_settings();
	$is_travel  = ( function_exists( 'kh_is_travel_template' ) && kh_is_travel_template() );
	$thumb_grad = $is_travel
		? 'linear-gradient(135deg, #1a2d4f 0%, #2a6db5 65%, #3B939B 100%)'
		: 'linear-gradient(135deg, #1D3557 0%, #3B939B 40%, #E84122 78%, #F07F13 100%)';
	?>
	<style>
		.kh-lang-switcher {
			position: relative !important;
			user-select: none !important;
			-webkit-user-select: none !important;
			touch-action: none !important;
			cursor: grab;
		}
		.kh-lang-switcher.is-dragging {
			cursor: grabbing !important;
		}
		.kh-lang-thumb {
			position: absolute;
			top: 4px;
			left: 4px;
			bottom: 4px;
			border-radius: 9999px;
			background: <?php echo esc_attr( $thumb_grad ); ?>;
			box-shadow: 0 3px 10px rgba(29, 53, 87, 0.28);
			transition: transform 0.34s cubic-bezier(0.34, 1.45, 0.64, 1), width 0.28s ease;
			pointer-events: none;
			z-index: 0;
		}
		.kh-lang-switcher.is-dragging .kh-lang-thumb,
		.kh-lang-switcher.is-animating .kh-lang-thumb {
			transition: none !important;
		}
		.kh-lang-btn {
			position: relative;
			z-index: 1;
			color: #1D3557 !important;
			background: transparent !important;
			display: inline-flex !important;
			align-items: center !important;
			gap: 5px !important;
			transition: color 0.22s ease !important;
		}
		.kh-lang-btn:hover:not(.kh-lang-active) {
			color: #E84122 !important;
		}
		.kh-lang-btn.kh-lang-active {
			color: #ffffff !important;
		}
		.kh-lang-switcher.is-half .kh-lang-btn {
			color: #1D3557 !important;
			text-shadow: 0 0 8px rgba(255, 255, 255, 0.9);
		}
		.kh-flag-icon {
			width: 15px;
			height: 15px;
			border-radius: 9999px;
			overflow: hidden;
			flex-shrink: 0;
			box-shadow: 0 0 0 1px rgba(15, 23, 42, 0.14);
			display: inline-flex;
			align-items: center;
			justify-content: center;
		}
	</style>
	<div class="kh-lang-switcher notranslate inline-flex items-center gap-1 bg-white border border-slate-200/90 rounded-full p-1 shadow-sm text-xs font-bold shrink-0" role="group" aria-label="Language Switcher">
		<span class="kh-lang-thumb" aria-hidden="true"></span>
		<button type="button" data-kh-lang="en" class="kh-lang-btn kh-lang-active px-2.5 py-1.5 rounded-full cursor-pointer">
			<span class="kh-flag-icon" aria-hidden="true">
				<svg viewBox="0 0 24 24" width="15" height="15"><rect width="24" height="24" fill="#012169"/><path d="M0 0L24 24M24 0L0 24" stroke="#fff" stroke-width="4.5"/><path d="M0 0L24 24M24 0L0 24" stroke="#C8102E" stroke-width="2.2"/><path d="M12 0V24M0 12H24" stroke="#fff" stroke-width="6.5"/><path d="M12 0V24M0 12H24" stroke="#C8102E" stroke-width="3.6"/></svg>
			</span>
			<span>EN</span>
		</button>
		<button type="button" data-kh-lang="ja" class="kh-lang-btn px-2.5 py-1.5 rounded-full cursor-pointer">
			<span class="kh-flag-icon kh-ja-dot" aria-hidden="true">
				<svg viewBox="0 0 24 24" width="15" height="15"><rect width="24" height="24" fill="#ffffff"/><circle cx="12" cy="12" r="5.8" fill="#BC002D"/></svg>
			</span>
			<span class="kh-ja-label">日本語</span>
		</button>
	</div>
	<?php
}

function kh_output_edu_translator_scripts() {
	if ( ! kh_is_translator_active_for_current_site() ) {
		return;
	}
	$s = kh_get_edu_translator_settings();

	$can_edit     = current_user_can( 'edit_pages' );
	$dict         = ( 'auto' === $s['mode'] ) ? array() : $s['phrases'];
	$auto_enabled = in_array( $s['mode'], array( 'hybrid', 'auto' ), true );
	?>
	<?php if ( $can_edit ) : ?>
		<!-- Visual Click-to-Edit Floating Bar & Modal (Visible to Logged-in Editors Only) -->
		<div id="khVisualTrBar" class="notranslate hidden fixed bottom-[114px] sm:bottom-6 left-4 sm:left-[126px] z-[9999] flex items-center gap-2 bg-slate-900 text-white px-4 py-2.5 rounded-full shadow-2xl border border-white/15 text-xs font-bold">
			<button type="button" id="khVisualTrToggle" class="flex items-center gap-2 cursor-pointer">
				<span>&#9998; Edit Japanese:</span>
				<span id="khVisualTrState" class="px-2 py-0.5 rounded-full bg-slate-700 text-slate-200">OFF</span>
			</button>
		</div>

		<div id="khVisualTrModal" class="notranslate hidden fixed inset-0 z-[10000] bg-black/50 flex items-center justify-center p-4">
			<div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full p-6 text-slate-800">
				<div class="flex items-center justify-between mb-4">
					<h3 class="text-lg font-extrabold text-slate-900">Edit Custom Japanese Translation</h3>
					<button type="button" id="khVisualTrClose" class="text-slate-400 hover:text-slate-700 text-xl font-bold">&times;</button>
				</div>
				<div class="space-y-4">
					<div>
						<label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Original English Text</label>
						<div id="khVisualTrEn" class="p-3 rounded-xl bg-slate-100 text-sm text-slate-700 max-h-28 overflow-y-auto"></div>
					</div>
					<div>
						<label for="khVisualTrJa" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Custom Japanese (日本語)</label>
						<textarea id="khVisualTrJa" rows="3" class="w-full p-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-[#EC4724]"></textarea>
					</div>
					<div class="flex items-center justify-between pt-2">
						<span id="khVisualTrMsg" class="text-xs font-semibold text-emerald-600"></span>
						<div class="flex gap-2">
							<button type="button" id="khVisualTrCancel" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50">Cancel</button>
							<button type="button" id="khVisualTrSave" class="px-5 py-2 rounded-lg bg-[#EC4724] hover:bg-[#d96910] text-white text-xs font-bold shadow">Save Translation</button>
						</div>
					</div>
				</div>
			</div>
		</div>
		<style>
			.kh-tr-edit-mode .kh-tr-editable:hover {
				outline: 2px dashed #EC4724 !important;
				outline-offset: 2px !important;
				cursor: pointer !important;
				background: rgba(236, 71, 36, 0.08) !important;
			}
		</style>
	<?php endif; ?>

	<script>
	(function(){
		var KH_DICT = <?php echo wp_json_encode( $dict ); ?>;
		var KH_AUTO = <?php echo $auto_enabled ? 'true' : 'false'; ?>;
		var CAN_EDIT = <?php echo $can_edit ? 'true' : 'false'; ?>;
		var AJAX_URL = <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>;
		var TR_NONCE = <?php echo wp_json_encode( wp_create_nonce( 'kh_edu_tr_nonce' ) ); ?>;
		var SAVE_NONCE = <?php echo wp_json_encode( $can_edit ? wp_create_nonce( 'kh_edu_inline_ja_nonce' ) : '' ); ?>;
		var STORAGE_KEY = 'kh_edu_lang_v3';
		var CACHE_KEY   = 'kh_ja_cache_v1';

		var origNodeMap = new WeakMap();
		var origPlaceholderMap = new WeakMap();
		var trackedNodes = [];
		var trackedPlaceholders = [];
		var localCache = {};
		try {
			var savedCache = localStorage.getItem(CACHE_KEY);
			if (savedCache) {
				var parsed = JSON.parse(savedCache);
				if (parsed && typeof parsed === 'object') localCache = parsed;
			}
		} catch (e) {}
		function persistLocalCache() {
			try {
				var keys = Object.keys(localCache);
				if (keys.length > 2500) {
					var trimmed = {};
					keys.slice(keys.length - 2500).forEach(function(k){ trimmed[k] = localCache[k]; });
					localCache = trimmed;
				}
				localStorage.setItem(CACHE_KEY, JSON.stringify(localCache));
			} catch (e) {}
		}
		var manualMap = {};
		var currentLang = 'en';
		var visualEditOn = false;
		var activeEditItem = null;

		function rebuildManualMap() {
			manualMap = {};
			if (!Array.isArray(KH_DICT)) return;
			KH_DICT.forEach(function(row){
				if (row && row.en && row.ja) {
					manualMap[row.en.trim().replace(/\s+/g, ' ').toLowerCase()] = row.ja.trim();
				}
			});
		}
		rebuildManualMap();

		var currentRatio = 0;
		var preloadPromise = null;
		var animRaf = null;

		function positionAllThumbs(ratio) {
			currentRatio = Math.max(0, Math.min(1, ratio));
			var isHalf = currentRatio > 0.12 && currentRatio < 0.88;
			document.querySelectorAll('.kh-lang-switcher').forEach(function(sw){
				var thumb = sw.querySelector('.kh-lang-thumb');
				var btnEn = sw.querySelector('[data-kh-lang="en"]');
				var btnJa = sw.querySelector('[data-kh-lang="ja"]');
				if (!thumb || !btnEn || !btnJa) return;
				var wEn = btnEn.offsetWidth || 56;
				var wJa = btnJa.offsetWidth || 72;
				var w = wEn + (wJa - wEn) * currentRatio;
				var swW = sw.clientWidth || (wEn + wJa + 12);
				var maxX = Math.max(0, (swW - 8) - w);
				var x = maxX * currentRatio;
				thumb.style.width = w + 'px';
				thumb.style.transform = 'translateX(' + x + 'px)';
				sw.classList.toggle('is-half', isHalf);
				btnEn.classList.toggle('kh-lang-active', !isHalf && currentRatio < 0.5);
				btnJa.classList.toggle('kh-lang-active', !isHalf && currentRatio >= 0.5);
			});
		}

		function animateToRatio(targetRatio, durationMs) {
			if (animRaf) cancelAnimationFrame(animRaf);
			var startRatio = currentRatio;
			var startTime = performance.now();
			var dur = durationMs || 380;
			document.querySelectorAll('.kh-lang-switcher').forEach(function(sw){ sw.classList.add('is-animating'); });
			function step(now) {
				var t = Math.min(1, (now - startTime) / dur);
				var ease = 1 - Math.pow(1 - t, 3);
				var r = startRatio + (targetRatio - startRatio) * ease;
				positionAllThumbs(r);
				applyTranslationProgress(r);
				if (t < 1) {
					animRaf = requestAnimationFrame(step);
				} else {
					animRaf = null;
					document.querySelectorAll('.kh-lang-switcher').forEach(function(sw){ sw.classList.remove('is-animating'); });
					positionAllThumbs(targetRatio);
					applyTranslationProgress(targetRatio);
				}
			}
			animRaf = requestAnimationFrame(step);
		}

		function setActiveButtons(lang, loading) {
			document.querySelectorAll('.kh-lang-btn').forEach(function(btn){
				if (btn.getAttribute('data-kh-lang') === 'ja') {
					btn.classList.toggle('kh-ja-loading', !!loading);
					var dot = btn.querySelector('.kh-ja-dot');
					if (dot) dot.classList.toggle('animate-pulse', !!loading);
					var lbl = btn.querySelector('.kh-ja-label');
					if (lbl) lbl.textContent = '日本語';
					else btn.textContent = '日本語';
				}
			});
			var bar = document.getElementById('khVisualTrBar');
			if (bar) {
				bar.classList.toggle('hidden', lang !== 'ja');
			}
		}

		function collectTextNodes() {
			var walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, null, false);
			var nodes = [];
			while (walker.nextNode()) {
				var n = walker.currentNode;
				var p = n.parentElement;
				if (!p) continue;
				if (p.closest('.kh-lang-switcher, .notranslate, #wpadminbar, #khVisualTrBar, #khVisualTrModal, script, style, noscript, textarea, input, select, code, pre, svg')) continue;
				var raw = origNodeMap.has(n) ? origNodeMap.get(n) : (n.nodeValue || '');
				var norm = raw.trim().replace(/\s+/g, ' ');
				if (!norm || norm.length < 2) continue;
				if (!/[A-Za-z]/.test(norm)) continue;
				if (/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(norm) || /^https?:\/\//i.test(norm)) continue;
				nodes.push({ node: n, parent: p, raw: raw, norm: norm });
			}
			return nodes;
		}

		function collectPlaceholders() {
			var list = [];
			document.querySelectorAll('input[placeholder], textarea[placeholder]').forEach(function(el){
				if (el.closest('.kh-lang-switcher, .notranslate, #wpadminbar, #khVisualTrBar, #khVisualTrModal')) return;
				var raw = origPlaceholderMap.has(el) ? origPlaceholderMap.get(el) : (el.getAttribute('placeholder') || '');
				var norm = raw.trim().replace(/\s+/g, ' ');
				if (!norm || norm.length < 2 || !/[A-Za-z]/.test(norm)) return;
				list.push({ el: el, raw: raw, norm: norm });
			});
			return list;
		}

		function markEditable(parent, enNorm) {
			if (!CAN_EDIT || !parent || !enNorm) return;
			parent.classList.add('kh-tr-editable');
			if (!parent.dataset.khTrEn) {
				parent.dataset.khTrEn = enNorm;
			}
		}

		function restoreEnglish() {
			trackedNodes.forEach(function(n){
				if (origNodeMap.has(n)) {
					n.nodeValue = origNodeMap.get(n);
				}
			});
			trackedPlaceholders.forEach(function(el){
				if (origPlaceholderMap.has(el)) {
					el.setAttribute('placeholder', origPlaceholderMap.get(el));
				}
			});
			document.body.classList.remove('kh-tr-edit-mode');
			visualEditOn = false;
			var st = document.getElementById('khVisualTrState');
			if (st) { st.textContent = 'OFF'; st.className = 'px-2 py-0.5 rounded-full bg-slate-700 text-slate-200'; }
		}

		function replaceNodeText(node, parent, raw, translated) {
			if (!origNodeMap.has(node)) {
				origNodeMap.set(node, raw);
				trackedNodes.push(node);
			}
			var lead = raw.match(/^\s*/)[0] || '';
			var trail = raw.match(/\s*$/)[0] || '';
			var cleanTr = String(translated || '').replace(/<\/?g[^>]*>/gi, '').trim();
			node.nodeValue = lead + cleanTr + trail;
			markEditable(parent, raw.trim().replace(/\s+/g, ' '));
		}

		function replacePlaceholderText(el, raw, translated) {
			if (!origPlaceholderMap.has(el)) {
				origPlaceholderMap.set(el, raw);
				trackedPlaceholders.push(el);
			}
			var cleanTr = String(translated || '').replace(/<\/?g[^>]*>/gi, '').trim();
			el.setAttribute('placeholder', cleanTr);
		}

		async function fetchBatch(batch) {
			var fd = new FormData();
			fd.append('action', 'kh_edu_auto_translate');
			fd.append('nonce', TR_NONCE);
			fd.append('texts', JSON.stringify(batch));
			var res = await fetch(AJAX_URL, { method: 'POST', body: fd, credentials: 'same-origin' });
			var json = await res.json();
			return (json && json.success && json.data && json.data.translations) ? json.data.translations : {};
		}

		function ensureAllTranslations() {
			if (preloadPromise) return preloadPromise;
			preloadPromise = (async function(){
				var items = collectTextNodes();
				var phItems = collectPlaceholders();
				var pending = [];
				var pendingPh = [];

				items.forEach(function(it){
					if (!origNodeMap.has(it.node)) {
						origNodeMap.set(it.node, it.raw);
						trackedNodes.push(it.node);
					}
					markEditable(it.parent, it.norm);
					var key = it.norm.toLowerCase();
					if (!manualMap[key] && !localCache[it.norm] && KH_AUTO) {
						pending.push(it);
					}
				});

				phItems.forEach(function(ph){
					if (!origPlaceholderMap.has(ph.el)) {
						origPlaceholderMap.set(ph.el, ph.raw);
						trackedPlaceholders.push(ph.el);
					}
					var key = ph.norm.toLowerCase();
					if (!manualMap[key] && !localCache[ph.norm] && KH_AUTO) {
						pendingPh.push(ph);
					}
				});

				if (!KH_AUTO || (!pending.length && !pendingPh.length)) return;

				var uniqueTexts = [];
				var seen = {};
				pending.forEach(function(it){
					if (!seen[it.norm]) { seen[it.norm] = true; uniqueTexts.push(it.norm); }
				});
				pendingPh.forEach(function(ph){
					if (!seen[ph.norm]) { seen[ph.norm] = true; uniqueTexts.push(ph.norm); }
				});

				for (var i = 0; i < uniqueTexts.length; i += 25) {
					var tr = await fetchBatch(uniqueTexts.slice(i, i + 25)).catch(function(){ return {}; });
					if (tr && typeof tr === 'object') {
						Object.keys(tr).forEach(function(k){ localCache[k] = tr[k]; });
						persistLocalCache();
						if (currentRatio > 0.12) applyTranslationProgress(currentRatio);
					}
				}
				preloadPromise = null;
			})();
			return preloadPromise;
		}

		function applyTranslationProgress(ratio) {
			var r = Math.max(0, Math.min(1, ratio));
			var effectiveRatio = (r <= 0.14) ? 0 : (r >= 0.86 ? 1 : 0.5);
			var items = collectTextNodes();
			var phItems = collectPlaceholders();

			// Separate visible vs hidden items so 50% half-translation always splits visible screen text cleanly
			var visItems = [];
			var hidItems = [];
			items.forEach(function(it){
				if (it.parent && it.parent.offsetParent !== null) visItems.push(it);
				else hidItems.push(it);
			});

			var nVisCut = Math.round(visItems.length * effectiveRatio);
			var nHidCut = Math.round(hidItems.length * effectiveRatio);
			var pCut    = Math.round(phItems.length * effectiveRatio);

			function applyList(list, cut, isHalf) {
				list.forEach(function(it, idx){
					if (!origNodeMap.has(it.node)) {
						origNodeMap.set(it.node, it.raw);
						trackedNodes.push(it.node);
					}
					var shouldTranslate = isHalf ? (idx % 2 === 0) : (idx < cut);
					if (shouldTranslate) {
						var tr = manualMap[it.norm.toLowerCase()] || localCache[it.norm];
						if (tr) {
							var lead = it.raw.match(/^\s*/)[0] || '';
							var trail = it.raw.match(/\s*$/)[0] || '';
							var nextVal = lead + String(tr).replace(/<\/?g[^>]*>/gi, '').trim() + trail;
							if (it.node.nodeValue !== nextVal) {
								replaceNodeText(it.node, it.parent, it.raw, tr);
							}
						}
					} else if (origNodeMap.has(it.node)) {
						var origVal = origNodeMap.get(it.node);
						if (it.node.nodeValue !== origVal) {
							it.node.nodeValue = origVal;
						}
					}
				});
			}

			var isHalfState = (effectiveRatio > 0 && effectiveRatio < 1);
			applyList(visItems, nVisCut, isHalfState);
			applyList(hidItems, nHidCut, isHalfState);

			phItems.forEach(function(ph, idx){
				if (!origPlaceholderMap.has(ph.el)) {
					origPlaceholderMap.set(ph.el, ph.raw);
					trackedPlaceholders.push(ph.el);
				}
				if (idx < pCut) {
					var trP = manualMap[ph.norm.toLowerCase()] || localCache[ph.norm];
					if (trP) replacePlaceholderText(ph.el, ph.raw, trP);
				} else if (origPlaceholderMap.has(ph.el)) {
					ph.el.setAttribute('placeholder', origPlaceholderMap.get(ph.el));
				}
			});
		}

		async function translateToJapanese() {
			currentLang = 'ja';
			setActiveButtons('ja', true);
			animateToRatio(1, 850);
			await ensureAllTranslations();
			if (currentLang === 'ja') {
				applyTranslationProgress(1);
			}
			setActiveButtons('ja', false);
		}

		function switchLang(lang) {
			localStorage.setItem(STORAGE_KEY, lang);
			if (lang === 'ja') {
				translateToJapanese();
			} else {
				currentLang = 'en';
				setActiveButtons('en', false);
				animateToRatio(0, 750);
			}
		}

		// Visual Click-to-Edit Logic for Logged-In Editors
		function initVisualEditor() {
			if (!CAN_EDIT) return;
			var toggleBtn = document.getElementById('khVisualTrToggle');
			var stateEl = document.getElementById('khVisualTrState');
			var modal = document.getElementById('khVisualTrModal');
			var enBox = document.getElementById('khVisualTrEn');
			var jaBox = document.getElementById('khVisualTrJa');
			var msgEl = document.getElementById('khVisualTrMsg');
			var saveBtn = document.getElementById('khVisualTrSave');

			if (!toggleBtn || !modal) return;

			toggleBtn.addEventListener('click', function(){
				visualEditOn = !visualEditOn;
				document.body.classList.toggle('kh-tr-edit-mode', visualEditOn);
				stateEl.textContent = visualEditOn ? 'ON (Click Any Text)' : 'OFF';
				stateEl.className = visualEditOn
					? 'px-2 py-0.5 rounded-full bg-[#EC4724] text-white'
					: 'px-2 py-0.5 rounded-full bg-slate-700 text-slate-200';
			});

			document.addEventListener('click', function(e){
				if (!visualEditOn || currentLang !== 'ja') return;
				var target = e.target.closest('.kh-tr-editable');
				if (!target || target.closest('#khVisualTrBar, #khVisualTrModal, .kh-lang-switcher')) return;
				e.preventDefault();
				e.stopPropagation();

				var enText = target.dataset.khTrEn || '';
				if (!enText) return;
				activeEditItem = { el: target, en: enText };
				enBox.textContent = enText;
				jaBox.value = (target.textContent || '').trim();
				msgEl.textContent = '';
				modal.classList.remove('hidden');
				jaBox.focus();
			}, true);

			function closeModal() { modal.classList.add('hidden'); activeEditItem = null; }
			document.getElementById('khVisualTrClose').addEventListener('click', closeModal);
			document.getElementById('khVisualTrCancel').addEventListener('click', closeModal);

			saveBtn.addEventListener('click', async function(){
				if (!activeEditItem) return;
				var newJa = jaBox.value.trim();
				saveBtn.disabled = true;
				msgEl.textContent = 'Saving...';
				try {
					var fd = new FormData();
					fd.append('action', 'kh_edu_save_inline_ja');
					fd.append('nonce', SAVE_NONCE);
					fd.append('en', activeEditItem.en);
					fd.append('ja', newJa);
					var res = await fetch(AJAX_URL, { method: 'POST', body: fd, credentials: 'same-origin' });
					var json = await res.json();
					if (json && json.success) {
						manualMap[activeEditItem.en.toLowerCase()] = newJa;
						// Update all matching tracked nodes on the page live
						trackedNodes.forEach(function(n){
							var orig = origNodeMap.get(n) || '';
							if (orig.trim().replace(/\s+/g, ' ').toLowerCase() === activeEditItem.en.toLowerCase()) {
								var lead = orig.match(/^\s*/)[0] || '';
								var trail = orig.match(/\s*$/)[0] || '';
								n.nodeValue = lead + newJa + trail;
							}
						});
						msgEl.textContent = 'Saved!';
						setTimeout(closeModal, 450);
					} else {
						msgEl.textContent = 'Error saving.';
					}
				} catch(err) {
					msgEl.textContent = 'Network error.';
				} finally {
					saveBtn.disabled = false;
				}
			});
		}

		document.addEventListener('DOMContentLoaded', function(){
			initVisualEditor();
			setTimeout(function(){ ensureAllTranslations(); }, 600);

			document.querySelectorAll('.kh-lang-switcher').forEach(function(sw){
				var dragging = false;
				var moved = false;
				var startX = 0;
				var startRatioDrag = 0;
				var downBtn = null;

				sw.addEventListener('pointerdown', function(e){
					if (e.button && e.button !== 0) return;
					if (animRaf) { cancelAnimationFrame(animRaf); animRaf = null; }
					dragging = true;
					moved = false;
					startX = e.clientX;
					startRatioDrag = currentRatio;
					downBtn = e.target.closest('.kh-lang-btn');
					ensureAllTranslations();
				});

				window.addEventListener('pointermove', function(e){
					if (!dragging) return;
					var dx = e.clientX - startX;
					if (!moved && Math.abs(dx) > 4) {
						moved = true;
						sw.classList.add('is-dragging');
					}
					if (!moved) return;
					var rect = sw.getBoundingClientRect();
					var track = Math.max(60, rect.width - 44);
					var r = Math.max(0, Math.min(1, startRatioDrag + (dx / track)));
					positionAllThumbs(r);
					applyTranslationProgress(r);
				});

				function endDrag() {
					if (!dragging) return;
					dragging = false;
					sw.classList.remove('is-dragging');
					if (moved) {
						var r = currentRatio;
						if (r < 0.16) {
							switchLang('en');
						} else if (r > 0.84) {
							localStorage.setItem(STORAGE_KEY, 'ja');
							currentLang = 'ja';
							ensureAllTranslations().then(function(){
								animateToRatio(1, 260);
								setActiveButtons('ja', false);
							});
						} else {
							currentLang = 'half';
							ensureAllTranslations().then(function(){
								animateToRatio(0.5, 220);
								setActiveButtons('half', false);
							});
						}
					} else if (downBtn) {
						switchLang(downBtn.getAttribute('data-kh-lang') || 'en');
					}
					downBtn = null;
				}

				window.addEventListener('pointerup', endDrag);
				window.addEventListener('pointercancel', endDrag);
			});

			window.addEventListener('resize', function(){
				positionAllThumbs(currentRatio);
			});

			var saved = localStorage.getItem(STORAGE_KEY) || 'en';
			if (saved === 'ja') {
				positionAllThumbs(1);
				ensureAllTranslations().then(function(){
					applyTranslationProgress(1);
					setActiveButtons('ja', false);
				});
			} else {
				positionAllThumbs(0);
				setActiveButtons('en', false);
			}
		});
	})();
	</script>
	<?php
}
add_action( 'wp_footer', 'kh_output_edu_translator_scripts', 40 );
