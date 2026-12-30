<?php
/**
 * Testimonials marquee and grid displaying quotes from partner schools, educators, and parents.
 *
 * Accepts $args:
 * - bg_class (string) Section background utility class (default 'bg-offwhite')
 * - eyebrow  (string) Optional eyebrow text
 * - heading  (string) Optional heading text
 * - subtitle (string) Optional subtitle text
 *
 * @package Khakehashi_Educational_Tours
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'kh_get_trust_settings' ) || ! function_exists( 'kh_get_testimonials' ) ) {
	return;
}

$settings = kh_get_trust_settings();
if ( ! is_array( $settings ) || ( isset( $settings['show_testimonials'] ) ? (string) $settings['show_testimonials'] : '0' ) !== '1' ) {
	return;
}

$items = kh_get_testimonials( 12 );
if ( ! is_array( $items ) || empty( $items ) ) {
	return;
}

$args = wp_parse_args(
	isset( $args ) && is_array( $args ) ? $args : array(),
	array(
		'bg_class' => 'bg-offwhite',
		'eyebrow'  => 'Voices of Trust',
		'heading'  => 'What schools &amp; parents say',
		'subtitle' => 'Perspectives from educators, school leaders, and families who have travelled to Japan with Khakehashi.',
	)
);

$bg_class   = (string) $args['bg_class'];
$is_marquee = count( $items ) >= 3;
$fade_color = ( false !== strpos( $bg_class, 'bg-white' ) ) ? '#ffffff' : '#f8f9fb';

$render_card = static function ( array $item, bool $is_duplicate = false ) {
	$name      = isset( $item['name'] ) ? trim( (string) $item['name'] ) : '';
	$role      = isset( $item['role'] ) ? trim( (string) $item['role'] ) : '';
	$school    = isset( $item['school'] ) ? trim( (string) $item['school'] ) : '';
	$quote     = isset( $item['quote'] ) ? trim( (string) $item['quote'] ) : '';
	$photo_url = isset( $item['photo_url'] ) ? trim( (string) $item['photo_url'] ) : '';

	if ( '' === $quote && '' === $name ) {
		return;
	}

	$meta_parts = array_filter( array( $role, $school ), static function ( $v ) {
		return '' !== $v;
	} );
	$meta_line  = implode( ' · ', $meta_parts );

	$initials = 'KH';
	if ( '' !== $name ) {
		$words = preg_split( '/\s+/', $name );
		if ( is_array( $words ) && ! empty( $words ) ) {
			$first    = strtoupper( substr( $words[0], 0, 1 ) );
			$second   = isset( $words[1] ) ? strtoupper( substr( $words[1], 0, 1 ) ) : '';
			$initials = $first . $second;
		}
	}
	?>
	<article class="testimonial-card kh-card p-6 shrink-0 flex flex-col justify-between bg-white"<?php echo $is_duplicate ? ' aria-hidden="true"' : ''; ?>>
		<div>
			<i class="fa-solid fa-quote-left text-brand/25 text-2xl mb-3 block" aria-hidden="true"></i>
			<p class="text-[14px] text-navy/85 leading-[1.75] mb-6"><?php echo esc_html( $quote ); ?></p>
		</div>
		<div class="flex items-center gap-3.5 pt-4 border-t border-navy/[0.06]">
			<?php if ( '' !== $photo_url ) : ?>
				<img
					src="<?php echo esc_url( $photo_url ); ?>"
					alt="<?php echo esc_attr( $name ); ?>"
					loading="lazy"
					decoding="async"
					class="w-11 h-11 rounded-full object-cover shrink-0 border border-navy/10">
			<?php else : ?>
				<div class="w-11 h-11 rounded-full bg-navy text-white flex items-center justify-center font-playfair font-bold text-sm shrink-0">
					<?php echo esc_html( $initials ); ?>
				</div>
			<?php endif; ?>
			<div class="min-w-0">
				<?php if ( '' !== $name ) : ?>
					<div class="font-semibold text-[14px] text-navy leading-snug truncate"><?php echo esc_html( $name ); ?></div>
				<?php endif; ?>
				<?php if ( '' !== $meta_line ) : ?>
					<div class="text-[12px] text-muted leading-snug mt-0.5 truncate"><?php echo esc_html( $meta_line ); ?></div>
				<?php endif; ?>
			</div>
		</div>
	</article>
	<?php
};
?>
<!-- === SECTION: Testimonials Marquee === -->
<section class="py-16 md:py-24 px-[5%] <?php echo esc_attr( $bg_class ); ?>">
	<div class="max-w-7xl mx-auto">
		<div class="text-center mb-12">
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

		<?php if ( $is_marquee ) : ?>
			<div class="overflow-hidden relative -mx-2 px-2">
				<div class="pointer-events-none absolute inset-y-0 left-0 w-10 md:w-20 z-10" style="background:linear-gradient(to right, <?php echo esc_attr( $fade_color ); ?>, transparent);"></div>
				<div class="pointer-events-none absolute inset-y-0 right-0 w-10 md:w-20 z-10" style="background:linear-gradient(to left, <?php echo esc_attr( $fade_color ); ?>, transparent);"></div>

				<div class="testimonial-track flex w-max gap-6 py-2">
					<?php foreach ( $items as $item ) : ?>
						<?php $render_card( $item, false ); ?>
					<?php endforeach; ?>
					<?php foreach ( $items as $item ) : ?>
						<?php $render_card( $item, true ); ?>
					<?php endforeach; ?>
				</div>
			</div>
		<?php else : ?>
			<div class="flex flex-wrap justify-center gap-6">
				<?php foreach ( $items as $item ) : ?>
					<?php $render_card( $item, false ); ?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
