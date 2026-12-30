<?php
/**
 * Education Consultancy — Continuous Seamless Auto-Scroll Student Testimonials Carousel.
 *
 * Pulls strictly from Education's `testimonial` CPT (separate from Travel's `travel_testimonial`).
 * Glides smoothly & infinitely via requestAnimationFrame, pauses on hover, and supports Prev/Next buttons.
 *
 * @package Khakehashi
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

if ( ! defined( 'ABSPATH' ) || ! function_exists( 'kh_get_edu_trust_settings' ) ) {
	return;
}

$edu_trust = kh_get_edu_trust_settings();
if ( '1' !== $edu_trust['show_testimonials'] ) {
	return;
}

$theme_uri = get_template_directory_uri();
$q         = new WP_Query(
	array(
		'post_type'      => 'testimonial',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'orderby'        => 'date',
		'order'          => 'DESC',
	)
);

$items = array();
if ( $q->have_posts() ) {
	while ( $q->have_posts() ) {
		$q->the_post();
		$quote = kh_get_field( 'testimonial_text', false, '' );
		if ( '' === $quote ) {
			$quote = wp_strip_all_tags( get_the_content() );
		}
		if ( '' === trim( (string) $quote ) ) {
			continue;
		}
		$name = kh_get_field( 'student_name', false, '' ) ?: get_the_title();
		$uni  = kh_get_field( 'student_university', false, '' ) ?: kh_get_field( 'university', false, 'Japan Student' );
		$img  = kh_get_field( 'student_photo', false, '' );
		if ( is_array( $img ) && ! empty( $img['url'] ) ) {
			$photo = $img['url'];
		} elseif ( is_numeric( $img ) ) {
			$photo = wp_get_attachment_image_url( (int) $img, 'thumbnail' );
		} elseif ( is_string( $img ) && '' !== $img ) {
			$photo = $img;
		} elseif ( has_post_thumbnail() ) {
			$photo = get_the_post_thumbnail_url( get_the_ID(), 'thumbnail' );
		} else {
			$photo = $theme_uri . '/assets/who.jpg';
		}

		$items[] = array(
			'quote' => trim( (string) $quote ),
			'name'  => (string) $name,
			'uni'   => (string) $uni,
			'photo' => (string) $photo,
		);
	}
	wp_reset_postdata();
}

if ( empty( $items ) ) {
	return;
}

// Duplicate enough times so seamless infinite scroll works smoothly even with 2-4 testimonials.
$loop_items = $items;
while ( count( $loop_items ) < 6 ) {
	$loop_items = array_merge( $loop_items, $items );
}
$double_items = array_merge( $loop_items, $loop_items );
?>
<section class="py-16 bg-white overflow-hidden border-b border-slate-100" aria-label="Student Testimonials Carousel">
	<div class="max-w-7xl mx-auto px-6 text-center mb-10">
		<span class="inline-block text-xs font-bold uppercase tracking-widest text-[#EC4724] bg-orange-50 px-3 py-1 rounded-full">Student Voices</span>
		<h2 class="mt-3 text-3xl md:text-4xl font-extrabold text-gray-900">What Our Students Say</h2>
		<div class="mt-5 flex items-center justify-center gap-3">
			<button type="button" id="khEduTestPrev" aria-label="Previous testimonials" class="w-10 h-10 rounded-full border border-slate-200 bg-white text-slate-700 hover:border-[#EC4724] hover:text-[#EC4724] flex items-center justify-center transition shadow-sm cursor-pointer">
				<i class="fa-solid fa-chevron-left text-xs" aria-hidden="true"></i>
			</button>
			<button type="button" id="khEduTestNext" aria-label="Next testimonials" class="w-10 h-10 rounded-full border border-slate-200 bg-white text-slate-700 hover:border-[#EC4724] hover:text-[#EC4724] flex items-center justify-center transition shadow-sm cursor-pointer">
				<i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i>
			</button>
		</div>
	</div>

	<div class="relative w-full overflow-hidden">
		<div id="khEduTestTrack" class="flex gap-6 overflow-x-auto pb-4 px-6" style="scrollbar-width:none;-ms-overflow-style:none;">
			<?php foreach ( $double_items as $it ) : ?>
				<article
					class="kh-story-card shrink-0 w-[85vw] sm:w-[340px] lg:w-[370px] bg-slate-50 border border-slate-200/90 rounded-2xl p-6 flex flex-col justify-between shadow-sm hover:shadow-md hover:border-[#EC4724]/40 transition cursor-pointer"
					data-name="<?php echo esc_attr( $it['name'] ); ?>"
					data-uni="<?php echo esc_attr( $it['uni'] ); ?>"
					data-photo="<?php echo esc_url( $it['photo'] ); ?>"
					data-quote="<?php echo esc_attr( $it['quote'] ); ?>">
					<div>
						<div class="text-[#EA7A1C] text-xs mb-3" aria-hidden="true">
							<i class="fa-solid fa-star"></i>
							<i class="fa-solid fa-star"></i>
							<i class="fa-solid fa-star"></i>
							<i class="fa-solid fa-star"></i>
							<i class="fa-solid fa-star"></i>
						</div>
						<p class="text-gray-700 text-sm leading-relaxed italic">
							&ldquo;<?php echo esc_html( wp_trim_words( $it['quote'], 32, '...' ) ); ?>&rdquo;
						</p>
					</div>
					<div class="flex items-center justify-between gap-3 mt-5 pt-4 border-t border-slate-200">
						<div class="flex items-center gap-3 min-w-0">
							<img src="<?php echo esc_url( $it['photo'] ); ?>" alt="<?php echo esc_attr( $it['name'] ); ?>" class="w-11 h-11 rounded-full object-cover shrink-0 border border-white shadow-sm" loading="lazy">
							<div class="min-w-0">
								<div class="font-bold text-gray-900 text-sm truncate"><?php echo esc_html( $it['name'] ); ?></div>
								<div class="text-xs text-[#5F849A] font-medium truncate"><?php echo esc_html( $it['uni'] ); ?></div>
							</div>
						</div>
						<span class="text-[11px] font-bold text-[#EC4724] shrink-0">Read &rarr;</span>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- Full Story Popup Modal -->
<div id="khStoryModal" class="hidden fixed inset-0 z-[10000] bg-black/55 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="khStoryModalName">
	<div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full p-6 md:p-8 text-slate-800 relative">
		<button type="button" id="khStoryModalClose" aria-label="Close" class="absolute top-4 right-4 text-slate-400 hover:text-slate-700 text-2xl leading-none font-bold">&times;</button>
		<div class="flex items-center gap-4 mb-5">
			<img id="khStoryModalImg" src="" alt="" class="w-14 h-14 rounded-full object-cover border-2 border-[#EC4724]/30 shadow-sm shrink-0">
			<div>
				<h3 id="khStoryModalName" class="text-lg font-extrabold text-slate-900"></h3>
				<p id="khStoryModalUni" class="text-xs font-semibold text-[#5F849A]"></p>
			</div>
		</div>
		<p id="khStoryModalQuote" class="text-sm md:text-base text-slate-700 leading-relaxed italic"></p>
	</div>
</div>
<script>
(function(){
	var track = document.getElementById('khEduTestTrack');
	if (!track) return;
	var prev = document.getElementById('khEduTestPrev');
	var next = document.getElementById('khEduTestNext');
	var paused = false;
	var speed = 0.65; // smooth px per frame (~40px/sec)
	var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	function halfWidth() {
		return track.scrollWidth / 2;
	}

	// Start in the middle so Left -> Right scroll is immediately seamless (exact opposite of Partners Right -> Left).
	var pos = halfWidth();
	track.scrollLeft = pos;

	function tick() {
		if (!paused && !document.hidden && !reducedMotion) {
			pos -= speed;
			if (pos <= 1) {
				pos += halfWidth();
			}
			track.scrollLeft = pos;
		}
		requestAnimationFrame(tick);
	}

	track.addEventListener('mouseenter', function(){ paused = true; });
	track.addEventListener('mouseleave', function(){ pos = track.scrollLeft; paused = false; });
	track.addEventListener('touchstart', function(){ paused = true; }, { passive: true });
	track.addEventListener('touchend', function(){ setTimeout(function(){ pos = track.scrollLeft; paused = false; }, 1500); }, { passive: true });

	if (prev) prev.addEventListener('click', function(){
		paused = true;
		if (track.scrollLeft < 380) track.scrollLeft += halfWidth();
		track.scrollBy({ left: -380, behavior: 'smooth' });
		setTimeout(function(){ pos = track.scrollLeft; paused = false; }, 1200);
	});
	if (next) next.addEventListener('click', function(){
		paused = true;
		track.scrollBy({ left: 380, behavior: 'smooth' });
		setTimeout(function(){
			if (track.scrollLeft >= halfWidth()) track.scrollLeft -= halfWidth();
			pos = track.scrollLeft;
			paused = false;
		}, 1200);
	});

	if (!reducedMotion) {
		requestAnimationFrame(tick);
	}

	// Full Story Modal
	var sModal = document.getElementById('khStoryModal');
	var sClose = document.getElementById('khStoryModalClose');
	if (sModal) {
		function closeStoryModal() { sModal.classList.add('hidden'); }
		track.addEventListener('click', function(e){
			var card = e.target.closest('.kh-story-card');
			if (!card) return;
			var nameEl = document.getElementById('khStoryModalName');
			var uniEl = document.getElementById('khStoryModalUni');
			var imgEl = document.getElementById('khStoryModalImg');
			var quoteEl = document.getElementById('khStoryModalQuote');
			if (nameEl) nameEl.textContent = card.dataset.name || '';
			if (uniEl) uniEl.textContent = card.dataset.uni || '';
			if (imgEl) { imgEl.src = card.dataset.photo || ''; imgEl.alt = card.dataset.name || ''; }
			if (quoteEl) quoteEl.textContent = '“' + (card.dataset.quote || '') + '”';
			sModal.classList.remove('hidden');
		});
		if (sClose) sClose.addEventListener('click', closeStoryModal);
		sModal.addEventListener('click', function(e){ if (e.target === sModal) closeStoryModal(); });
		document.addEventListener('keydown', function(e){ if (e.key === 'Escape' && !sModal.classList.contains('hidden')) closeStoryModal(); });
	}
})();
</script>
