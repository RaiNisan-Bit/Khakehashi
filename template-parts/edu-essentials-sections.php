<?php
/**
 * Education Consultancy — Essential Toggleable Containers:
 * 1. Upcoming Japan Intakes Strip (`show_intakes`)
 * 2. Study vs Work Quick Pathway Comparison (`show_pathway_compare`)
 * 3. Free Japanese Language Mock Test Promo Banner (`show_mock_banner`)
 * 4. Essential Document Checklist Accordion (`show_checklist`)
 *
 * Each container can be turned ON or OFF individually from WP Admin → Edu Trust & Classes.
 *
 * @package Khakehashi
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

if ( ! defined( 'ABSPATH' ) || ! function_exists( 'kh_get_edu_trust_settings' ) ) {
	return;
}

$edu_trust = kh_get_edu_trust_settings();
?>

<?php if ( '1' === $edu_trust['show_intakes'] && ! empty( $edu_trust['intakes'] ) ) : ?>
<!-- 1. UPCOMING JAPAN INTAKES — FILTERABLE CAROUSEL + DIRECT WHATSAPP CTA -->
<section class="py-14 bg-white border-b border-slate-100" aria-label="Upcoming Japan Intakes">
	<div class="max-w-7xl mx-auto px-6">
		<div class="text-center max-w-2xl mx-auto mb-8">
			<span class="inline-block text-xs font-bold uppercase tracking-widest text-[#5F849A] bg-slate-100 px-3 py-1 rounded-full">Japan Academic Calendar</span>
			<h2 class="mt-3 text-3xl md:text-4xl font-extrabold text-gray-900">Upcoming Japan Intakes</h2>
			<p class="mt-2 text-sm md:text-base text-gray-600">Plan your COE documentation and JLPT/NAT exam schedule ahead of Japan Immigration deadlines.</p>

			<style>
				.kh-intake-fbtn { background: #f1f5f9 !important; color: #334155 !important; }
				.kh-intake-fbtn:hover:not(.kh-intake-active) { background: #e2e8f0 !important; }
				.kh-intake-fbtn.kh-intake-active { background: #EC4724 !important; color: #ffffff !important; }
			</style>
			<div class="mt-5 flex flex-wrap items-center justify-center gap-2">
				<button type="button" data-intake-filter="all" class="kh-intake-fbtn kh-intake-active px-4 py-1.5 rounded-full text-xs font-bold transition cursor-pointer">All Intakes</button>
				<button type="button" data-intake-filter="open" class="kh-intake-fbtn px-4 py-1.5 rounded-full text-xs font-bold transition cursor-pointer">Open Now</button>
				<button type="button" data-intake-filter="upcoming" class="kh-intake-fbtn px-4 py-1.5 rounded-full text-xs font-bold transition cursor-pointer">Upcoming</button>
				<span class="mx-1 text-slate-300">|</span>
				<button type="button" id="khIntakePrev" aria-label="Previous intakes" class="w-8 h-8 rounded-full border border-slate-200 bg-white text-slate-700 hover:border-[#EC4724] hover:text-[#EC4724] inline-flex items-center justify-center transition cursor-pointer">
					<i class="fa-solid fa-chevron-left text-[11px]" aria-hidden="true"></i>
				</button>
				<button type="button" id="khIntakeNext" aria-label="Next intakes" class="w-8 h-8 rounded-full border border-slate-200 bg-white text-slate-700 hover:border-[#EC4724] hover:text-[#EC4724] inline-flex items-center justify-center transition cursor-pointer">
					<i class="fa-solid fa-chevron-right text-[11px]" aria-hidden="true"></i>
				</button>
			</div>
		</div>

		<div id="khIntakeTrack" class="flex gap-5 overflow-x-auto scroll-smooth snap-x snap-mandatory pb-4" style="scrollbar-width:none;-ms-overflow-style:none;">
			<?php foreach ( $edu_trust['intakes'] as $in ) :
				$in_name = $in['name'] ?? 'Japan Intake';
				$in_type = ! empty( $in['type'] ) ? $in['type'] : 'open';
				$in_msg  = sprintf( 'Hello Khakehashi! I want to inquire and apply for the %s (%s). Please guide me on the required documents and deadlines.', $in_name, $in['deadline'] ?? 'Upcoming' );
				?>
				<div class="kh-intake-card snap-start shrink-0 w-[82vw] sm:w-[290px] lg:w-[285px] bg-slate-50 rounded-2xl border border-slate-200 p-5 hover:border-[#EC4724]/50 hover:shadow-md transition flex flex-col justify-between" data-intake-type="<?php echo esc_attr( $in_type ); ?>">
					<div>
						<div class="flex items-center justify-between gap-2 mb-3">
							<h3 class="text-lg font-extrabold text-gray-900"><?php echo esc_html( $in_name ); ?></h3>
							<?php if ( ! empty( $in['status'] ) ) : ?>
								<span class="text-[11px] font-bold text-[#EC4724] bg-orange-100 px-2.5 py-0.5 rounded-full whitespace-nowrap"><?php echo esc_html( $in['status'] ); ?></span>
							<?php endif; ?>
						</div>
						<?php if ( ! empty( $in['deadline'] ) ) : ?>
							<div class="text-xs font-bold text-[#5F849A] mb-2">
								<i class="fa-regular fa-calendar-check mr-1" aria-hidden="true"></i>
								<?php echo esc_html( $in['deadline'] ); ?>
							</div>
						<?php endif; ?>
						<p class="text-xs md:text-sm text-gray-600 leading-relaxed"><?php echo esc_html( $in['note'] ?? '' ); ?></p>
					</div>
					<div class="mt-4 pt-3 border-t border-slate-200/80">
						<a href="<?php echo esc_url( 'https://wa.me/9779768582326?text=' . rawurlencode( $in_msg ) ); ?>"
							target="_blank"
							rel="noopener noreferrer"
							class="kh-demo-wa-trigger w-full inline-flex items-center justify-center gap-1.5 text-xs font-bold text-[#EC4724] hover:text-[#b93215] transition cursor-pointer"
							data-course="<?php echo esc_attr( $in_name ); ?>"
							data-msg="<?php echo esc_attr( $in_msg ); ?>">
							<i class="fa-brands fa-whatsapp text-sm text-green-600" aria-hidden="true"></i>
							<span>Inquire for <?php echo esc_html( $in_name ); ?> &rarr;</span>
						</a>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<script>
(function(){
	var track = document.getElementById('khIntakeTrack');
	if (!track) return;
	var p = document.getElementById('khIntakePrev');
	var n = document.getElementById('khIntakeNext');
	if (p) p.addEventListener('click', function(){ track.scrollBy({ left: -305, behavior: 'smooth' }); });
	if (n) n.addEventListener('click', function(){
		if (track.scrollLeft + track.clientWidth >= track.scrollWidth - 20) track.scrollTo({ left: 0, behavior: 'smooth' });
		else track.scrollBy({ left: 305, behavior: 'smooth' });
	});
	document.querySelectorAll('.kh-intake-fbtn').forEach(function(btn){
		btn.addEventListener('click', function(){
			var f = btn.getAttribute('data-intake-filter');
			document.querySelectorAll('.kh-intake-fbtn').forEach(function(b){
				b.classList.toggle('kh-intake-active', b === btn);
			});
			track.querySelectorAll('.kh-intake-card').forEach(function(c){
				var show = (f === 'all' || c.getAttribute('data-intake-type') === f);
				c.classList.toggle('hidden', !show);
			});
			track.scrollTo({ left: 0, behavior: 'smooth' });
		});
	});
})();
</script>
<?php endif; ?>

<?php if ( '1' === $edu_trust['show_pathway_compare'] ) : ?>
<!-- 2. STUDY VS WORK QUICK PATHWAY COMPARISON -->
<section class="py-16 bg-slate-50 border-b border-slate-200/70" aria-label="Study vs Work in Japan Comparison">
	<div class="max-w-7xl mx-auto px-6">
		<div class="text-center max-w-2xl mx-auto mb-10">
			<span class="inline-block text-xs font-bold uppercase tracking-widest text-[#EC4724] bg-orange-50 px-3 py-1 rounded-full">Choose Your Pathway</span>
			<h2 class="mt-3 text-3xl md:text-4xl font-extrabold text-gray-900">Study in Japan vs Work in Japan</h2>
			<p class="mt-2 text-sm md:text-base text-gray-600">Compare the two main legal pathways from Nepal to find the best fit for your goals.</p>
		</div>

		<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
			<!-- Study Card -->
			<div class="bg-white rounded-2xl border border-slate-200 p-8 shadow-sm hover:shadow-lg transition flex flex-col justify-between">
				<div>
					<span class="inline-block text-xs font-bold uppercase tracking-wider text-white bg-[#EC4724] px-3 py-1 rounded-lg">Student Visa (Ryugaku)</span>
					<h3 class="mt-4 text-2xl font-extrabold text-gray-900">Study in Japan</h3>
					<p class="mt-2 text-sm text-gray-600">Japanese Language Schools, Vocational Colleges (Senmon Gakkou), and Universities with part-time work permission (28 hrs/week).</p>
					<ul class="mt-5 space-y-2.5 text-sm text-gray-700">
						<li class="flex items-start gap-2.5"><i class="fa-solid fa-check text-[#EC4724] mt-1" aria-hidden="true"></i><span><strong>Eligibility:</strong> +2 / High School or Bachelor's graduate</span></li>
						<li class="flex items-start gap-2.5"><i class="fa-solid fa-check text-[#EC4724] mt-1" aria-hidden="true"></i><span><strong>Language:</strong> JLPT N5 / NAT 5Q (150+ hours study)</span></li>
						<li class="flex items-start gap-2.5"><i class="fa-solid fa-check text-[#EC4724] mt-1" aria-hidden="true"></i><span><strong>Intakes:</strong> April, July, October &amp; January</span></li>
						<li class="flex items-start gap-2.5"><i class="fa-solid fa-check text-[#EC4724] mt-1" aria-hidden="true"></i><span><strong>After Graduation:</strong> Direct transition to Full-Time Work Visa</span></li>
					</ul>
				</div>
				<div class="mt-6 pt-5 border-t border-slate-100 flex flex-wrap gap-3">
					<a href="<?php echo esc_url( home_url( '/study-in-japan/' ) ); ?>" class="inline-flex items-center gap-2 bg-[#EC4724] text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-[#d96910] transition">Explore Study Pathways &rarr;</a>
					<a href="<?php echo esc_url( home_url( '/apply/' ) ); ?>" class="inline-flex items-center gap-2 border border-slate-300 text-slate-700 px-5 py-2.5 rounded-xl text-sm font-semibold hover:border-[#EC4724] hover:text-[#EC4724] transition">Free Counseling</a>
				</div>
			</div>

			<!-- Work Card -->
			<div class="bg-white rounded-2xl border border-slate-200 p-8 shadow-sm hover:shadow-lg transition flex flex-col justify-between">
				<div>
					<span class="inline-block text-xs font-bold uppercase tracking-wider text-white bg-[#5F849A] px-3 py-1 rounded-lg">SSW • TITP • Engineer Visa</span>
					<h3 class="mt-4 text-2xl font-extrabold text-gray-900">Work in Japan</h3>
					<p class="mt-2 text-sm text-gray-600">Direct employment in high-demand Japanese industries with competitive salary, social insurance, and long-term career stability.</p>
					<ul class="mt-5 space-y-2.5 text-sm text-gray-700">
						<li class="flex items-start gap-2.5"><i class="fa-solid fa-check text-[#5F849A] mt-1" aria-hidden="true"></i><span><strong>Eligibility:</strong> Age 18+, Skill Test pass (SSW) or Degree (Engineer)</span></li>
						<li class="flex items-start gap-2.5"><i class="fa-solid fa-check text-[#5F849A] mt-1" aria-hidden="true"></i><span><strong>Language:</strong> JLPT N4 or JFT-Basic A2</span></li>
						<li class="flex items-start gap-2.5"><i class="fa-solid fa-check text-[#5F849A] mt-1" aria-hidden="true"></i><span><strong>Top Sectors:</strong> Caregiving, Food Service, Hospitality, Agriculture, IT</span></li>
						<li class="flex items-start gap-2.5"><i class="fa-solid fa-check text-[#5F849A] mt-1" aria-hidden="true"></i><span><strong>Residency:</strong> Up to 5 years (SSW-1) &amp; Indefinite (SSW-2 / Engineer)</span></li>
					</ul>
				</div>
				<div class="mt-6 pt-5 border-t border-slate-100 flex flex-wrap gap-3">
					<a href="<?php echo esc_url( home_url( '/work-in-japan/' ) ); ?>" class="inline-flex items-center gap-2 bg-[#5F849A] text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-[#49697c] transition">Explore Work Visas &rarr;</a>
					<a href="<?php echo esc_url( home_url( '/apply/' ) ); ?>" class="inline-flex items-center gap-2 border border-slate-300 text-slate-700 px-5 py-2.5 rounded-xl text-sm font-semibold hover:border-[#5F849A] hover:text-[#5F849A] transition">Apply Now</a>
				</div>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( '1' === $edu_trust['show_checklist'] ) : ?>
<!-- 4. ESSENTIAL DOCUMENT CHECKLIST ACCORDION -->
<section class="py-16 bg-slate-50 border-b border-slate-200/70" aria-label="Essential Document Checklist">
	<div class="max-w-4xl mx-auto px-6">
		<div class="text-center mb-10">
			<span class="inline-block text-xs font-bold uppercase tracking-widest text-[#5F849A] bg-white border border-slate-200 px-3 py-1 rounded-full">Preparation Guide</span>
			<h2 class="mt-3 text-3xl font-extrabold text-gray-900">Essential Document Checklist</h2>
			<p class="mt-2 text-sm md:text-base text-gray-600">Key documents typically required for Japan Student Visa (COE) &amp; SSW Work Visa processing.</p>
		</div>
		<div class="space-y-3">
			<?php
			$checklists = array(
				array(
					'title' => 'Academic & Identity Documents (Student Visa)',
					'items' => 'Valid Passport, SEE/SLC & +2/Bachelor Transcripts + Character Certificates, Birth Certificate / Relationship Verification, 8 Passport-size Photos (white background).',
				),
				array(
					'title' => 'Japanese Language Proof',
					'items' => 'JLPT N5/N4, NAT-TEST 5Q/4Q, or JFT-Basic A2 score report, plus 150+ hours Japanese language study certificate from a recognized institute.',
				),
				array(
					'title' => 'Financial Sponsor Documents (Student Visa)',
					'items' => 'Bank Balance Certificate & 6-month Transaction Statement, Annual Income Verification (3 years) of sponsor, Tax Clearance Certificate, and Sponsor Letter of Guarantee.',
				),
				array(
					'title' => 'SSW Work Visa Documents',
					'items' => 'Valid Passport, JFT-Basic A2 / JLPT N4 Certificate, Passed SSW Sector Skill Test Certificate, Police Clearance & Medical Report, Employer Contract & COE.',
				),
			);
			foreach ( $checklists as $cl ) :
				?>
				<details class="group bg-white rounded-xl border border-slate-200 px-6 py-4 shadow-sm">
					<summary class="flex items-center justify-between cursor-pointer font-bold text-gray-900 text-sm md:text-base list-none">
						<span><?php echo esc_html( $cl['title'] ); ?></span>
						<span class="text-[#EC4724] font-extrabold text-lg group-open:rotate-45 transition-transform">+</span>
					</summary>
					<p class="mt-3 pt-3 border-t border-slate-100 text-sm text-gray-600 leading-relaxed">
						<?php echo esc_html( $cl['items'] ); ?>
					</p>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>
