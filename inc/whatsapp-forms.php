<?php
/**
 * Direct WhatsApp Routing for All Website Forms (Education & Travel).
 *
 * - Education CF7 forms (/apply/, /contact/): opens WhatsApp with all submitted
 *   fields and renders a direct fallback button if popups are blocked.
 * - Travel forms (/booking/, /travel-contact/, /plan-your-tour/): saves to DB,
 *   sends email, and redirects with a one-time token that opens Travel WhatsApp
 *   pre-filled with the full submission details.
 * - Education Language Class Demo ("Book Free Demo Class") already routes to
 *   Education WhatsApp via `template-parts/edu-language-classes.php`.
 *
 * @package Khakehashi
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Create a short-lived one-time token storing a pre-filled WhatsApp URL.
 *
 * @param string $phone WhatsApp phone number (digits or formatted).
 * @param array  $lines Associative or indexed lines to include in the message.
 * @return string Token string or empty on failure.
 */
function kh_build_whatsapp_redirect_token( $phone, $lines ) {
	$digits = preg_replace( '/[^0-9]/', '', (string) $phone );
	if ( '' === $digits || empty( $lines ) || ! is_array( $lines ) ) {
		return '';
	}

	$msg_parts = array();
	foreach ( $lines as $label => $val ) {
		$val_str = trim( (string) $val );
		if ( '' === $val_str ) {
			continue;
		}
		if ( is_string( $label ) && '' !== trim( $label ) ) {
			$msg_parts[] = trim( $label ) . ': ' . $val_str;
		} else {
			$msg_parts[] = $val_str;
		}
	}

	if ( empty( $msg_parts ) ) {
		return '';
	}

	$wa_url = 'https://wa.me/' . $digits . '?text=' . rawurlencode( implode( "\n", $msg_parts ) );
	$token  = wp_generate_password( 16, false, false );
	set_transient( 'kh_wa_redir_' . $token, $wa_url, 120 );

	return $token;
}

/**
 * Render the frontend WhatsApp bridge for Travel redirects and Education CF7 forms.
 */
function kh_render_whatsapp_form_bridge() {
	$wa_redirect_url = '';
	if ( isset( $_GET['wa_token'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$token = sanitize_text_field( wp_unslash( $_GET['wa_token'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( '' !== $token ) {
			$stored = get_transient( 'kh_wa_redir_' . $token );
			if ( is_string( $stored ) && 0 === strpos( $stored, 'https://wa.me/' ) ) {
				$wa_redirect_url = $stored;
				delete_transient( 'kh_wa_redir_' . $token );
			}
		}
	}

	$edu_wa_digits = '9779768582326';
	?>
	<?php if ( '' !== $wa_redirect_url ) : ?>
	<div id="khWaRedirectToast" class="fixed bottom-5 left-4 right-4 sm:left-auto sm:right-6 sm:max-w-md z-[10005] bg-white border-2 border-emerald-500 rounded-2xl shadow-2xl p-4 flex items-center justify-between gap-3">
		<div class="min-w-0">
			<p class="text-xs font-extrabold uppercase tracking-wider text-emerald-700 m-0">Inquiry Ready for WhatsApp</p>
			<p class="text-xs text-slate-600 mt-0.5 mb-0">Tap below if WhatsApp did not open automatically.</p>
		</div>
		<div class="flex items-center gap-2 shrink-0">
			<a href="<?php echo esc_url( $wa_redirect_url ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#15803d] hover:bg-emerald-800 text-white text-xs font-bold no-underline whitespace-nowrap">
				<i class="fa-brands fa-whatsapp text-sm" aria-hidden="true"></i>
				<span>Open WhatsApp</span>
			</a>
			<button type="button" aria-label="Dismiss" onclick="document.getElementById('khWaRedirectToast').remove()" class="text-slate-400 hover:text-slate-700 bg-transparent border-0 text-lg leading-none cursor-pointer px-1">&times;</button>
		</div>
	</div>
	<script>
	(function(){
		var waUrl = <?php echo wp_json_encode( $wa_redirect_url ); ?>;
		try {
			window.open(waUrl, '_blank', 'noopener,noreferrer');
		} catch (e) {}
		if (window.history && window.history.replaceState) {
			try {
				var u = new URL(window.location.href);
				u.searchParams.delete('wa_token');
				window.history.replaceState({}, document.title, u.toString());
			} catch (e) {}
		}
	})();
	</script>
	<?php endif; ?>

	<script>
	(function(){
		var eduWa = <?php echo wp_json_encode( $edu_wa_digits ); ?>;

		function buildCf7WaUrl(detail) {
			var inputs = (detail && Array.isArray(detail.inputs)) ? detail.inputs : [];
			var lines = ['Hello Khakehashi! New Website Form Submission:', 'Page: ' + document.title];
			inputs.forEach(function(item){
				if (!item || !item.name || item.name.indexOf('_wpcf7') === 0) return;
				var val = (item.value === undefined || item.value === null) ? '' : String(item.value).trim();
				if (!val) return;
				var label = item.name.replace(/[-_]+/g, ' ').replace(/\b\w/g, function(c){ return c.toUpperCase(); });
				lines.push(label + ': ' + val);
			});
			return 'https://wa.me/' + eduWa + '?text=' + encodeURIComponent(lines.join('\n'));
		}

		document.addEventListener('wpcf7submit', function(e){
			var detail = e && e.detail ? e.detail : {};
			var status = detail.status || '';
			if (status !== 'mail_sent' && status !== 'mail_failed') return;

			var waUrl = buildCf7WaUrl(detail);
			try {
				window.open(waUrl, '_blank', 'noopener,noreferrer');
			} catch (err) {}

			var formWrap = e.target;
			if (!formWrap) return;
			var oldBox = formWrap.querySelector('.kh-cf7-wa-box');
			if (oldBox) oldBox.remove();

			var box = document.createElement('div');
			box.className = 'kh-cf7-wa-box mt-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200 flex flex-wrap items-center justify-between gap-3';
			box.innerHTML = '<div class="text-xs text-emerald-900 font-semibold">Send your submitted details directly on WhatsApp for faster reply:</div>'
				+ '<a target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#15803d] hover:bg-emerald-800 text-white text-xs font-bold no-underline"><span>Send to WhatsApp</span><span>&rarr;</span></a>';
			box.querySelector('a').href = waUrl;
			formWrap.appendChild(box);
		}, false);
	})();
	</script>
	<?php
}
add_action( 'wp_footer', 'kh_render_whatsapp_form_bridge', 99 );
