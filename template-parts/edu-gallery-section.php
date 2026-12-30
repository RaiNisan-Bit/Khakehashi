<?php
/**
 * Education Consultancy — Interactive Photo Gallery & Lightbox Section.
 *
 * Pulls from `edu_gallery` CPT (completely separate from Travel's `travel_gallery`).
 *
 * @package Khakehashi
 */

if ( ! defined( 'ABSPATH' ) || ! function_exists( 'kh_get_edu_gallery_items' ) ) {
	return;
}

$edu_vis = function_exists( 'kh_get_edu_trust_settings' ) ? kh_get_edu_trust_settings() : array();
if ( isset( $edu_vis['show_edu_gallery'] ) && '1' !== $edu_vis['show_edu_gallery'] ) {
	return;
}

$items = kh_get_edu_gallery_items( 16 );
if ( empty( $items ) ) {
	return;
}

$cats = array();
foreach ( $items as $it ) {
	if ( ! empty( $it['category'] ) ) {
		$cats[ $it['category'] ] = true;
	}
}
?>
<section id="edu-gallery" class="py-16 md:py-20 bg-slate-50 border-t border-slate-200" aria-label="Education Photo Gallery">
	<div class="max-w-7xl mx-auto px-6">
		<div class="text-center mb-10">
			<span class="inline-block text-xs font-bold uppercase tracking-widest text-[#EC4724] bg-orange-50 px-3 py-1 rounded-full">Campus &amp; Student Moments</span>
			<h2 class="mt-3 text-3xl md:text-4xl font-extrabold text-gray-900">Life at Khakehashi &amp; in Japan</h2>
			<p class="mt-2 text-gray-600 max-w-2xl mx-auto">Click any photo to view full size. Manage photos anytime in <strong>WP Admin &rarr; Education Gallery</strong>.</p>
		</div>

		<?php if ( count( $cats ) > 1 ) : ?>
			<div class="flex flex-wrap justify-center gap-2 mb-8">
				<button type="button" data-cat="all" class="kh-eg-filter px-4 py-1.5 rounded-full text-xs font-bold bg-[#EC4724] text-white cursor-pointer">All Photos</button>
				<?php foreach ( array_keys( $cats ) as $cat_name ) : ?>
					<button type="button" data-cat="<?php echo esc_attr( strtolower( $cat_name ) ); ?>" class="kh-eg-filter px-4 py-1.5 rounded-full text-xs font-bold bg-white border border-slate-200 text-slate-700 hover:border-[#EC4724] cursor-pointer"><?php echo esc_html( $cat_name ); ?></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-5">
			<?php foreach ( $items as $idx => $it ) : ?>
				<button type="button"
				        class="kh-eg-card group relative rounded-2xl overflow-hidden bg-white border border-slate-200 shadow-sm aspect-[4/3] text-left cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#EC4724]"
				        data-cat="<?php echo esc_attr( strtolower( $it['category'] ) ); ?>"
				        data-idx="<?php echo (int) $idx; ?>">
					<img src="<?php echo esc_url( $it['thumb_url'] ); ?>"
					     alt="<?php echo esc_attr( $it['title'] ); ?>"
					     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
					     loading="lazy" />
					<div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/10 to-transparent opacity-85 group-hover:opacity-100 transition-opacity flex flex-col justify-end p-3.5">
						<span class="inline-block self-start px-2 py-0.5 rounded-full bg-[#EC4724] text-white text-[9.5px] font-bold mb-1"><?php echo esc_html( $it['category'] ); ?></span>
						<div class="text-white font-bold text-xs sm:text-sm leading-snug line-clamp-2"><?php echo esc_html( $it['title'] ); ?></div>
					</div>
				</button>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- Education Gallery Lightbox -->
<div id="khEduLightbox" class="notranslate hidden fixed inset-0 z-[10010] bg-slate-950/90 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Photo preview">
	<button type="button" id="khEduLbClose" aria-label="Close" class="absolute top-4 right-5 text-white/80 hover:text-white text-3xl font-bold bg-transparent border-0 cursor-pointer">&times;</button>
	<button type="button" id="khEduLbPrev" aria-label="Previous photo" class="absolute left-3 sm:left-6 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 text-white text-xl font-bold border-0 cursor-pointer">&lsaquo;</button>
	<div class="max-w-4xl w-full flex flex-col items-center">
		<img id="khEduLbImg" src="" alt="" class="max-h-[76vh] w-auto max-w-full rounded-2xl shadow-2xl object-contain" />
		<div class="mt-3 text-center text-white px-4">
			<div id="khEduLbTitle" class="font-bold text-base"></div>
			<div id="khEduLbCap" class="text-xs text-slate-300 mt-1"></div>
		</div>
	</div>
	<button type="button" id="khEduLbNext" aria-label="Next photo" class="absolute right-3 sm:right-6 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 text-white text-xl font-bold border-0 cursor-pointer">&rsaquo;</button>
</div>

<script>
(function(){
	var items = <?php echo wp_json_encode( $items ); ?>;
	var filters = document.querySelectorAll('.kh-eg-filter');
	var cards = document.querySelectorAll('.kh-eg-card');
	var lb = document.getElementById('khEduLightbox');
	var lbImg = document.getElementById('khEduLbImg');
	var lbTitle = document.getElementById('khEduLbTitle');
	var lbCap = document.getElementById('khEduLbCap');
	var cur = 0;

	filters.forEach(function(btn){
		btn.addEventListener('click', function(){
			var c = btn.getAttribute('data-cat') || 'all';
			filters.forEach(function(b){
				var on = b === btn;
				b.className = on
					? 'kh-eg-filter px-4 py-1.5 rounded-full text-xs font-bold bg-[#EC4724] text-white cursor-pointer'
					: 'kh-eg-filter px-4 py-1.5 rounded-full text-xs font-bold bg-white border border-slate-200 text-slate-700 hover:border-[#EC4724] cursor-pointer';
			});
			cards.forEach(function(card){
				card.style.display = (c === 'all' || card.getAttribute('data-cat') === c) ? '' : 'none';
			});
		});
	});

	function show(idx) {
		if (!items.length || !lb) return;
		cur = (idx + items.length) % items.length;
		var it = items[cur];
		lbImg.src = it.full_url || it.thumb_url || '';
		lbImg.alt = it.title || '';
		lbTitle.textContent = it.title || '';
		lbCap.textContent = it.caption || '';
		lb.classList.remove('hidden');
	}

	cards.forEach(function(card){
		card.addEventListener('click', function(){
			show(parseInt(card.getAttribute('data-idx') || '0', 10));
		});
	});

	if (lb) {
		document.getElementById('khEduLbClose').addEventListener('click', function(){ lb.classList.add('hidden'); });
		document.getElementById('khEduLbPrev').addEventListener('click', function(){ show(cur - 1); });
		document.getElementById('khEduLbNext').addEventListener('click', function(){ show(cur + 1); });
		lb.addEventListener('click', function(e){ if (e.target === lb) lb.classList.add('hidden'); });
		document.addEventListener('keydown', function(e){
			if (lb.classList.contains('hidden')) return;
			if (e.key === 'Escape') lb.classList.add('hidden');
			if (e.key === 'ArrowLeft') show(cur - 1);
			if (e.key === 'ArrowRight') show(cur + 1);
		});
	}
})();
</script>
