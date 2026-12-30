<?php
/**
 * The template for displaying the About page.
 *
 * Upgraded to match the unified Education Consultancy design system while
 * preserving all existing ACF fields and `team` CPT entries.
 *
 * @package khakehashi
 */

get_header();
?>

<!-- Hero -->
<section class="relative bg-gradient-to-br from-[#EC4724] via-[#e45622] to-[#EA7A1C] text-white py-24 md:py-28 overflow-hidden">
	<div class="relative max-w-4xl mx-auto text-center px-6">
		<span class="inline-block text-xs font-bold uppercase tracking-widest bg-white/20 px-4 py-1.5 rounded-full">
			Who We Are
		</span>
		<h1 class="mt-4 text-4xl md:text-5xl font-extrabold tracking-tight">
			<?php echo esc_html( kh_get_field( 'about_title_blk', false, 'About' ) ); ?>
			<span><?php echo esc_html( kh_get_field( 'about_title_org', false, 'Khakehashi' ) ); ?></span>
		</h1>
		<p class="mt-5 text-base md:text-lg text-white/90 leading-relaxed max-w-3xl mx-auto">
			<?php echo esc_html( kh_get_field( 'about_subheading', false, 'Guiding Nepali students to study, grow, and succeed in Japan with confidence. From personalized counseling and JLPT prep to visa assistance — we support every step of your journey.' ) ); ?>
		</p>
	</div>
</section>

<?php get_template_part( 'template-parts/edu-impact-counters' ); ?>

<!-- Who We Are -->
<section class="bg-white py-16 md:py-20 border-b border-slate-100">
	<div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
		<div class="space-y-5">
			<span class="inline-block text-xs font-bold uppercase tracking-widest text-[#EC4724] bg-orange-50 px-3 py-1 rounded-full">Our Story</span>
			<h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 tracking-tight">
				<?php echo esc_html( kh_get_field( 'who_title', false, 'Who We Are' ) ); ?>
			</h2>
			<div class="w-16 h-1 bg-[#EC4724] rounded-full"></div>
			<p class="text-base md:text-lg text-gray-600 leading-relaxed">
				<?php echo wp_kses_post( kh_get_field( 'who_paragraph', false, '' ) ); ?>
			</p>
		</div>

		<div class="relative">
			<img
				src="<?php echo esc_url( kh_get_field( 'who_image', false, get_template_directory_uri() . '/assets/who.jpg' ) ); ?>"
				class="rounded-3xl shadow-xl w-full object-cover border border-slate-100"
				alt="Students in Japan"
				loading="lazy"
			>
		</div>
	</div>
</section>

<!-- CEO Section -->
<section id="ceo-message" class="bg-slate-50 py-16 md:py-20 border-b border-slate-200/70">
	<div class="max-w-6xl mx-auto px-6 bg-white rounded-3xl border border-slate-200 shadow-sm p-8 md:p-12 grid md:grid-cols-12 gap-10 items-center">
		<div class="md:col-span-5 flex justify-center">
			<img src="<?php echo esc_url( trim( (string) kh_get_field( 'ceo_image', false, '' ) ) ); ?>"
				class="rounded-2xl shadow-lg object-cover w-full max-w-sm h-[400px]"
				alt="<?php echo esc_attr( kh_get_field( 'ceo_name', false, 'CEO' ) ); ?>"
				loading="lazy">
		</div>

		<div class="md:col-span-7 space-y-5">
			<span class="inline-block text-xs font-bold uppercase tracking-widest text-[#5F849A] bg-slate-100 px-3 py-1 rounded-full">Leadership Message</span>
			<h2 class="text-3xl font-extrabold text-gray-900"><?php echo esc_html( kh_get_field( 'ceo_title', false, 'Message from the CEO' ) ); ?></h2>
			<p class="text-gray-600 text-base leading-relaxed italic">
				&ldquo;<?php echo wp_kses_post( kh_get_field( 'ceo_paragraph', false, '' ) ); ?>&rdquo;
			</p>
			<div class="pt-3 border-t border-slate-100">
				<span class="block font-extrabold text-gray-900 text-base"><?php echo esc_html( kh_get_field( 'ceo_name', false, '' ) ); ?></span>
				<span class="text-xs font-semibold text-[#EC4724] uppercase tracking-wider"><?php echo esc_html( kh_get_field( 'ceo_position', false, '' ) ); ?></span>
			</div>
		</div>
	</div>
</section>

<!-- Mission & Vision -->
<section id="mission-vision" class="bg-white py-16 md:py-20 border-b border-slate-100">
	<div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-8">
		<div class="bg-slate-50 rounded-3xl border border-slate-200 p-8 shadow-sm hover:shadow-md transition">
			<div class="flex items-center gap-4 mb-4">
				<?php $m_img = kh_get_field( 'mission_image', false, '' ); ?>
				<?php if ( $m_img ) : ?>
					<img src="<?php echo esc_url( $m_img ); ?>" class="w-12 h-12 object-contain" alt="Mission" loading="lazy">
				<?php endif; ?>
				<h2 class="text-2xl md:text-3xl font-extrabold text-[#EC4724]"><?php echo esc_html( kh_get_field( 'mission_title', false, 'Our Mission' ) ); ?></h2>
			</div>
			<p class="text-gray-600 leading-relaxed"><?php echo wp_kses_post( kh_get_field( 'mission_paragraph', false, '' ) ); ?></p>
		</div>

		<div class="bg-slate-50 rounded-3xl border border-slate-200 p-8 shadow-sm hover:shadow-md transition">
			<div class="flex items-center gap-4 mb-4">
				<?php $v_img = kh_get_field( 'vision_image', false, '' ); ?>
				<?php if ( $v_img ) : ?>
					<img src="<?php echo esc_url( $v_img ); ?>" class="w-12 h-12 object-contain" alt="Vision" loading="lazy">
				<?php endif; ?>
				<h2 class="text-2xl md:text-3xl font-extrabold text-[#5F849A]"><?php echo esc_html( kh_get_field( 'vision_title', false, 'Our Vision' ) ); ?></h2>
			</div>
			<p class="text-gray-600 leading-relaxed"><?php echo wp_kses_post( kh_get_field( 'vision_paragraph', false, '' ) ); ?></p>
		</div>
	</div>
</section>

<!-- Meet the Team -->
<section class="bg-slate-50 py-16 md:py-20">
	<div class="max-w-7xl mx-auto px-6">
		<div class="text-center max-w-2xl mx-auto mb-12">
			<span class="inline-block text-xs font-bold uppercase tracking-widest text-[#EC4724] bg-orange-50 px-3 py-1 rounded-full">Our Counselors &amp; Instructors</span>
			<h2 class="mt-3 text-3xl md:text-4xl font-extrabold text-gray-900"><?php echo esc_html( kh_get_field( 'team_heading', false, 'Meet Our Team' ) ); ?></h2>
		</div>

		<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-center" data-kh-cpt-locked="1">
			<?php
			$team_query = new WP_Query(
				array(
					'post_type'      => 'team',
					'posts_per_page' => -1,
					'orderby'        => 'menu_order date',
					'order'          => 'ASC',
				)
			);
			if ( $team_query->have_posts() ) :
				while ( $team_query->have_posts() ) :
					$team_query->the_post();
					$t_img  = kh_get_field( 'team_image', false, '' ) ?: get_the_post_thumbnail_url( get_the_ID(), 'medium' );
					$t_name = kh_get_field( 'team_name', false, '' ) ?: get_the_title();
					$t_pos  = kh_get_field( 'team_position', false, '' );
					?>
					<div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
						<?php if ( $t_img ) : ?>
							<img src="<?php echo esc_url( $t_img ); ?>" alt="<?php echo esc_attr( $t_name ); ?>" class="w-28 h-28 mx-auto rounded-full object-cover border-2 border-[#EC4724]/20 shadow-sm" loading="lazy">
						<?php endif; ?>
						<h3 class="mt-4 font-bold text-lg text-gray-900"><?php echo esc_html( $t_name ); ?></h3>
						<?php if ( $t_pos ) : ?>
							<p class="mt-1 text-xs font-semibold text-[#5F849A] uppercase tracking-wider"><?php echo esc_html( $t_pos ); ?></p>
						<?php endif; ?>
					</div>
					<?php
				endwhile;
				wp_reset_postdata();
			endif;
			?>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/edu-partners-marquee' ); ?>

<?php get_footer(); ?>
