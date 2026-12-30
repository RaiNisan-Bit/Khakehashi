<?php
/**
 * Template Name: Apply Now Page
 *
 * Upgraded to match the unified Education Consultancy design system.
 *
 * @package Khakehashi
 */

get_header();
?>

<!-- Hero Header -->
<section class="bg-gradient-to-br from-[#EC4724] via-[#e45622] to-[#EA7A1C] text-white py-16 md:py-20">
	<div class="max-w-5xl mx-auto px-6 text-center">
		<span class="inline-block text-xs font-bold uppercase tracking-widest bg-white/20 px-4 py-1.5 rounded-full">
			Fast Online Application
		</span>
		<h1 class="mt-4 text-3xl md:text-5xl font-extrabold tracking-tight">Apply for Japan Study, Work or Language Classes</h1>
		<p class="mt-3 text-base md:text-lg text-white/90 max-w-2xl mx-auto">
			Submit your basic details below and our senior counselors in Kathmandu will contact you with a personalized pathway plan.
		</p>
	</div>
</section>

<!-- 2-Column Application & Guidance Layout -->
<section class="py-14 md:py-20 bg-slate-50">
	<div class="max-w-6xl mx-auto px-6 grid lg:grid-cols-12 gap-8 items-start">

		<!-- Left: CF7 Application Form -->
		<div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200 shadow-lg p-8 md:p-10 text-gray-800">
			<h2 class="text-2xl font-extrabold text-gray-900 mb-2">Student &amp; Applicant Form</h2>
			<p class="text-sm text-gray-500 mb-6">Fill in your details accurately. Free initial consultation &amp; document review included.</p>
			<?php echo do_shortcode( '[contact-form-7 id="447ed43" title="Apply Now"]' ); ?>
		</div>

		<!-- Right: Why Apply + Direct WhatsApp Help -->
		<div class="lg:col-span-5 space-y-6">
			<div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-7">
				<span class="inline-block text-xs font-bold uppercase tracking-wider text-[#5F849A] bg-slate-100 px-3 py-1 rounded-full">What Happens Next?</span>
				<h3 class="mt-3 text-xl font-extrabold text-gray-900">Your 3-Step Onboarding</h3>
				<ul class="mt-5 space-y-4 text-sm text-gray-700">
					<li class="flex items-start gap-3">
						<span class="w-7 h-7 rounded-full bg-[#EC4724] text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">1</span>
						<div><strong>Free Profile Assessment:</strong> We review your academics, gap years, and Japanese level within 24 hours.</div>
					</li>
					<li class="flex items-start gap-3">
						<span class="w-7 h-7 rounded-full bg-[#5F849A] text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">2</span>
						<div><strong>Language &amp; Intake Plan:</strong> Join our JLPT N5/N4/N3 or JFT-Basic batch aligned with your target Japan intake.</div>
					</li>
					<li class="flex items-start gap-3">
						<span class="w-7 h-7 rounded-full bg-[#EA7A1C] text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">3</span>
						<div><strong>COE &amp; Visa Documentation:</strong> Complete guidance on financial, academic, and interview preparation.</div>
					</li>
				</ul>
			</div>

			<div class="bg-gradient-to-br from-[#5F849A] to-[#3f6277] text-white rounded-3xl p-7 shadow-md">
				<h3 class="text-lg font-extrabold">Need Immediate Assistance?</h3>
				<p class="mt-2 text-sm text-white/90">Message our Kathmandu counseling desk directly on WhatsApp for quick batch timings or fee inquiries.</p>
				<div class="mt-5 space-y-2.5">
					<a href="https://wa.me/9779768582326?text=Hello%20Khakehashi!%20I%20would%20like%20to%20apply%20for%20Japan%20programs." target="_blank" rel="noopener noreferrer" class="w-full flex items-center justify-between px-4 py-3 rounded-xl bg-green-600 hover:bg-green-700 text-white font-bold text-sm transition">
						<span class="flex items-center gap-2"><i class="fa-brands fa-whatsapp text-lg" aria-hidden="true"></i> WhatsApp Business (+977 9768582326)</span>
						<span aria-hidden="true">&rarr;</span>
					</a>
					<a href="https://wa.me/9779808628698?text=Hello%20Khakehashi!%20I%20would%20like%20to%20apply%20for%20Japan%20programs." target="_blank" rel="noopener noreferrer" class="w-full flex items-center justify-between px-4 py-3 rounded-xl bg-white/15 hover:bg-white/25 text-white font-bold text-sm transition">
						<span class="flex items-center gap-2"><i class="fa-brands fa-whatsapp text-lg" aria-hidden="true"></i> WhatsApp Direct (+977 9808628698)</span>
						<span aria-hidden="true">&rarr;</span>
					</a>
				</div>
			</div>
		</div>

	</div>
</section>

<?php get_footer(); ?>
