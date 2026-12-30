<?php
/**
 * Trusted partners and associations logo marquee strip with automatic fallback to a centered row.
 *
 * Accepts $args:
 * - bg_class (string) Section background utility class (default 'bg-white')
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
if ( ! is_array( $settings ) || ( isset( $settings['show_partners_home'] ) ? (string) $settings['show_partners_home'] : '0' ) !== '1' ) {
	return;
}

$partners = kh_get_partners( 24 );
if ( ! is_array( $partners ) || empty( $partners ) ) {
	return;
}

$args = wp_parse_args(
	isset( $args ) && is_array( $args ) ? $args : array(),
	array(
		'bg_class' => 'bg-white',
	)
);

$bg_class   = (string) $args['bg_class'];
$is_marquee = count( $partners ) >= 3;
$fade_color = ( false !== strpos( $bg_class, 'bg-offwhite' ) ) ? '#f8f9fb' : '#ffffff';

$render_partner = static function ( array $partner, bool $is_duplicate = false ) {
	$name     = isset( $partner['name'] ) ? trim( (string) $partner['name'] ) : '';
	$url      = isset( $partner['url'] ) ? trim( (string) $partner['url'] ) : '';
	$logo_url = isset( $partner['logo_url'] ) ? trim( (string) $partner['logo_url'] ) : '';

	if ( '' === $name && '' === $logo_url ) {
		return;
	}

	$aria_attr = $is_duplicate ? ' aria-hidden="true"' : '';
	$tab_attr  = $is_duplicate ? ' tabindex="-1"' : '';

	if ( '' !== $url ) :
		?>
		<a
			href="<?php echo esc_url( $url ); ?>"
			target="_blank"
			rel="noopener noreferrer"
			title="<?php echo esc_attr( '' !== $name ? 'Visit ' . $name : 'Visit Partner Website' ); ?>"
			class="no-underline px-6 py-3.5 rounded-xl bg-offwhite border border-navy/[0.06] hover:border-brand/40 transition-all flex items-center gap-3 shrink-0 group"<?php echo $aria_attr . $tab_attr; ?>>
			<?php if ( '' !== $logo_url ) : ?>
				<img
					src="<?php echo esc_url( $logo_url ); ?>"
					alt="<?php echo esc_attr( $name ); ?>"
					loading="lazy"
					decoding="async"
					class="h-9 w-auto max-w-[140px] object-contain">
			<?php endif; ?>
			<?php if ( '' !== $name ) : ?>
				<span class="text-[14px] font-semibold text-navy whitespace-nowrap"><?php echo esc_html( $name ); ?></span>
			<?php endif; ?>
			<i class="fa-solid fa-arrow-up-right-from-square text-[11px] text-muted group-hover:text-brand transition-colors" aria-hidden="true"></i>
		</a>
		<?php
	else :
		?>
		<div class="px-6 py-3.5 rounded-xl bg-offwhite border border-navy/[0.06] flex items-center gap-3 shrink-0"<?php echo $aria_attr; ?>>
			<?php if ( '' !== $logo_url ) : ?>
				<img
					src="<?php echo esc_url( $logo_url ); ?>"
					alt="<?php echo esc_attr( $name ); ?>"
					loading="lazy"
					decoding="async"
					class="h-9 w-auto max-w-[140px] object-contain">
			<?php endif; ?>
			<?php if ( '' !== $name ) : ?>
				<span class="text-[14px] font-semibold text-navy whitespace-nowrap"><?php echo esc_html( $name ); ?></span>
			<?php endif; ?>
		</div>
		<?php
	endif;
};
?>
<!-- === SECTION: Partners Logo Marquee === -->
<section class="py-10 md:py-12 px-[5%] border-y border-navy/[0.06] <?php echo esc_attr( $bg_class ); ?>">
	<div class="max-w-7xl mx-auto">
		<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-6">
			<p class="text-[11px] font-bold uppercase tracking-[3px] text-brand m-0">Trusted Partners &amp; Associations</p>
			<a href="<?php echo esc_url( home_url( '/safety-info/#verified-partners' ) ); ?>" class="text-[13px] font-semibold text-navy hover:text-brand transition-colors inline-flex items-center gap-1.5 no-underline">
				Verify Our Partners <span aria-hidden="true">&rarr;</span>
			</a>
		</div>

		<?php if ( $is_marquee ) : ?>
			<div class="overflow-hidden relative">
				<div class="pointer-events-none absolute inset-y-0 left-0 w-10 md:w-16 z-10" style="background:linear-gradient(to right, <?php echo esc_attr( $fade_color ); ?>, transparent);"></div>
				<div class="pointer-events-none absolute inset-y-0 right-0 w-10 md:w-16 z-10" style="background:linear-gradient(to left, <?php echo esc_attr( $fade_color ); ?>, transparent);"></div>

				<div class="partners-track flex w-max items-center gap-8 py-1">
					<?php foreach ( $partners as $partner ) : ?>
						<?php $render_partner( $partner, false ); ?>
					<?php endforeach; ?>
					<?php foreach ( $partners as $partner ) : ?>
						<?php $render_partner( $partner, true ); ?>
					<?php endforeach; ?>
				</div>
			</div>
		<?php else : ?>
			<div class="flex flex-wrap items-center justify-center gap-6">
				<?php foreach ( $partners as $partner ) : ?>
					<?php $render_partner( $partner, false ); ?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
