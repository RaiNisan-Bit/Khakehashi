<?php
/**
 * Template Name: Services Page
 *
 * Upgraded to match the unified Education Consultancy design system.
 *
 * @package Khakehashi
 */

get_header();

$hero_title    = kh_get_field( 'services_hero_title', false, '' ) ?: kh_get_field( 'hero_title', false, 'Our Services' );
$hero_subtitle = kh_get_field( 'services_hero_subtitle', false, '' ) ?: kh_get_field( 'hero_subtitle', false, 'End-to-end support for Nepali students and skilled workers heading to Japan — from language prep to post-arrival care.' );
?>

<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-[#EC4724] via-[#e45622] to-[#EA7A1C] text-white overflow-hidden">
	<div class="relative max-w-6xl mx-auto px-6 py-24 md:py-28 text-center">
		<span class="inline-block text-xs font-bold uppercase tracking-widest bg-white/20 px-4 py-1.5 rounded-full">
			Comprehensive Japan Guidance
		</span>
		<h1 class="mt-4 text-4xl md:text-5xl font-extrabold tracking-tight"><?php echo esc_html( $hero_title ); ?></h1>
		<p class="mt-4 text-base md:text-lg text-white/90 max-w-2xl mx-auto leading-relaxed"><?php echo esc_html( $hero_subtitle ); ?></p>
		<div class="mt-8 flex flex-wrap justify-center gap-4">
			<a href="<?php echo esc_url( home_url( '/apply/' ) ); ?>" class="bg-white text-[#EC4724] hover:bg-orange-50 px-7 py-3.5 rounded-xl font-bold text-sm shadow-md transition">
				Apply Now &rarr;
			</a>
			<a href="https://wa.me/9779768582326" target="_blank" rel="noopener noreferrer" class="bg-[#5F849A] hover:bg-[#4c6c80] text-white px-7 py-3.5 rounded-xl font-bold text-sm shadow-md transition inline-flex items-center gap-2">
				<i class="fa-brands fa-whatsapp text-base" aria-hidden="true"></i>
				<span>WhatsApp Counseling</span>
			</a>
		</div>
	</div>
</section>

<!-- Services List -->
<section class="py-16 md:py-20 bg-slate-50 border-b border-slate-200/70">
	<div class="max-w-6xl mx-auto px-6 space-y-12" data-kh-cpt-locked="1">
		<?php
		$args = array(
			'post_type'      => 'services',
			'posts_per_page' => -1,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
		);

		$query = new WP_Query( $args );
		$index = 0;

		if ( $query->have_posts() ) :
			while ( $query->have_posts() ) :
				$query->the_post();

				$reverse   = ( $index % 2 === 1 ) ? 'md:flex-row-reverse' : 'md:flex-row';
				$raw_image = kh_get_field( 'service_image', false, '' );
				if ( empty( $raw_image ) ) {
					$raw_image = kh_get_field( 'services_image', false, '' );
				}
				if ( is_array( $raw_image ) && ! empty( $raw_image['url'] ) ) {
					$image_url = $raw_image['url'];
				} elseif ( is_numeric( $raw_image ) ) {
					$image_url = wp_get_attachment_image_url( (int) $raw_image, 'large' );
				} else {
					$image_url = is_string( $raw_image ) ? $raw_image : '';
				}
				if ( empty( $image_url ) && has_post_thumbnail() ) {
					$image_url = get_the_post_thumbnail_url( get_the_ID(), 'large' );
				}

				$heading   = kh_get_field( 'service_heading', false, '' ) ?: get_the_title();
				$paragraph = kh_get_field( 'service_paragraph', false, '' );
				if ( '' === trim( (string) $paragraph ) ) {
					$paragraph = wp_strip_all_tags( get_the_content() );
				}
				?>
				<div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden p-6 md:p-10">
					<div class="flex flex-col <?php echo esc_attr( $reverse ); ?> items-center gap-8 md:gap-12">
						<div class="w-full md:w-1/2">
							<?php if ( ! empty( $image_url ) ) : ?>
								<img src="<?php echo esc_url( $image_url ); ?>" class="rounded-2xl shadow-md w-full h-72 md:h-80 object-cover" alt="<?php echo esc_attr( $heading ); ?>" loading="lazy">
							<?php else : ?>
								<div class="rounded-2xl bg-slate-100 h-72 flex items-center justify-center text-slate-400">
									<i class="fa-solid fa-graduation-cap text-5xl" aria-hidden="true"></i>
								</div>
							<?php endif; ?>
						</div>

						<div class="w-full md:w-1/2">
							<span class="inline-block text-xs font-extrabold uppercase tracking-wider text-[#5F849A] bg-slate-100 px-3 py-1 rounded-full mb-3">
								Service 0<?php echo (int) ( $index + 1 ); ?>
							</span>
							<h2 class="text-2xl md:text-3xl font-extrabold text-gray-900 leading-tight"><?php echo esc_html( $heading ); ?></h2>
							<div class="w-16 h-1 bg-[#EC4724] rounded-full my-4"></div>
							<p class="text-gray-600 text-base leading-relaxed"><?php echo esc_html( $paragraph ); ?></p>
							<div class="mt-6">
								<a href="<?php echo esc_url( home_url( '/apply/' ) ); ?>" class="inline-flex items-center gap-2 text-sm font-bold text-[#EC4724] hover:underline">
									<span>Inquire About This Service</span>
									<span aria-hidden="true">&rarr;</span>
								</a>
							</div>
						</div>
					</div>
				</div>
				<?php
				$index++;
			endwhile;
			wp_reset_postdata();
		endif;
		?>
	</div>
</section>

<?php get_template_part( 'template-parts/edu-impact-counters' ); ?>

<!-- Bottom CTA -->
<section class="py-16 bg-white">
	<div class="max-w-4xl mx-auto px-6 text-center">
		<h2 class="text-3xl md:text-4xl font-extrabold text-gray-900">Ready to Begin Your Japan Journey?</h2>
		<p class="mt-3 text-gray-600 text-base md:text-lg">Speak directly with our Kathmandu counselors for personalized visa, language class, or university guidance.</p>
		<div class="mt-7 flex flex-wrap justify-center gap-4">
			<a href="https://wa.me/9779768582326" target="_blank" rel="noopener noreferrer" class="bg-green-600 hover:bg-green-700 text-white px-7 py-3.5 rounded-xl font-bold text-sm shadow transition inline-flex items-center gap-2">
				<i class="fa-brands fa-whatsapp text-base" aria-hidden="true"></i>
				<span>WhatsApp Business</span>
			</a>
			<a href="https://wa.me/9779808628698" target="_blank" rel="noopener noreferrer" class="bg-emerald-800 hover:bg-emerald-900 text-white px-7 py-3.5 rounded-xl font-bold text-sm shadow transition inline-flex items-center gap-2">
				<i class="fa-brands fa-whatsapp text-base" aria-hidden="true"></i>
				<span>WhatsApp Direct</span>
			</a>
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="border border-slate-300 text-slate-700 hover:border-[#EC4724] hover:text-[#EC4724] px-7 py-3.5 rounded-xl font-bold text-sm transition">
				Visit Bagbazar Office
			</a>
		</div>
	</div>
</section>

<?php get_footer(); ?>
