<?php
/**
 * Education Consultancy — Japanese Language Classes Carousel (JLPT / NAT / JFT-Basic).
 *
 * Clicking "Book Free Demo Class" opens a clean dual WhatsApp selector (WhatsApp Business
 * & WhatsApp) with a dynamic pre-filled message containing the exact selected course details.
 *
 * @package Khakehashi
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

if ( ! defined( 'ABSPATH' ) || ! function_exists( 'kh_get_edu_trust_settings' ) ) {
	return;
}

$edu_trust = kh_get_edu_trust_settings();
if ( '1' !== $edu_trust['show_language_classes'] ) {
	return;
}

$classes = isset( $edu_trust['lang_classes'] ) && is_array( $edu_trust['lang_classes'] ) ? $edu_trust['lang_classes'] : array();
if ( empty( $classes ) ) {
	return;
}
?>
<style>
	#language-classes {
		font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
		-webkit-font-smoothing: antialiased;
	}
	#language-classes .kh-cls-card {
		background: #ffffff;
		border: 1px solid #e2e8f0;
		border-radius: 18px;
		box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
		transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
	}
	#language-classes .kh-cls-card:hover {
		transform: translateY(-3px);
		border-color: rgba(236, 71, 36, 0.45);
		box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
	}
</style>
<section id="language-classes" class="py-16 bg-slate-50/70 scroll-mt-24 border-b border-slate-100" aria-label="Japanese Language Classes">
	<div class="max-w-7xl mx-auto px-6">
		<div class="text-center max-w-2xl mx-auto mb-10">
			<span class="inline-block text-[11px] font-bold uppercase tracking-[0.14em] text-[#EC4724] bg-orange-50 border border-orange-100 px-3.5 py-1.5 rounded-full">
				<?php echo esc_html( $edu_trust['lang_badge'] ); ?>
			</span>
			<h2 class="mt-3 text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight">
				<?php echo esc_html( $edu_trust['lang_heading'] ); ?>
			</h2>
			<p class="mt-2.5 text-slate-600 text-[15px] font-normal leading-relaxed">
				<?php echo esc_html( $edu_trust['lang_subheading'] ); ?>
			</p>
			<div class="mt-5 flex items-center justify-center gap-2">
				<button type="button" id="khCoursePrev" aria-label="Previous courses" class="w-10 h-10 rounded-full border border-slate-200 bg-white text-slate-700 hover:border-[#EC4724] hover:text-[#EC4724] flex items-center justify-center transition shadow-sm cursor-pointer">
					<i class="fa-solid fa-chevron-left text-xs" aria-hidden="true"></i>
				</button>
				<button type="button" id="khCourseNext" aria-label="Next courses" class="w-10 h-10 rounded-full border border-slate-200 bg-white text-slate-700 hover:border-[#EC4724] hover:text-[#EC4724] flex items-center justify-center transition shadow-sm cursor-pointer">
					<i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i>
				</button>
			</div>
		</div>

		<div id="khCourseTrack" class="flex gap-5 overflow-x-auto scroll-smooth snap-x snap-mandatory pb-4 pt-1" style="scrollbar-width:none;-ms-overflow-style:none;">
			<?php foreach ( $classes as $cls ) :
				$is_online    = false !== stripos( ( $cls['shift'] ?? '' ) . ' ' . ( $cls['status'] ?? '' ), 'online' );
				$course_label = trim( ( $cls['level'] ?? '' ) . ' — ' . ( $cls['title'] ?? '' ), ' —' );
				$course_msg   = sprintf(
					'Hello Khakehashi! I would like to book a Free Demo Class for %s (Duration: %s, Shift: %s). Please share seat availability.',
					$course_label,
					$cls['duration'] ?? 'Standard',
					$cls['shift'] ?? 'Flexible'
				);
				?>
				<div class="kh-cls-card snap-start shrink-0 w-[82vw] sm:w-[290px] lg:w-[280px] flex flex-col justify-between p-6">
					<div>
						<div class="flex items-center justify-between gap-2 mb-4">
							<span class="inline-block text-[11px] font-bold uppercase tracking-wider text-white <?php echo $is_online ? 'bg-indigo-600' : 'bg-[#5F849A]'; ?> px-3 py-1 rounded-lg">
								<?php echo esc_html( $cls['level'] ); ?>
							</span>
							<?php if ( ! empty( $cls['status'] ) ) : ?>
								<span class="inline-block text-[11px] font-semibold <?php echo $is_online ? 'text-indigo-700 bg-indigo-50' : 'text-[#EC4724] bg-orange-50'; ?> px-2.5 py-1 rounded-full">
									<?php echo esc_html( $cls['status'] ); ?>
								</span>
							<?php endif; ?>
						</div>

						<div class="flex items-center gap-2 text-slate-900">
							<i class="fa-regular fa-clock text-[#EC4724] text-base shrink-0" aria-hidden="true"></i>
							<h3 class="text-[20px] font-extrabold tracking-tight leading-tight">
								<?php echo esc_html( $cls['title'] ); ?>
							</h3>
						</div>

						<div class="mt-3.5 space-y-2 text-[13.5px] font-medium text-slate-700">
							<?php if ( ! empty( $cls['shift'] ) ) : ?>
								<div class="flex items-center gap-2">
									<i class="fa-solid <?php echo $is_online ? 'fa-laptop text-indigo-600' : 'fa-chalkboard-user text-[#5F849A]'; ?> w-4 text-center text-xs" aria-hidden="true"></i>
									<span><?php echo esc_html( $cls['shift'] ); ?></span>
								</div>
							<?php endif; ?>
							<?php if ( ! empty( $cls['duration'] ) ) : ?>
								<div class="flex items-center gap-2">
									<i class="fa-regular fa-calendar text-slate-400 w-4 text-center text-xs" aria-hidden="true"></i>
									<span>Duration: <strong class="font-semibold text-slate-900"><?php echo esc_html( $cls['duration'] ); ?></strong></span>
								</div>
							<?php endif; ?>
						</div>

						<?php if ( ! empty( $cls['highlights'] ) ) : ?>
							<p class="mt-4 text-[13px] font-normal text-slate-600 leading-[1.6] border-t border-slate-100 pt-3.5">
								<?php echo esc_html( $cls['highlights'] ); ?>
							</p>
						<?php endif; ?>
					</div>

					<div class="mt-5">
						<button type="button"
							class="kh-demo-wa-trigger w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-[#EC4724] text-white text-[13.5px] font-bold tracking-wide hover:bg-[#d96910] transition cursor-pointer shadow-sm"
							data-course="<?php echo esc_attr( $course_label ); ?>"
							data-msg="<?php echo esc_attr( $course_msg ); ?>">
							<i class="fa-brands fa-whatsapp text-base" aria-hidden="true"></i>
							<span><?php echo esc_html( $edu_trust['lang_cta_text'] ); ?></span>
						</button>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<?php if ( ! empty( $edu_trust['lang_intake_note'] ) ) :
			$general_msg = 'Hello Khakehashi! I would like to book a Free Demo Class for Japanese Language Classes in Kathmandu. Please share the upcoming Morning/Day/Evening batch timings.';
			?>
			<div class="mt-8 bg-gradient-to-r from-[#5F849A] to-[#3f6277] text-white rounded-2xl p-6 flex flex-col md:flex-row items-center justify-between gap-4 shadow-md">
				<div class="flex items-center gap-4">
					<div class="w-11 h-11 rounded-xl bg-white/15 flex items-center justify-center text-xl shrink-0">
						<i class="fa-solid fa-graduation-cap" aria-hidden="true"></i>
					</div>
					<p class="text-sm md:text-base font-medium leading-relaxed">
						<?php echo esc_html( $edu_trust['lang_intake_note'] ); ?>
					</p>
				</div>
				<button type="button"
					class="kh-demo-wa-trigger shrink-0 bg-white text-[#5F849A] hover:bg-orange-50 hover:text-[#EC4724] font-bold text-sm px-6 py-3 rounded-xl shadow transition inline-flex items-center gap-2 cursor-pointer"
					data-course="Japanese Language Demo Class"
					data-msg="<?php echo esc_attr( $general_msg ); ?>">
					<i class="fa-brands fa-whatsapp text-base text-green-600" aria-hidden="true"></i>
					<span><?php echo esc_html( $edu_trust['lang_cta_text'] ); ?></span>
				</button>
			</div>
		<?php endif; ?>
	</div>
</section>

<!-- Dual WhatsApp Selector Modal (WhatsApp Business + WhatsApp) -->
<div id="khDemoWaModal" class="hidden fixed inset-0 z-[10000] bg-black/55 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="khDemoWaTitle">
	<div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 text-slate-800 relative">
		<button type="button" id="khDemoWaClose" aria-label="Close" class="absolute top-4 right-4 text-slate-400 hover:text-slate-700 text-2xl leading-none font-bold">&times;</button>
		<div class="flex items-center gap-3 mb-3">
			<div class="w-10 h-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center text-xl shrink-0">
				<i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
			</div>
			<div>
				<h3 id="khDemoWaTitle" class="text-lg font-extrabold text-slate-900">Book Your Free Demo Class</h3>
				<p id="khDemoWaCourse" class="text-xs font-semibold text-[#EC4724]"></p>
			</div>
		</div>
		<p class="text-xs text-slate-600 mb-4">Choose either WhatsApp number below — your selected course inquiry message is pre-filled automatically:</p>

		<div class="space-y-3">
			<a id="khDemoWaBizLink" href="#" target="_blank" rel="noopener noreferrer" class="w-full flex items-center justify-between gap-3 px-4 py-3.5 rounded-xl bg-green-600 hover:bg-green-700 text-white font-bold text-sm shadow transition">
				<span class="flex items-center gap-2.5">
					<i class="fa-brands fa-whatsapp text-xl" aria-hidden="true"></i>
					<span>WhatsApp Business<span class="block text-[11px] font-normal text-green-100">+977 9768582326</span></span>
				</span>
				<span aria-hidden="true">&rarr;</span>
			</a>

			<a id="khDemoWaPersonalLink" href="#" target="_blank" rel="noopener noreferrer" class="w-full flex items-center justify-between gap-3 px-4 py-3.5 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white font-bold text-sm shadow transition">
				<span class="flex items-center gap-2.5">
					<i class="fa-brands fa-whatsapp text-xl" aria-hidden="true"></i>
					<span>WhatsApp (Direct Counseling)<span class="block text-[11px] font-normal text-emerald-100">+977 9808628698</span></span>
				</span>
				<span aria-hidden="true">&rarr;</span>
			</a>
		</div>
	</div>
</div>

<script>
(function(){
	var t = document.getElementById('khCourseTrack');
	if (t) {
		var p = document.getElementById('khCoursePrev');
		var n = document.getElementById('khCourseNext');
		if (p) p.addEventListener('click', function(){ t.scrollBy({ left: -320, behavior: 'smooth' }); });
		if (n) n.addEventListener('click', function(){
			if (t.scrollLeft + t.clientWidth >= t.scrollWidth - 20) t.scrollTo({ left: 0, behavior: 'smooth' });
			else t.scrollBy({ left: 320, behavior: 'smooth' });
		});
	}

	var modal = document.getElementById('khDemoWaModal');
	var closeBtn = document.getElementById('khDemoWaClose');
	var courseEl = document.getElementById('khDemoWaCourse');
	var bizLink = document.getElementById('khDemoWaBizLink');
	var personalLink = document.getElementById('khDemoWaPersonalLink');

	if (!modal || modal.dataset.khBound === '1') return;
	modal.dataset.khBound = '1';

	document.addEventListener('click', function(e){
		var btn = e.target.closest('.kh-demo-wa-trigger');
		if (!btn) return;
		e.preventDefault();
		var course = btn.getAttribute('data-course') || 'Japanese Language Class';
		var msg = btn.getAttribute('data-msg') || ('Hello Khakehashi! I would like to book a Free Demo Class for ' + course + '.');
		var encoded = encodeURIComponent(msg);

		if (courseEl) courseEl.textContent = course;
		if (bizLink) bizLink.href = 'https://wa.me/9779768582326?text=' + encoded;
		if (personalLink) personalLink.href = 'https://wa.me/9779808628698?text=' + encoded;
		modal.classList.remove('hidden');
	});

	function closeModal() { modal.classList.add('hidden'); }
	if (closeBtn) closeBtn.addEventListener('click', closeModal);
	modal.addEventListener('click', function(e){ if (e.target === modal) closeModal(); });
	document.addEventListener('keydown', function(e){ if (e.key === 'Escape') closeModal(); });
})();
</script>
