<?php
/**
 * Template Name: Contact Page
 *
 * Upgraded to match the unified Education Consultancy design system.
 *
 * @package khakehashi
 */

get_header();
?>

<!-- Hero Header -->
<section class="bg-gradient-to-br from-[#EC4724] via-[#e45622] to-[#EA7A1C] text-white py-16 md:py-20">
	<div class="max-w-5xl mx-auto px-6 text-center">
		<span class="inline-block text-xs font-bold uppercase tracking-widest bg-white/20 px-4 py-1.5 rounded-full">
			Kathmandu Counseling Desk
		</span>
		<h1 class="mt-4 text-3xl md:text-5xl font-extrabold tracking-tight">Get In Touch</h1>
		<p class="mt-3 text-base md:text-lg text-white/90 max-w-2xl mx-auto">
			We're here to help! Send us a message, chat on WhatsApp, or visit our Bagbazar office for free Japan education &amp; work visa counseling.
		</p>
	</div>
</section>

<section class="bg-slate-50 py-14 md:py-20">
	<div class="max-w-6xl mx-auto px-6 grid lg:grid-cols-2 gap-10 items-stretch">

		<!-- Contact Form -->
		<div class="bg-white p-8 md:p-10 rounded-3xl border border-slate-200 shadow-lg h-full flex flex-col">
			<span class="inline-block self-start text-xs font-bold uppercase tracking-wider text-[#EC4724] bg-orange-50 px-3 py-1 rounded-full mb-3">Quick Inquiry</span>
			<h2 class="text-2xl font-extrabold text-gray-900 mb-6">Send Us a Message</h2>
			<?php echo do_shortcode( '[contact-form-7 id="bad4109" title="Contact Form"]' ); ?>
		</div>

		<!-- Right Column -->
		<div class="bg-white rounded-3xl border border-slate-200 shadow-lg p-8 md:p-10 flex flex-col space-y-8 h-full">

			<!-- Contact Info -->
			<div>
				<span class="inline-block text-xs font-bold uppercase tracking-wider text-[#5F849A] bg-slate-100 px-3 py-1 rounded-full mb-3">Office Details</span>
				<h2 class="text-2xl font-extrabold text-gray-900 mb-5">Contact Information</h2>

				<ul class="space-y-4 text-gray-700 text-base">
					<li class="flex items-start gap-3.5">
						<span class="w-9 h-9 rounded-xl bg-orange-50 text-[#EC4724] flex items-center justify-center shrink-0">
							<i class="fa-solid fa-location-dot" aria-hidden="true"></i>
						</span>
						<span class="pt-1.5">Purple House, Bagbazar Road, Kathmandu, Nepal</span>
					</li>

					<li class="flex items-center gap-3.5">
						<span class="w-9 h-9 rounded-xl bg-orange-50 text-[#EC4724] flex items-center justify-center shrink-0">
							<i class="fa-solid fa-envelope" aria-hidden="true"></i>
						</span>
						<a href="mailto:info@khakehashi.com" class="hover:text-[#EC4724] font-medium transition">info@khakehashi.com</a>
					</li>

					<li class="flex items-center gap-3.5">
						<span class="w-9 h-9 rounded-xl bg-orange-50 text-[#EC4724] flex items-center justify-center shrink-0">
							<i class="fa-solid fa-phone" aria-hidden="true"></i>
						</span>
						<a href="tel:+9779808628698" class="hover:text-[#EC4724] font-medium transition">+977 9808628698</a>
					</li>
				</ul>
			</div>

			<hr class="border-slate-100">

			<!-- Social Media -->
			<div>
				<h3 class="text-lg font-extrabold text-gray-900 mb-3">Connect With Us</h3>
				<div class="flex flex-wrap gap-3">
					<a href="https://wa.me/9779768582326" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-green-600 hover:bg-green-700 text-white text-xs font-bold shadow-sm transition">
						<i class="fa-brands fa-whatsapp text-base" aria-hidden="true"></i>
						<span>WhatsApp Business</span>
					</a>
					<a href="https://wa.me/9779808628698" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold shadow-sm transition">
						<i class="fa-brands fa-whatsapp text-base" aria-hidden="true"></i>
						<span>WhatsApp Direct</span>
					</a>
					<a href="https://www.facebook.com/profile.php?id=61583592046271" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 hover:bg-blue-700 hover:text-white flex items-center justify-center transition">
						<i class="fa-brands fa-facebook-f" aria-hidden="true"></i>
					</a>
					<a href="https://www.instagram.com/khakehashi_nepal/?igsh=cnplZzkxNzRoeTFo" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="w-10 h-10 rounded-xl bg-pink-50 text-pink-700 hover:bg-pink-700 hover:text-white flex items-center justify-center transition">
						<i class="fa-brands fa-instagram" aria-hidden="true"></i>
					</a>
				</div>
			</div>

			<hr class="border-slate-100">

			<!-- Map -->
			<div class="flex-1 flex flex-col">
				<h3 class="text-lg font-extrabold text-gray-900 mb-3">Find Our Office</h3>
				<div class="rounded-2xl overflow-hidden border border-slate-200 shadow-sm flex-1">
					<iframe
						src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3270.204276687615!2d85.31968961058115!3d27.705778125462125!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x631fb325ba2b79b%3A0xc8efe7f00dabc0b4!2sKhakehashi%20Japanese%20Education%20Consultancy!5e1!3m2!1sen!2snp!4v1769872575515!5m2!1sen!2snp"
						title="Khakehashi Education Consultancy Office Map"
						class="w-full h-64 lg:h-full border-0"
						loading="lazy"></iframe>
				</div>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
