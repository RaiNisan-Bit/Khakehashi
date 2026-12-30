<?php
/**
 * Impact counters strip displaying animated key institutional trust metrics when enabled in Trust Settings.
 *
 * @package Khakehashi_Educational_Tours
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'kh_get_trust_settings' ) ) {
	return;
}

$settings = kh_get_trust_settings();
if ( ! is_array( $settings ) || ( isset( $settings['show_counters'] ) ? (string) $settings['show_counters'] : '0' ) !== '1' ) {
	return;
}

$raw_counters = isset( $settings['counters'] ) && is_array( $settings['counters'] ) ? $settings['counters'] : array();
$counters     = array();

foreach ( $raw_counters as $counter ) {
	if ( ! is_array( $counter ) ) {
		continue;
	}
	$num   = isset( $counter['num'] ) ? trim( (string) $counter['num'] ) : '';
	$label = isset( $counter['label'] ) ? trim( (string) $counter['label'] ) : '';
	if ( '' !== $num && '' !== $label ) {
		$counters[] = array(
			'num'   => $num,
			'label' => $label,
		);
	}
}

if ( empty( $counters ) ) {
	return;
}
?>
<!-- === SECTION: Impact Counters Strip (Smooth Odometer) === -->
<style>
	.kh-odo-wrap {
		display: inline-flex;
		align-items: baseline;
		justify-content: center;
		line-height: 1.15;
	}
	.kh-odo-digit {
		display: inline-block;
		height: 1.15em;
		overflow: hidden;
		vertical-align: bottom;
		position: relative;
	}
	.kh-odo-reel {
		display: flex;
		flex-direction: column;
		transform: translateY(0);
		will-change: transform;
	}
	.kh-odo-reel span {
		display: block;
		height: 1.15em;
		line-height: 1.15em;
	}
	@media (prefers-reduced-motion: reduce) {
		.kh-odo-reel {
			transition: none !important;
		}
	}
</style>
<section id="khImpactCounters" class="py-10 md:py-12 px-[5%] bg-navy text-white" aria-label="Key impact figures">
	<div class="max-w-7xl mx-auto grid grid-cols-2 lg:grid-cols-4 gap-6 text-center">
		<?php foreach ( $counters as $counter ) : ?>
			<div class="px-2">
				<div class="kh-counter-val font-dm text-3xl md:text-4xl font-bold text-white leading-tight tracking-tight" style="font-variant-numeric: tabular-nums;" data-target="<?php echo esc_attr( $counter['num'] ); ?>"><?php echo esc_html( $counter['num'] ); ?></div>
				<div class="text-[11px] uppercase tracking-[2px] text-white/75 mt-2 font-medium"><?php echo esc_html( $counter['label'] ); ?></div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
<script>
(function() {
	var section = document.getElementById('khImpactCounters');
	if (!section) return;
	if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

	var els = section.querySelectorAll('.kh-counter-val');
	if (!els.length) return;

	function parseStat(raw) {
		var m = String(raw || '').trim().match(/^([^\d]*)(\d[\d,]*)([+%kKmM]*)$/);
		if (!m) return null;
		var num = parseInt(m[2].replace(/,/g, ''), 10);
		if (!isFinite(num) || num <= 0) return null;
		return {
			prefix: m[1] || '',
			digits: m[2],
			suffix: m[3] || ''
		};
	}

	function buildOdometer(el, info) {
		var wrap = document.createElement('span');
		wrap.className = 'kh-odo-wrap';
		wrap.setAttribute('aria-label', el.getAttribute('data-target') || '');

		if (info.prefix) {
			var p = document.createElement('span');
			p.textContent = info.prefix;
			wrap.appendChild(p);
		}

		var reels = [];
		var chars = info.digits.split('');
		chars.forEach(function(ch, idx) {
			if (ch === ',') {
				var sep = document.createElement('span');
				sep.textContent = ',';
				wrap.appendChild(sep);
				return;
			}
			var targetDigit = parseInt(ch, 10);
			var slot = document.createElement('span');
			slot.className = 'kh-odo-digit';
			slot.setAttribute('aria-hidden', 'true');

			var reel = document.createElement('span');
			reel.className = 'kh-odo-reel';

			// Build a 2-cycle smooth digit reel (0..9 + 0..targetDigit) so even small numbers roll smoothly.
			var steps = 10 + targetDigit;
			for (var i = 0; i <= steps; i++) {
				var d = document.createElement('span');
				d.textContent = String(i % 10);
				reel.appendChild(d);
			}
			slot.appendChild(reel);
			wrap.appendChild(slot);
			reels.push({ reel: reel, steps: steps, idx: idx });
		});

		if (info.suffix) {
			var s = document.createElement('span');
			s.textContent = info.suffix;
			wrap.appendChild(s);
		}

		el.textContent = '';
		el.appendChild(wrap);

		// Trigger staggered smooth roll on next paint.
		requestAnimationFrame(function() {
			requestAnimationFrame(function() {
				reels.forEach(function(item) {
					var dur = 1900 + (item.idx * 240);
					item.reel.style.transition = 'transform ' + dur + 'ms cubic-bezier(0.16, 1, 0.3, 1)';
					item.reel.style.transform = 'translateY(-' + (item.steps * 1.15) + 'em)';
				});
			});
		});
	}

	function runCounters() {
		els.forEach(function(el, index) {
			var info = parseStat(el.getAttribute('data-target'));
			if (!info) return;
			setTimeout(function() {
				buildOdometer(el, info);
			}, index * 120);
		});
	}

	if ('IntersectionObserver' in window) {
		var triggered = false;
		var io = new IntersectionObserver(function(entries) {
			entries.forEach(function(entry) {
				if (entry.isIntersecting && !triggered) {
					triggered = true;
					runCounters();
					io.disconnect();
				}
			});
		}, { threshold: 0.3 });
		io.observe(section);
	} else {
		runCounters();
	}
})();
</script>
