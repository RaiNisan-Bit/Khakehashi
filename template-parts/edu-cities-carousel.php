<?php
/**
 * Education Consultancy — Dynamic Study Cities Carousel (`edu_city` CPT).
 *
 * Allows unlimited Japanese Study Cities to be managed via WP Admin → Study Cities
 * (zero ACF Pro needed). Gracefully falls back to existing Education page ACF fields
 * if no `edu_city` posts are published yet.
 *
 * @package Khakehashi
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

if ( ! defined( 'ABSPATH' ) || ! function_exists( 'kh_get_edu_trust_settings' ) ) {
	return;
}

$edu_trust = kh_get_edu_trust_settings();
if ( '1' !== $edu_trust['show_cities'] ) {
	return;
}

$theme_uri = get_template_directory_uri();
$q         = new WP_Query(
	array(
		'post_type'      => 'edu_city',
		'posts_per_page' => 24,
		'post_status'    => 'publish',
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'ASC' ),
	)
);

$cities = array();
if ( $q->have_posts() ) {
	while ( $q->have_posts() ) {
		$q->the_post();
		$desc = get_post_meta( get_the_ID(), '_kh_ec_desc', true );
		if ( '' === trim( (string) $desc ) ) {
			$desc = get_the_excerpt();
		}
		$cities[] = array(
			'name'  => get_the_title(),
			'tag'   => get_post_meta( get_the_ID(), '_kh_ec_tag', true ),
			'desc'  => (string) $desc,
			'image' => has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'medium_large' ) : ( $theme_uri . '/assets/tokyo-thumb.jpg' ),
		);
	}
	wp_reset_postdata();
}

// Graceful fallback to existing 4 ACF cities on the Education page if CPT is empty.
if ( empty( $cities ) && function_exists( 'kh_get_field' ) ) {
	$fallbacks = array(
		array( 'idx' => 1, 'name' => 'Tokyo',   'img' => $theme_uri . '/assets/tokyo-thumb.jpg' ),
		array( 'idx' => 2, 'name' => 'Osaka',   'img' => $theme_uri . '/assets/osaka-thumb.jpg' ),
		array( 'idx' => 3, 'name' => 'Kyoto',   'img' => $theme_uri . '/assets/kyoto-thumb.jpg' ),
		array( 'idx' => 4, 'name' => 'Fukuoka', 'img' => $theme_uri . '/assets/tokyo-hero.jpg' ),
	);
	foreach ( $fallbacks as $fb ) {
		$n = kh_get_field( 'city_name_' . $fb['idx'], false, '' );
		$d = kh_get_field( 'destination_paragraph_' . $fb['idx'], false, '' );
		$i = kh_get_field( 'city_image_' . $fb['idx'], false, '' );
		if ( is_array( $i ) && ! empty( $i['url'] ) ) {
			$i = $i['url'];
		}
		if ( '' !== $n || '' !== $d ) {
			$cities[] = array(
				'name'  => $n ?: $fb['name'],
				'tag'   => 'Japan Study Hub',
				'desc'  => $d,
				'image' => ( is_string( $i ) && '' !== $i ) ? $i : $fb['img'],
			);
		}
	}
}

if ( empty( $cities ) ) {
	return;
}

$section_title = function_exists( 'kh_get_field' ) ? kh_get_field( 'destination_title', false, 'Top Study Destinations in Japan' ) : 'Top Study Destinations in Japan';
$section_sub   = function_exists( 'kh_get_field' ) ? kh_get_field( 'destination_subheading', false, 'Explore popular Japanese cities where Nepali students study, work part-time, and build their careers.' ) : '';
?>
<section id="cities" class="bg-slate-50 py-16 border-b border-slate-200/70" aria-label="Study Destinations in Japan">
	<div class="max-w-7xl mx-auto px-6">
		<div class="text-center max-w-2xl mx-auto mb-10">
			<span class="inline-block text-xs font-bold uppercase tracking-widest text-[#EC4724] bg-orange-50 px-3 py-1 rounded-full">Study Destinations</span>
			<h2 class="mt-3 text-3xl md:text-4xl font-extrabold text-gray-900"><?php echo esc_html( $section_title ); ?></h2>
			<?php if ( '' !== $section_sub ) : ?>
				<p class="mt-2 text-gray-600 text-sm md:text-base"><?php echo esc_html( $section_sub ); ?></p>
			<?php endif; ?>
			<div class="mt-5 flex items-center justify-center gap-2">
				<button type="button" id="khCityPrev" aria-label="Previous cities" class="w-10 h-10 rounded-full border border-slate-200 bg-white text-slate-700 hover:border-[#EC4724] hover:text-[#EC4724] flex items-center justify-center transition shadow-sm cursor-pointer">
					<i class="fa-solid fa-chevron-left text-xs" aria-hidden="true"></i>
				</button>
				<button type="button" id="khCityNext" aria-label="Next cities" class="w-10 h-10 rounded-full border border-slate-200 bg-white text-slate-700 hover:border-[#EC4724] hover:text-[#EC4724] flex items-center justify-center transition shadow-sm cursor-pointer">
					<i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i>
				</button>
			</div>
		</div>

		<div id="khCityTrack" class="flex gap-6 overflow-x-auto scroll-smooth snap-x snap-mandatory pb-4" style="scrollbar-width:none;-ms-overflow-style:none;">
			<?php foreach ( $cities as $city ) : ?>
				<div class="snap-start shrink-0 w-[82vw] sm:w-[290px] lg:w-[285px] group bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col">
					<div class="relative h-44 overflow-hidden bg-slate-100">
						<img src="<?php echo esc_url( $city['image'] ); ?>" alt="<?php echo esc_attr( $city['name'] ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
						<?php if ( ! empty( $city['tag'] ) ) : ?>
							<span class="absolute top-3 left-3 text-[11px] font-bold bg-white/95 text-[#5F849A] px-2.5 py-1 rounded-full shadow-sm">
								<?php echo esc_html( $city['tag'] ); ?>
							</span>
						<?php endif; ?>
					</div>
					<div class="p-5 flex-1 flex flex-col">
						<h3 class="text-lg font-bold text-gray-900 group-hover:text-[#EC4724] transition"><?php echo esc_html( $city['name'] ); ?></h3>
						<?php if ( ! empty( $city['desc'] ) ) : ?>
							<p class="mt-2 text-gray-600 text-sm leading-relaxed line-clamp-3"><?php echo esc_html( $city['desc'] ); ?></p>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<script>
(function(){
	var t = document.getElementById('khCityTrack');
	if (!t) return;
	var p = document.getElementById('khCityPrev');
	var n = document.getElementById('khCityNext');
	if (p) p.addEventListener('click', function(){ t.scrollBy({ left: -310, behavior: 'smooth' }); });
	if (n) n.addEventListener('click', function(){
		if (t.scrollLeft + t.clientWidth >= t.scrollWidth - 20) t.scrollTo({ left: 0, behavior: 'smooth' });
		else t.scrollBy({ left: 310, behavior: 'smooth' });
	});
})();
</script>
