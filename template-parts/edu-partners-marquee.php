<?php
/**
 * Education Consultancy — Partner Schools, Universities & SSW Employers Marquee.
 *
 * Pulls from `edu_partner` CPT (completely separate from Travel's `travel_partner`).
 *
 * @package Khakehashi
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

if ( ! defined( 'ABSPATH' ) || ! function_exists( 'kh_get_edu_trust_settings' ) ) {
	return;
}

$edu_trust = kh_get_edu_trust_settings();
if ( '1' !== $edu_trust['show_partners'] ) {
	return;
}

$q = new WP_Query(
	array(
		'post_type'      => 'edu_partner',
		'posts_per_page' => 24,
		'post_status'    => 'publish',
		'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
	)
);

$partners = array();
if ( $q->have_posts() ) {
	while ( $q->have_posts() ) {
		$q->the_post();
		$partners[] = array(
			'name'     => get_the_title(),
			'category' => get_post_meta( get_the_ID(), '_kh_ep_category', true ) ?: 'Partner Institution',
			'city'     => get_post_meta( get_the_ID(), '_kh_ep_city', true ) ?: 'Japan',
			'url'      => get_post_meta( get_the_ID(), '_kh_ep_url', true ),
			'logo'     => has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'medium' ) : '',
		);
	}
	wp_reset_postdata();
}

if ( empty( $partners ) ) {
	$partners = array(
		array( 'name' => 'Tokyo Language Academy',   'category' => 'Japanese Language School', 'city' => 'Tokyo',   'url' => '', 'logo' => '' ),
		array( 'name' => 'Osaka International Edu',  'category' => 'Japanese Language School', 'city' => 'Osaka',   'url' => '', 'logo' => '' ),
		array( 'name' => 'Kyoto Career Institute',   'category' => 'University Partner',       'city' => 'Kyoto',   'url' => '', 'logo' => '' ),
		array( 'name' => 'Fukuoka Tech Institute',   'category' => 'University Partner',       'city' => 'Fukuoka', 'url' => '', 'logo' => '' ),
		array( 'name' => 'Nagoya SSW Care Network',  'category' => 'SSW Employer Partner',     'city' => 'Nagoya',  'url' => '', 'logo' => '' ),
	);
}
?>
<section class="py-16 bg-slate-50 border-y border-slate-200 overflow-hidden" aria-label="Education Partner Institutions">
	<div class="max-w-7xl mx-auto px-6 text-center mb-10">
		<span class="inline-block text-xs font-bold uppercase tracking-widest text-[#EC4724] bg-orange-50 px-3 py-1 rounded-full">Trusted Japan Network</span>
		<h2 class="mt-3 text-3xl md:text-4xl font-extrabold text-gray-900">Our Partner Schools &amp; Institutions in Japan</h2>
		<p class="mt-2 text-gray-600 max-w-2xl mx-auto">Direct institutional tie-ups across Tokyo, Osaka, Kyoto, Nagoya, and Fukuoka for smooth COE &amp; admission processing.</p>
		<div class="mt-5 flex flex-wrap justify-center gap-3">
			<a href="<?php echo esc_url( home_url( '/language-schools-in-japan/' ) ); ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#EC4724] hover:bg-[#d63a19] text-white text-xs font-bold shadow-sm transition">Language Schools in Japan &rarr;</a>
			<a href="<?php echo esc_url( home_url( '/universities-in-japan/' ) ); ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#5F849A] hover:bg-[#4a6a7a] text-white text-xs font-bold shadow-sm transition">Universities in Japan &rarr;</a>
		</div>
	</div>

	<style>
		@keyframes khEduMarquee {
			0%   { transform: translateX(0); }
			100% { transform: translateX(-50%); }
		}
		.kh-edu-marquee-track {
			display: flex;
			width: max-content;
			gap: 1.5rem;
			animation: khEduMarquee 32s linear infinite;
		}
		.kh-edu-marquee-track:hover { animation-play-state: paused; }
		@media (prefers-reduced-motion: reduce) {
			.kh-edu-marquee-track { animation: none; flex-wrap: wrap; justify-content: center; width: auto; }
		}
	</style>

	<div class="relative w-full overflow-hidden">
		<div class="kh-edu-marquee-track px-4">
			<?php
			$loop_items = array_merge( $partners, $partners );
			foreach ( $loop_items as $p ) :
				$card_href = ! empty( $p['url'] ) ? $p['url'] : (
					( false !== stripos( $p['category'], 'university' ) || false !== stripos( $p['category'], 'college' ) || false !== stripos( $p['category'], 'vocational' ) )
						? home_url( '/universities-in-japan/' )
						: ( ( false !== stripos( $p['category'], 'ssw' ) || false !== stripos( $p['category'], 'employer' ) )
							? home_url( '/work-in-japan/' )
							: home_url( '/language-schools-in-japan/' ) )
				);
				$is_ext = ! empty( $p['url'] );
				?>
				<a href="<?php echo esc_url( $card_href ); ?>"<?php echo $is_ext ? ' target="_blank" rel="noopener noreferrer"' : ''; ?> class="w-64 shrink-0 bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex items-center gap-4 hover:shadow-md hover:border-[#5F849A]/50 transition no-underline">
					<?php if ( ! empty( $p['logo'] ) ) : ?>
						<img src="<?php echo esc_url( $p['logo'] ); ?>" alt="<?php echo esc_attr( $p['name'] ); ?>" class="w-12 h-12 rounded-xl object-contain bg-slate-50 p-1 shrink-0" loading="lazy">
					<?php else : ?>
						<div class="w-12 h-12 rounded-xl bg-[#5F849A]/10 text-[#5F849A] font-extrabold flex items-center justify-center shrink-0 text-lg">
							<?php echo esc_html( mb_substr( $p['name'], 0, 1 ) ); ?>
						</div>
					<?php endif; ?>
					<div class="text-left min-w-0">
						<div class="font-bold text-gray-900 text-sm hover:text-[#EC4724] truncate"><?php echo esc_html( $p['name'] ); ?></div>
						<div class="text-xs text-[#5F849A] font-medium truncate"><?php echo esc_html( $p['category'] ); ?></div>
						<div class="text-[11px] text-gray-400 truncate"><?php echo esc_html( $p['city'] ); ?></div>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
