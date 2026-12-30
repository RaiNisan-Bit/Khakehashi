<?php
/**
 * Education Consultancy — Clean Minimal Odometer Impact Counters Strip.
 *
 * Matches the refined, lightweight visual language of Travel's impact strip,
 * using Education Consultancy's brand palette (#EC4724 / #5F849A).
 * Visitor counter is rendered separately in the Education footer.
 *
 * @package Khakehashi
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

if ( ! defined( 'ABSPATH' ) || ! function_exists( 'kh_get_edu_trust_settings' ) ) {
	return;
}

$edu_trust = kh_get_edu_trust_settings();
if ( '1' !== $edu_trust['show_counters'] ) {
	return;
}

$kh_use_context_strips = apply_filters( 'kh_edu_context_strips', ( isset( $edu_trust['use_context_strips'] ) && '1' === $edu_trust['use_context_strips'] ) );
$kh_context_items      = array();
$kh_subpage_strips     = isset( $edu_trust['subpage_strips'] ) && is_array( $edu_trust['subpage_strips'] ) ? $edu_trust['subpage_strips'] : array();

if ( $kh_use_context_strips && ! is_page( 'education' ) ) {
	foreach ( array( 'study-in-japan', 'language-schools-in-japan', 'universities-in-japan', 'work-in-japan', 'about', 'services' ) as $kh_slug ) {
		if ( is_page( $kh_slug ) && ! empty( $kh_subpage_strips[ $kh_slug ] ) && is_array( $kh_subpage_strips[ $kh_slug ] ) ) {
			$kh_context_items = $kh_subpage_strips[ $kh_slug ];
			break;
		}
	}
}

$is_context_mode = ! empty( $kh_context_items );
$counters        = $is_context_mode
	? $kh_context_items
	: ( isset( $edu_trust['counters'] ) && is_array( $edu_trust['counters'] ) ? $edu_trust['counters'] : array() );
if ( empty( $counters ) ) {
	return;
}
?>
<section class="bg-white border-b border-slate-200/80 py-8 md:py-10" aria-label="Khakehashi Education Highlights">
	<div class="max-w-6xl mx-auto px-6">
		<div class="grid grid-cols-2 md:grid-cols-4 divide-y md:divide-y-0 md:divide-x divide-slate-200">
			<?php foreach ( $counters as $idx => $c ) : ?>
				<div class="px-4 py-4 md:py-2 text-center">
					<div class="<?php echo $is_context_mode ? 'text-xl sm:text-2xl md:text-[26px]' : 'text-3xl md:text-4xl kh-edu-counter'; ?> font-extrabold tracking-tight <?php echo ( $idx % 2 === 0 ) ? 'text-[#EC4724]' : 'text-[#5F849A]'; ?>"<?php echo $is_context_mode ? '' : ' data-target="' . esc_attr( $c['num'] ) . '"'; ?>>
						<?php echo esc_html( $c['num'] ); ?>
					</div>
					<div class="mt-1.5 text-xs md:text-[13px] font-semibold text-slate-600 uppercase tracking-wider">
						<?php echo esc_html( $c['label'] ); ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<script>
(function(){
	var els = document.querySelectorAll('.kh-edu-counter');
	if (!els.length || !('IntersectionObserver' in window)) return;
	if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

	function animateCounter(el) {
		var raw = el.getAttribute('data-target') || '';
		var match = raw.match(/^([\d,]+)(.*)$/);
		if (!match) return;
		var target = parseInt(match[1].replace(/,/g, ''), 10);
		var suffix = match[2] || '';
		if (isNaN(target) || target <= 0) return;

		var duration = 1100;
		var start = performance.now();
		function setNumText(str) {
			if (el.firstChild && el.firstChild.nodeType === 3) {
				el.firstChild.nodeValue = str;
			} else {
				el.textContent = str;
			}
		}
		function tick(now) {
			var p = Math.min((now - start) / duration, 1);
			var eased = 1 - Math.pow(1 - p, 3);
			var val = Math.floor(eased * target);
			setNumText(val.toLocaleString() + suffix);
			if (p < 1) requestAnimationFrame(tick);
			else setNumText(target.toLocaleString() + suffix);
		}
		requestAnimationFrame(tick);
	}

	var io = new IntersectionObserver(function(entries){
		entries.forEach(function(en){
			if (en.isIntersecting) {
				animateCounter(en.target);
				io.unobserve(en.target);
			}
		});
	}, { threshold: 0.25 });

	els.forEach(function(el){ io.observe(el); });
})();
</script>
