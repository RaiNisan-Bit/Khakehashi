<?php
/**
 * Verified partners and associations directory grid displayed on Safety & Info and About Us pages.
 *
 * Accepts $args:
 * - bg_class   (string) Section background utility class (default 'bg-white')
 * - section_id (string) Anchor ID for the section (default 'verified-partners')
 * - eyebrow    (string) Optional eyebrow text
 * - heading    (string) Optional heading text
 * - subtitle   (string) Optional subtitle text
 *
 * @package Khakehashi_Educational_Tours
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'kh_get_trust_settings' ) || ! function_exists( 'kh_get_partners' ) ) {
	return;
}

$settings = kh_get_trust_settings();
if ( ! is_array( $settings ) || ( isset( $settings['show_partners_directory'] ) ? (string) $settings['show_partners_directory'] : '0' ) !== '1' ) {
	return;
}

$partners = kh_get_partners( 24 );
if ( ! is_array( $partners ) || empty( $partners ) ) {
	return;
}

$args = wp_parse_args(
	isset( $args ) && is_array( $args ) ? $args : array(),
	array(
		'bg_class'   => 'bg-white',
		'section_id' => 'verified-partners',
		'eyebrow'    => 'Verified Network',
		'heading'    => 'Our Partners &amp; Associations',
		'subtitle'   => 'Review our official associations and ground partners supporting safe, well-coordinated educational tours in Japan.',
	)
);
?>
<!-- === SECTION: Verified Partners Directory === -->
<section id="<?php echo esc_attr( $args['section_id'] ); ?>" class="py-16 md:py-24 px-[5%] <?php echo esc_attr( $args['bg_class'] ); ?>">
	<div class="max-w-7xl mx-auto">
		<div class="text-center mb-12 md:mb-14">
			<?php if ( ! empty( $args['eyebrow'] ) ) : ?>
				<p class="text-[11px] font-bold uppercase tracking-[3px] text-brand mb-3"><?php echo esc_html( $args['eyebrow'] ); ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $args['heading'] ) ) : ?>
				<h2 class="font-playfair text-navy font-bold" style="font-size:clamp(28px,4.5vw,48px);"><?php echo wp_kses_post( $args['heading'] ); ?></h2>
			<?php endif; ?>
			<?php if ( ! empty( $args['subtitle'] ) ) : ?>
				<p class="text-[14px] text-muted max-w-2xl mx-auto leading-[1.75] mt-3"><?php echo esc_html( $args['subtitle'] ); ?></p>
			<?php endif; ?>
		</div>

		<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
			<?php foreach ( $partners as $partner ) : ?>
				<?php
				$name     = isset( $partner['name'] ) ? trim( (string) $partner['name'] ) : '';
				$type     = isset( $partner['type'] ) ? trim( (string) $partner['type'] ) : '';
				$desc     = isset( $partner['desc'] ) ? trim( (string) $partner['desc'] ) : '';
				$url      = isset( $partner['url'] ) ? trim( (string) $partner['url'] ) : '';
				$logo_url = isset( $partner['logo_url'] ) ? trim( (string) $partner['logo_url'] ) : '';

				if ( '' === $name && '' === $logo_url ) {
					continue;
				}
				?>
				<div class="kh-card p-6 flex flex-col">
					<?php if ( '' !== $logo_url ) : ?>
						<div class="h-12 flex items-center mb-4">
							<img
								src="<?php echo esc_url( $logo_url ); ?>"
								alt="<?php echo esc_attr( $name ); ?>"
								loading="lazy"
								decoding="async"
								class="max-h-12 w-auto max-w-[160px] object-contain">
						</div>
					<?php else : ?>
						<div class="kh-icon-badge w-12 h-12 mb-4">
							<i class="fa-solid fa-handshake text-lg" aria-hidden="true"></i>
						</div>
					<?php endif; ?>

					<?php if ( '' !== $type ) : ?>
						<span class="inline-block self-start text-[11px] font-bold uppercase tracking-[1.5px] bg-brand/10 text-brand px-3 py-1 rounded-full mb-3"><?php echo esc_html( $type ); ?></span>
					<?php endif; ?>

					<?php if ( '' !== $name ) : ?>
						<h3 class="font-playfair text-[20px] font-semibold text-navy mb-2 leading-snug"><?php echo esc_html( $name ); ?></h3>
					<?php endif; ?>

					<?php if ( '' !== $desc ) : ?>
						<p class="text-[13.5px] text-muted leading-[1.7] mb-5 flex-1"><?php echo esc_html( $desc ); ?></p>
					<?php else : ?>
						<div class="flex-1"></div>
					<?php endif; ?>

					<?php if ( '' !== $url ) : ?>
						<div class="mt-auto pt-4 border-t border-navy/[0.06]">
							<a
								href="<?php echo esc_url( $url ); ?>"
								target="_blank"
								rel="noopener noreferrer"
								class="inline-flex items-center gap-1.5 text-[13.5px] font-semibold text-brand hover:text-navy transition-colors no-underline">
								Verify on Official Website <span aria-hidden="true">&#8599;</span>
							</a>
						</div>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
