<?php
/**
 * Full photo gallery page template with interactive category filtering and lightbox previews (slug: "gallery").
 *
 * @package Khakehashi_Educational_Tours
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

include( get_template_directory() . '/headertravel.php' );

$items      = function_exists( 'kh_get_gallery_items' ) ? kh_get_gallery_items( 60 ) : array();
$items      = is_array( $items ) ? $items : array();
$categories = array();

foreach ( $items as $item ) {
	$cat = isset( $item['category'] ) ? trim( (string) $item['category'] ) : '';
	if ( '' !== $cat && ! in_array( $cat, $categories, true ) ) {
		$categories[] = $cat;
	}
}
?>
<div id="primary" class="content-area w-full m-0 p-0">
<main id="main" class="site-main w-full m-0 p-0 kh-page">

	<!-- === SECTION: Hero === -->
	<section class="pt-32 pb-16 px-[5%] bg-offwhite text-center">
		<div class="max-w-3xl mx-auto">
			<p class="text-[11px] font-bold uppercase tracking-[3px] text-brand mb-3">Photo Gallery</p>
			<h1 class="font-playfair font-bold text-navy leading-[1.15] mb-4" style="font-size:clamp(34px,5vw,56px);">Moments from Japan</h1>
			<p class="text-[16px] text-muted leading-[1.8] max-w-2xl mx-auto">Explore cultural landmarks, student workshops, and educational tour highlights across Japan. Click any photo to view it in full detail.</p>
		</div>
	</section>

	<!-- === SECTION: Gallery Grid & Category Filters === -->
	<section class="py-14 md:py-20 px-[5%] bg-white">
		<div class="max-w-7xl mx-auto">
			<?php if ( empty( $items ) ) : ?>
				<div class="kh-card p-10 text-center max-w-xl mx-auto">
					<div class="kh-icon-badge w-12 h-12 mx-auto mb-4">
						<i class="fa-regular fa-images text-lg" aria-hidden="true"></i>
					</div>
					<h2 class="font-playfair text-2xl font-bold text-navy mb-2">Gallery updates coming soon</h2>
					<p class="text-[14px] text-muted leading-[1.7] mb-6">We are curating our latest educational tour highlights. In the meantime, explore our featured destinations across Japan.</p>
					<a href="<?php echo esc_url( home_url( '/destinations/' ) ); ?>" class="kh-btn kh-btn-primary">
						Explore Destinations <i class="fa-solid fa-arrow-right text-sm" aria-hidden="true"></i>
					</a>
				</div>
			<?php else : ?>
				<?php if ( ! empty( $categories ) ) : ?>
					<div class="flex flex-wrap items-center justify-center gap-2.5 mb-10" role="group" aria-label="Filter photos by category" data-kh-gallery-filters>
						<button
							type="button"
							class="kh-gallery-pill px-4 py-2 rounded-full text-[13px] font-semibold border transition-all cursor-pointer bg-navy text-white border-navy"
							data-filter="all"
							aria-pressed="true">
							All
						</button>
						<?php foreach ( $categories as $cat ) : ?>
							<button
								type="button"
								class="kh-gallery-pill px-4 py-2 rounded-full text-[13px] font-semibold border transition-all cursor-pointer bg-offwhite text-navy border-mgray hover:border-brand hover:text-brand"
								data-filter="<?php echo esc_attr( strtolower( $cat ) ); ?>"
								aria-pressed="false">
								<?php echo esc_html( $cat ); ?>
							</button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" data-kh-gallery-grid>
					<?php foreach ( $items as $item ) : ?>
						<?php
						$title     = isset( $item['title'] ) ? (string) $item['title'] : '';
						$caption   = isset( $item['caption'] ) ? (string) $item['caption'] : '';
						$thumb_url = isset( $item['thumb_url'] ) ? (string) $item['thumb_url'] : '';
						$full_url  = isset( $item['full_url'] ) && '' !== $item['full_url'] ? (string) $item['full_url'] : $thumb_url;
						$alt       = isset( $item['alt'] ) && '' !== $item['alt'] ? (string) $item['alt'] : $title;
						$cat       = isset( $item['category'] ) ? trim( (string) $item['category'] ) : '';

						if ( '' === $thumb_url && '' === $full_url ) {
							continue;
						}
						?>
						<button
							type="button"
							class="kh-lightbox-trigger relative block rounded-2xl overflow-hidden group text-left shadow-sm hover:shadow-[0_16px_40px_rgba(13,34,64,0.16)] transition-all"
							data-lightbox-group="full-gallery"
							data-category="<?php echo esc_attr( strtolower( $cat ) ); ?>"
							data-full="<?php echo esc_url( $full_url ); ?>"
							data-title="<?php echo esc_attr( $title ); ?>"
							data-caption="<?php echo esc_attr( $caption ); ?>"
							data-alt="<?php echo esc_attr( $alt ); ?>"
							aria-label="<?php echo esc_attr( 'View larger photo: ' . ( '' !== $title ? $title : $alt ) ); ?>">
							<img
								src="<?php echo esc_url( $thumb_url ? $thumb_url : $full_url ); ?>"
								alt="<?php echo esc_attr( $alt ); ?>"
								loading="lazy"
								decoding="async"
								class="w-full h-[260px] object-cover transform transition-transform duration-500 group-hover:scale-105">
							<div class="absolute inset-0 bg-gradient-to-t from-navy/85 via-navy/25 to-transparent transition-opacity duration-300 pointer-events-none"></div>
							<div class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 text-navy flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 shadow-sm pointer-events-none">
								<i class="fa-solid fa-expand text-xs" aria-hidden="true"></i>
							</div>
							<div class="absolute bottom-3.5 left-4 right-4 text-white pointer-events-none">
								<?php if ( '' !== $cat ) : ?>
									<span class="inline-block text-[10px] font-bold uppercase tracking-[1.5px] bg-white/20 backdrop-blur-sm text-white px-2.5 py-0.5 rounded-full mb-1.5"><?php echo esc_html( $cat ); ?></span>
								<?php endif; ?>
								<?php if ( '' !== $title ) : ?>
									<div class="font-playfair font-semibold text-[18px] leading-snug"><?php echo esc_html( $title ); ?></div>
								<?php endif; ?>
							</div>
						</button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- === SECTION: Final CTA === -->
	<section class="py-16 md:py-20 px-[5%] bg-offwhite">
		<div class="max-w-5xl mx-auto bg-navy rounded-3xl p-8 md:p-12 text-center text-white shadow-[0_20px_60px_rgba(13,34,64,0.18)]">
			<p class="text-[11px] font-bold uppercase tracking-[3px] text-white/70 mb-3">Start Planning</p>
			<h2 class="font-playfair font-bold text-white mb-4" style="font-size:clamp(26px,4vw,42px);">Bring Japan&rsquo;s classrooms to your students</h2>
			<p class="text-white/75 text-[15px] leading-[1.8] max-w-xl mx-auto mb-8">Work with our educational tour team to build a safe, curriculum-aligned itinerary tailored for your school group.</p>
			<div class="flex flex-wrap items-center justify-center gap-3.5">
				<a href="<?php echo esc_url( home_url( '/plan-your-tour/' ) ); ?>" class="kh-btn bg-white text-navy hover:bg-brand hover:text-white">
					Plan Your Tour <i class="fa-solid fa-arrow-right text-sm" aria-hidden="true"></i>
				</a>
				<a href="<?php echo esc_url( home_url( '/destinations/' ) ); ?>" class="kh-btn border border-white/25 text-white hover:bg-white/10">
					Explore Destinations
				</a>
			</div>
		</div>
	</section>

</main>
</div>

<script>
(function(){
	var filterBar = document.querySelector('[data-kh-gallery-filters]');
	var grid = document.querySelector('[data-kh-gallery-grid]');
	if(!filterBar || !grid){ return; }

	var pills = filterBar.querySelectorAll('.kh-gallery-pill');
	var cards = grid.querySelectorAll('.kh-lightbox-trigger');

	function setActive(activePill){
		pills.forEach(function(pill){
			var isSelected = pill === activePill;
			pill.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
			if(isSelected){
				pill.classList.add('bg-navy', 'text-white', 'border-navy');
				pill.classList.remove('bg-offwhite', 'text-navy', 'border-mgray');
			} else {
				pill.classList.remove('bg-navy', 'text-white', 'border-navy');
				pill.classList.add('bg-offwhite', 'text-navy', 'border-mgray');
			}
		});
	}

	filterBar.addEventListener('click', function(e){
		var pill = e.target.closest('.kh-gallery-pill');
		if(!pill){ return; }
		var selected = pill.getAttribute('data-filter') || 'all';
		setActive(pill);

		cards.forEach(function(card){
			var cardCat = card.getAttribute('data-category') || '';
			var show = (selected === 'all' || cardCat === selected);
			card.classList.toggle('hidden', !show);
		});
	});
})();
</script>

<?php get_footer( 'travel' ); ?>
