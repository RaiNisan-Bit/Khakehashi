<?php
/**
 * Reusable FAQ accordion section rendered on the homepage and resources hub.
 *
 * Accepts $args:
 * - context           (string) 'resources'|'homepage' (default 'resources')
 * - limit             (int)    Number of FAQs to display, -1 for all (default -1)
 * - bg_class          (string) Section background utility class (default 'bg-white')
 * - section_id        (string) Section HTML id attribute (default 'faq')
 * - eyebrow           (string) Eyebrow label text (default 'FAQs')
 * - heading           (string) Main section heading (default 'Common questions')
 * - subtitle          (string) Optional subtitle paragraph
 * - show_gallery_link (bool)   Whether to show secondary Explore Photo Gallery link on homepage (default false)
 *
 * @package Khakehashi_Educational_Tours
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args = wp_parse_args(
	isset( $args ) && is_array( $args ) ? $args : array(),
	array(
		'context'           => 'resources',
		'limit'             => -1,
		'bg_class'          => 'bg-white',
		'section_id'        => 'faq',
		'eyebrow'           => 'FAQs',
		'heading'           => 'Common questions',
		'subtitle'          => 'Quick, practical answers to help schools, parents, and students plan with clarity.',
		'show_gallery_link' => false,
	)
);

if ( ! function_exists( 'kh_get_travel_faqs' ) ) {
	return;
}

$query_context = ( 'homepage' === $args['context'] ) ? 'homepage' : 'all';
$faqs          = kh_get_travel_faqs(
	array(
		'context' => $query_context,
		'limit'   => (int) $args['limit'],
	)
);

if ( empty( $faqs ) || ! is_array( $faqs ) ) {
	return;
}
?>
<!-- === SECTION: FAQ Accordion === -->
<section id="<?php echo esc_attr( $args['section_id'] ); ?>" class="py-16 md:py-24 px-[5%] <?php echo esc_attr( $args['bg_class'] ); ?> scroll-mt-24">
	<div class="max-w-4xl mx-auto">
		<div class="text-center mb-12">
			<?php if ( ! empty( $args['eyebrow'] ) ) : ?>
				<p class="text-[11px] font-bold uppercase tracking-[3px] text-brand mb-3"><?php echo esc_html( $args['eyebrow'] ); ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $args['heading'] ) ) : ?>
				<h2 class="font-playfair text-navy font-bold" style="font-size:clamp(28px,4.5vw,52px);"><?php echo esc_html( $args['heading'] ); ?></h2>
			<?php endif; ?>
			<?php if ( ! empty( $args['subtitle'] ) ) : ?>
				<p class="text-muted mt-3 max-w-2xl mx-auto leading-[1.75]"><?php echo esc_html( $args['subtitle'] ); ?></p>
			<?php endif; ?>
		</div>

		<div class="space-y-3.5">
			<?php foreach ( $faqs as $faq ) : ?>
				<?php
				$q = is_array( $faq ) ? ( isset( $faq['question'] ) ? $faq['question'] : '' ) : ( isset( $faq->post_title ) ? $faq->post_title : '' );
				$a = is_array( $faq ) ? ( isset( $faq['answer'] ) ? $faq['answer'] : '' ) : ( isset( $faq->post_content ) ? wpautop( $faq->post_content ) : '' );
				if ( '' === trim( (string) $q ) ) {
					continue;
				}
				?>
				<details class="group p-5 md:p-6">
					<summary class="cursor-pointer text-navy font-semibold text-[15px] flex items-center justify-between gap-4">
						<span><?php echo esc_html( $q ); ?></span>
						<i class="fa-solid fa-chevron-down kh-faq-chevron text-brand transition-transform duration-300 shrink-0 group-open:rotate-180" aria-hidden="true"></i>
					</summary>
					<div class="kh-faq-answer text-[14px] text-muted leading-[1.75] mt-3.5 pt-3.5 border-t border-navy/[0.06] space-y-2.5">
						<?php echo wp_kses_post( $a ); ?>
					</div>
				</details>
			<?php endforeach; ?>
		</div>

		<?php if ( 'homepage' === $args['context'] ) : ?>
			<div class="mt-10 flex flex-wrap items-center justify-center gap-4">
				<a href="<?php echo esc_url( home_url( '/resources/#faq' ) ); ?>" class="kh-btn kh-btn-primary">
					View All FAQs <i class="fa-solid fa-arrow-right text-sm" aria-hidden="true"></i>
				</a>
				<?php if ( ! empty( $args['show_gallery_link'] ) ) : ?>
					<a href="<?php echo esc_url( home_url( '/resources/#gallery' ) ); ?>" class="kh-btn kh-btn-secondary">
						Explore Photo Gallery <i class="fa-solid fa-arrow-right text-sm" aria-hidden="true"></i>
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
