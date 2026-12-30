<?php
/**
 * Single Employee / Staff Official ID Card Template
 * Renders a verifiable, print-ready official Staff & Tour Coordinator ID Card.
 *
 * @package Khakehashi_Educational_Tours
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$kh_emp = function( $key, $default = '' ) {
	if ( function_exists( 'kh_get_field' ) ) {
		return kh_get_field( $key, false, $default );
	}
	if ( function_exists( 'get_field' ) ) {
		$val = get_field( $key );
		return ( '' !== $val && null !== $val && false !== $val ) ? $val : $default;
	}
	$meta = get_post_meta( get_the_ID(), $key, true );
	return ( '' !== $meta && null !== $meta && false !== $meta ) ? $meta : $default;
};

$org_name     = 'Khakehashi Japanese Education Consultancy';
$default_loc  = 'Purple House, Bagbazar Road, Kathmandu';
$default_tel  = '+977 9768582326';

// Resolve staff portrait from ACF `employee_image` (array, numeric attachment ID, or URL) or Featured Image.
$emp_img_raw = $kh_emp( 'employee_image', '' );
if ( is_array( $emp_img_raw ) && ! empty( $emp_img_raw['url'] ) ) {
	$emp_photo = $emp_img_raw['url'];
} elseif ( is_numeric( $emp_img_raw ) && absint( $emp_img_raw ) > 0 ) {
	$emp_photo = wp_get_attachment_image_url( absint( $emp_img_raw ), 'large' );
} elseif ( is_string( $emp_img_raw ) && '' !== trim( $emp_img_raw ) ) {
	$emp_photo = $emp_img_raw;
} else {
	$emp_photo = get_the_post_thumbnail_url( get_the_ID(), 'large' );
}
// If portrait points to a local uploads file that no longer exists on disk, fall back cleanly (prevents 404 broken image).
if ( ! empty( $emp_photo ) ) {
	$uploads = wp_upload_dir();
	if ( ! empty( $uploads['baseurl'] ) && ! empty( $uploads['basedir'] ) && strpos( $emp_photo, $uploads['baseurl'] ) === 0 ) {
		$rel_path  = ltrim( substr( $emp_photo, strlen( $uploads['baseurl'] ) ), '/' );
		$disk_path = trailingslashit( $uploads['basedir'] ) . str_replace( '/', DIRECTORY_SEPARATOR, $rel_path );
		if ( ! file_exists( $disk_path ) ) {
			$emp_photo = '';
		}
	}
}
if ( empty( $emp_photo ) ) {
	$emp_photo = get_template_directory_uri() . '/assets/student-hero2.jpg';
}

$position          = $kh_emp( 'position', 'Tour Coordinator' );
$employee_id       = $kh_emp( 'employee_id', 'KH-' . str_pad( (string) get_the_ID(), 4, '0', STR_PAD_LEFT ) );
$department        = $kh_emp( 'department', 'Educational Tours & Operations' );
$employment_status = $kh_emp( 'employment_status', 'Active' );
$issued_date       = $kh_emp( 'issued_date', get_the_date( 'Y-m-d' ) );
$valid_until       = $kh_emp( 'valid_until', 'Active Tenure' );
$office_location   = $kh_emp( 'office_location', $default_loc );
$contact_number    = $kh_emp( 'contact_number', $default_tel );
$is_active         = stripos( (string) $employment_status, 'inactive' ) === false && stripos( (string) $employment_status, 'expired' ) === false;
?>

<style>
	@media print {
		header, nav, footer, #global-sakura-canvas, #backToTop, .kh-floating-social, .kh-no-print {
			display: none !important;
		}
		main#main {
			padding-top: 0 !important;
			background: #ffffff !important;
		}
		.kh-id-card-shell {
			box-shadow: none !important;
			border: 1px solid #cbd5e1 !important;
		}
	}
</style>

<main id="main" class="kh-page bg-offwhite pt-28 pb-16 md:pt-36 md:pb-24 px-[5%]">
	<!-- === SECTION: Official Staff ID Card === -->
	<section class="max-w-4xl mx-auto">
		<div class="flex flex-wrap items-center justify-between gap-4 mb-6 kh-no-print">
			<div>
				<p class="text-[11px] font-bold uppercase tracking-[3px] text-brand mb-1">Official Staff Verification</p>
				<h1 class="font-playfair text-2xl md:text-3xl font-bold text-navy">Official Identification Card</h1>
			</div>
			<button type="button" onclick="window.print()" class="kh-btn kh-btn-primary text-xs py-2.5 px-5 cursor-pointer">
				<i class="fa-solid fa-print text-xs" aria-hidden="true"></i>
				<span>Print / Save ID Card</span>
			</button>
		</div>

		<div class="kh-id-card-shell bg-white rounded-3xl shadow-[0_14px_42px_rgba(26,45,79,0.10)] border border-navy/10 overflow-hidden">
			<!-- Top Brand Accent Bar -->
			<div class="h-2.5 bg-gradient-to-r from-navy via-brand to-brand-light"></div>

			<div class="grid grid-cols-1 md:grid-cols-[1fr_1.9fr]">
				<!-- Photo Column -->
				<div class="relative bg-navy min-h-[300px] md:min-h-[400px] overflow-hidden">
					<img src="<?php echo esc_url( $emp_photo ); ?>" alt="<?php echo esc_attr( get_the_title() . ' — ' . $position ); ?>" class="absolute inset-0 w-full h-full object-cover object-top" />
					<div class="absolute inset-0 bg-gradient-to-t from-navy/85 via-transparent to-transparent"></div>
					<div class="absolute bottom-4 left-4 right-4 flex items-center justify-between gap-2">
						<span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider px-3 py-1 rounded-full <?php echo $is_active ? 'bg-green-600 text-white' : 'bg-red-600 text-white'; ?>">
							<span class="w-1.5 h-1.5 rounded-full bg-white" aria-hidden="true"></span>
							<?php echo esc_html( $employment_status ); ?>
						</span>
						<span class="font-dm text-xs font-semibold text-white/90 bg-navy/70 backdrop-blur-sm px-2.5 py-1 rounded-lg">
							<?php echo esc_html( $employee_id ); ?>
						</span>
					</div>
				</div>

				<!-- Details Column -->
				<div class="p-6 md:p-10 flex flex-col justify-between gap-6">
					<div>
						<div class="flex items-start justify-between gap-4 pb-5 border-b border-navy/10">
							<div>
								<h2 class="font-playfair text-2xl sm:text-3xl font-bold text-navy leading-tight">
									<?php echo esc_html( get_the_title() ); ?>
								</h2>
								<p class="text-sm sm:text-base font-semibold text-brand mt-1">
									<?php echo esc_html( $position ); ?>
								</p>
							</div>
							<span class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-[1.5px] text-navy bg-offwhite border border-navy/10 px-3 py-1.5 rounded-full shrink-0">
								<i class="fa-solid fa-shield-halved text-brand" aria-hidden="true"></i> Verified
							</span>
						</div>

						<!-- Info Grid -->
						<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 md:gap-5 pt-5 text-xs sm:text-sm">
							<div>
								<p class="text-[10px] font-bold uppercase tracking-[1.5px] text-muted mb-0.5">Employee ID</p>
								<p class="font-dm font-semibold text-navy"><?php echo esc_html( $employee_id ); ?></p>
							</div>
							<div>
								<p class="text-[10px] font-bold uppercase tracking-[1.5px] text-muted mb-0.5">Department</p>
								<p class="font-semibold text-navy"><?php echo esc_html( $department ); ?></p>
							</div>
							<div>
								<p class="text-[10px] font-bold uppercase tracking-[1.5px] text-muted mb-0.5">Employment Status</p>
								<p class="font-semibold text-navy"><?php echo esc_html( $employment_status ); ?></p>
							</div>
							<div>
								<p class="text-[10px] font-bold uppercase tracking-[1.5px] text-muted mb-0.5">Issued Date</p>
								<p class="font-dm font-semibold text-navy"><?php echo esc_html( $issued_date ); ?></p>
							</div>
							<div>
								<p class="text-[10px] font-bold uppercase tracking-[1.5px] text-muted mb-0.5">Valid Until</p>
								<p class="font-dm font-semibold text-navy"><?php echo esc_html( $valid_until ); ?></p>
							</div>
							<div>
								<p class="text-[10px] font-bold uppercase tracking-[1.5px] text-muted mb-0.5">Office Location</p>
								<p class="font-semibold text-navy"><?php echo esc_html( $office_location ); ?></p>
							</div>
							<div>
								<p class="text-[10px] font-bold uppercase tracking-[1.5px] text-muted mb-0.5">Official Contact</p>
								<p class="font-dm font-semibold text-navy">
									<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $contact_number ) ); ?>" class="text-navy hover:text-brand no-underline">
										<?php echo esc_html( $contact_number ); ?>
									</a>
								</p>
							</div>
							<div>
								<p class="text-[10px] font-bold uppercase tracking-[1.5px] text-muted mb-0.5">Organisation</p>
								<p class="font-semibold text-navy"><?php echo esc_html( $org_name ); ?></p>
							</div>
						</div>
					</div>

					<!-- Official Disclaimer -->
					<div class="border-t border-navy/10 pt-4">
						<p class="text-xs text-muted leading-relaxed">
							This official identification card must be carried during school briefings, airport coordination, and Japan educational tour duties, and presented upon request. Property of <?php echo esc_html( $org_name ); ?>.
						</p>
					</div>
				</div>
			</div>
		</div>
	</section>
</main>

<?php get_footer(); ?>
