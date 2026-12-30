<?php
/**
 * Auto-scrolling marquee photo gallery carousel with lightbox preview support.
 *
 * Accepts $args:
 * - limit         (int)    Max number of gallery items to display (default 24)
 * - category      (string) Optional category filter slug/name (default '')
 * - group         (string) Lightbox group identifier (default 'resources-gallery')
 * - eyebrow       (string) Eyebrow label text (default 'Gallery Preview')
 * - heading       (string) Main heading text (default 'A glimpse of the experience')
 * - subtitle      (string) Subtitle description
 * - show_full_cta (bool)   Whether to show the 'View Full Gallery' CTA below the carousel (default false)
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
		'limit'         => 24,
		'category'      => '',
		'group'         => 'resources-gallery',
		'eyebrow'       => 'Gallery Preview',
		'heading'       => 'A glimpse of the experience',
		'subtitle'      => 'Explore Japan’s iconic educational tour destinations. Click any photo to view it in full detail.',
		'show_full_cta' => false,
	)
);

if ( ! function_exists( 'kh_get_gallery_items' ) ) {
	return;
}

$raw_items   = kh_get_gallery_items( (int) $args['limit'], (string) $args['category'] );
$valid_items = array();

if ( is_array( $raw_items ) ) {
	foreach ( $raw_items as $item ) {
		$thumb_url = isset( $item['thumb_url'] ) ? (string) $item['thumb_url'] : '';
		$full_url  = isset( $item['full_url'] ) && '' !== $item['full_url'] ? (string) $item['full_url'] : $thumb_url;
		if ( '' === $thumb_url && '' === $full_url ) {
			continue;
		}
		$valid_items[] = array(
			'title'     => isset( $item['title'] ) ? (string) $item['title'] : '',
			'caption'   => isset( $item['caption'] ) ? (string) $item['caption'] : '',
			'thumb_url' => $thumb_url,
			'full_url'  => $full_url,
			'alt'       => isset( $item['alt'] ) && '' !== $item['alt'] ? (string) $item['alt'] : ( isset( $item['title'] ) ? (string) $item['title'] : '' ),
			'category'  => isset( $item['category'] ) ? (string) $item['category'] : '',
		);
	}
}

if ( empty( $valid_items ) ) {
	return;
}

$item_count   = count( $valid_items );
$use_marquee  = ( $item_count >= 4 );
$duration_sec = max( 26, $item_count * 6 );

$render_card = function( $item, $idx, $is_clone ) use ( $args ) {
	$title     = $item['title'];
	$caption   = $item['caption'];
	$thumb_url = $item['thumb_url'];
	$full_url  = $item['full_url'];
	$alt       = $item['alt'];
	$cat       = $item['category'];
	?>
	<button
		type="button"
		class="kh-lightbox-trigger kh-gallery-marquee-card relative block rounded-2xl overflow-hidden group text-left shadow-sm hover:shadow-[0_16px_40px_rgba(13,34,64,0.16)] transition-all"
		data-lightbox-group="<?php echo esc_attr( $args['group'] ); ?>"
		data-gallery-index="<?php echo (int) $idx; ?>"
		data-full="<?php echo esc_url( $full_url ); ?>"
		data-title="<?php echo esc_attr( $title ); ?>"
		data-caption="<?php echo esc_attr( $caption ); ?>"
		data-alt="<?php echo esc_attr( $alt ); ?>"
		<?php if ( $is_clone ) : ?>
			data-lightbox-clone="1"
			aria-hidden="true"
			tabindex="-1"
		<?php else : ?>
			aria-label="<?php echo esc_attr( 'View larger photo: ' . ( '' !== $title ? $title : $alt ) ); ?>"
		<?php endif; ?>>
		<img
			src="<?php echo esc_url( $thumb_url ? $thumb_url : $full_url ); ?>"
			alt="<?php echo esc_attr( $is_clone ? '' : $alt ); ?>"
			loading="lazy"
			decoding="async"
			class="w-full h-[230px] object-cover transform transition-transform duration-500 group-hover:scale-105">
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
			<div class="text-[12px] text-white/80 mt-0.5">Click to expand</div>
		</div>
	</button>
	<?php
};
?>
<!-- === SECTION: Gallery Preview Marquee === -->
<div class="max-w-7xl mx-auto kh-gallery-marquee-wrap">
	<div class="text-center mb-10 max-w-2xl mx-auto">
		<?php if ( ! empty( $args['eyebrow'] ) ) : ?>
			<p class="inline-flex items-center justify-center gap-2 text-[11px] font-bold uppercase tracking-[3px] text-brand mb-3">
				<span class="inline-block w-7 h-[1.5px] bg-brand"></span>
				<?php echo esc_html( $args['eyebrow'] ); ?>
				<span class="inline-block w-7 h-[1.5px] bg-brand"></span>
			</p>
		<?php endif; ?>
		<?php if ( ! empty( $args['heading'] ) ) : ?>
			<h2 class="font-playfair text-navy font-bold leading-[1.2] tracking-[-0.5px]" style="font-size:clamp(28px,4.5vw,44px);"><?php echo esc_html( $args['heading'] ); ?></h2>
		<?php endif; ?>
		<?php if ( ! empty( $args['subtitle'] ) ) : ?>
			<p class="text-[15px] text-muted leading-[1.75] mt-3"><?php echo esc_html( $args['subtitle'] ); ?></p>
		<?php endif; ?>
	</div>

	<?php if ( $use_marquee ) : ?>
		<div class="kh-gallery-marquee-viewport relative overflow-hidden py-2" role="region" aria-label="Photo gallery carousel">
			<div class="kh-gallery-marquee-track flex w-max gap-5" style="--kh-marquee-duration: <?php echo (int) $duration_sec; ?>s;">
				<?php for ( $loop = 0; $loop < 2; $loop++ ) : ?>
					<?php foreach ( $valid_items as $idx => $item ) : ?>
						<?php $render_card( $item, $idx, 1 === $loop ); ?>
					<?php endforeach; ?>
				<?php endfor; ?>
			</div>
		</div>
	<?php else : ?>
		<div class="flex flex-wrap justify-center gap-6 py-2" role="region" aria-label="Photo gallery">
			<?php foreach ( $valid_items as $idx => $item ) : ?>
				<?php $render_card( $item, $idx, false ); ?>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php if ( ! empty( $args['show_full_cta'] ) ) : ?>
		<div class="mt-9 text-center">
			<a href="<?php echo esc_url( home_url( '/gallery/' ) ); ?>" class="kh-btn kh-btn-primary">
				View Full Gallery <i class="fa-solid fa-arrow-right text-sm" aria-hidden="true"></i>
			</a>
		</div>
	<?php endif; ?>
</div>
