<?php
/**
 * Single Travel Staff Official ID Card Template
 * Renders a verifiable, print-ready official Educational Tours Staff & Coordinator ID Card.
 *
 * @package Khakehashi_Educational_Tours
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

include get_template_directory() . '/headertravel.php';

$site_contact = function_exists( 'kh_get_site_contact' ) ? kh_get_site_contact() : array();
$org_name     = 'Khakehashi Educational Tours';
$default_loc  = ! empty( $site_contact['office_address'] ) ? $site_contact['office_address'] : 'Bagbazar Purple House, Kathmandu';
$default_tel  = ! empty( $site_contact['office_phone'] ) ? $site_contact['office_phone'] : '+977 9747533190';

$post_id    = get_the_ID();
$staff_id   = get_post_meta( $post_id, '_kh_ts_id', true ) ?: 'KHT-' . str_pad( (string) $post_id, 4, '0', STR_PAD_LEFT );
$staff_role = get_post_meta( $post_id, '_kh_ts_role', true ) ?: 'Tour Coordinator';
$staff_dept = get_post_meta( $post_id, '_kh_ts_dept', true ) ?: 'Educational Tours';
$staff_tel  = get_post_meta( $post_id, '_kh_ts_phone', true ) ?: $default_tel;
$staff_mail = get_post_meta( $post_id, '_kh_ts_email', true ) ?: ( $site_contact['office_email'] ?? 'info@khakehashi.com' );
$staff_val  = get_post_meta( $post_id, '_kh_ts_valid', true );
$staff_img  = has_post_thumbnail() ? get_the_post_thumbnail_url( $post_id, 'medium_large' ) : get_template_directory_uri() . '/assets/travellogo.jpg';
?>

<main id="main" class="pt-[96px] pb-20 bg-slate-50 min-h-screen">
	<div class="max-w-xl mx-auto px-4">
		<div class="mb-4 flex items-center justify-between">
			<span class="text-xs font-bold uppercase tracking-widest text-[#2a6db5]">Official Tour Coordinator ID</span>
			<button type="button" onclick="window.print()" class="px-4 py-1.5 rounded-lg bg-[#1a2d4f] text-white text-xs font-bold cursor-pointer border-0 hover:bg-[#2a6db5] transition">Print ID Card</button>
		</div>

		<div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden">
			<div class="bg-gradient-to-r from-[#1a2d4f] to-[#2a6db5] px-6 py-5 text-white flex items-center justify-between">
				<div>
					<div class="text-[10px] font-bold uppercase tracking-[2px] opacity-80">Verified Staff Credential</div>
					<h1 class="text-lg font-extrabold m-0 mt-0.5"><?php echo esc_html( $org_name ); ?></h1>
				</div>
				<span class="px-3 py-1 rounded-full bg-emerald-400/20 border border-emerald-300/40 text-emerald-200 text-[11px] font-bold">ACTIVE</span>
			</div>

			<div class="p-6 sm:p-8">
				<div class="flex flex-col sm:flex-row items-center gap-6 pb-6 border-b border-slate-100">
					<img src="<?php echo esc_url( $staff_img ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" class="w-28 h-28 rounded-2xl object-cover border-4 border-slate-100 shadow-md shrink-0" />
					<div class="text-center sm:text-left">
						<h2 class="text-2xl font-extrabold text-[#1a2d4f] m-0"><?php the_title(); ?></h2>
						<p class="text-sm font-bold text-[#2a6db5] mt-1 mb-0"><?php echo esc_html( $staff_role ); ?></p>
						<p class="text-xs text-slate-500 mt-1 mb-0">ID: <strong><?php echo esc_html( $staff_id ); ?></strong> &bull; <?php echo esc_html( $staff_dept ); ?></p>
					</div>
				</div>

				<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 py-5 text-sm">
					<div>
						<p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-0.5">Phone</p>
						<p class="font-semibold text-[#1a2d4f] m-0"><?php echo esc_html( $staff_tel ); ?></p>
					</div>
					<div>
						<p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-0.5">Email</p>
						<p class="font-semibold text-[#1a2d4f] m-0 break-all"><?php echo esc_html( $staff_mail ); ?></p>
					</div>
					<div>
						<p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-0.5">Office</p>
						<p class="font-semibold text-[#1a2d4f] m-0"><?php echo esc_html( $default_loc ); ?></p>
					</div>
					<?php if ( ! empty( $staff_val ) ) : ?>
					<div>
						<p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-0.5">Valid Through</p>
						<p class="font-semibold text-[#1a2d4f] m-0"><?php echo esc_html( $staff_val ); ?></p>
					</div>
					<?php endif; ?>
				</div>

				<div class="border-t border-slate-100 pt-4">
					<p class="text-xs text-slate-500 leading-relaxed m-0">
						This official identification card must be carried during school briefings, airport coordination, and Japan educational tour duties. Property of <?php echo esc_html( $org_name ); ?>.
					</p>
				</div>
			</div>
		</div>
	</div>
</main>

<?php include get_template_directory() . '/footer-travel.php'; ?>
